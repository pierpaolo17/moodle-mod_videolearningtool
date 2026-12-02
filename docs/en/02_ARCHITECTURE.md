# Architecture

## Authenticated provider diagnostic boundary

`provider_connection` owns inert local readiness. `microsoft_graph_probe` validates
targets/readiness/Microsoft identity endpoints before acquiring the core system client.
`microsoft_graph` owns the fixed-host metadata GET, bounded transport, response checks
and scalar allowlist. The new CLI is an explicit administrator/server operation,
not an AJAX endpoint or learner player path. OAuth state stays in core; activity data
is untouched. [Protocol and limits](30_MICROSOFT_GRAPH.md).

## Layers

1. **Moodle entry points** — `view.php`, report pages, forms and lifecycle callbacks perform access checks and prepare server-owned state.
2. **Domain services** — classes under `classes/local/` implement tracking, analytics, scope resolution, privacy-safe export, timed text, integrity and acknowledgement logic.
3. **External services** — `classes/external/` expose nine AJAX write functions through `db/services.php`; shared validation is centralised in `external\helper`.
4. **Player adapters** — `html5_player.js`, `player.js` (YouTube) and `vimeo_player.js` translate provider callbacks into the shared tracking/study-tool contract.
5. **Shared AMD core** — API transport/retry, tracker lifecycle, interval state, reactions, notes, bookmarks, transcript, acknowledgement, focus guard, status and UI modules.
6. **Persistence** — seven XMLDB tables plus Moodle File API areas and the core gradebook.
7. **Reporting** — per-student report, course dashboard, teacher dashboard and instance/cross-course Analytics with data-format exports.

## Form validation boundary

`mod_form.php` retains validation that depends on draft files, database state or course context. Pure submitted-value
policy belongs to `classes/local/form_validation.php`. Its scalar aggregator preserves error order while delegating
completion percentage, bounded integer fields, reaction-rule dependencies and optional preset JSON to focused
private validators. Custom completion enablement similarly combines three explicit predicates: percentage requires
a duration and positive percentage; reaction rules require reactions to be enabled; acknowledgement requires both
the feature and its completion flag. Suffixed Moodle completion fields fall back to their unsuffixed values.

## Form construction boundary

`form_playback_settings` builds site-controlled playback defaults, the lock notice and rate-limit choices
at their existing position between duration and additional player behaviour. Its single public entry point uses
the original course capability; exactly seven fields are frozen when override permission is missing. Resume and
maximum playback rate keep their existing editable state, while false/empty site defaults remain distinct from zero.
`form_reaction_settings` builds general reaction controls, the safe context-bound notice editor, cluster
window and preset selector. Its row entry point adds each row's fields, icon picker and then the original
visibility rules using the supplied index and file-manager options. Completion locks follow all rows using
the actual count and course completion capability. The activity form retains count selection, the 4-to-30-row
bounds, no-submit Add reaction button, upload-filter registration and preset AMD registration.

`form_definition` retains nine public construction entry points for duration, additional player behaviour,
caption/timed-text fields, HTML5 controls, speed choices, CSV, Forum, integrity and acknowledgement groups.
The Forum group uses the shared course/type/deletion-filtered options, including status labels and an explicit
placeholder for an unavailable saved destination. Acknowledgement fields retain timing choices, defaults,
dependencies and the activity context with file attachments and trusted HTML disabled in the editor.
The CSV group receives the effective module/course context, retains delimiter inheritance and flat checkbox
names, and uses the existing CSV APIs to show identity fields read-only when Moodle permissions exclude them.
Integrity controls keep disabled defaults and display the effective site focus policy, grace and pause bounds
through the existing integrity APIs. Their construction sits between personal study tools and acknowledgement;
policy calculation and runtime focus/tracking remain with their existing owners.
The activity form keeps submitted validation and the final section-expansion policy.

## Media input parsing boundary

Server-side YouTube and Vimeo URL handling starts in `locallib.php` with one provider-neutral HTTPS normaliser.
It rejects line breaks, missing hosts and non-HTTPS schemes, then canonicalises host, path and query representation.
Provider extractors apply their own explicit host and path allowlists only after that step. YouTube identifiers pass
through a dedicated scalar/length/alphabet validator, including values decoded from query strings. Video timestamps
accept numeric seconds or an anchored two/three-component colon grammar; only minute and second components are
bounded to 0–59. Report filters remain stricter and require the colon form before using the shared timestamp parser.

## Configuration and reaction presentation helpers

Procedural helpers in `locallib.php` expose stable public contracts and delegate independent transformations to
named stages. Playback-speed policy separates parsing, cap selection, filtering and the mandatory `1.0` guarantee.
TinyMCE emoji loading separates file access from source parsing; unusable or HTML-image entries never enter the
catalogue and an empty result uses the local fallback. The reaction picker composes independent header, type-tab and
catalogue-body renderers. All markup continues through `html_writer`, so splitting presentation code does not create
a raw-HTML input path.

## Reaction write boundary

`classes/external/save_reaction.php` owns the stable AJAX contract, request validation, watched-position and burst
guards, the per-user/activity lock, the exact duplicate predicate and canonical insert. Once that row exists,
`classes/local/reaction_write_service.php` owns cache invalidation, non-fatal Moodle event delivery, the single
aggregate read and non-fatal completion refresh. The collaborator returns only the aggregate count, completion
state and bounded warnings needed by the external service to build its unchanged response. This boundary prevents
post-write framework dependencies from accumulating in the public endpoint without moving any security or
concurrency decision outside it.

## Teacher-report support boundaries

