<?php
// SPDX-License-Identifier: GPL-3.0-only
namespace YTButtonsPoc;

const FIELD = 'ytbp_preset_probe';
const SAMPLE = 'poc-sample';

function identifier($value): bool {
    return is_string($value) && preg_match('/^[a-zA-Z0-9_.-]{1,80}$/D', $value) === 1;
}

function safe_keys($value, int $limit = 100): array {
    if (!is_array($value)) return [];
    return array_slice(array_values(array_filter(array_keys($value), __NAMESPACE__ . '\\identifier')), 0, $limit);
}

function collect_refs($entries, array &$refs, int $depth = 0): void {
    if (!is_array($entries) || $depth > 5 || count($refs) >= 100) return;
    foreach (array_slice($entries, 0, 100) as $entry) {
        if (count($refs) >= 100) break;
        if (identifier($entry)) {
            $refs[] = $entry;
        } elseif (is_array($entry) && isset($entry['fields'])) {
            collect_refs($entry['fields'], $refs, $depth + 1);
        }
    }
}

function summarize_type(array $type): array {
    $fields = [];
    foreach (safe_keys($type['fields'] ?? null) as $key) {
        $raw = $type['fields'][$key];
        $field = is_array($raw) ? $raw : [];
        $summary = [
            'kind' => identifier($field['type'] ?? null) ? $field['type'] : (is_array($raw) ? 'implicit' : 'reference'),
            'keys' => safe_keys($field, 30),
        ];
        if (isset($field['options']) && is_array($field['options'])) {
            $summary['options_count'] = count($field['options']);
        }
        if (identifier($field['item'] ?? null)) {
            $summary['child_type'] = $field['item'];
        }
        $fields[$key] = $summary;
    }
    $sets = [];
    foreach (safe_keys($type['fieldset'] ?? null, 20) as $key) {
        $set = $type['fieldset'][$key];
        $refs = [];
        if (is_array($set)) collect_refs($set['fields'] ?? [], $refs);
        $sets[$key] = [
            'kind' => is_array($set) && identifier($set['type'] ?? null) ? $set['type'] : 'implicit',
            'field_references' => array_values(array_unique($refs)),
        ];
    }
    return [
        'keys' => safe_keys($type),
        'fields' => $fields,
        'fieldsets' => $sets,
        'default_keys' => safe_keys($type['defaults'] ?? null),
        'transform_keys' => safe_keys($type['transforms'] ?? null),
        'template_keys' => safe_keys($type['templates'] ?? null),
    ];
}

/**
 * Explicit candidate, not qualified against an installed theme.
 * Return the exact original on unsupported schema, and never modify native fields.
 * Only the known candidate button item type is eligible. No rendering is changed.
 */
function add_probe_field(array $type, string &$status): array {
    $status = 'not_target';
    if (($type['name'] ?? null) !== 'button_item') return $type;
    $status = 'unsupported_schema';
    if (!is_array($type['fields'] ?? null) ||
        !is_array($type['fieldset']['default'] ?? null) ||
        !is_array($type['fieldset']['default']['fields'] ?? null)) return $type;

    if (array_key_exists(FIELD, $type['fields'])) {
        $status = 'field_already_exists';
        return $type;
    }

    $set = $type['fieldset']['default'];
    $entries = $set['fields'];
    $refs = [];
    collect_refs($entries, $refs);
    if (in_array(FIELD, $refs, true)) {
        $status = 'reference_already_exists';
        return $type;
    }
    $kind = $set['type'] ?? '';
    if ($kind === 'tabs') {
        // Append to the first documented tab with a fields list, preferably
        // one containing the existing button_style/link_style/style field.
        $target = null;
        foreach ($entries as $key => $tab) {
            if (!is_array($tab) || !is_array($tab['fields'] ?? null)) continue;
            if ($target === null) $target = $key;
            $tabRefs = [];
            collect_refs($tab['fields'], $tabRefs);
            if (in_array('button_style', $tabRefs, true) || in_array('link_style', $tabRefs, true) || in_array('style', $tabRefs, true)) {
                $target = $key;
                break;
            }
        }
        if ($target === null) return $type;
        $entries[$target]['fields'][] = FIELD;
    } elseif ($kind === '' || $kind === 'group') {
        $entries[] = FIELD;
    } else {
        return $type;
    }

    $type['fields'][FIELD] = [
        'label' => 'YT Buttons POC — field test',
        'description' => 'Staging only. Tests persistence; does not change button appearance.',
        'type' => 'select',
        'default' => '',
        'options' => [
            'Native / no change' => '',
            'Sample preset (test only)' => SAMPLE,
        ],
    ];
    $type['fieldset']['default']['fields'] = $entries;
    $status = 'candidate_added';
    return $type;
}
