<?php
// SPDX-License-Identifier: GPL-3.0-only
$wrapper = $this->el('div');
echo $wrapper($props, $attrs);
?>
<div class="ytb-custom-group" style="<?= esc_attr(\YTButtons\group_style($props)) ?>">
    <?php foreach ($children as $child) echo $builder->render($child); ?>
</div>
<?= $wrapper->end() ?>
