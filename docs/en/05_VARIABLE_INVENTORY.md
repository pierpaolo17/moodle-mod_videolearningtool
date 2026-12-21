# Data and configuration inventory

## Source availability settings

| Key | Default | Scope |
|---|---|---|
| `enableyoutube` | `1` | YouTube selection, playback and new tracking. |
| `enablevimeo` | `1` | Vimeo selection, playback and new tracking. |
| `enableupload` | `1` | Local HTML5 selection, media delivery and new tracking. |

Missing values also mean enabled. Malformed stored values do not enable a source.
These site settings are not part of activity backup data. See [source policy](31_SOURCE_POLICY.md).

This document records persistent fields and public configuration contracts. Local implementation variables remain documented by source type declarations, DocBlocks and JSDoc.

`db/install.xml` declares 22 stable XMLDB foreign keys for `videolearningtoolid`, `courseid`, `cmid`, `userid` and the main
`course` field. Moodle generates an exact backing index for each declaration but no physical referential constraint
or cascade. `linkedforumid` and `reactionid` remain conditional application references because `0` is valid. The
exact relationship classification and validator contract are documented in
[`../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md`](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md).

## XMLDB tables

### `videolearningtool`

Main table for videolearningtool instances

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `course` | `int`(10) | NOT NULL; default `0` |  |
| `name` | `char`(255) | NOT NULL |  |
| `intro` | `text` | nullable |  |
| `introformat` | `int`(4) | NOT NULL; default `0` |  |
| `youtubeurl` | `text` | nullable |  |
| `videoid` | `char`(32) | nullable; default `` |  |
| `videosource` | `char`(20) | NOT NULL; default `youtube` | youtube \| vimeo \| upload |
| `videourl` | `text` | nullable | Vimeo URL or upload filename reference |
| `microsoftreference` | `text` | nullable | Optional Microsoft identity and local service binding |
| `playbackspeeds` | `char`(100) | nullable; default `` | Comma-separated allowed speeds; empty = site default |
| `autoplay` | `int`(1) | NOT NULL; default `0` | Start video automatically |
| `loopenabled` | `int`(1) | NOT NULL; default `0` | Loop video when ended |
| `startmuted` | `int`(1) | NOT NULL; default `0` | Start video muted |
| `allowdownload` | `int`(1) | NOT NULL; default `0` | Show download control (upload source only) |
| `html5controls` | `char`(255) | nullable; default `` | Comma-separated list of HTML5 player controls; empty = site default |
| `playerwidth` | `int`(5) | NOT NULL; default `0` | Max player width in px; 0 = use site default |
| `rewindstep` | `int`(3) | NOT NULL; default `0` | Rewind seconds per click; 0 = use site default |
| `fastforwardstep` | `int`(3) | NOT NULL; default `0` | Fast-forward seconds per click; 0 = use site default |
| `captions` | `int`(1) | NOT NULL; default `0` | Enable captions/subtitles |
| `captionslang` | `char`(10) | nullable; default `` | Default caption language code (e.g. it, en) |
| `durationseconds` | `number`(10) | NOT NULL; default `0.000` |  |
| `showcontrols` | `int`(1) | NOT NULL; default `1` |  |
| `disablekeyboard` | `int`(1) | NOT NULL; default `0` |  |
| `showfullscreen` | `int`(1) | NOT NULL; default `1` |  |
| `allowseekforward` | `int`(1) | NOT NULL; default `1` |  |
| `allowseekbackward` | `int`(1) | NOT NULL; default `1` |  |
| `allowplaybackratechange` | `int`(1) | NOT NULL; default `1` |  |
| `resumeplayback` | `int`(1) | NOT NULL; default `0` | Resume playback from last saved position |
| `maxplaybackrate` | `int`(4) | NOT NULL; default `0` | Max playback rate in centesimal (0=no limit, 150=1.5x, 200=2x) |
| `blockedseekplaybackrate` | `int`(4) | NOT NULL; default `50` | Playback rate after blocked forward seek in centesimal (50=0.5x, 100=1x) |
| `showtranscript` | `int`(1) | NOT NULL; default `0` | Show the interactive VTT transcript panel for supported video sources |
| `showchapters` | `int`(1) | NOT NULL; default `0` | Show the VTT-based chapter navigation bar for supported video sources |
| `studentnotesenabled` | `int`(1) | NOT NULL; default `0` | Allow students to write personal timestamped notes while watching |
| `bookmarksenabled` | `int`(1) | NOT NULL; default `0` | Allow students to save private named bookmarks at watched timestamps |
| `integrityindicatorsenabled` | `int`(1) | NOT NULL; default `0` | Record privacy-safe diagnostic integrity signals |
| `pauseonfocusloss` | `int`(1) | NOT NULL; default `0` | Pause when the page is hidden; window-focus behaviour follows the site accessibility policy |
| `preventpictureinpicture` | `int`(1) | NOT NULL; default `0` | Best-effort prevention of Picture-in-Picture playback |
| `randomfocuspauses` | `int`(1) | NOT NULL; default `0` | Pause playback after a random active interval to prompt learner attention |
| `randompauseminseconds` | `int`(4) | NOT NULL; default `0` | Attention-pause seconds; 0 = dynamic automatic value from saved duration/site fallback |
| `randompausemaxseconds` | `int`(4) | NOT NULL; default `0` | Attention-pause seconds; 0 = dynamic automatic value from saved duration/site fallback |
| `acknowledgementenabled` | `int`(1) | NOT NULL; default `0` | Require an explicit learner acknowledgement for the configured statement |
| `acknowledgementtext` | `text` | nullable | Teacher-authored acknowledgement statement |
| `acknowledgementformat` | `int`(4) | NOT NULL; default `1` | Text format for acknowledgement statement |
| `acknowledgementtiming` | `int`(1) | NOT NULL; default `0` | 0=confirmation at any time; 1=confirmation only after the final video second |
| `ackposition` | `int`(1) | NOT NULL; default `0` | 0 = page bottom; 1 = below player |
| `teachervisibility` | `int`(1) | NOT NULL; default `0` | 0 = hidden; 1 = immediate; 2 = after completion |
| `teachercontent` | `text` | nullable | Teacher-authored content with embedded file URLs |
| `teachercontentformat` | `int`(4) | NOT NULL; default `1` | Moodle text format |
| `completionacknowledgement` | `int`(1) | NOT NULL; default `0` | Use current acknowledgement as a custom completion condition |
| `forumpostingenabled` | `int`(1) | NOT NULL; default `0` | Allow students to compose a forum discussion from the current video time |
| `linkedforumid` | `int`(10) | NOT NULL; default `0` | Linked forum instance id in the same course |
| `forumsubjecttemplate` | `text` | nullable | Forum discussion subject template with {timestamp} and {activity} placeholders |
| `csvdelimiter` | `char`(20) | NOT NULL; default `inherit` | CSV delimiter override: inherit, comma, semicolon, section, hash or pipe |
| `csvexportfields` | `text` | nullable | Comma-separated optional context and identity fields included in CSV exports |
| `countbyvideotime` | `int`(1) | NOT NULL; default `1` |  |
| `completionpercent` | `int`(3) | NOT NULL; default `0` |  |
| `reactionsenabled` | `int`(1) | NOT NULL; default `0` |  |
| `reactionsrequired` | `int`(1) | NOT NULL; default `0` |  |
| `minreactions` | `int`(10) | NOT NULL; default `0` |  |
| `requireallreactiontypes` | `int`(1) | NOT NULL; default `0` |  |
| `completionlogic` | `char`(10) | NOT NULL; default `and` |  |
| `clusterwindow` | `int`(3) | NOT NULL; default `30` |  |
| `showstudentreport` | `int`(1) | NOT NULL; default `1` |  |
| `showreactionnotice` | `int`(1) | NOT NULL; default `1` |  |
| `reactionnoticeformat` | `int`(4) | NOT NULL; default `1` |  |
| `reactionnotice` | `text` | nullable |  |
| `grade` | `int`(10) | NOT NULL; default `0` | 0=no grade, >0=max points, <0=scale id (negative) |
| `gradepass` | `number`(10) | NOT NULL; default `0.00000` | Minimum grade to pass (gradepass in gradebook) |
| `showgradeto` | `int`(1) | NOT NULL; default `0` | 1=show grade to student in view.php |
| `timemodified` | `int`(10) | NOT NULL; default `0` |  |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_seg`

Playback requests and server-validated watched segments

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `courseid` | `int`(10) | NOT NULL; default `0` |  |
| `cmid` | `int`(10) | NOT NULL; default `0` |  |
| `userid` | `int`(10) | NOT NULL; default `0` |  |
| `videoid` | `char`(32) | NOT NULL |  |
| `sessionid` | `char`(64) | NOT NULL |  |
| `requestid` | `char`(64) | NOT NULL | Idempotency identifier generated once per browser request |
| `wallclockstart` | `int`(10) | NOT NULL; default `0` | Diagnostic start: bounded browser time for playback segments, server time for playstart; not the credit clock |
| `wallclockend` | `int`(10) | NOT NULL; default `0` | Diagnostic end: bounded browser time for playback segments, server time for playstart; not the credit clock |
| `videotimestart` | `number`(10) | NOT NULL; default `0.000` |  |
| `videotimeend` | `number`(10) | NOT NULL; default `0.000` |  |
| `playbackrate` | `number`(6) | NOT NULL; default `1.000` |  |
| `endreason` | `char`(32) | NOT NULL; default `unknown` |  |
| `servervalidated` | `int`(1) | NOT NULL; default `0` | Whether the segment passed the server-authoritative playback guard |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_state`

