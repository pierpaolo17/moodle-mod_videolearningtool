# U-007 browser automation exit audit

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

Current tree: Video Learning Tool **1.7.256** (`2026111301`). Decision recorded 2026-11-09.

## Decision

**U-007 is closed on the accepted 1.7.240 baseline.** Its essential browser/provider/role matrix has real
execution on the six Moodle/PHP/database jobs below. Accepted 1.7.241 consolidated that evidence and the
manual-audit handoff; its actual ZIP/server/strict and six-job release/main CI have passed. Reset and complete
assisted language review are accepted on actual 1.7.250; see the [targeted review](27_LANGUAGE_REVIEW.md).
U-017 remains closed. U-020 manual accessibility and integrated production gates remain separate.
Candidate 251 adds lifecycle integration tests awaiting native CI. This document does not certify
accessibility or a live provider deployment.

## Exact accepted baseline

| Evidence | Accepted value |
|---|---|
| Real release / version | 1.7.240 / `2026110603` |
| Distributed ZIP files | 408 |
| ZIP SHA-256 | `be83a2bbf806c6e95bc05d971b9a12d291575e8909b2b9a1f45af5930e71ae1e` |
| Merged main commit | `2d047f5c59792e4c8798a31209f19cfa9ecc15f7` |
| Corrected candidate | `3447cdfbadcef64332f21655b17a58f5d27045ba` |
| Main / candidate CI runs | `42634054361` / `42630177127`, all six jobs successful, attempt 1 |
| Repository equality | All 430 Git blobs agree between candidate and main; all 408 distributed files match |
| Per-job browser result | 50 scenarios / 1,074 steps, all passed |
| Per-job PHPUnit result | 379 tests / 4,076 assertions, all passed |
| Strict validator | 10 PASS / 0 WARN / 0 FAIL in all jobs and both supplied server instances |
| Server report SHA-256 | `5a9f16b2c4bc89d0fa951855be8728cfceee3cc5abbe4fa4eb50b5a23660d577` |

The actual server report runs **canon, lint, grunt, phpunit** on Moodle 5.0/5.3, PHP 8.3.6: 166 clean PHP
files, PHPCS zero errors/warnings, PHPUnit 379/4076 and Grunt Done. AMD build hashes before/after are identical:
`325cbe9919b087c4d4e1e01cebd7108530e943c212c4699aa6525adcd3f7db51`. The report does not run Behat or the local
`--preset=full` command. Browser evidence and the multi-version milestone come from the recorded CI, not
an inferred server execution. PHPMD retains 24 reviewed findings; configured analysis gates pass, with
Psalm informative totals 732/760 unchanged. Reviewed advisory debt is not a zero-finding claim.

## Multi-version browser milestone

| Moodle | PHP | Database | Browser | Behat | PHPUnit |
|---|---|---|---|---|---|
| 5.0 | 8.2 | MariaDB | Chrome | 50/1074 passed | 379/4076 passed |
| 5.0 | 8.2 | PostgreSQL | Chrome | 50/1074 passed | 379/4076 passed |
| 5.1 | 8.3 | MariaDB | Chrome | 50/1074 passed | 379/4076 passed |
| 5.2 | 8.3 | MariaDB | Chrome | 50/1074 passed | 379/4076 passed |
| 5.3 | 8.3 | MariaDB | Chrome | 50/1074 passed | 379/4076 passed |
| 5.3 | 8.3 | PostgreSQL | Chrome | 50/1074 passed | 379/4076 passed |

This covers both boundary versions and all four supported Moodle branches. The two databases on boundary
versions complement the intermediate-version jobs; six environments still represent one browser profile.

## Original exit criteria and evidence

| Original criterion | Recorded evidence | Decision |
|---|---|---|
| Essential playback/interactions/integrity/roles have browser coverage | Exact filename/contract matrix in [browser guide](22_BEHAT_BROWSER_TESTS.md); all 50 cases execute | Satisfied |
| HTML5/YouTube/Vimeo retain seek/resume/tracking contracts | Production adapters, local media/SDK doubles and accepted server writes across completion, seek gaps, rollback, end/replay/rate, attention and role cases | Satisfied within adapter scope |
| Browser fixtures and locators are stable | Corrected group idnumbers, expected-denial handling and selector/data separation; both final runs pass all 50 cases in every job | Satisfied on recorded tree |
| Complete matrix passes Moodle 5.0 and 5.3 | Four boundary-version database jobs above | Satisfied |
| Full 5.0–5.3 milestone has no version-specific regression | Six-job candidate/main milestone, matching exact ZIP and supplied server checks | Satisfied |

The original roadmap prefers deterministic local harnesses and tests external **adapter contracts**, avoiding
public-network availability as an automation dependency. Firefox/Safari/other-engine and public iframe
availability were not additional prerequisites in those exit criteria. Prior current-guide wording keeping
U-007 open solely for such checks is superseded by this audit. No test, guard or CI job is removed or weakened.

Replay proves that already watched coverage is not counted twice. Request-id retry and once-only completion
side effects additionally have behavioural PHPUnit cases in `tracker_test.php` and `tracking_effects_test.php`.
No forced transport-timeout browser experiment or full Cartesian combination of every role/provider/action
is claimed. Seeded UI/resume cases and unseeded earned-viewing cases remain explicitly distinguished.

## Remaining work and reopening rules

- Complete unrecorded Moodle 5.3 [manual observations](19_ACCESSIBILITY.md#manual-evidence-protocol-u-020) when available; retain the eight scoped Moodle 5.0 PASS already reported.
- Record live provider, cookie/consent and content accessibility results during deployment/content acceptance.
- Retain completed assisted review of eight packs on accepted 250; native linguistic sign-off is a separate claim.
- Perform the integrated production/lifecycle/privacy/benchmark gate on one exact release ZIP.
- Then evaluate Moodle App, implement the agreed multilingual VTT subtitle phase, and continue with common
  authenticated-provider foundations, OneDrive/SharePoint, Zoom Cloud Recording, Google Drive and cross-provider hardening.

An evidenced adapter/UI regression reopens its affected U-007 cell; a new provider needs its own contracts.
Additional engines are tested and recorded when relevant to the deployment. Do not infer that they passed
from this Chrome milestone. Manual audit does not automatically generate a release: record a green result;
create a focused correction only for a concrete finding. Do not reopen structural U-017 for advisory metrics.

## Current reset and review scope

Assisted review of 997 keys / 7976 values remains complete. Actual 251 accepts the two real course
backup/restore/privacy cases with native PHPUnit 381/4296, Behat 52/1154 and strict 10/0/0. Candidate 252
connects Moodle's standard reset callback to the unchanged legacy implementation and adds real course-reset/
activity-deletion tests; expected 383 PHPUnit methods, assertions to measure, Behat 52/1154 unchanged. Its
native and actual-package gates remain pending. Eight manual PASS on 248 / Moodle 5.0 / Academi / Windows 11 / Chrome /
NVDA remain scoped; 5.3 manual observations are unrecorded. See the [integrated record](28_PRODUCTION_EXIT_AUDIT.md).
U-017/U-007 remain closed; finish earlier web/App work, then agreed VTT subtitles, authenticated foundation,
OneDrive/SharePoint → Zoom → Google Drive and hardening.
