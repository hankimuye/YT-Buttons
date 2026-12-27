<?php
// SPDX-License-Identifier: GPL-3.0-only
require __DIR__ . '/poc-02c-icon-only.php';
$prior = $count;

check($item['defaults']['color_mode'] === 'theme', 'theme default');
check($item['defaults']['theme_palette'] === 'default', 'native Default palette');
check($item['fields']['color_mode']['options']['Custom colors'] === 'custom', 'explicit custom opt-in');
check($item['fields']['theme_palette']['enable'] === "color_mode != 'custom'", 'theme style control conditional');
foreach (['fill','background','foreground','border_color','hover_background','hover_foreground','hover_border','gradient_end','gradient_angle'] as $field) {
    check(contains($item['fields'][$field]['enable'], "color_mode == 'custom'"), 'requires opt-in: ' . $field);
}
$theme = \YTButtons\button_markup(['content' => 'Use theme']);
check(contains($theme, 'ytb-theme-colors uk-button uk-button-default'), 'default native UIkit style classes');
check(!contains($theme, 'ytb-custom-colors'), 'no custom class by default');
foreach (['--ytb-bg:', '--ytb-fg:', '--ytb-border:', '--ytb-hover-bg:', '--ytb-hover-fg:', '--ytb-hover-border:'] as $key) {
    check(!contains($theme, $key), 'theme never compiles ' . $key);
}
foreach (['default','primary','secondary','danger'] as $variant) {
    check(contains(\YTButtons\button_markup(['theme_palette' => $variant]), 'uk-button-' . $variant . '"'), 'theme variant ' . $variant);
}
check(contains(\YTButtons\button_markup(['theme_palette' => 'primary x" onclick="alert(1)']), 'uk-button-default"'), 'invalid variant defaults safely');
foreach ([null, false, true, 'Custom', 'custom;evil', [], ''] as $mode) {
    check(\YTButtons\color_mode(['color_mode' => $mode]) === 'theme', 'invalid mode cannot opt in');
}
$legacy = ['background' => '#ff0000','foreground' => '#000','border_color' => '#ff00ff','fill' => 'gradient','hover_background' => '#ff0000'];
check(!contains(\YTButtons\button_style($legacy), '#ff0000'), 'older item without mode follows theme');
$custom = array_replace($legacy, ['color_mode' => 'custom', 'fill' => 'solid']);
$c = \YTButtons\button_markup($custom);
check(contains($c, 'ytb-custom-colors'), 'custom mode scope');
check(!contains($c, 'uk-button-') && !contains($c, 'ytb-theme-colors'), 'custom isolated from theme palette');
check(contains($c, '--ytb-bg:#ff0000') && contains($c, '--ytb-fg:#000'), 'saved explicit custom colors restored');
check(contains($c, '--ytb-border:#ff00ff') && contains($c, '--ytb-hover-bg:#ff0000'), 'custom border and hover colors emitted');
$back = \YTButtons\button_markup(array_replace($custom, ['color_mode'=>'theme', 'theme_palette'=>'secondary']));
check(contains($back, 'uk-button-secondary') && !contains($back, '#ff0000'), 'switch back to theme ignores inactive color fields');
$round = \YTButtons\button_markup(['theme_palette'=>'primary','radius_tl'=>80,'border_width'=>5,'padding_x'=>20,'icon'=>'star','icon_only'=>true]);
check(contains($round, '--ytb-radius:80px 12px 12px 12px'), 'theme preserves corner control');
check(contains($round, '--ytb-border-width:5px'), 'theme preserves border thickness setting');
check(contains($round, '--ytb-padding:12px 20px'), 'theme preserves padding');
check(contains($round, 'ytb-icon-only') && contains($round, 'uk-button-primary'), 'theme icon-only');
check(\YTButtons\button_markup(['color_mode'=>'custom','content'=>'Read','link'=>'/read'], false)==='<a href="/read">Read</a>', 'unstyled content unchanged');
echo 'POC-02D: ' . ($count - $prior) . " targeted color checks passed; $count total.\n";
