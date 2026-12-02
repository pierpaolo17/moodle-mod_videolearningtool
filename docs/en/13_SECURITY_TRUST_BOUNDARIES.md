# Security and trust boundaries

## Site source enforcement

The source policy is enforced before activity saves, player output/viewed completion,
local media delivery and new authenticated telemetry. Administrator/teacher roles
do not bypass a disabled source. Owner deletion retains session, participation,
context and ownership checks without requiring an enabled source.
See [source policy](31_SOURCE_POLICY.md).

Video Learning Tool treats the browser and public provider SDKs as untrusted clients. They may request operations and
report state, but only authenticated Moodle services and server-side evidence can advance authoritative progress.

## Request boundary

Every AJAX write is declared in `db/services.php` and implemented in `classes/external/`. The common sequence is:

1. validate external parameters and normalise scalar values;
2. load the course module as `videolearningtool` and its module context;
3. require login and `mod/videolearningtool:participate`;
4. verify activity, course, user and ownership scope;
5. acquire a scoped lock where concurrent writes could race;
6. apply domain validation and write with Moodle DML;
7. return only the declared response shape.

CSRF/session protection is provided by Moodle's authenticated AJAX framework. Direct page actions additionally
use `require_sesskey()` where appropriate. Video Learning Tool's browser-originated write services call the common
`external\helper::require_ajax_sesskey()` boundary before mutation. Moodle lifecycle callbacks (`lib.php`), upgrade,
install/uninstall, backup/restore and Privacy API methods are invoked by trusted core orchestrators rather than as
direct browser actions; adding request-level sesskey checks inside those callbacks would break their core contracts.

Shared procedural include files (`locallib.php` and `db/repairlib.php`) reject direct execution with the standard
`MOODLE_INTERNAL` guard. Direct pages bootstrap Moodle through `config.php` before loading either library. These
side-effect-free definition files do not require that guard under the canonical Moodle coding standard, so the
corresponding `MoodleInternalNotNeeded` exception is deliberately scoped to each guard line. The extra check is kept
as defence in depth; no file-wide coding-standard rule is disabled, and the release-hygiene contract protects both
the guard and the narrow exception scope.

## Playback authority

`start_playback` opens a credit window bound to the current browser playback session. `save_segment` compares
requested media time with elapsed server time, allowed playback rate, current session and existing credit.
Accepted terminal events close the window. Stale, cross-session or over-budget rows cannot increase unique
coverage even if retained for audit.

The server does not infer attention from focus, maximum position or client percentages. Allowed navigation is
not proof that skipped media was watched.

## Interaction timestamps

Reaction, note, bookmark and Forum timestamps must fall within trusted watched evidence or another explicitly
permitted server rule. Clients flush pending progress before an interaction and use the saved server endpoint,
but server validation remains mandatory.

`save_note::execute()` keeps request orchestration separate from its internal stages without moving a guard past the
write boundary. Sesskey, context, participation and feature checks precede plain-text normalisation, duration
clamping, watched-position evidence and the user/activity burst limit. That rate predicate intentionally omits the
playback session id, so parallel tabs cannot multiply the allowance. Only then is the canonical note row inserted;
event-delivery and truncation warnings do not roll back an otherwise valid personal note.

`save_reaction::execute()` follows the same ordering discipline while retaining reaction-specific concurrency.
Validation, sesskey, context, participation and feature checks precede active-reaction lookup, media-duration
clamping, watched evidence and the cross-session burst predicate. A user/activity Moodle lock then encloses the
exact duplicate query and insert. Failure to acquire the lock and duplicate clicks are successful soft ignores;
only an inserted row reaches the focused `reaction_write_service`, which preserves cache invalidation, event
delivery, aggregate counting and completion refresh in that order. Event
and completion failures return bounded warnings without turning a committed reaction into a failed write.

## Permissions and ownership

- participation is independent from report access;
- personal delete actions can affect only the current user's records;
- aggregate and individual report/export permissions are separate;
- course/module context and Moodle group/cohort scope constrain reads;
- only compatible same-course Forums can be linked;
- teachers need dedicated override capabilities to bypass site player/completion defaults.

## Data minimisation and output safety

Output uses Moodle escaping/formatting APIs. `html_writer` produces already escaped structural markup; generated
tables and links are emitted directly rather than being passed through content filters or escaped a second time.
File delivery uses Moodle file areas and contexts. SQL uses DML placeholders and parameter arrays. Dynamic `IN`
clauses are accepted only as paired SQL fragments and parameters returned by Moodle DML helpers such as
`get_in_or_equal()`. Aggregate Analytics excludes personal note/bookmark text and applies privacy masking unless
the viewer has individual access. Integrity events are bounded and diagnostic.

## External limits

YouTube/Vimeo availability, cookies, consent and iframe behaviour are external. UI restrictions such as
Picture-in-Picture prevention are best effort. Security decisions therefore rely on server-side credit and Moodle
permissions, not on assuming complete control of an external player.

## Attention interval configuration

Only the saved teacher-controlled duration and activity overrides determine attention bounds. Browser/provider metadata does not change the denominator or effective server configuration. The existing learner switch gates the client control. Attention prompts and their optional diagnostics never grant playback credit or alter grades/completion. Raw form validation rejects fractions, out-of-range values and inverted explicit pairs; import normalisation is defensive.

## Watched-evidence settings and their actual scope

These are separate existing policies; this documentation change does not alter them:

- Notes and reactions require a server-validated watched timestamp. With `strictsessionvalidation` enabled,
  their evidence must match the current playback session. When disabled, historical evidence may be used.
- Notes pass `validationfallbackdays` to that historical lookup. Reactions call the same validator without
  an age argument, so that setting does not impose an age filter on reaction history.
- Bookmarks and learner Forum video links first use their own historical watched-evidence lookup, with
  `validationfallbackdays`, even when strict note/reaction session validation is enabled.
- The age filter checks the creation time of a retained segment or the modification time of retained
  aggregate state. It is not an independent expiry timestamp for each interval inside that state.
- A value of 0 disables this age filter only. Retention/deletion and watched-position checks still apply;
  deleted evidence is not recreated. Same-session evidence is checked separately for notes/reactions.

See `tracker::has_watched_videotime()` / `has_watched_videotime_any_session()` and the note, reaction,
bookmark and Forum callers. Allowing seek navigation or a playback-start row alone does not authorise an
unwatched timestamp. This source review does not add a live-playback shortcut or change accepted evidence.

## Per-student report reset authorisation

The reset POST requires full report access, `mod/videolearningtool:managereactions`, a valid sesskey and a learner
inside the viewer's scope before deletion. This matches the existing button gate. Viewing permission alone
does not authorise reset. The technical capability/role grants remain unchanged; activity reaction editing
continues to use Moodle's separate activity-editing permission. Read-only reports, grades, ownership, group
scope and all other mutation paths retain their existing rules. The direct-POST denial and authorised reset
scenarios are candidate regressions awaiting native CI; see the [current review](27_LANGUAGE_REVIEW.md).

## Standard Moodle course reset

Selecting Video Learning Tool learner-data reset now enters through the canonical `videolearningtool_reset_userdata()`
callback and delegates to the retained `videolearningtool_reset_course_userdata()` implementation. The option
`reset_videolearningtool_userdata` remains off by default. It clears learner records/grade values in the selected
course and retains activity configuration, reactions and shared files. Moodle separately controls native
completion reset. The core reset page enforces `moodle/course:reset`; report-reset management permission
is a separate route and is unchanged. See the [integration evidence](28_PRODUCTION_EXIT_AUDIT.md).
