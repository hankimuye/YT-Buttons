# YT Buttons — REQ-01 Requirements Baseline

**Revision:** 1.1 · **Date:** 2026-12-27 · **Status:** Approved by owner, 2026-12-27  
**Architecture:** [AR-01 v1.1, approved direction](AR-01-Architecture-Review.md)  
**Gate:** REQ-01 accepted; isolated POC-01 authorized. No production implementation or runtime qualification is claimed.

## 1. Product intent

A WordPress/YOOtheme Pro administrator must be able to design the appearance of buttons visually, save reusable named presets, and select them in the existing builder, without writing code. Existing native behavior and fallback appearance remain intact. This is an appearance extension, not a replacement page builder or a new form/action engine.

**Scope principle:** start with the actual native Button element and qualify the embedded button links before committing to broad compatibility. If native integration fails, stop and return to the approved architecture decision, rather than silently building a different element.

## 2. Priority and acceptance

* **M — Must:** 1.0 release requirement. A failure is an open requirement, not a pass. Changing or deferring it requires explicit owner approval.
* **C — Conditional:** needs a qualified supported extension contract or accessibility proof; if not delivered, explicitly document the limitation and obtain owner approval.
* **L — Later:** optional integration scope, not a dependency or release gate for the standalone 1.0 product. No other repository changes are authorized by REQ-01.
* Each numbered requirement is independently traceable to evidence. Actual runtime tests, source reviews and automated fixtures must be distinguished. The approved baseline is 74 requirements (69 Must, 2 Conditional, 3 Later), not an implementation or test result.

## 3. Product and integration

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-001 | M | No-code operation | Create, edit, publish, and apply a design using visual controls only; no CSS, JS, shortcode or manually entered class is required. |
| REQ-002 | M | Independent plugin | Install and operate with YOOtheme only; no YT Icons, YT Forms, YT News, external account, vendor server or subscription is required. |
| REQ-003 | M | Native Button coverage | Select a preset for a native Button item, save and reopen the editor, and observe it on the logged-out site. This is a feasibility gate, not a verified capability. |
| REQ-004 | M | Preserve native styles | Adding a preset leaves standard YOOtheme choices selectable and unchanged; selecting None/Native restores the prior native style. |
| REQ-005 | M | Preserve content and actions | The original label, URL, target, rel, dynamic source, anchor/button semantics, alignment and native action remain correct before and after applying a preset. |
| REQ-006 | M | Per-item selection | Two buttons in one native Button element can use different presets or no preset; each saved choice persists independently. |
| REQ-007 | M | Embedded button links | Qualify Panel, Grid and Panel Slider, including element-wide and individual-item choices where meaningful; applied styling affects only the intended button link. If any cannot be qualified, obtain owner approval for reduced 1.0 coverage before release. |
| REQ-008 | M | Remaining native elements | Inventory every native element emitting a button-style link, record supported/unsupported locations with evidence, and obtain owner approval for deferred coverage. |
| REQ-009 | M | Explicit opt-in | An untouched button, text link, header link, admin control and third-party form are visually and functionally unchanged after plugin activation and preset edits. |
| REQ-010 | M | Native fallback | On missing preset, deactivation, unsupported theme or removal of plugin, the original native appearance and usable label/action remain; never render a dead link. |
| REQ-011 | M | Supported extension route | No core theme edits, copied proprietary templates, private data mutation or production DOM rewriting; document adapter seams proven on the baseline. If A/B fails, stop for architecture decision. |

## 4. Design registry and workflows

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-012 | M | Design library | Authorized user opens a visual design library, views existing named designs and can select one for editing. Prefer a customizer extension panel; a dedicated WP settings page is an approved fallback. |
| REQ-013 | M | Create and name | Create a design with valid display name and selected native base style. Save yields a stable ID that is independent of its name. |
| REQ-014 | M | Duplicate | Duplicate design properties as an independent record with new ID and name; editing the copy cannot change the original. |
| REQ-015 | M | Rename | Rename a used design; existing page selections remain attached to its stable ID. |
| REQ-016 | M | Central updates | Change a shared design once; all existing references show the new published style after the supported cache invalidation process without editing every layout. |
| REQ-017 | M | Draft, save and cancel | Unsaved edits affect preview only; save publishes atomically, cancel discards changes, and reload restores the published revision. Explain how separate preset and page publishing work. |
| REQ-018 | M | Archive and restore | Archive hides design from new choices but keeps existing references rendered; restore makes it available again. Permanent deletion of used presets is not required for 1.0. |
| REQ-019 | M | Import and export | Export plugin-owned schema-versioned JSON; import round-trips valid design fields without exporting page content or credentials. Reject invalid/oversized imports atomically. |
| REQ-020 | M | Collision handling | Import with conflicting ID/name offers explicit duplicate or replace selection; never silently overwrite an existing design. Replacement retains intended references. |
| REQ-021 | M | Concurrent editing | Two sessions editing the same registry revision cannot silently overwrite one another; stale write is rejected with a clear reload/retry path. |
| REQ-022 | M | Clear inheritance | Users can reset individual controls, groups or a design to native inheritance. Unset differs from explicit 0, transparent or none. |
| REQ-023 | C | Local overrides | On individually qualified element types, users can override supported design properties for one button without changing the preset or other buttons. Where infeasible, provide documented duplicate-preset workaround; owner accepts deferred local scope. |

