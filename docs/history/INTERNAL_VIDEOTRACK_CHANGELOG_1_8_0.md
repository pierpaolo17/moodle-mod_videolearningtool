# Historical internal predecessor — not the unrelated catalogue plugin

This is the original internal VideoTrack development history, preserved for attribution.
Video Learning Tool public releases begin at1.0.0. It is not a migration contract.

# VideoTrack changelog

## 1.8.0 - 2026-11-30

### Consolidate 1.7.275 as the first 1.8 release

- Promote the functional code of 1.7.275 at the maintainer's request. Set the
  release to 1.8.0 and Moodle plugin version to 2026113000, dated 30 November 2026.
- Update current documentation, inventories, schema reference labels and bilingual
  release notes. Preserve the historical release entries below.
- Keep player/tracking/completion, grades, CSV, activity duplication, privacy,
  backup/restore, services, schema, AMD source/build/maps and language packs unchanged.
  No new data migration, cleanup or completion recalculation is required from 1.7.275.
- Record the actual accepted 1.7.275 main/tree, install archive and server/CI evidence
  in docs/en/46_RELEASE_1_8_0.md and its Italian counterpart. Old results are baseline
  evidence; native 1.8.0 CI and test-server checks remain to be executed.
- Keep Microsoft preparation/diagnostics distinct from supported student playback.
  Retain the unreported 1.7.275 manual UI checks and live integration gates explicitly.
- Counts: 536 repository/507 distributed files; 211 repository/210 distributed PHP;
  1639 named PHP (1632 distributed), 668 AMD; 671 unit methods; 86 expanded Behat
  scenarios/1600 steps; 8x1083 language keys; 48 AMD sets. Schema 7/152/22/22 and
  9 AJAX methods unchanged.


## 1.7.275 - 2026-11-27

### Inspect a saved Microsoft activity reference through the existing administrator diagnostic

- Add a saved-activity shortcut in the optional Microsoft preparation group for
  site administrators. Open another tab and explain that unsaved edits are excluded.
  The URL carries only the course-module id, never a resource identity or credential.
- Require site configuration and owning-course activity management before reading
  the current saved identity. The bound POST form accepts only an allowlisted
  operation and uses the current user's core OAuth account. Forged ids, references
  and shared-account fields cannot replace the saved target. Each request reloads it.
- Keep GET local and reuse metadata/page/private-preview guards and personal
  transport on explicit POST. Empty/unbound/invalid/mismatched references stop locally.
  Keep the general diagnostic and fixed core OAuth return. No player source, viewing
  credit, data write, token copy, media import/proxy, schema or AMD change is added.
- Add 15 native PHPUnit methods and 2 browser scenarios, including fresh personal HTTP
  responses and denial after success with exact evidence/grade/completion snapshots.
  Existing controller guard assertions remain, with its trusted optional form context.
- Accept actual 274 ZIP SHA256
  31f6f085edfe3f1c82f4a6eb418bb3ce08c26b3ed934047741e9e61435bdb220:
  main 5e939e64/tree ec807599, 501 exact files. Candidate/main six jobs, Unit 656/6922,
  Behat 84/1571 first pass, both populated lifecycle matrices and all strict checks
  pass. Actual server canon/lint 210 shared, native builds and Unit 656/6922 pass both.
  Maintainer confirms all three manual checks on 2026-11-27. Ordinary recalculation
  and previously recovered evidence remain accepted. Retain actual Browserslist
  advisory and Psalm informational debt; do not claim them zero.
- Counts: 534 repository/505 distributed files; 211 repository/210 distributed PHP;
  1639 named PHP (1632 distributed), 668 AMD; 671 unit methods;
  86 expanded Behat scenarios/1600 steps; 8x1083 keys; 48 AMD sets.
  Schema 7/152/22/22 and 9 AJAX unchanged. Native 275 CI/lifecycle/server/manual reports
  remain pending; no local PHP runtime. HTTPS/Microsoft unavailable; live delegated
  access, iframe authentication and supported telemetry remain required before playback.


## 1.7.274 - 2026-11-26

### Correct the initial candidate's native CI findings

- Review run 45866268225 on commit 1773d14b/tree a69be2cd: all six matrices
  pass Behat 84/1571 on the first pass, JavaScript 38+harness, strict 10/0/0
  and native Grunt. Every 48-source/96-build hash matches both uploaded artifact
  families and the candidate. Both populated lifecycle jobs remain skipped.
- Correct 12 Code Checker formatting errors in the two new test files. Make
  the POST fixture use a raw ampersand separator, independently of HTML URL
  configuration on Moodle 5.0/5.1. Explicitly overwrite its existing denied
  capability in the full-profile fixture and assert the effective course scope.
  The original suite runs all 656 tests: two failures on 50/51, one on 52/53;
  these fixture failures are not reported as runtime playback regressions.
- Load Moodle's real custom-profile API in the shared static-analysis bootstrap
  so PHPStan/Psalm can discover its function and constant. Add no suppression
  or synthetic definition. Qualify the global function/constant explicitly.
- Cast both sides of the hidden-field visibility comparison: Moodle defines
  PROFILE_VISIBLE_NONE as a string. Extend the scoped-permission test with
  private and fully hidden fields; a course-only override must not expose the
  latter. Preserve the documented system permission requirement.
- Keep 274/2026112600, schema, counts, all AMD outputs, ordinary recalculation,
  accepted recovery rows and all previous browser assertions. Corrected native
  PHP/PHPCS/PHPUnit/static-analysis, CI and populated lifecycle gates are pending.


### Preserve copied settings, clarify CSV permissions and retire temporary recovery

- Resolve the optional Forum reference after all activity mappings exist. Same-site,
  same-course duplication keeps the compatible existing destination; full course
  restore can resolve a later Forum. Omitted or incompatible foreign-course targets
  stay disabled with a warning. No raw source id is temporarily activated.
- Use PHP-safe fractional playback checkbox names throughout the form and defaults,
  with compatible internal dotted aliases. Preserve stored speed/control scalars
  when a caller supplies a stored record rather than checkbox aliases.
  Unchanged inherited playback/control choices retain site inheritance.
- Preserve disabled CSV preferences and explicit none/inheritance across unrelated
  saves. Apply read permissions at export. Administrators can access supported
  fields outside Moodle's identity display list; authorised profile/email access
  and custom visibility follow Moodle rules. Show a specific unavailability reason.
  No global identity configuration or role capability is changed.
- Remove the temporary historical-recovery checkbox and its browser request path.
  Retain ordinary completion recalculation, accepted recovery269 rows and the
  internal compatibility engine. Installation does not rewrite or recalculate data.
- Add 11 PHPUnit methods for actual duplication/course/partial restore, PHP POST
  parsing, CSV output, scoped permissions and preferences. Extend the recovery test
  to check ordinary recalculation preserves accepted rows. Add 2 real browser
  scenarios for duplication plus an unrelated save and the ordinary recalculation UI.
- Accept the actual 273 ZIP SHA256
  1f9f7fd2deeb01a7d374448e7fa80aabd33572229c9bee0cdb4c3d8e4327797f,
  commit e3097257/tree e413a886:496 files match the approved Git export. Candidate
  and main have six successful jobs, all Behat 82/1541 first pass and both populated
  lifecycle matrices. Server report SHA256
  126163137969f410ba105dc1e1348d0a42d3a27ede7a70bfc836458aef9262c0
  passes canon/lint208 shared PHP, both Unit 645/6663 and unchanged native AMD hashes;
  strict 10/0/0 on 50/53 and maintainer manual duration/banner acceptance complete 273.
- Counts: 530 repository/501 distributed files, 209 distributed PHP, 1617 named PHP,
  668 named AMD, 656 unit methods, 84 Behat scenarios/1571 steps, 8x1080 language keys,
  48 unchanged AMD sets. Schema 7 tables/152 fields/22 indexes/22 foreign keys and
  9 AJAX methods are unchanged. Native 274 PHP/CI/lifecycle/server/manual gates are
  pending. Copies that already lost settings require manual correction.

## 1.7.273 - 2026-11-25


### CI server diagnostics — 2026-11-26

- Verify main merge 65dd8183/tree9a528128 matches the corrected candidate exactly.
  Main run 45812588108 attempt1 passes four jobs; 51/53 MariaDB lose HTTP service
  during Behat and automatic retries cannot connect. Attempt2 passes 51 MariaDB
  (82/1541); 53 MariaDB loses HTTP again at a different scenario (58/82 before the
  cascade). PHPUnit 645/6663, JS38, strict10/0/0 and native assets pass in both new
  reports. 53 MariaDB populated lifecycle remains skipped; no release acceptance.
- moodle-plugin-ci4.5.13 disables the PHP server's output. Run the same Behat command,
  Chrome profile, SCSS checks, tags and automatic retry policy with CI-owned PHP and
  Selenium processes. Retain PHP output, Selenium tail and timestamped process exit
  status before intentional cleanup. Fail immediately when PHP exits unexpectedly,
  including exit0; do not restart it or weaken any functional assertion.
- Add nine local process-fixture checks: gate success/failure, classic/public layouts,
  startup failure, signalled and zero exits, interruption cleanup, occupied listeners
  and refusal outside Actions. These are Python fixture tests, not native PHP/Docker
  acceptance. The native CI rerun must establish the actual server exit cause.
- CI and documentation only; no PHP/AMD/language/schema/version changes. Both new
  Python files are export-ignored. Counts:525 repository/496 distributed files;
  all existing PHP/AMD, language, unit and Behat counts remain unchanged.



### Candidate correction — 2026-11-26

- Correct nine PHPCS formatting errors in the duration test, preserving every
  executable token and assertion. Initial run 45778182389 passes all six functional
  matrices (Unit 645/6663, Behat 82/1541, 38 JavaScript groups, strict 10/0/0 and native
  assets); 50 MariaDB fails only Code Checker. 53 MariaDB lifecycle passes three lineages;
  50 MariaDB lifecycle remains unexecuted after the quality failure.
- Keep the mandatory Moodle guard intact and scope the known Psalm
  ParadoxicalCondition false-positive exception to db/services.php in psalm.xml.
- Make ALL / AT LEAST ONE completion instructions explicit in all eight languages.
  Update the existing completion-layout assertion without changing AND/OR semantics.
- Match dismissible player notices to the provider privacy banner's typography,
  spacing and content width. Preserve configured media/study-tool width, ARIA,
  dismissal, timeouts, data and tracking. PHP/CSS/text only; all AMD assets unchanged.
- Keep 273/2026112501 and all counts. Corrected quality checks, full CI/lifecycle,
  server and visual acceptance remain pending; no premature native pass is claimed.

### Check source duration whenever activity settings are submitted

- Enforce configured duration <= available source duration for YouTube, Vimeo and
  uploaded HTML5 media. Keep deliberately shorter values and never silently
  truncate a positive duration copied from another activity when its link changes.
- Probe positive existing values when opening settings and fetch current metadata
  for Save and display, Save and return to course, and Cancel, regardless of the
  fields edited. Cancel checks and warns, then discards changes without saving.
  requestSubmit preserves normal Moodle validation and the original button.
- Discard stale results, bound provider waits, clean up temporary players and guard
  duplicate submission. Intermediate repeat-field actions remain immediate.
  Missing/invalid metadata warns and permits an explicit manual save without resetting it.
- Validate a small source-bound transient browser report in PHP, with an explicit
  hidden-input id and matching form-config coverage. It is not a persisted setting
  or an authenticated metadata service. Schema, retained watching evidence, source
  availability and accepted tracking/replay semantics are unchanged.
- Add 10 source/compiled Node groups to CI and five PHP unit methods. Preserve all
  82 Behat scenarios. Adapt two existing settings-save steps to a reserved sixty-second
  SDK fixture and the real form submit handler; no live YouTube metadata in those tests.
  Include actual maintainer Grunt outputs, archive SHA256
  b5c4292a4d9362e4ec95ad3e009273de75d1503c6853c67272351926cb650fb3.
  All 48 source / 96 build hashes and maps match; 10 source + 10 compiled duration
  groups pass in the native log and after incorporation. Only the form module and
  its two outputs change. The runner reports original-tree restoration.
- Accept the actual 272 ZIP SHA256
  4776fb1dda089a8e1ed701a477c751d44d5b78b5f4ba0c47399671879a5a2e64,
  matching main 18305f5e / tree 789f590d. All six main CI jobs and server 50/53
  canon/lint, native Grunt, PHPUnit 640/6618 and strict 10/0/0 pass; the maintainer
  confirms real YouTube report replay works. These are 272 acceptance results.
- Counts: 523 repository / 496 distributed files, 207 distributed PHP, 1591 named PHP,
  668 named AMD, 645 unit methods, 82 Behat / 1541 steps, 8×1078 language keys, 48 AMD sets.
  Schema: 7 tables / 152 fields / 22 indexes / 22 foreign keys; 9 AJAX methods.
  PHP/Moodle, PHPCS/PHPUnit, 273 CI/lifecycle/server and live duration UI remain pending.

## 1.7.272 - 2026-11-25

### Preserve newer provider state when a report replay seek completes

- Reproduce the YouTube 270 race on source and native compiled modules: a late
  programmatic-seek completion restores a pre-autoplay pause after PLAYING. Normal
  playback is then treated as a forbidden forward seek, causing rewind and recovery speed.
- Restore the captured seek fallback only while the tracker is still seeking.
  Preserve newer play/pause/end/destroy events, normal replay speed, real pauses and
  the existing forbidden-seek/credit rules. Shared helper only; no role bypass.
- Add three Node groups, retaining the existing six: staff/learner replay at all
  configured recovery rates, provider-state ordering and a genuinely blocked jump.
  Add two Behat scenarios clicking the report link after browser-earned reactions.
  Retain all 640 unit methods and 80 prior scenarios. Schema, privacy, credentials unchanged.
- Accept the actual 271 ZIP SHA256
  3bb6462e50fcfb4d59b0947322ab64a405b26c6b778f1bd8124111585b51f3f2,
  main 99d4195f/tree ee7f092e; 490 distributed files match. Candidate 45497048064 attempt 2
  and main 45578816355 attempt 1 pass all six jobs, Unit 640/6618, Behat 80/1484, strict 10/0/0,
  native Grunt and both lifecycle matrices with six reconstructed preservation hashes.
  Server 20261125_105411 passes eight outcomes: canon/lint 207 shared, both 640/6618 Unit,
  unchanged native Grunt hashes on 50/53; user strict 10/0/0 on both sites.
- Counts:519 repository/493 distributed files, 206 distributed PHP, 1582 named PHP, 660 named AMD,
  640 unit methods, 82 expanded Behat scenarios/1541 steps, 8 x 1076 language keys, 48 AMD sets.
  Include verified maintainer native Grunt outputs; archive SHA256
  a6ce3d08275774f01fb2cd4b350c2f07c405f0336533f445705f894ff3175eb2.
  All 48 source/96 build hashes, maps and 18 source/compiled Node group results match.
  Only the helper and its two native outputs change; originals are restored by the
  runner. The failed Node 26 attempt is resolved by selecting supported Node 22.
  Native 272 CI/server and real provider acceptance remain pending. No data rewrite
  or completion recalculation is introduced. Keep Microsoft HTTPS/account gates open.

## 1.7.271 - 2026-11-24

### Prepare stable Microsoft activity identities and portable backup

- Add optional validated activity metadata, separate from the active video. Require
  course activity-management permission for changes and an enabled selected local
  Microsoft service for new bindings. Preserve sparse/unchanged edits and permit
  authorised clearing of obsolete references. No Graph call or token acquisition.
- Add one nullable TEXT field with an idempotent additive upgrade. Retain seven
  tables, now 152 fields, 22 explicit indexes, 22 foreign keys and nine AJAX methods.
  Preserve tracking hotfix/recovery and all existing learner data; no recalculation.
- Backup only version/provider/drive/item ids, regardless of user-data inclusion.
  Exclude the local issuer and raw JSON. Restore validates a separate portable child,
  ignores raw parent bindings and always requires deliberate destination association.
  No credentials, preview URLs or access grants are imported.
- Add 20 unit methods, including four real course backup/restore tests, and two local
  browser scenarios. Retain all 620 prior methods and 78 scenarios. Add eight strings
  per language, activity Privacy metadata, paired guides/inventories and schema diagrams.
- Accepted270 matches the actual uploaded ZIP (SHA256
  3927f8ec40f199f52fe5d5f92d490f648244cdbcb59fea17569bc06e1711aa2d),
  main63325ff0923543bda9ae3548a2f713cb80bae4b9/tree61bc6635. Corrected candidate
  45392734528 and main45424709649 each pass six jobs: Unit620/6483, Behat78/1458
  without retry, strict10/0/0, native Grunt and both historical lifecycle matrices.
  Server report20261124_173403 passes canon/lint203shared, Unit620/6483 and unchanged
  native Grunt on both50/53; both maintainer strict outputs pass10/0/0.
- Counts: 516 repository/490 distributed files, 206 distributed PHP,
  1582 named PHP callables, 660 named AMD, 640 unit methods,
  80 expanded browser scenarios/1484 steps, 8x1076 keys, 48 AMD sets.
  Native271 CI/server and live HTTPS/Microsoft acceptance are pending at delivery.
  Microsoft remains unavailable as a tracked source; demo data stays untouched.

### Initial271 CI correction

- Run45485426732 on9a08e411/tree751c6824 executes640unit methods/6610assertions
  with one existing documentation-marker failure on all six matrices. All20new
  functional methods pass. Restore the literal VideoTrack prefix in both audit
  headers; retain every test and assertion. Fix15reported PHPCS spacing findings
  in the two new test files with byte-identical executable token streams.
- All six matrices pass Behat80/1484without retries, strict10/0/0, native Grunt and
  existing tracking JS regressions. Six embedded/native-wrapper pairs verify the
  exact48source/96build/map bytes and source commit. Runtime/AMD/schema unchanged.
  PHPStan clean; Psalm one guard finding plus763/791info and PHPMD40advisories remain.
- Historical lifecycle steps are skipped after the failed gates. Corrected-candidate
  complete CI/lifecycle and main/server checks are still required. Keep the separate
  YouTube report-replay source fix for the next release; do not bundle it here.

## 1.7.270 - 2026-11-24

### Resume personal Microsoft video discovery on the accepted tracking hotfix

- Correct four PHPCS file-DocBlock findings from initial270 commit9974b13a.
  Add the form file header while retaining its @var annotation and every executable
  PHP token; update paired inventories. Initial quality job passes Unit620/6483,
  Behat78/1458, Grunt, strict10/0/0 and lint202. Fresh complete corrected CI is pending.
- Rebase the suspended268 search onto accepted269, keeping all tracking, recovery,
  native AMD outputs and existing CI gates. Preserve the temporary recovery option.
- Add protected personal drive search through core OAuth: explicit bounded query,
  one Graphv1 metadata GET/top20, same-drive video validation and private reusable
  references. Retain POST/sesskey/capability, TLS, timeouts and endpoint guards.
  Do not follow continuation/telemetry URLs or fall back to the system account.
- Add25unit methods and3local browser scenarios. Retain all595existing unit methods
  and75scenarios; extend one exact Privacy assertion by searchquery. Add8strings in
  each language and declare the query transfer. Schema,9AJAX,activity playback,
  credential storage and media delivery remain unchanged.
- Accept the actual269 ZIP, SHA25694200cf7c2d8da43478abd44e39f3c31b6ecae23af2487e28add19f61d7dd45e,
  mainad9dc8ec/tree823ae1cc. Candidate45251028653/main45260313398 each pass six jobs,
  Unit595/6280, Behat75/1428 without retry, strict10/0/0, Grunt and both lifecycle
  matrices with independently verified preservation snapshots.
- Server269 passes shared canonical/lint198clean, Unit595/6280 and native Grunt on
  both50/53 with unchanged build hashes; both validators10/0/0. Maintainer reports
  installation and historical recalculation success on2026-11-24. PHPMD35advisories
  and Psalm1guard finding per run plus757/785info remain visible.
- Inventories:509repository/483distributed files,202distributedPHP,1542namedPHP,
  660namedAMD,620unit methods,78expanded scenarios/1458steps,8x1068keys and48AMDsets.
  Native270 CI/server and live Microsoft tenant/browser acceptance remain pending.
  Demo resumes separately on5.3; existing demo data is retained.

## 1.7.269 - 2026-11-23

### Urgent viewing-continuity hotfix from accepted267; Microsoft268 paused

- Import canonical native Grunt output from correction1 commit b0814083/tree9f773f11.
  Run45240781127 passes Unit595/6280, Behat75/1428 and standalone JS in all six
  matrices; canonical PHP checks pass in the quality job. Only AMD freshness fails.
  Verify all48source hashes and96build/map hashes per artifact; all six native
  outputs are byte-identical. Replace24stale build/map files without changing PHP,
  AMD sources, tests, workflow or recovery policy. Rerun full CI before merge;
  historical upgrade/populated uninstall and server acceptance remain pending.
- Correct the rejected initial269candidate a8d58ffd/tree80a28a42: retain all595unit
  methods and recovery semantics, expand canonical PHP formatting/docblocks, update
  the old source-string wallclock check and add real-play waiting before both new
 12–17s browser assertions. Reuse core navigation for the settings link.
- Initial native CI executes all six matrices: Unit594/595, Behat73/75 with two repeatable
  short-wait failures, strict10/0/0 and standalone JS pass. Native Grunt builds but
  rejects24Babel-generated files. PHPCS51errors/1warning; analysis advisories remain
  visible. Keep native freshness checks intact and export real Grunt output from a
  separate guarded CI-only command. That preparatory correction required the native
  output now imported above; its failed freshness gate was not waived.

- Restore YouTube periodic saves on no-forward-seek natural playback paths. Preserve
  the strict live server/session/seek ledger instead of accepting arbitrary long spans.
- Capture pause/tab/random-pause boundaries immediately. Share an acknowledged cursor
  with in-flight heartbeats, serialise resume after final saves and isolate late replies.
  Never rotate a cursor on rejected/null saves or reset newer intervals from initial config.
- Keep configured duration authoritative in live progress, retain acknowledged interval
  unions across out-of-order successes, and return existing state for empty callbacks.
- Stop observing/emitting viewport integrity events. Scrolling for notes/bookmarks never
  closes tracking. Keep historical diagnostic rows and real tab-hide policy; visible
  resumes and Vimeo fallback restarts establish a fresh server handshake.
- Add unchecked teacher opt-in to reconstruct starvation-sized historical rejected rows
  supported by matching server playstart/session/receipt time and current restrictions.
  Preserve originals; append idempotent derived recovery269 evidence under state lock/
  transaction, then recalculate through the existing completion path. Missing/ambiguous
  evidence stays unrecovered. Normal and privacy-retention rebuilds remain unchanged.
- Add12PHPUnit methods and2Behat scenarios; strengthen3random-pause browser assertions.
  Run standalone source/build JS regressions in CI. Five targeted failures reproduce
  on accepted267 and pass locally on269; see native CI evidence above. Full candidate
  acceptance and production verification remain pending.
- Base this release on actual267, excluding the abandoned Microsoft-search268 work.
  Use forward version2026112300 to permit installation over either267or268 without
  database downgrade. No schema/service change, data deletion or automatic bulk repair.

## 1.7.267 - 2026-11-21

### Reuse Microsoft video identities without retaining temporary URLs

- Add an explicit reusable-reference mode to the existing administrator diagnostic.
  Keep manual ids as the default, including drive-only metadata and its explicit
  system-account option. Reference mode requires a video and the current personal
  account; inactive manual fields cannot override the selected identity.
- Accept a bounded version1 JSON identity containing only provider, local core issuer
  and opaque drive/item ids. Reject extra fields, URLs, credentials, invalid types,
  unsupported versions and another selected issuer before OAuth/Graph. Recheck the
  selected service after POST/sesskey validation before resolving the target.
- Offer an escaped read-only identity only after a successful personal video result.
  Keep it separate from diagnostic JSON. Every reused preview performs fresh metadata
  and preview requests through existing core OAuth; denied access never revives an
  earlier URL. No URL cache, background refresh, new token store or activity writes.
- Preserve Graph transport/result guards, OAuth connection handshake, source switches,
  XMLDB, AJAX, AMD, Privacy transport and all560existing unit methods/70scenarios.
  Add23native unit methods,3local Behat scenarios and8strings in each language.
  Stable activity persistence/backup, learner launch resolution, live browser/provider
  authentication and supported telemetry remain separate gates.
- Accept actual266 from mainb9a98179/tree5b59ea93: all490repository blobs/modes and
  466exported files match. Candidate/main each pass6jobs, Unit560/6074, Behat70/1358
  without retries, strict10/0/0 and Grunt. Both lifecycle matrices pass with6snapshot
  hashes independently reconstructed and126actual shared-file content checks per run.
  Initial266 PHPCS28 and Graph complexity55 findings are fixed by the corrected run;
  retain31PHPMD baseline findings and751/779unclassified Psalm information.
- Actual266 server passes all8command outcomes: shared canonical/lint194clean,
  Unit560/6074 separately on50/53 and both Grunt builds with recorded hashes unchanged.
  Both maintainer strict outputs are10/0/0. Demo retained; manual53accessibility STANDBY.
- Inventories:495repository/471distributed files,195distributedPHP,1467PHPcallables
  (1460distributed+7helper),654AMDcallables,583unit methods,73expanded scenarios,
  8×1058language keys and48unchanged AMD sets. Native267 CI/server and live Microsoft
  browser/preview remain pending; local source/patch checks are not native execution.

## 1.7.266 - 2026-11-20

### Add a private native Microsoft diagnostic preview

- Add an explicit personal-account preview action to the protected administrator form.
  Require POST/sesskey, site-configuration capability and explicit drive/video ids.
  Keep ordinary GET local, and never fall back to the shared system identity.
- Validate video metadata before one bounded Graphv1 JSON preview POST. Reuse core
  credentials and the accepted TLS/timeout/no-redirect policy; never request content,
  create sharing grants, import files or proxy media through Moodle.
- Keep the temporary caller-only getUrl outside diagnostic JSON, stored settings and
  activity records. Restrict public-cloud embed destinations, preserve opaque bytes,
  escape iframe attributes and retain no-referrer/non-cacheable responses. Reject
  POST-only preview forms and unsupported URL shapes. Preview readiness does not
  establish browser playback or authorise learner progress/completion.
- Refuse plain or unfamiliar preview authentication without emitting an iframe.
  Recognise current non-empty embedded credential keys only; document the announced
  April2027 Entra-header transition as an unimplemented browser-authentication gate.
- Declare Microsoft diagnostic and browser-preview transfers in Privacy metadata,
  with paired privacy summaries and translated resource/authorisation/URL descriptions.
- Add30native unit methods and3deterministic browser scenarios. Scope one existing
  controller regression to its original-page link branch, retaining its no-iframe
  contract. Preserve all other529existing unit methods and67browser scenarios.
  Add10strings per language and paired setup/security/live-test guides.
- Accept actual265 from maindba3cd1b:461distribution files match485repository blobs,
  modes and export set; server8command results pass, shared canonical/lint192clean,
  Unit530/5612 on50/53, Grunt recorded hashes unchanged and both strict10/0/0.
  Main all6CI pass Behat67/1327 without reruns and all lifecycle paths. Retain initial
  candidate53service outage and5.1note retry history without claiming a product fix.
- Inventories:490repository/466distributed files,193distributedPHP,1426PHPcallables
  (1419distributed+7helper),654AMDcallables,560unit methods,70expanded scenarios and
  8×1050language keys. Acceptance266 and real Microsoft tenant/browser preview remain
  pending. Retain schema/services/AMD/source policy/CI rules/demo and manual53standby.
- Review initial candidate0edd6d23 / run44889284032: all6jobs pass Unit560/6074,
  Behat70/1358 without retries, strict10/0/0 and Grunt. The50MariaDB job fails28
  formatting errors in the new preview test; its lifecycle is skipped. The53
  lifecycle passes all3lineages with3independently reconstructed snapshot hashes
  and63actual shared-file content checks. This candidate is not accepted for merge.
- Correct the28test formatting violations without changing test tokens/assertions.
  Move the unchanged preview-response parser from the Graph transport to the preview
  result factory after a new PHPMD class-complexity55 finding. Keep the same1MiB/
  depth16 limits and Graph exception boundary. Refresh paired inventories/audit.
  Version2026112001 and all CI rules are unchanged; corrected native CI is required.

## 1.7.265 - 2026-11-20

### Retain browser evidence after a successful Behat retry

- Attempt faildump upload on every job outcome, retaining available initial-failure
  screenshots/HTML when an internal rerun succeeds. Missing dumps remain ignored;
  artifact names and14day retention are unchanged.
- Record the completed Behat step outcome, UTC time, memory and process names/RSS
  before lifecycle. Do not record process arguments/environment or probe HTTP after
  the command: upstream normally tears down its servers at that point. This final
  snapshot does not diagnose an earlier outage or prove an out-of-memory event.
- Retain the exact Behat command, exit handling, assertions, rerun defaults, six-job
  matrix, quality rules and lifecycle condition. No runtime fix is claimed for the
  transient note visibility assertion; new native265 CI is still required.
- Accept actual264 from main247bfb4b:459distribution files/191PHP match the accepted
  repository/export tree, all8server commands pass, shared canonical/lint192clean,
  Unit530/5612 on50/53 and maintainer strict10/0/0 each. Corrected candidate all6CI
  pass; main all6pass after one5.1 internal scenario retry and a fresh5.2 job following
  localhost8000 unavailability. Preserve that history; the service outage cause is
  not established. PHPMD31 and Psalm750/778information remain recorded.
- Add paired evidence/interpretation guides and update release inventories/audit.
  The485repository/461distributed files contain the same191distributedPHP,
  1376PHPcallables,654AMDcallables,530unit methods,67scenarios and8×1040language keys.
  Production code apart from version metadata is unchanged. Retain demo/manual53
  standby; live Microsoft delegated browser round trip remains unexecuted.

## 1.7.264 - 2026-11-19

### Connect the administrator's personal Microsoft account through core OAuth

- Add an explicit POST connection button to the existing protected diagnostic, shown
  only when local personal readiness is complete. Ordinary page GET remains local.
- Reuse core's current-user OAuth factory, configured scopes, callback and token
  management. No shared-account fallback or private credential store is introduced.
- Bind the return to a random one-use, ten-minute session marker with user/issuer.
  Require sesskey, recheck configuration/endpoints, consume before core completion,
  refuse overridden login destinations/protocol fields and clear response parameters
  by redirecting to the fixed clean diagnostic URL. Provider errors stay redacted.
- Keep personal connection separate from Graph/video access and tracked playback.
  Existing metadata/page-link services, system CLI and every508 prior unit method
  remain unchanged. Add22 native methods and1 deterministic browser scenario;
  add6 strings per language and an English/Italian administrator guide.
- Accept actual263:454 package files matching main9d1cd700, server190canonical PHP
  clean, Unit508/5490 on50/53 and both strict10/0/0. Corrected candidate/main all6CI,
  Behat66/1318 and lifecycle pass; PHPMD31 baseline retained, form finding resolved.
- Initial264 candidatee0704420 passes Unit530/5611, Behat67/1327, strict10/0/0
  and Grunt in all6jobs. Its50MariaDB job fails4boilerplate spacing errors in2new
  files;50lifecycle is skipped.53lifecycle and other quality gates complete.
- Correct the two headers to the accepted Moodle boilerplate. Complete the callback
  with a nonce-only API; read its error indication after request validation/consumption
  instead of passing a boolean argument from the controller. Retain denial/replay
  protection and strengthen the existing denial regression. Keep2026111901 and all
  CI rules unchanged; a fresh corrected native run is pending before merge.
- Native264 and a complete live Microsoft tenant/browser round trip are pending.
  Keep schema, AJAX, AMD, source policy, demo and manual53 standby state unchanged.

## 1.7.263 - 2026-11-19

### Resolve the original Microsoft video page under the personal account

- Add an explicit provider-page action to the protected administrator form. Require
  the current personal account and an item id; never use the shared system account.
- Resolve a validated video with one fixed-host Graph metadata GET selecting webUrl.
  Keep the private URL separate from allowlisted JSON diagnostics, including object
  serialisation. Accept only supported HTTPS SharePoint public-cloud destinations,
  reject unsafe components/known bearer query keys and preserve opaque URL bytes.
- Render a new-tab provider-page link with noopener/noreferrer and no-referrer policy.
  The browser Microsoft identity may differ from the delegated account. No viewing,
  completion, grade, content import or Moodle streaming is added; playback stays false.
- Share existing metadata transport and personal-account guards without changing
  system CLI semantics, selectors, timeouts, redirects or token ownership. Retain
  all488 previous native unit methods and63 scenarios; add20 methods/3 scenarios.
- Document the external preview-auth transition as a future integration gate, not
  an iframe player. No preview/content/sharing endpoint or permission grant is used.
- Accept actual262:449matching package files, server PHPCS/lint188clean,
  Unit488/5267 on50/53, strict10/0/0, candidate/main all6CI and lifecycle PASS.
  Main/package/server acceptance for263 and live tenant/browser checks remain pending.
- Initial263 candidate8dac0008 passes all6CI jobs, Unit508/5490, Behat66/1318
  without retries, strict10/0/0 and lifecycle. PHPMD reports32findings: the31
  accepted baseline findings plus form validation cyclomatic complexity10.
- Extract provider-link field requirements into a small private form helper, keeping
  error values/precedence and metadata defaults. Keep2026111900; corrected native CI
  is pending before merge. No thresholds, exclusions, tests or demo data are changed.

## 1.7.262 - 2026-11-18

### Distinguish personal Microsoft access from the shared system account

- Add a current-user account choice to the protected administrator metadata form.
  Reuse Moodle's public user OAuth API and its session/refresh handling for the
  selected service. Never fall back to the system client on missing login or denial.
- Derive separate local user readiness without requiring a shared system account;
  retain every other configuration check. Share the same fixed Microsoft identity
  endpoint guard between system and user probes before either client factory.
