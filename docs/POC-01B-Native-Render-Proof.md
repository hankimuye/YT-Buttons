# POC-01B — Native Button render and shared preset proof

**Build:** 0.0.3 · **Date:** 2026-12-27 · **Status:** implementation prepared; live qualification pending.

The owner authorized continuation using the supplied YOOtheme 5.0.60 source. The theme ZIP was inspected privately; no theme files, templates, or proprietary source are committed or bundled. This is a staged proof, not production implementation or a version support claim. POC-01A has not yet been confirmed on an actual WordPress installation.

## Source-based integration contract

The reviewed 5.0.60 source establishes:
- The native Button references child type button_item, which defines its own button_style select and nested tabbed settings. An independent field can be placed immediately beside that native style field using the editor serialization filter.
- ElementType serialization emits builder.type after resolving configuration. The event describes the editor, not the server's renderer. Server-side save optimization preserves nonempty unknown props, and normal rendering initialization does not discard them.
- YOOtheme's service container can extend a resolved or lazy Builder instance. Builder exposes getType and addTransform. A global render callback appended after native transforms sees native item attributes. The native item anchor merges the attributes, and the original template remains in sole control of the label, link, target, icon, and actions.
- Two adapters are therefore separate: editor adds a stable preset reference; render adds one plugin-owned class only to a selected native item. The native style value remains untouched, giving native fallback on deactivation.

These are observations of the supplied 5.0.60 source, not a live runtime qualification. A future release must pass the same API and schema gates and be tested; the eligibility floor is 5.0.58, no exact pin.

## Minimal implementation

- Single site option with stable ID poc-sample, name, six-digit hex background, integer radius 0–100 px, and revision. Strict validation; saved data revalidated before compiling CSS. The displayed text colour is chosen for contrast against the sample background.
- A Tools page edits the shared sample. Native Button item Settings exposes the preset only on a recognized native schema. The original style dropdown remains.
- Only native Default, Primary, Secondary and Danger styles are eligible. Text/ordinary links, embedded Panel/Grid links and other elements are deliberately deferred. No arbitrary CSS input or frontend JS. One scoped CSS rule changes the selected anchor's background, colour, border colour and corner radius. The theme continues to handle link and focus semantics.
- Class appended only in the render context, not stored in page props. Unknown IDs, invalid/unsupported shape, unrelated nodes and unselected buttons remain native. Deactivation retains the option; explicit uninstall deletes only the option.
- Requests to save the sample require administrator capability and nonce. A revision check detects stale sequential submissions; this lightweight sample is not a transactional production registry.
- A bounded read-only diagnostic reports WordPress, PHP, theme and adapter state, without page content or secrets.

## Runtime verification checklist

| Gate | Check |
|---|---|
| Q01 | Activate on 5.0.60; confirm adapter "ready"; verify no error with child theme, and safe unsupported-theme fallback. |
| Q02 | Native item has independent sample field next to Style; no standard native style is removed. |
| Q03 | Set first two items; save/reopen, third Native; check labels, URLs and native style selections. |
| Q04 | Preview and logged-out frontend show two selected designs, third native; check native classes, valid links, keyboard/focus. |
| Q05 | Rename/edit one sample; reload both references without layout changes. Deactivate: native appearance/actions; reactivate: sample restored. |
| Q06/07 | Embedded coverage, broader compatibility, accessibility/cache and suite coexistence still open. |

Use a disposable test page and deactivate POC-01A before installing this independent POC. The package uses the same class/option across all selected items, so a change must update both on a freshly rendered page. Clear caches/reload when testing. Record actual observed results rather than assuming success.

## Testing

The synthetic fixtures in tests/poc-01b-fixture.php cover validation, CSS compilation, contrast, native schema extension and stable ID, injection/ambiguity failure, independent two-item decoration, native fallback and unrelated nodes. They do not execute the commercial theme. GitHub Actions run 52102547896 on implementation commit ae2cb710e94b21a40deb3e6f9537d6b6c7c77793 passed on PHP 8.5.4 CLI: all four PHP files linted and 43 synthetic fixture checks passed. The ZIP was independently checked for archive integrity and byte-matched source contents. These checks do not qualify live WordPress/YOOtheme rendering or persistence.

The next gate is a real staging run; production visual designer and broader native coverage remain out of scope until the integration seam is established.
