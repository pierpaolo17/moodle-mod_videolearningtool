# Video Learning Tool documentation audit

Video Learning Tool **1.0.3** (`2026122300`). Playback recovery after a network interruption.

Build 2026121500 also includes the tracking, report and seek updates in the changelog.

Video Learning Tool **1.0.2** (`2026121101`). The development version adds playback settings, teacher content and acknowledgement placement.

Video Learning Tool **1.0.1** (`2026121100`) ports the VideoTrack fixes through 1.8.3. See the [changelog](../../CHANGELOG.md).

## Historical 1.0.0 evidence

Video Learning Tool **1.0.0** (`2026120100`) is an independent activity
component based on the verified internal VideoTrack 1.8.0 tree. The internal project
is unrelated to the already existing catalogue plugin with that name.

Install under `mod/videolearningtool`. No activities, files, settings, grades or
learner evidence are imported from `mod_videotrack`; the old installation remains
independent. New activities have new Moodle ids. No production migration or repair
is part of this candidate.

HTML5, YouTube and Vimeo remain the enabled-by-default source families. The player,
tracking, reactions, notes, bookmarks, timed text, reports, CSV, completion and
privacy behaviour is inherited from the accepted functional baseline. Microsoft
remains preparation and administrator diagnostics, not a tracked learner player.

The first candidate is a release candidate, not an accepted/public stable release.
All 48 AMD modules require native regeneration under the new component id. New
PHP/native/CI/server results must be produced for this component; previous passes
establish only the source baseline. The six-job Moodle 5.0–5.3 matrix remains.

The old historical-upgrade chain has no predecessor versions in this component.
Fresh installation uses the current XMLDB schema. Initial hooks do not import or
repair the old component. The guarded disposable CI lifecycle now checks a fresh
populated install, repeated core upgrade and populated uninstall while preserving
neighbouring data and an explicit old-component configuration sentinel. Real
backup/restore, privacy and reset tests remain part of the existing test suite.

At the maintainer's explicit request, three reported baseline issues are deferred:
whole-course backup failures on the production Moodle 5.0 site, tracking with a
student/nonediting-teacher dual role, and some YouTube 100% boundary cases. They are
not claimed fixed by this rename. Diagnostic backup execution is prohibited on
production under the maintainer's zero-change requirement; use an isolated test
environment for active reproduction. No provider/App integration is added here.

Source baseline: commit `7f859ec80e4a93937b0b3da29bba204379899738`, tree `93b6c28c62e505eceb3579a74f5f518238c42fc1`. See [source provenance](../../PROVENANCE.md).

## Native preparation evidence — 2026-12-02

The test-server return archive has SHA-256 `a2136588267595460ef72d841d14f62dae643b8be82803c26119ae63780d104f`.
Its input source payload matches the prepared candidate exactly. Native Grunt AMD
completed under Node 22.23.4: all 48 source hashes are unchanged, the 48 compiled
modules use the new component id, and all 48 maps include their matching source.
Native PHP lint passed for all 210 PHP files. PHPCBF corrected eight language-file
headers.

The returned canonical report contains zero errors and 53 warnings: 51 long lines
following the longer component name and two unnecessary internal guards in pure
initial-hook libraries. Those findings are addressed in the delivered source;
canonical revalidation of those edits remains a CI gate. No PHPCS exclusions were
added. PHP executable-token comparison preserves the reviewed code behaviour;
the long Behat expressions retain the same positional captures.

This preparation did not bootstrap Moodle or run database commands. It is not a
new-component installation, PHPUnit/Behat run or production acceptance. The six
CI jobs and subsequent test-server installation are still required.

## Initial component CI review — 2026-12-02

Run 46862171026 tested commit eb4e8d8982449437036d9751b3ac4aefb7076882,
whose tree matches the delivered candidate exactly. All six Moodle 5.0–5.3 jobs
passed the 86 Behat scenarios/1600 steps, 38 JavaScript regression groups plus the
segment harness, native AMD build and strict validator (10 pass, 0 warn, 0 fail).
All 48 sources and 96 native builds/maps from every job match the delivered files.
PHPStan and Psalm report no blocking errors; their advisory findings remain.

Each job reports the same PHPUnit failure out of 668 tests: the relationship
contract still searched the new no-op upgrade hook for the predecessor's migration
strings. The correction retains the complete 22-foreign-key install.xml assertion
and the conditional-reference/index checks. The independent initial-hook
preservation tests cover repeated calls without importing another component.

The canonical job also reports nine spacing errors across three multi-line
foreach statements. Their layout is corrected with identical executable tokens.
No PHPCS exclusions or workflow gate changes are introduced. The populated initial
lifecycle gate was skipped because earlier required checks failed; it is still
required. The incremental patch needs a new complete CI run before acceptance.


## Measured candidate inventory

539 files; 1628 named PHP callables; 668 named AMD callables; 668 PHPUnit methods; 86 expanded Behat scenarios/1600 steps. Eight language packs with1083 keys;48AMD sources;7tables/152fields/22explicitindexes/22foreignkeys;9AJAX services.