`classes/local/report_time_filter.php` owns report-date boundaries, structured hour/minute/second request parsing,
legacy colon-form compatibility and accessible duration-control markup. Its parser keeps submitted-component
detection, digit validation, normalisation and minute/second bounds in explicit stages; parameter names, empty-value
semantics, timezone handling and validation exceptions are unchanged. `classes/local/report_analytics_query.php`
owns capability-safe Analytics, provider and current-acknowledgement SQL construction, while
`classes/local/report_event_query.php` owns event and learner-discovery SQL construction. Each query service exposes
seven focused public contracts. `classes/local/report_support.php` retains seven presentation, option, highlight and
reaction-clustering contracts, while `classes/local/report_aggregation.php` owns two deterministic pure stages.
Teacher Analytics presentation is also divided by responsibility: `report_view` owns shared methodology, privacy
warnings and download controls; `report_timeline_view` owns intervals, charts, legends and reaction clusters;
`report_summary_view` owns reaction, bookmark and acknowledgement summaries; and `report_integrity_view` owns the
three explicit integrity states. These four services contain presentation only and do not select or aggregate data.
Within the timeline owner, heatmap bins and markers, retention privacy state, grid, contiguous paths and point
markup are named private stages. Suppressed bins still split retention paths and never disclose hidden values.
Within the summary owner, acknowledgement display values and notices are separate private stages that apply the
same full-summary and progress-only suppression decisions before markup is returned.
`analytics_table_export` builds combined downloads through separate private stages for timeline padding, ordered
reaction/bookmark/integrity summaries and acknowledgement values. The public export contract owns the selected
column counts and preserves one row width, display order and privacy policy across CSV, Excel and ODS.
Analytics viewer drops are discovered only across contiguous visible bins, so a
suppressed or unavailable bin remains a privacy boundary. Completed reaction clusters are ordered separately after
their window, student set and safety-limit state have been finalised. These separations change no controller input,
capability scope, privacy rule or returned report shape.

## Player contract

Each adapter must provide reliable current time, duration, play/pause, seek, rate and end callbacks. Shared modules never assume identical provider behaviour. Programmatic resume, replay and blocked-seek correction are distinguished from user seek. YouTube and Vimeo SDK limitations are handled explicitly.

## Data model

- `videolearningtool`: activity configuration.
- `videolearningtool_seg`: append-only watched segments.
- `videolearningtool_state`: merged intervals, progress and completion per user/activity.
- `videolearningtool_react`: configured reaction definitions.
- `videolearningtool_reactev`: standard reactions, personal notes and private bookmarks, distinguished by `notetype`.
- `videolearningtool_integrity`: bounded diagnostic signals.
- `videolearningtool_acknowledge`: versioned acknowledgement confirmations and progress snapshots.

Ordinary presentation and participation code reads active reaction definitions through
`videolearningtool_get_reactions()`. Lifecycle operations that must preserve historical event references use the explicit
`videolearningtool_get_all_reactions()` contract, which also returns soft-deleted definitions. The two scopes are separate
APIs rather than a boolean mode on one function, so callers state their data-retention intent directly.

Timed-text storage likewise has explicit scopes. The standard `timed_text` lookups read only the dedicated
`transcripts` and `chapters` areas. Separately named compatibility methods first prefer those canonical resources
and then fall back to the historical `subtitles` area for migrated uploaded-video activities. `view.php` selects
that compatibility contract only when the legacy caption source exists.

## Identity and scope

Course-module context and Moodle capabilities are authoritative. `mod/videolearningtool:participate` explicitly identifies users whose learner telemetry and personal study tools may be written; report access is independent. Group visibility is resolved with the effective activity group mode. Cross-course Analytics recomputes participation, report and group scope for every included activity and identifies the same technical video by provider id, uploaded-file content hash or a canonical external URL. `analytics_scope` owns the stable public identity and group contracts, while `analytics_scope_matcher` owns candidate SQL, source-specific identity predicates, canonical external-URL filtering, per-module report capability checks, current-instance fallback and deterministic current-first ordering. External URL identity has one public contract; private authority, path and query normalisers make its default-port, separator, fragment and query-order rules explicit.

## Playback ledger trust boundary

A provider PLAY event opens a zero-credit server handshake through `mod_videolearningtool_start_playback`. Segment requests then earn cumulative credit only from elapsed server time at an allowed playback rate. Each request has a persistent idempotency identifier protected by a unique database index; retries reuse the stored result instead of inserting another raw segment. `intervaljson` remains a bounded transport representation, while exact unique coverage is recalculated from validated raw rows when the cap is reached.

## Privacy architecture

Collection is feature-gated. Instance Analytics expose exact aggregates only to viewers with individual-report access inside Moodle capability/group scope; aggregate-only viewers retain the configured minimum-user threshold. The separate course and teacher dashboards keep their existing capability/privacy behaviour pending dedicated review. Bookmark labels are owner-only. Personal note text is visible to the owner and may be visible/exportable to authorised report viewers when notes are enabled; note text is excluded from aggregate Analytics. Privacy export streams large collections in bounded chunks. Erasure and scheduled retention delete personal rows rather than retaining deterministic pseudonyms. `videolearningtool_state` is derived personal data and is rebuilt only from retained server-validated segments and retained completion inputs. User-data backup excludes expired rows and derived state; restore reapplies the destination retention policy and rebuilds state after Moodle completion restore. Activity configuration files are removed by the normal activity-deletion lifecycle, not by learner-data erasure.

## Accessibility architecture

Controls have keyboard operation and accessible names; dynamic status uses live regions; reduced-motion and forced-colour modes are supported; the poster overlay exposes its Play control to assistive technology. The default focus policy uses document visibility rather than raw window blur for automatic pausing. VTT chapter buttons share the explicit focus-visible contract and retain an active-state outline in forced-colour mode.

## Generated assets

`amd/src` is canonical. `amd/build` and source maps are generated artifacts and must only change after a real Moodle build.
