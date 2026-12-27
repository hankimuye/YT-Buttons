<?php
/**
 * Plugin Name: YT Buttons POC-01A
 * Description: Staging-only native button field and schema qualification. Does not style buttons.
 * Version: 0.0.2
 * Requires PHP: 7.4
 * License: GPL-3.0-only
 * Plugin URI: https://github.com/hankimuye/YT-Buttons
 */
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPoc;

if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/schema.php';

const VERSION = '0.0.2';
const MIN_THEME_VERSION = '5.0.58';
const SOURCE_REVIEWED_VERSION = '5.0.60';
const TTL = 1800;
const SLUG = 'yt-buttons-poc-01a';

function theme_state(): array {
    $theme = wp_get_theme(get_template());
    $version = $theme->exists() ? (string) $theme->get('Version') : '';
    $isYt = $theme->exists() && $theme->get('Name') === 'YOOtheme';
    return [
        'is_yootheme' => $isYt,
        'version' => $isYt ? $version : '',
        'eligible_version' => $isYt && version_compare($version, MIN_THEME_VERSION, '>='),
        'source_reviewed_version' => SOURCE_REVIEWED_VERSION,
        'child_theme' => is_child_theme(),
    ];
}

function key(): string {
    return 'ytbp_01a_' . get_current_user_id();
}

function active_state() {
    if (!get_current_user_id() || !current_user_can('manage_options')) return false;
    $state = get_transient(key());
    if (!is_array($state) || !in_array($state['mode'] ?? null, ['capture', 'field'], true)) return false;
    if (!isset($state['expires']) || time() >= (int) $state['expires']) return false;
    return $state;
}

function retain(array $state): void {
    $remaining = (int) $state['expires'] - time();
    if ($remaining > 0) set_transient(key(), $state, $remaining);
}

function setup(): void {
    $GLOBALS['ytbp_01a_hook'] = 'unsupported_theme';
    if (!theme_state()['eligible_version']) return;
    $GLOBALS['ytbp_01a_hook'] = 'event_api_unavailable';
    if (!class_exists('YOOtheme\\Event') || !is_callable(['YOOtheme\\Event', 'on'])) return;
    try {
        \YOOtheme\Event::on('builder.type', __NAMESPACE__ . '\\observe_type');
        $GLOBALS['ytbp_01a_hook'] = 'registered';
    } catch (\Throwable $e) {
        // Do not leak paths or exception text; leave the theme functional.
        $GLOBALS['ytbp_01a_hook'] = 'registration_failed';
    }
}

function observe_type($type) {
    $state = active_state();
    if (!$state) return $type;
    if (!is_array($type) || !identifier($type['name'] ?? null)) {
        $state['unrecognized_event_payload'] = true;
        retain($state);
        return $type;
    }
    $name = $type['name'];
    if (!in_array($name, $state['seen_types'], true) && count($state['seen_types']) < 150) {
        $state['seen_types'][] = $name;
    }
    if (preg_match('/^(button([_.-].*)?|panel([_.-].*)?|grid([_.-].*)?)$/D', $name)) {
        // Metadata only: no content, URLs, credentials, actual values, or files.
        if (count($state['types']) < 24 || isset($state['types'][$name])) {
            if (!isset($state['types'][$name])) $state['types'][$name] = summarize_type($type);
        }
    }
    if ($state['mode'] === 'field' && $name === 'button_item') {
        $status = '';
        $candidate = add_probe_field($type, $status);
        $state['field_result'] = $status;
        retain($state);
        return $candidate;
    }
    retain($state);
    return $type;
}

function handle_action(): void {
    if (!current_user_can('manage_options')) wp_die('Not authorized.', '', ['response' => 403]);
    check_admin_referer('ytbp_01a_control');
    $raw = $_POST['ytbp_mode'] ?? '';
    $mode = is_string($raw) ? sanitize_key(wp_unslash($raw)) : '';
    if ($mode === 'clear') {
        delete_transient(key());
    } elseif (in_array($mode, ['capture', 'field'], true) && theme_state()['eligible_version'] && ($GLOBALS['ytbp_01a_hook'] ?? '') === 'registered') {
        $now = time();
        retain([
            'mode' => $mode,
            'started' => $now,
            'expires' => $now + TTL,
            'seen_types' => [],
            'types' => [],
            'field_result' => 'not_observed',
            'unrecognized_event_payload' => false,
        ]);
    } else {
        wp_die('Unsupported probe mode or theme version.', '', ['response' => 400]);
    }
    wp_safe_redirect(admin_url('tools.php?page=' . SLUG));
    exit;
}

