# 1.0.0-rc.1 — qualification and release scope

Date: 2026-12-27. The owner reported "Everything seems to work as expected"
for 0.0.7 and authorized remaining release steps after agreeing to freeze
functionality. Record that as owner acceptance of the POC functionality, not
a detailed runtime matrix or a separate RC test. Exact site versions were
not independently captured by the assistant this turn.

## Revised scope

ACR-01 replaced native modification with the explicitly approved standalone
element. POC-02A–D implement the frozen feature set: multiple independently
designed linked items, native theme color choice by default with explicit
custom color override, solid/gradient/transparent fill, four corner radii,
padding, border width/color, size/weight, shadow choices, hover colors,
optional icon with independent size/placement/gap, accessible icon-only mode,
group spacing/alignment and full width. Native Button remains unmodified.

**Release candidate, not assertion of full original REQ-01 acceptance.**
The following originally planned features are intentionally not added to the
frozen candidate; obtain explicit owner acceptance of this reduced 1.0 scope
before publishing the final version:

- REQ-003–008, 010: native Button preset selection and embedded native
  links, dynamic/native actions and native fallback if plugin is removed.
  Standalone elements render only while plugin is active.
- REQ-012–021, 023, 048–051, 059–060: shared named preset registry and
  lifecycle, import/export, central changes, revision conflicts, its own
  authorization/storage API, and archive/restore. No registry exists;
  pages use builder-owned per-item data and native layout permissions.
- REQ-022, 025–030, 033–040, 042, 044: richer independent overrides,
  detailed dimensions, responsive and state variants, preset editing/preview,
  arbitrary gradient stops, independent sides/shadow controls, motion, fully
  customizable focus states, calculated contrast warnings. The implemented
  simpler equivalents should not be mistaken for every original requirement.
  Contrast guidance and a two-tone focus indication now ship.
- REQ-072–074: optional YT Icons, Forms and News integration testing or
  adapters remain later work; the current standard icon picker/renderer is
  reused without bundled collections.

REQ-069 and other live qualification requirements cannot be marked complete
merely because component tests passed. Approval requested for scope freeze
and a final on-site RC check before stable release.

## Compatibility evidence
| Environment/version | Evidence | Status |
|---|---|---|
| YOOtheme 5.0.58 | private source supplied by owner, compared to 5.0.60 | source reviewed; live test pending |
| YOOtheme 5.0.59 | private source supplied by owner, compared to 5.0.60 | source reviewed; live test pending |
| YOOtheme 5.0.60 | private source supplied by owner, 0.0.7 owner reported functional | source reviewed; RC live test pending |
| YOOtheme 5.0.57 | simulated gate | rejected safely |
| Future YOOtheme | simulated 5.1.0 version plus required service hooks | eligible, not certified |
| WordPress 6.1 / PHP 7.4 | header minima, source-compatible syntax | no actual WP/PHP minimum-runtime matrix |

Compared critical files: theme bootstrap, application service extension,
builder bootstrap/Builder/ElementType/ElementTransform, Event, native button
and button item schemas/templates, UIkit button LESS, master base/border/
background-image button LESS. These matched byte-for-byte across the three
archives. Compiled UIkit JS/icon JS differed, so do not equate this evidence
with full runtime qualification. No theme source is in the public repo or ZIP.

## Access/security and performance review

- Only validated per-item numeric, enum and color properties compile into
  fixed namespaced CSS variables; no arbitrary CSS, injected selectors,
  HTML or SVG uploads. Registry icon IDs are bounded tokens.
- Link output uses WordPress esc_url with restricted protocols; label and
  CSS attributes are escaped, new-tab links use noopener/noreferrer.
- No network, REST/AJAX writes, custom DB table, import or installer action.
  Authorization for builder layout saves is inherited from YOOtheme.
  Diagnostic report requires manage_options and omits site content/secrets.
- Lazy registration failures are guarded. Ineligible themes do not enqueue
  assets; supported themes use a single versioned local CSS file, including
  on eligible pages without custom buttons. No plugin appearance JS.
  Synthetic render benchmark measures only original PHP markup, not actual
  WordPress memory or page load latency.
- Anchors retain ordinary keyboard activation. A two-tone focus outline
  improves contrast across light/dark surroundings. CSS respects reduced
  motion, wraps labels, uses minimum 24px dimensions and preserves accessible
  icon-only labels with readable fallback when SVG is missing. User-defined
  contrast is not guaranteed; editor guidance asks users to check it.
- WordPress gettext catalogues: English source plus Dutch, German, French,
  Spanish and Portuguese, regional fallback. Localize only serialized UI
  metadata; content/condition values, category IDs and native fields remain
  unchanged. Exact regional packs take precedence.

## Final manual check
Install the RC ZIP over 0.0.7. On the existing staging installation verify
saved content before/after, install and activate, open/reload builder,
publish, switch WordPress user language (Dutch, German, French, Spanish,
Portuguese), check editor labels and retained designs, toggle custom/theme
colors, icon-only, focus and mobile. Test deactivate/reactivate only on staging,
because inactive custom elements stop rendering. Optional YT Icons and
coexistence with other YT plugins remain manual. Record diagnostic report
(WordPress/PHP/YOOtheme/version/status) and any browser issues. Do not claim
all theme versions or WCAG conformance without those tests.

## Candidate results
- Source commit `ff3fd023ec90e161e38b122507aa6fd716b8b1d5`, GitHub Actions run 52113431017: passed.
- PHP 8.5.4: 9 plugin files and 7 fixtures linted, 238 inherited + 95 RC-specific checks = 333 passed. Both actual headless Chromium synthetic fixtures passed, including focus and theme-color switch.
- All 74 UI keys in five translated catalogues verified; reproducible PO/MO build; English fallback.
- Synthetic 1000 representative markup renders: 52.25 ms, 565,000 output bytes; CSS 3092 bytes; peak process allocation 2,097,152 bytes. These measurements are not a live site benchmark.
- Package: 23 files, 48,659 bytes; SHA-256 fd09f186d394e7492d8cd5bf759d6a8c9ac3b54a4ba891bba5278f7c4814fbac. GitHub prerelease asset reports the same digest and size.
- [Published prerelease v1.0.0-rc.1](https://github.com/hankimuye/YT-Buttons/releases/tag/v1.0.0-rc.1), no stable release published yet. Final owner acceptance and RC manual check remain pending.