- Require site-configuration capability in the personal probe, validate targets
  before OAuth, check the current client's login state before Graph and return only
  redacted metadata. Core can update user credentials; VideoTrack/demo data is retained.
- Add16 native unit methods and2 deterministic browser scenarios, with4 new strings
  per language. Existing system CLI semantics and all261 regression methods remain.
- Accept actual261:444matching package files, server PHPCS/lint186 clean,
  Unit472/5183 on50/53, strict10/0/0, candidate/main all6 CI and lifecycle PASS.
- Native262 and live connected-tenant tests remain pending. This admin check is not
  learner playback authorisation. No new player, login/consent flow, cloud file
  import, Moodle streaming proxy, schema, service or AMD is introduced.

## 1.7.261 - 2026-11-18

### Add an administrator Microsoft connection check

- Correct the bootstrap comments after run44395198345: provide a complete file
  PHPDoc before the namespace and keep the variable type hint free of trailing
  prose, as required by Moodle CodeSniffer3.7.0. Executable tokens are unchanged.
  PHPStan/Psalm now have no configured errors; all Unit472/5183 and strict10/0/0 pass.
  Five browser jobs pass61/1268;50MariaDB lost its local HTTP server during Behat
  (connection refused;two reruns unavailable), so its lifecycle was skipped.
  This comment-only correction requires fresh CI; no runtime cause for the server
  outage is established, and no checks, assertions or CI gates are weakened.

- Correct the three new static-analysis findings in the initial green six-job CI:
  read the Moodle configuration through a typed local alias instead of a file-level
  global declaration, and check the system site-configuration capability directly
  when registering the administrator page. No analysis suppressions or gate changes.
- Initial261 CI passed Unit472/5183, Behat61/1268 without reruns, strict10/0/0,
  canonical185+1 and all three lifecycle lineages on50/53MariaDB. PHPStan1/Psalm2
  findings require this same-version correction and a fresh candidate run before merge.

- Add a site-configuration-only page linked from VideoTrack settings. Opening it
  reads local readiness only; an explicit POST form with a valid sesskey runs the
  existing bounded Microsoft Graph drive/video metadata probe.
- Reject URLs, paths and invalid opaque ids in the form. Escape redacted diagnostic
  output, disable page caching and keep core OAuth credentials in core. Token
  refresh can update core credentials; VideoTrack and demo data are retained.
- Add nine native form/access/CSRF tests and three deterministic browser scenarios,
  plus ten strings in each of the eight language packs and paired setup guides.
- Accepted260 main/package/server evidence is recorded in the documentation audit.
  A fresh CI run for the correction and a live Microsoft tenant test are pending. This release does
  not enable OneDrive/SharePoint playback, import media or proxy streaming.

## 1.7.260 - 2026-11-18

### Add site-wide video source availability

- Correct the remaining second260 CI assertion: pin each of the nine AJAX endpoints
  to its intended context loader, retain sesskey-before-context checks and assert
  complete declared-service coverage. Browser58/1241, strict10/0/0 and canonical
  checks already pass; PHPMD is back to31. Keep2026111800 and all runtime code;
  fresh native CI, including previously skipped lifecycle paths, is still required.

- Correct initial260 CI: preserve the existing playback handshake in stale-tab
  assertions and render disabled-source availability as a normal warning page.
  Retain all browser checks and add absent-player/fatal-error and course-return checks.
- Replace the context boolean flag with explicit access entry points and delegate
  source form definition/validation to existing helpers, addressing the two new
  PHPMD findings without rule changes. Keep2026111800; fresh native CI is required.

- Add independent administrator switches for YouTube, Vimeo and local HTML5/upload,
  all enabled by default, with affected-activity counts. Missing settings preserve
  existing sites; future cloud sources remain unavailable until implemented.
- Filter new activity choices and choose the first enabled default. Preserve an
  existing disabled edit value explicitly; reject forged saves and all-off fallback.
- Enforce disabled sources before activity writes, viewed completion/acknowledgement,
  player output, new authenticated telemetry and direct local media delivery.
  Keep reports, saved files/state and authorised owner erasure available.
- Include effective flags in validator JSON. Add 15 PHPUnit methods and four Behat
  scenarios; native candidate/main and actual-package/server gates remain pending.
- Document the optional separate Zoom repository as a future integration boundary,
  with shared connection/recording selection and a distinct VideoTrack player adapter.
  No Zoom plugin, credential fields, webhook endpoint or cloud playback is shipped.
- Start from accepted 1.7.259/main243983ae: actual ZIP433 files match repository457
  blobs; server Unit448/5071 on Moodle5.0/5.3, PHPCS/lint181 clean, unchanged Grunt
  builds and strict10/0/0. Candidate/main CI and selected lifecycle paths passed.
  PHPMD31 advisory findings and Psalm742/770 information items remain recorded.
- Inventories:462 repository/438 distributed files,182 distributed PHP,1264 named
  PHP callables (1257 distributed+7 repository helpers),654 AMD callables, eight packs
  of1013 keys. AMD/schema/upgrade/services and Microsoft diagnostics are unchanged.
  Retain the demo; manual Moodle5.3 accessibility remains on standby.

## 1.7.259 - 2026-11-17

### Add explicit authenticated Microsoft Graph metadata diagnostics

- Correct initial259 CI: inject deliberately corrupt stored URLs in the fixture,
  retain all seven targets and distinguish local userinfo rejection from unsupported
  endpoints, asserting no OAuth/Graph attempt. Extract bounded JSON/MIME validation
  to address the two new PHPMD complexity findings. Keep2026111701; fresh native
  Unit/lifecycle/canonical analysis is required before merge.
- Accept actual 1.7.258/main 2df5bb3b: all 427 package files match; server PHPCS/lint
  177 clean, PHPUnit 429/4843 and strict 10/0/0 on Moodle 5.0/5.3, unchanged Grunt
  builds; six-job candidate/main CI, Behat 54/1194 and selected lifecycle paths pass.
- Add an administrator CLI probe through the existing core Microsoft system account.
  Validate explicit drive/item ids and official identity endpoints before OAuth.
  Request only fixed-host Graph v1.0 metadata, with verified TLS, bounded timeouts,
  no redirects/retries/content downloads and redacted allowlisted JSON.
- Distinguish configuration, OAuth, HTTP and metadata failures. Convert video duration
  from milliseconds to seconds without changing activity duration or demo records.
  Core may refresh/persist its own tokens; VideoTrack stores no credentials or new data.
- Add 19 mocked PHPUnit methods and paired OAuth/Graph operational guides. Native
  candidate execution and real tenant access are pending. No selectable source or
  OneDrive/SharePoint playback is claimed; that access/playback gate comes next.
- Inventories: 457 repository/433 distributed files, 180 distributed PHP, 1238
  named PHP callables (1231 distributed + 7 repository helpers), 654 AMD
  callables, eight unchanged packs of 1006 keys. No schema, upgrade, AJAX, AMD or
  retention change. Retain demo; manual Moodle 5.3 accessibility remains on standby.

## 1.7.258 - 2026-11-17

### Complete reviewed personal-data, request and browser corrections

- Correct initial258 CI: canonical license spacing, exact README markers and
  portable TEXT assertions in backup tests. Prepare known stale browser hints before
  the second player starts and report each isolation condition; retain all checks.
  This incremental correction keeps2026111700; native rerun/lifecycle remain pending.
- Permanently erase owned notes/bookmarks with compatible AJAX responses, serialised
  retries, access checks and content-free removal events. Exclude removed personal
  items from backups/Privacy exports and legacy XML restore. Retain demo without migration.
- Move XMLDB recovery into upgrade-only helpers. Use core completion cleanup for valid
  uninstall contexts; retain scoped orphan and ambiguous-grade transactional recovery.
- Use submitted-data APIs and POST Analytics downloads. Scope browser hints by
  site/user/module/provider/video and clean course-format section HTML at output.
- Supply15 new PHPUnit methods and two browser scenarios, including real legacy XML
  backup/restore. Accept actual257/main d6e8705e,422 files, server173 clean PHP files,
  Unit414/4695, strict10/0/0 and six-job candidate/main CI. Native258 checks are pending.
- Real Moodle Grunt AMD Node22 passes; ship both changed sources/builds/maps. Three
  historical Node script failures reproduce on257 and are not counted as native passes.
- Inventories:451 repository/427 distributed files,176 distributed PHP,1203 named PHP
  callables (1196 distributed+7 repository helpers),654 AMD callables,8 packs×1006 keys.
  No schema/savepoint/service/retention/OAuth change. After full final acceptance
  continue directly to the next patch; manual5.3 stays standby and demo stays retained.

## 1.7.257 - 2026-11-16

### Enforce locked settings and dashboard privacy after external review

- Correct the initial candidate CI within 1.7.257: normalise the reaction icon
  default before reading it, retain the omitted-icon regression and assert emoji.
  Make the grade-repair source contract independent of indentation and apply the
  canonical anonymous-class spacing. No tests or CI gates are removed. Initial CI
  failed; corrected native CI and lifecycle execution remain pending.
- Enforce course override capabilities in both save callbacks before normalisation,
  database writes and caption-file changes. Preserve stored settings on update and
  site defaults on creation, including checkbox aliases and completion dependencies.
- Require aggregate activity access in course/teacher dashboards and resolve privacy
  floors per activity. Protect period and interaction summaries, render suppressed
  counts as hidden and retain batched loading and authorised exact reporting.
- Clear manual points/scale grades with null through the Grade API. Escape HTML
  user labels separately from CSV text and HTML attributes. Localise reaction warnings
  and explain authorised access to notes in all eight language packs.
- Remove focus-group creation from video GET and clean reserved groups during full
  uninstall, including the path without grades. Make grade-repair DML atomic.
- Add 18 native regression methods, including real create/update and injected repair
  failure. Fixtures create their requested configuration as an administrator and restore
  the original actor; production callbacks have no form-null permission exemption.
- Accept actual 1.7.256/main 26cf86ed: 418 matching files, clean server PHPCS/lint 171,
  PHPUnit 396/4581 on 5.0/5.3, unchanged Grunt builds, strict 10/0/0 and candidate/main CI.
- This candidate has 446 repository/422 distributed files, 172 distributed PHP files,
  1175 named PHP callables (1168 distributed), 654 AMD callables and eight packs of 1006
  keys. Native candidate/main CI and actual ZIP/server acceptance remain pending.
- Permanent note/bookmark erasure and legacy backups, DDL separation, general request
  refactoring and the two supplementary browser/export findings remain separate work.
  Schema, upgrade savepoints, AMD builds, AJAX contracts and OAuth behaviour are unchanged.

## 1.7.256 - 2026-11-13

### Prepare authenticated provider connections using Moodle OAuth 2

- Supply an empty image in OAuth test fixtures to satisfy Moodle's non-null
  database field. Use canonical method PHPDoc and insert the four new language
  keys in alphabetical order in all eight packs. Annotate the CLI configuration
  variable and explicitly terminate its unsupported-provider error branch so
  static analysis can follow variable assignment. Retain all assertions and CI
  rules. These corrections remain in 1.7.256; native reruns are pending.

- Accept actual1.7.255/main36ab70ed:415 matching files, server PHPCS/lint168 clean,
  Unit385/4540 on50/53, strict10/0/0, six-job candidate/main CI and lifecycle paths.
  The shipped CLI confirms current_userid10 and6/92 median queries across40 samples.
- Add an optional Microsoft OAuth service reference (default None), reusing core
  issuer/system-account metadata. Add read-only JSON provider_status.php, with
  explicit local-only readiness and optional strict exit status. No credentials
  are copied into VideoTrack; no token exchange, refresh, scope injection, consent,
  remote file request or new selectable video source is introduced.
- Add11 native regression methods for inert/missing/disabled/wrong-type/service
  usage, client/account/HTTPS/endpoint checks, secret redaction and no record writes.
  Native execution remains pending. Add4 administration keys in all8 language packs.
- Follow the maintainer's revised roadmap: skip App-to-browser validation, defer
  the full multilingual subtitle extension under the single-release constraint,
  implement authenticated sources OneDrive/SharePoint -> Zoom -> Google Drive,
  and return to the App afterwards. Existing captions/transcripts are unchanged.
- Inventories:442 repository/418 distributed files,170 distributed PHP,1141 named
  PHP callables (1134 distributed+7 repository-only),654 AMD callables,8 packs of1001
  keys. No DB schema/upgrade, AMD, current AJAX/player/tracking or CI-rule change.
  Candidate/main CI, actual package/server/strict and real provider tests remain open.

## 1.7.255 - 2026-11-13

### Calibrate the Analytics CLI to its selected viewer

- Accept the actual 1.7.254 package/main a42432a: all 415 distributed files match,
  server PHPCS/lint cover168 clean PHP files including the repository lifecycle
  helper, PHPUnit passes 385/4540 on 5.0/5.3, and candidate/main six-job CI passes
  Behat 52/1154 and the selected historical/partial/previous lifecycle gates.
- Record real Moodle 5.3 diagnostics on course 2: 42 returned activities, 28 synthetic
  target states, 28776 target segments and 14388 segments in the seven-day window.
  The standalone profiler's40 canonical/component comparisons match. Its controlled
  current-user 0-to-viewer 10 comparison retains all outputs in 40 runs while course
  queries drop 218-to-92 and single-activity queries 9-to-6. This identifies CLI
  context overhead; no production Analytics optimisation was applied.
- Load the selected active user's complete record and set that user as the
  in-process Moodle user before selecting activities, preparing scopes or timing
  calls. Emit current_userid beside userid so future JSON records the execution
  context. The CLI remains read-only; existing Analytics, groups, capabilities,
  privacy thresholds, aggregation and timing loops are unchanged.
- Correct both CLI guides: the benchmark always emits JSON and has no --json
  option. Document its independent default privacy threshold2, explicit site
  threshold selection, warm-cache/profiler limits and the scoped native evidence.
  Retain the validator's supported --json option.
- Update paired current-tree labels and release audits. No test, AMD, schema,
  language, lifecycle or CI-rule change. Inventories remain 439 repository / 415
  distributed files, 167 distributed PHP files, 1116 distributed PHP callables
  plus 7 repository-only helpers and 654 named AMD callables. New candidate native
  CI/server validation and the shipped CLI rerun remain pending; profiler evidence
  from254 is not a pass claim for255. Manual Moodle 5.3 remains on standby, and
  concurrent-load/worst-case benchmarks and the explicit MoodleApp decision remain open.

## 1.7.254 - 2026-11-12

### Real historical upgrade/full uninstall and native-completion cleanup

- Accept actual253/main5112341:415 package files match, both server reports
  pass384/4516 Unit and strict10/0/0; candidate/main six-job CI passes52/1154
  Behat. Package SHA-256 b7a1643ba5502424af714302bba9d99d61dc29b3820cbcc751b84ac16187522d.
- Add repository-only disposable-site lifecycle gates after successful Behat
  on50/53MariaDB: actual237 historical source, constructed partial237 DDL
  and actual253 previous source; upgrade, strict, snapshot comparison,
  repeated upgrade and full populated core uninstall with residue checks.
- Initial254 commit22466b7/run43297863869 passes ordinary384/4516 Unit,
  52/1154 Behat, strict10/0/0 and Grunt in all six jobs;167PHP quality clean.
  Both selected jobs pass actual237 upgrade/repeat but fail at native
  course_modules_completion residue after full uninstall. Checks beyond
  that assertion and partial/previous paths are unexecuted, not passed.
- Correct within the same254/version1204. Core full uninstall removes course
  modules directly without native completion cleanup. Add a positive-module-id
  helper scoped by still-existing VideoTrack course modules; invoke after
  grade cleanup and on the no-grade return. Preserve grade-repair/fallback
  logic, missing-identity no-op and foreign modules. Add one regression for
  two courses, grades/no grades, repetition and neighbouring Forum completion.
- Initial snapshots preserve14 file metadata rows, but false filearea caused
  the physical-content loop to visit no files. Enumerate seven named areas,
  require exactly one regular file in each and verify actual content hashes.
  Keep every lifecycle failure assertion and CI rule; do not relax the gate.
- Corrected candidate7561ed4/run43304629270 and merged main7145a2f/
  run43315619158 pass all six jobs:385/4540 Unit,52/1154 Behat, strict10/0/0
  and all three lifecycle paths on both selected jobs. Each selected job
  verifies63 actual shared-file hashes across seed/upgrade/repeat snapshots.
- The actual254 ZIP matches all415 approved main files. Server report
  20261113_091431 passes lint168, Grunt and385/4540 Unit on5.0/5.3; both
  supplied strict outputs pass10/0/0. Overall acceptance remains blocked:
  canonical PHPCS reports3 errors in repository-only lifecycle/site.php,
  omitted by the earlier CI scan of167 distributed PHP files.
- Complete the helper GPL boilerplate, use a guarded root resolver in
  config.php inclusion before global assignments, and use a normal inline
  comment. Keep the exact pre-bootstrap Actions/path rejection. Add explicit
  helper lint and canonical moodle-extra PHPCS to the quality job, with
  separate reports. Existing gates, exclusions and rules are retained.
  This second same254 correction needs fresh CI/server evidence; no local
  native PHP/PHPCS success is claimed. Production PHP is unchanged.
  Inventories:415 distributed files,167PHP,1116 distributed plus7 repository
  PHP functions,348 file rows. Version remains1.7.254/2026111204; core history/
  blob retention and bounded-history/manual5.3/benchmark/App limits remain.

## 1.7.253 - 2026-11-12

### Registered retention-task integration after real restore

- Accept actual 1.7.252 / main 3f9e62a: all 415 package files match the approved
  tree. Package SHA-256 659f60d7e48de2d198ab070a71b6ca3ee98506553545d09d29e712443fde61f9.
  Corrected candidate/main six-job CI and both server reports pass PHPUnit
  383/4350; Behat 52/1154 and strict 10/0/0 pass. PHPCS/lint cover 167 clean
  files and Grunt preserves AMD hashes. Retain the two initial PHPCS argument-
  layout errors corrected before merge; no all-first-attempt claim.
- Add one real lifecycle test obtaining the registered Moodle cleanup task
  after restore with learner data. Exercise unlimited retention, a finite
  window, repeated cleanup, full expiry and another repeated cleanup. Check
  both source and restored activities because retention is site-wide, only
  validated retained viewing credit, native completion, empty-state removal,
  task output and unchanged shared configuration/files/core grade rows.
- No production logic, task registration, schema, AMD, language, capability,
  backup/privacy implementation or CI-rule change. New native CI is pending:
  expected 384 PHPUnit methods, assertions to be measured; Behat remains 52/1154.
  Paired guides, exact inventories and version/ER labels are updated. 415 files,
  167 PHP, 1114 PHP callables and XMLDB 7/151/22/22 remain explicit. Real cron
  timing, failure/contention, full historical upgrade/uninstall, benchmarks,
  manual 5.3 and the production/App gate are not closed by this new test.

## 1.7.252 - 2026-11-12

### Connect Moodle course reset to the existing VideoTrack implementation

- Moodle discovers activity resets as modname_reset_userdata. The previous
  VideoTrack helper was named videotrack_reset_course_userdata, so selecting
  the existing reset option could leave its learner data untouched. Add the
  standard videotrack_reset_userdata callback and delegate to the retained
  helper. Preserve its executable body, opt-in flag/default, course scope,
  grade reset, statuses and historical direct callers. No new endpoint or
  capability is introduced; the core reset page retains its authorisation.
- Accept actual 1.7.251 / main 823a6ac: 415 files match the approved tree, package
  SHA-256 4954f75e11f146814e2d410c59bc2457e75f81eea93cfa26208311826717bbab.
  Both server reports pass PHPCS/lint on 167 files, Grunt, PHPUnit 381/4296 and supplied
  strict 10/0/0; corrected candidate/main CI passes Behat 52/1154. Preserve the
  initial nine PSR12 errors corrected before merge; no all-first-attempt claim.
- Add real Moodle course-reset off/on tests across two activities and an
  unaffected course, plus real synchronous activity-deletion tests preserving
  a neighbouring activity and linked Forum. Check plugin learner families,
  grades/completion, configuration, definitions, files, contexts and scope.
  Use the modern deletion API when available and the supported legacy helper
  otherwise, without deprecation suppression. Existing backup cases keep
  their default fixture behaviour; an optional existing course enables the
  new same-course isolation case.
- All six initial candidate artifacts on df3fe608 pass PHPUnit 383/4350,
  Behat 52/1154 and strict 10/0/0. Run 43233266763, attempt 2, remains blocked
  by two PHPCS errors on line 185 of lifecycle_integration_test.php: three
  arguments share one line inside a multiline get_records call. Put one
  argument on each line and update both callable inventories. This same-version
  incremental correction changes whitespace only in the test; executable code,
  literals, production files and CI rules remain identical. Corrected native
  CI is pending before merge. PHPMD retains 24 semantic findings; Psalm reports
  732/760 advisories, one fewer per branch than 251, without an inferred cause.
- Update paired guides, callback/security notes, inventories and version/ER
  labels. Expected corrected suite: 383 PHPUnit tests / 4350 assertions and
  Behat 52/1154, based on the initial native execution. No schema/language/AMD/
  service/role/CI-rule change. XMLDB remains
  2026110601 and 7/151/22/22; eight 997-key packs and 48 AMD sets remain intact.
  U-017/U-007 stay closed; manual 5.3 and full production/App gates stay explicit.
  Native candidate/merged CI and actual ZIP/server/strict are required before acceptance.

## 1.7.251 - 2026-11-12

### Real backup/restore and post-restore privacy integration gates

- Accept actual 1.7.250 / 2026111103: 412 files match main
  `7a5b5f391dcc1ef0fd63f8640ce325e93f9ada25`; ZIP SHA-256
  `69820512260e51382a463d3b0986e9dd89154a6d1774776483908b9ba63666e8`.
  Both server reports pass PHPCS/lint on 166 files, Grunt and PHPUnit 379/4076;
  both supplied strict outputs pass 10/0/0. Corrected candidate and
  post-merge CI pass Behat 52/1154. Retain the initial PHPCS correction
  and post-merge Moodle 5.3/MariaDB test-server failure followed by a successful
  fresh job; do not claim six clean first attempts or a proven cause.
- Add two real course backup/restore integration cases, with and without
  learner data. Check attention settings, Forum/reaction/file mappings,
  destination retention, rebuilt viewing/native completion, ordinary
  grade-item uniqueness and independent source records. Follow actual
  restore with approved-user Privacy API export, scoped user/context
  erasure and preservation of shared files and core-owned grade rows.
  The synchronous controller path uses real XML/files without archive
  compression; no historical/cross-site MBZ certification is inferred.
- Add paired production-evidence guides and update indexes/inventories.
  Correct the stale fresh-install count from 149 to 151 and obsolete current
  language-review status. Assisted review covers all 997 keys / 7976 values;
  eight manual PASS on 248/Moodle 5.0/Academi/Windows 11/Chrome/NVDA remain
  scoped; Moodle 5.3 manual observations and final deployment gates stay
  explicit. U-017/U-007 remain closed; finish earlier web/App work before
  agreed VTT subtitles and authenticated OneDrive/SharePoint, Zoom, Drive.
- All six initial candidate reports on `4edd6f3` pass PHPUnit 381/4296,
  Behat 52/1154 and strict 10/0/0. The overall CI is blocked by nine PSR12
  formatting errors in three multiline foreach headers in the new test.
  Correct their whitespace only and update both callable inventories.
  Assertions, production logic and CI rules are unchanged; a complete
  successful run of the corrected candidate is required before merge.
- Expected corrected suite: 381 PHPUnit tests / 4296 assertions and
  Behat 52/1154, based on the actual initial execution. All production logic,
  language values, role grants, XMLDB 7/151/22/22, nine services, AMD and
  CI rules are unchanged. ER changes only its version label. Native
  candidate/merged CI and actual ZIP/server/strict acceptance remain required.

## 1.7.250 - 2026-11-11

### Reset authorisation, complete assisted language review and scoped manual evidence

- Accept actual 1.7.249 / 2026111102, 412 files identical to main
  `667e678b52eaa6fe04e93a717c4bfed9efda535d`, ZIP SHA-256
  `d71f3c7e7b4c895cbd7fbbfbd1456f31bca2643f40f881263e4795edd223ae8c`.
  Six-job candidate/main CI passes first-attempt Behat 50/1074,
  PHPUnit 379/4076 and strict 10/0/0. Actual Moodle 5.0/5.3 server
  PHPCS/lint, Grunt, PHPUnit and supplied strict outputs are accepted.
- Require the existing mod/videotrack:managereactions capability for
  the real per-student report-reset POST, in addition to full-report
  access, sesskey and learner scope. This matches the existing reset
  button gate; legacy report viewing alone no longer permits a direct
  destructive request. Technical capability keys and role grants stay
  unchanged; translated labels now explain their actual reset use.
- Add real-browser direct-POST tests for denied-reset preservation and
  authorised target-only reset. Check persisted plugin tables, native
  completion, an explicit ordinary grade fixture and other learners.
  All six supplied candidate CI reports pass Behat 52 scenarios /
  1154 steps, PHPUnit 379/4076 and strict 10/0/0 on commit d75af28.
- Correct a 133-character line in the new Behat helper to satisfy
  PHPCS's 132-character limit, without changing assertions or runtime
  behaviour. Update both callable inventories. The initial candidate
  CI is blocked by this warning; the corrected candidate still needs
  a complete successful CI run before merge.
- Review the last 208 keys / 1664 values: cumulative assisted scope is
  all 997 keys / 7976 values in eight packs. Correct 73 values across
  18 existing keys. In particular, offline deferral does not promise
  an automatic queue, retry resends a request, and rejected segments
  are excluded from viewed time rather than necessarily absent from
  the audit ledger. Preserve placeholders and numeric tokens.
- Record eight maintainer-reported PASS observations on 1.7.248 in
  Moodle 5.0 / Academi / Windows 11 / Chrome / NVDA. Exact software
  versions and execution date were not supplied. These observations
  are no longer marked NOT RUN; Moodle 5.3 manual coverage remains
  unrecorded. Do not infer manual execution on 249/250 or certify WCAG.
- Update paired guides, capability descriptions, callable inventory
  and version/ER labels. XMLDB remains 2026110601, 7 tables / 151 fields /
  22 indexes / 22 foreign keys; DB, AMD, nine services and CI rules are
  unchanged. The sole production-logic change is the reset capability
  guard. U-017/U-007 remain closed; finish web/App gates before agreed
  multilingual VTT subtitles and authenticated provider integrations.

## 1.7.249 - 2026-11-11

### Activity/player/study-tool wording and remaining semantic review

- Accept actual 1.7.248 / 2026111101, 412 files identical to main
  `9e53a6f1eb042b57612aca0bae7e1b263f5771e6`, ZIP SHA-256
  `05f0c797dca4fef7cd629300b20bc00d501ea6d58e23fa67d39415e6715b6daa`.
  Both server reports pass PHPCS/lint 166, Grunt and PHPUnit 379/4076;
  both supplied strict outputs are 10/0/0. All six post-merge CI jobs
  finish successfully, with one initial Moodle 5.1 Behat visibility
  failure followed by a complete successful 43-step scenario rerun.
  Record that observation without claiming six clean first attempts
  or a proven timing root cause. Existing retry policy is unchanged.
- Review 259 additional keys / 2072 values across all eight packs:
  remaining unprefixed activity, media, study-tool and lifecycle labels,
  plus all ctrl:, html5:, source: and err: keys. Cumulative scope is
  789 unique keys / 6312 values; 208 keys per pack remain outside the
  semantic claim. This is assisted source review, not native sign-off.
- Correct nine existing strings in every pack: provider-dependent
  captions and language metadata, paused reactions, server resume and
  seek restrictions, actual Moodle file-access rules, required uploaded
  reaction icons, conditional image resizing, autoplay poster removal
  and the video-position slider label. Runtime behaviour is unchanged.
- Correct targeted minimum-distinct-reaction labels, seek/search
  mistranslations, Polish units/media labels and restore diacritics/
  Hindi script. Total: 100 values across 22 existing keys, preserving
  all 997 keys, placeholder multiplicities and numeric tokens.
- Update paired guides and current version/ER labels. XMLDB stays
  2026110601 with 7 tables / 151 fields / 22 indexes / 22 foreign keys.
  All runtime logic, services, permissions, DB, AMD, tests and CI rules
  are byte-identical to accepted 1.7.248. Native candidate CI and actual
  merged ZIP/server/strict gates remain pending.
- U-017/U-007 remain closed; U-020 manual observations remain deferred
  and NOT RUN. Complete existing web work and the App decision, then
  implement agreed multilingual VTT subtitles before authenticated
  foundation, OneDrive/SharePoint, Zoom and Google Drive. No new VTT
  capability or provider-account publication is implemented here.

## 1.7.248 - 2026-11-11

### Report/export/dashboard language review and agreed VTT sequencing

- Accept actual 1.7.247, 412 distributed files, ZIP SHA-256
  `6d120c597c97e2d9b245044daea22a212c3f203f152bb2253c31fcf7cdfa8abd`,
  matching main `68754eb1ddf76a0566a36e93526cc00d2137e4d2`.
  Candidate/main six-job CI, both actual server reports and supplied
  strict outputs pass. Manual U-020 remains deferred and NOT RUN.
- Review 179 non-Analytics report/course/teacher-dashboard keys in eight
  packs (1432 values), reusing one unchanged accepted key. Cumulative
  scope is 530 unique keys / 4240 values; 467 keys per pack remain outside
  the semantic claim. All report: keys and both dashboard families are
  now covered; this is not native linguistic or accessibility sign-off.
- Correct seven descriptions in every pack: capped reports/exports do
  not promise complete results after narrowing filters; the uncapped
  claim for the heatmap table is removed; CSV help explains allowed
  learner scope and private bookmark counts; recalculation uses retained
  server-validated segments and saved duration, not deleted evidence.
- Correct targeted dashboard/translation labels. The Italian video-time
  header/sort label becomes "Tempo del video"; CSV data values, column
  order, selection and formatting code are unchanged. Total: 71 values
  across 16 existing keys, with numbers and placeholder counts preserved.
- Record the maintainer's order: finish existing web work and App decision,
  then extend multilingual VTT subtitles before authenticated-provider
  foundation/OneDrive, Zoom and Google Drive. Existing multilingual
  transcript panels are separate; no VTT runtime feature is implemented
  here. Scope/provider limitations need their own implementation evidence.
- Update paired guides/review evidence and current version/ER labels.
  Runtime, permissions, data, DB, AMD, services, tests and CI rules are
  byte-identical to accepted 1.7.247. XMLDB remains 2026110601. Candidate
  native CI and actual merged ZIP/server/strict gates are still required.

## 1.7.247 - 2026-11-10

### Complete the Analytics-key language pass

- Accept the actual 412-file 1.7.246 ZIP, SHA-256
  `c7c65c1933c370c885f44caf413bee2200c8fd6b1dfa4d6527aa26b8191e83b1`,
  identical to main `c5527eb68e1d58b78999dc24c8f99e14b5872eb8`.
  Six-job candidate/main CI, both server reports and supplied strict
  outputs pass; U-020 manual checks remain deferred and NOT RUN.
- Review all 121 Analytics keys in all eight packs (968 values), reusing
  accepted unchanged evidence for 22 keys and examining 99 new keys per
  pack. Cumulative semantic scope: 352 unique keys / 2816 distinct values;
  the other 645 keys per pack remain outside the claim. This completes
  the report:analytics_ family, not all reports or all language packs.
- Correct three existing descriptions in all eight packs: the general
  viewing description includes retained-state fallback and unavailable
  replay metrics; privacy methodology distinguishes non-empty subgroups
  from zero counts and covers protected retention percentages; the
  no-viewing notice covers independent event summaries without assuming
  their page position or availability beyond permissions/privacy gates.
- Correct the DE/HI high-intensity heatmap legend to describe relative
  intensity without implying viewer counts greater than the selection
  maximum; align the FR repeat-viewing term with its existing labels.
  Total: 27 values across five existing keys, with keys, numeric tokens
  and placeholder multiplicities preserved.
- Update paired current guides/review evidence and version labels only.
  Runtime, data, permissions, DB, AMD, services, tests and CI remain
  byte-identical to accepted 1.7.246. XMLDB remains 2026110601; ER changes
  only current-tree labels. Native candidate CI and subsequent actual
  merged ZIP/server/strict gates remain required.

## 1.7.246 - 2026-11-10

### Reaction Analytics wording and current review evidence

- Accept the actual 412-file 1.7.245 ZIP, SHA-256
  `31b706f1bf47deb87036939fc1188668b7646490ee0fb2c3c5a53bb54fad9268`,
  identical to main `0309db75c57e379828fa9e049928bc2533e0ed6a`.
  Candidate/main CI passes all six jobs, PHPUnit 379/4076, Behat 50/1074
  and strict 10/0/0; both actual server reports and supplied strict outputs
  pass. U-020 manual checks remain deferred and NOT RUN.
- Review the 21 reaction-related Analytics keys in all eight packs
  (168 values). Cumulative reviewed scope is 253 unique keys per pack /
  2024 distinct values; the other 744 keys are outside the semantic claim.
- Correct two existing keys in each pack (16 values): the cluster-limit
  warning explains omitted eligible clusters without promising a complete
  view by disabling the overlay, or an earliest-in-time subset; the cluster
  caption refers to the threshold applicable to this report, which depends
  on permissions, rather than always the site-configured threshold.
- Update paired Analytics/review guides and current metadata, consolidate
  superseded candidate-status notes in the documentation audit, and retain
  the root changelog history. Runtime, permissions, data, DB, AMD, services,
  tests and CI rules are byte-identical to 1.7.245. ER changes only version
  labels. Local contract/applicability checks do not replace the pending
  native candidate CI and actual merged-package/server/strict gates.

## 1.7.245 - 2026-11-10

### Consolidated settings and privacy language review

