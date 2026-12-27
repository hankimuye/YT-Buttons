<?php
// SPDX-License-Identifier: GPL-3.0-only
// Original, synthetic theme palettes. No commercial stylesheet dependency.
ob_start();
require __DIR__ . '/poc-02d-theme-colors.php';
ob_end_clean();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><title>Theme color inheritance</title>
<style>
<?= $css ?>
/* Theme fixture deliberately loaded after plugin CSS. */
.uk-button {display:inline-block;padding:0 40px;border:none;}
.uk-button-default {background-color:#ece4c9;color:#472e1c;border:3px solid #96845e;}
.uk-button-primary {background-color:#094862;color:#fff;border:0;}
.uk-button-default.uk-active {background-color:#ae926b;color:#000;border-color:#312111;}
.alt-palette .uk-button-default {background-color:#cec7ec;color:#29214f;border-color:#8277aa;}
.alt-palette .uk-button-primary {background-color:#70295a;color:#fff;}
.inverse .uk-button-default {background-color:#451f07;color:#fff;border-color:#d29e70;}
</style></head>
<body>
<a id="native" class="uk-button uk-button-default" href="/native">Native</a>
<div class="ytb-custom-group">
<?= \YTButtons\button_markup(['content'=>'Default','link'=>'/default','radius_tl'=>54,'border_width'=>2,'padding_y'=>9,'padding_x'=>13]) ?>
<?= \YTButtons\button_markup(['content'=>'Primary','link'=>'/primary','theme_palette'=>'primary']) ?>
<?= \YTButtons\button_markup(['content'=>'Custom','link'=>'/custom','color_mode'=>'custom','background'=>'#dd3344','foreground'=>'#fff','border_color'=>'#762122','hover_background'=>'#000000','hover_foreground'=>'#ffff00']) ?>
</div>
<div class="inverse"><div class="ytb-custom-group">
<?= \YTButtons\button_markup(['content'=>'Inverse','link'=>'/inverse']) ?>
</div></div>
<script>
(() => {
    const get = h => document.querySelector('a[href="' + h + '"]');
    const style = (el,p) => getComputedStyle(el)[p];
    const assert = (ok,msg) => {if (!ok) throw Error(msg);};
    const normal = get('/default'), primary = get('/primary'), native = get('/native'), custom = get('/custom'), inverse = get('/inverse');
    try {
        assert(style(normal,'backgroundColor') === style(native,'backgroundColor'), 'default inherits theme background');
        assert(style(normal,'color') === style(native,'color'), 'default inherits theme foreground');
        assert(style(normal,'borderTopColor') === style(native,'borderTopColor'), 'default inherits border color');
        assert(style(normal,'borderTopWidth') === '2px' && style(native,'borderTopWidth') === '3px', 'independent geometry');
        assert(style(normal,'borderTopLeftRadius') === '54px' && style(normal,'paddingTop') === '9px', 'shape and padding');
        assert(style(primary,'backgroundColor') === 'rgb(9, 72, 98)', 'primary palette');
        assert(style(inverse,'backgroundColor') === 'rgb(69, 31, 7)' && style(inverse,'color') === 'rgb(255, 255, 255)', 'inverse palette');
        assert(style(custom,'backgroundColor') === 'rgb(221, 51, 68)' && style(custom,'borderTopColor') === 'rgb(118, 33, 34)', 'custom colors');
        normal.classList.add('uk-active');
        assert(style(normal,'backgroundColor') === 'rgb(174, 146, 107)' && style(normal,'borderTopColor') === 'rgb(49, 33, 17)', 'theme active state');
        normal.classList.remove('uk-active');
        document.body.classList.add('alt-palette');
        assert(style(normal,'backgroundColor') === 'rgb(206, 199, 236)' && style(normal,'backgroundColor') === style(native,'backgroundColor'), 'theme switch propagates automatically');
        assert(style(primary,'backgroundColor') === 'rgb(112, 41, 90)', 'primary switch');
        assert(style(custom,'backgroundColor') === 'rgb(221, 51, 68)', 'custom remains unchanged');
        assert(style(normal,'borderTopLeftRadius') === '54px', 'theme switch preserves shape');
        normal.focus();
        assert(document.activeElement === normal && normal.matches(':focus-visible'), 'keyboard focus');
        assert(style(normal,'outlineStyle') === 'solid' && style(normal,'outlineWidth') === '2px', 'visible focus ring');
        assert(style(normal,'boxShadow').includes('rgb(17, 17, 17)'), 'contrasting focus shadow');
        document.body.dataset.result = 'pass';
    } catch (e) { document.body.dataset.result = 'fail'; document.body.append(e.message); }
})();
</script></body></html>
