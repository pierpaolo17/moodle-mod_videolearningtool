# Runtime flows

## Site source availability

Administrators can independently enable YouTube, Vimeo and local HTML5/uploaded
media. All three default to enabled, including upgraded sites with no stored flags.
Disabled sources cannot be selected for new activities or used for playback/new
tracking. Existing records and reports are retained. The editing form identifies
an existing disabled source without silently replacing it.
See [site source policy and optional integrations](31_SOURCE_POLICY.md).

## Activity view and player boot

`view.php` requires the activity, verifies `mod/videolearningtool:view`, loads the user state and teacher-supplied files, resolves site/instance policies and writes a JSON configuration element. It then initialises exactly one adapter: HTML5, YouTube or Vimeo. Shared modules attach status, progress, interval bar, reactions, notes, bookmarks, transcript, chapters, forum and focus controls.

## Segment tracking

Provider callbacks update a shared tracker. A PLAY event first calls `mod_videolearningtool_start_playback`, which establishes a server timestamp without granting watched time. After the handshake succeeds, active playback opens a bounded segment. Each segment has one request identifier generated before transport retries; `mod_videolearningtool_save_segment` reuses an identical persisted result and rejects identifier reuse with different data. The service validates context, `mod/videolearningtool:participate`, allowed speed, forward frontier and cumulative server-time credit. `local\tracker` stores the raw request, merges validated intervals into `videolearningtool_state`, preserves exact monotonic unique coverage beyond the compact 500-interval representation, recalculates percentage/completion and emits events only once. Aggregate coverage also applies two bounded playback-boundary corrections: an initial interval beginning no more than 0.25 seconds after zero is treated as handshake instrumentation delay, while only a server-validated segment closed with `ended` may bridge a provider-duration tail of at most 1.25 seconds. Raw segment timestamps are never rewritten, and recalculation applies the same rules to historical evidence. Lifecycle hooks flush on pause, end, visibility changes and unload using AJAX or a constrained beacon fallback.

## Seek, resume and replay

User seek is checked against forward/backward policy. Before any accepted or blocked seek, the adapter snapshots only the segment that was actually played up to the trusted pre-seek position; the skipped gap is never credited as continuous viewing. A blocked forward seek returns to the latest allowed point and may use the configured recovery speed. While rollback is settling, Forum/reaction/note/bookmark interactions use the last trusted timestamp rather than the transient forbidden provider position. Resume and report replay are programmatic seeks and are tagged separately to avoid false integrity events. Transcript, chapter, note and bookmark replay use the same adapter seek policy.

## Reactions, notes and bookmarks

Reaction definitions are configured inside one collapsible Reactions section. The feature defaults to off and enabling it requires at least one complete active definition. The form renders at least four editable rows, keeps one spare row after existing active definitions and can be expanded with **Add reaction** up to the established cap of 30. Reaction controls and personal history appear only when both the feature and a definition are present. Users with `mod/videolearningtool:participate` can activate them while the player is playing or paused; before each interaction the client flushes current progress and uses the saved endpoint returned by the server. Reaction, note, bookmark and Forum timestamps are accepted only when covered by server-validated watched evidence; forward-seek permission never makes a `playstart` row authoritative. Report access is independent: dual-role participants remain interactive, while ordinary staff without the participation capability receive a disabled preview and cannot persist learner telemetry. Notes, bookmarks and Forum remain independently controlled by their own enablement and destination settings. The reaction service applies request and feature validation before active-definition lookup, duration clamping, watched-position evidence and a ten-in-ten-seconds burst limit shared across browser sessions. A per-user/activity lock serialises the exact duplicate predicate and insert; lock contention and duplicate clicks are successful soft ignores. After persistence, the focused `reaction_write_service` collaborator preserves the order cache invalidation, non-fatal Moodle event, one aggregate read and non-fatal completion refresh; the external service then maps those results to the unchanged response. The note service applies its guards in a fixed pipeline: plain-text normalisation and configured truncation, duration clamping, watched-position evidence, a five-in-ten-seconds rate limit shared across browser sessions, canonical persistence, then the dedicated Moodle event and non-fatal warnings. The bookmark service follows the corresponding explicit pipeline: bounded plain-text label, duration clamping, previously watched or current-session evidence, a ten-in-ten-seconds rate limit shared across browser sessions, canonical persistence and the dedicated Moodle event. External services enforce feature enablement, learner scope, ownership and maximum lengths. Deleted records retain a bounded tombstone until retention/erasure; private text is never copied into teacher aggregates.

