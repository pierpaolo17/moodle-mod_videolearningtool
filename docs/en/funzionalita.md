# User and administrator guide

## 1.7.274: reusable activity settings and clearer CSV choices

Activity copies retain playback speeds, CSV preferences and the linked Forum, including an unrelated later save. CSV choices reflect Moodle read permissions and display a specific reason when unavailable. Site administrators are no longer limited to the identity display list. Ordinary completion recalculation remains; the temporary historical repair checkbox is retired. [Policy and tests](44_ACTIVITY_COPY_CSV_MAINTENANCE.md).


Release266 adds a [private diagnostic preview](37_MICROSOFT_PRIVATE_PREVIEW.md) for the current administrator’s connected work/school account.
The metadata CLI and original-page action retain their own contracts; tracked learner playback
and live Microsoft browser validation remain separate gates.

Release 1.7.264 adds [Connect my Microsoft account](35_MICROSOFT_USER_CONNECTION.md)
to the existing administrator page. It starts core OAuth only after an explicit
protected POST; ordinary diagnostics GET remains local. Native264/265 are accepted; live tenant testing remains pending.

Release 1.7.263 also offers an explicit [original Microsoft page action](34_MICROSOFT_PROVIDER_PAGE.md).
It requires the personal account and a video id. The provider page opens separately;
Video Learning Tool does not credit viewing in that browser tab.

Release 1.7.262 adds an explicit account selector: the existing system account
or the administrator’s own connected Microsoft account. Missing personal access
never selects the shared account. [Setup and limits](33_MICROSOFT_USER_ACCESS.md).

The Microsoft check is also available from the Video Learning Tool site settings.
The page reads local readiness on opening and runs the remote probe only after
an administrator submits the protected form. [Web procedure](32_MICROSOFT_WEB_CHECK.md).

## Site source availability

Administrators can independently enable YouTube, Vimeo and local HTML5/uploaded
media. All three default to enabled, including upgraded sites with no stored flags.
Disabled sources cannot be selected for new activities or used for playback/new
tracking. Existing records and reports are retained. The editing form identifies
an existing disabled source without silently replacing it.
See [site source policy and optional integrations](31_SOURCE_POLICY.md).

## Authenticated Microsoft metadata diagnostics

Administrators can explicitly check drive/video metadata with the core system OAuth
account using `provider_probe.php`. It may refresh core credentials; it does not write
activity/demo data. This diagnostic does not add OneDrive/SharePoint playback.
[Setup, commands and interpretation](30_MICROSOFT_GRAPH.md).

The earlier security sections below describe behaviour accepted in 257/258.
Current release evidence is in [the documentation audit](09_DOCUMENTATION_AUDIT.md).


## 1.7.258: security follow-up

Removal physically erases the owned note/bookmark row. AJAX parameters and responses
remain compatible. Login/context/participation/sesskey checks precede retries: missing ids
are successful no-ops, existing foreign or wrong-type rows are rejected. A Moodle lock
serialises removals and the transaction includes one event without private text. An old
soft-deleted row is erased without duplicating its event.

User backups and Privacy exports exclude removed personal items; restore rejects personal
rows marked deleted in older XML. Active tools and reaction history retain their contracts.
Backup files created before deletion may contain then-active copies: their retention is
separate, and restore cannot infer a later deletion from an older active copy. No general
migration or demo cleanup runs.

Schema recovery moves to upgrade-only db/upgradelib.php. Install/uninstall retain DML
grade repair. Valid uninstall completion contexts use completion_info::delete_all_state;
only orphan module references need scoped completion DML. Ambiguous/orphan pre-production
grade rows retain tested transactional DML: those malformed rows can break the Grade API's
context resolution, so replacing that recovery with runtime grading calls is unsafe.

Controllers use data_submitted() with existing sesskey/capability checks. Analytics downloads
use POST with the selected filters and sesskey in the body; GET downloads are rejected before
their export event/output. The server generates opaque resume keys for site, participating
user, module, source and video identity. YouTube/Vimeo ignore old shared keys and disable
storage with an incomplete identity; HTML5 retains server resume. Browser hints never
become validated viewing evidence. The activity index cleans course-format section HTML
without applying filters twice; this is defence in depth, not a reproduced Tiles XSS claim.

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

## 1.7.258: security review corrections

