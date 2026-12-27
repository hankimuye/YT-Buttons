<?php
/**
 * Plugin Name: YT Buttons POC-01B
 * Description: Staging-only: one reusable visual preset on native YOOtheme Button items.
 * Version: 0.0.3
 * Requires at least: 6.1
 * Requires PHP: 7.4
 * License: GPL-3.0-only
 * Plugin URI: https://github.com/hankimuye/YT-Buttons
 */
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPocB;

if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/design.php';

const VERSION = '0.0.3';
const MIN_THEME = '5.0.58';
const SOURCE_REVIEWED = '5.0.60';
const SLUG = 'yt-buttons-poc-01b';
const STYLE_HANDLE = 'ytbp01b-sample';

function theme_state(): array {
    $theme = wp_get_theme(get_template());
    $isYt = $theme->exists() && $theme->get('Name') === 'YOOtheme';
    $version = $isYt ? (string) $theme->get('Version') : '';
    return [
        'is_yootheme' => $isYt,
        'version' => $version,
        'eligible' => $isYt && version_compare($version, MIN_THEME, '>='),
        'source_reviewed' => SOURCE_REVIEWED,
        'child_theme' => is_child_theme(),
    ];
}

function design(): array {
    return safe_design(get_option(OPTION, []));
}

/**
 * Use the theme's service extension API, rather than loading or replacing
 * private templates. Its 5.0.60 implementation extends resolved or lazy services.
 */
function setup(): void {
    $GLOBALS['ytbp01b_registration'] = 'ineligible_theme';
    if (!theme_state()['eligible']) return;
    $GLOBALS['ytbp01b_registration'] = 'api_unavailable';
    if (!function_exists('YOOtheme\\app') ||
        !class_exists('YOOtheme\\Event') ||
        !is_callable(['YOOtheme\\Event', 'on']) ||
        !class_exists('YOOtheme\\Builder')) return;
    try {
        $app = \YOOtheme\app();
        if (!is_object($app) || !is_callable([$app, 'extend'])) return;
        $app->extend(\YOOtheme\Builder::class, __NAMESPACE__ . '\\register_builder');
        \YOOtheme\Event::on('builder.type', __NAMESPACE__ . '\\editor_type');
        $GLOBALS['ytbp01b_registration'] = 'registered';
        add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_style', 100);
    } catch (\Throwable $e) {
        $GLOBALS['ytbp01b_registration'] = 'registration_failed';
    }
}

/** Inspect the public runtime native schema before adding any render callback. */
function register_builder($builder, $app = null): void {
    $GLOBALS['ytbp01b_adapter'] = 'api_unavailable';
    if (!is_object($builder) || !is_callable([$builder, 'getType']) ||
        !is_callable([$builder, 'addTransform'])) return;
    try {
        $item = $builder->getType('button_item');
        $parent = $builder->getType('button');
        $GLOBALS['ytbp01b_adapter'] = 'unsupported_native_schema';
        if (!is_object($item) || !is_object($parent) ||
            !is_array($item->fields ?? null) || !is_array($item->fieldset ?? null) ||
            !isset($item->fields['class']) || !is_string($item->templates['render'] ?? null) ||
            !is_array($parent->fields['content'] ?? null) ||
            ($parent->fields['content']['item'] ?? null) !== 'button_item') return;

        // Test the actual raw schema shape without mutating the ElementType object.
        $status = '';
        extend_editor_type([
            'name' => $item->name ?? '',
            'fields' => $item->fields,
            'fieldset' => $item->fieldset,
        ], 'Sample preset', $status);
        if ($status !== 'added') return;

        // With no offset the theme appends this global render transform.
        // On 5.0.60 native ElementTransform has already populated attrs.
        $builder->addTransform('render', __NAMESPACE__ . '\\render_sample');
        $GLOBALS['ytbp01b_adapter'] = 'ready';
    } catch (\Throwable $e) {
        $GLOBALS['ytbp01b_adapter'] = 'adapter_failed';
    }
}

function editor_type($type) {
    if (!is_array($type) || ($type['name'] ?? null) !== 'button_item' ||
        ($GLOBALS['ytbp01b_adapter'] ?? '') !== 'ready' ||
        ($GLOBALS['ytbp01b_registration'] ?? '') !== 'registered') return $type;
    $status = '';
    $result = extend_editor_type($type, design()['name'], $status);
    $GLOBALS['ytbp01b_editor_field'] = $status;
    return $result;
}

function render_sample(object $node, array $params): void {
    if (($GLOBALS['ytbp01b_adapter'] ?? '') !== 'ready' ||
        ($GLOBALS['ytbp01b_registration'] ?? '') !== 'registered') return;
    decorate_button($node, $params);
}

function enqueue_style(): void {
    // The adapter may resolve lazily after wp_head. A small namespaced rule is
    // safe even when the actual builder is not used on the current page.
    if (($GLOBALS['ytbp01b_registration'] ?? '') !== 'registered') return;
    wp_register_style(STYLE_HANDLE, false, [], VERSION);
    wp_enqueue_style(STYLE_HANDLE);
    wp_add_inline_style(STYLE_HANDLE, compile_sample(design()));
}

function post_string(string $key): ?string {
    $value = $_POST[$key] ?? null;
    return is_string($value) ? wp_unslash($value) : null;
}