Aggregated unique coverage per user and activity

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `courseid` | `int`(10) | NOT NULL; default `0` |  |
| `cmid` | `int`(10) | NOT NULL; default `0` |  |
| `userid` | `int`(10) | NOT NULL; default `0` |  |
| `videoid` | `char`(32) | NOT NULL |  |
| `lastposition` | `number`(10) | NOT NULL; default `0.000` |  |
| `durationseconds` | `number`(10) | NOT NULL; default `0.000` |  |
| `serverlastactivity` | `int`(20) | NOT NULL; default `0` | Last playback handshake or segment request timestamp in server milliseconds |
| `serverplaybacksessionid` | `char`(64) | NOT NULL; no schema default | Browser playback session currently authorised to consume server credit; runtime writes the inactive empty value explicitly |
| `serverbudgetseconds` | `number`(12,3) | NOT NULL; default `0.000` | Cumulative server-authorised playback-credit budget |
| `servercreditedseconds` | `number`(12,3) | NOT NULL; default `0.000` | Cumulative raw video seconds charged against the server budget |
| `uniquecoveredseconds` | `number`(10) | NOT NULL; default `0.000` |  |
| `completionpercent` | `number`(6) | NOT NULL; default `0.00` |  |
| `intervaljson` | `text` | nullable |  |
| `iscompleted` | `int`(1) | NOT NULL; default `0` | Stored result of the custom Video Learning Tool rule; separate from overall Moodle activity completion |
| `timemodified` | `int`(10) | NOT NULL; default `0` |  |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_integrity`

Privacy-safe diagnostic integrity signals

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `courseid` | `int`(10) | NOT NULL; default `0` |  |
| `cmid` | `int`(10) | NOT NULL; default `0` |  |
| `userid` | `int`(10) | NOT NULL; default `0` |  |
| `videoid` | `char`(32) | NOT NULL |  |
| `sessionid` | `char`(64) | NOT NULL |  |
| `eventtype` | `char`(32) | NOT NULL |  |
| `videotime` | `number`(10) | NOT NULL; default `0.000` |  |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_react`

