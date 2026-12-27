<?php
// SPDX-License-Identifier: GPL-3.0-only
// Original, synthetic fixtures only. No commercial theme source is needed.
require __DIR__ . '/../poc/yt-buttons-poc-01b/design.php';

use const YTButtonsPocB\FIELD;
use const YTButtonsPocB\SAMPLE;
use const YTButtonsPocB\SAMPLE_CLASS;
use function YTButtonsPocB\validate_design;
use function YTButtonsPocB\compile_sample;
use function YTButtonsPocB\contrasting_text;
use function YTButtonsPocB\safe_design;
use function YTButtonsPocB\default_design;
use function YTButtonsPocB\extend_editor_type;
use function YTButtonsPocB\decorate_button;

$count = 0;
function check($ok, string $message): void {
    global $count;
    ++$count;
    if (!$ok) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}

$design = validate_design('Ocean Blue', '#125C8A', '24');
check($design === ['name' => 'Ocean Blue', 'background' => '#125c8a', 'radius' => 24], 'normalize valid design');
check(validate_design('Élan', '#abcdef', 0)['radius'] === 0, 'Unicode name and zero radius');
check(validate_design('Pill', '#ffffff', 100)['radius'] === 100, 'maximum radius');
foreach ([['a', '#0000', 2], ['a', '#000000;url(x)', 2], ['a', '#000000', '2px'], ['a', '#000000', -1], ['a', '#000000', 101], ['a', '#000000', true], ['a', '#000000', '1e2'], ['a', '#000000', '03'], ['<img>', '#000000', 2], ['', '#000000', 2], [[], '#000000', 2], ['a', [], 2]] as $bad) {
    check(validate_design(...$bad) === null, 'invalid design rejected');
}
check(safe_design(['name' => '<script>', 'background' => 'bad', 'radius' => 1000]) === default_design(), 'corrupt stored data falls back');
check(contrasting_text('#ffffff') === '#000000' && contrasting_text('#000000') === '#ffffff', 'contrast chooses light/dark text');
$css = compile_sample($design);
check(strpos($css, 'a.el-content.uk-button.' . SAMPLE_CLASS . '{') === 0, 'CSS scope is fixed');
check(strpos($css, 'background-color:#125c8a;') !== false && strpos($css, 'border-radius:24px;') !== false, 'CSS contains sample values');
check(compile_sample($design) === $css, 'compile deterministic');
$renamed = $design;
$renamed['name'] = 'Renamed';
check(compile_sample($renamed) === $css, 'rename does not affect styling');
$changed = $design;
$changed['background'] = '#e8b82f';
$changed['radius'] = 0;
$css2 = compile_sample($changed);
check(strpos($css2, 'border-radius:0px;') !== false && strpos($css2, 'background-color:#e8b82f;') !== false, 'central changes compiled');

$schema = [
    'name' => 'button_item',
    'fields' => [
        'content' => ['type' => 'text'],
        'button_style' => ['type' => 'select', 'options' => ['Basic' => 'default', 'Accent' => 'primary']],
        'class' => ['type' => 'text'],
    ],
    'defaults' => ['button_style' => 'default'],
    'fieldset' => ['default' => ['type' => 'tabs', 'fields' => [
        ['title' => 'Text', 'fields' => ['content']],
        ['title' => 'Design', 'fields' => [
            ['type' => 'group', 'fields' => ['button_style']],
            ['type' => 'group', 'fields' => ['class']],
        ]],
    ]]],
];
$status = '';
$edited = extend_editor_type($schema, 'Ocean Blue', $status);
check($status === 'added', 'native field added');
check($edited['fieldset']['default']['fields'][1]['fields'][0]['fields'] === ['button_style', FIELD], 'field next to native style');
check($edited['fields']['button_style'] === $schema['fields']['button_style'], 'native dropdown unchanged');
check($edited['defaults'] === $schema['defaults'], 'no native defaults changed');
check($edited['fields'][FIELD]['options']['Ocean Blue (sample)'] === SAMPLE, 'stable option ID');
$renamedField = extend_editor_type($schema, 'Renamed', $status);
check($renamedField['fields'][FIELD]['options']['Renamed (sample)'] === SAMPLE, 'rename preserves option reference');
check(extend_editor_type($edited, 'Name', $status) === $edited && $status === 'field_collision', 'duplicate field fails closed');
$other = $schema;
$other['name'] = 'grid_item';
check(extend_editor_type($other, 'Name', $status) === $other && $status === 'not_target', 'other elements untouched');
$unknown = $schema;
$unknown['fieldset']['default']['fields'][1]['fields'][0]['fields'] = ['class'];
check(extend_editor_type($unknown, 'Name', $status) === $unknown, 'unknown schema untouched');
$ambiguous = $schema;
$ambiguous['fieldset']['default']['fields'][0]['fields'][] = 'button_style';
check(extend_editor_type($ambiguous, 'Name', $status) === $ambiguous, 'ambiguous schema untouched');

$parent = ['parent' => (object) ['type' => 'button']];
$node = static function ($preset = SAMPLE, $style = 'primary', $type = 'button_item') {
    return (object) [
        'type' => $type,
        'props' => [FIELD => $preset, 'button_style' => $style, 'link' => '/test', 'content' => 'Label', 'icon' => 'star'],
        'attrs' => ['class' => ['existing-class'], 'id' => 'original-id'],
    ];
};
$a = $node();
$b = $node(SAMPLE, 'default');
$untouched = $node('');
$untouchedCopy = clone $untouched;
$originalProps = $a->props;
decorate_button($a, $parent);
decorate_button($b, $parent);
decorate_button($untouched, $parent);
check($a->attrs['class'] === ['existing-class', SAMPLE_CLASS] && $b->attrs['class'] === ['existing-class', SAMPLE_CLASS], 'two selected items share class');
check($untouched == $untouchedCopy, 'unselected item unchanged');
check($a->props === $originalProps && $a->attrs['id'] === 'original-id', 'native content, URL, base style and attributes preserved');
decorate_button($a, $parent);
check(count($a->attrs['class']) === 2, 'render decoration idempotent');
foreach ([$node('missing'), $node(SAMPLE, 'text'), $node(SAMPLE, ''), $node(SAMPLE, 'link-muted'), $node(SAMPLE, 'primary', 'grid_item')] as $candidate) {
    $copy = clone $candidate;
    decorate_button($candidate, $parent);
    check($candidate == $copy, 'unknown preset or non-target unchanged');
}
$candidate = $node();
$copy = clone $candidate;
decorate_button($candidate, ['parent' => (object) ['type' => 'grid']]);
check($candidate == $copy, 'non-button parent unchanged');
$candidate->attrs['class'] = 'unexpected-shape';
$copy = clone $candidate;
decorate_button($candidate, $parent);
check($candidate == $copy, 'unexpected attribute shape fails closed');
echo "PASS: $count fixture checks\n";