function save_design(): void {
    if (!current_user_can('manage_options')) wp_die('Not authorized.', '', ['response' => 403]);
    check_admin_referer('ytbp01b_save');
    $valid = validate_design(post_string('ytbp_name'), post_string('ytbp_background'), post_string('ytbp_radius'));
    $submittedRevision = post_string('ytbp_revision');
    $old = design();
    $status = 'invalid';
    if ($valid && $submittedRevision === (string) $old['revision']) {
        $valid['revision'] = $old['revision'] < PHP_INT_MAX ? $old['revision'] + 1 : 0;
        update_option(OPTION, $valid, false);
        $status = get_option(OPTION) === $valid ? 'saved' : 'write_failed';
    } elseif ($valid) {
        $status = 'stale';
    }
    wp_safe_redirect(add_query_arg('ytbp_status', $status, admin_url('tools.php?page=' . SLUG)));
    exit;
}

function probe_runtime(): void {
    // Only on the administrator diagnostic page: force lazy builder resolution.
    if (($GLOBALS['ytbp01b_registration'] ?? '') !== 'registered') return;
    try {
        \YOOtheme\app(\YOOtheme\Builder::class);
    } catch (\Throwable $e) {
        $GLOBALS['ytbp01b_adapter'] = 'resolution_failed';
    }
}

function settings_page(): void {
    if (!current_user_can('manage_options')) return;
    probe_runtime();
    $d = design();
    $theme = theme_state();
    $rawStatus = $_GET['ytbp_status'] ?? '';
    $status = is_string($rawStatus) ? sanitize_key(wp_unslash($rawStatus)) : '';
    $messages = [
        'saved' => 'Sample preset saved. Reload the page builder/preview and the published test page.',
        'invalid' => 'Invalid name, colour or radius. No settings were changed.',
        'stale' => 'The preset changed since this form opened. Reload and retry.',
        'write_failed' => 'The settings could not be saved.',
    ];
    $report = [
        'format' => 'yt-buttons-poc-01b-v1',
        'build' => VERSION,
        'wordpress' => get_bloginfo('version'),
        'php' => PHP_VERSION,
        'theme' => $theme,
        'registration' => $GLOBALS['ytbp01b_registration'] ?? 'not_registered',
        'adapter' => $GLOBALS['ytbp01b_adapter'] ?? 'not_resolved',
        'preset_id' => SAMPLE,
        'revision' => $d['revision'],
    ];
    $preview = 'background:' . $d['background'] . ';color:' . contrasting_text($d['background']) .
        ';border-radius:' . $d['radius'] . 'px;padding:12px 24px;display:inline-block;';
    ?>
    <div class="wrap">
      <h1>YT Buttons POC-01B</h1>
      <p><strong>Staging only.</strong> One shared sample for native Button items. The native Style selection is preserved. No production designer yet.</p>
      <?php if (isset($messages[$status])): ?>
        <div class="notice <?php echo $status === 'saved' ? 'notice-success' : 'notice-warning'; ?> inline"><p><?php echo esc_html($messages[$status]); ?></p></div>
      <?php endif; ?>
      <?php if (($report['adapter'] ?? '') !== 'ready'): ?>
        <div class="notice notice-warning inline"><p>The native adapter has not passed the runtime capability checks. Review the report below.</p></div>
      <?php endif; ?>
      <p>Saved preview: <span style="<?php echo esc_attr($preview); ?>">Read more</span></p>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('ytbp01b_save'); ?>
        <input type="hidden" name="action" value="ytbp01b_save">
        <input type="hidden" name="ytbp_revision" value="<?php echo esc_attr((string) $d['revision']); ?>">
        <table class="form-table">
          <tr><th><label for="ytbp_name">Preset name</label></th><td><input id="ytbp_name" name="ytbp_name" type="text" maxlength="60" required value="<?php echo esc_attr($d['name']); ?>"><p class="description">Letters, numbers, spaces, dots, underscores or hyphens.</p></td></tr>
          <tr><th><label for="ytbp_background">Background colour</label></th><td><input id="ytbp_background" name="ytbp_background" type="color" required value="<?php echo esc_attr($d['background']); ?>"></td></tr>
          <tr><th><label for="ytbp_radius">Corner radius (px)</label></th><td><input id="ytbp_radius" name="ytbp_radius" type="number" min="0" max="100" step="1" required value="<?php echo esc_attr((string) $d['radius']); ?>"></td></tr>
        </table>
        <?php submit_button('Save sample preset'); ?>
      </form>
      <h2>Staging test</h2>
      <ol>
        <li>Create a disposable page with three native button items, each with a link and label. Keep the native Style set to Default, Primary, Secondary or Danger.</li>
        <li>In each of the first two items, open Settings and choose the named sample under YT Buttons preset (POC). Leave the third Native / no change.</li>
        <li>Save, reopen the builder and check the two selections and native links. View the published page logged out.</li>
        <li>Return here, change the name, colour and radius, save and reload the preview and published page. Both selected buttons should update.</li>
        <li>Deactivate the probe; confirm all buttons still work and the original style returns. Reactivate to confirm the sample returns.</li>
      </ol>
      <h2>Diagnostic report</h2>
      <textarea rows="12" class="large-text code" readonly aria-label="Diagnostic report"><?php echo esc_textarea(wp_json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}'); ?></textarea>
    </div>
    <?php
}

function menu(): void {
    add_management_page('YT Buttons POC-01B', 'YT Buttons POC-01B', 'manage_options', SLUG, __NAMESPACE__ . '\\settings_page');
}

add_action('after_setup_theme', __NAMESPACE__ . '\\setup', 1);
add_action('admin_menu', __NAMESPACE__ . '\\menu');
add_action('admin_post_ytbp01b_save', __NAMESPACE__ . '\\save_design');
