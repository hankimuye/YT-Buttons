# POC-02C — icon-only buttons (0.0.6)

User direction: buttons may consist solely of an icon, without visible text.

## Implementation and decisions

- Content > Icon only hides the visible label when the icon is actually rendered.
  Leaving Button label blank with a selected icon also selects icon-only mode.
- Accessible label names the action for assistive technology. It may override
  the former text label in icon-only mode, and is required if the text is empty.
  Unnamed icon-only items are not rendered. Normal mode uses visible text.
- The link is explicitly named and the icon is decorative (aria-hidden).
- No extra JS or SVG renderer. CSS progressively hides the fallback label
  only when UIkit has inserted SVG. Browsers without :has support, disabled
  JS, or unavailable icons show the fallback text instead of a visually
  empty control. It may briefly show before the icon loads.
- Icon-only mode uses zero internal gap and a 24 px minimum width; normal
  padding, corner, border, fill, color, size, shadow and hover settings apply.
  Equal X/Y padding and large radii create round buttons.
- Clearing an icon restores the existing visible label if present. All
  existing text and icon-plus-text buttons continue with prior defaults.
- Native Button types untouched. YOOtheme eligibility remains 5.0.58+;
  5.0.60 source reviewed without exact version lock. Optional YT Icons
  integration remains pending live qualification.

## Manual acceptance

1. Replace the old ZIP on staging. Confirm existing buttons are unchanged.
2. Select a search icon, enable Icon only, leave the original text "Search".
   Verify only the icon is visible after the SVG renders. Verify link and
   hover, keyboard focus, and screen reader accessible name.
3. Clear Button label, add Accessible label "Search site"; save and reload.
   Verify visual appearance and accessibility name unchanged.
4. Test circle and square shapes, independent sizes and padding, narrow mobile
   layout and multiple buttons in one group. Turn icon-only off and restore
   text; clear the icon with a text label present.
5. For optional YT Icons, select a Lucide/Tabler/My Icons icon. Verify icon-only
   with the plugin active, and readable fallback if the icon is unavailable.
6. Confirm the standard YOOtheme Button remains unchanged.

Live builder/preview/frontend rendering and assistive technology testing
are not replaced by synthetic PHP checks.

## Automated verification
- Implementation commit: `5f0017aab80f2e76edc37b89c76257c591c45887`.
- GitHub Actions run 52108531265, PHP 8.5.4: all 8 plugin PHP files and four fixture scripts linted; 119 baseline/schema, 39 icon and 32 icon-only checks, 190 total passed.
- Actual headless Chromium synthetic layout fixture passed: fallback text before SVG, clipped label after SVG, equal 42 px button dimensions with circular styling, accessible name/aria-hidden marker, normal button and fallback restored on SVG removal.
- Verified exact ZIP contents and archive integrity. SHA-256: baf944769fecb068df0c5c84f0b5692e08757f7d75976f00464437d647ae3911.
- Actual WordPress/YOOtheme editor and frontend, assistive technology and optional YT Icons integration still require manual verification.
