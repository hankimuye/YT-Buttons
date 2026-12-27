=== YT Buttons POC-01A ===
License: GPL-3.0-only
Version: 0.0.2
Requires PHP: 7.4

STAGING ONLY. This is a disposable qualification probe, not the YT Buttons production plugin.
Eligible range: YOOtheme Pro 5.0.58 or newer, subject to API and schema checks.
Source reviewed: 5.0.60. Runtime qualification is pending; eligibility is not a
claim of compatibility with every version.

1. Upload this ZIP through Plugins > Add New > Upload Plugin and activate.
2. Open Tools > YT Buttons POC. Start read-only capture.
3. Open or create a disposable test page in the YOOtheme builder; add a native
   Button element with two items and open one individual item. Do not edit a live page.
4. Return to Tools > YT Buttons POC; refresh. Copy the report.
5. If button_item is present in the report, optionally start the field test.
   Open the disposable page again. Find "YT Buttons POC — field test" in the
   individual Button item's settings. Choose Sample preset (test only).
   Leave another button item untouched. Save, reopen and see if the choice persists.
   This experimental field does NOT style buttons.
6. Send both JSON reports and note whether the field appeared and survived reload.
7. Clear session on the Tools page, delete the disposable page and deactivate/delete
   the probe. No native theme files are changed. Session metadata expires after 30 minutes.

Reports contain environment versions and field/fieldset/transform/template key
metadata, not page content, URLs, credentials or theme source. Report is not
transmitted automatically. Capture/field mode is restricted to the same logged-in
administrator; field experiment is enabled solely for that user's 30-minute session.
Unsupported theme versions or schema shapes fail closed. No frontend assets.

Source: https://github.com/hankimuye/YT-Buttons
