<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPoc;

const PARENT_TYPE = 'yt_buttons';
const ITEM_TYPE = 'yt_buttons_item';

function design_defaults(): array {
    return [
        'yt_mode' => 'solid',
        'yt_color' => '#245f9c',
        'yt_text' => '',
        'yt_radius' => 12,
        'yt_padding_x' => 24,
        'yt_padding_y' => 10,
        'yt_border' => 2,
    ];
}

function color_value($value, string $fallback): string {
    if (!is_string($value)) return $fallback;
    $value = trim($value);
    if (preg_match('/^#[0-9a-f]{6}$/iD', $value)) return strtolower($value);
    if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/iD', $value, $m)) {
        return strtolower('#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3]);
    }
    if (preg_match('/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})(?:\s*,\s*1(?:\.0+)?)?\s*\)$/iD', $value, $m)) {
        $rgb = array_map('intval', array_slice($m, 1, 3));
        if (max($rgb) <= 255) return sprintf('#%02x%02x%02x', ...$rgb);
    }
    return $fallback;
}

function pixels($value, int $min, int $max, int $fallback): int {
    if (is_int($value)) $n = $value;
    elseif (is_string($value) && preg_match('/^\d{1,3}(?:px)?$/D', $value)) $n = (int) $value;
    else return $fallback;
    return $n >= $min && $n <= $max ? $n : $fallback;
}

function contrast_text(string $color): string {
    $channels = [];
    foreach ([1, 3, 5] as $i) {
        $c = hexdec(substr($color, $i, 2)) / 255;
        $channels[] = $c <= 0.04045 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
    }
    $l = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    return $l > 0.179 ? '#000000' : '#ffffff';
}

// All user values have a bounded, typed grammar before they reach a CSS declaration.
function design_values(array $props): array {
    $d = design_defaults();
    $mode = $props['yt_mode'] ?? $d['yt_mode'];
    $d['yt_mode'] = in_array($mode, ['theme', 'solid', 'outline'], true) ? $mode : 'theme';
    $d['yt_color'] = color_value($props['yt_color'] ?? null, $d['yt_color']);
    $d['yt_text'] = color_value($props['yt_text'] ?? null, '');
    foreach (['yt_radius' => [0, 100], 'yt_padding_x' => [0, 80], 'yt_padding_y' => [0, 40], 'yt_border' => [0, 12]] as $key => $limit) {
        $d[$key] = pixels($props[$key] ?? null, $limit[0], $limit[1], $d[$key]);
    }
    return $d;
}

function render_design(object $node, array $params): void {
    if (($node->type ?? '') !== ITEM_TYPE ||
        ($params['parent']->type ?? '') !== PARENT_TYPE ||
        !is_array($node->props ?? null) || !is_array($node->attrs ?? null)) return;
    $d = design_values($node->props);
    if ($d['yt_mode'] === 'theme') return;
    // Rendering modifies only this custom node, not stored data or native Button types.
    $node->props['button_style'] = 'default';
    $node->attrs['class'] = (array) ($node->attrs['class'] ?? []);
    $node->attrs['class'][] = 'yt-buttons-custom';
    $node->attrs['class'][] = 'yt-buttons-' . $d['yt_mode'];
    $style = (array) ($node->attrs['style'] ?? []);
    // YOOtheme's attribute expression renderer joins numeric array entries.
    // Associative keys are interpreted as expressions/conditions, not CSS pairs.
    $vars = [
        '--yt-button-color' => $d['yt_color'],
        '--yt-button-fill-text' => $d['yt_mode'] === 'solid' && $d['yt_text'] !== '' ? $d['yt_text'] : contrast_text($d['yt_color']),
        '--yt-button-outline-text' => $d['yt_mode'] === 'outline' && $d['yt_text'] !== '' ? $d['yt_text'] : $d['yt_color'],
        '--yt-button-radius' => $d['yt_radius'] . 'px',
        '--yt-button-px' => $d['yt_padding_x'] . 'px',
        '--yt-button-py' => $d['yt_padding_y'] . 'px',
        '--yt-button-border' => $d['yt_border'] . 'px',
    ];
    foreach ($vars as $name => $value) $style[] = $name . ':' . $value . ';';
    $node->attrs['style'] = $style;
}
