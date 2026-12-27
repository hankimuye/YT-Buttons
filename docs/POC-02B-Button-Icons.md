# POC-02B — button icons (0.0.5)

User direction: add the possibility to place icons inside custom buttons.
The standalone element and stable type IDs remain unchanged.

## Implementation
- Optional YOOtheme icon picker in each custom item's Content tab.
- Design > Icon: placement left/right, 12–72 px size and 0–40 px spacing.
- Use the existing UIkit registry and explicit `uk-icon` options. Only bounded
  identifier tokens and validated integer size are admitted; no SVG or URLs
  are stored in the button settings or generated from user-supplied markup.
- A decorative icon is hidden from the accessibility tree. A nonempty
  visible label is still required. It remains the accessible link name.
  Icon color inherits normal/hover/focus text color; independent icon colors
  and icon-only buttons are outside this small proof.
- Icons from optional YT Icons (Lucide, Tabler and My Icons) should resolve
  through its existing registry observer; this is source-compatible by
  inspection, not a live integration claim. No new dependency or icon bundle.
- Existing text-only buttons have no icon, retain their prior label markup,
  and need no data migration. Native Button remains untouched.

Source reviewed: provided YOOtheme 5.0.60, builder icon field and UIkit
width/height options; YT Icons 1.0.3 registry ID format and observer.
Minimum theme remains 5.0.58, with no exact-version lock.

## Manual acceptance
1. Replace the previous YT Buttons ZIP on staging.
2. Open an existing custom button and check its appearance remains unchanged.
3. Pick a native icon in Content. In Design > Icon choose left, right, 12–72 px
   size and different spacing. Check preview and published page.
4. Save, reopen, duplicate, then clear the icon. Check independently styled
   siblings, hover color, keyboard focus, and a narrow mobile layout.
5. If YT Icons is installed, select a Lucide, Tabler and uploaded My Icons
   icon and verify frontend rendering, reload, and saving.
6. Confirm the standard Button element is unchanged.

## Automated verification
- Implementation commit: `3349e9bce90f5caa3e5723f40de78ef149242e6c`.
- GitHub Actions run 52107475718, PHP 8.5.4: all 8 plugin PHP files and two fixtures linted, 115 inherited/schema checks plus 39 targeted icon checks, 154 total passed.
- Verified exact ZIP contents and archive integrity. SHA-256: ac60aabec94246350fe30c26b7574bb316cf05c39beb144172534c9d56e6d2d9.
- Live editor, preview, publication and YT Icons integration remain pending manual verification.