- Accept the actual 412-file 1.7.244 ZIP, SHA-256
  `6590b0bc76c447f950b00c0847673af0f2610fde73c171750ebe48f2baa41dae`,
  identical to main `b6963a5beda4871f4239482a0eb0919466c7fcd4`.
  Six candidate/main jobs pass PHPUnit 379/4076, Behat 50/1074 and strict
  10/0/0. Moodle 5.0/5.3 server PHPCS/lint 166, Grunt and PHPUnit 379/4076
  pass; both supplied strict outputs are 10/0/0. U-020 remains deferred.
- Review the 110 site-setting keys and recheck eight privacy descriptions
  in all eight packs: 118 keys / 944 values, retaining accepted evidence
  for 12 unchanged settings. Cumulative scope is 232 unique keys per pack /
  1,856 distinct values; the remaining 765 keys are not claimed reviewed.
- Correct four policy descriptions in all eight languages: the default
  percentage is one AND/OR condition, focus recording and pausing have
  separate gates, and site random-pause bounds are fallbacks for activities
  without a positive saved duration. Runtime behaviour is unchanged.
- Consolidate 59 orthographic corrections in DE/ES/FR/IT/PL/PT privacy and
  note-report text, and translate seven mixed-language Hindi retention
  notices into Hindi. Total: 98 changed values across 21 existing keys.
  Preserve their meaning, numbers, keys and placeholders; add no privacy
  obligation or new collection/retention behaviour.
- Consolidate the paired language-review record around the current scope,
  retaining the complete reviewed-key manifest and source evidence. Update
  administrator/completion guides and current-tree ER labels only.
  Runtime, DB, services, permissions, AMD, test bodies and CI rules are
  unchanged. Native candidate gates remain pending; native linguistic
  quality, the remaining semantic scope and manual accessibility are not
  certified by this source-based review.

## 1.7.244 - 2026-11-10

### Completion and privacy-export wording

- Accept the actual 412-file 1.7.243 ZIP, SHA-256
  `b42316ad2be7bdef46b9c39ed88c431bd6329426add8ee47a96660107c1e94d3`,
  identical to main `942bf5965d7209673dfa8da2772928179c952052`.
  Six candidate/main jobs pass PHPUnit 379/4076, Behat 50/1074 and strict
  10/0/0. Both Moodle 5.0/5.3 server reports pass PHPCS/lint 166, Grunt and
  PHPUnit 379/4076; both supplied strict outputs are 10/0/0.
- Review all 88 privacy/completion keys in eight packs (704 values).
  The cumulative review covers 134 unique keys per pack (1,072 distinct
  values), with 863 keys per pack outside the claimed semantic scope.
- Correct five keys per pack (40 values). Explain that acknowledgement
  participates in the configured VideoTrack AND/OR rule, and broaden the
  combination label beyond percentage/reactions. Distinguish diagnostic
  segment wall-clock fields from authoritative playback-credit timestamps,
  including the server-generated playback-start row. Describe the stored
  custom-completion flag separately from Moodle overall completion.
- Preserve all keys/placeholders, runtime logic, completion rules, gradebook,
  permissions, data storage, schema, services, AMD, tests and CI. Update the
  paired review/administrator/privacy guides and ER current-tree labels.
  Candidate 1.7.244 native gates are pending; no previous result is reused
  as its execution evidence. U-020 remains deferred; native linguistic
  quality and the remaining semantic scope are not certified.

## 1.7.243 - 2026-11-10

### Integrity and historical-evidence policy wording

- Accept the actual 412-file 1.7.242 ZIP, SHA-256
  `e61dfd7547a53306303da9ec91c8cb31b245de3a94fe3238a8f9c301839c2501`,
  identical to main `b6d1afef4af7a1ea7835968586a9f6f7e329bf93`.
  Candidate/main CI pass all six jobs with PHPUnit 379/4076, Behat 50/1074
  and strict 10/0/0. Server PHPCS/lint, Grunt and PHPUnit pass on Moodle
  5.0/5.3; both supplied strict outputs are 10/0/0. U-020 remains deferred.
- Review 31 policy/help keys in all eight packs: 248 values. With two keys
  revisited from the first pass, the cumulative scope is 48 unique keys
  per pack. Correct four keys per pack (32 values) while preserving every
  key and placeholder.
- Explain that integrity report masking follows viewer permissions/scope,
  and focus-loss recording requires indicator recording to be enabled.
  Distinguish current-session note/reaction checks from historical checks:
  the historical-age window is used by notes, bookmarks and learner Forum
  links; reaction validation does not apply that window. Document the age
  of retained segment/state evidence, without promising a live-playback
  shortcut or restoration of deleted data.
- Preserve all runtime behaviour, permissions, retention, DB schema,
  services, AMD, tests, fixtures and CI rules. Extend the existing bilingual
  review record and administrator/security guides; ER changes are only
  current-tree labels. Candidate 1.7.243 gates remain pending. Semantic
  review of the other 949 keys per pack and native linguistic quality are
  not certified; no manual accessibility result is inferred.

## 1.7.242 - 2026-11-10

### Source-grounded language corrections; manual accessibility audit deferred

- Accept the actual 410-file 1.7.241 ZIP, SHA-256
  `65b04a926559ba782a5ef88a14671911e9566b0725738e66120cd1f99f1b3ebd`,
  identical to main `2f8bd011471f2ca983c235a4ed35b36d2a5c56b4`.
  Candidate/main CI pass all six jobs with PHPUnit 379/4076, Behat 50/1074
  and strict 10/0/0. Moodle 5.0/5.3 server PHPCS/lint, Grunt and PHPUnit
  pass; both supplied strict outputs are 10/0/0. Server Behat and manual
  assistive testing are not claimed.
- Defer U-020 at the maintainer's request without approving any manual case.
  Preserve its protocol and final production-gate requirement; proceed with
  the independent semantic language-review phase.
- Review 19 critical keys in all eight packs. Correct six keys per pack:
  authoritative duration for viewing Analytics, note/report visibility,
  bookmark privacy, capability-dependent aggregate masking and heartbeat
  load wording. Remove the unsupported fixed two-database-query estimate.
- Add paired review records with the exact scope and remaining limits.
  Correct guide text conflating note/bookmark access or implying completion
  of the current manual WCAG audit. Native linguistic quality and semantic
  review of the remaining 978 keys per pack are not certified.
- Preserve keys/placeholders, runtime logic, permissions, tracking,
  completion, retention, attention/focus, services, AMD, tests, fixtures,
  schema and CI rules. Update documentation and current-tree ER labels;
  XMLDB stays unchanged. Candidate release gates must still run.

## 1.7.241 - 2026-11-09

### U-007 exit evidence and U-020 manual-audit handoff

- Accept the actual 408-file 1.7.240 ZIP, SHA-256
  `be83a2bbf806c6e95bc05d971b9a12d291575e8909b2b9a1f45af5930e71ae1e`,
  identical to main `2d047f5c59792e4c8798a31209f19cfa9ecc15f7` and the final
  candidate tree. Corrected release/main CI pass all six jobs with 50 Behat
  scenarios / 1,074 steps, 379 PHPUnit tests / 4,076 assertions and strict 10/0/0.
  Server PHPCS/lint, Grunt and PHPUnit pass on Moodle 5.0/5.3; both supplied
  strict outputs are 10/0/0. Server Behat/full-preset execution is not claimed.
- Close U-007 on that accepted baseline against the original essential
  playback/interactions/tracking/roles matrix and multi-version CI milestone.
  Add paired exit audits with exact provenance, criteria mapping and limits.
  The roadmap deliberately uses deterministic local external-provider adapters;
  public-network availability and other browser engines are separate evidence,
  not newly imposed prerequisites for its original automation exit.
- Consolidate current English/Italian browser guides, removing obsolete failed
  candidate narratives while retaining timing, scope, expected-denial and
  selector/data contracts. Correct stale current-suite counts in release guides
  and update indexes, inventories and ER current-tree labels.
- Add an unexecuted U-020 manual evidence protocol for keyboard, focus, reflow,
  forced colours, screen readers and media/content flows. Every result remains
  NOT RUN until observed; green CI does not certify accessibility. A manual
  audit alone does not automatically generate a functional release.
- Documentation/version metadata only. All runtime PHP/AMD, builds, 50 scenarios,
  379 PHPUnit methods, schema, services, eight language packs and analysis/CI
  rules remain unchanged. U-017 stays closed; U-020, semantic translation review
  and integrated production/lifecycle/privacy/benchmark gates remain open.
  Candidate 1.7.241 still requires its own ordinary CI/package acceptance.

## 1.7.240 - 2026-11-06

### U-007 browser role and separate-group report boundaries

- Accept the actual 406-file 1.7.239 ZIP, SHA-256
  `959ca57bb7fcba4e9f913bccc167fbe7f1ca2a350b53b9a3ea7a8b2ea6443ed9`,
  identical to merged main `12b6bce78cdab893e5eb0946245ccd42c4092a29`.
  All six corrected release/main CI jobs pass 379 PHPUnit tests / 4,076 assertions,
  44 Behat scenarios / 830 steps and ten strict checks. Actual Moodle 5.0/5.3
  server PHPCS/lint, Grunt and PHPUnit pass, with both strict outputs 10/0/0.
  Browser evidence comes from CI; the server report does not execute Behat.
- Add three unseeded browser cases: HTML5/YouTube/Vimeo teacher-only preview
  plays and pauses without plugin segment/state or completed native viewing
  records. A user with both student and teacher roles then obtains an accepted
  play/pause cycle and native viewing completion, retained after reload.
- Add three separate-group report cases with actual browser-earned progress
  from two HTML5 learners. Check exact learner-selector ids, positive authorised
  detail, denial of direct out-of-group ids, no-membership empty scope and the
  explicit all-groups permission. Staff report access alone does not add learners.
- Six read-only/navigation helpers observe effective configuration and real
  persisted records, visit the production report and inspect rendered choices.
  No progress, ledger, completion or AJAX response is seeded. Moodle's standard
  generators configure enrolments, role assignments, groups and capability overrides.
- Initial candidate `d427dd9de1312cc421f41fb48ce670546311d5a9` passes
  47/50 Behat scenarios in all six environments, including all three role/provider
  cases. The three report-group cases fail in shared fixture creation: Moodle
  resolves group members by group idnumber, while the fixture supplied display
  names. Replace only those three references with the declared `A`/`B` ids.
  Preserve group names, permissions, playback, assertions, scenario/step counts
  and production code. Full corrected CI is required before merge.
- The next candidate `ccbe192f5b746dc5e12b6e8675e39caf9fd9f9e1` reaches the real
  report checks. Two expected `invaliduser` pages trigger Moodle's automatic error
  hook; a third case wrongly expects the all-groups learner selector to shrink
  after filtering, although its actual data table correctly contains one learner.
  Add an atomic expected-denial check that verifies exact error/message/no data
  and restores a valid report before the unchanged hook runs. Check selector scope
  separately from selected value and the sole rendered per-student row.
- Source expectations: 379 PHPUnit methods and 50 Behat scenarios / 1,074 steps.
  Actual candidate CI is required. Local extracted observer/API preview checks and
  exact patch-application checks do not constitute PHP/Moodle/browser execution.
  Production source, schema, services, eight language packs, AMD/builds, existing
  fixtures/scenarios and analysis rules are unchanged. Update bilingual inventories
  and ER current-tree labels. U-017 stays closed; U-007 awaits candidate evidence
  and explicit additional-browser/public-provider checks before exit assessment.

## 1.7.239 - 2026-11-06

### U-007 natural end, replay and playback-rate browser contracts

- Accept the actual 405-file 1.7.238 ZIP, SHA-256
  `045f70da98bb60fc5ffbcb7ddf8df55b5eb915e58c4c2efb663102f2f23f3dfe`,
  identical to merged main `27299bc43e5d63dd6e18dda7325412551fa95a14`.
  All six post-merge CI jobs pass 379 PHPUnit tests / 4,076 assertions,
  41 Behat scenarios / 722 steps and ten strict checks. Moodle 5.0/5.3 server
  PHPCS/lint, Grunt and PHPUnit pass; both supplied strict outputs are 10/0/0.
  That server report does not execute Behat; browser evidence comes from CI.
- Add one unseeded natural-end/replay case per provider using the unchanged
  60-second HTML5 fixture and YouTube/Vimeo SDK doubles. Explicitly select
  1x and 2x, observe fallback from an above-cap 4x request to 1x, then reach
  natural end at the authorised 2x speed without seeking to the end.
- Read actual ledger/state/native completion to require an accepted terminal
  end, closed server credit and bounded complete coverage. Replay an already
  validated portion from second five at 1x: require a new playback handshake,
  accepted pause and unchanged unique coverage/completion, including reload.
  No tracking, completion, AJAX result or runtime clock is injected.
- Initial candidate `79b7b5bac5c6680f760c67595780b7b1c7f11857`, workflow
  42270208398, passes 379 PHPUnit tests / 4,076 assertions, 44 Behat scenarios /
  830 steps, Grunt and ten strict checks in all six environments. The overall
  workflow is blocked by six PHPCS errors: opening/closing parenthesis spacing
  in three new multiline Behat conditions. Correct only that whitespace within
  1.7.239; all PHP tokens, assertions, time bounds and scenarios are preserved.
  Corrected candidate CI remains required before merge. Local inspection and
  exact patch-application checks do not constitute a local PHPCS execution.
- Update bilingual guides, inventories and ER current-tree labels. Production
  PHP/AMD, generated builds, SDK fixtures, schema (151 fields), eight language
  packs (997 keys), services, capabilities and analysis rules are unchanged.
  U-017 remains closed; U-007 still requires relevant roles/groups and explicit
  additional-browser/public-provider evidence before its exit can be assessed.

## 1.7.238 - 2026-11-06

### Teacher attention intervals with duration-derived defaults

- Accept actual 1.7.237 ZIP (402 files), SHA-256
  `2fd1bb42353f939e2fb4f8fe8115b2a6e4dab1d27682a9fe90215664f3295f1a`,
  identical to merged commit `baa07ab580c15f8924ecb812a5832231e981bed2`.
  All six release/main CI environments pass 369 PHPUnit tests / 3,988 assertions,
  33 Behat scenarios / 618 steps and ten strict checks. Actual Moodle 5.0/5.3
  server PHPCS/lint, Grunt and PHPUnit pass; both supplied strict outputs are 10/0/0.
  The uploaded server report does not run Behat; browser evidence is from CI.
- Keep the existing activity on/off switch. Automatic random-pause bounds now
  use one third and two thirds of the saved teacher-authoritative duration,
  rounded to whole wall seconds and bounded to 60–7200. Duration zero uses the
  existing site interval. Optional activity `randompauseminseconds` and
  `randompausemaxseconds` overrides accept empty/zero as automatic; one explicit
  bound adjusts only its automatic counterpart if ordering requires it. Equal
  bounds give a fixed interval; the form rejects inverted explicit pairs.
- Add a bounded policy resolver, raw form validation, canonical save/import
  normalisation and two XMLDB integer fields, with an idempotent upgrade and
  explicit backup/restore support. Keep zero values dynamic after duration edits.
  Existing rows and older backups acquire automatic defaults. Reuse the site
  labels and add five corresponding keys in every language pack (997 each).
- Add behavioural policy/form/persistence tests and an actual Moodle duplication
  round trip for manual and automatic settings. Add five browser configuration
  cases and three real one-minute provider pause/resume cases. The latter use
  unchanged 60-second fixtures at half speed; no clock, ledger or AJAX injection.
  Expected source counts: 379 PHPUnit methods and 41 Behat scenarios /
  722 steps, pending candidate CI. Local Grunt/source-map and isolated controller
  checks are recorded separately and do not certify Moodle runtime.
- Update English/Italian guides, inventories, lifecycle/security notes and all
  ER formats. Seven tables now contain 151 fields, with the same 22 explicit
  indexes and 22 foreign keys. AMD/player/tracker code and builds, services,
  capabilities and analyser rules are unchanged. U-017 stays closed; resume
  U-007 after this functional release is accepted.

### Initial 1.7.238 CI correction

- All six initial jobs pass strict and AMD build checks; PHPUnit fails only the existing alphabetical
  language-order contract, and Behat passes 38/41 scenarios. Its three new attention checks do pause the
  media, but the 0.5x test rate is absent from the actual [0.75, 1] allowlist. The unchanged server correctly
  rejects those segment writes. Select 0.5x and 1x through the real activity checkbox fields and require
  the effective allowlist before the driver changes rate. Keep real one-minute timers and all accepted
  pause/frontier/resume assertions intact; do not relax server validation.
- Sort all 997 language keys without changing their values; correct the overlong step annotation and
  class-closing whitespace. Move the new validation method into the cohesive attention policy so the
  existing form-validation facade returns below the class-complexity threshold; do not change analysis rules.
- Use the current course-format duplication API where available, retaining the legacy helper on Moodle
  5.0/5.1. This addresses the deprecation notice introduced on Moodle 5.2+. Add a regression test proving
  the selected 0.5x rate survives the real module save and reaches the server allowlist. Expected counts
  are 379 PHPUnit methods, 41 Behat scenarios / 722 steps, pending the corrected candidate CI. Production
  AMD, tracking guards, schema, saved settings, language values and release code remain unchanged.

## 1.7.237 - 2026-11-05

### Browser rollback interactions and authorised HTML5 recovery

- Accept the real 401-file 1.7.236 ZIP, SHA-256
  `31b809c6c1710d2b8031a9205c194b812889f5aa8288e389e760e1b80f997cd3`,
  matching merged commit `caf9a7bc9c7d245091b80139156ab1aee4bf5c59`.
  All six release/main CI jobs passed 369 PHPUnit tests / 3,988 assertions,
  30 Behat scenarios / 489 steps and ten strict checks each. The actual server
  report passed PHPCS, lint, Grunt and PHPUnit on Moodle 5.0/5.3; both supplied
  strict outputs are 10/0/0. That report did not run Behat; browser evidence is CI.
- Add one unseeded rollback-interaction case per HTML5/YouTube/Vimeo. Actual
  play/pause must earn native viewing completion before a refused 30-second
  seek. Observe recovery, explicitly pause through the native/SDK surface and
  require an accepted terminal pause and stable validated frontier. Save a
  reaction, note and bookmark from their controls and open the Forum composer.
  Read persisted timestamps, scope and session against the frontier within
  1.25 seconds. Completion must survive rollback, interactions and reload.
  The Forum discussion is not submitted. The two assertions only read; the
  bounded recovery action drives the real player without injecting progress.
- Correct the HTML5 defect exposed by CI commit
  `52a371c0ce821b508f3107477f0c158273164cfb`: a recently paused player can
  auto-resume after rollback, but pre-opening a client segment made its play
  handler skip the fresh server playback handshake. Snapshot/rotate only an
  already-open tracked segment. A closed window stays closed until resumed
  play obtains authorisation. Active-playback snapshot/rotation and idle pause
  behaviour remain intact; tracking session identifiers are unchanged.
- Run actual Moodle Grunt AMD with Node 22.23.4 / Grunt 1.6.1 and the supplied
  server dependencies. The baseline reproduces all 96 build files byte-for-byte;
  the fixed ESLint/Rollup run changes only the HTML5 minified file and source map,
  whose source content matches exactly. An isolated test of the actual recovery
  and tracking-event functions reproduces the old failure and checks the fixed
  handshake ordering with media/server boundaries instrumented. Full corrected
  CI is still required: 33 scenarios / 618 steps and 369 PHPUnit methods expected.
  Production PHP, existing Behat cases, SDK doubles, schema, services, translations
  and analyser rules remain unchanged; PHPMD should retain 24 reviewed findings.
  Keep 1.7.237 / 2026110507. U-017 stays closed and U-007 remains open.

## 1.7.236 - 2026-11-05

### Allowed forward-seek browser tracking across all three providers

- Accept the actual 400-file 1.7.235 ZIP, SHA-256
  `9e0948e4d874713e5ac51057185fddc3c6cafd1c1571c8a9e5c4086cd62d8a2a`,
  matching commit `72d14ef669ad98ff88a8f8841d8551d74cefc378` on both release
  and main. All six release and main CI jobs pass 369 PHPUnit tests / 3,988
  assertions, 27 Behat scenarios / 417 steps and ten strict checks each. The
  actual Moodle 5.0/5.3 server report passes canonical PHPCS, lint, Grunt and
  PHPUnit with unchanged AMD hashes; both supplied strict outputs are ten
  passes, zero warnings and zero failures. That server report did not run
  Behat; browser evidence belongs to the six CI environments.
- Add one unseeded allowed-forward-seek scenario per HTML5/YouTube/Vimeo.
  Each plays from zero, seeks to 30 seconds while playing, continues past
  33 seconds and pauses through the real player/provider surface. A read-only
  assertion requires separate validated pre-seek and post-seek ledger rows
  from the same session, matching aggregate coverage, an unwatched middle
  gap and incomplete native Moodle completion before and after reload.
- Keep the local SDK doubles, generator, existing Behat steps/scenarios,
  production implementations, PHPUnit tests, AMD source/build pairs, XMLDB,
  services, translations and analyser rules unchanged. Source expectations
  become 30 Behat scenarios / 489 steps and 369 PHPUnit methods, pending
  actual candidate CI. PHPMD is expected to retain the 24 reviewed findings.
  U-017 remains closed; U-007 stays open for the remaining provider playback,
  post-rollback interaction, role/group and browser checks.

## 1.7.235 - 2026-11-05

### Browser-to-Moodle viewing completion and U-017 closure

- Accepted the real 399-file 1.7.234 ZIP byte-for-byte against merged commit
  `4fa98cf9bcfabc4a411515af3678b3981f181538`. Its SHA-256 is
  `91c06840b8f832887e44f4ae737c59bb095d36233afecbfd00aa99a6aa870c54`.
  Corrected candidate and post-merge CI passed all six jobs with 369 PHPUnit
  tests, 3,988 assertions, 24 Behat scenarios and ten strict checks each. PHPCS
  and lint are clean on 164 files; PHPMD retains the exact 24 reviewed findings.
  The Moodle 5.0/5.3 server report passes PHPCS, lint, Grunt and the same PHPUnit
  suite, with unchanged AMD build hashes. Both supplied strict results are
  ten passes, zero warnings and zero failures. Close U-017 with its documented
  residual-debt register and move to U-007 browser/provider coverage.
- Add three browser scenarios for HTML5, YouTube and Vimeo. Each starts with
  zero validated evidence and incomplete native completion, drives real
  production play/pause paths, checks the accepted same-session pause, then
  requires both persisted VideoTrack viewing completion and native Moodle
  completion before reload. Provider SDK doubles remain local; no progress,
  AJAX response or completion row is injected by the new scenarios/assertions.
- Add two read-only Behat assertions for absent validated evidence and bounded
  polling of actual state/native completion/accepted pause. Rename the older
  seeded viewing scenario to state its fixture-based purpose, retaining its
  steps. Refresh EN/IT coverage/matrix and source counts: 369 PHPUnit methods,
  27 Behat scenarios and 417 steps expected, subject to real candidate CI.
  U-007 remains open for its remaining playback/role/provider matrix. Production
  implementations, AMD sources/builds, schema, service contracts, translations
  and analyser rules are unchanged; PHPMD is expected to remain at 24.

## 1.7.234 - 2026-11-05

### Maintainability exit audit and persisted tracking effects

- Accepted the real 396-file 1.7.233 ZIP byte-for-byte against merged commit
  `6554576e60651cdd295b826eb00ccf2bd3b97adf`. Its SHA-256 is
  `5d23832480f34395e233fcfaaf1a7a1c5054d3cab3b668ad320640b56c7ac7e7`.
  All six initial and post-merge CI jobs passed 365 PHPUnit tests, 3,920
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  24 findings without additions. The Moodle 5.0/5.3 server report passed PHPCS,
  lint, Grunt and the same PHPUnit suite; both strict validators reported ten
  passes, zero warnings and zero failures.
- Record the U-017 exit review of controller/form/export ownership, the cohesive
  tracker transaction, shared browser helpers and concrete provider lifecycles.
  Classify all 24 PHPMD residuals with compatibility/risk reasons and explicit
  reopening conditions. Stop planned structural micro-extractions after this
  consolidation; formal closure still requires the exact candidate's real CI,
  post-merge and server/strict gates. Browser/provider coverage, manual
  accessibility, translations and the final production audit remain separate
  web-roadmap work before Moodle App and new remote providers.
- Add four runtime tests using real activities, enrolled learners and persisted
  rows: rejected budget retries, rejected forward-seek retries, the live
  interval-cap rebuild with rejected evidence excluded, and an authenticated
  segment endpoint retry that preserves native completion and emits its events
  once. Update EN/IT guides and inventories for 399 distributed files. The
  expected PHPMD count remains 24. Production implementations, existing tests,
  schema, service contracts, AMD assets, translations and analyser rules are
  unchanged; new runtime outcomes must be confirmed by candidate CI.
- Initial 1.7.234 CI on commit `05e37d201b93c79354a4203d0c56c2a44440521d`
  passes 369 tests with 3,988 assertions, 24 Behat scenarios, Grunt and ten
  strict checks on all six configurations. PHPMD retains the exact 24 findings;
  PHPStan/Psalm summaries and reviewed advisories are unchanged. The canonical
  job is blocked by six PHPCS errors in one multiline tracker call in the new
  test. Put each argument on its own line and refresh callable locations.
  This same-version incremental correction changes no test or production
  semantics; the corrected candidate still requires a complete green CI run.

## 1.7.233 - 2026-11-05

### Reaction row construction and explicit form orchestration

- Accepted the real 396-file 1.7.232 ZIP byte-for-byte against merged commit
  `81d1f005d2a6b1f949d30e3bf2b00d8ae5e65db1`. Its SHA-256 is
  `a86b32001d6269b99b999eec9bbbd8f0377249cdc0ac708f6ed5f5246eaafd0f`.
  All six initial and post-merge CI jobs passed 362 PHPUnit tests, 3,553
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  25 findings, down from 27: both complexity findings on `definition()` were
  removed, without new findings. The Moodle 5.0/5.3 server report passed PHPCS,
  lint, Grunt and the same PHPUnit suite; both strict validators reported ten
  passes, zero warnings and zero failures.
- Move individual reaction fields and their icon visibility rules to the
  existing `form_reaction_settings` owner. Its row entry point receives the
  original QuickForm, row index and file-manager options; the private visibility
  stage runs after field creation. Preserve field order, cleaning types, help,
  picker identifiers/targets, internal-only image options and dependencies.
  The activity form retains repeat-count selection, the 4-to-30-row bounds,
  upload-filter registration, no-submit Add reaction button and preset AMD
  registration. Completion locking still follows row creation with the actual
  count and original course capability.
- Add three runtime QuickForm tests for row field/picker/upload contracts,
  isolated visibility with saved values, and the real form's count/add/cap
  orchestration. Existing course-permission tests now lock real reaction rows.
  The activity form has 23 methods; the existing owner has three public methods.
  The expected PHPMD count is 24, subject to complete candidate CI. Update EN/IT
  ownership and callable inventories for the unchanged 396-file package.
  XMLDB schema, AJAX services, AMD assets, translations and tracking/playback
  policies are unchanged.

## 1.7.232 - 2026-11-05

### Reaction settings and ordered completion locks

- Accepted the real 394-file 1.7.231 ZIP byte-for-byte against the approved
  candidate and merged commit `ca1423550a321d1e7644b78463c85c95ae914ab1`.
  Its SHA-256 is `c15b97f3362d17db9e7fbfee2f518ec8c4ded930f42126602d1f9fa39b29e1da`.
  All six initial and post-merge CI jobs passed 359 PHPUnit tests, 3,427
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  the same 27 advisory findings without new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict
  validators reported ten passes, zero warnings and zero failures.
- Move general reaction, notice-editor, cluster and preset fields to the focused
  `form_reaction_settings` owner. Keep the original activity editor context,
  course completion capability, defaults, dependencies, preset guard and field
  order. The form still creates its repeated rows before delegating their
  completion lock with the actual row count. Remove the caller's unused
  completion-capability local and site-default closure; the original accessor
  moves with its cluster setting. Row creation and preset AMD registration
  remain in their existing positions.
- Add three runtime QuickForm tests for defaults/dependencies/editor safety,
  preset guards and saved values, plus course completion permissions independent
  of player permission with zero/limited row counts. Existing validation and
  completion source contracts follow the new owner while retaining assertions
  and checking delegation order. The form retains 25 methods; the expected
  PHPMD count is 25, subject to complete candidate CI. Refresh EN/IT architecture
  and inventories for the 396-file tree. XMLDB schema, AJAX services, AMD assets,
  language keys and playback/tracking behaviour are unchanged.

## 1.7.231 - 2026-11-05

### Focused site-controlled playback form settings

- Accepted the real 392-file 1.7.230 ZIP byte-for-byte against the approved
  candidate and merged commit `ecfd6b6288476dc4d0a9b03f25ea8687bab8abd9`.
  Its SHA-256 is `71c411cde754f2e501e0f76efc8fce65c0c5af663a89c88a12a6644e68242b8f`.
  All six initial and post-merge CI jobs passed 356 PHPUnit tests, 3,315
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  the same 27 advisory findings without new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict
  validators reported ten passes, zero warnings and zero failures.
- Move the site-controlled playback group from `mod_form::definition()` to
  `form_playback_settings`, with one public entry point and a private rate-choice
  stage. Preserve the original course override capability, false/empty versus
  explicit-zero defaults, lock notice, field order, help, seven-field freeze
  mask and hundredths-based rate values. Resume and maximum playback rate retain
  their original editable state. Remove the caller's now-unused player-capability
  local; the existing builder retains nine public methods and the activity form 25.
- Add three runtime QuickForm tests for missing/empty/zero/one site defaults,
  actual permissions across courses, unlocked controls, rate choices and saved
  selections. Refresh architecture, ownership and English/Italian inventories
  for the 394-file tree. The expected PHPMD count remains 27; candidate CI must
  confirm complete findings and runtime behaviour. XMLDB schema, AJAX services,
  AMD assets, language keys and playback/tracking behaviour are unchanged.

## 1.7.230 - 2026-11-04

### Duration form and DOM-to-AMD configuration boundary

- Accepted the real 392-file 1.7.229 ZIP byte-for-byte against the approved
  candidate and merged commit `b5c2c06cc2278b5b5bb9ff7bff9c7d688c6f4f49`.
  Its SHA-256 is `44171d79a3bf389cca9464322deacfbb39fea0fe29ee270097a51452f2120a2b`.
  All six initial and post-merge CI jobs passed 354 PHPUnit tests, 3,292
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  the same 27 advisory findings without new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict
  validators reported ten passes, zero warnings and zero failures.
- Move duration-field construction from `mod_form::definition()` to the existing
  `form_definition` owner. Preserve its position after source uploads, numeric
  zero default, accessible live regions and descriptions, every field/config
  identifier, the 86,400-second maximum, message tokens, JSON hex-escaping and
  empty-object fallback. Register the unchanged AMD init on the original page,
  passing only the DOM configuration identifier.
- Add two runtime QuickForm tests for manual decimal duration, accessible status
  markup, the decoded DOM configuration and AMD registration on the supplied
  page. Update the provider-loader source contract to follow the delegation
  while retaining its human-duration checks. The activity form retains 25
  methods; the expected PHPMD count remains 27. Candidate CI must confirm the
  complete finding list and runtime behaviour. XMLDB schema, AJAX services,
  AMD assets, language keys and playback/tracking behaviour are unchanged.

## 1.7.229 - 2026-11-04

### Provider-aware caption and timed-text form construction

- Accepted the real 392-file 1.7.228 ZIP byte-for-byte against the approved
  candidate and merged commit `a2512575b9b7d4e39a41328f62d6ebc350bf7c1f`.
  Its SHA-256 is `456130f8d9105c095d660645a40043961244a462ea3cf071f2e939edefc2fc01`.
  All six initial and post-merge CI jobs passed 351 PHPUnit tests, 3,219
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  the same 27 advisory findings without new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict
  validators reported ten passes, zero warnings and zero failures.
- Move caption-field construction from `mod_form::definition()` to the existing
  `form_definition` owner, with a private stage for provider-independent
  transcript/chapter files. Preserve the original position between player
  behaviour and HTML5 control choices, field order, help, defaults, WebVTT
  options, provider dependencies and course override lock. Missing caption
  defaults still normalise to zero/empty; explicit language "0" remains intact.
  Keep upload-only caption VTT fields distinct from independent transcript and
  chapter tools, and retain Vimeo notices after those tools.
- Add three runtime QuickForm tests for site-default fallback, provider
  dependencies, actual file options and effective size limits for an ordinary
  user, plus course-scoped permissions. The activity form retains 25 methods;
  the expected PHPMD count remains 27. Candidate CI must confirm complete
  findings and runtime behaviour. XMLDB schema, AJAX services, AMD assets,
  language keys and playback/tracking behaviour are unchanged.

## 1.7.228 - 2026-11-04

### Course-scoped player behaviour in the activity form

- Accepted the real 392-file 1.7.227 ZIP byte-for-byte against the approved
  candidate and merged commit `8d6b2584bc68d759d6c165f546e44c17afab8fd8`.
  Its SHA-256 is `700efdc41dfcd8ec72cf1c73aee30b276024350dd0bffc2ff38c8f8f876b5e9c`.
  All six corrected and post-merge CI jobs passed 348 PHPUnit tests, 3,152
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  the same 27 advisory findings without new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict
  validators reported ten passes, zero warnings and zero failures.
- Move width, autoplay, loop, initial mute, seek-step and download field
  construction from `mod_form::definition()` to the existing `form_definition`
  owner. Keep the original position before captions, numeric zero inheritance,
  boolean site defaults, field names/order/help, upload-only download visibility,
  width-description association and seven-field course override lock. Read the
  four site booleans directly through the same boolean/integer conversion, which
  preserves the original zero fallback for missing or empty values.
