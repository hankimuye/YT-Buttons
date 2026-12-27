<?php
/**
 * Plugin Name: YT Buttons POC-01B
 * Description: Separate YT Buttons element for YOOtheme Builder (staging proof of concept).
 * Version: 0.0.4
 * Requires at least: 6.1
 * Requires PHP: 7.4
 * License: GPL-3.0-only
 * Plugin URI: https://github.com/hankimuye/YT-Buttons
 */
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPoc;

if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/design.php';
require_once __DIR__ . '/element.php';

const VERSION = '0.0.4';
const MIN_THEME = '5.0.58';
const SOURCE_REVIEWED = '5.0.60';

function setup(): void {
    $GLOBALS['yt_buttons_status'] = 'ineligible_theme';
    $theme = wp_get_theme(get_template());
    if (!$theme->exists() || $theme->get('Name') !== 'YOOtheme' ||
        version_compare((string) $theme->get('Version'), MIN_THEME, '<')) return;

    $GLOBALS['yt_buttons_status'] = 'api_unavailable';
    if (!function_exists('YOOtheme\\app') || !class_exists('YOOtheme\\Builder')) return;

    try {
        $app = \YOOtheme\app();
        if (!is_object($app) || !is_callable([$app, 'extend'])) return;
        $GLOBALS['yt_buttons_status'] = 'waiting_for_builder';
        $app->extend(\YOOtheme\Builder::class, __NAMESPACE__ . '\\register_builder');
        add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_style', 100);
    } catch (\Throwable $e) {
        $GLOBALS['yt_buttons_status'] = 'registration_failed';
    }
}

function register_builder($builder, $app = null): void {
    $GLOBALS['yt_buttons_status'] = 'unsupported_builder';
    if (!is_object($builder) || !is_callable([$builder, 'getType']) ||
        !is_callable([$builder, 'addType'])) return;
    try {
        if ($builder->getType(PARENT_TYPE) || $builder->getType(ITEM_TYPE)) {
            $GLOBALS['yt_buttons_status'] = 'type_collision';
            return;
        }
        $types = build_types($builder->getType('button'), $builder->getType('button_item'),
            plugins_url('assets/element.svg', __FILE__));
        if (!$types) {
            $GLOBALS['yt_buttons_status'] = 'unsupported_native_schema';
            return;
        }
        $builder->addType($types[ITEM_TYPE]);
        $builder->addType($types[PARENT_TYPE]);
        $GLOBALS['yt_buttons_status'] = 'ready';
    } catch (\Throwable $e) {
        $GLOBALS['yt_buttons_status'] = 'adapter_failed';
    }
}

function enqueue_style(): void {
    wp_enqueue_style('yt-buttons-poc', plugins_url('assets/buttons.css', __FILE__), [], VERSION);
}

// Diagnostics only. No button editor, global preset settings or stylesheet controls in WordPress admin.
function diagnostic_notice(): void {
    if (!current_user_can('manage_options')) return;
    $screen = get_current_screen();
    if (!$screen || $screen->id !== 'plugins') return;
    if (($GLOBALS['yt_buttons_status'] ?? '') === 'waiting_for_builder') {
        try {
            \YOOtheme\app(\YOOtheme\Builder::class);
        } catch (\Throwable $e) {
            $GLOBALS['yt_buttons_status'] = 'resolution_failed';
        }
    }
    $status = $GLOBALS['yt_buttons_status'] ?? 'not_registered';
    if ($status === 'ready') return;
    echo '<div class="notice notice-warning"><p>YT Buttons POC: ' . esc_html($status) .
        '. The separate element is not ready; check the theme and version.</p></div>';
}

add_action('after_setup_theme', __NAMESPACE__ . '\\setup', 1);
add_action('admin_notices', __NAMESPACE__ . '\\diagnostic_notice');
