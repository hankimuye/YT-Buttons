<?php
// SPDX-License-Identifier: GPL-3.0-only
require __DIR__ . '/../poc/yt-buttons-poc-01a/schema.php';

use const YTButtonsPoc\FIELD;
use const YTButtonsPoc\SAMPLE;
use function YTButtonsPoc\add_probe_field;
use function YTButtonsPoc\summarize_type;

$checks = 0;
function check($condition, string $message): void {
    global $checks;
    ++$checks;
    if (!$condition) {
        fwrite(STDERR, "FAIL: $message\n");
        exit(1);
    }
}
$base = [
    'name' => 'button_item',
    'fields' => [
        'content' => ['type' => 'text', 'default' => 'private sample'],
        'button_style' => ['type' => 'select', 'options' => ['Primary' => 'primary']],
    ],
    'fieldset' => ['default' => ['fields' => ['content', 'button_style']]],
    'defaults' => ['button_style' => 'primary'],
    'transforms' => ['render' => static function () {}],
    'templates' => ['render' => '/private/theme/path.php'],
];
$status = '';
$out = add_probe_field($base, $status);
check($status === 'candidate_added', 'flat schema accepted');
check(isset($out['fields'][FIELD]), 'probe field declared');
check($out['fields'][FIELD]['options']['Sample preset (test only)'] === SAMPLE, 'stable sample ID');
check($out['fieldset']['default']['fields'] === ['content', 'button_style', FIELD], 'field appended');
check($out['fields']['button_style'] === $base['fields']['button_style'], 'native field unchanged');
check($out['defaults'] === $base['defaults'], 'native defaults unchanged');
check($out['templates'] === $base['templates'], 'native templates unchanged');
check($out['transforms'] === $base['transforms'], 'native transforms unchanged');
check(add_probe_field($out, $status) === $out && $status === 'field_already_exists', 'idempotent');

$tabs = $base;
$tabs['fieldset']['default'] = [
    'type' => 'tabs',
    'fields' => [
        ['title' => 'Content', 'fields' => ['content']],
        ['title' => 'Settings', 'fields' => [['type' => 'group', 'fields' => ['button_style']]]],
    ],
];
$out = add_probe_field($tabs, $status);
check($status === 'candidate_added', 'tab schema accepted');
check($out['fieldset']['default']['fields'][0] === $tabs['fieldset']['default']['fields'][0], 'untouched other tab');
check($out['fieldset']['default']['fields'][1]['fields'][1] === FIELD, 'style tab selected');
foreach (['grid', 'button', 'panel', 'button-item'] as $name) {
    $fixture = $base;
    $fixture['name'] = $name;
    check(add_probe_field($fixture, $status) === $fixture && $status === 'not_target', "untouched non-target: $name");
}
foreach ([[], ['type' => 'unknown', 'fields' => []], ['type' => 'tabs', 'fields' => ['bad']]] as $set) {
    $fixture = $base;
    $fixture['fieldset']['default'] = $set;
    check(add_probe_field($fixture, $status) === $fixture && $status === 'unsupported_schema', 'unknown schema unchanged');
}
$fixture = $base;
$fixture['fieldset']['default']['fields'][] = FIELD;
check(add_probe_field($fixture, $status) === $fixture && $status === 'reference_already_exists', 'existing reference unchanged');
$summary = summarize_type($base);
$serial = json_encode($summary);
check($summary['fields']['button_style']['options_count'] === 1, 'native button style options counted');
check($summary['transform_keys'] === ['render'], 'transform key captured');
check(strpos($serial, 'private sample') === false, 'no field values captured');
check(strpos($serial, '/private/theme/path.php') === false, 'no template paths captured');
check(strpos($serial, 'Primary') === false, 'no option labels captured');
echo "PASS: $checks fixture checks\n";