## Timed text

Teacher-uploaded WebVTT is parsed by `local\timed_text`. Native YouTube/Vimeo captions stay inside the provider and are not searchable by Video Learning Tool. Searchable transcript tracks and chapter VTT are separate File API resources. Their canonical lookup methods never inspect the historical subtitle area. When an uploaded-video activity still has that legacy caption file, `view.php` selects explicitly named compatibility methods that prefer the dedicated resources and use the subtitle only when the corresponding canonical area is empty. Language choice, search, active-cue highlighting and chapter navigation run in the shared timed-text module.

## Focus and integrity

`focus_guard` applies enabled controls. Hidden-document pause is the accessibility-oriented default. Window blur is delayed and only pauses in strict policy. Random pauses receive `random_pause_policy::activity_bounds()` from `view.php`: bounded thirds of saved duration with independent teacher overrides, or site fallback for duration zero. Recognised learner/player actions restart the unchanged timer. Allowed diagnostic events are written through `save_integrity_event`; the server rate-limits and validates their type.

## Acknowledgement

The statement version is a hash of current text/format/timing. The POST form is protected by `sesskey`. In “video end” mode, client controls enable only after the final segment is saved and the server independently verifies the persisted end position. The confirmation stores the current hash, timestamp and immutable progress snapshot, then refreshes completion/state. Changing the statement or timing requires a new confirmation.

## Reports and exports

Per-student reports may include identity, progress, reactions, acknowledgement date/snapshot and diagnostic counts only with individual-report access. Aggregate-only activity viewers cannot filter by learner and keep the configured minimum-user masking. Course and teacher dashboards aggregate accessible activities. The course dashboard uses separate renderers for text-only percentages and percentages with an accessible compact coverage bar. Instance Analytics uses exact bins and event summaries only when individual-report access covers the whole selected scope; otherwise it applies the configured threshold. Aggregate CSV/Excel/ODS downloads preserve that same privacy level. Their heading builder has explicit standard and event-summary entry points, so the selected export shape is visible at the call site. Row construction then pads timeline rows, appends reaction/bookmark/integrity summaries in display order and finally appends the acknowledgement row; every stage receives only already privacy-safe aggregate values. Individual CSV exports require the dedicated individual-export permission and explicit confirmation where personal data is present.

## Privacy, retention and deletion

Privacy export streams each record family in bounded chunks. User/context erasure calls `privacy_manager`; activity deletion and reset remove the corresponding records. The scheduled task deletes expired granular rows, rebuilds `videolearningtool_state` from retained trusted evidence, clears stale playback credit and synchronises custom completion. No deterministic pseudonymous copy is kept. User-data backup includes only positive-user rows inside the source retention window and omits derived state. Restore applies the destination retention policy, remaps users and rebuilds state after Moodle course-module completion has been restored.

## Activity-form duration suggestion

1. The teacher selects YouTube, Vimeo or a local upload and supplies the source.
2. `mod_videolearningtool/form/duration` validates the source and performs a best-effort metadata probe: YouTube IFrame API, Vimeo Player SDK, or same-origin HTML media metadata for the Moodle draft file.
3. The proposed seconds are written only into the teacher-editable form field and announced through a polite live status region. A manual edit is preserved; changing the source starts a new proposal.
4. `videolearningtool_add_instance()` or `videolearningtool_update_instance()` stores the reviewed form value. Only this saved value is authoritative for percentage, completion and end-gated acknowledgement. Learner player metadata cannot update it.
5. When metadata is unavailable, the field remains manual and `0` keeps percentage-dependent functions disabled. Provider-reported duration can differ slightly from the visible whole-second timer; the saved teacher value remains authoritative, while a validated natural end has only the bounded tail tolerance described in Segment tracking.

### Learner interaction layout

The learner page keeps active controls visible and saved personal history collapsible. Reactions use a heading followed by a dedicated button row and **My reactions**; the note composer is introduced by **Student notes** and followed by **My notes**; the bookmark composer is introduced by **Student bookmarks**, retains the private-study notice, and is followed by **My bookmarks**. When Forum posting is enabled, **Post in the forum** explains that the learner is sent to the teacher-selected forum to create a post tied to the current video point. Acknowledgement remains after the Forum action but is rendered in the normal document flow rather than inside a card.
