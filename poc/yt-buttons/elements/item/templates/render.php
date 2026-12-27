<?php
// SPDX-License-Identifier: GPL-3.0-only
// Preserve builder-provided preview attributes on the item wrapper.
$markup = \YTButtons\button_markup($props);
if ($markup === '') return;
$wrapper = $this->el('div', [
    'class' => 'ytb-custom-item',
    'style' => ['width:' . (\YTButtons\enabled($props['full_width'] ?? false) ? '100%' : 'auto')],
]);
echo $wrapper($props, $attrs, $markup);
