<?php
// SPDX-License-Identifier: GPL-3.0-only
// Synthetic contract fixture. No commercial theme source is required.
require __DIR__ . '/../yt-buttons-poc-01b/design.php';
require __DIR__ . '/../yt-buttons-poc-01b/element.php';

use const YTButtonsPoc\PARENT_TYPE;
use const YTButtonsPoc\ITEM_TYPE;
use function YTButtonsPoc\build_types;
use function YTButtonsPoc\design_values;
use function YTButtonsPoc\render_design;

$count = 0;
function check($truth, string $message): void {
    global $count;
    if (!$truth) throw new RuntimeException($message);
    ++$count;
}
function fixture(string $name): object {
    $base = [
        'name' => $name, 'element' => false, 'container' => false, 'group' => '',
        'width' => 500, 'defaults' => [], 'templates' => ['render' => __FILE__, 'content' => __FILE__],
        'fields' => [], 'fieldset' => ['default' => ['type' => 'tabs', 'fields' => [
            ['title' => 'Content', 'fields' => ['content']],
            ['title' => 'Settings', 'fields' => []],
        ]]],
        'transforms' => [],
    ];
    if ($name === 'button') {
        $base['element'] = $base['container'] = true;
        $base['fields']['content'] = ['type' => 'content-items', 'item' => 'button_item'];
    } else {
        $base['fields'] = ['content' => ['source' => true], 'link' => ['type' => 'link'],
            'icon' => ['type' => 'icon'], 'button_style' => ['type' => 'select']];
        $base['transforms']['render'] = static function ($node, $params) {
            return !empty($node->props['link']);
        };
    }
    return (object) $base;
}

$p = fixture('button');
$i = fixture('button_item');
$beforeP = (array) $p;
$beforeI = (array) $i;
$types = build_types($p, $i, '/element.svg');
check(is_array($types), 'valid fixture accepted');
check(array_keys($types) === [PARENT_TYPE, ITEM_TYPE], 'distinct types');
check($types[PARENT_TYPE]['fields']['content']['item'] === ITEM_TYPE, 'custom item ref');
check($types[PARENT_TYPE]['placeholder']['children'][0]['type'] === ITEM_TYPE, 'custom placeholder');
check($types[PARENT_TYPE]['element'] && $types[PARENT_TYPE]['container'], 'parent library/container');
check($types[ITEM_TYPE]['fieldset']['default']['fields'][2]['title'] === 'Design', 'design tab');
check($types[ITEM_TYPE]['fields']['link'] === $i->fields['link'], 'native link control retained');
check($types[ITEM_TYPE]['templates'] === $i->templates, 'native rendering references');
check((array) $p === $beforeP && (array) $i === $beforeI, 'native type objects unchanged');
check($types[ITEM_TYPE]['defaults']['yt_mode'] === 'solid', 'initial solid mode');
$bad = clone $p;
$bad->fields['content']['item'] = 'another_type';
check(build_types($bad, $i, '') === null, 'reject unsupported schema');
$bad = clone $i;
$bad->fields['yt_mode'] = ['type' => 'text'];
check(build_types($p, $bad, '') === null, 'reject collision');

$parent = (object) ['type' => PARENT_TYPE, 'attrs' => ['class' => ['own-class']]];
$types[PARENT_TYPE]['transforms']['render']($parent, []);
check(in_array('yt-buttons-group', $parent->attrs['class'], true), 'parent scope');
check(in_array('own-class', $parent->attrs['class'], true), 'existing parent class preserved');
function item(array $extra): object {
    return (object) ['type' => ITEM_TYPE,
        'props' => $extra + ['button_style' => 'primary', 'content' => 'Example', 'link' => '/destination'],
        'attrs' => ['class' => ['existing'], 'style' => ['margin:1px;']]];
}
$a = item(['yt_mode' => 'solid', 'yt_color' => '#123456', 'yt_radius' => '19']);
$b = item(['yt_mode' => 'outline', 'yt_color' => '#aabbcc', 'yt_radius' => 3]);
$c = item(['yt_mode' => 'theme']);
$oldC = (array) $c;
$callback = $types[ITEM_TYPE]['transforms']['render'];
foreach ([$a, $b, $c] as $node) check($callback($node, ['parent' => $parent]) === true, 'render usable link');
check(in_array('yt-buttons-solid', $a->attrs['class'], true), 'solid class');
check(in_array('yt-buttons-outline', $b->attrs['class'], true), 'outline class');
check(in_array('--yt-button-color:#123456;', $a->attrs['style'], true), 'solid color');
check(in_array('--yt-button-color:#aabbcc;', $b->attrs['style'], true), 'outline color');
check(in_array('--yt-button-radius:19px;', $a->attrs['style'], true), 'first radius');
check(in_array('--yt-button-radius:3px;', $b->attrs['style'], true), 'second radius');
check(in_array('margin:1px;', $a->attrs['style'], true), 'existing style preserved');
check($a->props['link'] === '/destination' && $a->props['content'] === 'Example', 'link/label unchanged');
check((array) $c === $oldC, 'theme appearance unmodified');
$missing = item(['yt_mode' => 'solid', 'link' => '']);
check($callback($missing, ['parent' => $parent]) === false, 'native validation retained');
$native = item(['yt_mode' => 'solid']);
$native->type = 'button_item';
$snapshot = (array) $native;
render_design($native, ['parent' => $parent]);
check((array) $native === $snapshot, 'native item unaffected');
$other = item(['yt_mode' => 'solid']);
$snapshot = (array) $other;
render_design($other, ['parent' => (object) ['type' => 'button']]);
check((array) $other === $snapshot, 'non-custom parent unaffected');
$d = design_values(['yt_color' => '#123;display:none', 'yt_text' => 'url(javascript:bad)', 'yt_radius' => '999', 'yt_padding_x' => '1;z-index:999']);
check($d['yt_color'] === '#245f9c' && $d['yt_text'] === '', 'reject CSS injection');
check($d['yt_radius'] === 12 && $d['yt_padding_x'] === 24, 'reject malformed dimensions');
check(design_values(['yt_color' => 'rgb(25, 30, 45)'])['yt_color'] === '#191e2d', 'opaque RGB');
check(design_values(['yt_mode' => ['solid']])['yt_mode'] === 'theme', 'malformed mode becomes native');
check(design_values(['yt_radius' => 0])['yt_radius'] === 0, 'zero radius valid');
check(design_values(['yt_color' => '#aBc'])['yt_color'] === '#aabbcc', 'short hex canonical');
echo "PASS: $count fixture checks\n";