## 5. Visual controls and preview

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-024 | M | Interactive preview | Show live updates to sample text, layout and icon while editing; sample uses same validated resolver/compiler as published output. No save is needed to preview. |
| REQ-025 | M | Preview controls | Provide normal, hover, pressed, focus-visible and disabled preview states, light/dark canvas, representative narrow/wide viewport sizes and editable sample text; changing preview controls does not publish. |
| REQ-026 | M | Corner radius | Adjust all four radii independently or linked, including zero and asymmetric shapes. Presets for square, rounded and pill yield editable values; no hand-entered CSS. |
| REQ-027 | M | Circle and icon-only shape | Equal width/height and circular radius can create a true circle with centered content; warn when text/size cannot fit. Never silently clip meaningful labels. |
| REQ-028 | M | Size and padding | Control automatic/custom width, min/max width, min-height and horizontal/vertical padding with explicit units and sensible ranges. Auto content growth must remain possible. |
| REQ-029 | M | Line wrapping and alignment | Set native-compatible text alignment and wrapping behavior; long translated text at narrow widths remains legible and usable. |
| REQ-030 | M | Typography | Choose inherited or available local/theme font family, size, weight, line height, letter spacing, case and decoration through structured controls; no remote font calls. |
| REQ-031 | M | Icon presentation | Adjust existing icon position, size, gap and color where native markup supports it; preserve native icon selection and accessible label. No duplicated icon library. |
| REQ-032 | M | Solid/transparent fill | Select solid color with opacity or transparent fill; inherited background remains a distinct option. |
| REQ-033 | M | Gradient fill | Set a linear gradient with at least two bounded color stops, stop positions and angle. Preview and actual CSS match; invalid stops are rejected. |
| REQ-034 | M | Border | Adjust color, style, thickness, and independently control sides or link values; zero/none are correctly distinguished from inherit. |
| REQ-035 | M | Shadows | Adjust outer and inset shadow offset, blur, spread and color through bounded controls; remove or inherit shadows independently. |
| REQ-036 | M | Per-state appearance | Set available normal, hover, active/pressed, focus-visible and disabled properties separately and reset each to inheritance. Disabled preview does not add disabled functionality to working links. |
| REQ-037 | M | Transitions and motion | Set bounded transition duration/easing and optional modest scale/translation; preserve clickable area and layout; under reduced-motion preference remove nonessential motion. |
| REQ-038 | M | Responsive settings | Provide base values and qualified small/medium/large overrides; preview applies matching actual breakpoints; settings cascade deterministically and can be reset. |
| REQ-039 | M | Deterministic inheritance | Resolver precedence for base, responsive, state and local values is documented and testable, including native-state preservation, explicit inherit/unset and zero. Unsupported local overrides never affect other buttons. |
| REQ-040 | C | Advanced geometric shapes | Investigate bevel, notch, slant or polygon shapes separately. Ship only if hit area, shadows, text and focus remain usable and supported; otherwise defer with owner approval. |

## 6. Accessibility and usability

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-041 | M | Keyboard operation | Every existing button remains operable by keyboard according to its original semantics; Tab order and default action are preserved. |
| REQ-042 | M | Visible focus | Provide an independently configurable focus-visible appearance with an accessible default; ensure shadows, borders and clipping do not hide keyboard focus. |
| REQ-043 | M | Accessible names | Icon-only buttons retain or request an accessible name using the native element contract; if not possible, warn and do not claim accessibility. |
| REQ-044 | M | Contrast guidance | Provide a contrast check/warning for text/background combinations where calculable; gradients/transparency must flag manual verification if background is unknown. |
| REQ-045 | M | Zoom and touch | At 200% zoom and narrow mobile widths, designs remain readable and interactive; warn about small touch targets, test long labels, and avoid forced clipping. |
| REQ-046 | M | Reduced motion and no hover reliance | Actions do not depend on hover; reduced-motion styles suppress nonessential transform animations; touch operation works without hover. |
| REQ-047 | M | Localized editor | English, Dutch, German, French, Spanish and Portuguese are shipped, using appropriate WordPress locale/fallback; all visible plugin labels and messages are translatable and wrap in editor. |