- Add three runtime QuickForm tests for mixed/default/empty/zero site values,
  inherited numeric settings, editable saved values, download visibility,
  width-description accessibility and real permissions across courses. The
  activity form retains 25 methods and gains no class dependencies or boolean
  behaviour flags. The expected PHPMD count remains 27; candidate CI must confirm
  the complete finding list and runtime behaviour. XMLDB schema, AJAX services,
  AMD assets, language keys and playback/tracking behaviour are unchanged.

## 1.7.227 - 2026-11-04

### Site-permitted playback choices in the activity form

- Accepted the real 392-file 1.7.226 ZIP byte-for-byte against the approved
  candidate and merged commit `fcde6586f6583dd164700ac698f07a743a5db848`.
  Its SHA-256 is `d7bf3d79519f60f61afa2fa6bed6d94a29619a60a8725eeb0898efae7db82202`.
  All six post-merge CI jobs passed 345 PHPUnit tests, 3,109 assertions,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed the same
  27 advisory findings without new findings. The Moodle 5.0/5.3 server report
  passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict validators
  reported ten passes, zero warnings and zero failures.
- Move HTML5 control and playback-speed choice construction from
  `mod_form::definition()` to the existing `form_definition` owner. Preserve
  their positions, canonical order, flat checkbox names and values, site-choice
  filtering, fallback APIs and upload-only control visibility. Each helper uses
  the original course context for the override capability and freezes its group
  when permission is missing, without introducing a boolean behaviour flag.
- Add three runtime QuickForm tests for allowed choices and values, provider
  visibility, real permissions across courses, default configuration and omitted
  empty groups. Refresh the English/Italian callable locations against the real
  source tree. The activity form retains 25 methods. The expected PHPMD count
  remains 27; candidate CI must confirm the complete finding list and runtime
  behaviour. XMLDB schema, AJAX services, AMD assets, language keys and
  playback/tracking behaviour are unchanged.
- Initial candidate CI passed 348 PHPUnit tests, 3,152 assertions, 24 Behat
  scenarios and ten strict validator checks on all six environments. PHPStan
  and Psalm found no errors; PHPMD retained the same 27 findings, with
  `definition()` complexity 19, NPath 92,160 and length 713 lines. The canonical
  quality job failed three PHPCS spacing rules on the inline multiline array
  in the new empty-group test. Assign that array to a named local list before
  iterating, preserving all assertions and runtime code. Keep release/version
  1.7.227 / 2026110402 and rerun the full candidate CI before merging.

## 1.7.226 - 2026-11-04

### Effective integrity-policy form construction

- Accepted the real 392-file 1.7.225 ZIP byte-for-byte against the approved
  candidate and merged commit `7d17fa862760988f787b04885249f4ca7b925c78`.
  Its SHA-256 is `7658a34fd4dbada68d76c77dd323c57fc8c3a2a99722f91ed559bd45ac076082`.
  All six post-merge CI jobs passed 343 PHPUnit tests, 3,100 assertions,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed the same
  27 advisory findings. The Moodle 5.0/5.3 server report passed PHPCS, lint,
  Grunt and the same PHPUnit suite; both strict validators reported ten passes,
  zero warnings and zero failures.
- Move integrity/focus field construction from `mod_form::definition()` to the
  existing `form_definition` owner, preserving its position between personal
  study tools and acknowledgement settings. Keep the original field names,
  disabled defaults, help strings and effective site-policy summary. The
  `integrity` service still owns policy fallback, bounds and grace normalisation.
- Add two runtime QuickForm tests for disabled defaults, the accessible default
  policy, strict policy, reversed/clamped pause bounds and invalid-policy/grace
  fallback. The activity form retains its 25 methods and no longer directly
  depends on the integrity service. The expected PHPMD count remains 27 and
  requires candidate CI confirmation. XMLDB schema, AJAX services, AMD assets,
  language keys and playback/tracking behaviour are unchanged.

## 1.7.225 - 2026-11-03

### Context-aware CSV form construction

- Accepted the real 392-file 1.7.224 ZIP byte-for-byte against the approved
  candidate and merged commit `fb22d91c7590df254bb4d8bba754a100a603aebd`.
  Its SHA-256 is `d3e9da8d273e0015048777273416f079a7c3c0a80631f489747e272d467cbd8c`.
  All six post-merge CI jobs passed 341 PHPUnit tests, 3,076 assertions,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 27
  advisory findings without new findings. The Moodle 5.0/5.3 server report
  passed PHPCS, lint, Grunt and the same PHPUnit suite; both strict validators
  reported ten passes, zero warnings and zero failures.
- Move the CSV settings group from `mod_form::definition()` to the existing
  `form_definition` owner. Preserve the module/course context fallback,
  delimiter inheritance, flat checkbox names, field order and disabled-state
  labels for unavailable Moodle identity fields. The original CSV configuration
  and export APIs retain ownership of field permissions and persisted values.
- Add two runtime QuickForm tests for delimiter choices and field order, plus
  course-scoped identity permissions and hidden/unconfigured user fields.
  The form gains no methods or direct class dependencies. The expected PHPMD
  count remains 27; candidate CI must confirm behaviour and the complete finding
  list before merging. XMLDB schema, AJAX services, AMD assets and language
  keys are unchanged.

## 1.7.224 - 2026-11-03

### Focused Forum and acknowledgement form construction

- Accepted the real 390-file 1.7.223 ZIP against the merged commit
  `42b8b472440ecdf8913ecf9ebbf866a2c09d7694`. All six post-merge CI jobs passed
  337 PHPUnit tests, 3,033 assertions, 24 Behat scenarios and ten validator checks
  each. The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and the same
  PHPUnit suite; both manual strict validators reported ten passes, zero
  warnings and zero failures. The canonical CI confirmed 27 advisory PHPMD findings.
- Move the optional Forum and acknowledgement settings from `mod_form::definition()`
  to `form_definition`, preserving their original positions, field order, defaults
  and dependencies. Keep the course/type/deletion filters, unavailable saved Forum
  destination and context-scoped acknowledgement editor options. Four runtime
  tests use Moodle QuickForm and real course/Forum records.
- The first six candidate CI jobs passed 340 PHPUnit tests, 3,058 assertions,
  24 Behat scenarios and ten validator checks each. PHPCS, PHPDoc, lint,
  Grunt, PHPStan and Psalm passed their configured gates, but PHPMD reported
  28 findings: the new Forum builder raised the form's object coupling to 13.
  Rename the shared form-construction owner and delegate acknowledgement fields
  to it, removing the form's direct acknowledgement-class dependency without
  changing field construction. Add the editor-context test and rerun all six
  jobs to confirm the expected 27 findings without new findings. Release and
  version code remain 1.7.224 / 2026110304; merge only after corrected CI.

## 1.7.223 - 2026-11-03

### Bounded privacy export by data category

- Accepted the real 388-file 1.7.222 server ZIP byte-for-byte against the
  approved candidate (SHA-256 `73cb0465f9fc100ce27ce0de1278da3a2af7e7e2bc27134729bf9498294e700d`).
  Six post-merge CI jobs passed; the Moodle 5.0/5.3 server report passed
  PHPCS, lint, Grunt and PHPUnit (335 tests and 2,986 assertions per site).
  Both strict validators passed ten checks without warnings. PHPMD confirmed
  30 advisory findings, with none added.
- Separate state, segment, event, integrity and acknowledgement exports into
  focused methods, and stream active/deleted reactions, notes and bookmarks
  through six independently numbered 500-row buffers. Preserve existing
  translation keys, section and final-flush order, timestamps, identifiers
  removed from exported data and the Moodle privacy writer paths. Add two
  runtime export tests for user isolation, category paths, transformations and
  the chunk boundary. Candidate CI must confirm behaviour and the PHPMD
  result; XMLDB schema, AMD, services and language keys remain unchanged.
- All six initial candidate CI jobs passed 337 PHPUnit tests (3,033 assertions),
  24 Behat scenarios and ten strict validator checks each. The Moodle 5.0
  canonical job passed PHPCS, lint and Grunt; PHPStan and Psalm found no errors.
  PHPMD decreased from 30 to 28 findings, but reported a new cyclomatic
  finding in `format_intervals()`. Extract the existing numeric-bound guard
  into a focused helper; corrected CI must confirm removal of this new finding.

## 1.7.222 - 2026-11-03

### Reaction notice defaults after timed-text drafts

- Accepted the real 388-file 1.7.221 server ZIP byte-for-byte against the
  approved candidate (SHA-256 `b514c7f2af76c7c345ad2cec6f4a2a8c6d27640d9d9602c5b083d4a44225082b`).
  All six post-merge CI jobs passed 334 PHPUnit tests, 2,982 assertions,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 31
  advisory findings without new ones. The Moodle 5.0/5.3 server report
  passed PHPCS, lint, Grunt and PHPUnit (334 tests and 2,982 assertions per
  site). Both manual strict validators passed ten checks without warnings.
- Move reaction notice editor and preset defaults to `form_preprocessing` while
  retaining their order after timed-text draft preparation and before the
  poster draft. Preserve submitted editor precedence and preset JSON content;
  add a focused runtime test for both cases. This targets the remaining
  `ExcessiveMethodLength` finding on `mod_form::data_preprocessing()` (101
  lines in the 1.7.221 CI). Candidate CI must confirm the result without new
  findings. XMLDB schema, AMD, AJAX services and language keys are unchanged.

## 1.7.221 - 2026-11-03

### Activity form defaults and edit drafts

- Accepted the real 386-file 1.7.220 server ZIP byte-for-byte against the
  approved candidate (SHA-256 `6ab4531ad2f6c64c2e93f99cc550242417e02a2917656ead8dc4f23c9d6c78b2`).
  All six post-merge CI jobs passed 331 PHPUnit tests, 2,960 assertions,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed the same
  33 advisory findings with none added. The Moodle 5.0/5.3 server report
  passed PHPCS, lint, Grunt and PHPUnit (331 tests and 2,960 assertions per
  site). Both manual strict validators passed ten checks without warnings.
- Move existing reaction drafts, completion fields, playback settings, CSV
  selections and site defaults from `mod_form::data_preprocessing()` into a
  dedicated autoloaded helper. Preserve the parent call, helper call order,
  edit-mode draft preparation, context fallback and all form field names.
  Add behavioural tests for completion, playback and CSV defaults. Candidate
  CI must verify runtime behaviour and the PHPMD findings. XMLDB schema, AMD
  assets, services and language keys remain unchanged.
- The first six CI jobs passed 24 Behat scenarios and ten validator checks
  each, but PHPUnit reported one failure and one error among 334 tests. Correct
  the editor-format assertion to compare Moodle's integer value, and enable
  database reset before the test creates a course. PHPMD reported 32 findings,
  including a new complexity finding in `completion_defaults()`. Separate the
  grade and Vimeo defaults into a focused private helper; rerun CI to confirm
  removal of the new finding and the two test problems before merging.

## 1.7.220 - 2026-11-02

### Reaction-row form validation

- Accepted the real 385-file 1.7.219 server ZIP byte-for-byte against the corrected
  candidate (SHA-256 `66cc8619cbed9164825e4eedc446b11f7b02172c04ce17787155ce0b1eedbd28`).
  All six post-merge CI jobs passed 330 PHPUnit tests, 2,956 assertions,
  24 Behat scenarios and ten validator checks each; PHPMD confirmed 35
  advisory findings without new ones. The Moodle 5.0/5.3 server report passed
  PHPCS, lint, Grunt and PHPUnit (330 tests and 2,956 assertions per site).
  Both manual strict validators passed ten checks without warnings or failures.
- Split repeated reaction-row validation from `mod_form::validation()` into
  focused row, icon-value and required-field helpers. Preserve the order of
  error keys, stored file-icon checks, enabled/disabled rules, the configured
  reaction count and the public Moodle form contract. Add a runtime regression
  test for multiple invalid rows, a valid configured row and disabled file
  icons. The PHPMD result and all runtime gates require candidate CI confirmation.
  Database schema, AMD assets, AJAX services and language keys are unchanged.
- The first 1.7.220 CI passed all six jobs with 331 PHPUnit tests, 2,960
  assertions, 24 Behat scenarios and ten validator checks each. PHPMD fell
  from 35 to 34 findings, but the form gained a `TooManyMethods` finding.
  Move the two pure reaction icon-value and required-field checks to a
  focused autoloaded `reaction_form_validation` policy class, retaining the
  original method bodies and error ordering. The corrected PHPMD count awaits CI.
- In all six correction CI jobs, PHPUnit passed 331 tests and 2,960 assertions;
  Behat passed 24 scenarios and the validator passed ten checks each. PHPMD confirmed 33
  advisory findings without new ones, removing both `validation()` complexity
  findings and the new `TooManyMethods` finding. The Moodle 5.0/MariaDB quality
  job reported nine blocking PHPCS formatting errors in two multiline calls
  and the new class closing brace. Format those calls with one argument per
  line and remove the blank line before the class brace; rerun CI to confirm
  the PHPCS result before merging.

## 1.7.219 - 2026-11-02

### Focused form-validation responsibilities

- Accepted the real 384-file 1.7.218 ZIP byte-for-byte against the approved
  candidate (SHA-256 `0b1beec36a0e80c85e7691f3e8dae8adaa2f4d74c418e7f599b75ae4749df9df`).
  Six post-merge CI jobs passed 327 PHPUnit tests, 24 Behat scenarios and ten
  validator checks each. PHPMD confirmed 36 advisory findings without new ones.
  The server checks passed PHPCS, lint, Grunt and PHPUnit on Moodle 5.0/5.3;
  the repaired Moodle 5.1/5.2 PHPUnit environments each passed 327 tests and
  2,945 assertions. The strict Moodle 5.0/5.3 validators passed ten checks.
- Extract source selection, timed-text drafts, existing reaction icon files and
  linked-forum checks from `mod_form::validation()` into focused protected
  helpers. Preserve the parent validation call, error-key order, edit-mode
  icon retention and public method signatures. Add focused runtime tests for
  rejected media, missing timed text and reaction icon requirements. The
  remaining PHPMD findings and all new checks require CI confirmation. Schema,
  AMD, services and languages are unchanged.
- All six first-push CI jobs passed 330 PHPUnit tests, 2,956 assertions, 24 Behat
  scenarios and ten validator checks, but PHPMD found 38 advisory findings:
  `validation()` lost its length finding while the new source and timed-text
  helpers gained three complexity findings. Split the URL and upload cases,
  WebVTT draft checks and required-file checks into smaller private helpers.
  Preserve draft lookup order, error precedence and public form behaviour;
  measure the corrected count in CI before merging.

## 1.7.218 - 2026-11-02

### Focused validation of Moodle file serving

- Accepted the real 384-file 1.7.217 ZIP byte-for-byte against the merged
  candidate. All six post-merge CI jobs passed 325 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 38 advisory
  findings, down from 39 in 1.7.216 without new findings. The server report
  passed PHPCS (zero errors and warnings), lint, Grunt and Moodle 5.3 PHPUnit;
  after rebuilding the interrupted Moodle 5.0 test environment, the focused
  PHPUnit rerun passed 325 tests and 2,925 assertions. Both manual strict
  validators passed ten checks without warnings or failures.
- Keep the Moodle file-serving callback signature and guard order while
  separating activity-area eligibility, stored-file lookup, extension and MIME
  checks, WebVTT validation, and the download/cache policy into focused
  helpers. Add runtime tests for activity settings and rejected stored files.
  The first candidate CI passed its blocking checks but reported 37 PHPMD
  findings: the callback lost both complexity findings, while the area
  helper introduced one. Split the area and timed-text checks into two
  focused functions; rerun CI to confirm the anticipated 36 findings without
  new findings. Schema, AMD, services and languages remain unchanged.

## 1.7.217 - 2026-11-01

### Focused CSV field selection and identity formatting

- Accepted the real 382-file 1.7.216 ZIP byte-for-byte against the merged
  candidate. All six post-merge CI jobs passed 325 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 39 advisory
  findings, down from 40 in 1.7.215 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 325 PHPUnit tests per site; both manual strict validators
  passed ten checks with no warnings or failures.
- Keep the existing CSV export API and symbolic delimiters while moving field
  selection and identity-column formatting into two autoloaded services. The
  original method bodies, Moodle identity permissions, UTF-8 values, video
  links and spreadsheet formula protection are unchanged. Update the existing
  contract test to check all three files for an explicit Moodle formatting
  context. Candidate CI must confirm removal of the CSV facade's class-
  complexity finding without any new findings. XMLDB, AMD, services and
  languages are unchanged.

## 1.7.216 - 2026-11-01

### Per-user retention processing under the canonical state lock

- Accepted the real 381-file 1.7.215 ZIP byte-for-byte against the merged
  candidate. All six post-merge CI jobs passed 325 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 40 advisory
  findings, down from 41 in 1.7.214 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 325 PHPUnit tests per site; both manual strict validators
  passed ten checks with no warnings or failures.
- Move the per-user/activity retention pair operation and its private helpers
  to an autoloaded service while keeping public `privacy_manager` callbacks
  and the existing batch limit. Preserve the lock and transaction boundaries,
  post-commit completion sync, counter updates and row-deletion order. The
  existing privacy retention tests exercise rebuilt state, expired rows,
  completion and erasure. Candidate CI must confirm the PHPMD class-complexity
  result without new findings. XMLDB, AMD, services and languages are unchanged.
- Correct the PHPMD baseline figures for the 1.7.213–1.7.215 changelog
  entries using their retained Moodle 5.0 MariaDB CI artifacts.

## 1.7.215 - 2026-11-01

### Focused timeline aggregation for instance Analytics

- Accepted the real 380-file 1.7.214 ZIP byte-for-byte against the merged
  main tree. All six post-merge CI jobs passed 325 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 41 advisory
  findings, down from 42 in 1.7.213 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 325 PHPUnit tests per site.
- Keep the public instance Analytics methods and constants stable while moving
  timeline duration, binning, raw-segment aggregation and retained-state
  fallback to an autoloaded timeline service. Its calculations and streaming
  generator remain the same; the facade continues to own privacy masking,
  event summaries and reaction clusters. Existing Analytics tests cover raw
  segments, interval boundaries, empty timelines, bin choices and retained
  state fallback. Candidate CI must confirm the class-complexity result
  without new findings. XMLDB, AMD, services and languages are unchanged.

## 1.7.214 - 2026-11-01

### Bounded segment endpoint with unchanged AJAX contract

- Accepted the real 380-file 1.7.213 ZIP byte-for-byte against the
  post-merge main tree. All six post-merge CI jobs passed 325 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 42
  advisory findings, down from 43 in 1.7.212 without new findings. The
  Moodle 5.0/5.3 server report passed PHPCS (zero errors and warnings),
  lint, Grunt under Node 22.23.4 and 325 PHPUnit tests per site; both
  strict validators passed ten checks without warnings or failures.
- Divide the segment endpoint into validation, tracker persistence and
  accepted-result finalisation helpers while preserving its public ten-field
  Moodle AJAX signature. Reject invalid intervals before the playback-rate
  check, retain the same idempotent and suspicious responses, and emit events
  and native completion only for accepted segments as before. Candidate CI
  must confirm removal of the execute-method length finding without new
  findings. XMLDB, AMD, services and languages remain unchanged.

## 1.7.213 - 2026-11-01

### Focused Moodle privacy export service

- Accepted the real 379-file 1.7.212 ZIP byte-for-byte against the merged
  main tree. All six post-merge CI jobs passed 325 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 43 advisory
  findings, down from 44 in 1.7.211 with no new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 325 PHPUnit tests per site; both strict validators passed
  ten checks without warnings or failures.
- Keep the public Moodle privacy provider interface and delegate approved user
  exports to an autoloaded, dedicated exporter. Move the existing export and
  interval-formatting bodies without changing their contents: records, field
  sanitisation, 500-row chunk boundaries, language strings and export paths
  remain identical. Candidate CI must confirm removal of the provider-class
  complexity finding without any new findings; XMLDB, AMD, services and
  languages are unchanged.

## 1.7.212 - 2026-11-01

### Explicit video-time fields in custom teacher CSV events

- Accepted the real 378-file 1.7.211 ZIP byte-for-byte against the merged
  main tree. All six post-merge CI jobs passed 324 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 44 advisory
  findings, down from 45 in 1.7.210 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 324 PHPUnit tests per site; both strict validators passed
  ten checks with no warnings or failures.
- Group each custom teacher CSV event's representative, first and last
  nullable video timestamps in a typed value. Preserve their values, existing
  formatting, column order, user filtering and the detailed/overall distinction.
  Existing writer tests cover both export formats and unknown users; a new
  bookmark-count test checks that absent timestamps produce empty CSV cells.
  Candidate CI must confirm the PHPMD writer-parameter result. XMLDB, AMD,
  services and languages are unchanged.

## 1.7.211 - 2026-10-31

### Stable context for teacher CSV event rows

- Accepted the real 377-file 1.7.210 ZIP byte-for-byte against the merged
  main tree. All six post-merge CI jobs passed 324 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 45 advisory
  findings, down from 46 in 1.7.209 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 324 PHPUnit tests per site; both strict validators passed
  ten checks with no warnings or failures.
- Group stable course, activity, learner, module, duration and export-format
  inputs in a typed context for the custom teacher CSV event writer. Preserve
  the same row builder and output fields, including privacy-safe user filtering,
  timestamps and detailed versus overall formatting. Existing CSV writer tests
  cover detailed, overall and unknown-user rows. Candidate CI must confirm the
  PHPMD constructor-parameter result; XMLDB, AMD, services and languages are
  unchanged.

## 1.7.210 - 2026-10-30

### Explicit state rebuild ownership under the retention lock

- Accepted the real 377-file 1.7.209 ZIP byte-for-byte against the merged main
  tree. All six post-merge CI jobs passed: 324 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 46 advisory
  findings, down from 47 in 1.7.208 without new findings. The Moodle 5.0/5.3
  server report passed PHPCS (zero errors and warnings), lint, Grunt under
  Node 22.23.4 and 324 PHPUnit tests per site; both strict validators passed
  ten checks with no warnings or failures.
- Pass the actual canonical lock object to the state rebuild used by retention,
  which already owns that lock. Standalone rebuilds continue to acquire and
  release their own lock. Keep one rebuild method, the existing transaction,
  segment aggregation, state fields and completion decisions. The locally
  acquired lock is released once after commit or rollback.
  Existing tracker and retention tests cover both call paths. Candidate CI
  must confirm removal of the PHPMD boolean-flag finding without introducing
  a new method-count finding. XMLDB, AMD, services and languages are unchanged.

## 1.7.209 - 2026-10-30

### Acknowledgement analytics ownership

- Accepted the real 376-file 1.7.208 ZIP byte-for-byte against the tested
  candidate and merged main tree. All six post-merge CI jobs passed 324 PHPUnit
  tests, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  47 advisory findings, down from 49 in 1.7.207 without new findings. The
  Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt on Node 22.23.4 and
  324 PHPUnit tests per site; both strict validators passed ten checks.
- Give privacy-safe acknowledgement summary calculations their own local
  service while retaining the existing public acknowledgement API. Move the
  exact aggregation and privacy-threshold logic without changing counts,
  progress snapshots, legacy-record treatment or suppressed results. Existing
  behavioural tests cover empty, duplicate-user, legacy and suppression cases.
  Candidate CI must confirm the class-complexity result. XMLDB, AMD, services
  and languages are unchanged.

## 1.7.208 - 2026-10-30

### Deferred reaction icon operation selection

- Accepted the real 376-file 1.7.207 ZIP byte-for-byte against the tested
  candidate and merged main tree. All six post-merge CI jobs passed 323 PHPUnit
  tests, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  49 advisory findings, down from 50 in 1.7.206 without new findings. The
  Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt under Node 22.23.4
  and 323 PHPUnit tests per site; both strict validators passed ten checks.
- Isolate the existing selection of deferred icon file operations from the
  reaction definition save loop. Preserve transaction boundaries, draft-file
  inspection only for uploaded icons, and existing icon files when no new
  draft was submitted. Switching to emoji or Font Awesome continues to clear
  the old icon after commit. Add a focused file-area test for these cases.
  Candidate CI must confirm cyclomatic and NPath results. XMLDB, AMD,
  services and languages are unchanged.

## 1.7.207 - 2026-10-30

### Reaction definition record preparation

- Accepted the real 376-file 1.7.206 ZIP byte-for-byte against the tested
  candidate and merged main tree. All six post-merge CI jobs passed 322 PHPUnit
  tests, 24 Behat scenarios and ten validator checks each. PHPMD confirmed
  50 advisory findings, down from 52 in 1.7.205 without new findings. The
  Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt on Node 22.23.4 and
  322 PHPUnit tests per site; both strict validators passed ten checks.
- Extract reaction record construction and icon sanitisation from the definition
  save loop, and move deferred icon file operations into a focused function.
  Preserve stable reporting keys, form row order, icon fallbacks and required
  values. Keep transactions, soft deletion and the post-commit file ordering
  unchanged. Add a focused test for invalid icons and file icon values.
  Candidate CI must confirm the method-length result. XMLDB, AMD, services
  and languages are unchanged.

## 1.7.206 - 2026-10-30

### Segment playback-rate validation boundary

- Accepted the real 376-file 1.7.205 release ZIP byte-for-byte against the
  tested candidate and merged main tree. All six post-merge CI jobs passed
  322 PHPUnit tests, 24 Behat scenarios and ten validator checks each. PHPMD
  confirmed 52 advisory findings, down from 53 in 1.7.204 with no new rule
  findings; the form class remains over its length and complexity thresholds.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt under Node 22.23.4
  and 322 PHPUnit tests per site; both strict validators passed ten checks.
- Isolate the existing configured tracking-speed check from the segment AJAX
  endpoint in a private method. Keep validation after interval normalization
  and before any state or segment write, preserving the 0.001 rate tolerance,
  blocked-seek recovery rates, and the same invalid-parameter error. The public
  external signature and request/response shapes remain unchanged. Candidate CI
  must confirm cyclomatic and NPath results. XMLDB, AMD and languages are unchanged.

## 1.7.205 - 2026-10-30

### Reaction form row construction

- Accepted the real 376-file 1.7.204 release ZIP byte-for-byte against the
  tested candidate and merged main tree. All six post-merge CI jobs passed
  322 PHPUnit tests, 24 Behat scenarios and ten validator checks each. PHPMD
  confirmed 53 advisory findings, down from 55 in 1.7.203 with no new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint and 322 PHPUnit tests per
  site; Grunt initially could not start under unsupported Node 26.13.0. A
  targeted rerun passed Grunt on both sites under security-updated Node 22.23.4
  with unchanged AMD build hashes. Both strict validators passed ten checks.
- Extract the existing reaction-row fields and their icon visibility rules from
  `mod_videotrack_mod_form::add_reaction_elements()` into two private methods.
  Preserve the form element order, filemanager options, required checkbox,
  conditional visibility and repeat/add-button behaviour. Candidate CI must
  confirm the method-length finding. XMLDB, AMD, services and languages are unchanged.

## 1.7.204 - 2026-10-29

### Pre-production schema repair by table

- Accepted the real 376-file 1.7.203 release ZIP byte-for-byte against the
  tested candidate and the merged main tree. All six post-merge CI jobs passed
  322 PHPUnit tests, 24 Behat scenarios and ten validator checks each. PHPMD
  confirmed 55 advisory findings, down from 56 in 1.7.202 with no new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit
  tests per site; both strict validators passed ten checks without warnings
  or failures.
- Move each existing pre-production XMLDB table repair into named stages for
  table creation, missing id recovery, missing fields, segment request ids and
  missing indexes. Preserve the order, DDL error for a non-empty id-less table
  and early return after creating a table. The existing upgrade contract tests
  retain the source and DDL checks; candidate CI must confirm the complexity
  findings. Schema declarations, AMD, services and languages are unchanged.

## 1.7.203 - 2026-10-29

### Gradebook repair canonical context check

- Accepted the real 376-file 1.7.202 release ZIP byte-for-byte against the
  tested candidate. All six post-merge CI jobs passed 322 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 56
  advisory findings, down from 57 in 1.7.201 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per
  site; both strict validators passed ten checks without warnings or failures.
- Isolate the existing grade item canonical-context check in pre-production
  repair. Keep instance, course, unique course-module and itemnumber requirements,
  followed by the unchanged duplicate merge and DML cleanup. Existing PHPUnit
  tests exercise duplicate grade items and missing module contexts. Candidate CI
  must confirm the cyclomatic-complexity result; schema, AMD and languages are unchanged.

## 1.7.202 - 2026-10-29

### Uninstall grade item context boundary

- Accepted the real 376-file 1.7.201 release ZIP byte-for-byte against the
  tested candidate. All six post-merge CI jobs passed 322 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 57
  advisory findings, down from 58 in 1.7.200 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per
  site; both strict validators passed ten checks without warnings or failures.
- Keep Moodle's uninstall callback signature and the exact canonical-context
  requirements for grade items. Extract the existing VideoTrack instance and
  course-module lookup into a named helper before Grade API deletion. Orphan
  items retain their DML cleanup and course regrade paths. The existing PHPUnit
  test covers valid and orphan grade items; candidate CI must confirm the
  cyclomatic-complexity result. Schema, AMD and language packs are unchanged.

## 1.7.201 - 2026-10-29

### Restore integrity event optional fields

- Accepted the real 376-file 1.7.200 release ZIP byte-for-byte against the
  tested candidate. All six post-merge CI jobs passed 322 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 58
  advisory findings, down from 60 in 1.7.199 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per
  site; both strict validators passed ten checks without warnings or failures.
- Preserve missing/null defaults and sanitation for integrity event type,
  video identifier and session identifier while simplifying their restore
  expressions. The restore class has complexity 52 against PHPMD's threshold
  of 50; candidate CI must confirm whether the change removes that finding.
  Event validation, privacy retention, database schema, AMD and languages are unchanged.

## 1.7.200 - 2026-10-28

### Restore reaction event defaults and missing reaction mapping

- Accepted the 1.7.199 server-tested `main` commit `2b63f1c30ffcc0f64cdf0e21f1ad092e738e54eb`
  byte-for-byte against the 376 distributed source files. All six post-merge CI
  jobs passed 322 PHPUnit tests, 24 Behat scenarios and ten validator checks
  each. PHPMD confirmed 60 advisory findings, down from 62 in 1.7.198 with no
  new findings. The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and
  322 PHPUnit tests per site; both strict validators passed ten checks without
  warnings or failures.
- Preserve missing/null reaction event field defaults, sanitation, retention,
  user/reaction mappings, and the delegated transaction around a missing
  reaction placeholder. Isolate the existing placeholder creation and mapping
  in a private method. This targets reaction-event cyclomatic and NPath
  findings and possibly class complexity; candidate CI must confirm the result.
  Schema, services, AMD and languages are unchanged.

## 1.7.199 - 2026-10-15

### Restore playback segment defaults

- Accepted the real 376-file 1.7.198 release ZIP byte-for-byte against the
  tested candidate. All six post-merge CI jobs passed 322 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 62
  advisory findings, down from 64 in 1.7.197 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per
  site; both strict validators passed ten checks without warnings or failures.
- Preserve optional playback segment field defaults, sanitation and fallback
  request-id inputs while simplifying their restore expressions. Retention,
  user mapping, idempotency and server-validation decisions remain in place.
  This targets the cyclomatic and NPath findings in `process_videotrack_segment()`;
  candidate CI must confirm the result. Schema, runtime tracking, AMD and
  languages are unchanged.

## 1.7.198 - 2026-10-15

### Restore integrity event numeric defaults

- Accepted the real 376-file 1.7.197 release ZIP byte-for-byte against the
  tested candidate. All six post-merge CI jobs passed 322 PHPUnit tests,
  24 Behat scenarios and ten validator checks each. PHPMD confirmed 64
  advisory findings, down from 66 in 1.7.196 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per
  site; both strict validators passed ten checks without warnings or failures.
- Preserve missing/null defaults for integrity event id, user id, creation time
  and clamped video time while simplifying their restore expressions. This
  targets the cyclomatic and NPath findings in `process_videotrack_integrityevent()`;
  candidate CI must confirm the result. Integrity event type validation, schema,
  runtime writes, AMD and languages are unchanged.

## 1.7.197 - 2026-10-15

### Restore acknowledgement defaults

- Accepted the real 376-file 1.7.196 release ZIP byte-for-byte against the tested
  candidate. All six post-merge CI jobs passed 322 PHPUnit tests, 24 Behat
  scenarios and ten validator checks each. PHPMD confirmed 66 advisory findings,
  down from 68 in 1.7.195 with no new findings. The Moodle 5.0/5.3 server
  report passed PHPCS, lint, Grunt and 322 PHPUnit tests per site; both strict
  validators passed ten checks without warnings or failures.
- Preserve missing/null defaults for acknowledgement ids, user id, confirmation
  time and instance version while simplifying their restore expressions. Nullable
  viewing evidence remains unchanged. This targets the cyclomatic and NPath
  findings in `process_videotrack_acknowledgement()`; candidate CI must confirm
  the result. Schema, runtime acknowledgement writes, AMD and languages are unchanged.

## 1.7.196 - 2026-10-15

### Restore reaction field defaults

- Accepted the real 376-file 1.7.195 release ZIP byte-for-byte against the
  corrected candidate. All six CI jobs for the merged commit passed 322 PHPUnit
  tests, 24 Behat scenarios and ten validator checks each. PHPMD confirmed 68
  advisory findings, down from 70 in 1.7.194 with no new findings. The Moodle
  5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per site;
  both strict validators passed ten checks without warnings or failures.
- Preserve reaction restore defaults and sanitisation while expressing optional
  backup fields with null coalescing. This targets the cyclomatic and NPath
  findings in `process_videotrack_reaction()`; candidate CI must confirm the
  result. Database schema, runtime reaction writes, AMD and languages are unchanged.

## 1.7.195 - 2026-10-15

### Retention completion and tracker state boundaries

- Accepted the real 376-file 1.7.194 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI jobs passed 322 PHPUnit tests and 24 Behat scenarios each;
  PHPMD confirmed 70 advisory findings, down from 71 in 1.7.193 without new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests
  per site; both strict validators passed ten checks without warnings or failures.
