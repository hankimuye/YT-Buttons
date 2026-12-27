# YT Buttons 1.0.0

**First stable release, GPL-3.0-only.** The owner approved release candidate
1.0.0-rc.1 and expressly authorized publication of 1.0.0 on GitHub on
27 December 2026. Core functionality is frozen and unchanged from the
approved candidate. The original, wider requirements were narrowed to
the accepted standalone-element scope; unimplemented shared preset
registry, import/export, native embedded-button modifications, advanced
responsive/state effects and optional suite adapters remain deferred.

## Features
- Separate YT Buttons element: multiple individually styled buttons.
- Inherits the active YOOtheme Default, Primary, Secondary or Danger
  palette by default; explicitly opt into custom solid, transparent or
  gradient fills, text, border and hover colors.
- Four independent corners, padding, font size/weight, border thickness,
  shadows, alignment and full width.
- Existing YOOtheme icon picker with independently adjustable position,
  size and spacing; accessible icon-only mode with text fallback.
- Six UI languages: English, Dutch, German, French, Spanish, Portuguese.
- Keyboard focus indication, reduced-motion handling, contrast and touch
  guidance, no plugin-added frontend JavaScript or remote service.

## Install
Download the attached **YT_Buttons_1.0.0.zip** (not the generated source
archive) and install/replace YT Buttons through the WordPress Plugins
screen. The plugin folder and element IDs are unchanged from RC1, so
saved layout data needs no migration. Back up your site before upgrading.

## Compatibility and limitations
- YOOtheme Pro 5.0.58+ subject to runtime API availability, no exact-version
  restriction. User-supplied 5.0.58–5.0.60 sources compared; the owner
  confirmed 0.0.7 worked and approved the release candidate. No assertions
  of independent live qualification of every theme/browser/locale/version.
- WordPress 6.1 and PHP 7.4 declared minima, not a fully exercised runtime
  matrix. Optional YT Icons use of the native registry is not separately
  live-qualified.
- Native Button elements unchanged. Deactivating this plugin leaves saved
  layout data intact but stops rendering custom YT Buttons elements;
  reactivation restores them.
- No proprietary YOOtheme source or images included.

See the [candidate qualification record](RC1-Qualification.md) for source
review, automated evidence and outstanding live matrix limitations.