## 7. Data, security and rendering

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-048 | M | Site-scoped registry | Store versioned preset records per WordPress site with ID, name, revision, archive state and validated design fields; isolate sites if multisite is present or explicitly document unsupported deployment modes. |
| REQ-049 | M | Schema and migration | Use a versioned schema and safe upgrade migrations, tested from previous stored version to newer format; do not corrupt preset references. |
| REQ-050 | M | Server-side authorization | Registry writes/import require manage_options or explicitly qualified equivalent; builder selection requires native editor permissions. Unauthorized requests fail without state change. |
| REQ-051 | M | Request protection | All writes use authorized WordPress nonce/REST authentication as applicable; expired/missing nonce or CSRF attempts cannot alter persisted designs. |
| REQ-052 | M | Strict structured validation | Allowlist properties, value types, units, enums, finite ranges, ID format, record sizes and request sizes; reject arbitrary CSS, selectors, URLs, scripts, HTML and unknown fields. Clients cannot bypass server validation. |
| REQ-053 | M | Escaping and injection prevention | Malicious name, color, gradient, import, selector and icon/label payloads cannot emit scripts, arbitrary CSS, URL loads or unwanted markup. Escape contextually in editor and output. |
| REQ-054 | M | Deterministic stylesheet compiler | Identical normalized input produces identical validated CSS; use plugin-controlled selectors scoped to intended target button, with state/responsive rules; no browser-side string interpolation of raw data. |
| REQ-055 | M | Efficient stylesheet delivery | Use one consolidated preset stylesheet payload per standard page/revision (preview separately); reuse rules across references, no appearance-only front-end JavaScript, and no global CSS rules targeting unselected buttons. |
| REQ-056 | M | Cache correctness | After published revision changes, a fresh request following supported cache refresh displays new styling; validate common theme cache/minification and browser cache paths; document unsupported caching configurations. |
| REQ-057 | M | Preview/published parity | Under the same native base style, viewport and state, preview and frontend computed appearance match qualified properties; document any preview-only limitations. |
| REQ-058 | M | Local-only operation | No telemetry, third-party network requests, user tracking, analytics or remote font fetch. No custom database table or scheduled job unless a justified architecture change is approved. |
| REQ-059 | M | Bounded persistence | Set and document practical registry count, import bytes, gradient-stop count and per-design numeric limits in detailed design; reject just-over-limit payloads without partial writes. |
| REQ-060 | M | Lifecycle retention | Deactivation retains presets and safe native fallback. Re-activation restores references. Data destruction only via explicit documented uninstall/erase decision, not ordinary deactivation. |

## 8. Compatibility, quality and delivery

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-061 | M | First version qualification | Qualify actual YOOtheme Pro 5.0.60 with staging WordPress/PHP; report exact versions and evidence. Probe eligibility starts at 5.0.58, with capability/schema checks and no exact-version lock. Eligibility is not a claim that every later version works. |
| REQ-062 | M | Unsupported environments | Absent/incompatible parent theme, unavailable adapter hook or unsupported PHP/WP range is handled without fatal errors or unrelated output; admin sees plain notice if safe to run. |
| REQ-063 | M | Parent and child themes | Run with stock YOOtheme parent and a child theme on the qualified baseline; native style and fallback function in each case. |
| REQ-064 | M | Version matrix | Publish tested minimum/supported WP/PHP/YOOtheme combinations after qualification, including existing PHP 8.5 staging when available; suite header versions are not proof. |
| REQ-065 | M | Coexistence | With YT Icons, Forms and News enabled together, editor loading, native button selection, links, forms and newsletter operations remain unaffected; basic coexistence regression does not imply adapter integration. |
| REQ-066 | M | Browser checks | On qualified staging, test current Safari, Chromium and Firefox desktop plus mobile Safari and Chromium; record version and capability gaps; no unsupported exact-version claims. |
| REQ-067 | M | Automated checks | Run schema, authorization, injection, resolver, compiler and lifecycle unit tests; record targeted results; keep full-runtime manual evidence where automation cannot reproduce commercial theme. |
| REQ-068 | M | Performance evidence | Benchmark identical page with plugin inactive and active, zero and representative preset references; record CSS bytes, additional requests, timing, and memory, set practical budgets after measuring POC; no appearance-only frontend JS. |
| REQ-069 | M | Release gating | All M requirements have passing acceptance evidence or explicit owner-approved change; C requirements have qualified evidence or documented approved deferral. No beta/RC/1.0 claim without corresponding install/upgrade regression. |
| REQ-070 | M | License and distribution | GPL-3.0-only source and license notices, WordPress-installable ZIP, semantic versions, changelog, GitHub source and downloadable release package. No third-party proprietary theme files bundled. |
| REQ-071 | M | Documentation and diagnostics | Provide no-code setup/use instructions, supported element/version matrix, import/export, cache/fallback behavior, troubleshooting and known limitations; any diagnostics omit secrets and user content. |