- Isolate the existing best-effort Moodle completion synchronisation after the retention
  transaction commits, while still holding the state lock and preserving error counts.
  Reuse the existing state snapshot in `tracker::rebuild_state_from_segments()` and
  retain its update-or-insert operations inside the delegated transaction. Keep
  persistence within the rebuild method so the tracker stays below PHPMD's
  method-count threshold; release the optional lock after commit.
  These changes target two cyclomatic findings; corrected candidate CI must confirm
  their impact. Database schema, upgrade/restore, services, AMD and languages are unchanged.

## 1.7.194 - 2026-10-15

### Tracked-learner discovery and retention state rebuild

- Accepted the real 376-file 1.7.193 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI jobs passed 322 PHPUnit tests and 24 Behat scenarios each;
  PHPMD confirmed 71 advisory findings, down from 73 in 1.7.192 without new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests
  per site; both strict validators passed ten checks without warnings or failures.
- Isolate the existing four-table learner-id discovery in `videotrack_recalculation_userids()`
  while retaining the public recalculation signature and row order. Move the unchanged
  retained-state rebuild into `privacy_manager::rebuild_retained_state()` inside the same
  state lock and delegated transaction, before the original completion synchronisation.
  These changes target two cyclomatic findings; candidate CI must confirm their impact.
  Database schema, upgrade/restore, services, AMD and languages are unchanged.

## 1.7.193 - 2026-10-15

### Privacy metadata and retention method boundaries

- Accepted the real 376-file 1.7.192 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI jobs passed 322 PHPUnit tests and 24 Behat scenarios each;
  PHPMD confirmed 73 advisory findings, down from 75 in 1.7.191 without new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests
  per site; both strict validators passed ten checks without warnings or failures.
- Keep the privacy metadata declarations in their original order while moving the YouTube
  and Vimeo external-location descriptors into a dedicated helper. Keep the four existing
  retention deletions and their counters in the same lock and delegated transaction,
  before reaction-cache invalidation and state rebuilding. These changes target two
  method-length findings; the PHPMD impact requires candidate CI confirmation.
  Database schema, upgrade/restore, services, AMD and languages are unchanged.

## 1.7.192 - 2026-10-15

### CSV field and acknowledgement complexity cleanup

- Accepted the real 376-file 1.7.191 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI jobs passed 322 PHPUnit tests and 24 Behat scenarios each;
  PHPMD confirmed 75 advisory findings, down from 77 in 1.7.190 without new findings.
  The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests
  per site; both strict validators passed ten checks without warnings or failures.
- Separate user-specific CSV field sanitisation and country-name formatting from
  activity-specific field handling without changing exported values. Keep the
  acknowledgement availability guard before record lookup while moving its exact
  conditions into a dedicated helper. These changes target two cyclomatic findings;
  the PHPMD impact requires candidate CI confirmation. Database schema,
  upgrade/restore, services, AMD and languages are unchanged.

## 1.7.191 - 2026-10-14

### Completion and interval complexity cleanup

- Accepted the real 376-file 1.7.190 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI jobs passed 322 PHPUnit tests and 24 Behat scenarios each; the
  Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 322 PHPUnit tests per site,
  and both strict validators passed ten checks without warnings or failures. PHPMD
  confirmed 77 advisory findings, one fewer than in 1.7.189: the completion NPath
  finding disappeared; its cyclomatic finding remains at 11 against a threshold of 10.
- Share the existing reaction-level and activity-level AND/OR decision through
  `completion_config::combine_checks()`. Keep the no-custom-rules page-view fallback in
  `tracker::completion_satisfied()` and the strict boolean comparisons. Isolate each
  decoded interval's existing validation in `tracker::normalise_decoded_interval()`.
  The existing completion and interval behaviour is preserved; these changes target
  two cyclomatic findings and require candidate CI confirmation. Database schema,
  upgrade/restore, services, AMD and languages are unchanged.

## 1.7.190 - 2026-10-14

### Focused reaction checks for custom completion

- Accepted the real 376-file 1.7.189 release ZIP byte-for-byte against the tested candidate.
  All six post-merge CI combinations passed after the transient Moodle 5.0/PostgreSQL npm
  installation failure was resolved by rerunning the job. PHPMD confirmed 78 advisory
  findings. The Moodle 5.0/5.3 server report passed PHPCS, lint, Grunt and 321 PHPUnit
  tests; both strict validators passed ten checks without warnings or failures.
- Move the existing enabled-reaction checks from `tracker::completion_satisfied()` into
  `completion_config::reaction_checks()` without changing individual checks, their order,
  active-definition SQL, disabled-reaction handling or AND/OR aggregation. Add a runtime
  regression for active and deleted reaction types. This targets the two complexity
  findings on `completion_satisfied()`; the PHPMD impact requires candidate CI confirmation.
  Database schema, upgrade/restore, services, AMD and languages are unchanged.

## 1.7.189 - 2026-10-14

### Course dashboard CI correction

- All six first-push 1.7.188 CI jobs installed and validated the plugin, passed 24 Behat
  scenarios, but failed the same new PHPUnit test: `advanced_testcase` has no `getAdminUser()`
  method. PHPDoc, PHPCS, lint, PHPStan and Psalm reported no blocking errors; PHPMD fell
  from 82 to 79 findings, with a new cyclomatic finding on the loader's `scopes()` method.
- Set the admin user through Moodle's existing `setAdminUser()` fixture and use the current
  user id in the activity-filter regression. Move the unchanged activity-selection SQL into
  a private loader method so `scopes()` focuses on visibility and capability checks. Preserve
  public signatures, SQL, filters and query count. The PHPMD impact and test outcome require
  confirmation in the full CI matrix. Database schema, upgrade/restore, services, AMD and
  languages are unchanged.

## 1.7.188 - 2026-10-14

### Course dashboard scope and batched-record loader

- Accepted the real 1.7.187 release ZIP byte-for-byte against the candidate, the six first-push
  CI artifacts and the Moodle 5.0/5.3 server report. The report passed PHPCS, lint, Grunt and
  320 PHPUnit tests on both installations; both strict validators passed ten checks without
  warnings or failures. PHPMD confirmed 82 advisory findings; the course Analytics class
  complexity metric rose from 74 to 76 despite removing two method-level findings.
- Move course activity SQL, visibility/capability/group scopes and batched state, segment and
  event reads into the dedicated `course_analytics_loader`. Keep `get_course_rows()` as the
  stable public entry point for summary and privacy-safe row assembly. Preserve SQL, filters,
  inclusive time bounds, query batching, output shape and row ordering. Update source contracts
  and cover activity filtering and empty aggregates through the real dashboard entry point.
  This targets the three remaining method findings on `get_course_rows()` and the class-level
  complexity finding; confirm the actual count and metrics in CI before merging. Database
  schema, upgrade/restore, services, AMD and languages are unchanged. Correct the displayed
  EN/IT inventory totals to match their enumerated entries.

## 1.7.187 - 2026-10-14

### Course Analytics input selection stages

- Accepted the real 1.7.186 release ZIP, the six post-merge CI artifacts and the Moodle
  5.0/5.3 server report. Both strict validators passed all ten checks; PHPMD confirmed
  84 advisory findings. The Analytics class-level complexity remains a separate finding.
- Isolate latest-state selection by valid learner and server-validated segment selection
  within inclusive period bounds. The public course summary APIs, aggregate calculations,
  completion snapshots, participant filtering and privacy thresholds are unchanged.
  Add regressions for repeated learner states and both inclusive period boundaries.
  This targets two cyclomatic findings; the projected PHPMD count of 82 requires CI
  confirmation. Database schema, upgrade/restore, services, AMD and languages are unchanged.

## 1.7.186 - 2026-10-14

### Timeline privacy and reaction identity stages

- Accepted the real 1.7.185 release ZIP, six post-merge CI artifacts and the Moodle 5.0/5.3
  server report. PHPMD confirmed 86 advisory findings; both strict validators reported ten
  passes without warnings or failures.
- Extract privacy masking of individual timeline bins into a private stage, preserving the
  whole-dataset threshold, zero-bin handling, hidden replay values and suppression of
  retention beside hidden bins. Extract reaction-event validity and stable/legacy clustering
  identity into another private stage, preserving group boundaries, timestamps and distinct
  contributor thresholds. Cover a valid key without a legacy reaction id and invalid events.
  This targets two PHPMD cyclomatic-complexity findings; the expected count of 84 requires
  candidate CI confirmation. Database schema, upgrade/restore, services, AMD and languages
  are unchanged.

## 1.7.185 - 2026-10-13

### Streaming timeline aggregation stages

- Accepted the byte-for-byte 1.7.184 release archive, all six green post-merge CI jobs and the Moodle
  5.0/5.3 server report. The strict validators each reported ten passes; PHPMD confirmed 88 advisory
  findings, including cyclomatic and NPath findings on `analytics::build()`.
- Extract consecutive-user segment accumulation into a private streaming stage without changing the
  public API, duration and interval bounds, final-user flush, bin arithmetic or privacy output. Add
  regressions for invalid user/interval input and zero-duration lazy iteration. This targets two
  PHPMD findings; the candidate count of 86 requires confirmation in CI. Database schema,
  backup/restore, AJAX services, AMD builds and language packs are unchanged.

## 1.7.184 - 2026-10-13

### Privacy-safe acknowledgement Analytics summary stages

- Accepted the real 1.7.183 release archive and the complete six-job CI evidence, including PHPDoc,
  plus the Moodle 5.0/5.3 server gates and strict validators. PHPMD reports 90 advisory findings.
- Split acknowledgement Analytics record counting and privacy-safe count masking into focused private
  methods. Preserve valid-user filtering, legacy snapshot handling, distinct-user thresholds, clamped
  progress, output shape and rounding. Add a runtime regression for empty data and repeated user ids.
  This targets the cyclomatic and NPath findings on `analytics_summary()`; an expected count of 88
  is subject to PHPMD confirmation in candidate CI. Database schema, backup/restore, services, AMD
  assets and language packs are unchanged.

## 1.7.183 - 2026-10-13

### Moodle PHPDoc checker compatibility

- The six 1.7.182 matrix combinations installed and validated, passed 314 PHPUnit tests and all
  24 Behat scenarios, but the Moodle 5.0/MariaDB job remained red. Its PHPDoc check reported
  two incomplete parameter lists in `attach_user_elements()` and `configure_sources()`.
- Document the two `$elements` parameters using the plain `array` style used elsewhere in this
  plugin, retaining their descriptions as elements keyed by XML element name. This removes the
  generic-array PHPDoc syntax that the Moodle checker did not count as a parameter. PHP methods,
  backup behaviour, database schema, services, AMD assets and languages are unchanged.
  Re-run the full CI matrix; do not merge until every required job is green.

## 1.7.182 - 2026-10-13

### Complete backup contract test literal correction

- Five available 1.7.181 CI artifacts show the same single PHPUnit failure: the backup contract test
  interpolated `$retentioncutoff` in another expected source fragment, producing a warning and a mismatch.
  The Moodle 5.3/MariaDB artifact was unavailable for inspection at the time of this correction.
- Quote that fragment literally. Review all assertions in the test for PHP interpolation; the only
  remaining interpolated value is the defined `$filearea` loop variable. Backup and restore code,
  database schema, services, AMD, language packs and runtime behaviour are unchanged.
  Re-run the full CI matrix before accepting this release.

## 1.7.181 - 2026-10-13

### Backup contract test correction

- The six 1.7.180 CI jobs installed and validated the plugin and passed all 24 Behat scenarios, but each
  failed the same PHPUnit assertion in `backup_structure_contract_test.php`: double-quoted test text
  interpolated `$name`, producing an undefined-variable warning and a mismatched literal.
- Quote the expected source fragment literally so the test checks the existing canonical backup order.
  Backup, restore, database schema, services, AMD, language packs and runtime behaviour are unchanged.
  Re-run the complete CI matrix before accepting the release.

## 1.7.180 - 2026-10-13

### Staged backup structure construction

- Accepted the complete 1.7.179 evidence: all six GitHub jobs passed across Moodle 5.0–5.3 with MariaDB and
  PostgreSQL; PHPStan and Psalm reported no errors; PHPMD decreased from 94 to 91 reviewed advisory findings;
  server PHPCS and PHP lint passed on 141 files; Grunt completed canonically on Moodle 5.0 and 5.3; PHPUnit passed
  311 tests with 2822 assertions on both installations; both strict validators reported 10 passes, zero warnings
  and zero failures; and the tagged 374-file archive was verified independently.
- Split `backup_videotrack_activity_structure_step::define_structure()` into named stages for the activity root,
  reaction nodes, user-data nodes, canonical attachment order, source queries and file-area annotations. The Moodle
  backup hook, XML element names, nesting, database sources, retention cutoff, positive-user filter, identifier
  annotations and file areas are unchanged.
- Added source contracts for stage order, user-data privacy boundaries, source tables, Forum annotation and every
  backed-up file area. Updated the current English and Italian lifecycle, static-analysis, audit and callable
  documentation. This change targets the remaining PHPMD `ExcessiveMethodLength` finding on `define_structure()`;
  the expected count is 90, subject to candidate CI confirmation. Database schema, restore behaviour, capabilities,
  AJAX services, AMD assets and language packs are unchanged.

## 1.7.179 - 2026-10-12

### Focused capability-safe Analytics scope matcher

- Accepted the complete 1.7.178 evidence: all six GitHub jobs passed across Moodle 5.0–5.3 with MariaDB and
  PostgreSQL; PHPStan and Psalm reported no errors; PHPMD decreased from 97 to 94 reviewed advisory findings;
  server PHPCS and PHP lint passed on 140 files; Grunt completed canonically on Moodle 5.0 and 5.3; PHPUnit passed
  308 tests with 2807 assertions on both installations; and both strict validators reported 10 passes, zero
  warnings and zero failures.
- Kept `analytics_scope::matching_accessible_instances()` as the stable public API and moved candidate SQL,
  source-specific identity predicates, canonical external-URL filtering, capability checks, current-instance
  fallback and deterministic ordering into the focused `local\analytics_scope_matcher` service.
- Preserved provider-id, uploaded-file content-hash and external-URL identity, deletion filtering, module-context
  capability checks, current-activity-first ordering and returned record shape. Added a source contract for the
  delegation and every security-relevant matcher boundary, and updated the current English and Italian technical
  documentation. The change targets the method cyclomatic/NPath findings and the class-complexity finding assigned
  to `analytics_scope`; the expected PHPMD count is 91, subject to CI confirmation. Database schema, capabilities,
  AJAX services, privacy thresholds, AMD assets and language packs are unchanged.

## 1.7.178 - 2026-10-12

### Staged privacy-safe Analytics export rows

- Accepted the complete 1.7.177 evidence: all six GitHub jobs passed across Moodle 5.0–5.3 with MariaDB and
  PostgreSQL; PHPStan and Psalm reported no errors; PHPMD reported 97 reviewed advisory findings; server PHPCS and
  PHP lint passed on 140 files; Grunt completed canonically on Moodle 5.0 and 5.3; and PHPUnit passed 307 tests with
  2793 assertions on both server installations. Both strict validators reported 10 passes, zero warnings and zero
  failures.
- Split combined Analytics export construction into named stages for timeline padding, ordered event-summary rows,
  integrity rows and acknowledgement values. The public `export_rows()` signature, row order, column alignment,
  privacy masking and controller integration are unchanged.
- Added a behavioural contract for the complete timeline + event + acknowledgement export shape and updated the
  current English and Italian architecture, runtime, static-analysis, audit and callable documentation. The change
  targets the cyclomatic-complexity, NPath-complexity and excessive-method-length findings on `export_rows()`; the
  expected PHPMD count is 94, subject to CI confirmation. Database schema, capabilities, AJAX services, AMD assets
  and language packs are unchanged.

## 1.7.177 - 2026-10-12

### Staged teacher-analytics chart and acknowledgement rendering

- Accepted the complete 1.7.176 evidence: all six GitHub jobs passed on Moodle 5.0–5.3 with MariaDB and PostgreSQL,
  both strict server validators reported 10 passes, server PHPCS and PHP lint passed on 140 files, Grunt completed
  canonically on Moodle 5.0 and 5.3, PHPUnit passed 304 tests with 2775 assertions on both installations, Behat
  passed 24 scenarios and 357 steps, PHPStan and Psalm reported no errors, and PHPMD reported 104 reviewed advisory
  findings.
- Split heatmap interval rendering, reaction-marker rendering, retention privacy-state discovery, percentage-grid
  rendering, visible-path construction and path markup into named private stages. Split acknowledgement card-value
  resolution and availability/privacy/legacy notices into corresponding private stages.
- Kept the three public presentation contracts, generated SVG/HTML order, privacy thresholds, suppression gaps,
  localised strings, accessible labels and controller calls unchanged. Added behavioural coverage for visible,
  partially suppressed and fully suppressed chart and acknowledgement states.
- Updated current English and Italian architecture, static-analysis, audit and callable documentation. This
  refactoring targets seven PHPMD findings on `analytics_heatmap`, `analytics_retention` and
  `acknowledgement_summary`; the expected candidate count is 97, subject to CI confirmation. Database schema, AJAX
  services, capabilities, stored data, privacy policy, AMD assets and language packs are unchanged.

## 1.7.176 - 2026-10-04

### Cohesive teacher-report presentation services

- Accepted the complete 1.7.175 release evidence: all six GitHub jobs passed on Moodle 5.0–5.3 with MariaDB and
  PostgreSQL, both strict server validators reported 10 passes, server PHPCS/lint/Grunt completed, PHPUnit passed
  304 tests with 2766 assertions on Moodle 5.0 and 5.3, Behat passed 24 scenarios and 357 steps, PHPStan and Psalm
  reported no errors, and PHPMD decreased from 108 to 106 reviewed advisory findings.
- Split the broad teacher Analytics presentation helper by responsibility. `local\report_view` now owns shared
  methodology, privacy-warning and download controls; `local\report_timeline_view` owns interval formatting,
  heatmap, legend, reaction-cluster table and retention chart rendering; `local\report_summary_view` owns reaction,
  bookmark and acknowledgement summaries; and `local\report_integrity_view` owns enabled, disabled and
  focus-controls-without-recording integrity states.
- Preserved every moved method body, rendered markup, localisation key, privacy threshold, accessibility attribute
  and controller branch. Updated behavioural coverage and source contracts to assert the four current owners.
- Updated current English and Italian architecture, integrity, static-analysis, audit, file and callable
  inventories. This refactoring targets the `TooManyPublicMethods` and `ExcessiveClassComplexity` findings assigned
  to the former broad `report_view`; the expected PHPMD count is 104, subject to candidate CI confirmation.
  Database schema, AJAX services, capabilities, privacy policy, AMD assets and language packs are unchanged.

## 1.7.175 - 2026-10-04

### Focused teacher-report query services

- Accepted the complete 1.7.174 release evidence: all six GitHub jobs passed on Moodle 5.0–5.3 with MariaDB and
  PostgreSQL, both strict server validators reported 10 passes, server PHPCS/lint/Grunt completed, PHPUnit passed
  304 tests with 2760 assertions on Moodle 5.0 and 5.3, Behat passed 24 scenarios and 357 steps, PHPStan and Psalm
  reported no errors, and PHPMD decreased from 110 to 108 reviewed advisory findings.
- Moved the seven capability-safe Analytics/provider/current-acknowledgement SQL builders from the broad
  `local\report_support` class into `local\report_analytics_query`. Moved the seven event-loading and learner-
  discovery SQL builders into `local\report_event_query`. SQL text, named parameters, learner/group restrictions,
  provider filters, acknowledgement hashes and inclusive time bounds are unchanged.
- Updated the teacher-report controller, behavioural tests and source contracts to use the new owners.
  `report_support`, `report_analytics_query` and `report_event_query` now expose seven cohesive public contracts
  each, without introducing compatibility wrappers or duplicated runtime paths.
- Updated current English and Italian architecture, static-analysis, audit, file and callable inventories. This
  refactoring targets the remaining `TooManyPublicMethods` and `ExcessiveClassComplexity` findings assigned to
  `report_support`; the expected PHPMD count is 106, subject to candidate CI confirmation. Database schema, AJAX
  services, capabilities, privacy policy, AMD assets and language packs are unchanged.

## 1.7.174 - 2026-10-04

### Focused teacher-report time-filter boundary

- Accepted the complete 1.7.173 release evidence: all six GitHub jobs passed on Moodle 5.0–5.3 with MariaDB and
  PostgreSQL, both strict server validators reported 10 passes, PHPUnit completed 302 tests with 2748 assertions,
  Behat completed 24 scenarios and 357 steps, PHPStan and Psalm reported no errors, and PHPMD retained exactly 110
  reviewed advisory findings.
- Moved ISO date boundaries, structured duration request parsing, legacy colon-form compatibility and accessible
  duration-control rendering from `local\report_support` into the focused `local\report_time_filter` service.
  The controller's parameter names, empty-value semantics, clock bounds, exception type, timezone handling, markup
  and backwards-compatible links are unchanged.
- Split the structured parser into named request, presence, digit, normalisation and range stages. Added behavioural
  coverage for numeric component composition and fail-closed minute/second bounds, while the controller contract
  prevents the extracted API from drifting back into the broad support class.
- Updated current English and Italian architecture, static-analysis, audit, file and callable inventories. The two
  PHPMD findings previously assigned to `report_support::optional_time_param()` are expected to disappear; candidate
  CI remains authoritative for the resulting count. Database schema, AJAX services, capabilities, privacy policy,
  AMD assets and language packs are unchanged.

## 1.7.173 - 2026-10-04

### Complete release markers and bounded report aggregation service

- Rejected the 1.7.172 candidate after all six jobs consistently reported two release-hygiene failures. Runtime
  installation, Behat, Grunt, PHPCS and PHP lint completed; PHPStan and Psalm reported no errors; the two intended
  method-complexity findings disappeared. `README_IT.md` and both generated ER renderings still identified 1.7.171,
  so the strict validator correctly reported 9 passes and one documentation failure in every environment.
- Updated the omitted Italian README, Mermaid ER source and SVG ER title together with every current release marker.
  The release-hygiene test now sees the same 1.7.173 / 2026100401 identity in all documents it validates.
- Moved viewer-drop discovery and reaction-cluster ordering from two private `report_support` methods into the
  focused `local\report_aggregation` service. This preserves the exact 1.7.172 behaviour while returning
  `report_support` to 25 methods and removing the new PHPMD `TooManyMethods` finding introduced by that candidate.
- Updated current English and Italian architecture, static-analysis, audit, file and callable inventories. The
  expected PHPMD count is 110, subject to candidate CI confirmation. Database schema, AJAX services, capabilities,
  privacy policy, AMD assets and language packs are unchanged.

## 1.7.172 - 2026-10-03

### Focused teacher-report aggregation stages

- Accepted the complete 1.7.171 release evidence: all six GitHub jobs passed on the intended Moodle 5.0–5.3
  matrix, PHPStan and Psalm reported no errors, and PHPMD decreased from 114 to 112 reviewed findings. The tagged
  package then passed server PHPCS and PHP lint on 132 files, Grunt on Moodle 5.0 and 5.3, 302 PHPUnit tests with
  2746 assertions on both installations, and both strict validators with 10 passes, no warnings and no failures.
- Extracted contiguous viewer-drop discovery from `report_support::analytics_highlights()` into one private pure
  stage. Suppressed or unavailable bins still break continuity, and ranking plus top-five truncation remain owned
  by the public highlight contract.
- Extracted completed reaction-cluster ordering into one private stage. Reaction-label, click-count and timestamp
  modes keep their existing comparators; clustering windows, privacy scope, cluster limits and public return shape
  are unchanged. Behavioural coverage now exercises all three ordering branches.
- These changes target the two residual PHPMD `CyclomaticComplexity` findings assigned to the public methods; the
  candidate CI report remains authoritative for the resulting count. Updated the current English and Italian
  release, audit, static-analysis and callable documentation. Database schema, AJAX services, capabilities,
  privacy policy, AMD assets and language packs are unchanged.

## 1.7.171 - 2026-10-03

### Table-driven Moodle feature and reaction-icon contracts

- Accepted the complete 1.7.170 release evidence: all six CI jobs installed the intended Moodle branches 500–503,
  both upper-bound jobs used `MOODLE_503_STABLE`, all strict validators reported 10 passes, PHPUnit completed 301
  tests with 2734 assertions, Behat completed 24 scenarios and 357 steps, Grunt completed, PHPStan and Psalm
  reported no errors, and PHPMD retained 114 reviewed findings.
- Replaced the branch-heavy `videotrack_supports()` switch with a direct feature-to-value table. Every declared
  Moodle feature keeps the same boolean or chooser value, and unknown features still return `null`.
- Replaced the procedural Font Awesome token loop with an equivalent partition between reviewed decorators and
  exactly one validated icon name. The 160-character and four-token limits, allowed character set, case-sensitive
  class allowlist and fail-closed behaviour are unchanged.
- Added PHPUnit coverage for valid style, brand, size and animation decorators plus empty, decorator-only,
  multi-icon, overlong, excessive-token, markup, uppercase and undersized icon-name rejection. These changes target
  the two PHPMD `CyclomaticComplexity` findings assigned to the refactored functions; the candidate CI report
  remains authoritative for the resulting count.
- Updated the current English and Italian feature, reaction, static-analysis, audit and callable documentation.
  Database schema, stored data, AJAX services, capabilities, privacy behaviour, completion, player adapters, AMD
  assets and language packs are unchanged.

## 1.7.170 - 2026-10-03

### Stable Moodle 5.3 CI boundary

- Accepted the 1.7.169 code evidence: PHPStan and Psalm reported no errors, PHPMD decreased from 118 to 114
  reviewed findings, PHPCS and PHP lint passed on 132 files, and all six environments completed 301 PHPUnit tests,
  2734 assertions, 24 Behat scenarios, 357 steps and Grunt successfully.
- Rejected promotion of the 1.7.169 candidate because its two nominal Moodle 5.3 jobs still selected upstream
  `main`, which had advanced to Moodle 6.0dev / branch 600. Both strict validators correctly reported that branch
  outside the supported 500–503 interval; the plugin tests themselves still passed in that unintended environment.
- Pinned both upper-bound jobs to `MOODLE_503_STABLE` and renamed their displayed Moodle version from `5.3-dev` to
  `5.3`. This restores the intended MariaDB/PostgreSQL boundary without broadening VideoTrack support to Moodle 6.0.
- Updated current English and Italian release, CI-matrix and audit documentation. Runtime PHP, database schema,
  AJAX services, capabilities, privacy behaviour, tests, AMD assets and language packs are unchanged.

## 1.7.169 - 2026-10-03

### Uploaded-media context and instance consistency

- Accepted the complete 1.7.168 evidence: release and `main` matrices passed all six jobs; PHPStan and Psalm
  reported no errors; PHPMD reported 118 reviewed findings; the tagged package then passed the server gate and
  both strict validators with 10 passes, no warnings and no failures.
- Made uploaded-video and poster persistence consume the activity id by resolving the module context from either
  form context identifiers or the persisted activity/course pair. This preserves normal form saves and supports
  lifecycle callers whose data object does not contain `coursemodule`.
- Required uploaded-media URL lookup to confirm that the supplied course-module id belongs to the requested
  VideoTrack instance before reading its file area. A non-null video-field form collaborator must now be a Moodle
  form object, while the established `null` callback path remains valid.
- Added focused PHPUnit coverage for the form contract, instance-based file-context fallback and rejection of a
  mismatched course-module/instance pair. These changes target four PHPMD `UnusedFormalParameter` findings; the
  exact candidate count remains authoritative only after CI.
- Updated current English and Italian release, media-boundary, static-analysis, audit, build and callable
  documentation. Database schema, AJAX services, capabilities, privacy behaviour, AMD assets and language packs
  are unchanged.

## 1.7.168 - 2026-10-03

### Deterministic release-package hygiene

- Accepted the complete 1.7.167 code evidence: release and `main` matrices passed all six jobs; PHPStan and Psalm
  reported no errors; PHPMD reported 118 reviewed findings; the server passed PHPCS and PHP lint on 132 files,
  Grunt on Moodle 5.0 and 5.3, 297 PHPUnit tests with 2715 assertions on both installations, and both strict
  validators with 10 passes, no warnings and no failures.
- Rejected the 1.7.167 ZIP as a distributable baseline because its tag accidentally tracked 61 retained CI log
  files under `reports-1.7.165/`. Removed that directory without changing any production, test fixture or runtime
  asset.
- Added repository, Git archive and Moodle-packaging exclusions for generated `reports-*` directories, CI ZIPs and
  complete server-report ZIPs. Added a release-hygiene contract that requires those artifacts to be absent and the
  distributed exclusion rules to remain active.
- Updated current English and Italian release, build, audit, file and callable documentation. Database schema,
  AJAX contracts, capabilities, privacy behaviour, player adapters, AMD assets and language packs are unchanged.

## 1.7.167 - 2026-10-02

### Completion contract follows the reaction write boundary

- Rejected the 1.7.166 candidate after all six matrix jobs exposed the same PHPUnit source-contract failure. The
  production flow, strict validator, Behat and Grunt completed; PHPStan and Psalm reported no errors, and PHPMD
  decreased from 119 to 118 reviewed findings with no finding on `external\save_reaction` or
  `local\reaction_write_service`.
- Updated the completion-synchronisation contract to inspect the focused reaction post-write service instead of
  requiring the extracted completion calls to remain in the public external endpoint. The test still requires
  every completion-changing mutation to call both the VideoTrack refresh and Moodle completion synchronisation.
- Retained the explicit `MOODLE_INTERNAL` direct-access guard on the new write-side service and documented only the
  corresponding line with the narrow Moodle PHPCS exception. No production behaviour, database schema, AJAX
  contract, lock, duplicate rule, AMD asset, capability or language string changed.
- Updated the current English and Italian technical documentation and callable inventory for the corrected tree.

## 1.7.166 - 2026-10-02

### Reaction post-write responsibility boundary

- Accepted the complete 1.7.165 evidence: release and `main` matrices passed all six jobs; PHPStan and Psalm
  reported no errors; PHPMD decreased from 121 to 119 reviewed findings; the tagged ZIP then passed server PHPCS
  and PHP lint on 131 files, Grunt on Moodle 5.0 and 5.3, 296 PHPUnit tests with 2706 assertions on both
  installations, and both strict validators with 10 passes, no warnings and no failures.
- Preserved the public `mod_videotrack_save_reaction` request, validation, security guards, per-user/activity lock,
  exact duplicate SQL, inserted record and response contract. Post-persistence cache invalidation, event delivery,
  aggregate counting and completion refresh now belong to the focused `local\reaction_write_service` collaborator.
  Event and completion failures retain their existing bounded, non-fatal warning semantics.
- Added source contracts for the delegation and stable response mapping, and retained explicit coverage for the
  post-write cache/event/count/completion order. This targets the remaining PHPMD `CouplingBetweenObjects` finding
  on `external\save_reaction`; candidate CI remains authoritative for the resulting count.
- Updated current English and Italian architecture, runtime, security, static-analysis, file and callable
  documentation. Database schema, stored data, service parameters and response, capabilities, privacy, player
  adapters, AMD assets and language packs are unchanged.

## 1.7.165 - 2026-10-02

### Reaction-write pipeline decomposition

- Accepted the complete 1.7.164 evidence: all six GitHub jobs passed; PHPStan and Psalm reported no errors; PHPMD
  reported 121 reviewed findings; the server ran PHPCS and PHP lint on 131 files, Grunt on Moodle 5.0 and 5.3,
  294 PHPUnit tests with 2684 assertions on both installations, and both strict validators with 10 passes, no
  warnings and no failures.
- Preserved the public `mod_videotrack_save_reaction` service while splitting request validation, active-reaction
  lookup, timestamp clamping, watched-position evidence, cross-session burst limiting, duplicate detection,
  soft-ignore responses and post-insert side effects into named private stages. The per-user/activity lock, exact
  duplicate SQL predicate, canonical inserted record, non-fatal event/completion warnings and response shape are
  unchanged.
- Reduced the private reaction-export context contract from `context_module` to the `object` interface it actually
  consumes. Added source contracts for the full guard/persistence order and the cache/event/count/completion order.
  This targets the three PHPMD findings assigned to the service: `CouplingBetweenObjects`, `NPathComplexity` and
  `ExcessiveMethodLength`; candidate CI remains authoritative for the resulting count.
- Updated current English and Italian runtime, security, static-analysis, file and callable documentation. Database
  schema, stored data, external parameters and response, capabilities, privacy, player adapters, AMD assets and
  language packs are unchanged.

## 1.7.164 - 2026-09-28

### Personal-bookmark write pipeline and security-guard verification

- Accepted the complete 1.7.163 evidence: all six GitHub jobs passed; the server ran PHPCS and PHP lint on 131
  files, Grunt on Moodle 5.0 and 5.3, 291 PHPUnit tests with 2653 assertions on both installations, and both strict
  validators with 10 passes, no warnings and no failures.
- Rechecked the independent security report against the released source. Its two low-severity direct-access findings
  remain closed: `locallib.php` and `db/repairlib.php` both require `MOODLE_INTERNAL`, while the release-hygiene test
  requires both guards and their line-scoped PHPCS exceptions and rejects broad `phpcs:disable` suppression.
- Preserved the public `mod_videotrack_save_bookmark` service while splitting label normalisation, timestamp
  clamping, watched-position evidence, the cross-session burst limit, persistence and event emission into named
  private stages. Added regression coverage for media bounds, complete guard order and the ten-bookmarks-per-ten-
  seconds limit shared across browser sessions.
- Updated the current English and Italian runtime, bookmark, static-analysis and callable documentation. This targets
  the sole PHPMD `ExcessiveMethodLength` finding assigned to `save_bookmark::execute()`; schema, service signature,
  stored record shape, AMD assets, language packs, capabilities, privacy, tracking and completion are unchanged.

## 1.7.163 - 2026-09-27

### Unified private type contracts after the 1.7.162 matrix

