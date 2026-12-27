<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YOOtheme {
    class Builder {
        public $types = [];
        public function addType($name, $file) { $this->types[$name] = $file; }
    }
    class Event {
        public static $callbacks = [];
        public static function on($name, $callback) { self::$callbacks[$name] = $callback; }
    }
    function app($id = null) { return $GLOBALS['ytb_fake_app']; }
}
namespace {
    require __DIR__ . '/poc-02d-theme-colors.php';
    $prior = $count;
    function get_template() { return 'yootheme'; }
    function wp_get_theme($name) { return $GLOBALS['ytb_fake_theme']; }
    $app = new class {
        public $builder;
        public function __construct() { $this->builder = new \YOOtheme\Builder(); }
        public function extend($class, $callback) { $callback($this->builder); }
    };
    $GLOBALS['ytb_fake_app'] = $app;
    $theme = new class {
        public $name = 'YOOtheme';
        public $version = '5.0.60';
        public $exists = true;
        public function exists() { return $this->exists; }
        public function get($key) { return $key === 'Name' ? $this->name : $this->version; }
    };
    $GLOBALS['ytb_fake_theme'] = $theme;
    foreach (['5.0.58','5.0.59','5.0.60','5.1.0'] as $v) {
        $theme->version = $v;
        $app->builder->types = [];
        \YTButtons\setup();
        check($GLOBALS['yt_buttons_status'] === 'elements_registered', 'eligible version ' . $v);
        check(count($app->builder->types) === 2, 'two custom types registered ' . $v);
        check($GLOBALS['yt_buttons_locale_hook'] === true && isset(\YOOtheme\Event::$callbacks['builder.type']), 'localization hook ' . $v);
    }
    $theme->version = '5.0.57'; \YTButtons\setup();
    check($GLOBALS['yt_buttons_status'] === 'ineligible_theme', 'old version rejected');
    $theme->version = '5.0.60'; $theme->name = 'Other theme'; \YTButtons\setup();
    check($GLOBALS['yt_buttons_status'] === 'ineligible_theme', 'wrong theme rejected');
    $theme->name = 'YOOtheme'; $theme->exists = false; \YTButtons\setup();
    check($GLOBALS['yt_buttons_status'] === 'ineligible_theme', 'missing theme rejected');
    $theme->exists = true; $GLOBALS['ytb_fake_app'] = null; \YTButtons\setup();
    check($GLOBALS['yt_buttons_status'] === 'theme_api_unavailable', 'missing app guarded');
    \YTButtons\register_elements(new class { public function addType(...$args) { throw new \RuntimeException('simulated incompatible API'); } });
    check($GLOBALS['yt_buttons_status'] === 'registration_failed', 'lazy registration exception guarded');

