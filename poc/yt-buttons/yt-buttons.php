<?php
/**
 * Plugin Name: YT Buttons
 * Description: Independently styled buttons for the YOOtheme Pro builder.
 * Version: 1.0.0-rc.1
 * Requires at least: 6.1
 * Requires PHP: 7.4
 * License: GPL-3.0-only
 * Plugin URI: https://github.com/hankimuye/YT-Buttons
 * Text Domain: yt-buttons
 * Domain Path: /languages
 */
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtons;

if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/design.php';
require_once __DIR__ . '/i18n.php';

const VERSION = '1.0.0-rc.1';
const MIN_THEME = '5.0.58';
const REVIEWED_THEME = '5.0.60';

function register_elements($builder, $app = null): void {
    if (!is_object($builder) || !is_callable([$builder, 'addType'])) {
        $GLOBALS['yt_buttons_status'] = 'builder_api_unavailable';
        return;
    }
    try {
        $builder->addType('yt_buttons_item', __DIR__ . '/elements/item/element.php');
        $builder->addType('yt_buttons', __DIR__ . '/elements/buttons/element.php');
        $GLOBALS['yt_buttons_status'] = 'elements_registered';
    } catch (\Throwable $e) {
        $GLOBALS['yt_buttons_status'] = 'registration_failed';
    }
}

function setup(): void {
    $theme = wp_get_theme(get_template());
    $GLOBALS['yt_buttons_status'] = 'ineligible_theme';
    $GLOBALS['yt_buttons_locale_hook'] = false;
    if (!$theme->exists() || $theme->get('Name') !== 'YOOtheme' ||
        version_compare((string) $theme->get('Version'), MIN_THEME, '<')) return;
    $GLOBALS['yt_buttons_status'] = 'theme_api_unavailable';
    if (!function_exists('YOOtheme\\app') || !class_exists('YOOtheme\\Builder')) return;
    try {
        $app = \YOOtheme\app();
        if (!is_object($app) || !is_callable([$app, 'extend'])) return;
        $GLOBALS['yt_buttons_status'] = 'extension_registered';
        $app->extend(\YOOtheme\Builder::class, __NAMESPACE__ . '\\register_elements');
        add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_style', 100);
        // Translation is advisory: missing event support must not disable rendering.
        $GLOBALS['yt_buttons_locale_hook'] = false;
        if (class_exists('YOOtheme\\Event') && is_callable(['YOOtheme\\Event', 'on'])) {
            try {
                \YOOtheme\Event::on('builder.type', __NAMESPACE__ . '\\localize_type');
                $GLOBALS['yt_buttons_locale_hook'] = true;
            } catch (\Throwable $e) { /* Default English remains available. */ }
        }
    } catch (\Throwable $e) {
        $GLOBALS['yt_buttons_status'] = 'registration_failed';
    }
}
function enqueue_style(): void {
    wp_enqueue_style('yt-buttons', plugins_url('buttons.css', __FILE__), [], VERSION);
}
function report(): void {
    if (!current_user_can('manage_options')) return;
    if (($GLOBALS['yt_buttons_status'] ?? '') === 'extension_registered') {
        try {
            \YOOtheme\app(\YOOtheme\Builder::class);
        } catch (\Throwable $e) {
            $GLOBALS['yt_buttons_status'] = 'resolution_failed';
        }
    }
    $data = [
        'build' => VERSION,
        'theme' => (string) wp_get_theme(get_template())->get('Version'),
        'source_reviewed' => REVIEWED_THEME,
        'registration' => $GLOBALS['yt_buttons_status'] ?? 'not_registered',
        'php' => PHP_VERSION,
        'wordpress' => get_bloginfo('version'),
        'locale_hook' => $GLOBALS['yt_buttons_locale_hook'] ?? false,
    ];
    echo '<div class="wrap"><h1>' . esc_html(text('YT Buttons — Diagnostics')) . '</h1>';
    if ($data['registration'] !== 'elements_registered')
        echo '<div class="notice notice-warning inline"><p>' . esc_html(text('YT Buttons requires a compatible YOOtheme Pro installation. The builder element is unavailable if the theme or required API is missing.')) . '</p></div>';
    echo '<p>' . esc_html(text('Open the YOOtheme builder and add the YT Buttons element. Native Button elements are not modified.')) .
        '</p><textarea class="large-text code" rows="10" readonly aria-label="' . esc_attr(text('Diagnostic report')) . '">' .
        esc_textarea(wp_json_encode($data, JSON_PRETTY_PRINT)) . '</textarea></div>';
}
function menu(): void {
    add_management_page('YT Buttons', 'YT Buttons', 'manage_options', 'yt-buttons', __NAMESPACE__ . '\\report');
}
add_action('init', __NAMESPACE__ . '\\load_translations', 0);
add_action('change_locale', __NAMESPACE__ . '\\load_regional_translation', 10);
add_action('after_setup_theme', __NAMESPACE__ . '\\setup', 1);
add_action('admin_menu', __NAMESPACE__ . '\\menu');