- Corrected the sole failed job in the 1.7.162 matrix. Moodle 5.0/PHP 8.2/MariaDB reported eight blocking PHPCS
  errors for local inline `@var` blocks; the other five jobs passed, Moodle PHPDoc Checker was clean, all six
  validators, PHPUnit suites, Behat suites and Grunt builds completed, PHPStan and Psalm reported no errors, and
  PHPMD remained at 122 reviewed findings.
- Replaced the conflicting dual-layer annotations with one canonical private contract. Moodle DML activity and
  inserted-row values are now accepted and returned as native `stdClass`; the persistence helper receives the
  course-module id it actually stores instead of the complete `cm_info` object; validated scalar values are cast at
  their storage boundary. No suppression, generated baseline or analysis-scope reduction was added.
- Updated the English and Italian type-contract guidance, callable line inventory and every current-tree release
  marker. Public services, validation and security order, database schema and stored values, capabilities,
  completion, player adapters, AMD assets and language packs are unchanged.

## 1.7.162 - 2026-09-27

### Moodle-native PHPDoc and analyser type refinement

- Corrected the sole failed job in the first 1.7.161 matrix. Moodle Code Checker rejected 14 analyser-specific
  `@phpstan-param` and `@psalm-param` tags, while Moodle PHPDoc Checker still rejected the shaped-array parameter of
  `insert_note_record()`. The other five jobs passed; all six validators, PHPUnit suites, Behat suites and Grunt
  builds completed, PHPStan and Psalm reported no errors, and PHPMD remained at 122 reviewed findings.
- Kept canonical method DocBlocks limited to Moodle-supported tags whose types match the native signatures. Concrete
  `stdClass`, `cm_info`, `context_module` and validated-array shapes now use local `@var` annotations, a convention
  already accepted elsewhere in the plugin by Moodle PHPCS and understood by PHPStan and Psalm.
- Corrected the English and Italian static-analysis guidance and updated every current-tree release and callable
  marker. Runtime logic, service contracts, database schema, stored data, validation and security order,
  capabilities, completion, player adapters, AMD assets and language packs are unchanged.

## 1.7.161 - 2026-09-27

### Static-contract correction after the 1.7.160 matrix

- Accepted the functional and complexity evidence from the first 1.7.160 matrix: all six jobs completed, strict
  validation passed on Moodle 5.0–5.3 with MariaDB/PostgreSQL, PHPUnit passed 291 tests with 2653 assertions,
  Behat passed 24 scenarios and 357 steps, PHPStan and Psalm reported no errors, and PHPMD fell from 125 to 122
  reviewed findings. `save_note.php` has no remaining PHPMD finding.
- Corrected the five new helper DocBlocks whose framework-specific parameter types were narrower than their native
  `object` signatures. Canonical `@param` tags now match the runtime contract, while `@phpstan-param` and
  `@psalm-param` retain the precise `stdClass`, `cm_info` and `context_module` types used by the analysers. This
  targets the five PHPDoc errors and the matching five-item Psalm advisory increase revealed by the full artifacts.
- Documented the dual-layer annotation convention and updated the current English and Italian release, callable and
  static-analysis documentation. Runtime logic, public services, database schema, stored data, security checks,
  capabilities, completion, player adapters, AMD assets and language packs are unchanged.

## 1.7.160 - 2026-09-26

### Personal-note write pipeline decomposition

- Preserved the public `mod_videotrack_save_note` service contract while splitting its implementation into named
  stages for note-text normalisation, timestamp clamping, watched-position evidence, the global burst limit,
  persistence and non-fatal event/truncation warnings. Validation, sesskey, learner scope, feature gating and every
  domain guard still run before the database insert.
- Added behavioural coverage for timestamp clamping and source contracts that protect the complete guard order and
  ensure the five-notes-per-ten-seconds limit cannot be bypassed by opening multiple playback sessions.
- Updated the current English and Italian runtime, security, static-analysis, file and callable documentation. The
  refactoring targets the three PHPMD findings previously assigned to `save_note::execute()`; the candidate CI
  report remains authoritative for the resulting count.
- Database schema, stored record shape, Web Service parameters and response, capabilities, privacy behaviour,
  completion, player adapters, AMD assets and language packs are unchanged.

## 1.7.159 - 2026-09-26

### Renderer-independent integrity notification contract

- Replaced the PHPUnit assertion that expected the web-renderer CSS class `alert-warning`. Moodle's CLI renderer,
  used by PHPUnit on every matrix job, serialises notifications as `!! message !!` and intentionally omits Bootstrap
  markup. The behavioural test continues to verify the localised control-only message and the absence of an event
  table; the controller source contract now verifies independently that the renderer is invoked with severity
  `warning`.
- Accepted the completed evidence from the 1.7.158 matrix outside that single test assertion: installation and
  strict validation passed on Moodle 5.0–5.3 with MariaDB/PostgreSQL, Behat passed 24 scenarios and 357 steps,
  PHPStan and Psalm reported no errors, and PHPMD fell from 128 to 125 reviewed findings exactly as intended.
- Runtime code, database schema, stored data, integrity event collection, privacy thresholds, service signatures,
  capabilities, completion, player adapters, AMD assets and language packs are unchanged.

## 1.7.158 - 2026-09-26

### Explicit integrity-report presentation states

- Replaced the two boolean behaviour switches of `report_view::integrity_summary()` with explicit enabled,
  disabled and focus-controls-without-recording entry points. The Analytics controller now selects the state before
  rendering; messages, notification severity, event counts, privacy suppression and accessible section markup remain
  unchanged.
- Isolated the common integrity introduction, unavailable-state notification and accessible section wrapper in
  private presentation helpers. Added PHPUnit coverage for all three public states, including the enabled privacy
  table and the warning emitted when controls run while recording is disabled.
- Updated the current English and Italian integrity, static-analysis and callable documentation. This refactoring
  targets the two `BooleanArgumentFlag` findings and the `CyclomaticComplexity` finding assigned to the previous
  composite renderer; CI remains the authoritative measurement.
- Database schema, stored data, event collection, privacy thresholds, service signatures, capabilities, completion,
  player adapters, AMD assets and language packs are unchanged.

## 1.7.157 - 2026-09-26

### Security re-audit and focused helper decomposition

- Repeated the source-level review of every finding in the independent security report against the stable
  `1.7.156` tree. The reported SQL locations use fixed/internal clauses with Moodle DML parameter binding; browser
  mutations enforce POST/sesskey at their request or shared external-service boundary; Moodle-managed lifecycle,
  upgrade, backup and privacy callbacks must not add browser-session checks; reported output uses Moodle rendering
  and escaping APIs. File serving, Privacy API deletion/retention, all nine AJAX services, dynamic table/select
  sources and browser DOM sinks were also rechecked. No additional vulnerability or justified runtime security
  change was found.
- Split retention-setting persistence into previous-value, confirmation and post-save transition helpers, preserving
  explicit unlimited-retention confirmation and its configuration audit entry.
- Split playback-rate handling into parsing, effective-cap, cap-filter and mandatory-normal-speed stages; split
  TinyMCE emoji file loading from source parsing; and compose the reaction picker from focused header, tab and body
  renderers. Output, fallback values, caps and accessibility markup remain unchanged.
- Added PHPUnit contracts for confirmed/finite retention transitions, playback helper stages, emoji filtering and
  accessible picker fragments. Updated the current English and Italian architecture, media, privacy and callable
  documentation. The refactoring targets six PHPMD findings; CI remains the authoritative measurement.
- Database schema, stored data, service signatures, capabilities, tracking, completion, player adapters, AMD assets
  and language packs are unchanged.

## 1.7.156 - 2026-09-25

### Scoped defence-in-depth guard exceptions

- Retained the deliberate `MOODLE_INTERNAL` guards in `locallib.php` and `db/repairlib.php` as additional
  direct-access checks, while limiting the canonical
  `moodle.Files.MoodleInternal.MoodleInternalNotNeeded` exception to each individual guard line.
- Strengthened the release-hygiene contract so both guards and both scoped exceptions are required and a broad
  `phpcs:disable` for this sniff is rejected.
- Accepted the functional evidence from the first 1.7.155 matrix: installation and strict validation completed on
  Moodle 5.0–5.3 with MariaDB/PostgreSQL, PHPUnit passed 283 tests with 2585 assertions, Behat passed 24 scenarios
  and 357 steps, Grunt completed, and PHPStan/Psalm reported no errors. The two guard warnings were the only newly
  introduced canonical-PHPCS findings and are the target of this corrective release.
- Updated the current English and Italian security documentation and release markers. Runtime behaviour, database
  schema, stored data, service signatures, permissions, privacy behaviour, tracking, player adapters, AMD assets and
  language packs are unchanged.

## 1.7.155 - 2026-09-23

### Security boundary audit and external-media identity normalisation

- Added the standard `MOODLE_INTERNAL` direct-access guard to both shared procedural include files and a release
  hygiene regression contract covering them. The canonical Moodle sniff does not require guards for side-effect-free
  definition files, so its exception is documented and limited to each guard line while retaining the additional
  defence-in-depth check; the regression contract also rejects a file-wide sniff disable. Audited the
  scanner-reported SQL, CSRF and output-encoding locations:
  SQL uses bound Moodle DML parameters, browser writes enforce the common AJAX sesskey boundary, lifecycle/upgrade/
  backup/privacy mutations are core-orchestrated callbacks, and `html_writer` output is already escaped. No unsafe
  scanner proposal was applied to those framework-managed paths.
- Updated the English and Italian trust-boundary documentation so future maintainers and automated agents can
  distinguish direct request controls from Moodle-managed callbacks, and generated markup from untrusted content.

- Split external-media URL identity normalisation into focused private authority, path and query helpers. The public
  contract still trims input, requires a host, defaults a missing scheme to HTTPS, lowercases scheme/host, removes
  default ports, preserves non-default ports, collapses repeated path separators, ignores fragments and sorts query
  keys using RFC 3986 encoding.
- Extended PHPUnit coverage for implicit HTTPS URLs, default and non-default ports, empty paths, repeated separators,
  query ordering and missing hosts. Updated the current English and Italian Analytics documentation and callable
  inventories. This refactoring targets two PHPMD complexity findings; CI remains the authoritative measurement.
  Database schema, stored data, public APIs, services, permissions, tracking, player adapters, AMD assets and language
  packs are unchanged.

## 1.7.154 - 2026-09-23

### PHPCS control-structure conformance

- Reflowed the multiline timestamp-parser condition to the PSR-12 layout required by Moodle CodeSniffer. The
  expression, regular expression and parser behaviour are unchanged.
- The preceding CI run confirmed 282 PHPUnit tests with 2577 assertions, 24 Behat scenarios with 357 steps,
  zero PHPStan/Psalm errors and the intended PHPMD reduction from 140 to 135 findings. Database schema, stored data,
  services, permissions, tracking, player adapters, AMD assets, language packs and public APIs are unchanged.

## 1.7.153 - 2026-09-23

### Normalised provider URL and timestamp parsing

- Centralised absolute HTTPS media-URL parsing before the YouTube and Vimeo host/path policies. The shared
  normaliser rejects empty, malformed, non-HTTPS and line-broken input; returns a lowercase host without a trailing
  dot; collapses repeated path separators; and always exposes string path/query values.
- Isolated YouTube identifier validation so malformed array-shaped query values are rejected instead of reaching
  the provider parser. Existing supported short, watch, embed, shorts, live, Vimeo channel/group/showcase and
  private-hash paths retain their contracts.
- Replaced branch-heavy colon timestamp parsing with one anchored two/three-component grammar followed by explicit
  minute/second bounds. Numeric seconds, whitespace trimming, negative-number clamping and report-filter
  restrictions remain unchanged.
- Extended PHPUnit coverage for case/trailing-dot provider hosts, array-shaped YouTube query parameters,
  single-digit timestamp components and malformed component counts. Updated current English and Italian provider
  documentation and callable inventories. This refactoring targets five PHPMD complexity findings; CI remains the
  authoritative measurement. Database schema, stored data, services, permissions, tracking, player adapters, AMD
  assets and language packs are unchanged.

## 1.7.152 - 2026-09-23

### Decomposed autonomous form validation

- Split scalar activity-form validation into focused private policies for completion percentage, bounded integer
  fields, reaction-rule dependencies and optional preset JSON. Error keys, ordering, boundaries and language strings
  remain unchanged.
- Split custom-completion detection into explicit percentage, reaction and acknowledgement predicates. Suffixed
  Moodle completion fields retain their unsuffixed fallback, and disabled feature families cannot activate stale
  rules.
- Extended PHPUnit coverage for fallback percentage input and disabled reaction/acknowledgement gates. Updated the
  current English and Italian architecture documentation and callable inventories. This refactoring targets the
  three PHPMD complexity findings assigned to `form_validation`; CI remains the authoritative measurement.
  Database schema, stored data, public APIs, services, permissions, player adapters, AMD assets and language packs
  are unchanged.

## 1.7.151 - 2026-09-23

### Decomposed completion-condition descriptions

- Isolated reaction-based completion descriptions from the public composite-description assembler. The public
  contract, display order, AND/OR label, required-reaction ordering and Moodle context formatting remain unchanged.
- Added a behavioural PHPUnit contract covering percentage, minimum reactions, individually required reactions,
  all reaction types and OR composition in one deterministic activity fixture.
- Updated the current English and Italian completion documentation and callable inventories. This refactoring is
  designed to remove the `CyclomaticComplexity` and `NPathComplexity` findings previously attributed to
  `completion_config::active_condition_descriptions()`; the CI PHPMD report remains the authoritative measurement.
  Database schema, stored data, services, permissions, privacy behaviour, player adapters, AMD assets and language
  packs are unchanged.

## 1.7.150 - 2026-09-22

### Complete release markers for database ER artefacts

- Aligned the Mermaid source and accessible SVG database diagrams with the release marker already updated in the
  Markdown ER reference. This restores the release-hygiene contract across all three representations.
- Retained the `1.7.149` code and static-analysis result: every functional gate except the release-marker PHPUnit
  assertion completed successfully, PHPStan and Psalm report zero errors, and PHPMD records 145 advisory findings
  including five `BooleanArgumentFlag` findings. Runtime code, database schema, stored data, services, permissions,
  player adapters, AMD assets and language packs are unchanged.

## 1.7.149 - 2026-09-22

### Explicit Analytics export and course-percentage renderers

- Replaced the optional event-summary flag on Analytics export headings with separate standard and
  event-summary entry points. Both paths retain the same privacy-safe column order and acknowledgement behaviour.
- Replaced the course-dashboard percentage helper's optional bar flag with separate plain-percentage and
  percentage-with-bar renderers. Average coverage keeps its accessible SVG bar, while median coverage remains
  text-only.
- Updated PHPUnit contracts, callable inventories and current technical documentation. Database schema, stored
  data, service signatures, permissions, privacy rules, player adapters and AMD assets are unchanged.

## 1.7.148 - 2026-09-22

### Explicit canonical and legacy timed-text lookups

- Removed the optional legacy-fallback flags from the transcript and chapter lookup APIs. The standard methods now
  read only the dedicated `transcripts` and `chapters` File API areas, while explicitly named fallback methods
  preserve migrated activities that still use the historical `subtitles` area.
- Updated `view.php` to select the explicit lookup contract only when the existing uploaded-caption source is
  available. Dedicated transcript and chapter files retain precedence over the legacy subtitle file.
- Added File API PHPUnit coverage for canonical isolation, legacy fallback and canonical precedence. Database
  schema, stored files, service signatures, permissions, player adapters and AMD assets are unchanged.

## 1.7.147 - 2026-09-21

### Explicit reaction scopes and stable record whitelisting

- Replaced the optional include-deleted flag on `videotrack_get_reactions()` with two explicit contracts: the
  existing function now returns active definitions only, while `videotrack_get_all_reactions()` returns active and
  soft-deleted definitions for lifecycle operations that must preserve historical references.
- Removed the unused cache-reset argument and dead branch from `videotrack_whitelist_record()`. All distributed
  callers use the request-local table-column cache, while record filtering and restore behaviour remain unchanged.
- Added PHPUnit coverage for active/all reaction scopes and for exclusion of form-only fields from database records.
  Database schema, stored data, services, permissions, player code, AMD assets and analyser configuration are
  unchanged.

## 1.7.146 - 2026-09-21

### Current documentation and reaction-icon API

- Aligned the English and Italian documentation audit and static-analysis guides with the current source tree.
  Technical guides now describe the active contracts and configuration; release-by-release diagnostics remain in
  the changelog and in the documentation bundled with the corresponding tags.
- Removed the unused boolean presentation argument from `videotrack_render_reaction_icon()`. Every production caller
  requested the visible label, so the helper now guarantees the same labelled output directly and the dead
  icon-only branch is gone.
- Added PHPUnit coverage for the icon wrapper, visible label element and label text. Database schema, persisted
  values, services, permissions, privacy behaviour, player code and AMD assets are unchanged.

## 1.7.145 - 2026-09-20

### PHPMD method-count correction

- Removed the additional private date-boundary helper introduced by 1.7.144. The two explicit public entry points
  now validate their ISO date directly and still produce the same user-timezone boundaries at `00:00:00` and
  `23:59:59`.
- Preserved the 1.7.144 removal of the CSV delimiter and report-date boolean flags without adding another method to
  the already broad report-support class. Database schema, persisted settings, report parameters and output remain
  unchanged.
- The complete 1.7.144 matrix passed every functional and blocking static gate, but PHPMD measured 153 findings:
  the two intended `BooleanArgumentFlag` findings disappeared while the extra helper introduced one
  `TooManyMethods` finding. This release removes that new finding and targets the intended 152-result baseline.

## 1.7.144 - 2026-09-18

### Explicit delimiter and date-boundary APIs

- Replaced the CSV delimiter option flag with separate site-level and activity-level helpers. The activity helper
  adds the existing inherit choice explicitly, while the stored symbolic values and their order remain unchanged.
- Replaced the report date helper's end-of-day flag with distinct start-of-day and end-of-day entry points backed
  by one validated ISO-date conversion routine. The report filter still uses `00:00:00` and `23:59:59` boundaries
  in the user's timezone.
- Added PHPUnit coverage for both delimiter scopes and both date boundaries. No database schema, service signature,
  player, AMD module or analyser rule changed.
- Accepted the complete 1.7.143 baseline: release and `main` matrices passed with zero PHPStan, Psalm and Moodle
  PHPCS errors and 154 reviewed PHPMD findings; its tagged ZIP then passed server PHPCS, PHP lint, Grunt, PHPUnit
  and strict validation on Moodle 5.0 and 5.3. This release targets two `BooleanArgumentFlag` findings.

## 1.7.143 - 2026-09-13

### PHPMD unused-local cleanup

- Removed four unused Moodle database imports from the segment external service, privacy context discovery,
  grade retrieval and form validation. Each owning routine already used a service or API that encapsulates its own
  database access; no query, transaction or public signature changed.
- Replaced three key/value loops whose values were unused with key-only iteration in reaction cleanup and CSV field
  processing. Ordering, key comparison and generated form element names remain unchanged.
- Accepted the complete 1.7.142 baseline: release and `main` matrices passed with zero PHPStan, Psalm and Moodle
  PHPCS errors; the tagged ZIP then passed server PHPCS, PHP lint, Grunt, PHPUnit and strict validation on Moodle 5.0
  and 5.3. PHPMD reported 161 reviewed advisory findings, seven of which are targeted by this release.

## 1.7.142 - 2026-09-13

### PHPStan Moodle entry-point global contracts

- Restored the 20 typed declarations for the `$CFG`, `$DB`, `$OUTPUT`, `$PAGE` and `$USER` objects created by
  Moodle's `config.php` in the five directly executed entry points. These declarations model the actual runtime
  environment for PHPStan and do not assign, replace or mutate any global object.
- Scoped the Moodle PHPCS `InlineComment.DocBlock` exception to those five declaration blocks. The exception covers
  only the analyser contracts: every other Moodle commenting rule remains enabled and no PHPStan finding is ignored.
- Accepted the complete 1.7.141 matrix as a diagnostic iteration: the functional gates in all six jobs, Moodle PHPCS
  and Psalm passed, but removing the declarations caused PHPStan to report 202 `variable.undefined` findings
  identically on Moodle 5.0 and 5.3. PHPMD remained at 161 reviewed advisory findings.

## 1.7.141 - 2026-09-13

### Psalm database global contract and Moodle PHPCS compatibility

- Removed the 20 standalone `@var` annotations added to five entry points in 1.7.140 because Moodle PHPCS correctly
  treats unattached one-line DocBlocks as invalid inline documentation.
- Declared Moodle's bootstrap-provided `$DB` object once in Psalm's typed global contract. This models the real
  `config.php` environment for the four remaining `UndefinedGlobalVariable` findings without changing runtime code,
  suppressing an issue or excluding a file.
- Reformatted the typed CSV cluster-flush closure with one parameter per line, as required by the Moodle standard.
- The 1.7.140 matrix confirmed that the previous 18 `InvalidGlobal` and two `NoValue` findings were eliminated:
  PHPStan remained at zero and Psalm fell from 20 to four on both analysed Moodle branches. All functional gates
  passed; only Moodle PHPCS blocked the static Moodle 5.0/MariaDB job. PHPMD remained at 161 reviewed findings.

## 1.7.140 - 2026-09-13

### Psalm global-scope and CSV closure cleanup

- Replaced nine analysis-hostile top-level `$CFG` imports in autoloaded external classes with deterministic
  plugin-relative `require_once` paths. Runtime still loads the same `lib.php` file without depending on the scope
  used by Moodle's class loader.
- Removed redundant top-level `global` declarations from the five directly executed report/activity entry points,
  and moved four conditional `$DB` declarations to the beginning of their owning function or method. These changes
  preserve Moodle's global objects while satisfying PHP's normal scope model.
- Refactored the custom CSV cluster-flush closure to receive its user id and event buffer as typed arguments instead
  of capturing their initial empty values by reference. Buffer reset remains explicit at each user boundary.
- Accepted the complete 1.7.139 baseline: release and `main` matrices passed with zero PHPStan findings, 20 Psalm
  findings and 161 reviewed PHPMD findings; the tagged ZIP then passed server PHPCS, PHP lint, Grunt, PHPUnit and
  strict validation on Moodle 5.0 and 5.3.

## 1.7.139 - 2026-09-13

### Psalm XMLDB legacy return contract

- Added a minimal Psalm-only `xmlddb_field` declaration extending the real Moodle `xmldb_field` class. The name
  reproduces the one-character typo in the upstream `xmldb_table::add_field()` return DocBlock without changing
  Moodle, VideoTrack's historical upgrade code or runtime class loading.
- Targeted the single remaining `UndefinedDocblockClass` finding emitted at the first legacy `add_field()` call in
  `db/upgrade.php`; the method actually creates and returns an `xmldb_field`, and VideoTrack does not consume that
  return value.
- Accepted the complete 1.7.138 baseline: both release and `main` matrices passed with zero PHPStan findings, 21
  Psalm findings and 161 reviewed PHPMD findings. The tagged ZIP then passed server PHPCS, PHP lint, Grunt, PHPUnit
  and strict validation on Moodle 5.0 and 5.3.

## 1.7.138 - 2026-09-12

### Canonical Moodle context level API

- Replaced the six remaining namespaced `CONTEXT_MODULE` references with Moodle's public
  `\core\context\module::LEVEL` constant, which exposes the same framework-owned numeric value through an
  autoloadable class symbol supported since Moodle 4.2.
- Removed the ineffective global and namespaced constant declarations introduced in the Psalm-only stub by
  releases 1.7.136 and 1.7.137; the existing legacy class contracts remain unchanged.
- Accepted the complete 1.7.137 matrix: all functional gates passed and PHPStan remained at zero, but Psalm remained
  at 27 identical findings on Moodle 5.0 and 5.3 because all six `UndefinedConstant` findings survived both stub
  declaration forms.

## 1.7.137 - 2026-09-12

### Psalm namespaced Moodle context contract

- Replaced the ineffective global `CONTEXT_MODULE` stub declaration from 1.7.136 with analysis-only declarations in
  the two namespaces where VideoTrack resolves the Moodle constant: `mod_videotrack\local` and
  `mod_videotrack\privacy`.
- Preserved the runtime fallback to Moodle's global `CONTEXT_MODULE = 70`; production files, context selection,
  privacy behaviour and the analyser scope remain unchanged.
- Accepted the complete 1.7.136 matrix: all functional gates passed, PHPStan remained at zero, but Psalm remained at
  27 identical findings on Moodle 5.0 and 5.3 because all six `UndefinedConstant` findings survived the global stub.

## 1.7.136 - 2026-09-12

### Psalm Moodle context constant contract

- Declared `CONTEXT_MODULE = 70` statically in the existing Psalm-only Moodle stub. Moodle defines the same stable
  value dynamically in `lib/accesslib.php`; Psalm does not index that runtime `define()` through the bootstrap even
  when `allConstantsGlobal` is enabled.
- Targeted all six remaining `UndefinedConstant` findings in `analytics_scope` and the privacy provider without
  changing production code, context selection, privacy behaviour or the analyser scope.
- Accepted the complete 1.7.135 result: PHPStan remained at zero and Psalm decreased from 56 to 27 identical
  findings on Moodle 5.0 and 5.3; PHPMD remained at 161 and all GitHub and server gates passed.

## 1.7.135 - 2026-09-12

### Namespaced PHPDoc type resolution

- Qualified the global `\stdClass` and `\cm_info` names in twelve `tracker` PHPDoc entries. Their native method
  signatures were already fully qualified; aligning the documentation prevents Psalm from resolving those names
  incorrectly inside the `mod_videotrack\local` namespace.
- Targeted 29 of the 30 `UndefinedDocblockClass` findings measured on both Moodle 5.0 and 5.3: thirteen direct
  PHPDoc findings and sixteen propagated property-access findings in `save_segment.php`. No executable statement,
  signature or runtime behaviour changes.
- Left Moodle's `xmldb_table::add_field()` `xmlddb_field` return-type typo unsuppressed and documented as an
  external finding. Accepted the complete 1.7.134 baseline: PHPStan reported zero findings, Psalm 56 and the
  reviewed PHPMD ruleset 161; all GitHub and server gates passed.

## 1.7.134 - 2026-09-12

### Psalm Moodle 5.3 admin alias compatibility

- Replaced the Psalm global types based on Moodle's legacy `admin_root` and `admin_settingpage` names with two
  minimal analysis-only contracts declared in the existing stub. They expose only `$ADMIN->fulltree` and
  `$settings->add()`, the members used by the plugin settings file.
- Rejected the Moodle 5.3 Psalm crash from the 1.7.133 matrix as a baseline. Psalm 6.16.1 completed on Moodle 5.0
  with 56 advisory findings, but Moodle 5.3's runtime `admin_root` alias had no Psalm class storage. Installation,
  strict validation, PHPUnit, Behat, Grunt, PHPCS, PHPStan and PHPMD completed successfully in all applicable jobs.
- Kept the three framework globals declared explicitly without using `mixed`, modifying production code or
  broadening any suppression. PHPStan remains at zero findings with unmatched-ignore reporting enabled.

## 1.7.133 - 2026-09-12

### Moodle loader-global analysis contract

- Removed the three loader-contract `@var` annotations rejected by Moodle PHPCS in `settings.php` and
  `version.php`. Psalm now declares `$ADMIN`, `$settings` and `$plugin` through its native typed `globals`
  configuration; PHPStan uses two path-specific `variable.undefined` rules limited to those framework-injected
  names and retains unmatched-ignore reporting.
- Accepted the 1.7.132 static-analysis result: PHPStan reached zero findings and Psalm decreased from 136 to 57 on
  both Moodle 5.0 and 5.3. PHPUnit, Behat, Grunt, installation and strict validation passed across the six jobs;
  only the three PHPCS formatting errors blocked the Moodle 5.0/MariaDB job.
- Kept all runtime behaviour, analysis scopes and the remaining seventeen accepted loader annotations unchanged.
  No executable PHP, AMD, database or API file is modified.

## 1.7.132 - 2026-09-12

### Moodle-injected global type contracts

- Added narrow `@var` declarations for the Moodle globals and loader-provided containers used by ten production
  entry-point, CLI, settings, version and backup/restore files. The declarations document the existing framework
  contract without assigning values, changing execution order or adding analyser suppressions.
- Targeted all 137 remaining PHPStan `variable.undefined` findings and the corresponding 78 Psalm
  `UndefinedGlobalVariable` findings measured identically on Moodle 5.0 and 5.3.
- Accepted the complete 1.7.131 result: all GitHub and server gates passed; PHPStan reported 137 findings, Psalm
  136 findings and the reviewed PHPMD ruleset 161 findings. Browser verification remains explicitly deferred.

## 1.7.131 - 2026-09-12

### Psalm PHP 8.2 override policy

- Disabled Psalm's optional `ensureOverrideAttribute` policy explicitly. VideoTrack supports Moodle 5.0 on PHP
  8.2, while the native `#[\Override]` attribute is available only from PHP 8.3; adding it to production methods
  would therefore break the supported minimum runtime.
- Kept inheritance analysis active: only the attribute-presence style check is disabled, with no generated
  baseline, issue suppression or reduction of the production scan.
- Accepted the 1.7.130 remediation result: PHPStan decreased from 366 to 137 findings and Psalm from 468 to 240 on
  both Moodle 5.0 and 5.3; PHPMD remained at 161 reviewed findings. GitHub and server validation gates passed.

## 1.7.130 - 2026-09-11

### Static-analysis Moodle API graph

- Extended the shared PHPStan/Psalm bootstrap with Moodle's upgrade, CLI, group and Forum external API files used
  by the production scope. This exposes the real legacy function and class declarations without runtime changes,
  generated baselines, global suppressions or reduced analysis scope.
- Accepted the complete 1.7.129 cross-version remediation baseline: PHPStan completed with 366 findings and Psalm
  with 468 findings on both Moodle 5.0 and 5.3; PHPMD completed with 161 reviewed findings. All six GitHub jobs and
  the Moodle 5.0/5.3 server validation, PHPCS, PHP lint, Grunt and PHPUnit checks passed.
- Recorded browser verification as deferred rather than executed; the maintainer explicitly accepted advancement
  to static-analysis remediation without that optional manual check.

## 1.7.129 - 2026-09-11

### Psalm Moodle 5.0 legacy alias declaration

- Replaced the executable `class_alias()` call in the Psalm stub with a static global `renderable` interface
  declaration extending `core\output\renderable`. Psalm indexes declarations in stub files but does not execute
  alias calls, which is why the 1.7.128 Moodle 5.0 run repeated the internal storage exception.
- Kept the complete production analysis scope and all runtime code unchanged. In the 1.7.128 six-job matrix,
  installation, strict validation, PHPUnit, Behat and Grunt passed everywhere; PHPStan completed with 366 advisory
  findings on Moodle 5.0 and 5.3, and Psalm completed with 468 advisory findings on Moodle 5.3.

## 1.7.128 - 2026-09-10

### Psalm Moodle 5.0 compatibility

- Added a Psalm-only stub for Moodle 5.0's runtime `renderable` compatibility alias, preventing Psalm 6.16.1 from
  aborting because no class storage was registered for the legacy global name.
- Kept the complete production analysis scope unchanged: PHPStan completed with 366 advisory findings on both
  Moodle 5.0 and 5.3, while Psalm completed with 468 advisory findings on Moodle 5.3.
- Rejected the Moodle 5.0 Psalm crash from the 1.7.127 run as a baseline; all runtime, quality and build gates in
  the six-job matrix had otherwise completed successfully.

## 1.7.127 - 2026-09-10

### Static-analysis bootstrap

- Loaded Moodle's canonical backup and restore include graphs before the Moodle 2 step libraries, ensuring their
  `backup_execution_step` and `restore_execution_step` parent classes exist on both classic and `public/` layouts.
- Rejected the 1.7.126 PHPStan and Psalm startup failures as baselines; all six runtime matrix jobs, PHPCS, PHPUnit,
  Behat, Grunt AMD and the strict installation validator had otherwise completed successfully.

## 1.7.126 - 2026-09-10

### Static-analysis bootstrap

- Loaded the stable Moodle admin, form and backup/restore parent APIs explicitly so PHPStan and Psalm can resolve
  the legacy class graph consistently on Moodle 5.0 and 5.3.
- Documented the narrowly scoped Moodle PHPCS exception required by the standalone pre-bootstrap code instead of
  excluding the analyser tooling tree from the canonical coding-style gate.

### Continuous integration

- Accepted Psalm exit 2 as the documented successful-analysis-with-findings result while retaining every other
  non-zero exit as a blocking tool/configuration failure.
- Prevented PHPStan internal and incomplete-analysis reports from being misclassified as ordinary advisory code
  findings merely because they also contain a final error count.
- Recorded the rejected 1.7.125 Moodle 5.0 analyser output and the Moodle 5.3 Psalm exit-classification defect;
  neither failed run is treated as an accepted remediation baseline.

## 1.7.125 - 2026-09-05

### Static analysis

- Added versioned, Moodle-aware PHPStan 2.2 and Psalm 6 configurations limited to production VideoTrack code.
- Added a shared CLI bootstrap that loads the disposable Moodle installation before either analyser resolves core
  symbols, avoiding the invalid standalone results previously dominated by missing Moodle classes and functions.
- Added a reviewed PHPMD runtime ruleset that keeps complexity, design, clean-code and unused-code findings while
  excluding Moodle naming noise and non-production trees.
- Added pinned analyser tooling and advisory PHPStan/Psalm jobs to the Moodle 5.0 and 5.3 MariaDB CI entries. Their
  first valid reports establish the remediation baseline; they do not silently become release claims.
- Distinguished PHPMD findings (exit 2, currently advisory) from PHPMD execution/configuration failures, which now
  fail CI, and retained all analyser outputs with the existing job artefacts.

### Documentation

- Documented configuration ownership, analyser scope, progressive server commands, evidence interpretation and the
  staged path from a valid baseline to blocking gates in both English and Italian.

