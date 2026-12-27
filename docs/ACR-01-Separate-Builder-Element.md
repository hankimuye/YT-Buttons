# ACR-01 — Separate YT Buttons element

Status: accepted direction, based on the user's explicit agreement on 27 December 2026.

The purpose of YT Buttons is to let page authors build buttons whose visual appearance they control, beyond the standard Button element's options. The previous native Button extension approach was investigated in POC-01A/B. It is superseded as the primary product architecture by this decision.

- Register a new `yt_buttons` builder element and a separate `yt_buttons_item` child type. Keep the existing native Button and its items intact.
- Author each item's visual properties in the builder. Support multiple buttons per element. No administrator CSS knowledge required.
- Preserve the approved broad compatibility strategy: eligible YOOtheme 5.0.58+ with runtime capability checks, source-reviewed 5.0.60, no one-version restriction or claim of universal compatibility.
- Original plugin code and styles only; no commercial theme files in the distribution.
- REQ-01 and AR-01 remain governing except where they require extending native Button directly; those clauses are superseded by this decision. Shared presets and additional styling/integration requirements remain future work, not presumed satisfied.
- POC-02A is the first functional standalone-element proof. Live builder qualification is a separate acceptance gate.
