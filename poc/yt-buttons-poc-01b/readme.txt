=== YT Buttons POC-01B ===
Version: 0.0.3
License: GPL-3.0-only
Requires at least: 6.1
Requires PHP: 7.4

STAGING ONLY — not a production plugin.

YOOtheme Pro 5.0.58+ is eligible with API/schema guards; no exact-version lock.
Source reviewed: YOOtheme Pro 5.0.60, supplied privately. Runtime qualification pending.

One sample preset has a stable ID, an editable name, background colour and
corner radius. It uses a fixed CSS class on native Button items. The actual
native style selection, link, label, icon, classes and template remain intact.
It applies when the native Style is Default, Primary, Secondary or Danger.
Plain links, text styles and other native elements are intentionally out of scope.

STAGING TEST
1. Deactivate the separate POC-01A probe. Install/activate POC-01B.
2. Open Tools > YT Buttons POC-01B. Copy the diagnostic report if the adapter
   is not "ready". Set the sample name, background colour and radius.
3. Create a disposable page in YOOtheme. Add a native Button with three items,
   each with a working link and label. Choose a supported native style on all.
4. Open first item > Settings > Button: select the named sample under
   YT Buttons preset (POC). Select it for the second item too. Leave the third
   item's preset Native / no change. Save and reopen.
5. Check published frontend (also logged out) and editor preview. Two buttons
   should show custom design, third native style. Test their native links.
6. Return to Tools > YT Buttons POC-01B. Rename sample, change radius and colour,
   save. Reload preview and published page; clear the staging cache if needed.
   Both selected buttons should update, without editing their individual layouts.
7. Deactivate POC-01B; confirm native appearance and action return. Reactivate
   and check that the sample comes back.
8. Send results and diagnostic report. Delete disposable page before uninstalling.
   Deactivation retains the sample; plugin deletion explicitly erases the option.

No theme files are changed or redistributed, no appearance-only front-end JS,
and no external service. The sample settings page is an intentionally plain
WordPress Tools page. The full visual designer is not part of this POC.

Source: https://github.com/hankimuye/YT-Buttons