## 1.7.124 - 2026-09-05

### Continuous integration

- Replaced the recursive plugin locator with deterministic checks of Moodle's supported `public/mod/videotrack`
  and classic `mod/videotrack` locations.
- Rejected generated `.types` AMD mirrors explicitly and reused one validated path contract for ordinary-site
  installation and the strict VideoTrack validator.
- Added `paths.txt` to retained CI evidence so the selected Moodle root, plugin root and installer remain auditable.

### Documentation

- Recorded the 1.7.123 server and GitHub evidence, the Moodle 5.3 locator failure and the corrected CI contract in
  both documentation trees.

## 1.7.123 - 2026-09-04

### Fixed

- Added the explicit parameter and return contract required by Moodle PHPDoc Checker to the inherited test
  generator method, without narrowing its runtime signature.
- Replaced the two affected AMD builds and source maps with the exact output produced by Moodle 5.0 Grunt. The
  regenerated maps now contain real mappings and embed source content identical to the distributed AMD sources.
- Extended the read-only installation validator so an empty source-map `mappings` payload is a release failure;
  source embedding alone can no longer make a placeholder map appear valid.

### Continuous integration

- Made the ordinary-site database bootstrap locate the installed VideoTrack directory and Moodle CLI installer
  independently, covering both the classic Moodle root and the Moodle 5.1+ `public/` layout.
- Ensured locator failures are retained in `site-install.txt` and `videotrack-validate.txt` instead of failing before
  useful evidence is written.
- Removed the misleading repository `git diff` check after `moodle-plugin-ci grunt`; the command already compares
  regenerated artifacts with the installed plugin backup and restores that working copy after the check.

### Quality and documentation

- Recorded the 1.7.122 server analyzer baseline: `moodle-extra` is clean, while the fallback PHPStan/Psalm setups do
  not resolve the Moodle environment and the generic PHPMD ruleset is not yet a valid blocking plugin policy.
- Updated the English and Italian release, build and CI documentation for the corrected gates.

## 1.7.122 - 2026-09-04

### Fixed

- Completed the PHPDoc contracts for reaction loading and course reset, and restored an inherited-method
  documentation block accepted by Moodle PHPCS without narrowing the parent generator signature.
- Replaced rendered Bootstrap 4 `sr-only` classes with the Moodle 5 / Bootstrap 5 `visually-hidden` equivalents.
  Player status live regions are now present in the initial markup, so the unchanged AMD fallback never injects a
  deprecated class into normal activity views.
- Relaxed the release-inventory assertion to verify the release marker rather than one incidental English phrase.

### Continuous integration

- Limited the Grunt command to its declared AMD responsibility and made post-build AMD drift a blocking failure.
- Added installation of the ordinary Moodle database before running the VideoTrack installation validator; PHPUnit
  and Behat databases remain isolated through their existing prefixes.
- Added `site-install.txt` to each job's retained evidence through the existing report-directory upload.

### Documentation

- Updated both documentation trees and CI instructions for the corrected bootstrap, AMD gate and current release.

## 1.7.121 - 2026-09-04

### Continuous integration

- Added a repository-native GitHub Actions workflow based on the current `moodle-plugin-ci` v4 reference model.
- Added six explicit Moodle/PHP/database jobs covering Moodle 5.0–5.3 development, MariaDB and PostgreSQL.
- Made PHP lint, Moodle PHPCS, PHPDoc, plugin validation, savepoints, Mustache, Grunt, the VideoTrack validator,
  PHPUnit and Behat reproducible in disposable runners, with downloadable logs and Behat faildumps.
- Kept PHPMD advisory until a Moodle-aware ruleset is reviewed; PHPStan and Psalm remain excluded until their
  bootstrap/stub configuration resolves Moodle symbols without analysing unrelated core/vendor code.
- Recorded post-Grunt AMD differences as an advisory artifact to support canonical source-map closure.
- Excluded repository-only `.github` automation from Moodle release archives.

### Fixed

- Removed the incompatible local PHPDoc override from the inherited test-generator method, which now uses its
  parent contract and resolves the sole PHPDoc Checker warning left by 1.7.120 without changing the signature.
- Corrected the documented Behat baseline from the preliminary 353-step estimate to the observed 357 steps.

### Documentation

- Added complete English and Italian GitHub Actions CI guides and linked them from the indexes and maintainer gates.
- Recorded the 1.7.120 analyzer results and the distinction between plugin findings and invalid fallback setups.

## 1.7.120 - 2026-09-03

### Fixed

- Hidden learner reaction controls and personal reaction history unless reactions are enabled and at least one
  active definition exists; the same effective state now governs the player configuration and reaction notice.
- Added a form warning and validation error when reactions are enabled without a complete definition.

### Changed

- New activities no longer enable reactions by default.
- The authoritative duration field now exposes a live, accessible `HH:MM:SS` equivalent for automatic and manual
  values.
- Replaced both activity icon formats with the maintainer-supplied native SVG artwork and its 1024-pixel PNG render.

### Quality and documentation

- Added browser/static regressions for empty reaction configuration and all optional learner sections.
- Normalised the 31 reported PHPDoc signatures for the PHPDoc Checker while retaining detailed descriptions.
- Updated the English and Italian guides, release markers and generated inventories for the current tree.

## 1.7.119 - 2026-08-29

### Changed

- Declared 22 stable VideoTrack-to-plugin/core relationships as XMLDB foreign-key metadata and added their exact
  backing indexes through an idempotent upgrade step.
- Kept `videotrack.linkedforumid` and `videotrack_reactev.reactionid` as conditional application references because
  both legitimately use `0` as a sentinel.
- Extended the read-only release validator with foreign-key/index parity, orphan detection, denormalised
  course/course-module consistency and conditional Forum/reaction checks.
- Added a pre-core uninstall hook that removes valid VideoTrack grade items through the Grade API while module
  contexts still exist, with a DML-only fallback for rows that are already orphaned or ambiguous.
- Hardened gradebook repair and CLI validation so a grade item is valid only when it resolves to one canonical
  VideoTrack activity, course and course module.
- Advanced the internal version code to `2026082901` while retaining release `1.7.119`, allowing sites that already
  installed the original `2026082803` build to execute the corrective upgrade.
- Removed the unnecessary `MOODLE_INTERNAL` guard from the side-effect-free uninstall hook definition file, satisfying
  the canonical Moodle coding-standard rule without changing uninstall behaviour.

### Tests and documentation

- Added XMLDB relationship and migration regression tests.
- Added regressions for missing course-module grade contexts and for valid/orphan grade cleanup before core
  module removal.
- Aligned the bilingual database, lifecycle, CLI and ER documentation with the hardened schema.

## 1.7.118 - 2026-08-28

### Changed

- Replaced the VideoTrack brand artwork with the maintainer-selected transparent play-and-analytics icon.
- Regenerated the self-contained SVG activity counterpart from the same canonical PNG; the existing PNG/SVG
  rendering contract and regression test remain unchanged.

### Documentation

- Updated current release markers and both documentation trees for 1.7.118.

## 1.7.117 - 2026-08-28

### Fixed

- Restored the SVG activity-icon contract required by Moodle course formats and Boost. The selected full-colour
  transparent PNG remains available for plugin-management surfaces; a self-contained SVG counterpart renders the
  same artwork inside the coloured course activity container instead of leaving an empty `#0099ad` square.

### Documentation

- Updated both documentation trees, file inventories and ER/release markers for 1.7.117.

## 1.7.116 - 2026-08-28

- Reorganised the Italian and English documentation as a current-version reference for users,
  administrators and developers, removing release-by-release narratives and both `archive/` trees.
- Reworked the root English and Italian README files into complete feature maps with links to the
  authoritative detailed guides, avoiding duplicated implementation detail.
- Replaced the activity icon with the full-colour VideoTrack artwork supplied for this release.
- Clarified the current XMLDB relationship model and recorded the undeclared foreign-key metadata
  as a separate schema-review item; no database or runtime change is included in this release.
- Updated documentation indexes, inventories, ER artefacts, maintenance rules and troubleshooting
  guidance for the exact 1.7.116 tree.

## 1.7.115 - 2026-08-27

- Make the vertical completion layout independent of Moodle's version-specific completion-region nesting by styling the list through VideoTrack's unique grouping marker.
- Strengthen the browser assertion so the marked list must still belong to Moodle's completion-requirements region while accepting both same-node and nested structures used across Moodle 5.0–5.3.
- Preserve completion semantics, item order, accessibility roles, AMD runtime, schema, services, privacy and language packs unchanged.
- Refresh all current-version documentation markers, including the Markdown, Mermaid and accessible SVG database/ER references.

## 1.7.114 - 2026-08-27

- Stack Moodle's grouped completion status items vertically after the VideoTrack AND/OR label is separated from the composite description.
- Preserve the existing list semantics, completion states and configured VideoTrack AND/OR logic; the change is scoped to the grouped activity-header presentation.
- Extend the deterministic browser regression to assert computed flex direction and the real geometry of every completion item.
- Distribute the current database and entity-relationship reference as Markdown, standalone Mermaid and accessible SVG, linked from both documentation indexes.
- Refresh and audit the complete release documentation, inventories and current-version contracts for the 1.7.114 tree, including escaped provider separators in the EN/IT data-inventory tables.

## 1.7.113 - 2026-08-27

- Correct the completion-layout Behat contract after the real Moodle 5.0/5.3 gate exposed two harness-only assumptions.
- Match the canonical English completion string (`Require viewing`) and accept both native `ul`/`ol` lists and ARIA `role=list`, reflecting the two supported Moodle renderings.
- Preserve the 1.7.112 runtime, AMD build, completion logic, schema, services, privacy and language packs unchanged.

## 1.7.112 - 2026-08-27

- Present the composite VideoTrack AND/OR label before Moodle's completion-requirements list when standard grade, pass-grade or view requirements create multiple list items.
- Keep the component VideoTrack conditions in their existing single status item, preserving the one-rule completion contract and its configured AND/OR semantics.
- Restrict the enhancement to the VideoTrack activity page, use exact localised text matching and safe `textContent`, and leave single-item completion displays unchanged.
- Add a browser regression for percentage, reactions, acknowledgement, grade and pass-grade requirements plus a PHPUnit source/build contract.

## 1.7.111 - 2026-08-25

- Correct YouTube duration detection in the activity form by waiting for metadata when the IFrame API initially reports duration zero at `onReady`.
- Start a muted hidden metadata probe only when the immediate duration is unavailable, poll within the existing timeout and destroy the probe as soon as a positive duration is returned.
- Preserve Vimeo and local-file duration detection, learner playback, tracking, schema, services, completion, privacy and language packs unchanged.
- Add a PHPUnit source contract protecting the delayed-metadata path and generated AMD cleanup.

## 1.7.110 - 2026-08-23

- Align the seven non-English language packs with the current completion-policy, player-policy and uploaded-media contracts while preserving all 990 keys and placeholders.
- Remove the obsolete Polish completion reference to the reaction cluster window; the capability now accurately describes required percentage, reaction criteria and AND/OR completion logic.
- Restore omitted operational details for site-level HTML5 controls, autoplay/mute behaviour, captions, transcripts, uploaded-file formats and enrolled-learner delivery.
- Keep runtime PHP, AMD, schema, services, capability definitions, privacy implementation, tracking and completion behaviour unchanged; this release changes user-facing translations and release documentation only.

## 1.7.109 - 2026-08-23

- Correct the installation-blocking XMLDB declaration of `videotrack_state.serverplaybacksessionid`: a `CHAR NOT NULL` field no longer declares the forbidden empty-string schema default.
- Keep the inactive runtime value as an explicitly written empty session identifier; only the XMLDB field default changes from empty string to no declared default.
- Cover both fresh-install `install.xml` and historical-upgrade `xmldb_field` declarations with a PHPUnit regression contract.
- Preserve production tracking, AMD, services, capability, privacy, completion and language-pack behaviour unchanged.

## 1.7.108 - 2026-08-22

- Complete the deterministic external-provider matrix for U-007 with a public-network-independent Vimeo SDK double driving the unchanged production Vimeo adapter.
- Verify validated resume, allowed backward seeking, blocked forward-seek rollback, playback continuity after recovery and the accepted play/pause credit lifecycle.
- Restrict the SDK double to Moodle Behat mode and one reserved Vimeo identifier; normal Vimeo construction, SDK loading and public-provider behaviour remain unchanged.
- Keep production AMD sources/builds, schema, services, capability, privacy, completion and language packs unchanged; U-007 closure remains conditional on the exact 1.7.108 maintainer gate.

## 1.7.107 - 2026-08-22

- Continue U-007 with a deterministic, public-network-independent YouTube browser harness that drives the unchanged production adapter through a local SDK double.
- Verify validated resume, accepted play/pause credit lifecycle, allowed backward seeking and blocked forward-seek rollback against the persisted watched frontier.
- Restrict the SDK double to Moodle Behat mode and one reserved fixture video identifier; normal YouTube runtime and public-provider loading remain unchanged.
- Keep production AMD sources/builds, schema, services, capability, privacy, completion and language packs unchanged; deterministic Vimeo parity remains the next provider tranche.

## 1.7.106 - 2026-08-22

- Continue U-007 with an end-to-end browser assertion for the server-authoritative playback-credit lifecycle.
- Verify that real HTML5 play creates a `playstart` handshake and real pause persists a non-empty, server-validated segment bound to the same browser session.
- Verify that the accepted pause clears both the active playback-session identifier and server activity timestamp, so later credit requires a fresh handshake.
- Keep production runtime, AMD sources/builds, schema, services, capability, privacy, completion and language packs unchanged.

## 1.7.105 - 2026-08-22

- Continue U-007 with a deterministic HTML5 browser scenario for stacked player notices.
- Verify that the persistent resume and forward-seek policy notices coexist with a transient validation error produced by the real learner-note form.
- Verify that dismissing the transient status message leaves both persistent notices in place.
- Keep production runtime, AMD sources/builds, schema, services, capability, privacy, completion and language packs unchanged.

## 1.7.104 - 2026-08-22

- Correct the two canonical PHPCS spacing errors in the 1.7.103 persisted-seek Behat assertion.
- Align the browser contract with the real server-authoritative ledger: the raw seek snapshot must end at the pre-seek browser boundary, while the aggregate state must never credit or resume inside the skipped gap whether the strict server budget accepts or retains that row as non-authoritative evidence.
- Preserve the 1.7.103 runtime, scenario count and 0.75-second media-event tolerance; this is a root-cause-only corrective release after the identical Moodle 5.0/5.3 gate failure.
- Keep production runtime, AMD, schema, capability, privacy, completion and language packs unchanged.

## 1.7.103 - 2026-08-22

- Continue U-007 with a deterministic HTML5 browser scenario that plays real media, performs a blocked forward seek and verifies the persisted `videotrack_seg` row end-to-end.
- Capture the browser timestamp immediately before the jump and require the latest `endreason = 'seek'` row to be server-validated, non-empty and aligned with that pre-seek boundary within the documented media-event tolerance.
- Prove that the skipped interval is not credited by querying the real Moodle database after the asynchronous segment write instead of relying only on a static JavaScript ordering contract.
- Keep production runtime, AMD sources/builds, schema, capability, privacy, completion and language packs unchanged; public YouTube/Vimeo availability remains outside this deterministic tranche.

## 1.7.102 - 2026-08-22

- Close U-007 acceptance condition AC-F02: reaction, note, bookmark and Forum timestamps now require server-validated watched evidence at the requested position, even when forward seeking is allowed.
- Remove the permissive fallback that treated any recent same-session `playstart` row as authority for an unrelated interaction timestamp.
- Preserve legitimate allowed-forward-seek interactions by relying on the existing client progress flush and its server-returned saved endpoint before each write.
- Replace the incomplete synthetic user in `csv_event_writer_test` with a real Moodle-generated user, addressing the single PHPUnit Notice localised at test 85 across Moodle 5.0–5.3.
- Add regression coverage for rejected `playstart`-only evidence, accepted validated same-session progress and rejected distant timestamps; no schema, capability, privacy, language-pack or AMD change is included.

## 1.7.101 - 2026-08-21

- Harden the server-authoritative playback ledger by binding each credit window to the browser session that opened it with `start_playback`.
- Reject cross-session or stale-session segment writes as `servervalidated=0` without allowing them to consume or reset another tab's budget.
- Close the authorised credit window on accepted pause/end/page-hide/tab-hide lifecycle endings so resumed playback requires a fresh explicit handshake.
- Document why hidden-page state is authoritative for stopping credit while plain visible-window blur remains diagnostic/default-accessibility-safe for split view, grouped tabs and side-by-side windows.
- Add schema/upgrade/privacy/retention and regression coverage for the active playback-session identifier.
- Add a hidden, non-participating Moodle course group with stable idnumber `mod_videotrack_focus_exception` for learners who need visible split-view or assistive-tool use under the optional strict window-focus policy.
- Limit the group exception to strict `window.blur` handling: hidden tabs, AC-01 session binding, server credit, seek/rate controls and completion validation remain unchanged.
- Ensure the group during add, update, restore, upgrade and activity view; add PHPUnit and browser-contract coverage and correct the PHPCS formatting of the AC-01 terminal-reason condition.

## 1.7.100 - 2026-08-21

- Correct the 1.7.99 Behat completion fixture after the real Moodle 5.0/5.3 gate showed that direct validated-state seeding did not execute the normal Moodle completion synchronisation performed by runtime writes.
- Make the existing validated-watched Behat seed call the canonical `tracker::refresh_completion()` and `tracker::update_moodle_completion_if_changed()` path only when the activity uses automatic completion.
- Keep production runtime, completion logic, player/AMD, schema, capability, privacy, Analytics and language packs unchanged; this is a corrective-only release and anti-cheat work remains paused until the completion browser gate is green.

## 1.7.99 - 2026-08-21

- Continue U-007 browser-automation closure with deterministic Moodle completion synchronisation coverage on the local HTML5 fixture.
- Verify persisted core completion transitions for viewing-only, acknowledgement-only and combined AND completion; viewing evidence is seeded as server-validated fixture data while acknowledgement transitions use real browser interactions.
- Add one Behat assertion step for `course_modules_completion`; keep production runtime, AMD, schema, capability, privacy, Analytics and language packs unchanged.
- Reserve the next U-007 tranche for the explicit anti-cheat browser/runtime review requested by the maintainer after this completion gate is green.

## 1.7.98 - 2026-08-21

- Continue U-007 browser-automation closure with deterministic HTML5 acknowledgement coverage for immediate confirmation, video-end gating and persistence after confirmation.
- Reuse the local MP4 fixture and existing validated-state seeding; add no production runtime, PHP step definition or AMD change.
- Keep completion-state browser assertions, stacked-alert coverage and deterministic YouTube/Vimeo harnesses for later U-007 tranches.

## 1.7.97 - 2026-08-21

- Close U-017 by stop condition after the final `mod_form.php`, player and PHP-hotspot audits found no further obvious low-risk extraction whose benefit exceeds added indirection or runtime risk.
- Start the U-007 browser-automation closure phase with a deterministic local HTML5 playback feature covering validated resume, allowed backward seek and real play/pause state.
- Add a Behat playback-state assertion step without changing production runtime, AMD sources, schema, capability, privacy, tracking or completion behaviour.
- Keep public-network YouTube/Vimeo harnesses out of this tranche; provider-specific deterministic coverage remains a later U-007 step.

## 1.7.96 - 2026-08-20

- Correct the stale completion static contract introduced by the 1.7.95 `mod_form.php` delegation: required-reaction inspection now follows the extracted `local\form_validation` policy instead of requiring the implementation to remain inline in the form.
- Keep the 1.7.95 completion-enablement behaviour unchanged; no U-017 expansion is included.
- Synchronise current release documentation markers to 1.7.96.
- No production runtime, database/schema, capability, report/Analytics, tracking, completion behaviour, player/AMD, Behat or language-pack changes.

## 1.7.95 - 2026-08-20

- Continue U-017 on `mod_form.php` by extracting the pure custom-completion enablement decision into `local\\form_validation`.
- Preserve completion-percent + duration, reaction-rule and acknowledgement completion semantics while keeping the Moodle form callback as a thin delegate.
- Add behavioural coverage for every completion-enablement branch and strengthen the delegation contract.
- No changes to schema, capability, privacy, report/Analytics, tracking, runtime completion, player, AMD, Behat or language packs.

## 1.7.94 - 2026-08-20

- Correct the single canonical-PHPCS `PSR2.Classes.ClassDeclaration.CloseBraceAfterBody` error in `tests/form_validation_test.php` by removing the blank line immediately before the class closing brace.
- Keep the 1.7.93 form-validation extraction and PHPUnit behaviour unchanged; no U-017 expansion is included.
- Synchronise current release documentation markers to 1.7.94.
- No production runtime, database/schema, capability, report/Analytics, tracking, completion, player/AMD, Behat or language-pack changes.

## 1.7.93 - 2026-08-20

- Continue U-017 by moving autonomous scalar/JSON activity-form validation policy out of `mod_form.php` into `local\form_validation`.
- Preserve completion-percent, player-width, rewind/fast-forward step, reaction-minimum/preset JSON, acknowledgement timing/text and duration validation semantics exactly.
- Keep upload/draft-file, VTT, reaction-icon and forum/context validation inside `mod_form.php`; add direct behavioural coverage plus a delegation contract.
- No database/schema, capability, report/Analytics, tracking, completion runtime, player/AMD, Behat or language-pack changes.

## 1.7.92 - 2026-08-20

- Continue U-017 by extracting Analytics highlight selection from `report.php` into `local\report_support::analytics_highlights()`.
- Preserve top-watched, top-replayed and largest-drop filtering, ordering, suppression handling and five-item limits exactly.
- Add direct behavioural coverage for suppressed/null bins, replay availability, tie ordering, discontinuities and top-five truncation, plus strengthen the controller-delegation/non-inline contract.
- No SQL, Analytics builders/privacy threshold, capability, export, schema, tracking, completion, player/AMD, Behat or language-pack changes.

## 1.7.91 - 2026-08-20

- Continue U-017 by extracting the raw-segment versus state-fallback Analytics selection from `report.php` into `local\report_support::analytics_prefers_state_fallback()`.
- Preserve the existing priority exactly: state data wins on a higher viewer count, or on equal viewers only when unique watched seconds exceed the raw result by more than `0.001`.
- Add direct behavioural coverage for viewer priority, strict epsilon handling and equal-data fallback, plus strengthen the controller-delegation/non-inline contract.
- No SQL, Analytics builders/privacy threshold, capability, export, schema, tracking, completion, player/AMD, Behat or language-pack changes.

## 1.7.90 - 2026-08-20

- Continue U-017 by extracting acknowledgement-Analytics timing bucket counting from `report.php` into `local\report_support::analytics_acknowledgement_timing_counts()`.
- Preserve the canonical acknowledgement timing semantics by delegating each enabled instance to `acknowledgement::requires_video_end()`, including its invalid/missing-value fallback to anytime.
- Add behavioural coverage for anytime/video-end/invalid timing buckets and strengthen the controller-delegation contract.
- No SQL, Analytics aggregation/privacy threshold, capability, export, schema, tracking, completion, player/AMD, Behat or language-pack changes.

## 1.7.89 - 2026-08-20

- Correct state-Analytics provider filtering so a selected YouTube/Vimeo `videoid` applies to the complete capability-safe multi-activity scope, rather than only the final `OR` branch under SQL operator precedence.
- Preserve the existing `analyticsstatevideoid` parameter and leave the no-provider state scope byte-for-byte unchanged.
- Add/adjust the behavioural contract with a multi-branch `OR` scope to lock the corrected parenthesisation.
- Correct current-release documentation metadata left stale in 1.7.88; no U-017 expansion, schema, capability, export, tracking, completion, player/AMD or Behat changes.

## 1.7.88 - 2026-08-20

- Continue U-017 by extracting state-Analytics optional provider filtering from `report.php` into `local\report_support::analytics_state_condition()`.
- Preserve the existing capability-safe state scope, provider parameter name `analyticsstatevideoid`, and existing SQL concatenation semantics exactly; no query-normalisation or precedence change is included in this refactor.
- Add behavioural and controller-delegation contracts for the extracted helper.
- No changes to Analytics aggregation/privacy thresholds, report capabilities, exports, schema, tracking, completion, player/AMD, Behat or language packs.

## 1.7.87 - 2026-08-19

- Continue U-017 maintainability from the server-green 1.7.86 baseline by moving validated-segment Analytics SQL/parameter decoration out of `report.php` into `local\report_support::analytics_segment_condition()`.
- Preserve the capability-safe Analytics scope, mandatory `servervalidated = 1` filter and optional provider `videoid` filter with the existing `analyticssegmentvideoid` named parameter under direct behavioural PHPUnit coverage plus the controller-delegation/non-inline contract.
- Keep state Analytics filtering, reaction/bookmark/integrity/acknowledgement Analytics, privacy thresholds, report capabilities, exports, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.86 - 2026-08-19

- Resume U-017 maintainability from the server-green 1.7.85 baseline by moving integrity-Analytics provider-filter SQL/parameter decoration out of `report.php` into `local\report_support::analytics_integrity_condition()`.
- Preserve the capability-safe Analytics scope exactly when no provider filter is selected and preserve the existing `analyticsintegrityvideoid` named parameter when a provider video id is selected, under direct behavioural PHPUnit coverage plus the controller-delegation contract.
- Keep integrity summarisation/query ordering, reaction/bookmark/acknowledgement Analytics, privacy thresholds, report capabilities, exports, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.85 - 2026-08-19

- Eliminated the remaining 36 `moodle.PHPUnit.TestCaseCovers.Missing` findings by assigning explicit PHPUnit coverage metadata according to test intent: `CoversNothing` for source/documentation contracts, `CoversClass` for completion and generator behavior, and `CoversFunction` for global helper callbacks.
- Migrated the remaining legacy `@covers` doc-comment metadata in `lib_test.php`, `locallib_test.php` and `timed_text_test.php` to PHPUnit attributes, targeting removal of the 20 known PHPUnit 12 coverage-metadata deprecations.
- Removed the final PHPCS exclusion from `phpcs.xml.dist`; the canonical release gate is now the full `moodle-extra` ruleset with no VideoTrack-specific warning exclusions.
- Added a release-hygiene contract that prevents legacy `@covers` annotations from returning and requires every top-level PHPUnit test class to declare coverage metadata through attributes.
- No runtime, database, capability, privacy, report, Analytics, completion behavior, tracking or AMD/player implementation changed in this tranche.

## 1.7.84 - 2026-08-19

- Quality cleanup: globally alphabetised all eight maintained VideoTrack language packs without changing any key, translated value or Moodle placeholder contract.
- Removed post-header language-file section comments that triggered `moodle.Files.LangFilesOrdering.UnexpectedComment`; language grouping remains discoverable from the alphabetic keys themselves.
- Tightened the canonical `phpcs.xml.dist`: language ordering/comment sniffs are release-blocking again, leaving only the known `moodle.PHPUnit.TestCaseCovers.Missing` baseline debt deferred.
- Extended release-hygiene contracts so language packs must remain alphabetically ordered and free of post-header `//` comments.
- Refreshed documentation-audit facts that were stale after the 1.7.83 multi-version run: current non-documentation inventory is 276/276 and the maintainer Behat environment is operational with the 7/7 scenario matrix recorded.
- No runtime, report, capability, privacy, schema, tracking, completion, Analytics, export, AMD or player behaviour changes.

## 1.7.83 - 2026-08-19

- Stabilize the two common Behat failures seen identically on Moodle 5.0, 5.1, 5.2 and 5.3 by clicking the native learner-history `<summary>` elements through their unique CSS selectors instead of Moodle's generic `text` selector; runtime markup and behaviour are unchanged.
- Add repository-level `phpcs.xml.dist` as the canonical release-gate configuration based on `moodle-extra`, deferring only the three exact warning codes exposed as pre-existing 1.7.82 debt: language-key ordering, unexpected language-file comments and missing PHPUnit coverage metadata.
- Keep a full unfiltered `moodle-extra` scan as an advisory quality/debt report; U-017 is intentionally paused for this corrective release.

## 1.7.82 - 2026-08-18

- Continue U-017 maintainability from the server-green 1.7.81 baseline by moving bookmark-Analytics SQL decoration out of `report.php` into `local\report_support::analytics_bookmark_condition()`.
- Preserve the capability-safe Analytics scope, deleted-row exclusion, bookmark-only selection and optional provider `videoid` filter with the existing `analyticsbookmarkvideoid` parameter under direct behavioural coverage plus the controller-delegation contract.
- Keep Analytics privacy thresholds/clustering, reaction/integrity/acknowledgement Analytics, report capabilities, export paths, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.81 - 2026-08-18

- Continue U-017 maintainability from the server-green 1.7.80 baseline by moving standard reaction-Analytics SQL decoration out of `report.php` into `local\report_support::analytics_reaction_condition()`.
- Preserve the capability-safe Analytics scope, deleted-row exclusion, standard-reaction selection and optional provider `videoid` filter with the existing `analyticsreactionvideoid` parameter under direct behavioural coverage plus the controller-delegation contract.
- Keep Analytics privacy thresholds/clustering, bookmark/integrity/acknowledgement Analytics, report capabilities, export paths, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.80 - 2026-08-18

- Continue U-017 maintainability from the server-green 1.7.79 baseline by moving per-student note-list SQL/parameter construction out of `report.php` into `local\report_support::note_event_condition()`.
- Preserve the canonical learner scope, personal-note/deleted-row selection, optional learner filter and inclusive note creation-date bounds under direct behavioural PHPUnit coverage plus the controller-delegation contract.
- Keep note export paths, note privacy, report capabilities, Analytics, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.79 - 2026-08-18

- Continue U-017 maintainability from the server-green 1.7.78 baseline by moving segment-user discovery SQL/parameter construction out of `report.php` into `local\report_support::segment_user_condition()`.
- Preserve the canonical learner scope and existing `vtid` named parameter exactly under direct behavioural PHPUnit coverage plus the controller-delegation contract; no learner filter is added because the original segment-user discovery query did not apply one.
- Keep segment loading/validation, state queries, report capabilities/privacy, export paths, Analytics, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.78 - 2026-08-18

- Continue U-017 maintainability from the server-green 1.7.77 baseline by moving `videotrack_state` report SQL/parameter construction out of `report.php` into `local\report_support::state_condition()`.
- Preserve the canonical learner scope, optional learner filter and existing `svtid`/`suid` named parameters under direct behavioural PHPUnit coverage plus the controller-delegation contract.
- Keep state queries/order, segment scope, report capabilities/privacy, export paths, Analytics, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.77 - 2026-08-18

- Resume U-017 maintainability from the server-green 1.7.76 baseline by moving personal-note user-discovery SQL/parameter construction out of `report.php` into `local\report_support::note_user_condition()`.
- Preserve the canonical learner scope, optional learner filter and existing `vtid`/`uid` named parameters under direct behavioural PHPUnit coverage plus the controller-delegation contract.
- Keep note content/date filtering, personal-note privacy, CSV exports, report capabilities, Analytics, schema, tracking, completion and AMD/player runtime unchanged.

## 1.7.76 - 2026-08-18

- Correct the PHPCS/Moodle Extra PSR-12 blocker in `tests/report_contract_test.php` reported against the otherwise-green 1.7.75 authorisation release by assigning the granular capability names to a local array before iterating them.
- Preserve the 1.7.75 four-capability report model, legacy `mod/videotrack:viewreport` compatibility, upgrade permission cloning, aggregate privacy thresholds, individual visibility and export gating without runtime changes.
- Keep U-017 paused for this root-cause-only corrective release; no report query, Analytics, schema, tracking, completion or AMD/player behaviour changes are included.

## 1.7.75 - 2026-08-17

- Separate activity-report authorisation into four granular capabilities: aggregate viewing, individual viewing, aggregate export and individual export, while retaining the historical `mod/videotrack:viewreport` capability as a backwards-compatible full-access grant. On upgrade, each new capability clones the site's existing `viewreport` role assignments so customised grants/revocations are preserved; fresh installs use the standard report-viewer archetypes.
- Keep `mode=cumulative` and instance Analytics exact for viewers who may inspect individual learner reports, but preserve the configured `analyticsminusers` masking for aggregate-only viewers; aggregate-only access cannot use the learner filter, and cross-course instance Analytics become exact only when individual-report access is present for every included activity.
- Gate aggregate and individual download paths independently, keep personal-note/detailed CSV exports behind individual permissions, retain report maintenance/reset/recalculation behind the historical full-report capability, and add behavioural/static coverage plus privacy documentation for delegated assistant roles. U-017 remains paused for this corrective authorisation release.

## 1.7.74 - 2026-08-17

- Continue U-017 maintainability from the server-green 1.7.73 baseline by moving standard integrity-event SQL/parameter construction out of `report.php` into `local\report_support::integrity_event_condition()`.
- Preserve learner scope, optional user selection and inclusive video-time bounds under direct behavioural PHPUnit coverage plus a controller-delegation contract, retaining the existing integrity table, parameter keys and aggregate queries.
- Reduce `report.php` from 2,881 to 2,875 lines without changing integrity aggregation semantics, exports, Analytics, schema, tracking, completion or AMD/player runtime.

## 1.7.73 - 2026-08-17

- Continue U-017 maintainability from the server-green 1.7.72 baseline by moving standard bookmark-event SQL/parameter construction out of `report.php` into `local\report_support::bookmark_event_condition()`.
- Preserve learner scope, deleted/bookmark selection, optional user filter and inclusive video-time bounds under direct behavioural PHPUnit coverage plus a controller-delegation contract.
- Reduce `report.php` from 2,887 to 2,881 lines without changing bookmark aggregation queries, report summaries, CSV export paths, Analytics, schema, tracking, completion or AMD/player runtime.

## 1.7.72 - 2026-08-17