    $file = fopen(__DIR__ . '/../i18n/yt-buttons.tsv', 'r');
    $columns = fgetcsv($file, 0, '|', '"', '');
    $maps = [];
    while (($row = fgetcsv($file, 0, '|', '"', '')) !== false) {
        $record = array_combine($columns, $row);
        foreach (array_slice($columns, 1) as $locale) $maps[$locale][$record['English']] = $record[$locale];
    }
    fclose($file);
    $keys = [];
    function extract_ui(array $fields, bool $skipNative = false): array {
        $keys = [];
        foreach ($fields as $key => $field) {
            if (!is_array($field) || ($skipNative && in_array($key,['link','margin_top','margin_bottom'],true))) continue;
            foreach (['label','description','text','button'] as $name)
                if (isset($field[$name]) && is_string($field[$name])) $keys[] = $field[$name];
            if (isset($field['title']) && ($field['type'] ?? '') !== 'content-items') $keys[] = $field['title'];
            if (isset($field['options'])) foreach (array_keys($field['options']) as $label) if (is_string($label)) $keys[] = $label;
            if (isset($field['fields'])) $keys = array_merge($keys, extract_ui($field['fields'], $skipNative));
        }
        return $keys;
    }
    foreach ([$parent,$item] as $schema) $keys = array_merge($keys, extract_ui($schema['fields'],true), extract_ui($schema['fieldset']));
    $keys[] = $item['title'];
    $keys = array_unique(array_merge($keys, [
        'YT Buttons — Diagnostics','Diagnostic report',
        'Open the YOOtheme builder and add the YT Buttons element. Native Button elements are not modified.',
        'YT Buttons requires a compatible YOOtheme Pro installation. The builder element is unavailable if the theme or required API is missing.',
    ]));
    foreach ($maps as $locale => $map) {
        check(count(array_diff($keys,array_keys($map))) === 0, 'all UI messages translated: ' . $locale);
        check(count($map) === 74, 'catalogue has all 74 messages: ' . $locale);
        $GLOBALS['ytb_test_locale_map'] = $map;
        $localized = \YTButtons\localize_type($item);
        $localParent = \YTButtons\localize_type($parent);
        check($localized['title'] === $map['Custom button'], 'item title translated');
        check($localized['defaults'] === $item['defaults'] && $localized['placeholder'] === $item['placeholder'], 'no authored content/default translation');
        check($localized['fields']['color_mode']['options'][$map['Use theme colors']] === 'theme', 'theme enum preserved');
        check($localized['fields']['icon_position']['enable'] === $item['fields']['icon_position']['enable'], 'condition preserved');
        check($localized['fields']['link'] === $item['fields']['link'], 'native field untouched');
        check($localParent['group'] === $parent['group'], 'builder group identifier untouched');
        check($localParent['fields']['content']['title'] === 'content' && $localParent['fields']['content']['item'] === 'yt_buttons_item', 'child relation untouched');
        check($localParent['fields']['alignment']['options'][$map['Center']] === 'center', 'translated option retains value');
        check($localized['fieldset']['default']['fields'][0]['title'] === $map['Content'], 'tab translated');
        check(\YTButtons\localize_type(['name'=>'button','title'=>'Buttons']) === ['name'=>'button','title'=>'Buttons'], 'native type untouched');
        check(is_file($dir . '/languages/yt-buttons-' . $locale . '.mo'), 'MO supplied');
    }
    $GLOBALS['ytb_test_locale_map'] = ['Left'=>'Same','Right'=>'Same'];
    $collision = \YTButtons\localize_type($parent);
    check(count($collision['fields']['alignment']['options']) === 3, 'translation collision cannot drop options');
    $GLOBALS['ytb_test_locale_map'] = [];
    foreach (['nl_BE'=>'nl_NL','de_DE_formal'=>'de_DE','de_CH'=>'de_DE','fr_CA'=>'fr_FR','es_MX'=>'es_ES','pt_BR'=>'pt_PT','en_US'=>'','it_IT'=>''] as $input => $output)
        check(\YTButtons\bundled_locale($input)===$output, 'locale fallback: ' . $input);
    check(contains($css,'prefers-reduced-motion: reduce') && contains($css,'transition: none !important'), 'reduced motion');
    check(contains($css,'outline: 2px solid #fff') && contains($css,'box-shadow: 0 0 0 5px #111'), 'two tone focus');
    check(contains($css,'white-space: normal'), 'narrow width wraps text');
    // Timings are fixture-only, not a WordPress page benchmark.
    $props = ['content'=>'Performance sample','link'=>'/read','color_mode'=>'custom','fill'=>'gradient','icon'=>'star'];
    $start = hrtime(true); $bytes = 0;
    for($i=0;$i<1000;$i++) $bytes += strlen(\YTButtons\button_markup($props));
    $ms = (hrtime(true)-$start)/1000000;
    check($bytes>0 && $ms<5000, 'bounded representative rendering');
    printf("Synthetic 1000 markup renders: %.2f ms; %d bytes; CSS %d bytes; peak PHP allocation %d bytes.\n",$ms,$bytes,strlen($css),memory_get_peak_usage(true));
    echo 'RC1: ' . ($count-$prior) . " targeted verification checks passed; $count total.\n";
}