Configured reactions per activity

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `reactionkey` | `char`(100) | NOT NULL |  |
| `label` | `char`(255) | NOT NULL |  |
| `description` | `text` | nullable |  |
| `icontype` | `char`(10) | NOT NULL; default `emoji` |  |
| `iconvalue` | `char`(255) | NOT NULL |  |
| `requiredforcompletion` | `int`(1) | NOT NULL; default `0` |  |
| `sortorder` | `int`(10) | NOT NULL; default `0` |  |
| `isdeleted` | `int`(1) | NOT NULL; default `0` |  |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |
| `timemodified` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_reactev`

Reaction click events

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `courseid` | `int`(10) | NOT NULL; default `0` |  |
| `cmid` | `int`(10) | NOT NULL; default `0` |  |
| `userid` | `int`(10) | NOT NULL; default `0` |  |
| `videoid` | `char`(32) | NOT NULL |  |
| `sessionid` | `char`(64) | NOT NULL |  |
| `reactionid` | `int`(10) | NOT NULL; default `0` |  |
| `reactionkey` | `char`(100) | NOT NULL |  |
| `reactionlabel` | `char`(255) | NOT NULL |  |
| `reactiondesc` | `text` | nullable |  |
| `notetext` | `text` | nullable | Personal note text or private bookmark label; report/owner visibility differs |
| `notetype` | `char`(20) | NOT NULL | Empty=reaction; note=student note; bookmark=private bookmark |
| `videotime` | `number`(10) | NOT NULL; default `0.000` |  |
| `playbackrate` | `number`(6) | NOT NULL; default `1.000` |  |
| `isdeleted` | `int`(1) | NOT NULL; default `0` |  |
| `timecreated` | `int`(10) | NOT NULL; default `0` |  |
| `timemodified` | `int`(10) | NOT NULL; default `0` |  |

### `videolearningtool_acknowledge`

Explicit learner acknowledgements of versioned activity statements

| Field | Type | Null/default | Comment |
|---|---|---|---|
| `id` | `int`(10) | NOT NULL |  |
| `videolearningtoolid` | `int`(10) | NOT NULL; default `0` |  |
| `courseid` | `int`(10) | NOT NULL; default `0` |  |
| `cmid` | `int`(10) | NOT NULL; default `0` |  |
| `userid` | `int`(10) | NOT NULL; default `0` |  |
| `statementhash` | `char`(64) | NOT NULL |  |
| `instanceversion` | `int`(10) | NOT NULL; default `0` |  |
| `viewedseconds` | `number`(10) | nullable | Unique covered seconds at confirmation time; null for legacy confirmations |
| `viewedpercent` | `number`(6) | nullable | Video coverage percentage at confirmation time; null for legacy confirmations |
| `timeconfirmed` | `int`(10) | NOT NULL; default `0` |  |

## Keys and indexes

Every table has a primary key on `id`. Foreign keys generate exact non-unique backing indexes; those generated
indexes are intentionally not duplicated under `<INDEXES>`.

| Table | XMLDB foreign keys | Explicit indexes |
|---|---|---|
| `videolearningtool` | `course → course.id` | `videoid_idx(videoid)` |
| `videolearningtool_seg` | `videolearningtoolid → videolearningtool.id`; `courseid → course.id`; `cmid → course_modules.id`; `userid → user.id` | `vlt_user_idx(videolearningtoolid,userid)`; `session_idx(sessionid)`; `cm_user_idx(cmid,userid)`; `vlt_user_sess_time_idx(videolearningtoolid,userid,sessionid,timecreated)`; unique `vlt_user_request_uix(videolearningtoolid,userid,requestid)` |
| `videolearningtool_state` | same four stable child relations | unique `vlt_user_uix(videolearningtoolid,userid)`; `cm_user_idx(cmid,userid)` |
| `videolearningtool_integrity` | same four stable child relations | `vlt_user_idx(videolearningtoolid,userid)`; `cm_user_idx(cmid,userid)`; `event_idx(videolearningtoolid,eventtype)`; `time_idx(timecreated)` |
| `videolearningtool_react` | `videolearningtoolid → videolearningtool.id` | `vlt_sort_idx(videolearningtoolid,sortorder)` |
| `videolearningtool_reactev` | same four stable child relations | `vlt_reaction_idx`; `user_vlt_idx`; `vlt_user_sess_time_idx`; `vlt_user_del_type_time_idx`; `vlt_user_reaction_del_time_idx`; `vlt_user_note_del_time_idx` (field order is authoritative in `install.xml`) |
| `videolearningtool_acknowledge` | same four stable child relations | unique `vlt_user_hash_uix(videolearningtoolid,userid,statementhash)`; `cm_user_idx(cmid,userid)`; `time_idx(timeconfirmed)` |

The installed non-primary total is 44 indexes: 22 explicit indexes plus 22 exact foreign-key backing indexes.
`cli/validate.php` checks both groups and reports any orphan or semantic context mismatch without writing data.

## Site settings

All keys are stored under `mod_videolearningtool`.

- `analyticsminusers`
- `bookmarkmaxlength`
- `bookmarksenabled`
- `csvdelimiter`
- `csvexportfields`
- `default_allowdownload`
- `default_allowplaybackratechange`
- `default_allowseekbackward`
- `default_allowseekforward`
- `default_autoplay`
- `default_captions`
- `default_captionslang`
- `default_clusterwindow`
- `default_completionpercent`
- `default_disablekeyboard`
- `default_loop`
- `default_showcontrols`
- `default_showfullscreen`
- `default_startmuted`
- `distractionfree`
- `fastforwardstep`
- `focuslossgraceseconds`
- `focuslosspolicy`
- `gd_missing_warning`
- `heading_accessibility`
- `heading_csvexport`
- `heading_defaults`
- `heading_html5controls`
- `heading_integrity`
- `heading_performance`
- `heading_player`
- `heading_playerbehavior`
- `heading_presets`
- `heading_privacy`
- `heartbeatinterval`
- `html5controls`
- `maxplaybackrate`
- `notemaxlength`
- `playbackspeeds`
- `playerwidth`
- `presets_link`
- `randompausemaxseconds`
- `randompauseminseconds`
- `reactionannouncementinterval`
- `reactionreadydebouncems`
- `reportclusterlimit`
- `reportnotespagesize`
- `resumeplayback`
- `retention_unlimited_warning`
- `retentionperioddays`
- `retentionunlimitedconfirmed`
- `rewindstep`
- `statuserrortimeoutms`
- `statusinfotimeoutms`
- `strictsessionvalidation`
- `studentnotesenabled`
- `validationfallbackdays`

## Course focus-exception group

The strict-focus accessibility exception uses one Moodle core group per course; Video Learning Tool does not store an accommodation reason or any additional learner attribute.

- Stable `idnumber`: `mod_videolearningtool_focus_exception`
- `visibility`: `GROUPS_VISIBILITY_NONE`
- `participation`: `0`
- Direct membership changes an effective `strict` window-blur policy to `hiddenonly` for that learner only.
- Hidden-document pause, playback validation, completion and interaction rules remain unchanged.

## Learner participation capability

- `mod/videolearningtool:participate` — canonical module-context write permission for learner tracking, reactions, notes, bookmarks, integrity indicators, acknowledgements and personal bookmark export. Default permissions are cloned from `moodle/course:isincompletionreports`; report access is independent.

## Activity-report capabilities

- `mod/videolearningtool:viewreport` — historical backwards-compatible full activity-report grant; it implies all granular report permissions and still gates report maintenance/reset/recalculation. On plugin upgrade, each new granular capability clones existing `viewreport` role assignments before administrators optionally split them.
- `mod/videolearningtool:viewaggregatereport` — view cumulative and instance Analytics while retaining `analyticsminusers` masking and without learner filtering.
- `mod/videolearningtool:viewindividualreport` — view learner-level report detail; it also makes authorised activity aggregates exact inside the same Moodle learner/group scope.
- `mod/videolearningtool:exportaggregatereport` — download aggregate cumulative/Analytics outputs at the same privacy level as the aggregate view.
- `mod/videolearningtool:exportindividualreport` — download learner-level/detailed report data when individual viewing is also authorised.

## AJAX services

- `mod_videolearningtool_save_integrity_event` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_start_playback` — opens a zero-credit, idempotent server playback window before segment tracking.
- `mod_videolearningtool_save_segment` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_save_reaction` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_delete_reaction` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_delete_note` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_save_bookmark` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_delete_bookmark` — authenticated write service with `mod/videolearningtool:participate`.
- `mod_videolearningtool_save_note` — authenticated write service with `mod/videolearningtool:participate`.

## Browser player configuration keys

The JSON script element created by `view.php` is the single server-to-player configuration contract.

- `allowdownload`
- `allowplaybackratechange`
- `allowseekbackward`
- `allowseekforward`
- `autoblockedlabel`
- `autoplay`
- `beaconurl`
- `blockedseekplaybackrate`
- `bookmarkdeletedlabel`
- `bookmarkemptylabel`
- `bookmarkerrorlabel`
- `bookmarkmaxlength`
- `bookmarkreplaylabel`
- `bookmarksavedlabel`
- `bookmarksenabled`
- `bookmarkslimitedlabel`
- `bookmarksmaxrendered`
- `bookmarksnonelabel`
- `bookmarktoolonglabel`
- `captions`
- `captionslang`
- `chapterlabel`
- `chapterlegacymode`
- `chapterslabel`
- `chaptersloadinglabel`
- `chaptersunavailablelabel`
- `chapterurl`
- `charsremaininglabel`
- `cmid`
- `disablekeyboard`
- `dismisslabel`
- `duration` — player-observed duration for UI/timeline clamping only; never authoritative for completion or end-gated acknowledgement.
- `fastforwardlabel`
- `fastforwardstep`
- `focuslossgracems`
- `focuslosspolicy`
- `focuspausedlabel`
- `forumpostbuttonid`
- `forumposterrorlabel`
- `forumpoststatusid`
- `forumposturl`
- `heartbeatinterval`
- `html5controls`
- `html5controlslabel`
- `html5downloadlabel`
- `html5elapsedlabel`
- `html5fullscreenlabel`
- `html5mutelabel`
- `html5pauselabel`
- `html5piplabel`
- `html5playlabel`
- `html5seeklabel`
- `html5speedlabel`
- `html5unmutelabel`
- `html5volumelabel`
- `integrityerrorlabel`
- `integrityindicatorsenabled`
- `intervaljson`
- `loop`
- `maxplaybackrate`
- `nofilelabel`
- `notedeletedlabel`
- `noteemptylabel`
- `noteerrorlabel`
- `notemaxlength`
- `noteplaybackrequiredlabel`
- `notesavedlabel`
- `noteshidelabel`
- `noteshowlabel`
- `notesmaxrendered`
- `notespaneltitle`
- `notetoolonglabel`
- `origin`
- `pauseonfocusloss`
- `pipblockedlabel`
- `playbackspeeds`
- `playerwidth`
- `posterurl`
- `preventpictureinpicture`
- `randomfocuspauses`
- `randompausedlabel`
- `randompausemaxseconds`
- `randompauseminseconds`
- `reactionannouncementinterval`
- `reactionerrorlabel`
- `reactionreadydebouncems`
- `reactionsenabled`
- `reactionsreadylabel`
- `reactionunavailablelabel`
- `removebookmarklabel`
- `removelabel`
- `removenotelabel`
- `replayend`
- `replaylabel`
- `replaystart`
- `requiredpercent`
- `resumelabel`
- `resumeposition`
- `rewindlabel`
- `rewindstep`
- `sdkerrorlabel`
- `secondslabel`
- `seekforwardblockedlabel` — Localized runtime message shown after a blocked forward-seek attempt.
- `seekforwardblockedspeedlabel` — Localized runtime suffix reporting the effective recovery playback rate.
- `seekforwarddisabledlabel` — Localized persistent policy notice when forward seeking is disabled.
- `seekforwarddisabledspeedlabel` — Localized persistent policy suffix reporting the configured blocked-seek recovery rate.
- `showchapters`
- `showcontrols`
- `showfullscreen`
- `showtranscript`
- `startmuted`
- `statusdefaultlabel`
- `statuserrorlabel`
- `statuserrortimeoutms`
- `statusinfotimeoutms`
- `studentnotesenabled`
- `studentnoteslimitedlabel`
- `timedtextseekblockedlabel`
- `timedtextseekfailedlabel`
- `trackingenabled`
- `transcriptdefaultlanguage`
- `transcriptlanguagelabel`
- `transcriptloadinglabel`
- `transcriptresultslabel`
- `transcriptsearchlabel`
- `transcriptsearchplaceholder`
- `transcripttracks`
- `transcriptunavailablelabel`
- `videoid`
- `videosource`
- `videourl`
- `vimeocspwarnlabel`
- `vtturl`

## File areas

- uploaded video source; poster; caption VTT; searchable transcript tracks; chapter VTT; uploaded reaction icons.

## Microsoft OAuth connection reference

- `microsoftissuerid`: Moodle OAuth issuer id; default0 (None). No credentials are copied into activity data.

## 1.7.257: security review corrections

`instance_settings_policy` resolves protected creation defaults and persisted update fields. `minusers` is activity-specific and cannot lower an aggregate-only viewer’s configured floor. User labels have separate plain-text and HTML methods. No new persistent field or credential is added.

## 1.7.258: security follow-up

`resumestoragekey` is opaque browser identity, not progress. `personal_item` keeps the lock through event commit. `legacyremoved` exists only in disposable backup tests; no new DB field.

## Transient form metadata (1.7.273)

`durationprobe` is an optional JSON form input (source/input/seconds), bound to
the current submitted source. It is never a DB field or a learner tracking value.

## Activity form preferences and retired repair input (1.7.274)

Fractional playback controls use PHP-safe names such as playbackspeed_0_5. Stored playbackspeeds remains the same comma-separated scalar; legacy dotted aliases are accepted by internal normalisation. CSV unavailable choices retain their stored preferences but are filtered at runtime. Empty CSV configuration inherits site defaults; none still selects no optional fields. Per-field reason labels are derived, not database columns. The browser recoverplayback request/checkbox is removed; ordinary recalculation does not repair history. Existing `recovery269` segment rows keep their meaning.

## Saved Microsoft activity check (275)

`activitycmid` is a request-only course-module id. Server form context `activityname`/`activityreference` is reloaded after site/course checks and is not a new stored setting. Bound requests fix current-user identity and the saved resource; only the operation is editable. Schema/services/roles remain unchanged.
