<?php
// SPDX-License-Identifier: GPL-3.0-only
// Generate a self-contained synthetic browser fixture; no theme or WP required.
ob_start();
require __DIR__ . '/poc-02c-icon-only.php';
ob_end_clean();
$circle = [
    'content' => 'Search', 'icon' => 'search', 'icon_only' => true, 'link' => '/find', 'color_mode' => 'custom',
    'padding_x' => 10, 'padding_y' => 10, 'radius_tl' => 100, 'radius_tr' => 100,
    'radius_bl' => 100, 'radius_br' => 100,
];
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>YT Buttons synthetic browser check</title><style><?= $css ?></style></head>
<body><main class="ytb-custom-group">
<?= \YTButtons\button_markup($circle) ?>
<?= \YTButtons\button_markup(['content' => 'Regular', 'link' => '/regular']) ?>
</main>
<script>
(() => {
    const button = document.querySelector('.ytb-icon-only');
    const icon = button.querySelector('.ytb-custom-icon');
    const label = button.querySelector('.ytb-icon-only-label');
    const assert = (ok, message) => { if (!ok) throw Error(message); };
    const width = el => el.getBoundingClientRect().width;
    try {
        assert(width(label) > 1, 'visible fallback before SVG');
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', '20'); svg.setAttribute('height', '20');
        svg.setAttribute('viewBox', '0 0 20 20');
        icon.appendChild(svg);
        assert(width(label) === 1 && label.getBoundingClientRect().height === 1, 'label clipped');
        const b = button.getBoundingClientRect();
        assert(b.width === b.height && b.width === 42, 'square circular button');
        assert(button.getAttribute('aria-label') === 'Search' && icon.getAttribute('aria-hidden') === 'true', 'accessible name');
        assert(width(document.querySelector('a[href="/regular"]')) > 24, 'normal button');
        svg.remove();
        assert(width(label) > 1, 'visible fallback restored');
        document.body.dataset.result = 'pass';
    } catch (e) {
        document.body.dataset.result = 'fail';
        document.body.append(e.message);
    }
})();
</script></body></html>
