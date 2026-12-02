# Installation, upgrade, backup and restore

## Fresh installation

Install the single `videolearningtool/` directory under `mod/` or through Moodle's plugin installer. Moodle reads
`db/install.xml`, capabilities, services, events and scheduled tasks, then records the plugin version.

After installation:

1. run `php mod/videolearningtool/cli/validate.php --json` from the Moodle root;
2. confirm 7 tables, 151 fields, 22 explicit indexes, 22 foreign keys/backing indexes, 9 AJAX services,
   8 language packs and 48 AMD sources;
3. review retention, privacy, performance, player, focus and export settings;
4. purge caches and create a test activity for each source used by the site.

## Upgrade

`db/upgrade.php` is an ordered, resumable sequence. Every schema operation checks current state where retry is
possible and ends with `upgrade_mod_savepoint()`. Upgrade code must use database/DDL operations appropriate to the
upgrade phase; runtime course-module, completion or browser assumptions do not belong in schema migration.

Never edit only `db/install.xml` for a released plugin. Fresh installations use `install.xml`; existing sites need
an explicit upgrade step and a larger `$plugin->version`.

Release 1.7.119 adds the stable relationship metadata through `add_key()`. Moodle creates or reuses an exact backing
index for each key but does not create physical database foreign-key constraints or cascades. The upgrade is
idempotent at index level and does not delete or rewrite data. After it completes, run the validator with `--strict`:
any orphan or course/course-module mismatch is a data-quality failure to investigate, never an automatic repair.
The conditional `linkedforumid` and `reactionid` fields are validated separately only when they carry a reference.

The corrective `2026082901` revision retains release number 1.7.119 and reruns the DML-safe gradebook repair. A
canonical Video Learning Tool grade item must now resolve to an existing activity in the same course and exactly one matching
course module. This internal version increment is required for sites that already installed the original
`2026082803` build.

## Backup content

Without user data, backup includes activity configuration, configured reactions and Moodle-managed files. With
user data enabled, it additionally includes retained playback segments, reaction/note/bookmark events, integrity
events and acknowledgements. The derived `videolearningtool_state` table is intentionally not backed up.

All configured reactions, including soft-deleted definitions referenced by historical events, are backed up so
reaction identifiers can be remapped consistently. User records older than the retention cutoff are excluded.

Runtime consumers obtain active definitions through `videolearningtool_get_reactions()`. Code that needs the complete
lifecycle collection can call `videolearningtool_get_all_reactions()` explicitly; no include-deleted behaviour flag is
part of either contract.

The backup structure hook is deliberately orchestration-only. Focused stages create the activity, reaction and
optional user-data nodes, attach them in canonical order, configure sources and retention filters, and register file
areas. This separation must not change XML element names or nesting: restore paths depend on that exact contract.

## Restore behaviour

Restore creates the activity, remaps the optional Forum, reactions and users, restores files and retained granular
events, then rebuilds derived state and completion inputs. If a linked Forum is unavailable, Forum posting is
disabled with a warning. Missing reaction mappings are handled defensively with a hidden placeholder rather than
silently converting a historical reaction into a note/bookmark sentinel.

Gradebook repair runs after core grade restore so duplicate or stale items are normalised without losing grades.

Before activity configuration is inserted or updated, `videolearningtool_whitelist_record()` retains only columns that
exist in the installed `videolearningtool` table. Form-only values therefore cannot leak into DML records. Column metadata
is cached for the current request and the helper exposes no cache-reset mode.

## Reset and deletion

Course reset and instance deletion remove scoped state, segments, reaction events, integrity events,
acknowledgements and configured reactions in an order that avoids plugin-owned orphans. Moodle file areas and
grade items are removed through their APIs. Privacy deletion uses its own context/user-scoped operations.

## Plugin uninstall

Uninstall is destructive and requires a verified database/file backup. Moodle executes `db/uninstall.php` before it
removes Video Learning Tool course modules, module contexts and the module registry row. Video Learning Tool uses that early hook to
delete grade items with valid contexts through the Grade API. Rows that are already orphaned or ambiguous use a
strictly scoped DML fallback that deletes their active `grade_grades` rows before `grade_items` and marks existing
courses for regrading.

Before uninstalling, run `php mod/videolearningtool/cli/validate.php --strict`. `gradebook_integrity` must pass. On a
disposable lifecycle-test site, create at least one graded Video Learning Tool activity and learner grade, uninstall the
plugin, then verify that the module registry, course modules, Video Learning Tool tables, grade items, active grade rows and
plugin configuration have all been removed. An interrupted uninstall must be repaired from a backup-led procedure;
do not reinstall over a partially removed module without first measuring the residual state.