- Continue U-017 maintainability from the server-green 1.7.71 baseline by moving standard reaction-event SQL/parameter construction out of `report.php` into `local\report_support::reaction_event_condition()`.
- Preserve learner scope, deleted/note/bookmark exclusion, optional user/reaction filters and inclusive video-time bounds under direct behavioural PHPUnit coverage plus a controller-delegation contract.
- Reduce `report.php` from 2,896 to 2,887 lines without changing database reads, event recordset fields/order, exports, Analytics, schema, tracking, completion or AMD/player runtime.

## 1.7.71 - 2026-08-17

- Correct the 1.7.70 U-017 CSV-writer test/style findings without changing runtime export semantics: replace constructor-promoted dependencies in `local\csv_event_writer` with explicitly documented readonly member variables required by Moodle PHPCS.
- Align the two direct writer assertions with the existing `csv_export::write_row()` one-character-delimiter contract, which delegates to `fputcsv()` and therefore emits a line-feed (`\n`) terminator rather than the CRLF literal assumed by the new tests.
- Keep `csv_event_writer::write()`, custom CSV column values/order, `report.php`, queries, Analytics, tracking, completion, schema and AMD/player runtime unchanged; this is a corrective-only release before U-017 continues.

## 1.7.70 - 2026-08-17

- Resume U-017 maintainability from the server-green 1.7.69 baseline by moving the custom teacher CSV event-row writer out of `report.php` into the autoloaded `local\csv_event_writer` service and moving custom-event header assembly into `local\csv_export`.
- Preserve detailed/per-student/overall row ordering, canonical video timestamps, identity-field formatting, unknown-user exclusion and aggregate student counts under direct behavioural PHPUnit coverage, while removing the fragile multi-variable `$writeeventrow` closure from the controller.
- Reduce `report.php` from 2,950 to 2,896 lines without changing report queries, filters, clustering, Analytics semantics, schema, tracking, completion or AMD/player runtime.

## 1.7.69 - 2026-08-17

- Fix the remaining teacher-dashboard course-discovery defect exposed by the 1.7.68 behavioural test: Moodle's `get_user_capability_course()` returns a numerically indexed list, so `teacher_analytics::accessible_courses()` now keys validated courses explicitly by each record's real `course->id` instead of treating the source array key as a course id.
- Preserve the 1.7.68 explicit `fullname,visible` field request and the exact one-learner Analytics semantics while keeping hidden-course checks, capability scopes and all report filters unchanged.
- Reuse the existing behavioural test as the regression gate for course-id keying and metadata discovery; no change to `report.php`, `reports_course.php`, `reports_teacher.php`, `course_analytics.php`, AMD, schema, tracking, completion or U-017 is included.

## 1.7.68 - 2026-08-17

- Fix teacher-dashboard course discovery exposed by the 1.7.67 behavioural test: `teacher_analytics::accessible_courses()` now explicitly requests the `fullname` and `visible` course fields from Moodle's `get_user_capability_course()` API instead of reading fields that were not requested.
- Keep the exact one-learner Analytics semantics introduced in 1.7.67 unchanged while preserving hidden-course filtering, course/activity/group/period scopes and report capabilities.
- Strengthen the existing behavioural test to assert the discovered course metadata before exercising the exact dashboard row; no AMD, schema, tracking, completion or U-017 change is included.

## 1.7.67 - 2026-08-17

- Make `reports_teacher.php` exact for users already authorised by `mod/videotrack:viewcoursereport`: the cross-course dashboard now requests `analytics::EXACT_REPORT_MIN_USERS` instead of the configured `analyticsminusers`, so one-learner courses/activities and event subgroups are no longer masked.
- Remove the teacher-dashboard privacy notice and masked-cell presentation while preserving accessible-course discovery, activity/module visibility, group filters, period filters and per-activity report capabilities.
- Keep `teacher_analytics` and `course_analytics` generic threshold-capable services, leave instance/course Analytics semantics unchanged, and retain `analyticsminusers` only for aggregate summaries outside the exact Analytics dashboards. U-017 remains paused until this teacher-dashboard correction is server-green.

## 1.7.66 - 2026-08-17

- Fix the course Analytics exact-report path introduced in 1.7.65: `course_analytics::summarise_states()` now honours `analytics::EXACT_REPORT_MIN_USERS` instead of silently clamping every requested threshold to at least two users.
- Preserve generic threshold behaviour for callers that pass values greater than one; only the explicit exact-report threshold now disables suppression as intended.
- Keep `reports_course.php`, `reports_teacher.php`, instance Analytics, schema, tracking, completion and AMD/player runtime otherwise unchanged; this is a corrective-only release before the dedicated `reports_teacher.php` follow-up.

## 1.7.65 - 2026-08-17

- Make `reports_course.php` exact for users already authorised by `mod/videotrack:viewcoursereport`: the page now requests `analytics::EXACT_REPORT_MIN_USERS` instead of the configured `analyticsminusers`, so one-learner activities and completion/reaction/note/bookmark subgroups are no longer masked.
- Remove the course-dashboard privacy-suppression notice and unreachable masked-cell presentation while preserving course/module visibility, group scopes and the underlying generic `course_analytics` threshold support for other callers.
- Keep `reports_teacher.php`, instance Analytics semantics, schema, tracking, completion and AMD/player runtime unchanged; the teacher-centric dashboard remains the next dedicated follow-up before U-017 resumes.

## 1.7.64 - 2026-08-17

- Make `report.php?mode=analytics` exact for authorised report viewers inside the existing Moodle capability, activity/course and group scopes: the configured minimum-user privacy threshold no longer masks instance Analytics viewing bins, replay metrics, reactions/clusters, bookmark counts, integrity indicators or acknowledgement aggregates.
- Keep personal note text excluded from aggregate Analytics and bookmark labels/timestamps owner-only; this changes aggregate visibility for an already-authorised teacher/report viewer, not Moodle access control.
- Keep CSV/Excel/ODS instance-Analytics exports aligned with the page by exporting the same exact aggregates, while leaving `reports_course.php`, `reports_teacher.php`, their current threshold behaviour, schema, tracking, completion and AMD/player runtime unchanged for dedicated follow-up releases.

## 1.7.63 - 2026-08-17

- Fix the custom CSV export row writer so its static closure explicitly captures the module `$context` required by `csv_export::identity_values()`; without that capture the real download path can pass an undefined/null context despite the surrounding report controller having a valid module context.
- Add a static regression contract that isolates the `$writeeventrow` closure signature and requires `$context` to remain captured.
- Keep U-017 decomposition, report queries, export formats/content, tracking, completion, schema and AMD/player runtime otherwise unchanged; this is a corrective-only release before maintainability work resumes.

## 1.7.62 - 2026-08-17

- Correct the 1.7.61 U-017 extraction formatting reported by Moodle PHPCS: format the two multi-line reaction-cluster `foreach` statements according to PSR-12 and remove the extra blank line before the `report_support_test` class closing brace.
- Keep report-support behaviour, Analytics queries/exports, tracking, completion, schema and AMD/player runtime unchanged; this is a corrective-only release before U-017 continues.
- Rebase current release/documentation markers to 1.7.62 while Behat remains explicitly not run in the maintainer environment.

## 1.7.61 - 2026-08-17

- Advance U-017 maintainability with a third mechanically equivalent `report.php` decomposition slice: move report user-option assembly and standard reaction clustering into `local\report_support`.
- Preserve source-priority user filtering, email-visibility behaviour, cluster windows, unique-student counts, sort semantics and the configured cluster safety cap under behavioural PHPUnit coverage and a controller-delegation contract.
- Reduce the report request controller further without changing report queries, exports, tracking, completion, schema or AMD/player runtime; P2 remains blocked only on real browser/Behat evidence.

## 1.7.60 - 2026-08-17

- Advance U-017 maintainability with a second mechanically equivalent `report.php` decomposition slice: move report request/filter/scope helpers into the autoloaded `local\report_support` class.
- Keep representative helper behaviour covered for user labels, date parsing, structured duration filters, deny-all empty scopes and capability-dependent tabs, plus a static controller-delegation contract, while reducing the request controller from 3,360 to 3,038 lines.
- Keep Analytics rendering, exports, tracking, completion, schema and AMD/player runtime unchanged; P2 remains blocked only on real browser/Behat evidence.

## 1.7.59 - 2026-08-17

- Correct release-documentation freshness after 1.7.58: rebase the distributed file/function inventories and current documentation markers to the actual 1.7.59 tree.
- Keep runtime, Analytics presentation helper, AMD/player code, schema and U-017 scope unchanged; this is a corrective-only release.
- Preserve Behat as explicitly not run while the maintainer endpoint remains unavailable.

## 1.7.58 - 2026-08-17

- Correct the U-017 extraction naming introduced in 1.7.57: rename `local\report_renderer` to the neutral `local\report_view` helper so Moodle PHPCS no longer treats the static presentation helper as a renderer that must use `$this->output`.
- Keep Analytics markup, privacy semantics and controller delegation unchanged; only the helper/test names and references change.
- Wrap the two 133-character Analytics interval delegation lines reported by PHPCS.
- Keep AMD/player runtime unchanged and do not advance U-017 further in this corrective release.

## 1.7.57 - 2026-08-16

- Advance U-017 maintainability without changing Analytics data, privacy or query semantics: move the teacher Analytics presentation helpers out of the 4,143-line `report.php` request controller into the autoloaded `local\report_renderer` class.
- Keep heatmap, retention, reaction/bookmark/acknowledgement/integrity summaries and analytics-download markup behaviourally covered in the dedicated renderer while the controller delegates presentation work.
- Reduce `report.php` by roughly 800 lines and add behavioural/static regression coverage for privacy suppression, canonical timestamp formatting and controller-to-renderer delegation.
- Keep AMD/runtime player code unchanged; P2 remains blocked only on real browser/Behat evidence.

## 1.7.56 - 2026-08-16

- Advance the roadmap outside the temporarily blocked Behat/P2 browser gate by completing the code-side U-020 chapter-focus accessibility gap.
- Give VTT chapter buttons the same explicit keyboard `:focus`/`:focus-visible` treatment as the other VideoTrack controls, including dark-mode focus parity.
- Preserve chapter visibility in Windows/high-contrast forced-colour mode and keep the active chapter distinguishable with a system-colour outline.
- Add a static accessibility contract for chapter button semantics, accessible names, keyboard focus and forced-colour active state; no AMD source/build change is required.

## 1.7.55 - 2026-08-16

- Correct the remaining 1.7.54 completion-contract interpolation bug: the static marker now searches for the literal `$videotrack` argument instead of interpolating an undefined PHPUnit variable.
- Replace part of the fragile source-text-only acknowledgement coverage with behavioural PHPUnit checks: acknowledgement text/timing changes must alter the canonical completion signature, and `current_record()` must reject confirmations for superseded statement versions.
- Keep production PHP/AMD behaviour unchanged while Behat remains unavailable; this release strengthens server-side regression evidence only.

## 1.7.54 - 2026-08-16

- Correct the 1.7.53 non-browser resume/completion/alert contract itself without changing production runtime: use Moodle-compliant lower-case test variable names and real newline delimiters when slicing AMD source sections.
- Preserve the existing persistent-notice runtime contract after confirming the reported PHPUnit failure was caused by the test's literal `\n` search, not by `core/status.js`.
- Strengthen completion-configuration regression coverage so acknowledgement statement/version changes remain part of the canonical completion signature and only the current statement hash can satisfy acknowledgement completion.
- Keep Behat explicitly not run while the maintainer endpoint is unavailable; no browser/provider result is inferred from static or PHPUnit contracts.

## 1.7.53 - 2026-08-15

- Advance P2/U-007 without changing production AMD while the maintainer Behat endpoint is unavailable: add static contracts for automatic resume, completion synchronisation and stacked player notices across the three providers.
- Lock automatic resume to the server-validated watched frontier when forward seeking is disabled, and lock explicit report/replay targets ahead of stored resume positions for YouTube, HTML5 and Vimeo.
- Lock completion-changing learner mutations to Moodle completion synchronisation, keep VideoTrack completion events transition-only and prevent redundant Moodle completion writes on repeated heartbeats/interactions.
- Lock persistent resume/forward-seek notices so transient status messages cannot clear them; browser/Behat validation of these contracts remains pending.
- Correct the current documentation audit callable count and regenerate file/function inventories for the 1.7.53 tree.

## 1.7.52 - 2026-08-15

- Fix sub-second watched-percentage loss at playback boundaries without generic percentage rounding: a tiny initial instrumentation gap (up to 0.25 s) is normalised to zero, and only a validated natural `ended` segment may recover a bounded provider-tail discrepancy (up to 1.25 s).
- Apply the same boundary normalisation during `rebuild_state_from_segments()`, so completion recalculation repairs already stored full-watch evidence such as YouTube sessions that remained at 99.97%.
- Preserve raw `videotrack_seg` timestamps unchanged; the correction affects only aggregate watched coverage and therefore keeps the original evidence available for audit/debugging.
- Add PHPUnit coverage for live aggregation, historical recalculation, bounded start recovery and end-reason-specific tail recovery; production AMD remains unchanged.
- Fix the distributed `cli/validate.php` release-documentation check so it validates README and public `CHANGELOG.md` markers instead of requiring the maintainer-only roadmap/lesson-history file that is intentionally excluded from the product package.

## 1.7.51 - 2026-08-15

- Add a provider seek-snapshot PHPUnit contract covering YouTube, HTML5 and Vimeo without changing production AMD runtime.
- Lock YouTube/HTML5 blocked-forward-seek ordering so the trusted pre-seek position is snapshotted before rollback and the rollback destination is not credited as fresh playback.
- Lock Vimeo user-seek capture/valid-seek rotation and require all three providers to route reaction, note, bookmark and Forum timestamps through their rollback-safe interaction-time resolver.
- Keep the existing Behat HTML5 suite unchanged; the new static contracts complement browser coverage and do not claim the outstanding deterministic YouTube/Vimeo harnesses are complete.

## 1.7.50 - 2026-08-14

- Keep maintainer-only consolidated roadmap/lesson-history artifacts outside the distributed plugin tree; public release history remains in `CHANGELOG.md`, and `.moodleignore` prevents accidental packaging of those private artifacts.
- Extend the deterministic HTML5 post-rollback Behat scenario through the Forum composer, asserting that a blocked forward seek still opens the linked Forum at a server-acceptable watched timestamp.
- Add the test-only `behatlinkedforum` generator field so browser fixtures can resolve a same-course Forum by name without runtime-only configuration shortcuts.
- Remove the remaining PHPCS line-length warning in the custom Behat context by shortening the watched-evidence step expression.

This is the canonical release-history file for the plugin tree. Detailed design notes and historical migration documents remain under `docs/`.

## 1.7.49 - 2026-08-13

- Refined the learner page hierarchy: reaction buttons now start below the Reactions heading; Student notes, Student bookmarks and Forum posting have explicit H3 headings and contextual help.
- Removed the visual card container from learner acknowledgement while preserving its statement, status, confirmation controls and privacy hint in the normal page flow.
- Extended the deterministic HTML5 Behat harness with watched-evidence seeding and a post-rollback regression for reaction, note and bookmark saves after a blocked forward seek.
- Fixed the remaining PHPCS class-closing whitespace issue in `tests/generator_test.php`.
- Updated all eight maintained language packs and EN/IT release/runtime/Behat documentation.

## 1.7.48 - 2026-08-13

### Changed

- Render the optional Forum action before the acknowledgement box on the learner page, preserving the established interaction order while keeping acknowledgement as the final learner confirmation block.
- Advance P2/U-007 with a deterministic local HTML5 Behat seek harness: the module generator can now upload a bundled 60-second fixture and browser steps can drive/assert media timestamps without public-network dependencies.
- Add browser scenarios for blocked and allowed HTML5 forward seeks; blocked seek returns to the watched frontier while allowed seek remains at the requested timestamp.

### Tests

- Extend the generator PHPUnit coverage to verify the local HTML5 fixture is stored in the module `videocontent` filearea.
- Extend the learner static order contract so the Forum action must precede the acknowledgement section.

## 1.7.47 - 2026-08-13

### Changed

- Reorder the learner page into one stable vertical flow: completion conditions → notices → player/watched bar → progress summary → reaction controls/history → note composer/history → bookmark composer/history → optional acknowledgement/transcript → Forum action.
- Keep the configured player width but remove the landscape two-column split so the interaction order remains visually stable on phones and tablets in landscape.
- Render Moodle automatic-completion condition badges without the rounded boxed treatment while preserving readable wrapping and contrast.
- Move the progress summary immediately below the watched-interval bar and move the optional Forum action to the end of the learner interaction flow.
- Extend learner Behat/static contracts so the watched bar, progress summary, reaction controls, personal histories and Forum action cannot silently drift out of order.

### Fixed

- Fix the PHPCS multi-line condition reported in `tests/generator/lib.php` on the 1.7.46 tree.
- Replace the brittle learner-order contract marker that caused the single PHPUnit failure reported against 1.7.46.

## 1.7.46 - 2026-08-13

- Learner page: note and bookmark composers remain always visible; only saved reaction/note/bookmark history is collapsed.
- Learner page order is now reaction controls → My reactions → note composer → My notes → bookmark composer → My bookmarks.
- Behat generator now seeds one deterministic reaction when reactions are enabled; browser contract verifies active controls and DOM order.
- Fix PHPCS findings in the learner-view contract test and test generator.

## 1.7.45 - 2026-08-13

### Added

- Start roadmap phase P2/U-007 with a Moodle-native `mod_videotrack_generator` and the first `@mod_videotrack` Behat browser scenario.
- Add English and Italian Behat setup/run documentation and an exact-tree browser release gate.
- Add PHPUnit contracts for the new test generator and native learner-section markup.

### Changed

- Render **My reactions**, **My notes** and **My bookmarks** as independent native `<details>/<summary>` sections, collapsed by default to reduce distraction and vertical scrolling while preserving the existing list IDs and interaction handlers.
- Keep the learner UI collapsible contract independent of VideoTrack AMD so keyboard/browser-native disclosure remains available even if JavaScript fails.
- Fix the 12 Moodle Extra coding-style errors reported against 1.7.44: CLI list/control-structure formatting and the final newline in `tests/report_contract_test.php`.
- Mark U-007 as in progress: browser infrastructure now exists, while the role/provider/seek/interaction matrix and pre-seek/rollback regressions remain open.

## 1.7.44 - 2026-08-13

### Added

- Ship `cli/validate.php`, a read-only installation/release diagnostic covering installed/file version alignment, Moodle support range, XMLDB tables/fields/indexes, AJAX external methods, maintained language contracts, AMD src/build/source-map parity, current documentation markers and selected critical configuration.
- Ship `cli/benchmark_course_analytics.php`, the read-only four-scenario Course Analytics benchmark used for the real-dataset U-016 performance gate, with configurable course/viewer/activity/group/privacy threshold/run count/period.
- Add English and Italian administrator/maintainer documentation for both CLI tools, including safety model, exit semantics, interpretation and the recorded real-course benchmark baseline.
- Add static CLI contracts that prevent accidental write operations and keep the tools tied to the real batched `course_analytics` path.

### Changed

- Mark the real-dataset U-016 benchmark gate complete based on the maintainer run with 40 configured activities: 86 median reads/queries for the all-activity scenarios, 37.913 ms median all-time wall time and 46.645 ms median seven-day wall time; not all activities contained learner logs, so this is a production-like baseline rather than a synthetic worst-case claim.
- Remove the eight recurring Moodle Extra warnings caused by literal backticks inside `release_hygiene_contract_test.php` strings while preserving the exact documentation-marker assertions.
- Advance the roadmap: P1 CLI diagnostics is implemented in-tree; P2 browser automation/U-007 is the next engineering phase.

## 1.7.43 - 2026-08-12

### Fixed

- Explain directly inside the “Retention along the timeline” SVG when the full retention series is hidden by the configured privacy threshold, instead of leaving a graph with axes but no line or points.
- Include the same privacy explanation in the SVG accessible description without changing Analytics calculations, thresholds or masked values.
- Fix the PHPCS close-brace formatting error in `tests/save_bookmark_test.php` reported against 1.7.42.
- Add the retention privacy message to all eight maintained language packs and extend the report contract test.

## 1.7.42 - 2026-08-12

### Fixed

- Allow a private bookmark after seeking backward to a timestamp already covered by server-validated watched progress, while continuing to reject genuinely unwatched positions.
- Keep the existing allowed-forward-seek fallback for newly reached bookmark timestamps; historical watched evidence is checked first so backward navigation does not depend on the current session policy.
- Render transient player information and error alerts with the same compact in-flow flex close control already used by resume, seek-policy and provider/privacy notices; remove Bootstrap `alert-dismissible` absolute positioning from these status alerts.
- Remove the two known trailing-whitespace lines from the consolidated changelog/lessons/roadmap document.

## 1.7.41 - 2026-08-12

### Changed

- Merge the Activity completion labels “Reaction logic” and “Reaction completion” into one visible heading, “Completion via reactions and viewed percentage”, while preserving the existing AND/OR selector and explanatory guidance.
- Complete the maintained German, Spanish, French, Hindi, Polish and Portuguese packs with the nine completion/seek strings that were already present in English and Italian; all eight packs now expose the same 977-key and placeholder contract.
- Refresh the current technical-documentation baseline, distributed-file/function/configuration inventories and documentation audit for the 1.7.41 tree.
- Add `VIDEOTRACK_CHANGELOG_LESSONS_ROADMAP_1.7.5_1.7.41.md` as the consolidated pre-production history, lessons-learned and future-roadmap document.
- Add regression contracts for the single completion heading and language-pack key/placeholder parity.
- No player, tracking, seek, Forum, reaction-write, note-write, bookmark-write, Analytics, database schema or upgrade behaviour changed in this release.

## 1.7.40 - 2026-08-12

### Fixed

- Render the combined external-provider privacy and learner integrity/focus notice with VideoTrack's compact in-flow flex alert instead of Moodle's dismissible notification wrapper.
- Keep the close button small, vertically centred and inside the alert flow so it cannot overlap adjacent notices.
- No player, tracking, seek, Forum, reaction, note, bookmark, completion, Analytics or database behaviour changed in this release.

## 1.7.39 - 2026-08-11

### Fixed

- Keep the automatic-resume notice compact by removing Bootstrap's `alert-dismissible` positioning from its close control, so the button stays aligned inside the notice and no longer overlaps adjacent alerts.
- Show learners a persistent, dismissible policy alert whenever forward seeking is disabled for the activity.
- When the configured blocked-seek recovery rate differs from 1x, include that configured rate in the persistent policy alert; the existing blocked-seek runtime alert continues to report the actual recovery rate used for each blocked attempt.
- Update the blocked-forward-seek contract test to match the 1.7.38 pre-seek snapshot semantics for YouTube, Vimeo and HTML5 without changing the server-authoritative tracking logic.

## 1.7.38 - 2026-08-11

### Fixed

- Restore the proven Vimeo seek-segmentation contract in YouTube and HTML5: a seek now persists viewing only up to the pre-seek position and opens a new segment at the destination, never crediting the skipped gap as continuous playback.
- Close HTML5 programmatic rewind, fast-forward, replay, chapter and resume segments before changing `currentTime`, preventing pause/interaction flushes from being rejected by the server-authoritative ledger after a seek.
- Preserve the original wall-clock start also for known-boundary seek snapshots.
- While a blocked forward seek is rolling back, use the last trusted player time for Forum, reaction, note and bookmark flushes instead of the transient forbidden provider timestamp.
- Keep the 1.6.23 server-authoritative anti-tampering ledger and the 1.7.12/1.7.32 interaction guards intact; this release fixes the player-side segment boundary that those guards exposed.

## 1.7.37 - 2026-08-11

### Fixed

- Clamp automatic resume to the server-validated watched frontier whenever forward seeking is disabled, preventing stale browser resume positions from reopening playback beyond authorised progress.
- Preserve the original segment wall-clock start when pause, seek or end closes a segment before the AJAX payload is built.
- Restore Forum, note and bookmark timestamp writes after normal viewing by preventing invalid resume positions from causing every subsequent segment flush to be rejected as suspicious.
- Fix PSR-12 formatting in the Forum timestamp guard and update root release documentation to the current plugin release.

## 1.7.36 - 2026-08-11

### Fixed

- Pass the current browser playback session into the Forum composer and apply the same policy-aware timestamp validation already used by note, bookmark and reaction writes, avoiding false `error:playbackpositionnotwatched` failures immediately after an allowed forward seek.
- Remove the duplicate visible close glyph from temporary Bootstrap status alerts so their dismiss controls no longer overlap.
- Keep the visible watched percentage monotonic across successful interaction flushes and rewind actions while still allowing an explicitly rejected segment response to restore the server-authoritative percentage.
- Show learners an informational alert when forward seeking is blocked by the teacher policy; when blocked-seek recovery continues at a rate other than 1x, include that playback rate in the same alert.

## 1.7.35 - 2026-08-11

### Fixed

- Restored readable contrast for Moodle automatic-completion badges on VideoTrack pages when a theme remaps Bootstrap light/dark utility colours.
- Allowed long completion descriptions to wrap inside the Moodle activity header and added a subtle border so incomplete conditions remain visually distinct.
- No completion logic, player, Analytics, database or upgrade behaviour changed in this release.

## 1.7.34 - 2026-08-11

### Changed

- Consolidated the external-provider privacy notice and learner integrity/focus notice into a single informational alert above the player.
- Kept the existing translated notice text and visibility conditions unchanged; only the presentation container was unified.
- No player, tracking, completion, Analytics, database or upgrade behaviour changed in this release.

## 1.7.33 - 2026-08-11

### Fixed

- Fixed PSR12 formatting in the interaction timestamp guard without changing its runtime behaviour.
- Isolated the gradebook duplicate-repair regression test from the runtime grading API by building its grade fixtures with DML only, removing the test-generated PHPUnit notice while preserving the repair scenario.
- No player, Analytics, completion, database schema or upgrade behaviour changed in this release.

## 1.7.32 - 2026-08-11

### Fixed

- Restore `completionlogic = or` as a true alternative across enabled VideoTrack completion conditions, so a configured reaction requirement can complete the activity instead of the viewing-percentage requirement when OR is selected.
- Keep the requested “Reaction logic” / “Logica delle reazioni” label while clarifying in the form guidance that OR makes the reaction requirement alternative to other enabled VideoTrack conditions such as viewed percentage or acknowledgement.
- Avoid false `error:playbackpositionnotwatched` responses immediately after a permitted forward seek: interaction writes now accept a newly reached timestamp only when forward seeking is enabled and recent server-side playback evidence exists for the same browser session.
- Add completion and interaction-policy regression coverage without changing player/provider seek state machines.

## 1.7.31 - 2026-08-11

### Fixed

- Stop creating a VideoTrack grade item from the module-specific restore `after_execute()` hook; Moodle's common activity-grade restore step already restores `grades.xml`, and the former double creation could leave duplicate canonical grade items after activity duplication.
- Add a DML-only 1.7.31 upgrade repair that keeps the newest canonical itemnumber-0 grade item per VideoTrack instance, migrates non-conflicting `grade_grades` rows from older duplicates, and removes stale/duplicate grade items so already-duplicated activities become editable again.
- Add restore/gradebook regression coverage and fix the remaining PHPCS class-closing layout in the completion contract test.

## 1.7.30 - 2026-08-11

### Fixed

- Fix Moodle 5.0 completion-detail rendering by listing the composite VideoTrack rule together with all standard automatic conditions in `custom_completion::get_sort_order()`.
- Scope `completionlogic` to reaction criteria only, so reaction OR logic cannot bypass an enabled viewing-percentage or acknowledgement requirement.
- Rename the completion-form selector to “Reaction logic” / “Logica delle reazioni” and add explicit guidance for the common “at least one reaction of any available type” configuration.
- Fix three PHPUnit warnings in the completion contract caused by unintended `$suffix` interpolation in assertion strings.

## 1.7.29 - 2026-08-11

- Fix Moodle 5.0 completion form suffix handling by using `get_suffix()` and explicit field-name concatenation.
- Fix PSR-12 formatting in the acknowledgement completion refresh path.
- Add regression coverage preventing the unsupported `get_suffixed_name()` call from returning.

## 1.7.28 - 2026-08-11

### Fixed

- Uses Moodle 4.3+/5.0 suffixed custom-completion form element names for completion-form and bulk/default-form compatibility.
- Aligns reaction-based completion with Moodle 5.0 custom completion by publishing one composite `videotrackconditions` rule through `cm_info`.
- Uses the same `tracker::completion_satisfied()` decision for Moodle custom completion and VideoTrack runtime state, preserving configured AND/OR semantics including individually required reactions.
- Makes individually required reactions activate automatic completion validation, while disabled reactions no longer leave stale reaction requirements blocking completion.
- Shows reaction-completion integration in the standard Activity completion section and moves the global AND/OR selector there; reaction-specific controls remain in the Reactions section.
- Locks reaction completion controls when the editor lacks `mod/videotrack:overridecompletionsettings`.
- Recalculates tracked learner states when duration or completion configuration changes, including acknowledgement statement/version and reaction-definition requirements; normal Moodle edits leave the final native completion reset to core after `update_instance()`.
- Centralises completion-rule activation and descriptions so runtime, `cm_info`, privacy/retention and restore use the same contract, excluding disabled/empty acknowledgement definitions from completion.
- Preloads the set of activities with individually required reactions once per course/request while rebuilding `cm_info`, avoiding a per-activity reaction lookup.

## 1.7.27 - 2026-08-10

- Stabilizes the U-016 phase-2 test contracts without changing Analytics runtime code.
- Aligns the period-loader contract with the aliased `seg.servervalidated` and `seg.timecreated` SQL used by batched segment reads.
- Fixes the PHPCS class-closing layout in `analytics_performance_contract_test.php`.

## 1.7.26 - 2026-08-10

### Changed

- Continued U-016 by batching all-time state reads and period segment reads across up to 20 activity scopes per query.
- Joined each period segment batch to the unique `(videotrackid, userid)` state row so current completion flags travel with active-period segments instead of requiring a second per-activity or course-wide state pass.
- Removed the remaining per-activity database reads from the explicit course Analytics aggregation loop while preserving independently capability-filtered learner SQL for every activity.
- Updated the code-level explicit query model: both all-time and period course rows now use `2 + 2*ceil(N/20)` explicit reads, down from 1.7.24's `2 + N + ceil(N/20)` all-time and `2 + 2N + ceil(N/20)` period shapes, excluding Moodle capability/group helper internals. For 20 activities this is 4 reads instead of 23/43; for 100 activities it is 12 instead of 107/207.
- Added regression coverage preventing state and segment loaders from reverting to one query per activity or a separate completion-state query.

## 1.7.25 - 2026-08-10

### Fixed

- Stabilised the release-hygiene contract to use Moodle-compliant `require(...)` syntax.
- Updated the learner-scope delegation contract to accept the parameterised batching call introduced by 1.7.24 without weakening the canonical-helper assertion.
- No Analytics runtime, database, player or AMD behaviour changed in this release.

## 1.7.24 - 2026-08-10

### Changed

- Started Analytics performance work for U-016 with a lightweight teacher activity-select path based on modinfo and report capability checks instead of full dashboard aggregation.
- Preloaded course-level group existence once for course Analytics and reused it while resolving per-activity learner scopes.
- Batched reaction, note and bookmark counts across up to 20 activity scopes per aggregate query instead of issuing three event queries for every activity.
- Documented the code-level explicit query model, excluding Moodle capability/group helper internals: all-time course rows move from `1 + 4N` reads to `2 + N + ceil(N/20)`; period rows move from `1 + 5N` to `2 + 2N + ceil(N/20)`. A selected-course teacher dashboard also removes the former extra `1 + 4N` aggregation used only to populate its activity select.
- Made the release-hygiene contract derive the current release from `version.php` and removed the PHPCS-warning backticks from its assertion strings.

## 1.7.23 - 2026-08-10

### Changed

- Added explicit Moodle formatting contexts to CSV export labels and course/activity values.
- Corrected the Italian `environment.xml` warning to native UTF-8 spelling and accents.
- Introduced this root changelog and reduced the README files to current product, installation and maintenance information.
- Re-audited EN/IT privacy-document structure and maintained-language findings; no additional privacy-content change was required.

## 1.7.22 - 2026-08-10

### Fixed

- Simplified Vimeo blocked-forward-seek recovery to one rollback followed by playback-only resume retries.
- Prevented transient Vimeo pause events during rollback from cancelling the playback-start handshake.
- Cleared forward-seek guard state immediately after a successful rollback, eliminating accumulated rewind loops across repeated seeks.

## 1.7.15 - 1.7.21

### Changed

- Made YouTube/Vimeo provider loading retry-safe and removed global `window.define` manipulation.
- Iterated on Vimeo blocked-seek recovery based on browser runtime evidence; superseded by the simplified 1.7.22 state machine.

## 1.7.12 - 1.7.14

### Changed

- Centralised learner participation semantics for UI and Web Services.
- Preserved the learner's own grade for dual-role users.
- Required learner Forum timestamps to reference server-validated watched positions while retaining an explicit report-viewer bypass.
- Flushed learner progress before opening the Forum composer so immediate post-seek actions validate against the current watched frontier.

## 1.7.7 - 1.7.11

### Changed

- Brought Analytics/export summaries and learner scope into parity.
- Added aggregate bookmark export without exposing private labels or timestamps.
- Hardened telemetry playback-speed validation and interaction-segment persistence.
- Fixed note/bookmark timestamps and server-frontier persistence after blocked forward seeks.

## 1.7.0 - 1.7.6

### Changed

- Reset the pre-production release/version baseline and stabilised the current schema/runtime branch.
- Completed temporal Analytics corrections, report parity and related regression coverage.

## 1.6.24 - 1.6.36

### Changed

- Reworked pre-production upgrade recovery to remain database-only and idempotent.
- Introduced the server-authoritative playback ledger and idempotent write identifiers.
- Moved GDPR retention to deletion-based expiry and state reconstruction from retained evidence.
- Repaired gradebook upgrade handling and protected modern schemas from replay of obsolete legacy migrations.

For older implementation detail, inspect the documentation bundled with the corresponding source tag.
