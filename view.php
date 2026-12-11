<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Video Learning Tool plugin file.
 *
 * @package   mod_videolearningtool
 * @copyright 2026 videotrack contributors
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once(__DIR__ . '/locallib.php');

// phpcs:disable moodle.Commenting.InlineComment.DocBlock -- Static types for globals created by config.php.
/** @var moodle_database $DB Moodle database connection initialised by config.php. */
/** @var stdClass $USER Current Moodle user initialised by config.php. */
/** @var stdClass $CFG Moodle configuration initialised by config.php. */
/** @var moodle_page $PAGE Moodle page initialised by config.php. */
/** @var core_renderer $OUTPUT Moodle renderer initialised by config.php. */
// phpcs:enable moodle.Commenting.InlineComment.DocBlock

$id = optional_param('id', 0, PARAM_INT);
$n = optional_param('n', 0, PARAM_INT);
$ackaction = optional_param('ackaction', '', PARAM_ALPHA);
if ($id) {
    $cm = get_coursemodule_from_id('videolearningtool', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $videolearningtool = $DB->get_record('videolearningtool', ['id' => $cm->instance], '*', MUST_EXIST);
} else {
    $videolearningtool = $DB->get_record('videolearningtool', ['id' => $n], '*', MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $videolearningtool->course], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('videolearningtool', $videolearningtool->id, $course->id, false, MUST_EXIST);
}
require_login($course, true, $cm);
$cm = cm_info::create($cm); // Moodle 4+: set_module_viewed and completion functions require cm_info.
$context = context_module::instance($cm->id);
require_capability('mod/videolearningtool:view', $context);
$canviewreport = has_capability('mod/videolearningtool:viewreport', $context);
$PAGE->set_url('/mod/videolearningtool/view.php', ['id' => $cm->id]);
$PAGE->set_context($context);
$PAGE->set_title(format_string($videolearningtool->name, true, ['context' => $context]));
$PAGE->set_heading(format_string($course->fullname, true, ['context' => context_course::instance($course->id)]));
// A disabled source is an expected availability state, before any viewed completion or player output.
$source = (string)($videolearningtool->videosource ?? 'youtube');
if (!\mod_videolearningtool\local\video_source_policy::is_enabled($source)) {
    $sourcelabel = in_array($source, \mod_videolearningtool\local\video_source_policy::SOURCES, true)
        ? get_string('source:' . $source, 'mod_videolearningtool')
        : get_string('videosource', 'mod_videolearningtool');
    echo $OUTPUT->header();
    echo html_writer::div(
        $OUTPUT->notification(
            get_string('error:videosourcedisabled', 'mod_videolearningtool', $sourcelabel),
            \core\output\notification::NOTIFY_WARNING
        ),
        'videolearningtool-source-unavailable'
    );
    echo $OUTPUT->continue_button(new moodle_url('/course/view.php', ['id' => $course->id]));
    echo $OUTPUT->footer();
    exit;
}
// Participation is explicit and independent from report access. The canonical
// helper disables site-admin do-anything privileges for learner telemetry.
$islearner = !isguestuser()
    && \mod_videolearningtool\local\learner_scope::can_participate($context);

if ($ackaction === 'confirm') {
    if (!$islearner) {
        throw new moodle_exception('error:learnertrackingstaff', 'mod_videolearningtool');
    }
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if (isguestuser() || empty(optional_param('ackconfirm', 0, PARAM_BOOL))) {
        throw new moodle_exception('acknowledgement:confirmationrequired', 'mod_videolearningtool');
    }
    \mod_videolearningtool\local\acknowledgement::confirm($videolearningtool, (int)$cm->id, (int)$USER->id);
    // Ensure acknowledgement-only users have an aggregate row for teacher reports.
    \mod_videolearningtool\local\tracker::refresh_completion($videolearningtool, $cm, (int)$USER->id);
    if (
        !empty($videolearningtool->completionacknowledgement)
        && \mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)
    ) {
        $completion = new completion_info($course);
        $completion->update_state($cm, COMPLETION_UNKNOWN, (int)$USER->id);
    }
    redirect(
        new moodle_url('/mod/videolearningtool/view.php', ['id' => $cm->id]),
        get_string('acknowledgement:confirmedsuccess', 'mod_videolearningtool'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Register the view, course_module_viewed event and view-based completion.
videolearningtool_view($videolearningtool, $course, $cm, $context);

$reactions = array_values(videolearningtool_get_reactions($videolearningtool->id));
$state = $islearner
    ? $DB->get_record('videolearningtool_state', ['videolearningtoolid' => $videolearningtool->id, 'userid' => $USER->id])
    : false;
$acknowledgementrecord = $islearner
    ? \mod_videolearningtool\local\acknowledgement::current_record($videolearningtool, (int)$USER->id)
    : null;
$acknowledgementrequiresend = \mod_videolearningtool\local\acknowledgement::requires_video_end($videolearningtool);
$acknowledgementcanconfirm = $islearner
    && \mod_videolearningtool\local\acknowledgement::can_confirm($videolearningtool, $state ?: null);
$acknowledgementpending = $islearner && !isguestuser()
    && \mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)
    && $acknowledgementrequiresend && !$acknowledgementrecord && !$acknowledgementcanconfirm;
$reactionfeatureenabled = !empty($videolearningtool->reactionsenabled);
$hasactivereactions = $reactionfeatureenabled && !empty($reactions);
$showreactioncontrols = !isguestuser() && $hasactivereactions;
$showstudentreactions = $islearner && $hasactivereactions;
$showstudentnotespanel = !isguestuser() && !empty($videolearningtool->studentnotesenabled);
$showbookmarkspanel = !isguestuser() && !empty($videolearningtool->bookmarksenabled);
// Reused by the personal reaction list and by the unique-reaction fallback below.
$eventwhere = "videolearningtoolid = :vtid AND userid = :uid AND isdeleted = 0 AND (notetype = '' OR notetype IS NULL)";
$eventparams = ['vtid' => $videolearningtool->id, 'uid' => $USER->id];
$events = [];
$eventtruncated = false;
if ($showstudentreactions) {
    // Fetch one extra row instead of running a separate COUNT query. This keeps
    // the common student view to a single reaction query while still detecting
    // whether the personal list is truncated.
    $events = $DB->get_records_select(
        'videolearningtool_reactev',
        $eventwhere,
        $eventparams,
        'videotime ASC, id ASC',
        '*',
        0,
        201
    );
    $eventtruncated = count($events) > 200;
    if ($eventtruncated) {
        $events = array_slice($events, 0, 200, true);
    }
}
$notice = '';
if ($hasactivereactions && !empty($videolearningtool->showreactionnotice)) {
    $notice = trim((string)$videolearningtool->reactionnotice);
    if ($notice === '') {
        $notice = videolearningtool_build_required_reaction_notice($videolearningtool, $reactions);
    }
}

$replaystart = optional_param('replaystart', -1, PARAM_INT);
$replayend   = optional_param('replayend', -1, PARAM_INT);
if ($replaystart >= 0 && $replayend >= 0 && $replayend < $replaystart) {
    $replayend = $replaystart;
}
$speeds      = videolearningtool_get_playback_speeds($videolearningtool);
$html5ctrl   = videolearningtool_get_html5controls($videolearningtool);
$playerwidth = videolearningtool_get_player_width($videolearningtool);
$rewindstep  = videolearningtool_get_rewind_step($videolearningtool);
$ffstep      = videolearningtool_get_fastforward_step($videolearningtool);
$vtturl      = ($source === 'upload' && !empty($videolearningtool->captions)) ? videolearningtool_get_vtt_url((int)$cm->id) : null;
$legacytimedtext = $vtturl !== null;
$transcripttracks = $legacytimedtext
    ? \mod_videolearningtool\local\timed_text::transcript_tracks_with_legacy_fallback(
        (int)$cm->id,
        (string)($videolearningtool->captionslang ?? '')
    )
    : \mod_videolearningtool\local\timed_text::transcript_tracks(
        (int)$cm->id,
        (string)($videolearningtool->captionslang ?? '')
    );
$chaptersource = $legacytimedtext
    ? \mod_videolearningtool\local\timed_text::chapter_source_with_legacy_fallback((int)$cm->id)
    : \mod_videolearningtool\local\timed_text::chapter_source((int)$cm->id);
$showtranscript = !empty($videolearningtool->showtranscript) && !empty($transcripttracks);
$showchapters = !empty($videolearningtool->showchapters) && $chaptersource !== null;
$posterurl   = videolearningtool_get_poster_url((int)$cm->id);
$heartbeat   = videolearningtool_get_config_int('heartbeatinterval', 30, 5, 300);
$distractionfree = !empty(get_config('mod_videolearningtool', 'distractionfree'));
$notemaxlength = videolearningtool_get_config_int('notemaxlength', 2000, 100, 10000);
$notesmaxrendered = 200;
$bookmarkmaxlength = videolearningtool_get_config_int('bookmarkmaxlength', 120, 20, 255);
$bookmarksmaxrendered = 200;
$randompausebounds = \mod_videolearningtool\local\random_pause_policy::activity_bounds($videolearningtool);
$focuslosspolicy = \mod_videolearningtool\local\focus_policy::effective_policy(
    (int)$course->id,
    (int)$USER->id,
    \mod_videolearningtool\local\integrity::focus_loss_policy()
);
$focuslossgraceseconds = \mod_videolearningtool\local\integrity::focus_loss_grace_seconds();

// Validate intervaljson before passing it to JS, keeping a valid JSON array.
// Even if the DB field is corrupted or null.
$rawintervals = $state ? (string)$state->intervaljson : '[]';
$decodedcheck = json_decode($rawintervals, true);
$safeintervals = is_array($decodedcheck) ? $rawintervals : '[]';

$playerconfigid = 'mod-videolearningtool-player-config-' . (int)$cm->id;
$forumpostbuttonid = 'videolearningtool-forum-post-button-' . (int)$cm->id;
$forumpoststatusid = 'videolearningtool-forum-post-status-' . (int)$cm->id;
$forumpostavailable = false;
$forumpostreason = '';
if (!empty($videolearningtool->forumpostingenabled)) {
    try {
        \mod_videolearningtool\local\forum_bridge::resolve_destination($videolearningtool, $course);
        $forumpostavailable = true;
    } catch (moodle_exception) {
        $forumpostreason = get_string('forum:destinationunavailable', 'mod_videolearningtool');
    }
}

$playerconfig = [
    'cmid'                   => (int)$cm->id,
    'videoid'                => $videolearningtool->videoid,
    'resumeenabled'          => !empty($videolearningtool->resumeplayback),
    'resumemodified'         => (int)($state->timemodified ?? 0),
    'resumestoragekey'       => $islearner
        ? \mod_videolearningtool\local\resume_storage::key(
            (int)$USER->id,
            (int)$cm->id,
            (string)$source,
            (string)$videolearningtool->videoid
        )
        : '',
    'videosource'            => $source,
    'showcontrols'           => (bool)$videolearningtool->showcontrols,
    'disablekeyboard'        => (bool)$videolearningtool->disablekeyboard,
    'showfullscreen'         => (bool)$videolearningtool->showfullscreen,
    'allowseekforward'       => (bool)$videolearningtool->allowseekforward,
    'allowseekbackward'      => (bool)$videolearningtool->allowseekbackward,
    'allowplaybackratechange' => (bool)$videolearningtool->allowplaybackratechange,
    'autoplay'               => (bool)($videolearningtool->autoplay ?? false),
    'loop'                   => (bool)($videolearningtool->loopenabled ?? false),
    'startmuted'             => (bool)($videolearningtool->startmuted ?? false),
    'allowdownload'          => (bool)($videolearningtool->allowdownload ?? false),
    'playbackspeeds'         => $speeds,
    'html5controls'          => $html5ctrl,
    'playerwidth'            => $playerwidth,
    'rewindstep'             => $rewindstep,
    'fastforwardstep'        => $ffstep,
    'captions'               => (bool)($videolearningtool->captions ?? false),
    'captionslang'           => (string)($videolearningtool->captionslang ?? ''),
    'vtturl'                 => $vtturl ? (string)$vtturl : '',
    'showtranscript'         => $showtranscript,
    'transcripttracks'       => $transcripttracks,
    'transcriptdefaultlanguage' => current_language(),
    'showchapters'           => $showchapters,
    'chapterurl'             => $chaptersource ? (string)$chaptersource['url'] : '',
    'chapterlegacymode'      => $chaptersource ? !empty($chaptersource['legacy']) : false,
    // Feature 12: poster preview image URL (empty when no image is configured).
    'posterurl'              => $posterurl ? (string)$posterurl : '',
    'chapterslabel'          => get_string('chapters_label', 'mod_videolearningtool'),
    'chapterlabel'           => get_string('chapter_label', 'mod_videolearningtool'),
    'chaptersunavailablelabel' => get_string('chapters_unavailable', 'mod_videolearningtool'),
    'chaptersloadinglabel'   => get_string('chapters_loading', 'mod_videolearningtool'),
    'transcriptloadinglabel' => get_string('transcript_loading', 'mod_videolearningtool'),
    'transcriptsearchlabel'  => get_string('transcript_search', 'mod_videolearningtool'),
    'transcriptsearchplaceholder' => get_string('transcript_search_placeholder', 'mod_videolearningtool'),
    'transcriptresultslabel' => get_string('transcript_results', 'mod_videolearningtool', '__COUNT__'),
    'transcriptlanguagelabel' => get_string('transcript_language', 'mod_videolearningtool'),
    'timedtextseekblockedlabel' => get_string('timedtext_seek_blocked', 'mod_videolearningtool'),
    'timedtextseekfailedlabel' => get_string('timedtext_seek_failed', 'mod_videolearningtool'),
    'requiredpercent'        => (int)$videolearningtool->completionpercent,
    'origin'                 => (string)$CFG->wwwroot,
    'trackingenabled'        => $islearner,
    'ackendpending'          => $acknowledgementpending,
    'reactionsenabled'       => $islearner && $hasactivereactions,
    'studentnotesenabled'    => $islearner && !empty($videolearningtool->studentnotesenabled),
    'bookmarksenabled'       => $islearner && !empty($videolearningtool->bookmarksenabled),
    'integrityindicatorsenabled' => $islearner && !empty($videolearningtool->integrityindicatorsenabled),
    'pauseonfocusloss'      => $islearner && !empty($videolearningtool->pauseonfocusloss),
    'preventpictureinpicture' => $islearner && !empty($videolearningtool->preventpictureinpicture),
    'randomfocuspauses'     => $islearner && !empty($videolearningtool->randomfocuspauses),
    'randompauseminseconds' => $randompausebounds['min'],
    'randompausemaxseconds' => $randompausebounds['max'],
    'focuslosspolicy'       => $focuslosspolicy,
    'focuswindowpause'      => $islearner && !empty($videolearningtool->pauseonfocusloss)
        && $focuslosspolicy === \mod_videolearningtool\local\integrity::FOCUS_POLICY_STRICT,
    'focuslossgracems'      => $focuslossgraceseconds * 1000,
    'focuspausedlabel'      => get_string('integrity:focuspaused', 'mod_videolearningtool'),
    'randompausedlabel'     => get_string('integrity:randompaused', 'mod_videolearningtool'),
    'pipblockedlabel'       => get_string('integrity:pipblocked', 'mod_videolearningtool'),
    'integrityerrorlabel'   => get_string('integrity:error', 'mod_videolearningtool'),
    'bookmarkmaxlength'      => $bookmarkmaxlength,
    'bookmarksmaxrendered'   => $bookmarksmaxrendered,
    'bookmarkreplaylabel'    => get_string('bookmark_replay', 'mod_videolearningtool'),
    'removebookmarklabel'    => get_string('bookmark_remove', 'mod_videolearningtool'),
    'bookmarkerrorlabel'     => get_string('bookmark_error', 'mod_videolearningtool'),
    'bookmarksavedlabel'     => get_string('bookmark_saved', 'mod_videolearningtool'),
    'bookmarkdeletedlabel'   => get_string('bookmark_deleted', 'mod_videolearningtool'),
    'bookmarkemptylabel'     => get_string('bookmarkempty', 'mod_videolearningtool'),
    'bookmarktoolonglabel'   => get_string('bookmarktoolong', 'mod_videolearningtool'),
    'bookmarkslimitedlabel'  => get_string('bookmarkslimitedlabel', 'mod_videolearningtool', $bookmarksmaxrendered),
    'bookmarksnonelabel'     => get_string('bookmarks_none', 'mod_videolearningtool'),
    'notespaneltitle'        => get_string('studentnotes_title', 'mod_videolearningtool'),
    'noteshidelabel'         => get_string('notes_hide', 'mod_videolearningtool'),
    'noteshowlabel'          => get_string('notes_show', 'mod_videolearningtool'),
    'replaylabel'            => get_string('report:replay', 'mod_videolearningtool'),
    'removelabel'            => get_string('removereaction', 'mod_videolearningtool'),
    'removenotelabel'        => get_string('removenotelabel', 'mod_videolearningtool'),
    'noteerrorlabel'         => get_string('noteerrorlabel', 'mod_videolearningtool'),
    'notesavedlabel'         => get_string('notesavedlabel', 'mod_videolearningtool'),
    'notedeletedlabel'       => get_string('notedeletedlabel', 'mod_videolearningtool'),
    'noteplaybackrequiredlabel' => get_string('noteplaybackrequiredlabel', 'mod_videolearningtool'),
    'noteemptylabel'         => get_string('noteemptylabel', 'mod_videolearningtool'),
    'notetoolonglabel'       => get_string('notetoolonglabel', 'mod_videolearningtool'),
    'studentnoteslimitedlabel' => get_string('studentnoteslimitedlabel', 'mod_videolearningtool', $notesmaxrendered),
    'notesmaxrendered'       => $notesmaxrendered,
    'charsremaininglabel'    => get_string('charsremaininglabel', 'mod_videolearningtool'),
    'notemaxlength'          => $notemaxlength,
    'dismisslabel'           => get_string('dismisslabel', 'mod_videolearningtool'),
    'statusdefaultlabel'     => get_string('status:default', 'mod_videolearningtool'),
    'statuserrorlabel'       => get_string('status:error', 'mod_videolearningtool'),
    'rewindlabel'            => get_string('rewindlabel', 'mod_videolearningtool'),
    'fastforwardlabel'       => get_string('fastforwardlabel', 'mod_videolearningtool'),
    'secondslabel'           => get_string('secondslabel', 'mod_videolearningtool'),
    'reactionerrorlabel'     => get_string('reaction:error', 'mod_videolearningtool'),
    'reactionunavailablelabel' => $islearner
        ? get_string('reactionsavailableonlyduringplayback', 'mod_videolearningtool')
        : get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
    'reactionsreadylabel'    => get_string('reactionsreadyannounce', 'mod_videolearningtool'),
    'reactionannouncementinterval' => videolearningtool_get_config_int('reactionannouncementinterval', 30000, 0, 120000),
    'reactionreadydebouncems' => videolearningtool_get_config_int('reactionreadydebouncems', 400, 0, 2000),
    'statusinfotimeoutms'    => videolearningtool_get_config_int('statusinfotimeoutms', 8000, 4000, 20000),
    'statuserrortimeoutms'   => videolearningtool_get_config_int('statuserrortimeoutms', 6000, 6000, 30000),
    'seekforwarddisabledlabel' => get_string('seekforwarddisabledlabel', 'mod_videolearningtool'),
    'seekforwarddisabledspeedlabel' => get_string('seekforwarddisabledspeedlabel', 'mod_videolearningtool', '__RATE__'),
    'seekforwardblockedlabel' => get_string('seekforwardblockedlabel', 'mod_videolearningtool'),
    'seekforwardblockedspeedlabel' => get_string('seekforwardblockedspeedlabel', 'mod_videolearningtool', '__RATE__'),
    'autoblockedlabel'       => get_string('autoblockedlabel', 'mod_videolearningtool'),
    'vimeocspwarnlabel'      => get_string('vimeocspwarnlabel', 'mod_videolearningtool'),
    'sdkerrorlabel'          => get_string('sdkerrorlabel', 'mod_videolearningtool'),
    'transcriptunavailablelabel' => get_string('transcript_unavailable', 'mod_videolearningtool'),
    'nofilelabel'            => get_string('nofilelabel', 'mod_videolearningtool'),
    'html5controlslabel'     => get_string('html5:controls', 'mod_videolearningtool'),
    'html5playlabel'         => get_string('html5:play', 'mod_videolearningtool'),
    'html5pauselabel'        => get_string('html5:pause', 'mod_videolearningtool'),
    'html5seeklabel'         => get_string('html5:seek', 'mod_videolearningtool'),
    'html5volumelabel'       => get_string('html5:volume', 'mod_videolearningtool'),
    'html5mutelabel'         => get_string('html5:mute', 'mod_videolearningtool'),
    'html5unmutelabel'       => get_string('html5:unmute', 'mod_videolearningtool'),
    'html5speedlabel'        => get_string('html5:speed', 'mod_videolearningtool'),
    'html5piplabel'          => get_string('html5:pip', 'mod_videolearningtool'),
    'html5fullscreenlabel'   => get_string('html5:fullscreen', 'mod_videolearningtool'),
    'html5downloadlabel'     => get_string('html5:download', 'mod_videolearningtool'),
    'html5elapsedlabel'      => get_string('html5:elapsed', 'mod_videolearningtool'),
    'resumelabel'            => get_string('resumelabel', 'mod_videolearningtool'),
    // O1/U1 fix: resumedlabel removed — showResumeNotice now uses config.resumelabel directly.
    'beaconurl'              => (string)(new moodle_url('/lib/ajax/service.php', ['sesskey' => sesskey()])),
    'replaystart'            => $replaystart >= 0 ? $replaystart : null,
    'replayend'              => $replayend >= 0 ? $replayend : null,
    // Latest server-validated playback position, including the optional credits.
    'resumeposition'         => (!empty($videolearningtool->resumeplayback) && $state)
                                    ? round((float)$state->lastposition, 3) : 0,
    // Feature 6: maximum playback rate in hundredths (0=unlimited, 150=1.5x, etc.).
    'maxplaybackrate'        => (int)($videolearningtool->maxplaybackrate ?? 0),
    'blockedseekplaybackrate' => (int)($videolearningtool->blockedseekplaybackrate ?? 50),
    'heartbeatinterval'      => $heartbeat,
    'videourl'               => ($source === 'upload')
        ? (string)(videolearningtool_get_upload_url($videolearningtool->id, $cm->id) ?? '')
        : (string)($videolearningtool->videourl ?? ''),
    'intervaljson'           => $safeintervals,
    'duration'               => (float)($videolearningtool->durationseconds ?? 0),
    'forumpostbuttonid'      => $forumpostavailable ? $forumpostbuttonid : '',
    'forumpoststatusid'      => $forumpoststatusid,
    'forumposturl'           => $forumpostavailable
        ? (string)new moodle_url('/mod/videolearningtool/forum_post.php', ['id' => $cm->id])
        : '',
    'forumposterrorlabel'    => get_string('forum:timestampfailed', 'mod_videolearningtool'),
];

// Page layout must be set before js_call_amd and OUTPUT->header().
if ($distractionfree) {
    $PAGE->set_pagelayout('embedded');
    $PAGE->add_body_class('videolearningtool-distractionfree');
}

// Load the correct AMD module depending on video source.
$behatyoutubefixture = defined('BEHAT_SITE_RUNNING')
    && $source === 'youtube'
    && (string)$videolearningtool->videoid === 'VTBehat0001';
$behatvimeofixture = defined('BEHAT_SITE_RUNNING')
    && $source === 'vimeo'
    && (string)$videolearningtool->videoid === '987654321';
if ($behatyoutubefixture) {
    $PAGE->requires->js('/mod/videolearningtool/tests/fixtures/behat-youtube-player.js', true);
}
if ($behatvimeofixture) {
    // Keep the production adapter on its container-constructor path so the
    // deterministic test does not create or wait for a public-provider iframe.
    $playerconfig['videourl'] = 'behat-vimeo';
    $playerconfig['videoid'] = 'behat-vimeo';
    $PAGE->requires->js('/mod/videolearningtool/tests/fixtures/behat-vimeo-player.js', true);
}
$completionconditions = [];
if ((int)$cm->completion === COMPLETION_TRACKING_AUTOMATIC) {
    $completionconditions = \mod_videolearningtool\local\completion_config::active_condition_descriptions(
        $videolearningtool,
        $context
    );
}
if ($completionconditions) {
    $completionlogic = ($videolearningtool->completionlogic ?? 'and') === 'or'
        ? get_string('completiondetail:logicor', 'mod_videolearningtool')
        : get_string('completiondetail:logicand', 'mod_videolearningtool');
    $completionconditionstext = implode('; ', $completionconditions);
    $PAGE->requires->js_call_amd('mod_videolearningtool/completion_requirements', 'init', [[
        'cmid' => (int)$cm->id,
        'logiclabel' => $completionlogic,
        'compositedescription' => get_string(
            'completiondetail:videolearningtoolconditions',
            'mod_videolearningtool',
            (object)[
                'logic' => $completionlogic,
                'conditions' => $completionconditionstext,
            ]
        ),
        'conditionsdescription' => $completionconditionstext,
    ]]);
}
if ($source === 'vimeo') {
    $PAGE->requires->js_call_amd('mod_videolearningtool/vimeo_player', 'init', [['configid' => $playerconfigid]]);
} else if ($source === 'upload') {
    $PAGE->requires->js_call_amd('mod_videolearningtool/html5_player', 'init', [['configid' => $playerconfigid]]);
} else {
    $PAGE->requires->js_call_amd('mod_videolearningtool/player', 'init', [['configid' => $playerconfigid]]);
}
if ($acknowledgementpending) {
    $PAGE->requires->js_call_amd('mod_videolearningtool/core/player/acknowledgement', 'init', [[
        'formid' => 'videolearningtool-acknowledgement-form',
        'checkboxid' => 'id_ackconfirm',
        'buttonid' => 'videolearningtool-acknowledgement-submit',
        'pendingid' => 'videolearningtool-acknowledgement-pending',
        'readylabel' => get_string('acknowledgement:availablevideoend', 'mod_videolearningtool'),
    ]]);
}

echo $OUTPUT->header();
$playerconfigjson = json_encode(
    $playerconfig,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
echo html_writer::tag(
    'script',
    $playerconfigjson,
    [
        'type' => 'application/json',
        'id' => $playerconfigid,
    ]
);
echo $OUTPUT->heading(format_string($videolearningtool->name, true, ['context' => $context]));

// SEC-5: the grade block must be rendered after OUTPUT->header() to respect the Moodle layout.
// Report access is independent from participation: dual-role learners still see their own grade.
if (
    !empty($videolearningtool->showgradeto) &&
    !empty($videolearningtool->grade) &&
    $islearner
) {
    require_once($CFG->libdir . '/gradelib.php');
    $usergrade = videolearningtool_get_user_grade($videolearningtool, (int)$USER->id);
    if ($usergrade !== null) {
        $grademax       = $videolearningtool->grade > 0 ? (int)$videolearningtool->grade : null;
        $gradepasslabel = '';
        if (!empty($videolearningtool->gradepass)) {
            $passed         = $usergrade >= (float)$videolearningtool->gradepass;
            $gradepasslabel = html_writer::tag(
                'span',
                $OUTPUT->pix_icon($passed ? 'i/valid' : 'i/invalid', '', 'moodle', ['aria-hidden' => 'true']) . ' ' .
                    html_writer::tag(
                        'span',
                        get_string($passed ? 'grade:pass' : 'grade:fail', 'mod_videolearningtool'),
                        ['class' => $passed ? 'text-success ms-1' : 'text-danger ms-1']
                    ),
                ['class' => 'ms-2']
            );
        }
        echo html_writer::div(
            html_writer::tag(
                'strong',
                $OUTPUT->pix_icon(
                    'i/grades',
                    '',
                    'moodle',
                    ['class' => 'me-1', 'aria-hidden' => 'true']
                ) . get_string('report:grade', 'mod_videolearningtool') . ': '
            ) .
            format_float($usergrade, 2) .
            ($grademax !== null ? ' / ' . $grademax : '') .
            $gradepasslabel,
            'videolearningtool-grade-student alert alert-secondary mt-2'
        );
    } else {
        echo html_writer::div(
            html_writer::tag(
                'strong',
                $OUTPUT->pix_icon(
                    'i/grades',
                    '',
                    'moodle',
                    ['class' => 'me-1', 'aria-hidden' => 'true']
                ) . get_string('report:grade', 'mod_videolearningtool') . ': '
            ) .
            get_string('report:gradenotset', 'mod_videolearningtool'),
            'videolearningtool-grade-student alert alert-light mt-2'
        );
    }
}
if (trim(strip_tags($videolearningtool->intro ?? '')) !== '') {
    echo format_module_intro('videolearningtool', $videolearningtool, $cm->id);
}
if ($notice !== '') {
    echo $OUTPUT->notification(
        format_text(
            $notice,
            $videolearningtool->reactionnoticeformat ?: FORMAT_HTML,
            ['context' => $context, 'trusted' => false]
        ),
        'info'
    );
}
$playernotices = [];
if (in_array($source, ['youtube', 'vimeo'], true)) {
    $providername = get_string('source:' . $source, 'mod_videolearningtool');
    $playernotices[] = get_string('externalproviderprivacy_notice', 'mod_videolearningtool', $providername);
}
if (
    $islearner
    && (
        !empty($videolearningtool->integrityindicatorsenabled)
        || !empty($videolearningtool->pauseonfocusloss)
        || !empty($videolearningtool->preventpictureinpicture)
        || !empty($videolearningtool->randomfocuspauses)
    )
) {
    $playernotices[] = get_string('integrity:studentnotice', 'mod_videolearningtool');
}
if ($playernotices) {
    $playernoticehtml = '';
    foreach ($playernotices as $index => $playernotice) {
        $classes = $index === array_key_last($playernotices) ? 'mb-0' : 'mb-2';
        $playernoticehtml .= html_writer::tag('p', $playernotice, ['class' => $classes]);
    }
    $playernoticecontent = html_writer::div($playernoticehtml, 'videolearningtool-inline-notice-content');
    $playernoticeclose = html_writer::empty_tag('button', [
        'type' => 'button',
        'class' => 'btn-close videolearningtool-inline-notice-close ms-2',
        'data-bs-dismiss' => 'alert',
        'aria-label' => get_string('dismisslabel', 'mod_videolearningtool'),
    ]);
    echo html_writer::div(
        $playernoticecontent . $playernoticeclose,
        'videolearningtool-player-notice videolearningtool-inline-notice alert alert-info',
        ['role' => 'status', 'aria-live' => 'polite']
    );
}

$covered = $state ? (float)$state->uniquecoveredseconds : 0.0;
$percent = $state ? (float)$state->completionpercent : 0.0;
$percentattr = (string)round($percent, 1);
$uniquereactionids = [];
if ($showstudentreactions) {
    // When the personal reaction rows are complete, reuse them instead of issuing
    // a separate DISTINCT query. If rows were truncated, query distinct ids.
    if ($showstudentreactions && !$eventtruncated) {
        foreach ($events as $event) {
            if ((int)$event->reactionid > 0) {
                $uniquereactionids[(int)$event->reactionid] = true;
            }
        }
    } else {
        // The separate DISTINCT query is needed when the personal list is truncated.
        // Otherwise the in-memory rows are enough.
        $uniquereactionids = array_flip($DB->get_fieldset_select(
            'videolearningtool_reactev',
            'DISTINCT reactionid',
            $eventwhere . ' AND reactionid > 0',
            $eventparams
        ));
    }
}

echo html_writer::start_div(
    'videolearningtool-player-shell',
    ['style' => '--videolearningtool-player-width:' . (int)$playerwidth . 'px']
) . html_writer::tag(
    'div',
    '',
    ['class' => 'visually-hidden videolearningtool-status-live-polite', 'role' => 'status']
) . html_writer::tag(
    'div',
    '',
    ['class' => 'visually-hidden videolearningtool-status-live-assertive', 'role' => 'alert']
);
echo html_writer::start_div('videolearningtool-layout');

// Player section: left column in landscape, full width in portrait.
echo html_writer::start_div('videolearningtool-player-section');
echo html_writer::start_div('videolearningtool-player-wrap');
// Loading placeholder: visible until the JavaScript player initialises.
// Automatically removed when the player is created (YouTube/Vimeo replaces the div).
$loadingtext = get_string('playerloading', 'mod_videolearningtool');
echo html_writer::div(
    html_writer::tag('span', $loadingtext, ['class' => 'visually-hidden']) .
    html_writer::tag('div', '', ['class' => 'videolearningtool-loading-spinner', 'aria-hidden' => 'true']),
    'videolearningtool-player-loading',
    ['aria-label' => $loadingtext, 'role' => 'status']
);
echo html_writer::div('', '', ['id' => 'mod-videolearningtool-player']);
// Feature 12: poster preview before playback when configured.
if ($posterurl) {
    echo html_writer::start_div('videolearningtool-poster-overlay', [
        'id' => 'videolearningtool-poster-overlay',
    ]);
    echo html_writer::empty_tag('img', [
        'src'   => (string)$posterurl,
        'class' => 'videolearningtool-poster-img',
        'alt'   => '',
        // Decorative: the player already has the title.
    ]);
    // Accessible play overlay button.
    echo html_writer::tag(
        'button',
        html_writer::tag(
            'span',
            html_writer::tag(
                'svg',
                html_writer::tag('path', '', ['d' => 'M8 5v14l11-7z']),
                ['viewBox' => '0 0 24 24', 'focusable' => 'false', 'aria-hidden' => 'true']
            ),
            ['class' => 'videolearningtool-poster-play-icon', 'aria-hidden' => 'true']
        ),
        [
            'type' => 'button',
            'class' => 'videolearningtool-poster-play-btn',
            'id' => 'videolearningtool-poster-play-btn',
            'aria-label' => get_string('playbutton_label', 'mod_videolearningtool'),
        ]
    );
    echo html_writer::end_div();
}
echo html_writer::end_div(); // Video Learning Tool-player-wrap.

if ($showchapters) {
    echo html_writer::div(
        get_string('chapters_loading', 'mod_videolearningtool'),
        'videolearningtool-chapters-container',
        [
            'id' => 'videolearningtool-chapters-container',
            'role' => 'region',
            'aria-label' => get_string('chapters_label', 'mod_videolearningtool'),
        ]
    );
}

// Visual watched-interval bar (canvas updated by JavaScript).
echo html_writer::tag('canvas', '', [
    'id'         => 'videolearningtool-interval-bar',
    'width'      => '800',
    'height'     => '24',
    'class'      => 'videolearningtool-interval-bar mt-1',
    'role'       => 'img',
    'title'      => get_string('intervalbar_title', 'mod_videolearningtool'),
    'aria-label' => get_string('intervalbar_title', 'mod_videolearningtool') . ' — ' .
                    format_float($percent, 1) . '%',
    'aria-describedby' => 'videolearningtool-interval-bar-status',
]);
echo html_writer::tag('progress', format_float($percent, 1) . '%', [
    'id' => 'videolearningtool-interval-progress',
    'class' => 'videolearningtool-interval-progress',
    'value' => $percentattr,
    'max' => '100',
    'aria-label' => get_string('intervalbar_title', 'mod_videolearningtool'),
    'aria-hidden' => 'true',
]);
echo html_writer::tag(
    'span',
    get_string('intervalbar_title', 'mod_videolearningtool') . ' — ' . format_float($percent, 1) . '%',
    ['id' => 'videolearningtool-interval-bar-status', 'class' => 'videolearningtool-interval-bar-status']
);

echo html_writer::start_div('videolearningtool-progress videolearningtool-progress-summary mt-2 mb-2', [
    'id' => 'videolearningtool-progress-summary',
]);
echo html_writer::tag(
    'div',
    get_string('progress', 'mod_videolearningtool') . ': ' . html_writer::tag(
        'strong',
        format_float($percent, 2) . '%',
        ['id' => 'videolearningtool-progress-percent']
    )
);
echo html_writer::tag(
    'div',
    get_string('report:uniquecoveredseconds', 'mod_videolearningtool') . ': ' . html_writer::tag(
        'span',
        s(videolearningtool_format_seconds($covered)),
        ['id' => 'videolearningtool-covered-seconds']
    )
);
if ($showstudentreactions) {
    echo html_writer::tag(
        'div',
        get_string('uniquereactions', 'mod_videolearningtool') . ': ' . html_writer::tag(
            'span',
            (string)count($uniquereactionids),
            ['id' => 'videolearningtool-unique-reactions']
        )
    );
}
echo html_writer::end_div(); // Video Learning Tool-progress.
if ($showreactioncontrols) {
    echo html_writer::start_div('videolearningtool-reactions mt-3', ['id' => 'videolearningtool-reactions']);
    echo html_writer::tag(
        'h3',
        get_string('reactionsheader', 'mod_videolearningtool'),
        ['class' => 'h5 mb-2']
    );
    echo html_writer::start_div('videolearningtool-reaction-buttons');
    foreach ($reactions as $reaction) {
        $iconwithlabel  = videolearningtool_render_reaction_icon($reaction, $context);
        $icontype = clean_param((string)($reaction->icontype ?? 'emoji'), PARAM_ALPHA);
        $iconvalue = (string)($reaction->iconvalue ?? '');
        $iconsrc = ($icontype === 'file') ? videolearningtool_reaction_icon_url($context, $reaction) : '';
        $icontext = ($icontype === 'emoji') ? ($iconvalue !== '' ? $iconvalue : (string)$reaction->label) : '';
        echo html_writer::tag('button', $iconwithlabel, [
            'type'                  => 'button',
            'class'                 => 'btn btn-outline-secondary videolearningtool-reaction-btn' .
                ($islearner ? '' : ' videolearningtool-reaction-disabled'),
            'data-reactionid'       => $reaction->id,
            'data-reactionlabel'    => $reaction->label,
            'data-reactiondesc'     => $reaction->description,
            'data-reactionicontype'  => $icontype,
            'data-reactioniconclass' => $icontype === 'fa' ? $iconvalue : '',
            'data-reactioniconsrc'   => $icontype === 'file' ? $iconsrc : '',
            'data-reactionicontext'  => $icontext,
            'title'                 => $reaction->description,
            // Keep aria-disabled buttons focusable: keyboard and screen reader users.
            // Can activate them to receive the explanatory live-region feedback.
            'aria-disabled'         => $islearner ? 'false' : 'true',
            'aria-describedby'      => 'videolearningtool-reactions-hint',
            'aria-label'            => $reaction->label,
        ]);
    }
    echo html_writer::end_div(); // Video Learning Tool-reaction-buttons.
    // Learners may react while the player is playing or paused. The server
    // still accepts only timestamps already covered by validated viewing data.
    echo html_writer::tag(
        'p',
        $islearner
            ? get_string('reactions_hint', 'mod_videolearningtool')
            : get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
        ['class' => 'videolearningtool-reactions-hint', 'id' => 'videolearningtool-reactions-hint']
    );
    echo html_writer::tag('span', '', [
        'id'          => 'videolearningtool-reactions-live-status',
        'class'       => 'visually-hidden',
        'role'        => 'status',
        'aria-live'   => 'polite',
        'aria-atomic' => 'true',
    ]);
    echo html_writer::end_div(); // Video Learning Tool-reactions.
}

echo html_writer::end_div(); // Video Learning Tool-player-section.

// Personal learner controls and saved-history sections.
echo html_writer::start_div('videolearningtool-sidebar');

if ($showstudentreactions) {
    echo html_writer::start_tag('details', [
        'id' => 'videolearningtool-reactions-list-section',
        'class' => 'videolearningtool-student-section videolearningtool-student-section-reactions mt-2 mb-2',
    ]);
    echo html_writer::tag(
        'summary',
        get_string('reportstudent', 'mod_videolearningtool'),
        ['class' => 'videolearningtool-student-section-summary']
    );
    echo html_writer::start_div('videolearningtool-student-section-body videolearningtool-reactions-table-wrap');
    // A2: the visually hidden caption is enough; removing aria-label avoids assistive technologies.
    // Announcing the table title twice (caption + aria-label).
    echo html_writer::start_tag('table', ['class' => 'generaltable']);
    echo html_writer::tag(
        'caption',
        get_string('reportstudent', 'mod_videolearningtool'),
        ['class' => 'visually-hidden']
    );
    echo html_writer::start_tag('thead');
    echo html_writer::tag(
        'tr',
        html_writer::tag('th', get_string('report:timestamp', 'mod_videolearningtool'), ['scope' => 'col']) .
            html_writer::tag('th', get_string('report:reaction', 'mod_videolearningtool'), ['scope' => 'col']) .
            html_writer::tag('th', get_string('report:description', 'mod_videolearningtool'), ['scope' => 'col']) .
            html_writer::tag('th', get_string('report:replay', 'mod_videolearningtool'), ['scope' => 'col']) .
            html_writer::tag('th', get_string('report:delete', 'mod_videolearningtool'), ['scope' => 'col'])
    );
    echo html_writer::end_tag('thead');
    echo html_writer::start_tag('tbody', [
        'id' => 'videolearningtool-my-reactions',
    ]);
    if (empty($events)) {
        echo html_writer::tag(
            'tr',
            html_writer::tag(
                'td',
                get_string('noreactionsyet', 'mod_videolearningtool'),
                ['colspan' => '5', 'class' => 'text-muted text-center py-2']
            ),
            // Class used by JavaScript (appendReactionRow) to remove this row.
            // When the first dynamic reaction is added.
            ['class' => 'videolearningtool-no-reactions-placeholder']
        );
    }
    // Precompute reactionmap for O(1) lookup instead of O(n) per event.
    $reactionmapview = [];
    foreach ($reactions as $r) {
        $reactionmapview[(int)$r->id] = $r;
    }

    if ($eventtruncated) {
        $totalreactions = $DB->count_records_select('videolearningtool_reactev', $eventwhere, $eventparams);
        $showninfo = (object)['shown' => count($events), 'total' => $totalreactions];
        $reporturl = new moodle_url('/mod/videolearningtool/report.php', ['id' => $cm->id, 'mode' => 'student']);
        echo html_writer::tag(
            'tr',
            html_writer::tag(
                'td',
                get_string('report:showingrecentreactionsoftotal', 'mod_videolearningtool', $showninfo) . ' ' .
                    html_writer::link($reporturl, get_string('report:viewfullreport', 'mod_videolearningtool')),
                ['colspan' => '5', 'class' => 'text-muted text-center py-2']
            )
        );
    }
    foreach ($events as $event) {
        $start    = max(0, (float)$event->videotime - 30);
        $end      = (float)$event->videotime + 30;
        $reaction = $reactionmapview[(int)$event->reactionid] ?? null;
        $timestampfmt = videolearningtool_format_seconds((float)$event->videotime);
        echo html_writer::start_tag('tr', ['data-eventid' => $event->id]);
        echo html_writer::tag('td', videolearningtool_format_seconds((float)$event->videotime));
        echo html_writer::tag(
            'td',
            html_writer::span(
                $reaction ? videolearningtool_render_reaction_icon($reaction, $context) : s($event->reactionlabel),
                'videolearningtool-report-icon'
            )
        );
        echo html_writer::tag('td', s($event->reactiondesc));
        echo html_writer::tag(
            'td',
            html_writer::tag(
                'button',
                get_string('report:replay', 'mod_videolearningtool'),
                [
                    'type'       => 'button',
                    'class'      => 'btn btn-secondary btn-sm videolearningtool-replay',
                    'data-start' => $start,
                    'data-end'   => $end,
                    'data-time'  => (float)$event->videotime,
                    // WCAG 2.4.6: contextual aria-label distinguishes identical buttons for screen readers.
                    'aria-label' => get_string('report:replay', 'mod_videolearningtool') . ' — ' . $timestampfmt,
                ]
            )
        );
        echo html_writer::tag(
            'td',
            html_writer::tag(
                'button',
                get_string('removereaction', 'mod_videolearningtool'),
                [
                    'type'        => 'button',
                    'class'       => 'btn btn-link btn-sm videolearningtool-delete-reaction',
                    'data-eventid' => $event->id,
                    // WCAG 2.4.6: contextual aria-label distinguishes identical delete buttons for screen readers.
                    'aria-label'  => get_string('removereaction', 'mod_videolearningtool') . ' — ' . $timestampfmt,
                ]
            )
        );
        echo html_writer::end_tag('tr');
    }
    echo html_writer::end_tag('tbody');
    echo html_writer::end_tag('table');
    echo html_writer::end_div(); // Video Learning Tool-reactions-table-wrap.
    echo html_writer::end_tag('details');
}


// Feature 11: keep the note composer visible and collapse only the saved-note list.
if ($showstudentnotespanel) {
    echo html_writer::start_div('videolearningtool-personal-composer videolearningtool-notes-panel mt-3 mb-2', [
        'id' => 'videolearningtool-note-composer',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('studentnotesheader', 'mod_videolearningtool'),
        ['class' => 'h5 mb-2']
    );
    echo html_writer::tag('label', get_string('studentnote_label', 'mod_videolearningtool'), [
        'for'   => 'videolearningtool-note-input',
        'class' => 'form-label small mb-1 videolearningtool-note-label',
    ]);
    $noteinputattributes = [
        'id'          => 'videolearningtool-note-input',
        'class'       => 'form-control form-control-sm mb-1 videolearningtool-note-input',
        'rows'        => '3',
        'maxlength'   => (string)$notemaxlength,
        'placeholder'      => get_string('studentnote_placeholder', 'mod_videolearningtool'),
        'aria-describedby' => 'videolearningtool-note-hint videolearningtool-note-charcount videolearningtool-note-live-status',
    ];
    if (!$islearner) {
        $noteinputattributes['disabled'] = 'disabled';
    }
    echo html_writer::tag('textarea', '', $noteinputattributes);
    $notesaveattributes = [
        'type'         => 'button',
        'id'           => 'videolearningtool-note-save',
        'class'        => 'btn btn-sm btn-primary videolearningtool-note-save',
        'aria-disabled' => $islearner ? 'false' : 'true',
        'aria-describedby' => 'videolearningtool-note-hint',
    ];
    if (!$islearner) {
        $notesaveattributes['disabled'] = 'disabled';
    }
    echo html_writer::tag('button', get_string('studentnote_save', 'mod_videolearningtool'), $notesaveattributes);
    echo html_writer::tag('span', $notemaxlength . ' ' . get_string('charsremaininglabel', 'mod_videolearningtool'), [
        'id' => 'videolearningtool-note-charcount',
        'class' => 'videolearningtool-note-charcount small text-muted ms-2',
    ]);
    echo html_writer::tag('span', '', [
        'id' => 'videolearningtool-note-live-status',
        'class' => 'visually-hidden',
        'role' => 'status',
        'aria-live' => 'polite',
        'aria-atomic' => 'true',
    ]);
    echo html_writer::tag(
        'p',
        get_string('studentnote_hint', 'mod_videolearningtool'),
        ['id' => 'videolearningtool-note-hint', 'class' => 'small text-muted mt-1 mb-1']
    );
    if (!$islearner) {
        echo $OUTPUT->notification(
            get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    }
    echo html_writer::end_div(); // Video Learning Tool-note-composer.

    echo html_writer::start_tag('details', [
        'id' => 'videolearningtool-notes-panel',
        'class' => 'videolearningtool-student-section videolearningtool-student-section-notes mt-2 mb-2',
    ]);
    echo html_writer::tag(
        'summary',
        get_string('studentnotes_title', 'mod_videolearningtool'),
        ['class' => 'videolearningtool-student-section-summary']
    );
    echo html_writer::start_div('videolearningtool-student-section-body videolearningtool-notes-body', [
        'id' => 'videolearningtool-notes-body',
    ]);
    $noteslimit = 200;
    $existingnotes = $islearner ? $DB->get_records('videolearningtool_reactev', [
        'videolearningtoolid' => $videolearningtool->id,
        'userid' => $USER->id,
        'notetype' => 'note',
        'isdeleted' => 0,
    ], 'timecreated DESC', 'id, videotime, notetext', 0, $noteslimit + 1) : [];
    $noteslimited = count($existingnotes) > $noteslimit;
    if ($noteslimited) {
        array_pop($existingnotes);
    }
    $existingnotes = array_reverse($existingnotes, true);
    if ($noteslimited) {
        echo html_writer::tag(
            'p',
            get_string('studentnotes_view_limited', 'mod_videolearningtool', $noteslimit) . ' ' . html_writer::link(
                new moodle_url('/mod/videolearningtool/report.php', [
                    'id' => $cm->id,
                    'mode' => 'student',
                    'userid' => $USER->id,
                ]),
                get_string('report:viewfullreport', 'mod_videolearningtool')
            ),
            ['class' => 'small text-muted']
        );
    }
    echo html_writer::start_tag('ol', [
        'id' => 'videolearningtool-notes-list',
        'class' => 'videolearningtool-notes-list list-unstyled mt-1',
        'aria-label' => get_string('studentnotes_list_label', 'mod_videolearningtool'),
    ]);
    foreach ($existingnotes as $note) {
        echo html_writer::start_tag('li', [
            'class' => 'videolearningtool-note-item',
            'data-noteid' => $note->id,
        ]);
        echo html_writer::tag(
            'span',
            videolearningtool_format_seconds((float)$note->videotime),
            ['class' => 'videolearningtool-note-time text-muted me-1 small']
        );
        echo html_writer::tag('span', s($note->notetext), ['class' => 'videolearningtool-note-text']);
        echo html_writer::tag(
            'button',
            get_string('removenote', 'mod_videolearningtool'),
            [
                'type' => 'button',
                'class' => 'btn btn-link btn-sm videolearningtool-delete-note ms-1',
                'data-noteid' => $note->id,
                'aria-label' => get_string('removenote', 'mod_videolearningtool') . ' — ' .
                    videolearningtool_format_seconds((float)$note->videotime),
            ]
        );
        echo html_writer::end_tag('li');
    }
    echo html_writer::end_tag('ol');
    echo html_writer::end_div(); // Video Learning Tool-notes-body.
    echo html_writer::end_tag('details'); // Video Learning Tool-notes-panel.
}

if ($showbookmarkspanel) {
    echo html_writer::start_div('videolearningtool-personal-composer videolearningtool-bookmark-composer mt-3 mb-2', [
        'id' => 'videolearningtool-bookmark-composer',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('bookmarks_student_heading', 'mod_videolearningtool'),
        ['class' => 'h5 mb-2']
    );
    echo html_writer::tag(
        'p',
        get_string('bookmarks_private_notice', 'mod_videolearningtool'),
        ['class' => 'small text-muted mb-2']
    );
    echo html_writer::tag('label', get_string('bookmark_label_input', 'mod_videolearningtool'), [
        'for' => 'videolearningtool-bookmark-input',
        'class' => 'form-label small mb-1',
    ]);
    $bookmarkinputattributes = [
        'type' => 'text',
        'id' => 'videolearningtool-bookmark-input',
        'class' => 'form-control form-control-sm mb-1',
        'maxlength' => (string)$bookmarkmaxlength,
        'placeholder' => get_string('bookmark_placeholder', 'mod_videolearningtool'),
        'aria-describedby' => 'videolearningtool-bookmark-hint',
    ];
    if (!$islearner) {
        $bookmarkinputattributes['disabled'] = 'disabled';
    }
    echo html_writer::empty_tag('input', $bookmarkinputattributes);
    $bookmarksaveattributes = [
        'type' => 'button',
        'id' => 'videolearningtool-bookmark-save',
        'class' => 'btn btn-sm btn-primary',
        'aria-disabled' => $islearner ? 'false' : 'true',
        'aria-describedby' => 'videolearningtool-bookmark-hint',
    ];
    if (!$islearner) {
        $bookmarksaveattributes['disabled'] = 'disabled';
    }
    echo html_writer::tag('button', get_string('bookmark_save', 'mod_videolearningtool'), $bookmarksaveattributes);
    echo html_writer::tag(
        'p',
        get_string('bookmarks_hint', 'mod_videolearningtool'),
        ['id' => 'videolearningtool-bookmark-hint', 'class' => 'small text-muted mt-1 mb-1']
    );
    if (!$islearner) {
        echo $OUTPUT->notification(
            get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    }
    echo html_writer::end_div(); // Video Learning Tool-bookmark-composer.

    $bookmarks = $islearner ? $DB->get_records('videolearningtool_reactev', [
        'videolearningtoolid' => $videolearningtool->id,
        'userid' => $USER->id,
        'notetype' => 'bookmark',
        'isdeleted' => 0,
    ], 'timecreated DESC', 'id, videotime, notetext, timecreated', 0, $bookmarksmaxrendered + 1) : [];
    $bookmarkslimited = count($bookmarks) > $bookmarksmaxrendered;
    if ($bookmarkslimited) {
        array_pop($bookmarks);
    }
    $bookmarks = array_values($bookmarks);
    usort($bookmarks, static function (stdClass $left, stdClass $right): int {
        $timecompare = (float)$left->videotime <=> (float)$right->videotime;
        return $timecompare !== 0 ? $timecompare : (int)$left->timecreated <=> (int)$right->timecreated;
    });

    echo html_writer::start_tag('details', [
        'id' => 'videolearningtool-bookmarks-panel',
        'class' => 'videolearningtool-student-section videolearningtool-student-section-bookmarks mt-2 mb-2',
    ]);
    echo html_writer::tag(
        'summary',
        get_string('bookmarks_title', 'mod_videolearningtool'),
        ['class' => 'videolearningtool-student-section-summary']
    );
    echo html_writer::start_div('videolearningtool-student-section-body');
    if ($bookmarkslimited) {
        echo html_writer::tag(
            'p',
            get_string('bookmarks_view_limited', 'mod_videolearningtool', $bookmarksmaxrendered),
            ['class' => 'small text-muted']
        );
    }
    echo html_writer::start_tag('ol', [
        'id' => 'videolearningtool-bookmarks-list',
        'class' => 'videolearningtool-bookmarks-list list-unstyled mt-2',
        'aria-label' => get_string('bookmarks_list_label', 'mod_videolearningtool'),
    ]);
    if (empty($bookmarks)) {
        echo html_writer::tag(
            'li',
            get_string('bookmarks_none', 'mod_videolearningtool'),
            ['class' => 'videolearningtool-no-bookmarks-placeholder small text-muted']
        );
    }
    foreach ($bookmarks as $bookmark) {
        $formattedtime = videolearningtool_format_seconds((float)$bookmark->videotime);
        $bookmarklabel = (string)$bookmark->notetext;
        echo html_writer::start_tag('li', [
            'class' => 'videolearningtool-bookmark-item d-flex flex-wrap align-items-center gap-1',
            'data-bookmarkid' => (int)$bookmark->id,
            'data-videotime' => (float)$bookmark->videotime,
        ]);
        echo html_writer::tag('span', $formattedtime, ['class' => 'videolearningtool-bookmark-time text-muted small']);
        echo html_writer::tag('span', s($bookmarklabel), ['class' => 'videolearningtool-bookmark-label flex-grow-1']);
        echo html_writer::tag('button', get_string('bookmark_replay', 'mod_videolearningtool'), [
            'type' => 'button',
            'class' => 'btn btn-secondary btn-sm videolearningtool-replay',
            'data-time' => (float)$bookmark->videotime,
            'data-start' => (float)$bookmark->videotime,
            'aria-label' => get_string('bookmark_replay', 'mod_videolearningtool') . ' — ' .
                $bookmarklabel . ' — ' . $formattedtime,
        ]);
        echo html_writer::tag('button', get_string('bookmark_remove', 'mod_videolearningtool'), [
            'type' => 'button',
            'class' => 'btn btn-link btn-sm videolearningtool-delete-bookmark',
            'data-bookmarkid' => (int)$bookmark->id,
            'aria-label' => get_string('bookmark_remove', 'mod_videolearningtool') . ' — ' .
                $bookmarklabel . ' — ' . $formattedtime,
        ]);
        echo html_writer::end_tag('li');
    }
    echo html_writer::end_tag('ol');
    if ($islearner) {
        echo html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/mod/videolearningtool/bookmarks.php'))->out(false),
            'class' => 'mt-2',
        ]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'id', 'value' => $cm->id]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::tag('button', get_string('bookmark_export', 'mod_videolearningtool'), [
            'type' => 'submit',
            'class' => 'btn btn-outline-secondary btn-sm',
        ]);
        echo html_writer::end_tag('form');
    }
    echo html_writer::end_div(); // Video Learning Tool-student-section-body.
    echo html_writer::end_tag('details'); // Video Learning Tool-bookmarks-panel.
}

// Provider-neutral interactive WebVTT transcript panel.
if ($showtranscript) {
    echo html_writer::start_div('videolearningtool-transcript-panel', ['id' => 'videolearningtool-transcript-panel']);
    echo html_writer::tag(
        'h3',
        get_string('transcript_title', 'mod_videolearningtool'),
        ['class' => 'h6 mt-0 mb-1']
    );
    echo html_writer::tag(
        'p',
        get_string('transcript_source_notice', 'mod_videolearningtool'),
        ['class' => 'text-muted small mb-2']
    );
    echo html_writer::div(
        html_writer::tag(
            'p',
            get_string('transcript_loading', 'mod_videolearningtool'),
            ['class' => 'text-muted small', 'role' => 'status']
        ),
        'videolearningtool-transcript-content',
        ['id' => 'videolearningtool-transcript-content']
    );
    echo html_writer::end_div(); // Video Learning Tool-transcript-panel.
}


echo html_writer::end_div(); // Video Learning Tool-sidebar.
echo html_writer::end_div(); // Video Learning Tool-layout.
echo html_writer::end_div(); // Video Learning Tool-player-shell.

if (!empty($videolearningtool->forumpostingenabled)) {
    echo html_writer::start_div('videolearningtool-forum-action mt-3 mb-2', [
        'id' => 'videolearningtool-forum-action',
        'style' => 'max-width:' . (int)$playerwidth . 'px',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('forum:studentheading', 'mod_videolearningtool'),
        ['class' => 'h5 mb-2']
    );
    echo html_writer::tag(
        'p',
        get_string('forum:studenthelp', 'mod_videolearningtool'),
        ['class' => 'small text-muted mb-2']
    );
    $buttonattributes = [
        'type' => 'button',
        'class' => 'btn btn-secondary',
        'id' => $forumpostbuttonid,
        'aria-describedby' => $forumpoststatusid,
    ];
    if (!$forumpostavailable) {
        $buttonattributes['disabled'] = 'disabled';
    }
    echo html_writer::tag(
        'button',
        get_string('forum:addpostbutton', 'mod_videolearningtool'),
        $buttonattributes
    );
    $statusattributes = [
        'id' => $forumpoststatusid,
        'class' => $forumpostreason === '' ? 'visually-hidden' : 'd-block text-muted small mt-1',
        'role' => 'status',
    ];
    if ($forumpostreason === '') {
        $statusattributes['hidden'] = 'hidden';
    }
    echo html_writer::tag('span', $forumpostreason, $statusattributes);
    echo html_writer::end_div(); // Video Learning Tool-forum-action.
}


if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
    echo html_writer::start_tag('section', [
        'class' => 'videolearningtool-acknowledgement mt-4 mb-2',
        'aria-labelledby' => 'videolearningtool-acknowledgement-title',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('acknowledgement:heading', 'mod_videolearningtool'),
        ['id' => 'videolearningtool-acknowledgement-title', 'class' => 'h5 mb-2']
    );
    echo html_writer::div(
        format_text(
            (string)$videolearningtool->acknowledgementtext,
            (int)$videolearningtool->acknowledgementformat,
            ['context' => $context, 'trusted' => false]
        ),
        'videolearningtool-acknowledgement-statement mb-3'
    );
    if ($acknowledgementrecord) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:confirmedat', 'mod_videolearningtool', userdate(
                (int)$acknowledgementrecord->timeconfirmed,
                get_string('strftimedatetimeshort', 'langconfig')
            )),
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else if (!$islearner) {
        echo $OUTPUT->notification(
            get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    } else if (isguestuser()) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:guestunavailable', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    } else {
        if ($acknowledgementrequiresend && !$acknowledgementcanconfirm) {
            echo html_writer::div(
                get_string('acknowledgement:pendingvideoend', 'mod_videolearningtool'),
                'alert alert-info',
                ['id' => 'videolearningtool-acknowledgement-pending', 'role' => 'status']
            );
        }
        $form = html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/mod/videolearningtool/view.php', ['id' => $cm->id]))->out(false),
            'class' => 'videolearningtool-acknowledgement-form',
            'id' => 'videolearningtool-acknowledgement-form',
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'sesskey',
            'value' => sesskey(),
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'ackaction',
            'value' => 'confirm',
        ]);
        $form .= html_writer::start_div('form-check mb-3');
        $checkboxattributes = [
            'type' => 'checkbox',
            'name' => 'ackconfirm',
            'id' => 'id_ackconfirm',
            'value' => 1,
            'class' => 'form-check-input',
            'required' => 'required',
        ];
        if (!$acknowledgementcanconfirm) {
            $checkboxattributes['disabled'] = 'disabled';
            $checkboxattributes['aria-describedby'] = 'videolearningtool-acknowledgement-pending';
        }
        $form .= html_writer::empty_tag('input', $checkboxattributes);
        $form .= html_writer::label(
            get_string('acknowledgement:checkboxlabel', 'mod_videolearningtool'),
            'id_ackconfirm',
            false,
            ['class' => 'form-check-label']
        );
        $form .= html_writer::end_div();
        $buttonattributes = [
            'type' => 'submit',
            'class' => 'btn btn-primary',
            'id' => 'videolearningtool-acknowledgement-submit',
        ];
        if (!$acknowledgementcanconfirm) {
            $buttonattributes['disabled'] = 'disabled';
        }
        $form .= html_writer::tag(
            'button',
            get_string('acknowledgement:confirmbutton', 'mod_videolearningtool'),
            $buttonattributes
        );
        echo $form . html_writer::end_tag('form');
    }
    echo html_writer::tag(
        'p',
        get_string('acknowledgement:privacyhint', 'mod_videolearningtool'),
        ['class' => 'small text-muted mt-3 mb-0']
    );
    echo html_writer::end_tag('section');
}

echo $OUTPUT->footer();
