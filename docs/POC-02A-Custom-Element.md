# POC-02A — standalone YT Buttons element (0.0.4)

Purpose: demonstrate a native builder registration without modifying native Button types. A parent with multiple independently configurable items permits a designer to produce differentiated buttons.

Source reviewed: user-supplied YOOtheme 5.0.60, Builder::addType, item relationship, element schema fieldsets, preview attributes and templates. Original implementation. No theme files used in package or test runner.

Implemented: label, link, new tab, solid/transparent/gradient fill, gradient angle, text and border colors, border width, four independently adjustable corner radii, horizontal/vertical padding, size/weight, four shadow variants, full width, hover colors and focus outline. Group alignment, wrapping and spacing.

Not yet qualified: actual theme/WordPress editor and front-end, persistence and duplication, preview CSS loading, any later theme version, dynamic links, presets, icons, responsive individual overrides, style library, translations. PHP checks are synthetic, not a live site. Deactivation of the plugin removes custom-element rendering; use only disposable test pages.

Manual gate:
1. Deactivate POC-01A and POC-01B, then install and activate this ZIP on staging.
2. Open Builder > Add Element > Multiple Items; locate YT Buttons. Add it and open an item.
3. Create three linked items: a solid square button, a pill (all corners 100), and a gradient button with four different corner radii. Change label, spacing, hover color and border on each.
4. Save, reopen editor, duplicate and reorder items, check retained settings. Check preview and published logged-out view (including mobile widths), links and keyboard focus.
5. Confirm an ordinary native Button on the same page still behaves and looks as before.
6. If missing, inspect WordPress Tools > YT Buttons and return diagnostic report plus screenshot.
