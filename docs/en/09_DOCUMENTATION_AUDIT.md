# Documentation audit — 1.8.0 / 2026-11-30

VideoTrack **1.8.0** (`2026113000`).

Release identifier: **1.8.0**. Moodle plugin version: **2026113000**.
Supported Moodle branches remain **5.0–5.3**.

## Scope

This release promotes the functional code of **1.7.275** into the 1.8 series at
the maintainer's request. Only version metadata, release notes and documentation
are updated. It does not introduce another player or change tracking, completion,
grades, permissions, exports, backup/restore, privacy or the database schema.

The existing feature set includes HTML5/uploaded, YouTube and Vimeo playback;
server-validated progress; reactions, personal notes and bookmarks; timed text;
completion and acknowledgements; teacher reports, Analytics and configurable
exports. The fixes for tracking, source-duration validation, activity duplication
and CSV fields from the 1.7 series remain included. See the
[complete feature guide](funzionalita.md) for configuration and limits.

Microsoft support remains an administrator preparation/diagnostic workflow,
including the saved-activity shortcut introduced in 1.7.275. It is not an enabled
student playback source. Live delegated access, iframe authentication and reliable
player telemetry still require verification. Google, Zoom and App work remain on
the roadmap; this version number does not declare those integrations complete.

## Upgrade from 1.7.275

Use the normal Moodle plugin upgrade. The version number increases from
`2026112700` to `2026113000`. No schema migration, data cleanup or reseeding is
added. Existing activity settings and user evidence are preserved. A completion
recalculation is not required merely because of this version promotion.
The ordinary, previously corrected calculation and recalculation remain in place.

## Accepted baseline and new checks

The baseline is main commit `5bdca2b40d6b38095203d3c3f9728c7529becad2`, tree
`bdda75a4bd03718d3fbd80aad5310675a858a234`, corresponding to tag `v1.7.275`.
The actual 505-file 1.7.275 install archive was compared byte for byte with that
Git export. Its SHA256 is
`ca9f21d79f0ce1b5ca2b6e1ac04afa2684b6a37c61185a1b8e71388f7b078cc8`.

For **1.7.275**, candidate run `45979564263` and main run `46023712064` passed
all six CI jobs. Each matrix passed PHPUnit **671 tests / 6988 assertions** and
Behat **86 scenarios / 1600 steps** on the first pass. Both populated lifecycle
matrices passed. Actual server reports for Moodle 5.0 and 5.3 passed canonical
checks, PHP lint, native Grunt and PHPUnit; the supplied strict validators each
reported **10 pass, 0 warn, 0 fail**. Browserslist data-age notices, advisory PHPMD
findings and existing Psalm informational findings remain recorded; the strict
validator result is not a claim of zero findings across every analysis tool.

The new Microsoft diagnostic UI manual checks were not reported for 1.7.275.
The requested version promotion does not imply that those checks passed.
The **1.8.0** CI and test-server reports must be produced after applying this
patch. Historical 1.7.275 passes are baseline evidence, not new 1.8.0 test results.
No local PHP/Moodle runtime was available during release preparation.

## Inventory

536 repository files / 507 distributed files; 211 repository / 210 distributed
PHP files; 1639 named PHP callables (1632 distributed), 668 named AMD callables;
671 unit test methods; 86 expanded Behat scenarios / 1600 steps; eight language
packs with 1083 keys; 48 AMD source/build/map sets. XMLDB remains 7 tables,
152 fields, 22 explicit indexes and 22 foreign keys; 9 AJAX methods.

The function inventory locations are unchanged; the file inventory adds only the two bilingual release notes. Historical guides retain the version that introduced their feature.
