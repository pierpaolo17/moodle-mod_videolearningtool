# Source-grounded language review

## Current evidence

Actual 1.7.258 is accepted; [the current audit](09_DOCUMENTATION_AUDIT.md) records
the complete evidence and the bounded 1.7.259 candidate scope. Earlier candidate
checkpoints below retain their original pending statements as historical evidence.
Manual Moodle 5.3 accessibility remains on standby.

## 1.7.258: security follow-up

Accepted actual baseline257/main d6e8705e:422 matching package files, server PHPCS/lint173
clean, PHPUnit414/4695 and strict10/0/0 on50/53, unchanged AMD builds, six-job candidate/main
CI, Behat52/1154 without reruns and three lifecycle lineages on selected50/53MariaDB.
Package SHA-256:59fff2d7214a6828c1544b896d489ecebb8bbefb1821e72c6a3384ca845cc504.

Candidate258 adds15 PHPUnit methods and two provider browser scenarios, including real
backup/restore with injected legacy XML. PHP/Moodle are unavailable locally: native
PHPCS/lint/static/PHPUnit/Behat/lifecycle and actual package/server acceptance remain pending.
Actual Moodle Grunt AMD Node22 passed; only two sources/four build-map outputs changed.
AMD smoke and adapter tests pass. Three historical Node scripts fail identically on257/258:
privacy_static_test and backup_restore_static_test expect obsolete pre-refactor contracts;
tracker_segment_test lacks a core/str harness dependency. They are existing tooling debt,
not native passes. A fresh external review is required before claiming a new security grade.
Native257 PHPMD28 and Psalm740/768 advisories remain recorded; no zero-warning claim.

No schema/savepoint/service/retention-task/OAuth change. No general legacy-data migration
per maintainer; retain the synthetic demo. Manual5.3 accessibility remains standby; Tiles
visual checking is pending. After full final acceptance proceed directly to the next roadmap
patch without reconfirmation. New sources precede the App; App-to-browser trial stays skipped.

[Security follow-up](29_SECURITY_REVIEW.md).

## 1.7.258: security review corrections

The accepted baseline is actual 1.7.256/main 26cf86ed: 418 matching files,
server PHPCS/lint 171 clean, PHPUnit 396/4581 on Moodle 5.0/5.3, unchanged Grunt build digest,
strict 10/0/0 on both sites, and six-job candidate/main CI with the selected lifecycle paths.
Candidate 1.7.257 has 18 additional native regression methods; they have not been run in this
workspace. Native canonical/static/PHPUnit/Behat/lifecycle and actual package/server acceptance
remain pending. A new external scan is required before claiming a new review grade.

Permanent note/bookmark erasure and legacy backup handling are still open. Their existing
soft-delete/retention semantics are unchanged. DDL-helper separation, general request-controller
refactoring, per-user browser resume keys and POST-only Analytics downloads remain separate work.
Microsoft OAuth configuration remains local-only, with no remote access or new media playback.
New sources follow this security work; the App remains afterwards. The App-to-browser trial is
skipped, multilingual subtitle expansion is deferred, manual Moodle 5.3 remains on standby,
and the synthetic demo data is retained.

[Security review corrections](29_SECURITY_REVIEW.md).

## 1.7.257: provider connection foundation

Actual255/main36ab70ed is accepted:415 matching files, server PHPCS/lint168 clean, Unit385/4540 on50/53 and strict10/0/0; six-job candidate/main CI passes52/1154 Behat and selected lifecycle paths. The shipped255 benchmark confirms current_userid10 and6/92 median queries in40 samples.

This candidate adds a Microsoft OAuth service reference in site settings (default: None), a read-only configuration service and provider_status.php. Credentials remain owned by core. Checks inspect provider type, enabled/service usage, client configuration, HTTPS endpoints/site and the core system-account/scope state. They do not exchange or refresh tokens or contact Microsoft. OneDrive/SharePoint is not yet a selectable video source.

The maintainer now prioritises authenticated sources: OneDrive/SharePoint, Zoom Cloud Recording, then Google Drive; the App comes afterwards. The App-to-browser/HTTPS trial is explicitly skipped. The full multilingual subtitle extension is deferred because it is not bounded reliably to one release across HTML5 and provider overlays. Existing transcripts and captions remain supported. Manual Moodle 5.3 accessibility stays on standby.

Candidate256 native validation remains pending. Expected inventories:442 repository/418 distributed files,170 distributed PHP plus1 repository helper,1141 named PHP callables (1134 distributed+7 repository-only),654 AMD callables and8 packs of1001 keys. Schema, AMD, AJAX/player/tracking and CI are unchanged. New11 PHPUnit methods need native execution; no App or remote-provider pass is claimed. Older candidate-pending sections below are historical checkpoints.