This release addresses the reviewed settings-authorisation and dashboard privacy gaps.
The save callbacks enforce the same course-level override capabilities as the form before
normalisation, database writes or caption-file changes. Existing locked values are preserved;
new activities use site defaults, including explicit zero and inherited empty choices.
Completion dependencies cannot be disabled with zero duration, disabled acknowledgement,
or removal/reordering of required reaction definitions. Rate limit and resume controls that
the existing form leaves editable retain that contract.

Course and teacher rows require activity aggregate-report access. The effective contributor
floor is resolved per activity: legacy/individual access may request exact values; aggregate-only
access uses at least the configured site threshold, even when a caller requests one. All-time,
period, reaction, note and bookmark summaries use that floor. Suppressed counts display as
hidden rather than zero. Activity SQL batching is retained; new benchmark timings are pending.

Empty manual grades now use a null raw grade through the Grade API for points and scales.
HTML names/options are escaped separately from plain CSV labels and HTML attribute values.
Reaction warnings and the student-facing note visibility notice use all eight language packs.
The note notice explains that authorised individual-report users may read and export notes.

Video page GET no longer creates or repairs the focus exception group. Creation remains in
add/update/restore/upgrade. Full uninstall deletes only groups with the plugin's reserved
idnumber, including when no grade items exist. Grade repair uses a delegated DML transaction
so an interrupted merge/delete rolls back; DDL is not wrapped in that transaction.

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

## 1.7.257: provider connection foundation

This candidate adds a Microsoft OAuth service reference in site settings (default: None), a read-only configuration service and provider_status.php. Credentials remain owned by core. Checks inspect provider type, enabled/service usage, client configuration, HTTPS endpoints/site and the core system-account/scope state. They do not exchange or refresh tokens or contact Microsoft. OneDrive/SharePoint is not yet a selectable video source.

The maintainer now prioritises authenticated sources: OneDrive/SharePoint, Zoom Cloud Recording, then Google Drive; the App comes afterwards. The App-to-browser/HTTPS trial is explicitly skipped. The full multilingual subtitle extension is deferred because it is not bounded reliably to one release across HTML5 and provider overlays. Existing transcripts and captions remain supported. Manual Moodle 5.3 accessibility stays on standby.

Video Learning Tool 1.7.256 is a Moodle activity for delivering video, recording server-validated watched evidence,
supporting study interactions and evaluating completion. Every optional collection feature must be enabled
explicitly. Site policy can restrict which settings a teacher may override.

## Supported media sources

| Source | Teacher input | Player | Notes |
|---|---|---|---|
| Uploaded/HTML5 | Video file in the activity | Native/custom HTML5 controls | Supports optional download, poster and local metadata duration. |
| YouTube | Public YouTube URL or identifier | YouTube IFrame API | Duration is proposed by a bounded, muted form-only probe. Provider availability still applies. |
| Vimeo | Public Vimeo URL or identifier | Vimeo Player SDK | Duration is proposed asynchronously. Provider privacy/network policy still applies. |

The duration stored by the teacher is authoritative for percentages. From 1.7.273, available source metadata
also supplies an upper bound: a greater configured duration blocks saving; equal or shorter values remain
allowed. The source is checked when opening settings and again on Save and display, Save and return to course,
and Cancel, regardless of which settings changed. Cancel warns if necessary and discards changes without saving.
If metadata is unavailable, a warning permits an explicit manual save. Use `0` to disable percentage calculation,
subject to the existing completion dependencies. See [duration validation](43_SOURCE_DURATION_VALIDATION.md).
Player adapters share a contract but have separate implementations and external-provider limits.
The form displays the same value as `HH:MM:SS` and updates that equivalent after automatic detection or manual input.

## Activity configuration

Teachers can configure:

- name, description and standard Moodle availability/group settings;
- source, URL/file, poster and optional download for uploaded media;
- autoplay, loop, initial mute, player width and visible controls;
- rewind and fast-forward steps, forward/backward seek policy and resume;
- available playback speeds, whether the learner can change speed, a maximum rate and the fallback rate
  after a blocked forward seek;
- subtitles, searchable transcripts and chapters using WebVTT files;
- reactions, personal notes, private bookmarks and an optional timestamped Forum action;
- focus/integrity diagnostics and learner acknowledgement;
- learner report visibility, reaction aggregation window and export preferences;
- grade, pass grade and completion conditions.

Site administrators define defaults and may revoke `mod/videolearningtool:overrideplayersettings` or
`mod/videolearningtool:overridecompletionsettings` to enforce central policy.

## Watched progress