function page(): void {
    if (!current_user_can('manage_options')) return;
    $theme = theme_state();
    $state = active_state();
    $report = [
        'format' => 'yt-buttons-poc-01a-v2',
        'build' => VERSION,
        'wordpress' => get_bloginfo('version'),
        'php' => PHP_VERSION,
        'theme' => $theme,
        'builder_type_hook' => $GLOBALS['ytbp_01a_hook'] ?? 'not_registered',
        'builder_type_scope' => 'editor_serialization',
        'builder_api' => [
            'get_type' => class_exists('YOOtheme\\Builder') && method_exists('YOOtheme\\Builder', 'getType'),
            'add_transform' => class_exists('YOOtheme\\Builder') && method_exists('YOOtheme\\Builder', 'addTransform'),
        ],
        'session' => $state ?: null,
    ];
    $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES;
    $json = wp_json_encode($report, $flags);
    ?>
    <div class="wrap">
      <h1>YT Buttons POC-01A</h1>
      <p><strong>Staging only.</strong> This probe does not change button appearance or create a preset registry.</p>
      <p>Eligible: YOOtheme Pro <?php echo esc_html(MIN_THEME_VERSION); ?> or later, subject to API and schema checks. Source reviewed: <?php echo esc_html(SOURCE_REVIEWED_VERSION); ?>; runtime support is not yet qualified. Capture lasts 30 minutes and is restricted to your administrator session.</p>
      <?php if (!$theme['eligible_version'] || ($GLOBALS['ytbp_01a_hook'] ?? '') !== 'registered'): ?>
        <div class="notice notice-warning inline"><p>The theme version or builder event API is not eligible. The field experiment is disabled.</p></div>
      <?php endif; ?>
      <ol>
        <li>Start read-only capture, then open a disposable page in YOOtheme, add a native Button and open an individual button item.</li>
        <li>Return here and refresh. Copy the report. It contains only structural metadata and environment versions.</li>
        <li>If the report contains <code>button_item</code>, start the optional field test and reopen the same disposable page. Select Sample preset on one item, save, reopen and check persistence. The native appearance should not change.</li>
        <li>Return and copy the report, then clear the session and delete the test page. Deactivate the plugin when finished.</li>
      </ol>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('ytbp_01a_control'); ?>
        <input type="hidden" name="action" value="ytbp_01a_control">
        <p>
          <button class="button button-primary" name="ytbp_mode" value="capture" <?php disabled(!$theme['eligible_version'] || ($GLOBALS['ytbp_01a_hook'] ?? '') !== 'registered'); ?>>Start read-only capture</button>
          <button class="button" name="ytbp_mode" value="field" <?php disabled(!$theme['eligible_version'] || ($GLOBALS['ytbp_01a_hook'] ?? '') !== 'registered'); ?>>Start optional field test</button>
          <button class="button" name="ytbp_mode" value="clear">Clear session</button>
        </p>
      </form>
      <h2>Diagnostic report</h2>
      <p>Refresh this page after opening the builder. Select and copy the JSON below; no report is sent automatically.</p>
      <textarea class="large-text code" rows="22" readonly aria-label="Diagnostic report"><?php echo esc_textarea(is_string($json) ? $json : '{}'); ?></textarea>
    </div>
    <?php
}

function menu(): void {
    add_management_page('YT Buttons POC', 'YT Buttons POC', 'manage_options', SLUG, __NAMESPACE__ . '\\page');
}

add_action('after_setup_theme', __NAMESPACE__ . '\\setup', 1);
add_action('admin_menu', __NAMESPACE__ . '\\menu');
add_action('admin_post_ytbp_01a_control', __NAMESPACE__ . '\\handle_action');