Current tree: Video Learning Tool **1.7.256** (`2026111301`). Assisted review recorded 2026-11-11.

## Completed semantic scope and its limits

The cumulative assisted source review covers **all 997 keys per pack / 7976 values** in DE, EN, ES, FR,
HI, IT, PL and PT. This pass adds the last **208 keys / 1664 values**, without reusing a previous key.
The accepted earlier scope contains 789 keys / 6312 values. No current key is outside this review claim.
This is not native linguistic sign-off, WCAG certification or proof of every deployed provider/browser.

The complete manifest is the sorted key set in [the canonical pack](../../lang/en/videolearningtool.php), identical
in every pack. SHA-256 of those 997 UTF-8 key names, newline-separated with a final newline:
`06d08c38e974996779f5ce9f6e05fce742c322b33c880c4f4091cc9f27983903`.
All existing keys, order, Moodle placeholder multiplicities, literal Forum template tokens and numeric
tokens are preserved. Retained strings without an active rendering call do not imply new functionality.

## Accepted actual baseline

- 1.7.249 / `2026111102`, 412 files identical to main `667e678b52eaa6fe04e93a717c4bfed9efda535d`.
- ZIP SHA-256: `d71f3c7e7b4c895cbd7fbbfbd1456f31bca2643f40f881263e4795edd223ae8c`.
- Server report SHA-256: `1210838cb96ad931452ac616ce2bc2aee8b1db67fdd4d367f918f4def0aa0789`.
- Candidate/main CI `43014227736` / `43017694467`: six jobs each pass first-attempt Behat 50/1074,
  PHPUnit 379/4076, Grunt and strict 10/0/0. Actual Moodle 5.0/5.3 server reports pass PHPCS/lint 166,
  Grunt and PHPUnit 379/4076; both supplied strict outputs are 10/0/0. AMD hashes before/after Grunt match.
  The known Browserslist notice, 24 reviewed PHPMD findings, Moodle alias deprecations and Psalm informative
  totals 732/760 remain recorded. Configured gates pass; no zero-advisory claim is made.

## Current source findings

- `report.php` showed reset controls only with full report access and `mod/videolearningtool:managereactions`,
  but its direct reset POST required only the historical full-report gate. The candidate adds the missing
  management check before learner validation or deletion, preserving POST, sesskey and visibility checks.
  Technical capability keys/role grants are unchanged. The legacy-named permission now describes its actual
  reset use; editing reaction definitions remains governed by Moodle activity editing, not this reset guard.
- `tracker::update_state()` retains rejected segments as `servervalidated = 0` audit rows for stale sessions,
  blocked forward intervals or server-credit rejection; rejected request replay also returns `-1`.
  `save_segment` maps all these cases to `suspicioussegment`. The warning now states that the segment was not
  counted as viewed time, without falsely claiming absence from storage or only an elapsed-window cause.
- `core/api::call()` returns null before transport when offline deferral is requested; it does not itself
  install an automatic offline queue. The diagnostic says “not sent”. Its transient-error branch retries
  the request, not the error. Focus-exception wording retains hidden-document pause only when enabled,
  plus unchanged server validation. Existing Moodle group descriptions are preserved, not migrated by text.
- Targeted corrections distinguish viewed percentage from full activity completion in the Polish outline,
  video seeking from textual search in the Spanish override description, and acknowledgement of reading
  from receipt/acceptance in ES/HI. Polish preset help no longer invents a lowercase-only restriction;
  units/labels, Italian diacritics and Hindi wording are aligned. Grade labels refer to viewing progress,
  not assignment submissions; the existing real report grading path is unchanged.

Sources: `report.php`, `report_access`, `learner_scope`, `save_segment`, `tracker`, `focus_policy`, `core/api`,
`presets.php`, `locallib.php`, native grade integration and the current Behat/report/interaction tests.
The reset guard is a deliberate production-logic change; this candidate is not described as wording-only.

## Exact changed keys and values

- `acknowledgement:checkboxlabel`
- `debug:ajaxdeferredoffline`
- `debug:ajaxretry`
- `debug:timedtexttimefailed`
- `focus:exceptiongroupdescription`
- `integrity:settingsheader`
- `outline:nodata`
- `outline:percent`
- `presets:key_help`
- `presets:reactions_help`
- `reactioniconcategory:activity`
- `reactionpreset:none`
- `videolearningtool:grade`
- `videolearningtool:managereactions`
- `videolearningtool:managereactions_desc`
- `videolearningtool:overrideplayersettings_desc`
- `warning:notetruncated`
- `warning:suspicioussegment`