## 9. Optional suite integrations

| ID | Priority | Requirement | Acceptance criterion |
|---|---|---|---|
| REQ-072 | L | YT Icons adapter | When separately authorized, expose installed icon collections through existing native picker/renderer and verify absent-plugin fallback; do not duplicate library. |
| REQ-073 | L | YT Forms adapter | When separately authorized, allow YT Buttons preset selection for form submit controls and preserve submit, validation, focus, busy/disabled and AJAX behavior. |
| REQ-074 | L | YT News adapter | When separately authorized, resolve email-safe design subset into validated inline HTML with fallback and plain text unaffected; do not claim browser-only hover, motion or full gradient parity. |

## 10. Verification and stage gates

| Qualification gate | Required evidence |
|---|---|
| Q01 (environment) | Actual runtime WP, PHP and theme versions; safe parent/child theme and load/unload with fallback. |
| Q02 (native integration) | One preset choice attached to one native Button item using documented or qualified extension seam; native style choices remain. |
| Q03 (persistence) | Save/publish/reopen, retained native values and stable reference, cancel isolation. |
| Q04 (render scope) | One sample preset with radius and color; editor preview and logged-out frontend; untouched second button remains native. |
| Q05 (central lifecycle) | Two referenced buttons update, rename persists, deactivate leaves usable native fallback. |
| Q06 (coverage) | Inspect Panel, Grid, Panel Slider and inventory others; mark per-item vs element-wide coverage, missing seams, and risks. |
| Q07 (cross-cutting) | Mobile/keyboard/focus/cache/hostile input basic checks plus coexistence without touching suite repositories. |

The initial proof of concept is intentionally disposable and small: just one named sample design with a radius and color, two references, one untouched control, save/cancel/reload and fallback. Q06–Q07 may be separate focused qualification steps. Requirements not exercised by POC remain open for subsequent design and milestones.

Owner approval was received on 2026-12-27. Prepare isolated POC-01 and qualify it against an authorized staging installation. If actual theme is unavailable, fixture-only tests must be marked unqualified; ask for an install/test on the staging site rather than claiming success. Stop if Q02–Q05 cannot be proven. After the POC, proceed to HLD-01, then detailed design, implementation plan, production development and release acceptance.

## 11. Approved scope decisions

| Decision | Proposal |
|---|---|
| REQ-D01 | Retain native styles and native action; integrate native Button and embed links before broadening coverage. No standalone Button clone without a separate approved architecture decision. |
| REQ-D02 | Corner radius/custom dimensions and independently tunable shapes are core. Complex polygon/clip-path shapes and per-button local overrides are conditional rather than promised. |
| REQ-D03 | Central presets, preview, export/import, safe archive and restore are core; permanent deletion of used designs is not a 1.0 requirement. |
| REQ-D04 | Use actual 5.0.60 as current qualification target. Owner requires no exact-version pin: use a minimum-version and capability/schema gate, initially 5.0.58+ for probing. Declare actual support and WP/PHP minima from qualified evidence; resource limits and performance budgets follow detailed design. |
| REQ-D05 | Six UI languages and GPLv3 standalone distribution at 1.0; optional YT Icons/Forms/News integrations are later, separately approved scope. |

## 12. Traceability notes

REQ-001 onward derive from the approved AR-01 product intent, options A/B, user workflow, registry/compiler separation, lifecycle, compatibility and security constraints. Specific measurable checks, proposed archive-first deletion policy, supported-browser checks and explicit priority classes operationalize those constraints. This document does not assert that native fields, rendering hooks, preview integration or staging access have already been verified. All mandatory requirements are currently open; no production implementation is authorized until the later gates are accepted.
