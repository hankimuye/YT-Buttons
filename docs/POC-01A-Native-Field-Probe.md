# POC-01A — Native Button schema and persistence probe

**Build:** 0.0.1 · **Date:** 2026-12-27 · **Status:** Prepared; live qualification pending.

Owner approved AR-01 and REQ-01. The first technical gate is intentionally split into the smallest useful steps, because the installed commercial YOOtheme theme and staging WordPress session are unavailable in the development workspace.

## Scope

Read-only capture of native builder type metadata using the builder.type event pattern observed in YT Forms. The optional field experiment adds an independent select field to the existing native button_item definition only if the observed default fieldset has the supported flat or tab structure documented by YOOtheme. Neither alters native style options, content, templates, render transforms, proprietary theme files, or site-wide CSS. The experimental field is not a real design preset and has no visual effect.

Evidence:
- [Existing YT Forms integration](https://github.com/hankimuye/Forms4YT/blob/main/yt-forms/yt-forms.php)
- [Existing YT Forms builder.type listener](https://github.com/hankimuye/Forms4YT/blob/main/yt-forms/includes/i18n.php)
- [YOOtheme builder field/fieldset and transform documentation](https://yootheme.com/docs/wordpress/developers-elements)

The plugin is scoped to the exact 5.0.59 parent theme. The Tools page is accessible only to manage_options administrators; writes require nonce and capability. The temporary, per-user diagnostic session expires in 30 minutes, and no diagnostic data leaves WordPress automatically. The field experiment occurs only when explicitly armed by the same administrator. Logged-out pages are not modified; there are no frontend assets or rendering changes. Do not install on production or save the experimental field on a permanent page.

## Test protocol

1. On a staging WordPress/YOOtheme 5.0.59 site, install the probe ZIP and activate; open Tools > YT Buttons POC.
2. Click Start read-only capture. Open a disposable page in the YOOtheme builder and insert a native Button with two items. Open one item and inspect settings. Return to the Tools page and refresh. Copy report 1.
3. If report 1 includes button_item, click Start optional field test. Reopen the page and inspect the first item. The YT Buttons POC — field test selector is expected to appear only on the recognized item schema. Set Sample preset (test only); leave second item untouched. Save and reopen. Check selector value, label, link and native appearance; copy report 2.
4. If the field is absent, schema unsupported or persistence fails, stop and send the report; no native output decoration is attempted at this stage.
5. Clear the session, delete the disposable page and deactivate/delete the probe.

## Qualification status

| Gate | State |
|---|---|
| Q01 target environment / safe load | Pending actual runtime |
| Q02 native field extension | Candidate only; pending actual runtime |
| Q03 save and reopen | Pending manual persistence test |
| Q04 scoped style | Not started |
| Q05 shared preset / rename / fallback | Not started |
| Q06 embedded link coverage | Not started; metadata for observed Panel/Grid families only |
| Q07 cross-cutting | Not started |

The pure schema fixture test is provided in tests/poc-01a-schema.php; it examines supported flat/tab layouts, collision/unknown-layout fail-closed behavior, unchanged native field/default/template/transform data and metadata redaction. The workspace has no PHP interpreter, so fixture execution and PHP lint are not claimed. A ZIP archive integrity/content check is performed separately. The actual field/rendering contract must not be inferred from fixtures alone.

## Next step

POC-01B: once the runtime schema report arrives, choose the proven native extension seam, inspect the render contract, test one shared sample with adjustable radius and color, and verify isolation, save/reload and native appearance while disabled. If the expected field seam is not present, report the exact failure and revise the route before implementing a production adapter. No production code is authorized yet.