| Pack | Values changed |
|---|---:|
| DE | 8 |
| EN | 7 |
| ES | 10 |
| FR | 8 |
| HI | 11 |
| IT | 9 |
| PL | 12 |
| PT | 8 |

Total: **73 values across 18 existing keys**. Six strings change in every pack; other changes are targeted.
Public AJAX method names, warning codes, capability keys, DB fields, CSV headers and persisted data are preserved.

## Manual accessibility evidence

The maintainer supplied M01–M08 marked PASS on **1.7.248 / Moodle 5.0 / Academi / Windows 11 / Chrome / NVDA**.
These are reported executed observations, no longer NOT RUN. The report was received on 2026-11-11; exact
browser/theme/NVDA versions and execution date were not supplied. Moodle 5.3 manual coverage is unrecorded.
See the [scoped manual record](19_ACCESSIBILITY.md#manual-evidence-protocol-u-020). Do not infer manual
249/250 execution from unchanged DOM or from automatic tests. Later wording changes have their own delta.
U-020 is partially covered; U-017 and the accepted essential U-007 milestone remain closed.

## Acceptance update and current candidate

The complete assisted review and reset guard were accepted on actual 250/main `7a5b5f391dcc1ef0fd63f8640ce325e93f9ada25`,
with candidate/merged CI, both server reports and strict 10/0/0. The observations below retain the initial
250 candidate history. Corrected CI and a fresh post-merge 5.3/MariaDB retry passed; this does not establish
why that job's test server stopped initially. No language value changes in 251. Its two new lifecycle tests
are pending native CI; see [current integration evidence](28_PRODUCTION_EXIT_AUDIT.md).

## 1.7.250 candidate history and roadmap

The candidate retains 412 files, 166 PHP files, 31 documents per EN/IT guide, 345 inventory rows and 654 AMD
callables. PHP callables become 1103 through two test-only helpers. XMLDB remains `2026110601`, with
7 tables / 151 fields / 22 indexes / 22 foreign keys. ER changes only version labels. AMD, backup/privacy
implementations, nine services, existing role grants and CI/static-analysis rules are unchanged.

Two new browser scenarios submit real same-session POSTs with a valid session key. A full-report viewer
without the management grant must receive only the matching nopermissions denial; all captured plugin,
native grade/completion and other-learner records must remain identical. An authorised viewer must reset
only the selected learner, clearing its grade/completion while preserving other learners. Playback and
completion evidence is browser-earned; the points grade is an explicit ordinary Moodle grade fixture.
The denied page is checked and restored inside the step, retaining Moodle's automatic exception hooks.

The six uploaded CI artifacts match commit `d75af28e890d12c7dab4edd507c404ac3f3f1ad9` in run
`43075665485`, attempt 2. Every supplied report passes **379 PHPUnit tests / 4076 assertions**,
**52 Behat scenarios / 1154 steps** and strict **10/0/0**; no Behat scenario rerun is present in those reports.
Grunt completes in all six environments. This is real CI evidence, not a native execution in this workspace.

Overall CI remains blocked by one PHPCS warning: the new denied-reset assertion has 133 characters at
helper line 1636, beyond the 132-character limit. The same-version correction wraps that expression only
and updates the helper locations in both callable inventories. Assertions, runtime, translations, XMLDB,
AMD, version and CI rules are unchanged. The corrected candidate needs a new successful six-job run before
merge, followed by post-merge CI and actual merged ZIP/server/strict acceptance.

PHPStan and the configured Psalm scopes pass. Psalm reports 733/761 advisory issues, versus 732/760 for
accepted 249: one additional advisory per analysed Moodle branch. Its detail is not displayed in the supplied
reports, so its cause is not inferred. The 24 PHPMD findings are byte-identical to accepted 249. No claim of
zero findings or unchanged advisory totals is made.

Finish the integrated web/lifecycle/privacy/benchmark gate and remaining scoped manual evidence; complete
the App decision, then implement agreed multilingual VTT subtitles before authenticated foundation,
OneDrive/SharePoint, Zoom Cloud Recording and Google Drive. No VTT runtime extension is included here.

## Current lifecycle acceptance

Actual 251 also accepts the real backup/restore/privacy cases. Candidate 252 adds standard reset callback discovery
and native reset/deletion cases; no language value changes. See [the current evidence](28_PRODUCTION_EXIT_AUDIT.md).
