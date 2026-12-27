<?php
// SPDX-License-Identifier: GPL-3.0-only
$range = static function ($label, $min, $max) {
    return ['label' => $label, 'type' => 'range', 'attrs' => ['type' => 'number', 'min' => $min, 'max' => $max, 'step' => 1]];
};
$color = static function ($label) { return ['label' => $label, 'type' => 'color', 'enable' => "color_mode == 'custom'"]; };
return [
    'name' => 'yt_buttons_item', 'title' => 'Custom button', 'width' => 500,
    'defaults' => \YTButtons\defaults(),
    'placeholder' => ['props' => ['content' => 'Explore more', 'link' => '#']],
    'templates' => ['render' => __DIR__ . '/templates/render.php', 'content' => __DIR__ . '/templates/content.php'],
    'fields' => [
        'content' => ['label' => 'Button label'],
        'icon' => ['label' => 'Icon', 'type' => 'icon', 'description' => 'Select an optional icon from the icon library.'],
        'icon_only' => ['type' => 'checkbox', 'text' => 'Icon only (hide button text)', 'enable' => 'icon'],
        'accessible_label' => ['label' => 'Accessible label', 'description' => 'Describe the action, for example Search or Download. Required for an icon-only button if Button label is empty; otherwise the button label is used.', 'enable' => 'icon && (icon_only || !content)'],
        'link' => '${builder.link}',
        'new_tab' => ['type' => 'checkbox', 'text' => 'Open in a new tab'],
        'icon_position' => ['label' => 'Icon position', 'type' => 'select', 'options' => ['Left of text' => 'left', 'Right of text' => 'right'], 'enable' => 'icon && !icon_only && content'],
        'icon_size' => $range('Icon size (px)', 12, 72) + ['enable' => 'icon'],
        'icon_gap' => $range('Space between icon and text (px)', 0, 40) + ['enable' => 'icon && !icon_only && content'],
        'color_mode' => ['label' => 'Colors', 'type' => 'select', 'options' => ['Use theme colors' => 'theme', 'Custom colors' => 'custom'], 'description' => 'Use the active YOOtheme palette by default. Choose Custom colors to override the theme.'],
        'theme_palette' => ['label' => 'Theme button style', 'type' => 'select', 'options' => ['Default' => 'default', 'Primary' => 'primary', 'Secondary' => 'secondary', 'Danger' => 'danger'], 'enable' => "color_mode != 'custom'"],
        'fill' => ['label' => 'Fill', 'type' => 'select', 'options' => ['Solid' => 'solid', 'Gradient' => 'gradient', 'Transparent' => 'transparent'], 'enable' => "color_mode == 'custom'"],
        'background' => $color('Background'),
        'gradient_end' => array_replace($color('Gradient end color'), ['enable' => "color_mode == 'custom' && fill == 'gradient'"]),
        'gradient_angle' => $range('Gradient angle (degrees)', 0, 360) + ['enable' => "color_mode == 'custom' && fill == 'gradient'"],
        'foreground' => $color('Text color') + ['description' => 'Check text and background contrast in normal and hover states, especially for gradients and transparent fills.'],
        'border_color' => $color('Border color'),
        'border_width' => $range('Border width (px)', 0, 12) + ['description' => 'In theme mode, changes the thickness of borders provided by the selected theme style.'],
        'radius_tl' => $range('Top left (px)', 0, 100),
        'radius_tr' => $range('Top right (px)', 0, 100),
        'radius_br' => $range('Bottom right (px)', 0, 100),
        'radius_bl' => $range('Bottom left (px)', 0, 100),
        'padding_x' => $range('Horizontal padding (px)', 0, 96),
        'padding_y' => $range('Vertical padding (px)', 0, 48) + ['description' => 'Keep buttons large enough to tap comfortably on touchscreens.'],
        'font_size' => $range('Font size (px)', 12, 36),
        'font_weight' => ['label' => 'Font weight', 'type' => 'select', 'options' => ['Normal' => '400', 'Medium' => '500', 'Semibold' => '600', 'Bold' => '700', 'Extra bold' => '800']],
        'shadow' => ['label' => 'Shadow', 'type' => 'select', 'options' => ['None' => 'none', 'Soft' => 'soft', 'Raised' => 'raised', 'Deep' => 'deep']],
        'full_width' => ['type' => 'checkbox', 'text' => 'Fill available width'],
        'hover_background' => $color('Hover background'),
        'hover_foreground' => $color('Hover text color'),
        'hover_border' => $color('Hover border color'),
    ],
    'fieldset' => ['default' => ['type' => 'tabs', 'fields' => [
        ['title' => 'Content', 'fields' => ['content', 'icon', 'icon_only', 'accessible_label', 'link', 'new_tab']],
        ['title' => 'Design', 'fields' => [
            ['type' => 'group', 'label' => 'Fill and border', 'fields' => ['color_mode', 'theme_palette', 'fill', 'background', 'gradient_end', 'gradient_angle', 'foreground', 'border_color', 'border_width']],
            ['type' => 'group', 'label' => 'Corners — independently adjustable', 'fields' => ['radius_tl', 'radius_tr', 'radius_br', 'radius_bl']],
            ['type' => 'group', 'label' => 'Size and typography', 'fields' => ['padding_x', 'padding_y', 'font_size', 'font_weight', 'full_width']],
            ['type' => 'group', 'label' => 'Icon', 'fields' => ['icon_position', 'icon_size', 'icon_gap']],
            'shadow',
        ]],
        ['title' => 'Hover', 'fields' => ['hover_background', 'hover_foreground', 'hover_border']],
    ]]],
];
