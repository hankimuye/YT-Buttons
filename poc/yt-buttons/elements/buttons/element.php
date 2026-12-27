<?php
// SPDX-License-Identifier: GPL-3.0-only
return [
    'name' => 'yt_buttons',
    'title' => 'YT Buttons',
    'group' => 'multiple items',
    'icon' => '${url:icon.svg}',
    'iconSmall' => '${url:icon.svg}',
    'element' => true,
    'container' => true,
    'width' => 500,
    'defaults' => ['gap' => 10, 'alignment' => 'left', 'margin_top' => 'default', 'margin_bottom' => 'default'],
    'placeholder' => ['children' => [['type' => 'yt_buttons_item']]],
    'templates' => [
        'render' => __DIR__ . '/templates/render.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'fields' => [
        'content' => ['label' => 'Buttons', 'type' => 'content-items', 'title' => 'content', 'item' => 'yt_buttons_item'],
        'gap' => ['label' => 'Space between buttons (px)', 'type' => 'range', 'attrs' => ['type' => 'number', 'min' => 0, 'max' => 48, 'step' => 1]],
        'alignment' => ['label' => 'Alignment', 'type' => 'select', 'options' => ['Left' => 'left', 'Center' => 'center', 'Right' => 'right']],
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
    ],
    'fieldset' => ['default' => ['type' => 'tabs', 'fields' => [
        ['title' => 'Content', 'fields' => ['content']],
        ['title' => 'Layout', 'fields' => ['gap', 'alignment', 'margin_top', 'margin_bottom']],
    ]]],
];
