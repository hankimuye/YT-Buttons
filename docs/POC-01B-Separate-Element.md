# POC-01B revised — separate YT Buttons element

Build 0.0.4 · 27 December 2026 · staging proof only.

## Approved direction change

The owner explicitly approved a separate YT Buttons element instead of modifying the standard Button. This decision supersedes AR-01 §3–4, AR-D04 and Q02/Q05 insofar as they prescribe injection into native Button; REQ-01 scope principle, REQ-003, REQ-006 and REQ-D01 are adjusted accordingly. Original baseline files are retained for audit.

- Separate registered element `yt_buttons` and child type `yt_buttons_item`.
- Standard Button and Button Item must remain untouched. No editor filters, global render transforms, stylesheet rules targeted at native buttons, or theme-file patches.
- All authoring is inside the native Builder; no separate admin designer.
- Multiple custom items can carry independent design props. Native link/icon/action semantics are delegated to the installed theme. Reusable design presets and further controls are deferred.
- Native embedded button-link coverage is no longer a release prerequisite for this independent element; it is not implemented in this proof.
- On plugin deactivation layouts containing the independent types may no longer render; do not claim native fallback or delete layout content. Any migration/conversion is a future decision.

## Integration and scope

Source-reviewed against the supplied 5.0.60 ZIP, not distributed. Runtime Builder service extension registers two independent schemas; metadata arrays and template/callback references are read from installed native types at runtime. The plugin adds its own extra Design tab, placeholder child type and scoped rendering callback. It performs no assignment to the native type objects. Guard schema eligibility and collisions. Compatibility eligibility is 5.0.58+ subject to guards, not certified on other versions.

POC controls: theme style/solid/outline, opaque design and text colors, radius, horizontal/vertical padding, border width. Scoped CSS and bounded variables; no custom user-supplied CSS required, no frontend JS. Default solid blue appearance was chosen solely to make the proof easy to identify.

## Qualification

Use the install ZIP readme's staging checklist. Required: library registration, native Button unchanged, independent per-item edit/save/reopen, frontend + preview render, link/icon/keyboard checks, dyn-amic source and native action verification. Real WordPress/YOOtheme runtime verification is pending. Local static review and synthetic PHP check, if run, are not a substitute.

The previous native-field/preset POCs are superseded. Past branch history remains intact.
