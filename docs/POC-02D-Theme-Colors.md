# POC-02D — theme palette by default (0.0.7)

User decision: standard colors align with YOOtheme; leaving the theme
palette requires explicit user action.

## Behavior
- Each item defaults to Use theme colors (color_mode=theme),
  with Default, Primary, Secondary and Danger theme button palettes.
- Styled theme-mode markup uses allowlisted native UIkit button classes
  so the active compiled YOOtheme styles supply background, text, border,
  hover, active and inverse-context colors. No fixed color declarations
  or color snapshots in theme mode. No alteration to native Button types.
- Choose Custom colors explicitly to activate the old color pickers and
  normal/hover overrides, solid/gradient/transparent fill. Theme buttons
  do not compile these declarations even if inactive values are present.
- Shape, padding, size, typography, shadows, icon controls and alignment
  remain independent. Theme-mode border width adjusts a border if the
  selected style has one; a borderless theme remains borderless. Custom
  mode can create a border explicitly. Theme palette effects beyond colors
  (e.g. background gradients) may also be inherited; not every theme preset
  has been live-qualified.
- Prior experimental buttons with no color mode now follow the theme by
  default. Existing stored custom values are not migrated or erased by
  the plugin; choose Custom colors to apply them again. Avoid production use
  until the live editor has qualified retention and switching.
- Existing compatibility range (5.0.58+) and 5.0.60 source review unchanged.

Source review: provided YOOtheme UIkit button component and master base,
border and background-image modifiers. No commercial CSS in distribution.
Synthetic test palettes are original and do not copy any theme.

## Manual test
1. Replace previous ZIP on staging. Add a custom button; compare with native
   Default button and select Primary / Secondary / Danger.
2. Change theme colors in Styler (and inverse section color); verify theme
   buttons follow the new palette and shape and icon settings are retained.
3. Choose Custom colors, set a gradient and hover colors, compare while
   changing the Styler. Switch back to Use theme colors and return to
   Custom colors; verify entered values persist.
4. Save, reopen, duplicate, test icon-only and narrow-screen layout. Verify
   the original native Button stays unchanged.

## Automated verification
- Implementation commit: `7c14712adcde984fe408af7ad45df15887f5daf4`.
- GitHub Actions run 52110913701, PHP 8.5.4: all 8 plugin PHP files and 6 fixtures linted. 123 baseline/schema, 39 icon, 32 icon-only and 44 color checks: 238 total passed.
- Headless Chromium: prior synthetic icon-only layout passed; new synthetic theme palette fixture passed for theme and native color parity, border and shape, primary/inverse/active states, theme palette switch and independent custom colors.
- ZIP exact file contents and archive integrity verified. SHA-256: 5507c32e3e862cf5ec29c5b3cf2c5ca77fc391d9baf4bdfe675ba233c4a75e01.
- Actual WordPress/YOOtheme Styler, editor, color inheritance across presets and retained custom values on save/reopen still require live qualification.
