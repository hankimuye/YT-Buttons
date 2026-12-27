<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPocB;

const FIELD = 'ytbp01b_preset';
const SAMPLE = 'poc-sample';
const SAMPLE_CLASS = 'ytbp01b-sample';
const OPTION = 'ytbp01b_sample';
const BASE_STYLES = ['default', 'primary', 'secondary', 'danger'];

function default_design(): array {
    return ['name' => 'Sample preset', 'background' => '#125c8a', 'radius' => 24, 'revision' => 0];
}

/**
 * Strict import-free sample format. Only validated values can reach CSS.
 * The display name is not part of the preset ID or stylesheet.
 */
function validate_design($name, $background, $radius): ?array {
    if (!is_string($name) || !is_string($background)) return null;
    $name = trim($name);
    if (strlen($name) > 240 || preg_match('/^[\p{L}\p{N} _.-]{1,60}$/uD', $name) !== 1) return null;
    if (preg_match('/^#[0-9a-fA-F]{6}$/D', $background) !== 1) return null;
    if (is_int($radius)) {
        $pixels = $radius;
    } elseif (is_string($radius) && preg_match('/^(0|[1-9][0-9]{0,2})$/D', $radius) === 1) {
        $pixels = (int) $radius;
    } else {
        return null;
    }
    if ($pixels < 0 || $pixels > 100) return null;
    return ['name' => $name, 'background' => strtolower($background), 'radius' => $pixels];
}

function safe_design($stored): array {
    if (!is_array($stored)) return default_design();
    $valid = validate_design($stored['name'] ?? null, $stored['background'] ?? null, $stored['radius'] ?? null);
    if (!$valid) return default_design();
    $revision = $stored['revision'] ?? 0;
    $valid['revision'] = is_int($revision) && $revision >= 0 ? $revision : 0;
    return $valid;
}

function contrasting_text(string $color): string {
    if (preg_match('/^#[0-9a-fA-F]{6}$/D', $color) !== 1) return '#ffffff';
    $channels = [];
    foreach ([1, 3, 5] as $offset) {
        $c = hexdec(substr($color, $offset, 2)) / 255;
        $channels[] = $c <= 0.04045 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
    }
    $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    return (1.05 / ($luminance + 0.05)) >= (($luminance + 0.05) / 0.05) ? '#ffffff' : '#000000';
}

/** Exactly one reusable rule; no persisted or user-supplied selector. */
function compile_sample($stored): string {
    $design = safe_design($stored);
    $background = $design['background'];
    $text = contrasting_text($background);
    $radius = $design['radius'];
    return 'a.el-content.uk-button.' . SAMPLE_CLASS . '{background-color:' . $background .
        ';background-image:none;color:' . $text . ';border-color:' . $background .
        ';border-radius:' . $radius . 'px;}';
}

/**
 * Walk only documented lists of field references/groups. Preserve unknown
 * entries and other tabs. Count occurrences so ambiguous layouts fail closed.
 */
function insert_after_style(array $items, int &$matches, bool &$collision, int $depth = 0): array {
    if ($depth > 8 || count($items) > 256 || array_values($items) !== $items) return $items;
    $out = [];
    foreach ($items as $item) {
        if ($item === FIELD) $collision = true;
        if (is_array($item) && is_array($item['fields'] ?? null)) {
            $item['fields'] = insert_after_style($item['fields'], $matches, $collision, $depth + 1);
        }
        $out[] = $item;
        if ($item === 'button_style') {
            ++$matches;
            $out[] = FIELD;
        }
    }
    return $out;
}

/** Add a separate editor-only field next to the original native style control. */
function extend_editor_type(array $type, string $displayName, string &$status): array {
    $status = 'not_target';
    if (($type['name'] ?? null) !== 'button_item') return $type;
    $status = 'unsupported_schema';
    if (!is_array($type['fields'] ?? null) ||
        !is_array($type['fields']['button_style'] ?? null) ||
        ($type['fields']['button_style']['type'] ?? null) !== 'select' ||
        !is_array($type['fields']['button_style']['options'] ?? null) ||
        !is_array($type['fieldset']['default']['fields'] ?? null)) return $type;
    $styleOptions = $type['fields']['button_style']['options'];
    if (!in_array('default', $styleOptions, true) || !in_array('primary', $styleOptions, true)) return $type;
    if (array_key_exists(FIELD, $type['fields'])) {
        $status = 'field_collision';
        return $type;
    }
    $matches = 0;
    $collision = false;
    $entries = insert_after_style($type['fieldset']['default']['fields'], $matches, $collision);
    if ($collision || $matches !== 1) {
        $status = $collision ? 'field_collision' : 'ambiguous_style_reference';
        return $type;
    }
    // A name stored by the administrator is validated before reaching the editor.
    $name = validate_design($displayName, '#000000', 0);
    $label = $name ? $name['name'] : 'Sample preset';
    $type['fields'][FIELD] = [
        'label' => 'YT Buttons preset (POC)',
        'description' => 'Choose the shared staging sample. Applies to Default, Primary, Secondary and Danger buttons only.',
        'type' => 'select',
        'default' => '',
        'options' => ['Native / no change' => '', $label . ' (sample)' => SAMPLE],
    ];
    $type['fieldset']['default']['fields'] = $entries;
    $status = 'added';
    return $type;
}

/**
 * Render-only decoration after the native ElementTransform. No saved props,
 * destination, native style, template, or user class is modified.
 */
function decorate_button(object $node, array $params): void {
    if (($node->type ?? null) !== 'button_item' ||
        !is_object($params['parent'] ?? null) ||
        ($params['parent']->type ?? null) !== 'button' ||
        !is_array($node->props ?? null) ||
        ($node->props[FIELD] ?? null) !== SAMPLE ||
        !in_array($node->props['button_style'] ?? null, BASE_STYLES, true) ||
        !is_array($node->attrs ?? null) ||
        !is_array($node->attrs['class'] ?? null)) return;

    if (!in_array(SAMPLE_CLASS, $node->attrs['class'], true)) {
        $node->attrs['class'][] = SAMPLE_CLASS;
    }
}
