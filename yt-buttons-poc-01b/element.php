<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPoc;

function template_contract($type): bool {
    return is_object($type) &&
        is_array($type->fields ?? null) &&
        is_array($type->fieldset['default']['fields'] ?? null) &&
        ($type->fieldset['default']['type'] ?? '') === 'tabs' &&
        is_array($type->defaults ?? null) &&
        is_array($type->transforms ?? null) &&
        is_string($type->templates['render'] ?? null) &&
        is_file($type->templates['render']) &&
        is_string($type->templates['content'] ?? null) &&
        is_file($type->templates['content']);
}

function range_field(string $label, int $max): array {
    return [
        'label' => $label . ' (px)',
        'type' => 'range',
        'attrs' => ['min' => 0, 'max' => $max, 'step' => 1],
        'enable' => "yt_mode != 'theme'",
    ];
}

function design_fields(): array {
    return [
        'yt_mode' => [
            'label' => 'Appearance',
            'type' => 'select',
            'description' => 'Use the theme style or customize this button independently.',
            'options' => ['Solid' => 'solid', 'Outline' => 'outline', 'Theme style' => 'theme'],
        ],
        'yt_color' => ['label' => 'Button color', 'type' => 'color', 'enable' => "yt_mode != 'theme'"],
        'yt_text' => [
            'label' => 'Text color',
            'description' => 'Leave empty for automatic text color. Use an opaque color.',
            'type' => 'color',
            'enable' => "yt_mode != 'theme'",
        ],
        'yt_radius' => range_field('Corner radius', 100),
        'yt_padding_x' => range_field('Horizontal padding', 80),
        'yt_padding_y' => range_field('Vertical padding', 40),
        'yt_border' => range_field('Border width', 12),
    ];
}

/** Independently registered types. Only metadata and template references
 * from the installed theme are used at runtime; no theme files are copied,
 * rewritten, bundled or patched. */
function schema_from($native, string $name, string $title): array {
    return [
        'file' => __FILE__,
        'name' => $name,
        'title' => $title,
        'group' => $native->group ?? '',
        'element' => (bool) ($native->element ?? false),
        'container' => (bool) ($native->container ?? false),
        'width' => (int) ($native->width ?? 500),
        'fields' => $native->fields,
        'fieldset' => $native->fieldset,
        'defaults' => $native->defaults,
        'templates' => $native->templates,
        'transforms' => $native->transforms,
        'updates' => [],
    ];
}

function build_types($nativeParent, $nativeItem, string $icon): ?array {
    if (!template_contract($nativeParent) || !template_contract($nativeItem) ||
        ($nativeParent->name ?? '') !== 'button' || ($nativeItem->name ?? '') !== 'button_item' ||
        empty($nativeParent->element) || empty($nativeParent->container) ||
        ($nativeParent->fields['content']['type'] ?? '') !== 'content-items' ||
        ($nativeParent->fields['content']['item'] ?? '') !== 'button_item' ||
        !isset($nativeItem->fields['content'], $nativeItem->fields['link'], $nativeItem->fields['icon'], $nativeItem->fields['button_style']) ||
        !is_callable($nativeItem->transforms['render'] ?? null)) return null;

    $parent = schema_from($nativeParent, PARENT_TYPE, 'YT Buttons');
    $parent['group'] = 'multiple items';
    $parent['icon'] = $icon;
    $parent['iconSmall'] = $icon;
    $parent['fields']['content']['item'] = ITEM_TYPE;
    $parent['placeholder'] = ['children' => [['type' => ITEM_TYPE]]];

    $item = schema_from($nativeItem, ITEM_TYPE, 'YT Button');
    $item['placeholder'] = ['props' => [
        'content' => 'Button', 'link' => '#', 'button_style' => 'default',
    ]];

    $fields = design_fields();
    if (array_intersect_key($fields, $item['fields'])) return null;
    $item['fields'] += $fields;
    $item['defaults'] += design_defaults();

    // Insert the custom tab directly after Settings, preserving native editor controls.
    $tabs = $item['fieldset']['default']['fields'];
    $settings = [];
    foreach ($tabs as $i => $tab) {
        if (is_array($tab) && ($tab['title'] ?? '') === 'Settings') $settings[] = $i;
    }
    if (count($settings) !== 1) return null;
    array_splice($tabs, $settings[0] + 1, 0, [[
        'title' => 'Design',
        'fields' => array_keys($fields),
    ]]);
    $item['fieldset']['default']['fields'] = $tabs;

    $nativeRender = $item['transforms']['render'];
    $item['transforms']['render'] = static function ($node, $params) use ($nativeRender) {
        if ($nativeRender($node, $params) === false) return false;
        render_design($node, $params);
        return true;
    };
    $nativeParentRender = $parent['transforms']['render'] ?? null;
    if ($nativeParentRender !== null && !is_callable($nativeParentRender)) return null;
    $parent['transforms']['render'] = static function ($node, $params) use ($nativeParentRender) {
        if ($nativeParentRender && $nativeParentRender($node, $params) === false) return false;
        $node->attrs['class'] = (array) ($node->attrs['class'] ?? []);
        $node->attrs['class'][] = 'yt-buttons-group';
        return true;
    };

    return [PARENT_TYPE => $parent, ITEM_TYPE => $item];
}
