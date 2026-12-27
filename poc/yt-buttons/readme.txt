=== YT Buttons ===
Requires at least: 6.1
Requires PHP: 7.4
Stable tag: 0.0.7
License: GPL-3.0-only

Experimental POC-02D. A separate YOOtheme builder element for WordPress.
Deactivate POC-01A / POC-01B before installing. Use a disposable staging page.
Add YT Buttons from Multiple Items; add two or more Custom button items.
Each item has Content, Design and Hover settings. Layout controls spacing
and alignment. All four corners can have different radii. Select an optional
icon in Content and adjust position, size and spacing in Design. The icon
inherits the text and hover colors. YT Icons, if installed, uses the same
registry; its collections are not bundled or required. For an icon-only
button, select Icon only or leave Button label empty. Supply a descriptive
Accessible label if Button label is empty. The label is visually hidden
when the icon is rendered; if the icon is unavailable, the text is shown
as a fallback. Use equal horizontal and vertical padding and large corner
radii for a circular icon-only button.
The original Button element is unchanged. Design > Colors defaults to
Use theme colors. Select Default, Primary, Secondary or Danger from the
active theme. To override background, gradient, text, border or hover
colors, explicitly choose Custom colors. Older POC buttons with no saved
color mode follow the theme too; choose Custom colors to use their existing
custom settings. Theme-mode border style/color are inherited; border width
adjusts existing borders, not borderless styles.

Source-reviewed YOOtheme 5.0.60, eligible 5.0.58+ subject to runtime API
availability. Later versions are not blocked by an exact version gate.
Actual editor, preview, publication and persistence on WordPress require
manual qualification. No shared presets or dynamic content qualification yet. Live icon picker,
rendering and optional YT Icons integration still need qualification. Deactivating the plugin removes its custom element's
rendering; do not use for production content until compatibility is proven.
