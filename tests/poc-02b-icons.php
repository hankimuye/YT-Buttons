<?php
// SPDX-License-Identifier: GPL-3.0-only
// Existing synthetic regression fixture plus targeted icon checks.
require __DIR__ . '/poc-02a-fixture.php';
$inherited = $count;

check($item['fields']['icon']['type'] === 'icon', 'native icon picker');
check(in_array('icon', $item['fieldset']['default']['fields'][0]['fields'], true), 'picker in Content tab');
foreach (['icon_position', 'icon_size', 'icon_gap'] as $key) {
    check(strpos($item['fields'][$key]['enable'], 'icon') === 0, 'control only enabled with icon: ' . $key);
}
check(!contains(\YTButtons\button_markup(['content' => 'Original', 'link' => '/read']), 'uk-icon='), 'existing button has no icon');
check(!contains(\YTButtons\button_markup(['icon' => '', 'content' => 'Original']), 'ytb-custom-label'), 'cleared icon preserves plain label');
$left = \YTButtons\button_markup(['icon' => 'star', 'content' => 'Read & learn', 'link' => '/read']);
$right = \YTButtons\button_markup(['icon' => 'arrow-right', 'icon_position' => 'right', 'icon_size' => '28', 'icon_gap' => 14, 'content' => 'Read & learn', 'link' => '/read']);
check(contains($left, 'uk-icon="icon: star; width: 20; height: 20"'), 'default icon size');
check(contains($left, 'class="ytb-custom-icon"') && contains($left, 'class="ytb-custom-label"'), 'icon and label inside button');
check(strpos($left, 'class="ytb-custom-icon"') < strpos($left, 'class="ytb-custom-label"'), 'left icon first');
check(strpos($right, 'class="ytb-custom-icon"') > strpos($right, 'class="ytb-custom-label"'), 'right icon last');
check(contains($right, 'uk-icon="icon: arrow-right; width: 28; height: 28"'), 'selected icon and size');
check(contains($right, '--ytb-icon-gap:14px'), 'spacing set independently');
check(contains($right, 'aria-hidden="true"') && contains($right, 'Read &amp; learn'), 'decorative icon hidden, visible accessible label retained');
check(contains($right, 'href="/read"'), 'link unchanged');
check(substr_count($right, '<a ') === 1 && substr_count($right, '</a>') === 1, 'no nested link');
foreach (['yti-lucide-arrow-up-right', 'yti-tabler-outline-book', 'yti-tabler-filled-heart', 'yti-custom-12345678-1234-4abc-8def-123456789abc'] as $id) {
    check(contains(\YTButtons\button_markup(['icon' => $id]), 'uk-icon="icon: ' . $id . ';'), 'optional YT Icons registry ID preserved');
}
foreach (['star; width: 999', 'a" onclick="alert(1)', '<svg onload="alert(1)">', 'https://example.test/x.svg', "star\n", [], new stdClass(), str_repeat('a', 129)] as $bad) {
    check(!contains(\YTButtons\button_markup(['icon' => $bad]), 'uk-icon='), 'malformed icon rejected');
}
check(contains(\YTButtons\button_markup(['icon' => 'star', 'icon_size' => 500]), 'width: 72; height: 72'), 'size clamped high');
check(contains(\YTButtons\button_markup(['icon' => 'star', 'icon_size' => 0]), 'width: 12; height: 12'), 'size clamped low');
check(contains(\YTButtons\button_markup(['icon' => 'star', 'icon_size' => '20; color:red']), 'width: 20; height: 20'), 'malformed size defaults safely');
check(contains(\YTButtons\button_markup(['icon' => 'star', 'icon_gap' => -5]), '--ytb-icon-gap:0px'), 'spacing clamped low');
check(contains(\YTButtons\button_markup(['icon' => 'star', 'icon_gap' => '100']), '--ytb-icon-gap:40px'), 'spacing clamped high');
$invalidPosition = \YTButtons\button_markup(['icon' => 'star', 'icon_position' => 'invalid']);
check(strpos($invalidPosition, 'class="ytb-custom-icon"') < strpos($invalidPosition, 'class="ytb-custom-label"'), 'position falls back to left');
check(\YTButtons\button_markup(['icon' => 'star', 'content' => 'Read', 'link' => '/read'], false) === '<a href="/read">Read</a>', 'unstyled content representation remains text only');
check(\YTButtons\button_markup(['icon' => 'star', 'content' => '']) === '', 'icon-only still does not render unnamed button');
check(!contains(\YTButtons\button_markup(['icon' => 'star', 'link' => 'javascript:alert(1)']), 'href='), 'unsafe link remains rejected');
$css = file_get_contents($dir . '/buttons.css');
check(contains($css, 'gap: var(--ytb-icon-gap, 8px);'), 'icon gap applied');
check(contains($css, '.ytb-custom-group .ytb-custom-icon') && contains($css, 'color: inherit;'), 'scoped icon inherits text color');
echo 'POC-02B: ' . ($count - $inherited) . " targeted icon checks passed; $count total.\n";