Video Learning Tool records playback requests in `videolearningtool_seg`. A browser play event opens a server-authorised
credit window. Later segment writes are accepted for progress only when session identity, elapsed server time,
requested media interval and playback rate remain within the server budget. Rejected rows may be retained as
non-authoritative audit evidence but do not advance watched coverage.

Progress is based on the union of validated media-time intervals, not on wall-clock time or the furthest
position reached. Rewatching an interval does not count twice. A forward jump never fills the skipped gap.
`videolearningtool_state` caches unique coverage, last trusted position and completion state for efficient reads.

## Seek, speed, resume and replay

- Forward and backward seeking can be allowed independently.
- A blocked forward seek returns to the trusted watched frontier and applies the configured fallback speed.
- A permitted forward seek changes navigation but does not retroactively mark skipped seconds as watched.
- Resume uses the saved trusted position and is clamped to valid duration and coverage boundaries.
- Report replay links open a bounded fragment without weakening the normal tracking rules.
- Rate-weighted validation prevents accelerated playback from earning more media time than the server budget.

Provider controls are best effort when the external SDK exposes behaviour outside the plugin's UI. The server
ledger remains the authority for earned progress.

## Reactions

Teachers may start from a preset or define custom reactions with label, description and emoji, Font Awesome,
text or uploaded icon. A reaction can be marked as required for completion. Learners can add or remove their
own reactions at trusted timestamps. Duplicate and burst controls reduce accidental or automated spam.

Reactions are disabled by default. Enabling them requires at least one complete active definition; the form warns
and rejects an empty configuration. The learner controls, player reaction integration, notice and **My reactions**
history are rendered only when both the feature and an active definition are present. Notes, bookmarks and the
Forum action remain independently governed by their own enablement and destination settings.

A Font Awesome value is accepted only when it contains exactly one lowercase `fa-*` icon name and no more than
three reviewed style, family, size, rotation, flip or animation decorators. The complete value is limited to four
tokens and 160 characters and may contain only ASCII letters, digits, spaces and hyphens; every unknown token fails
closed. Form validation and persistence use this same contract.

Completion can require a minimum number of distinct reactions, every enabled reaction type, specific required
types, or a combination. The configured `AND`/`OR` logic applies inside the single composite Video Learning Tool rule.

## Personal notes and bookmarks

Learners can create timestamped personal notes and named bookmarks when enabled. Personal note text can be
read in authorised individual learner reports and included in separately authorised individual exports,
within the permitted learner scope. Bookmark labels and exact timestamps remain private to their owner;
teacher reports expose bookmark counts only.
The learner page keeps the composers visible and places saved histories in native collapsible sections.

Bookmarks can be replayed and exported by their owner. Notes and bookmark labels are excluded from aggregate
Analytics. Deletion is soft at interaction level so reports, retention and restore can preserve consistent
history while respecting current visibility.

## WebVTT text tools

- subtitles/captions are served through Moodle file areas;
- transcripts provide searchable timed cues and seek navigation;
- chapters provide named navigation points;
- a poster can be displayed before playback.

The teacher is responsible for valid, correctly timed and licensed content. Provider-native captions and
uploaded Video Learning Tool VTT files are separate facilities. Dedicated transcript and chapter files take precedence;
the historical uploaded-caption file is used as an explicit compatibility fallback only for migrated activities.

## Timestamped Forum bridge

An activity can link to a Forum in the same course. The learner action opens a composer with a validated video
timestamp and a configurable subject template. Video Learning Tool validates access and timestamp authority, but the
Forum module performs the final discussion write and applies its own permissions, groups and availability.

## Acknowledgement

The teacher may publish a statement that the learner must confirm at any time or only after the validated final
video second. Confirmation stores a hash of the current statement, its instance version, confirmation time and
the viewed coverage snapshot. Editing the statement creates a new current version; an old confirmation does not
satisfy the new one. Acknowledgement can participate in completion.

## Completion and gradebook

The custom Video Learning Tool completion rule may use:

- minimum viewed percentage;
- reaction criteria;
- confirmation of the current acknowledgement;
- `AND` or `OR` composition of the enabled Video Learning Tool criteria.

Moodle can additionally require viewing the activity, receiving a grade or passing the grade. These remain
separate core conditions. The activity header groups the Video Learning Tool logic label before the completion list
without changing rule order, states or semantics. Gradebook supports points, scales and pass grade.

## Reports, Analytics and exports

Depending on capability, Video Learning Tool provides:

- learner self-report;
- activity-level aggregate and individual reports;
- course dashboard across Video Learning Tool activities;
- teacher view across authorised courses;
- same-video Analytics across course/activity contexts;
- reaction timelines and clusters;
- CSV, Excel and ODS aggregate exports;
- individual CSV exports and owner bookmark export.

Aggregate-only access preserves the configured minimum-user privacy threshold and does not permit learner
filtering. Individual access returns exact values only within the viewer's Moodle scope. Optional identity
fields and CSV delimiter can be governed globally or per activity.

## Focus and integrity controls

Optional diagnostics include focus/visibility changes, Picture-in-Picture attempts and random attention pauses.
The default focus policy pauses only when the document is hidden. Strict visible-window blur handling can be
enabled site-wide; membership in the hidden course group `mod_videolearningtool_focus_exception` relaxes strict blur
to hidden-only for authorised learners. It never bypasses hidden-tab handling or server validation.

Integrity events are bounded diagnostic signals, not proof of misconduct. They must be interpreted with
accessibility needs, browser behaviour, assistive technology and the surrounding evidence.

## Privacy, retention and data lifecycle

The Moodle Privacy API declares, exports and deletes learner data. Scheduled retention removes expired granular
records and rebuilds derived state from retained validated evidence. Unlimited retention requires an explicit
administrator confirmation. Backup includes activity configuration and reaction definitions; user data is
included only when requested and only while retained. Restore remaps users, forums and reactions and rebuilds
derived state. Course/activity reset and deletion remove the scoped Video Learning Tool records.

See [`18_PRIVACY_RETENTION.md`](18_PRIVACY_RETENTION.md) and the root `PRIVACY.md` for the exact data contract.

## Accessibility

The interface uses native controls where practical, visible focus indicators, live status regions, accessible
names, keyboard operation, responsive layout and forced-colours support. The current U-020 keyboard and
screen-reader audit is deferred and remains unexecuted; follow the [manual protocol](19_ACCESSIBILITY.md)
before the final production gate. Automated checks do not establish manual accessibility. Public provider
iframes remain subject to the provider's own accessibility behaviour.

## Languages and diagnostics

Eight language packs are maintained with the same keys and placeholders: German, English, Spanish, French,
Hindi, Italian, Polish and Portuguese. Administrators can run the read-only validator and course Analytics
benchmark documented in [`21_CLI_DIAGNOSTICS.md`](21_CLI_DIAGNOSTICS.md).

## Operational limits

- Public YouTube/Vimeo availability, consent, cookies and SDK behaviour are external dependencies.
- A duration of `0` disables percentage calculation; it is not an inferred unlimited duration.
- Picture-in-Picture prevention and external-provider controls are best effort.
- Focus diagnostics cannot establish attention or intent.
- Browser tests use local provider doubles for determinism; perform a real-provider smoke test before a site-wide
  deployment when provider policy or network controls have changed.

For symptom-led checks, see [`20_TROUBLESHOOTING.md`](20_TROUBLESHOOTING.md).

## Teacher attention intervals

Activity attention pauses default to 1/3–2/3 of the saved duration. Teachers can override either bound in seconds; empty/0 keeps it automatic. See the [complete rules](11_INTEGRITY_AND_FOCUS.md#teacher-attention-intervals), including duration zero and operational limits.

## Interaction-validation policy scope

The same-session setting governs notes/reactions. Historical-age limits are used by notes, bookmarks and
learner Forum links; reactions do not apply that age window. These existing distinctions are detailed in
[security and trust boundaries](13_SECURITY_TRUST_BOUNDARIES.md).

## Current reset and review scope

Per-student reset now enforces the management capability on the server as well as in the UI; see
[permissions](16_ROLES_CAPABILITIES.md#per-student-report-reset-authorisation). The assisted language review
covers all 997 keys in eight packs; it is not native sign-off. Eight manual PASS are reported for
1.7.248/Moodle 5.0/Academi/Windows 11/Chrome/NVDA; 5.3 manual coverage remains unrecorded. Candidate gates
are pending, with expected PHPUnit 379/4076 and Behat 52/1154. Existing web/App work precedes the agreed
multilingual VTT subtitle phase, then authenticated foundation and OneDrive/SharePoint, Zoom and Google Drive.

## Saved Microsoft reference check (275)

Site administrators can open the existing diagnostic from a saved activity without copying ids. Only saved settings are used; personal identity and site/course permission checks remain. [Workflow and limits](45_MICROSOFT_ACTIVITY_CHECK.md).

Release **1.8.0**, 30 November 2026: [release and upgrade notes](46_RELEASE_1_0_0.md).
