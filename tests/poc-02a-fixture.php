<?php
// SPDX-License-Identifier: GPL-3.0-only
// Synthetic stubs, NOT a real WordPress/YOOtheme integration test.
define('ABSPATH', '/synthetic/');
function add_action(...$args) {}
function __($s, $domain = '') { return $GLOBALS['ytb_test_locale_map'][$s] ?? $s; }
function wp_strip_all_tags($v) { return strip_tags($v); }
function esc_html($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function esc_attr($v) { return esc_html($v); }
function esc_url($v, $protocols) {
    $scheme = parse_url($v, PHP_URL_SCHEME);
    return $scheme && !in_array(strtolower($scheme), $protocols, true) ? '' : esc_attr($v);
}
require __DIR__ . '/../poc/yt-buttons/yt-buttons.php';
use function YTButtons\button_style;
use function YTButtons\button_markup;
use function YTButtons\color;
use function YTButtons\group_style;
use function YTButtons\number;
use function YTButtons\register_elements;

$count = 0;
function check($ok, string $message): void {
    global $count;
    ++$count;
    if (!$ok) { fwrite(STDERR, "FAIL: $message\n"); exit(1); }
}
function contains($value, $fragment): bool { return strpos($value, $fragment) !== false; }

$dir = __DIR__ . '/../poc/yt-buttons';
$parent = require $dir . '/elements/buttons/element.php';
$item = require $dir . '/elements/item/element.php';
check($parent['name'] === 'yt_buttons' && $parent['element'] && $parent['container'], 'independent parent element');
check($item['name'] === 'yt_buttons_item' && empty($item['element']), 'independent item type');
check($parent['fields']['content']['item'] === $item['name'], 'item editor relation');
check($parent['placeholder']['children'][0]['type'] === $item['name'], 'placeholder child');
foreach ([$parent, $item] as $schema) {
    foreach ($schema['templates'] as $path) check(is_file($path), 'template exists');
    foreach ($schema['defaults'] as $key => $unused) check(isset($schema['fields'][$key]), 'default has field: ' . $key);
    $walk = static function ($fields) use (&$walk, $schema) {
        foreach ($fields as $field) {
            if (is_array($field)) $walk($field['fields']);
            else check(isset($schema['fields'][$field]), 'fieldset field exists: ' . $field);
        }
    };
    $walk($schema['fieldset']['default']['fields']);
}
$fake = new class {
    public $types = ['button' => 'native-parent', 'button_item' => 'native-item'];
    public function addType($name, $path) { $this->types[$name] = $path; }
};
register_elements($fake);
check(count($fake->types) === 4 && $fake->types['button'] === 'native-parent' && $fake->types['button_item'] === 'native-item', 'registration leaves originals untouched');
check(is_file($fake->types['yt_buttons']) && is_file($fake->types['yt_buttons_item']), 'registered paths exist');
check($GLOBALS['yt_buttons_status'] === 'elements_registered', 'registration status');
register_elements(new stdClass());
check($GLOBALS['yt_buttons_status'] === 'builder_api_unavailable', 'missing API guarded');
$base = button_style([]);
check(!contains($base, '--ytb-bg:'), 'default uses theme colors');
check(contains($base, '--ytb-radius:12px 12px 12px 12px'), 'default corners');
$asym = button_style(['radius_tl' => 0, 'radius_tr' => '30', 'radius_br' => 100, 'radius_bl' => 4]);
check(contains($asym, '--ytb-radius:0px 30px 100px 4px'), 'independent corners in correct order');
check(contains(button_style(['color_mode' => 'custom', 'fill' => 'gradient', 'background' => '#ABC', 'gradient_end' => '#112233', 'gradient_angle' => '90']), 'linear-gradient(90deg,#abc,#112233)'), 'gradient');
check(contains(button_style(['color_mode' => 'custom', 'fill' => 'transparent']), '--ytb-bg:transparent'), 'outline-compatible fill');
check(contains(button_style(['full_width' => true]), '--ytb-width:100%'), 'full width');
check(contains(button_style(['full_width' => 'false']), '--ytb-width:auto'), 'string false is not true');
check(contains(button_style(['color_mode' => 'custom', 'hover_background' => '#abc']), '--ytb-hover-bg:#abc'), 'hover independent');
check(contains(button_style(['shadow' => 'raised']), '--ytb-shadow:0 7px'), 'raised shadow');
check(number(-10, 0, 100, 12) === 0 && number('500', 0, 100, 12) === 100, 'bounds');
foreach (['2px', [], null, '1e2', false, INF] as $x) check(number($x, 0, 100, 12) === 12, 'invalid number fallback');
foreach (['url(https://evil)', '#fff;position:fixed', '<script>', 'rgb(999,0,0)', 'rgba(0,0,0,2)', 'rgb(0,0,0,1)', [], 'red'] as $x)
    check(color($x, '#fff') === '#fff', 'invalid color fallback');
check(color('rgba(10,20,30,.4)', '#fff') === 'rgba(10,20,30,.4)', 'valid rgba');
check(color('RGB(12, 34, 56)', '#fff') === 'rgb(12,34,56)', 'valid rgb');
check(color('#AABBCCDD', '#fff') === '#aabbccdd', 'valid alpha hex');
check(!contains(button_style(['color_mode' => 'custom', 'background' => '#fff;display:none', 'gradient_angle' => '0);url(x)', 'font_weight' => '1;position:fixed']), 'display:none'), 'untrusted style injection rejected');
check(group_style(['gap' => 6, 'alignment' => 'center']) === '--ytb-gap:6px;--ytb-align:center', 'group alignment and spacing');
check(group_style(['gap' => 90, 'alignment' => 'evil']) === '--ytb-gap:48px;--ytb-align:flex-start', 'group sanitized');
$a = button_markup(['content' => 'Read & learn', 'link' => '/read?a=1&b=2', 'new_tab' => true]);
check(contains($a, 'Read &amp; learn'), 'escaped label');
check(contains($a, 'href="/read?a=1&amp;b=2"'), 'escaped link');
check(contains($a, 'target="_blank" rel="noopener noreferrer"'), 'new tab safety');
check(!contains(button_markup(['content' => '<img src=x onerror=alert(1)>Read']), '<img'), 'no HTML in label');
check(button_markup(['content' => '']) === '', 'empty label not rendered');
check(strpos(button_markup(['link' => 'javascript:alert(1)']), '<span') === 0, 'invalid URL is not interactive');
check(!contains(button_markup(['link' => 'data:text/html,test']), 'href='), 'data URL rejected');
check(!contains(button_markup(['link' => "https://example.test/\n"]), "\n"), 'control chars removed');
check(button_markup(['content' => 'Read', 'link' => '/read'], false) === '<a href="/read">Read</a>', 'unstyled content representation');
check(button_style([]) === $base, 'other designs do not mutate defaults');
echo "POC-02A: $count checks passed.\n";
