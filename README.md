# YT Buttons

Create individually designed buttons in the WordPress YOOtheme Pro builder,
without changing the original Button element. GPL-3.0-only; no external services.

**Current candidate: 1.0.0-rc.1** — the owner reported that 0.0.7 works as
expected. This candidate adds six UI languages and focused release hardening.
Live installation/upgrade, translated editor and final acceptance remain pending.

[Releases](https://github.com/hankimuye/YT-Buttons/releases) — use the
WordPress-installable ZIP, not the GitHub-generated source archive.
Back up your layout and test on staging first.

## Use

1. Install and activate YT Buttons (replace the earlier 0.0.x custom-element plugin).
2. In the YOOtheme builder, add **YT Buttons** under Multiple Items.
3. Add a custom button. Enter text and a link, optionally choose an icon.
   For an icon-only button, choose **Icon only**, with a meaningful accessible label.
4. In Design, adjust individual corner radii, padding, size/weight, border
   thickness, shadow and icon position, size and spacing.
5. The color mode defaults to **Use theme colors**. Choose Default, Primary,
   Secondary or Danger, or explicitly choose **Custom colors** for custom
   solid/transparent/gradient fill and normal/hover text and border colors.
6. Save and test the published page, including mobile and keyboard navigation.

Icon-only labels are visually hidden only after the icon renders; missing icons
show fallback text. For round buttons use the same vertical and horizontal
padding, square icon dimensions and large corner radii. Theme mode keeps the
theme's actual color, border and state rules; borderless theme variants stay
borderless. Old POC buttons with unselected color mode follow the theme.

## Compatibility

Eligible YOOtheme Pro 5.0.58 and newer; exact versions are not pinned.
The user-provided 5.0.58, 5.0.59 and 5.0.60 sources were reviewed and compared.
The owner reported that 0.0.7 works as expected on their test site; RC1 and
older/newer theme versions are not claimed live-qualified. UI translations:
English, Nederlands, Deutsch, Français, Español, Português (regional fallback).
WordPress 6.1 and PHP 7.4 are declared minima, not independently live-qualified.

One local CSS file; no plugin front-end JavaScript, remote service, registry
or background task. Optional YT Icons uses the existing theme picker/registry;
not required or bundled. Optional suite integration has not been live-qualified.
This is a distinct element, not a way to restyle native embedded links.
Deactivation leaves saved layout data intact but removes custom element rendering;
reactivation restores it. Keep the plugin active for pages using its elements.

## Build and verification

```sh
python3 scripts/build-translations.py
php tests/rc1-qualification.php
python3 scripts/package.py --output YT_Buttons_1.0.0-rc.1.zip
```

See [candidate qualification and scope](docs/RC1-Qualification.md).
No proprietary theme files are in the source or installable package.
For private security reports use GitHub's private vulnerability reporting
if enabled; do not post secrets or exploit details publicly.
