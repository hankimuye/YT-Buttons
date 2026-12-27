=== YT Buttons POC-01B (revised architecture) ===
Version: 0.0.4
License: GPL-3.0-only
Requires at least: 6.1
Requires PHP: 7.4

STAGING ONLY. Supersedes the 0.0.3 native preset probe. It registers
yt_buttons and yt_buttons_item as separate types in the YOOtheme Builder.
It never injects fields, transforms or presets into button or button_item.
Native link, icon, dialog and layout infrastructure is reused at runtime.
No theme files are included, modified or redistributed.

Initial source reference: YOOtheme Pro 5.0.60. Versions 5.0.58+ are
eligible, subject to runtime API/schema guards; compatibility is not certified.
Each item has an additional Design tab: solid, outline or theme style,
button color, text color, radius, horizontal/vertical padding, border width.
Theme style uses native style and sizing. Custom styles use the design padding
and override the native style at render only. Use opaque hex/RGB colors;
default text color is calculated for solid backgrounds. Check outline contrast
against the actual page. There is no global designer or preset registry.

STAGING TEST
1. Deactivate POC-01A and any separate older YT Buttons plugin. Replace
   POC-01B 0.0.3 by uploading this ZIP (same folder/main file).
2. Activate, open Plugins and confirm there is no YT Buttons warning.
3. On a disposable page open YOOtheme Builder, add YT Buttons from Multiple
   Items. The original Button element should still appear separately.
4. Add three items with different labels and working links. Give one a
   native icon. Open each item's Design tab: choose solid blue, outline
   green, and theme style respectively. Change radius/padding independently.
5. Check the live preview, save, reopen, and check each setting persists
   independently. Check the logged-out frontend, links and keyboard focus.
6. Add a standard Button element beside the new one; verify its editor and
   appearance remain unchanged. Test mobile wrapping and icon placement.
7. Test a representative dynamic field/link, dialog and link target setting.
   These use native infrastructure but require live verification.
8. Remove the disposable YT Buttons element before uninstalling. A layout
   containing custom element types depends on the active plugin; deactivation
   may hide those buttons. There is no automatic conversion to native Button.

Prior native preset data is not migrated. The old Tools designer is retired.
The legacy option is left untouched until explicit plugin deletion.

Source: https://github.com/hankimuye/YT-Buttons
