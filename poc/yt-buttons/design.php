<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtons;

function defaults(): array {
    return [
        'content' => 'Explore more', 'link' => '#', 'new_tab' => false,
        'icon' => '', 'icon_position' => 'left', 'icon_size' => 20, 'icon_gap' => 8,
        'icon_only' => false, 'accessible_label' => '',
        'color_mode' => 'theme', 'theme_palette' => 'default',
        'fill' => 'solid', 'background' => '#205e8b', 'gradient_end' => '#7442ab',
        'gradient_angle' => 135, 'foreground' => '#ffffff',
        'border_color' => '#205e8b', 'border_width' => 1,
        'radius_tl' => 12, 'radius_tr' => 12, 'radius_br' => 12, 'radius_bl' => 12,
        'padding_x' => 24, 'padding_y' => 12, 'font_size' => 16,
        'font_weight' => '600', 'shadow' => 'none', 'full_width' => false,
        'hover_background' => '#174769', 'hover_foreground' => '#ffffff',
        'hover_border' => '#174769',
    ];
}
function scalar_text($v): string {
    return is_string($v) || is_int($v) || is_float($v) ? (string) $v : '';
}
function number($v, int $min, int $max, int $default): int {
    if (!is_int($v) && !(is_string($v) && preg_match('/^-?[0-9]{1,6}$/D', $v))) return $default;
    return max($min, min($max, (int) $v));
}
function choice($v, array $choices, string $fallback): string {
    $v = scalar_text($v);
    return in_array($v, $choices, true) ? $v : $fallback;
}
function color($v, string $fallback): string {
    if (!is_string($v)) return $fallback;
    $v = trim($v);
    if (preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/iD', $v)) return strtolower($v);
    if ($v === 'transparent') return $v;
    // The theme picker can also emit rgb/rgba. Rebuild validated components.
    if (preg_match('/^(rgb|rgba)\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})(?:\s*,\s*(0(?:\.\d{1,4})?|1(?:\.0{1,4})?|\.\d{1,4}))?\s*\)$/iD', $v, $m)) {
        $isAlpha = strtolower($m[1]) === 'rgba';
        if ($isAlpha === isset($m[5]) && max((int) $m[2], (int) $m[3], (int) $m[4]) <= 255)
            return strtolower($m[1]) . '(' . (int) $m[2] . ',' . (int) $m[3] . ',' . (int) $m[4] . ($isAlpha ? ',' . $m[5] : '') . ')';
    }
    return $fallback;
}
function enabled($v): bool {
    return in_array($v, [true, 1, '1'], true);
}

/** Require affirmative opt-in. Older/malformed items use theme colors. */
function color_mode(array $props): string {
    return choice($props['color_mode'] ?? '', ['theme', 'custom'], 'theme');
}
function color_classes(array $props): string {
    if (color_mode($props) === 'custom') return 'ytb-custom-colors';
    $palette = choice($props['theme_palette'] ?? '', ['default', 'primary', 'secondary', 'danger'], 'default');
    return 'ytb-theme-colors uk-button uk-button-' . $palette;
}

/** Build only fixed, typed declarations; never accept arbitrary CSS. */
function button_style(array $props): string {
    $d = defaults();
    $p = array_replace($d, $props);
    $c = static function ($key) use ($p, $d) { return color($p[$key], $d[$key]); };
    $n = static function ($key, $min, $max) use ($p, $d) { return number($p[$key], $min, $max, $d[$key]); };
    $shadow = [
        'none' => 'none', 'soft' => '0 4px 12px rgba(0,0,0,.18)',
        'raised' => '0 7px 0 rgba(0,0,0,.20)', 'deep' => '0 8px 22px rgba(0,0,0,.28)',
    ][choice($p['shadow'], ['none', 'soft', 'raised', 'deep'], 'none')];
    $radius = [];
    foreach (['radius_tl', 'radius_tr', 'radius_br', 'radius_bl'] as $key) $radius[] = $n($key, 0, 100) . 'px';
    $styles = [
        '--ytb-border-width:' . $n('border_width', 0, 12) . 'px',
        '--ytb-radius:' . implode(' ', $radius), '--ytb-padding:' . $n('padding_y', 0, 48) . 'px ' . $n('padding_x', 0, 96) . 'px',
        '--ytb-font-size:' . $n('font_size', 12, 36) . 'px',
        '--ytb-font-weight:' . choice($p['font_weight'], ['400', '500', '600', '700', '800'], '600'),
        '--ytb-shadow:' . $shadow, '--ytb-width:' . (enabled($p['full_width']) ? '100%' : 'auto'),
        '--ytb-icon-gap:' . $n('icon_gap', 0, 40) . 'px',
    ];
    // Never compile color overrides unless custom colors were explicitly chosen.
    if (color_mode($p) === 'custom') {
        $fill = choice($p['fill'], ['solid', 'gradient', 'transparent'], $d['fill']);
        $background = $fill === 'transparent' ? 'transparent' : $c('background');
        if ($fill === 'gradient') $background = 'linear-gradient(' . $n('gradient_angle', 0, 360) . 'deg,' . $c('background') . ',' . $c('gradient_end') . ')';
        $styles = array_merge($styles, [
            '--ytb-bg:' . $background, '--ytb-fg:' . $c('foreground'),
            '--ytb-border:' . $c('border_color'),
            '--ytb-hover-bg:' . $c('hover_background'), '--ytb-hover-fg:' . $c('hover_foreground'),
            '--ytb-hover-border:' . $c('hover_border'),
        ]);
    }
    return implode(';', $styles);
}

function group_style(array $p): string {
    return '--ytb-gap:' . number($p['gap'] ?? 10, 0, 48, 10) . 'px;--ytb-align:' .
        ['left' => 'flex-start', 'center' => 'center', 'right' => 'flex-end'][choice($p['alignment'] ?? 'left', ['left', 'center', 'right'], 'left')];
}

function safe_link($value): string {
    $value = trim(scalar_text($value));
    if ($value === '' || preg_match('/[\x00-\x1f\x7f]/', $value)) return '';
    // A real navigation destination only. No script, data or other protocols.
    return esc_url($value, ['http', 'https', 'mailto', 'tel']);
}
/** A registry identifier, never SVG, a URL or arbitrary UIkit option syntax. */
function icon_name($value): string {
    return is_string($value) && preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_-]{0,127}$/D', $value)
        ? $value : '';
}
function icon_markup(array $props): string {
    $id = icon_name($props['icon'] ?? '');
    if ($id === '') return '';
    $size = number($props['icon_size'] ?? 20, 12, 72, 20);
    $options = 'icon: ' . $id . '; width: ' . $size . '; height: ' . $size;
    return '<span class="ytb-custom-icon" uk-icon="' . esc_attr($options) . '" aria-hidden="true"></span>';
}
function button_markup(array $props, bool $styled = true): string {
    $p = array_replace(defaults(), $props);
    $content = trim(wp_strip_all_tags(scalar_text($p['content'])));
    $icon = icon_markup($p);
    $iconOnly = $icon !== '' && (enabled($p['icon_only']) || $content === '');
    $accessible = trim(wp_strip_all_tags(scalar_text($p['accessible_label'])));
    // A real accessible name is required. No guessed label based on icon ID.
    $name = $iconOnly && $accessible !== '' ? $accessible : $content;
    if ($name === '') return '';
    $url = safe_link($p['link']);
    $label = esc_html($name);
    // Keep unstyled content text-only. Removing an icon restores visible text.
    if ($styled && $iconOnly) {
        $label = $icon . '<span class="ytb-icon-only-label">' . $label . '</span>';
    } elseif ($styled && $icon !== '') {
        $label = '<span class="ytb-custom-label">' . $label . '</span>';
        $label = choice($p['icon_position'], ['left', 'right'], 'left') === 'right'
            ? $label . $icon : $icon . $label;
    }
    $attributes = $styled ? ' class="ytb-custom-button' . ($iconOnly ? ' ytb-icon-only' : '') . ' ' . color_classes($p) . '" style="' . esc_attr(button_style($p)) . '"' : '';
    if ($url === '') return '<span' . $attributes . '>' . $label . '</span>';
    // The fallback label is also an accessible name; explicitly name icon-only
    // links even when the icon component has not yet rendered.
    if ($styled && $iconOnly) $attributes .= ' aria-label="' . esc_attr($name) . '"';
    return '<a' . $attributes . ' href="' . $url . '"' .
        (enabled($p['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . $label . '</a>';
}
