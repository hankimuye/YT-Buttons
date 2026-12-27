# YT Buttons — AR-01 Architecture Review

**Revision:** 1.1 · **Date:** 2026-12-27 · **Status:** Approved by owner, 2026-12-27  
**Repository:** hankimuye/YT-Buttons  
**Gate:** AR-01 approved by the owner; REQ-01 authorized. Production implementation and unverified compatibility claims remain unauthorized.

## 1. Purpose

Give WordPress/YOOtheme Pro site administrators the ability to design, preview, name and reuse button appearances without writing CSS or JavaScript. Extend native YOOtheme buttons where a reliable extension contract can be demonstrated. Preserve native link destinations, dynamic content, alignment, icon handling, responsive layouts and accessibility. An unconfigured button must remain exactly as governed by its existing YOOtheme style.

The product is an independent, free GPL-3.0-only WordPress plugin. YT Icons, YT Forms and YT News are optional integrations, not dependencies. Offline operation and local storage are sufficient: no external account, remote service, telemetry or paid tier.

## 2. Evidence and limits

* The new repository was confirmed empty with a main default branch before this review.
* YOOtheme's [WordPress modules documentation](https://yootheme.com/docs/wordpress/developers-modules) describes loading modules and extending services, settings panels, controllers, events and assets. Its [builder elements documentation](https://yootheme.com/docs/wordpress/developers-elements) describes element configurations, fields, transforms and rendering. These establish supported extension mechanisms, **not** a guarantee that every existing Link Style dropdown or output class is extensible.
* [Customizer documentation](https://yootheme.com/docs/wordpress/customizer) establishes the style/editor workflow. The [YOOtheme Pro 5 announcement](https://yootheme.com/blog/2026/01/13/yootheme-pro-5.0-cookie-consent-manager-date-filter-and-on-click-loading-videos) also documents per-item link styles for Grid and Panel Slider, which must be considered separately from element-wide style.
* Read-only inspection of [YT Forms 1.1.0 entry point](https://github.com/hankimuye/Forms4YT/blob/main/yt-forms/yt-forms.php) and [module](https://github.com/hankimuye/Forms4YT/blob/main/yt-forms/module.php) shows parent-theme/version checks, after_setup_theme module loading, Builder::addType for custom elements, a builder.type listener, and the admin_head-yootheme-customizer hook.
* [YT Icons entry point](https://github.com/hankimuye/YT_icons/blob/main/yt-icons/yt-icons.php) corroborates the customizer hook, parent-theme checks and explicit 5.0.59 review baseline.
* [YT News subscription module](https://github.com/hankimuye/YT-News/blob/main/yt-news/subscription-module.php) establishes another independent builder extension. Its [newsletter renderer](https://github.com/hankimuye/YT-News/blob/main/yt-news/includes/class-newsletter-renderer.php) renders email HTML and plain text separately; website CSS cannot be assumed to travel with it.

The installed YOOtheme runtime and a staging WordPress session were not exercised in AR-01. The owner subsequently supplied YOOtheme 5.0.60 for private source inspection; this does not establish runtime compatibility. No undocumented event signature, native style enumeration, selector, save/publish behavior or version compatibility is declared qualified.

## 3. Proposed user experience and scope

A design library named **YT Buttons** provides visual editing and an isolated live preview. Desired placement: an extension settings panel inside the YOOtheme customizer near Style; exact placement depends on a tested module contract. If it cannot be integrated without patching private UI, use a dedicated WordPress settings page, linked from the plugin list, while retaining native selection in the builder wherever feasible.

Workflow: create or duplicate a design; name it; choose an existing YOOtheme base style; adjust properties in a live preview; save/publish; select the design from native button/link settings; update a design centrally and have all references follow it. Offer normal/hover/pressed/focus/disabled previews, light/dark canvas, reset-to-inherited controls, and responsive previews. Preserve the existing native choices. Never require manually entering a class or CSS.

Proposed 1.0 feature groups:

| Group | Proposed controls |
|---|---|
| Shape | Four independent corner radii, linked/unlinked controls, square, rounded, pill, circle (equal size, usually icon-only), asymmetry; visually adjustable dimensions. |
| Layout | Horizontal/vertical padding; auto/custom width; min/max width and min-height; text wrapping; icon/text alignment and gap. |
| Typography | Theme inheritance, available local/theme font family, size, weight, letter spacing, line height, case and decoration. |
| Surface | Solid colors, transparent, two or more validated gradient stops, angle; border style/color/width and independent sides; normal and inset shadows. |
| States | Normal, hover, pressed, keyboard focus-visible and disabled; derived defaults with explicit overrides. Preserve existing true disabled semantics. |
| Motion | Simple bounded color/shadow/transform transitions; duration/easing; optional modest scale or translation; respect prefers-reduced-motion. |
| Responsive | Base values plus small/medium/large overrides aligned to the actual qualified YOOtheme breakpoint contract; inherit/reset at each size. |
| Presets | Create, name, duplicate, edit, archive, preview, import/export validated JSON, and restore archived presets; stable IDs; local overrides only on qualified element types. |

Additional shapes using clip-path (beveled, notched, slanted, arbitrary polygons) warrant a separate feasibility check because focus outlines, hit area, shadows and label clipping are affected. They are not promised in initial implementation. No forced fixed-width or fixed-height layout; text growth, translations and zoom must remain usable.

Coverage order: native Button element and each button item; then native button-style links in Panel, Grid and Panel Slider; inventory all remaining native elements that emit actual button styles. Do not globally restyle all hyperlinks, the header/navigation, checkout, admin UI or third-party forms by default. Per-item and element-wide style support must be explicit, not inferred. Buttons using normal text links remain unchanged unless the administrator explicitly chooses a button design.

## 4. Architecture options

| Candidate | Strength | Risk and decision |
|---|---|---|
| A. Native style-choice extension | Existing workflows, dynamic content, no duplicated markup. | Preferred; must demonstrate that adding a choice maps to valid existing native button markup and survives save/reload. Do not mutate opaque private data. |
| B. Independent native preset field | Keeps the native style dropdown as base and adds a YT Buttons choice beside it; supports inheritance and fallback. | Preferred if A cannot preserve native fallback or custom values are rejected. Requires a reliable field and render decoration contract for each element. |
| C. New original custom button element | Documented Builder::addType route; independent. | Conditional fallback only after owner approves reduced native coverage; cannot solve embedded native Panel/Grid links by itself. Do not copy proprietary templates or markup. |
| D. Global CSS replacement / DOM patching / core edits | Quick cosmetic demo. | Rejected as the primary route: changes unrelated buttons, fragile on upgrades, poor portability. No core edits, no runtime scanning to rewrite the DOM. |

**Recommendation AR-D01:** Shared preset service and deterministic stylesheet compiler, with native A/B adapters chosen on proof. Prefer B if it allows original native selected style to remain intact on plugin deactivation. A native style-choice design must separately retain a safe native fallback. Do not ship a new button element if native integration is feasible.

## 5. Component responsibilities and data flow

```mermaid
flowchart TD
    A[Authorized visual editor] --> B[Preset validation and storage]
    B --> C[Deterministic CSS compiler]
    B --> D[Builder adapter and preset choices]
    D --> E[Native button with fallback style and preset ID]
    C --> F[Namespaced stylesheet and preview CSS]
    E --> G[Published site]
    F --> G
    B --> H[Optional integration API]
    H --> I[YT Forms / YT Icons / YT News adapters]
```

* Bootstrap: WordPress plugin, parent-theme detection, qualified-version and feature guards, localization and hooks. No fatal error or unrelated front-end output when YOOtheme is inactive or unsupported. No modifications to parent themes or commercial theme files.
* Registry: versioned, per-site WordPress option with autoload disabled unless measurements justify otherwise. Stable generated IDs independent of display names; schema, revision and archive state; explicit update conflict detection. No custom database table or cron unless evidence requires it. No user/content data collection.
* Validation and compiler: common schema for UI/import/server; allowlisted property names, units, color/gradient types, numeric ranges and enumerations; strict finite size limits; reject unknown or malicious values. Never concatenate untrusted selectors, URLs, CSS expressions, arbitrary CSS/HTML or JavaScript. Generate only plugin-controlled class selectors and escaped safe declarations.
* Builder adapter: query capability and version, expose current preset choices, store stable IDs and retain native fallback; decorate the actual intended anchor/button only via an approved rendering seam. Untouched elements remain untouched. Local overrides must be validated and scoped to the individual instance without unsafe IDs; do not make dependence on local overrides a gate for central preset editing.
* Stylesheet delivery: one namespaced, deterministic CSS payload per site/revision, with reusable rule blocks; invalidate on publication/import/archive. Generate only validated declarations and avoid styling unrelated nested buttons or editor components. Prefer CSS-only front end; no new front-end JS for appearance. Account for cache/minification, editor iframe and logged-out preview parity. Select delivery strategy (versioned file, inline enqueue, or equivalent) in detailed design based on real cache and write-permission tests.
* Preview: use the same style resolver and compiler as frontend; scoped sample markup, editable labels and sizes; changes isolated until save; cancel restores published appearance. No generic DOM rewriting.
* Extension interface: versioned, small read-only style resolution and safe class/markup contract for optional adapters. Other plugins are not modified during AR-01.

## 6. Inheritance and lifecycle

A design uses a native base style. Unset means inherit, never zero or transparent. The explicit local property overrides the corresponding shared preset property. Responsive settings inherit from the base setting unless explicitly overridden; state settings inherit from the resolved normal value unless explicitly overridden. The detailed design must resolve state/responsive precedence consistently and test it.

Renaming a preset must never break usage; duplicating yields a new ID. Archive hides a preset from new selections but keeps existing rendered references working. Permanent delete needs a warning and either reliable usage information or an explicit replacement/confirmation; if that cannot be made safe in 1.0, archive only. Missing/deactivated/uninstalled presets revert to the preserved native appearance and native link behavior, not a broken link. Retain records on deactivation; destructive uninstall is explicit and documented. Export/import only validated plugin-owned data, with ID collision and merge/replace rules defined before implementation.

## 7. Compatibility, security and accessibility

Proposed target baseline: WordPress installation used by the existing plugin suite (prior suite headers specify WordPress 6.1 and PHP 7.4, not a qualification result); YOOtheme Pro 5.0.60 as the current first runtime qualification target, with an eligibility floor of 5.0.58 and feature/schema guards, not an exact-version restriction. Keep the existing PHP 8.5 staging configuration supported after qualification. Decide minimum WordPress/PHP versions from the actual YOOtheme requirement and test matrix rather than claiming unsupported combinations. Target versions must be published as tested, and future versions capability-checked. Parent theme and child theme must be covered.

Access controls: require appropriate WordPress capabilities (manage_options for registry writes and imports; edit_theme_options or permitted builder capability for layout selection, subject to qualification); check authorization and nonce/REST authentication server-side for every write, sanitize and escape all editor strings, bound input and response sizes, use revision checks, protect against CSS/HTML injection. Editor translations use WordPress locale and catalogs (English, Dutch, German, French, Spanish, Portuguese); labels and text must wrap.

Maintain semantic anchors and form buttons, keyboard access, visible focus, native disabled behavior and contrast checks. Hover must not be required for operation. Respect reduced motion, avoid obscuring focus/contrast with shapes, check high zoom and touch targets. For icon-only buttons require accessible name through the applicable element contract or warn if not possible. Do not alter native URLs, dynamic source values, tab order, submit behavior, navigation or consent logic.

YT Icons: reuse the installed icon picker/renderer where available; no duplicate icon library.
YT Forms: optional later adapter for submit buttons; preserve type=submit, loading/disabled states, AJAX and validation.
YT News: optional later adapter resolving a restricted email-safe subset at newsletter render time, inline-style output and fallback; no reliance on responsive/hover/animation browser stylesheet. Never silently claim full parity. No cross-repository changes until adapter scopes are approved.

## 8. Qualification gate and verification plan

AR-01 is a paper architecture decision. After requirements approval, the smallest disposable staging POC must demonstrate:

| ID | Evidence required |
|---|---|
| Q01 | Load/unload module on the current actual YOOtheme installation (5.0.60 at the time of this revision), including child theme; unsupported/absent theme does not fail. |
| Q02 | Add a single sample preset selection to a native Button/item without altering the commercial theme. Show normal native choices remain. |
| Q03 | Save, publish, reload and reopen the editor; native label/link/dynamic setting remains correct, stable preset ID persists, cancel leaves published state unchanged. |
| Q04 | Compile an adjustable corner radius/color to scope only the chosen anchor/button; verify editor preview and logged-out frontend. No style leaking to a second untouched button. |
| Q05 | Change one shared preset and see both references update; rename without broken references; deactivation returns to a usable native button and URL. |
| Q06 | Check Panel/Grid/Panel Slider link style locations, item inheritance and rendered targets. Record supported and unsupported elements precisely. |
| Q07 | Check mobile/responsive, hover/focus, keyboard, cache refresh, and hostile inputs. No errors with installed YT Icons, Forms and News, without modifying them. |

If Q02–Q05 fail, stop and present actual findings, alternate B or conditional C, and revised tradeoffs for owner approval; no brittle production workaround. POC code is isolated, not release code. Later milestones include unit tests of registry/validation/compiler, integration tests against actual YOOtheme, accessibility and cache tests, locale coverage, packaging and install/upgrade regression. Use small steps and retain evidence in this repository.

## 9. Development governance and approved decisions

| ID | Proposed decision |
|---|---|
| AR-D01 | Native integration first; shared registry and CSS compiler; no independent button element unless necessary and approved. |
| AR-D02 | Reusable centrally managed visual designs, named and selectable from the builder; existing YOOtheme styles retained and native fallback preserved. |
| AR-D03 | Qualify 5.0.60 first; accept 5.0.58+ for guarded probing, then determine declared WordPress/PHP/YOOtheme support from tests. Do not pin to one version. |
| AR-D04 | Start with native Button, then embedded native button links; optional suite integrations follow core validation. |
| AR-D05 | GPL-3.0-only, GitHub distribution, six UI languages, no cloud services, no mandatory coding. |

Stages: AR-01 approval → REQ-01 requirements baseline → isolated native integration POC/qualification → HLD-01 design constrained by findings → detailed design (schema and compiler, adapter, editor, security/lifecycle, testing/release) → implementation plan → milestone implementation in small increments. No production plugin code before the architecture and subsequent gates are accepted. The owner explicitly approved AR-01 and authorized REQ-01 on 2026-12-27. AR-D01–AR-D05 are accepted as the architectural direction. The owner subsequently required support across versions rather than an exact version gate; revision 1.1 records that change; conditional approaches and technical qualification gates remain in force.