## Required tests for lifecycle changes

- fresh install and validator;
- upgrade from the oldest supported real data baseline and from the immediately previous release;
- interrupted/retried upgrade where relevant;
- backup/restore with and without user data, linked Forum and uploaded files;
- reset, activity deletion, gradebook and completion consistency;
- full plugin uninstall with populated gradebook data and a zero-residue database check;
- Privacy API export/delete and scheduled retention after restore.

## 1.7.238 attention settings

XMLDB `2026110601` adds two NOT NULL integer fields with default `0` to `videolearningtool`. The guarded upgrade adds only missing fields and keeps existing rows. Zero selects the new duration-derived policy; it does not freeze the previous site interval. Backup includes both raw overrides; restore normalises them and assigns automatic defaults to older backups. Actual Moodle duplication is covered by a new candidate test. No new user data, index or relationship is introduced.

The duplication regression uses `core_courseformat\formatactions::cm()->duplicate()` when `cmactions::duplicate()` exists; Moodle 5.0/5.1 retain the supported `duplicate_module()` helper. Both paths perform actual backup/restore and retain the same setting assertions; no deprecation suppression is introduced.

## Per-student report reset authorisation

The reset POST requires full report access, `mod/videolearningtool:managereactions`, a valid sesskey and a learner
inside the viewer's scope before deletion. This matches the existing button gate. Viewing permission alone
does not authorise reset. The technical capability/role grants remain unchanged; activity reaction editing
continues to use Moodle's separate activity-editing permission. Read-only reports, grades, ownership, group
scope and all other mutation paths retain their existing rules. The direct-POST denial and authorised reset
scenarios passed native CI on accepted 250; see the [current review](27_LANGUAGE_REVIEW.md).

## Integrated lifecycle regression

Accepted 251 tests exercise real cross-course backup/restore with and without user data, shared-file/Forum/reaction
mappings, destination retention and scoped Privacy API export/erasure. Candidate 252 adds standard reset/deletion cases. See
[the evidence record](28_PRODUCTION_EXIT_AUDIT.md) for the exact assertions and remaining production gates.

## Standard Moodle course reset

Selecting Video Learning Tool learner-data reset now enters through the canonical `videolearningtool_reset_userdata()`
callback and delegates to the retained `videolearningtool_reset_course_userdata()` implementation. The option
`reset_videolearningtool_userdata` remains off by default. It clears learner records/grade values in the selected
course and retains activity configuration, reactions and shared files. Moodle separately controls native
completion reset. The core reset page enforces `moodle/course:reset`; report-reset management permission
is a separate route and is unchanged. See the [integration evidence](28_PRODUCTION_EXIT_AUDIT.md).

## Registered retention task after restore

The candidate adds a real registered-task integration covering unlimited/finite policy, full input expiry,
repeated execution and preserved shared files/configuration/core grades after restore. Native CI and
server evidence for this retention case are accepted on actual253.
See [the evidence and limits](28_PRODUCTION_EXIT_AUDIT.md).

## Actual installation and uninstall lineage in CI

The candidate adds a disposable CI gate for real 237/253 installs, a constructed partial-field state,
normal and repeated upgrades, populated full uninstall and operational residue checks. The gate is
confirmed by corrected candidate/main CI. See [the exact histories and limits](28_PRODUCTION_EXIT_AUDIT.md).

## Full-uninstall native-completion ownership

The uninstall hook clears native completion after its gradebook work and also when there are no grade items,
while Video Learning Tool course modules still exist. The positive registered module id scopes the delete; missing
identity is a no-op, and foreign modules are untouched. The initial 254 CI demonstrated the orphan-completion
residue in the full core uninstall on both branches. The failed check stays in place; corrected candidate/main CI passes all three lineages on both jobs.
Actual254 server acceptance is blocked by helper PHPCS; the second helper/CI correction needs new evidence.

## 1.7.274: copies and optional Forum references

Forum resolution runs in the structure step after_restore hook after all activity mappings exist, including backups without user data. A missing mapping falls back to the existing compatible Forum only when Moodle reports the same site and original/destination course IDs match. Missing, incompatible or foreign-course targets stay disabled with a restore warning. Raw source IDs are never temporarily installed as active links. Native duplicate/course/partial restore regressions are added; execution on274 CI is pending. No schema or data migration runs. Previously misconfigured copies require manual correction from their intended original.
