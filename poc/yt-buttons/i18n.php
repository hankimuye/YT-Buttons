<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtons;

function text(string $source): string {
    return function_exists('__') ? __($source, 'yt-buttons') : $source;
}
function bundled_locale(string $locale): string {
    $parts = explode('_', strtolower(str_replace('-', '_', $locale)));
    return ['nl'=>'nl_NL','de'=>'de_DE','fr'=>'fr_FR','es'=>'es_ES','pt'=>'pt_PT'][$parts[0]] ?? '';
}
function load_regional_translation(): void {
    $locale = function_exists('determine_locale') ? determine_locale() : get_locale();
    if (!is_string($locale) || !preg_match('/^[a-zA-Z]{2,3}(?:[_-][a-zA-Z0-9]+)*$/D', $locale)) return;
    $fallback = bundled_locale($locale);
    if ($fallback === '' || $fallback === $locale) return;
    // Prefer a real regional catalogue if the site has installed one.
    $name = 'yt-buttons-' . $locale;
    if (defined('WP_LANG_DIR') && (is_file(WP_LANG_DIR . '/plugins/' . $name . '.mo') ||
        is_file(WP_LANG_DIR . '/plugins/' . $name . '.l10n.php'))) return;
    if (is_file(__DIR__ . '/languages/' . $name . '.mo')) return;
    $path = __DIR__ . '/languages/yt-buttons-' . $fallback . '.mo';
    if (is_file($path)) load_textdomain('yt-buttons', $path);
}
function load_translations(): void {
    load_plugin_textdomain('yt-buttons', false, dirname(plugin_basename(__DIR__ . '/yt-buttons.php')) . '/languages');
    load_regional_translation();
}

/** Translate only the UI metadata of our own serialized element types.
 * Never translate stored data, enum values, e.g. content-items.title,
 * native field references, type IDs or the builder's category identifier. */
function localize_fields(array $fields, bool $skipNative = false): array {
    foreach ($fields as $key => $field) {
        if (!is_array($field) || ($skipNative && in_array($key, ['link','margin_top','margin_bottom'], true))) continue;
        foreach (['label','description','text','button'] as $name) {
            if (isset($field[$name]) && is_string($field[$name])) $field[$name] = text($field[$name]);
        }
        if (isset($field['title']) && is_string($field['title']) && ($field['type'] ?? '') !== 'content-items')
            $field['title'] = text($field['title']);
        if (isset($field['options']) && is_array($field['options'])) {
            $options = [];
            foreach ($field['options'] as $label => $value) $options[is_string($label) ? text($label) : $label] = $value;
            if (count($options) === count($field['options'])) $field['options'] = $options;
        }
        if (isset($field['fields']) && is_array($field['fields'])) $field['fields'] = localize_fields($field['fields'], $skipNative);
        $fields[$key] = $field;
    }
    return $fields;
}
function localize_type(array $type): array {
    if (!in_array($type['name'] ?? '', ['yt_buttons','yt_buttons_item'], true)) return $type;
    if (($type['name'] ?? '') === 'yt_buttons_item' && isset($type['title'])) $type['title'] = text($type['title']);
    if (isset($type['fields'])) $type['fields'] = localize_fields($type['fields'], true);
    if (isset($type['fieldset'])) $type['fieldset'] = localize_fields($type['fieldset']);
    return $type;
}
