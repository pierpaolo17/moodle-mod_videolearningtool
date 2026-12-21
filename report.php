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
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_videolearningtool\local\report_table_sort;

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/locallib.php');

// phpcs:disable moodle.Commenting.InlineComment.DocBlock -- Static types for globals created by config.php.
/** @var moodle_database $DB Moodle database connection initialised by config.php. */
/** @var stdClass $USER Current Moodle user initialised by config.php. */
/** @var stdClass $CFG Moodle configuration initialised by config.php. */
/** @var moodle_page $PAGE Moodle page initialised by config.php. */
/** @var core_renderer $OUTPUT Moodle renderer initialised by config.php. */
// phpcs:enable moodle.Commenting.InlineComment.DocBlock

$id = required_param('id', PARAM_INT);
$sort = optional_param('sort', 'time', PARAM_ALPHA);
$mode = optional_param('mode', 'student', PARAM_ALPHA);
$aggregation = optional_param('aggregation', 'type', PARAM_ALPHA);
$window = optional_param('window', 0, PARAM_INT);
$export = optional_param('export', '', PARAM_ALPHANUMEXT);
$csvuserid = optional_param('csvuserid', 0, PARAM_INT);
$csvincludereactions = optional_param(
    'csvincludereactions',
    data_submitted() ? 0 : 1,
    PARAM_BOOL
);
$csvincludenotes = optional_param('csvincludenotes', 0, PARAM_BOOL);
$csvincludebookmarks = optional_param('csvincludebookmarks', 0, PARAM_BOOL);
$csvformat = optional_param('csvformat', 'detailed', PARAM_ALPHA);
$analyticsbinsize = optional_param('analyticsbinsize', 0, PARAM_INT);
$analyticsgroupid = optional_param('analyticsgroupid', 0, PARAM_INT);
$analyticsshowreactions = optional_param('analyticsshowreactions', 1, PARAM_BOOL);
$analyticsformat = optional_param('analyticsformat', '', PARAM_ALPHA);
$analyticsallcourses = optional_param('analyticsallcourses', 0, PARAM_BOOL);
$recalculateuserid = optional_param('recalculateuserid', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHA);
$resetaction = optional_param('resetaction', '', PARAM_ALPHA);
$useridfilter = optional_param('userid', 0, PARAM_INT);
$reactionidfilter = optional_param('reactionid', 0, PARAM_INT);
$notepage = max(0, optional_param('notepage', 0, PARAM_INT));
$notecreatedfrom = videolearningtool_optional_iso_date_param('notecreatedfrom');
$notecreatedto = videolearningtool_optional_iso_date_param('notecreatedto');
$timefrom = \mod_videolearningtool\local\report_time_filter::optional_time_param('timefrom');
$timeto = \mod_videolearningtool\local\report_time_filter::optional_time_param('timeto');
if ($timefrom !== null && $timeto !== null && $timeto < $timefrom) {
    [$timefrom, $timeto] = [$timeto, $timefrom];
}
$notecreatedfromts = \mod_videolearningtool\local\report_time_filter::date_to_timestamp($notecreatedfrom);
$notecreatedtots = \mod_videolearningtool\local\report_time_filter::end_date_to_timestamp($notecreatedto);
if ($notecreatedfromts && $notecreatedtots && $notecreatedtots < $notecreatedfromts) {
    [$notecreatedfromts, $notecreatedtots] = [$notecreatedtots, $notecreatedfromts];
}

$cm = get_coursemodule_from_id('videolearningtool', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$videolearningtool = $DB->get_record('videolearningtool', ['id' => $cm->instance], '*', MUST_EXIST);
$csvincludenotes = !empty($videolearningtool->studentnotesenabled) && $csvincludenotes;
$csvincludebookmarks = !empty($videolearningtool->bookmarksenabled) && $csvincludebookmarks;
require_login($course, true, $cm);
$context = context_module::instance($cm->id);
$canviewfullreport = \mod_videolearningtool\local\report_access::has_legacy_full_access($context);
$canviewaggregatereport = \mod_videolearningtool\local\report_access::can_view_aggregate($context);
$canviewindividualreport = \mod_videolearningtool\local\report_access::can_view_individual($context);
$canexportaggregatereport = \mod_videolearningtool\local\report_access::can_export_aggregate($context);
$canexportindividualreport = \mod_videolearningtool\local\report_access::can_export_individual($context);
$canviewownreport = has_capability('mod/videolearningtool:viewownreport', $context);
[$learnerwhere, $learnerparams] = \mod_videolearningtool\local\learner_scope::sql(
    $context,
    $cm,
    $course,
    (int)$USER->id
);

$window = $window ?: (int)$videolearningtool->clusterwindow;
$validwindows = [10, 15, 20, 30, 60];
if (!in_array($window, $validwindows, true)) {
    $window = 30;
}
$mode = in_array($mode, ['student', 'cumulative', 'analytics', 'export', 'recalculate'], true) ? $mode : 'student';
if ($mode === 'student' && !$canviewindividualreport && !$canviewownreport && $canviewaggregatereport) {
    // Aggregate-only report viewers land on a report they are authorised to use.
    $mode = 'cumulative';
}
if ($action !== '' || $resetaction !== '' || $mode === 'recalculate') {
    // Mutating/report-maintenance actions retain the historical full-report gate.
    require_capability('mod/videolearningtool:viewreport', $context);
}
if ($mode === 'analytics' || $mode === 'cumulative') {
    if (!$canviewaggregatereport) {
        require_capability('mod/videolearningtool:viewaggregatereport', $context);
    }
} else if ($mode === 'export') {
    if (!$canviewindividualreport) {
        require_capability('mod/videolearningtool:viewindividualreport', $context);
    }
    if (!$canexportindividualreport) {
        require_capability('mod/videolearningtool:exportindividualreport', $context);
    }
} else if (!$canviewindividualreport) {
    require_capability('mod/videolearningtool:viewownreport', $context);
    // Users with only the own-report capability may see only their own student report.
    $mode = 'student';
    $useridfilter = (int)$USER->id;
}
if (
    $useridfilter > 0
    && !$canviewindividualreport
    && !($mode === 'student' && $useridfilter === (int)$USER->id && $canviewownreport)
) {
    require_capability('mod/videolearningtool:viewindividualreport', $context);
}
$reportminusers = $canviewindividualreport
    ? \mod_videolearningtool\local\analytics::EXACT_REPORT_MIN_USERS
    : videolearningtool_get_config_int('analyticsminusers', 5, 2, 50);
$aggregation = in_array($aggregation, ['type', 'peak'], true) ? $aggregation : 'type';
$sort = in_array($sort, ['time', 'reaction', 'clicks'], true) ? $sort : 'time';
$csvformat = in_array($csvformat, ['detailed', 'summary', 'overall'], true) ? $csvformat : 'detailed';

if (
    $useridfilter > 0
    && !\mod_videolearningtool\local\learner_scope::user_is_visible(
        $context,
        $cm,
        $course,
        (int)$USER->id,
        $useridfilter
    )
) {
    throw new moodle_exception('invaliduser', 'error');
}

if ($mode === 'analytics') {
    require_once($CFG->libdir . '/grouplib.php');

    $coursecontext = context_course::instance($course->id);
    $currentanalyticsinstance = clone $videolearningtool;
    $currentanalyticsinstance->cmid = (int)$cm->id;
    $currentanalyticsinstance->groupmode = (int)$cm->groupmode;
    $currentanalyticsinstance->groupingid = (int)$cm->groupingid;
    $currentanalyticsinstance->coursefullname = (string)$course->fullname;
    $currentanalyticsinstance->coursegroupmode = (int)$course->groupmode;
    $currentanalyticsinstance->groupmodeforce = (int)$course->groupmodeforce;
    $currentanalyticsinstance->contextid = (int)$context->id;

    if ($analyticsallcourses) {
        $analyticsinstances = \mod_videolearningtool\local\analytics_scope::matching_accessible_instances(
            $videolearningtool,
            $cm,
            (int)$USER->id
        );
        if (!$analyticsinstances) {
            $analyticsinstances = [(int)$videolearningtool->id => $currentanalyticsinstance];
        }
        $analyticsgroupid = 0;
    } else {
        $analyticsinstances = [(int)$videolearningtool->id => $currentanalyticsinstance];
    }

    $providerdataid = in_array((string)$videolearningtool->videosource, ['youtube', 'vimeo'], true)
        ? trim((string)$videolearningtool->videoid)
        : '';

    $groupoptions = [0 => get_string('report:analytics_allusers', 'mod_videolearningtool')];
    if (!$analyticsallcourses) {
        $canaccessallgroups = has_capability('moodle/site:accessallgroups', $context);
        $activitygroupmode = groups_get_activity_groupmode($cm, $course);
        $restricttoowngroups = \mod_videolearningtool\local\analytics::restrict_to_own_groups(
            $activitygroupmode,
            $canaccessallgroups
        );
        $groupuserid = $restricttoowngroups ? (int)$USER->id : 0;
        $groups = groups_get_all_groups($course->id, $groupuserid, (int)$cm->groupingid, 'g.id,g.name');
        foreach ($groups as $group) {
            $groupoptions[(int)$group->id] = format_string($group->name, true, ['context' => $coursecontext]);
        }
        if ($analyticsgroupid > 0 && !isset($groupoptions[$analyticsgroupid])) {
            throw new invalid_parameter_exception(get_string('report:analytics_invalidgroup', 'mod_videolearningtool'));
        }
    }

    foreach ($analyticsinstances as $scopeinstance) {
        if (!$analyticsallcourses && (int)$scopeinstance->id === (int)$videolearningtool->id && $analyticsgroupid > 0) {
            $scopeinstance->analyticsgroupids = [$analyticsgroupid];
            continue;
        }
        $scopeinstance->analyticsgroupids = \mod_videolearningtool\local\analytics_scope::accessible_group_ids(
            $scopeinstance,
            (int)$USER->id
        );
    }

    // Analytics duration is teacher-authoritative. Client/state/segment values never extend it.
    $duration = 0.0;
    $canviewexactanalytics = true;
    foreach ($analyticsinstances as $scopeinstance) {
        $duration = max($duration, (float)$scopeinstance->durationseconds);
        $scopecontext = context_module::instance((int)$scopeinstance->cmid, IGNORE_MISSING);
        if (
            !$scopecontext
            || !\mod_videolearningtool\local\report_access::can_view_individual(
                $scopecontext,
                (int)$USER->id
            )
        ) {
            $canviewexactanalytics = false;
        }
    }
    $analyticsbinsize = \mod_videolearningtool\local\analytics::normalise_bin_size($analyticsbinsize, $duration);
    // Exact aggregates are safe only when every included activity permits individual report access.
    $minusers = $canviewexactanalytics
        ? \mod_videolearningtool\local\analytics::EXACT_REPORT_MIN_USERS
        : videolearningtool_get_config_int('analyticsminusers', 5, 2, 50);

    [$analyticsscopewhere, $segmentparams] = \mod_videolearningtool\local\report_analytics_query::analytics_scope_condition(
        $analyticsinstances,
        'analyticssegment',
        (int)$USER->id
    );
    [$statewhere, $stateparams] = \mod_videolearningtool\local\report_analytics_query::analytics_state_condition(
        $analyticsscopewhere,
        $segmentparams,
        $providerdataid
    );
    [$segmentwhere, $segmentparams] = \mod_videolearningtool\local\report_analytics_query::analytics_segment_condition(
        $analyticsscopewhere,
        $segmentparams,
        $providerdataid
    );
    $segmentrs = $DB->get_recordset_select(
        'videolearningtool_seg',
        $segmentwhere,
        $segmentparams,
        'userid ASC, id ASC',
        'id, userid, videotimestart, videotimeend'
    );
    try {
        $rawanalytics = \mod_videolearningtool\local\analytics::build($segmentrs, $duration, $analyticsbinsize);
    } finally {
        $segmentrs->close();
    }

    // Aggregate states recover unique watched coverage when raw segments are incomplete.
    // Multiple states for the same Moodle user are merged across accessible courses.
    $staters = $DB->get_recordset_select(
        'videolearningtool_state',
        $statewhere,
        $stateparams,
        'userid ASC, id ASC',
        'id, userid, intervaljson'
    );
    try {
        $stateanalytics = \mod_videolearningtool\local\analytics::build_from_states(
            $staters,
            $duration,
            $analyticsbinsize
        );
    } finally {
        $staters->close();
    }
    $analyticsstatefallback = \mod_videolearningtool\local\report_support::analytics_prefers_state_fallback(
        $rawanalytics,
        $stateanalytics
    );
    $analytics = $analyticsstatefallback ? $stateanalytics : $rawanalytics;
    $analytics = \mod_videolearningtool\local\analytics::apply_privacy_threshold($analytics, $minusers);

    $reactionclusters = [];
    $reactionclusterstruncated = false;
    $reactionsummary = [
        'hasdata' => false,
        'eventcount' => 0,
        'studentcount' => 0,
        'suppressed' => false,
    ];
    $reactionanalyticsenabled = count(array_filter(
        $analyticsinstances,
        static fn(stdClass $scopeinstance): bool => !empty($scopeinstance->reactionsenabled)
    )) > 0;
    $showreactionanalytics = $reactionanalyticsenabled && $analyticsshowreactions;
    if ($reactionanalyticsenabled) {
        [$reactionwhere, $reactionparams] = \mod_videolearningtool\local\report_analytics_query::analytics_scope_condition(
            $analyticsinstances,
            'analyticsreaction',
            (int)$USER->id
        );
        [$reactionwhere, $reactionparams] = \mod_videolearningtool\local\report_analytics_query::analytics_reaction_condition(
            $reactionwhere,
            $reactionparams,
            $providerdataid
        );
        $reactionsummaryrecord = $DB->get_record_sql(
            "SELECT COUNT(id) AS eventcount, COUNT(DISTINCT userid) AS studentcount
               FROM {videolearningtool_reactev}
              WHERE {$reactionwhere}",
            $reactionparams
        );
        $reactionsummary = \mod_videolearningtool\local\analytics::reaction_summary(
            (int)($reactionsummaryrecord->eventcount ?? 0),
            (int)($reactionsummaryrecord->studentcount ?? 0),
            $minusers
        );

        if ($analyticsshowreactions) {
            $reactionrs = $DB->get_recordset_select(
                'videolearningtool_reactev',
                $reactionwhere,
                $reactionparams,
                'videotime ASC, id ASC',
                'id, videolearningtoolid, userid, reactionid, reactionkey, reactionlabel, videotime'
            );
            try {
                $reactionresult = \mod_videolearningtool\local\analytics::cluster_reactions(
                    $reactionrs,
                    max(1, (int)$videolearningtool->clusterwindow),
                    $minusers
                );
                $reactionclusters = $reactionresult['clusters'];
                $reactionclusterstruncated = $reactionresult['truncated'];
            } finally {
                $reactionrs->close();
            }
        }
    }

    $bookmarksummary = [
        'hasdata' => false,
        'eventcount' => 0,
        'studentcount' => 0,
        'suppressed' => false,
    ];
    $bookmarkinstances = array_filter(
        $analyticsinstances,
        static fn(stdClass $scopeinstance): bool => !empty($scopeinstance->bookmarksenabled)
    );
    $bookmarkanalyticsenabled = !empty($bookmarkinstances);
    if ($bookmarkanalyticsenabled) {
        [$bookmarkwhere, $bookmarkparams] = \mod_videolearningtool\local\report_analytics_query::analytics_scope_condition(
            $bookmarkinstances,
            'analyticsbookmark',
            (int)$USER->id
        );
        [$bookmarkwhere, $bookmarkparams] = \mod_videolearningtool\local\report_analytics_query::analytics_bookmark_condition(
            $bookmarkwhere,
            $bookmarkparams,
            $providerdataid
        );
        $bookmarksummaryrecord = $DB->get_record_sql(
            "SELECT COUNT(id) AS eventcount, COUNT(DISTINCT userid) AS studentcount
               FROM {videolearningtool_reactev}
              WHERE {$bookmarkwhere}",
            $bookmarkparams
        );
        $bookmarksummary = \mod_videolearningtool\local\analytics::count_summary(
            (int)($bookmarksummaryrecord->eventcount ?? 0),
            (int)($bookmarksummaryrecord->studentcount ?? 0),
            $minusers
        );
    }

    $acknowledgementsummary = \mod_videolearningtool\local\acknowledgement::analytics_summary([], $minusers);
    $acknowledgementinstances = array_filter(
        $analyticsinstances,
        static fn(stdClass $scopeinstance): bool =>
            \mod_videolearningtool\local\acknowledgement::is_enabled($scopeinstance)
    );
    $acknowledgementanalyticsenabled = !empty($acknowledgementinstances);
    [$acknowledgementanytimecount, $acknowledgementvideoendcount] =
        \mod_videolearningtool\local\report_support::analytics_acknowledgement_timing_counts($acknowledgementinstances);
    if ($acknowledgementanalyticsenabled) {
        [$acknowledgementwhere, $acknowledgementparams] =
            \mod_videolearningtool\local\report_analytics_query::acknowledgement_scope_condition(
                $acknowledgementinstances,
                'analyticsacknowledgement',
                (int)$USER->id
            );
        $acknowledgementrs = $DB->get_recordset_select(
            'videolearningtool_acknowledge',
            $acknowledgementwhere,
            $acknowledgementparams,
            'id ASC',
            'id, videolearningtoolid, userid, viewedseconds, viewedpercent, timeconfirmed'
        );
        try {
            $acknowledgementsummary = \mod_videolearningtool\local\acknowledgement::analytics_summary(
                $acknowledgementrs,
                $minusers
            );
        } finally {
            $acknowledgementrs->close();
        }
    }

    $acknowledgementsummary['enabledactivitycount'] = count($acknowledgementinstances);
    $acknowledgementsummary['anytimeactivitycount'] = $acknowledgementanytimecount;
    $acknowledgementsummary['videoendactivitycount'] = $acknowledgementvideoendcount;

    $integritysummary = \mod_videolearningtool\local\integrity::summarise([], $minusers);
    $integrityinstances = array_filter(
        $analyticsinstances,
        static fn(stdClass $scopeinstance): bool => !empty($scopeinstance->integrityindicatorsenabled)
    );
    $integrityanalyticsenabled = !empty($integrityinstances);
    $integrityfocusinstances = array_filter(
        $analyticsinstances,
        static fn(stdClass $scopeinstance): bool => !empty($scopeinstance->pauseonfocusloss)
            || !empty($scopeinstance->preventpictureinpicture)
            || !empty($scopeinstance->randomfocuspauses)
    );
    $integrityfocuscontrolsenabled = !empty($integrityfocusinstances);
    if ($integrityanalyticsenabled) {
        [$integritywhere, $integrityparams] = \mod_videolearningtool\local\report_analytics_query::analytics_scope_condition(
            $integrityinstances,
            'analyticsintegrity',
            (int)$USER->id
        );
        [$integritywhere, $integrityparams] = \mod_videolearningtool\local\report_analytics_query::analytics_integrity_condition(
            $integritywhere,
            $integrityparams,
            $providerdataid
        );
        $integrityrows = $DB->get_records_sql(
            "SELECT eventtype, COUNT(id) AS eventcount, COUNT(DISTINCT userid) AS studentcount
               FROM {videolearningtool_integrity}
              WHERE {$integritywhere}
           GROUP BY eventtype",
            $integrityparams
        );
        $integritysummary = \mod_videolearningtool\local\integrity::summarise($integrityrows, $minusers);
    }

    $reactionbybin = [];
    foreach ($reactionclusters as $cluster) {
        $binindex = min(
            max(0, count($analytics['bins']) - 1),
            max(0, (int)floor($cluster['timestamp'] / max(1, $analytics['binsize'])))
        );
        if (!isset($reactionbybin[$binindex])) {
            $reactionbybin[$binindex] = ['clusters' => 0, 'events' => 0];
        }
        $reactionbybin[$binindex]['clusters']++;
        $reactionbybin[$binindex]['events'] += (int)$cluster['count'];
    }
    foreach ($analytics['bins'] as $binindex => &$bin) {
        $bin['reactionclusters'] = $reactionbybin[$binindex]['clusters'] ?? 0;
        $bin['reactionevents'] = $reactionbybin[$binindex]['events'] ?? 0;
    }
    unset($bin);

    $hasmaskedbins = count(array_filter($analytics['bins'], static function (array $bin): bool {
        return !empty($bin['suppressed']);
    })) > 0;
    $viewertotalsuppressed = !empty($analytics['totalsuppressed']);
    $repeatmetricsavailable = !empty($analytics['repeatmetricsavailable']);
    $hasmaskedrepeats = $repeatmetricsavailable && count(array_filter(
        $analytics['bins'],
        static function (array $bin): bool {
            return !empty($bin['repeatsuppressed']);
        }
    )) > 0;
    $viewingprivacysuppressed = !empty($analytics['datasetsuppressed']);
    $reactionprivacysuppressed = !empty($reactionsummary['hasdata']) && !empty($reactionsummary['suppressed']);
    $eventsummaryexportenabled = $reactionanalyticsenabled || $bookmarkanalyticsenabled || $integrityanalyticsenabled;
    $summaryexportavailable = $acknowledgementanalyticsenabled
        || !empty($reactionsummary['hasdata'])
        || $bookmarkanalyticsenabled
        || $integrityanalyticsenabled;
    $analyticsformats = \mod_videolearningtool\local\analytics_table_export::enabled_formats();

    if ($analyticsformat !== '') {
        if (!data_submitted()) {
            throw new moodle_exception('invalidrequest', 'error');
        }
        if (!$canexportaggregatereport) {
            require_capability('mod/videolearningtool:exportaggregatereport', $context);
        }
        require_sesskey();
        $viewingexportavailable = $duration > 0
            && (int)$analytics['viewers'] > 0
            && !$viewingprivacysuppressed;
        if (
            !in_array($analyticsformat, $analyticsformats, true)
            || (!$viewingexportavailable && !$summaryexportavailable)
        ) {
            throw new moodle_exception('report:analytics_export_unavailable', 'mod_videolearningtool');
        }
        $exportcolumns = $eventsummaryexportenabled
            ? \mod_videolearningtool\local\analytics_table_export::export_columns_with_event_summaries(
                $showreactionanalytics,
                $acknowledgementanalyticsenabled
            )
            : \mod_videolearningtool\local\analytics_table_export::export_columns(
                $showreactionanalytics,
                $acknowledgementanalyticsenabled
            );
        $exportrows = \mod_videolearningtool\local\analytics_table_export::export_rows(
            $viewingexportavailable ? $analytics['bins'] : [],
            $duration,
            $repeatmetricsavailable,
            $showreactionanalytics,
            $minusers,
            $acknowledgementanalyticsenabled ? $acknowledgementsummary : null,
            $reactionanalyticsenabled ? $reactionsummary : null,
            $bookmarkanalyticsenabled ? $bookmarksummary : null,
            $integrityanalyticsenabled ? $integritysummary : null
        );
        \mod_videolearningtool\event\report_exported::create([
            'context' => $context,
            'objectid' => (int)$videolearningtool->id,
            'other' => [
                'exporttype' => 'analytics_' . $analyticsformat,
                'fieldcount' => count($exportcolumns),
            ],
        ])->trigger();
        $filename = clean_filename('videolearningtool-analytics-' . format_string(
            $videolearningtool->name,
            true,
            ['context' => $context]
        ));
        \core\dataformat::download_data($filename, $analyticsformat, $exportcolumns, $exportrows);
        exit;
    }

    $analyticsactivitycount = count($analyticsinstances);
    $analyticscoursecount = count(array_unique(array_map(
        static fn(stdClass $scopeinstance): int => (int)$scopeinstance->course,
        $analyticsinstances
    )));
    $PAGE->set_url('/mod/videolearningtool/report.php', [
        'id' => $cm->id,
        'mode' => 'analytics',
        'analyticsbinsize' => $analyticsbinsize,
        'analyticsgroupid' => $analyticsgroupid,
        'analyticsshowreactions' => $analyticsshowreactions,
        'analyticsallcourses' => $analyticsallcourses,
    ]);
    $PAGE->set_context($context);
    $PAGE->set_title(format_string($videolearningtool->name, true, ['context' => $context]));
    $PAGE->set_heading(format_string($course->fullname, true, ['context' => $coursecontext]));

    echo $OUTPUT->header();
    echo $OUTPUT->heading(get_string('reportteacher', 'mod_videolearningtool'));
    echo $OUTPUT->tabtree(\mod_videolearningtool\local\report_support::tabs(
        $cm->id,
        $canviewindividualreport || $canviewownreport,
        $canviewaggregatereport,
        $canviewindividualreport && $canexportindividualreport,
        $canviewfullreport
    ), $mode);
    echo $OUTPUT->heading(get_string('report:analytics_heading', 'mod_videolearningtool'), 3);

    $filterform = html_writer::start_tag('form', [
        'method' => 'get',
        'action' => (new moodle_url('/mod/videolearningtool/report.php'))->out(false),
        'class' => 'videolearningtool-analytics-filters mb-3',
    ]);
    $filterform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'id', 'value' => $cm->id]);
    $filterform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'mode', 'value' => 'analytics']);
    $filterform .= html_writer::start_div('form-group mr-3 mb-2');
    $filterform .= html_writer::label(
        get_string('report:analytics_binsize', 'mod_videolearningtool'),
        'id_analyticsbinsize',
        false,
        ['class' => 'd-block']
    );
    $binsizeoptions = [];
    foreach (\mod_videolearningtool\local\analytics::BIN_SIZES as $option) {
        $binsizeoptions[$option] = get_string('report:analytics_binsize_option', 'mod_videolearningtool', $option);
    }
    if (!isset($binsizeoptions[$analyticsbinsize])) {
        $binsizeoptions[$analyticsbinsize] = get_string(
            'report:analytics_binsize_auto',
            'mod_videolearningtool',
            $analyticsbinsize
        );
        ksort($binsizeoptions);
    }
    $filterform .= html_writer::select(
        $binsizeoptions,
        'analyticsbinsize',
        $analyticsbinsize,
        false,
        ['id' => 'id_analyticsbinsize', 'class' => 'custom-select']
    );
    $filterform .= html_writer::end_div();

    $filterform .= html_writer::start_div('form-group mr-3 mb-2 align-self-end');
    $filterform .= html_writer::empty_tag('input', [
        'type' => 'hidden',
        'name' => 'analyticsallcourses',
        'value' => 0,
    ]);
    $allcoursesattributes = [
        'type' => 'checkbox',
        'name' => 'analyticsallcourses',
        'id' => 'id_analyticsallcourses',
        'value' => 1,
        'class' => 'form-check-input',
        'aria-describedby' => 'id_analyticsallcourses_help',
    ];
    if ($analyticsallcourses) {
        $allcoursesattributes['checked'] = 'checked';
    }
    $filterform .= html_writer::start_div('form-check');
    $filterform .= html_writer::empty_tag('input', $allcoursesattributes);
    $filterform .= html_writer::label(
        get_string('report:analytics_allcourses', 'mod_videolearningtool'),
        'id_analyticsallcourses',
        false,
        ['class' => 'form-check-label']
    );
    $filterform .= html_writer::end_div();
    $filterform .= html_writer::div(
        get_string('report:analytics_allcourses_help', 'mod_videolearningtool'),
        'form-text text-muted small',
        ['id' => 'id_analyticsallcourses_help']
    );
    $filterform .= html_writer::end_div();

    if (!$analyticsallcourses && count($groupoptions) > 1) {
        $filterform .= html_writer::start_div('form-group mr-3 mb-2');
        $filterform .= html_writer::label(
            get_string('report:analytics_group', 'mod_videolearningtool'),
            'id_analyticsgroupid',
            false,
            ['class' => 'd-block']
        );
        $filterform .= html_writer::select(
            $groupoptions,
            'analyticsgroupid',
            $analyticsgroupid,
            false,
            ['id' => 'id_analyticsgroupid', 'class' => 'custom-select']
        );
        $filterform .= html_writer::end_div();
    }

    if ($reactionanalyticsenabled) {
        $filterform .= html_writer::start_div('form-check mr-3 mb-2 align-self-end');
        $filterform .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'analyticsshowreactions',
            'value' => 0,
        ]);
        $reactioncheckboxattributes = [
            'type' => 'checkbox',
            'name' => 'analyticsshowreactions',
            'id' => 'id_analyticsshowreactions',
            'value' => 1,
            'class' => 'form-check-input',
        ];
        if ($analyticsshowreactions) {
            $reactioncheckboxattributes['checked'] = 'checked';
        }
        $filterform .= html_writer::empty_tag('input', $reactioncheckboxattributes);
        $filterform .= html_writer::label(
            get_string('report:analytics_showreactions', 'mod_videolearningtool'),
            'id_analyticsshowreactions',
            false,
            ['class' => 'form-check-label']
        );
        $filterform .= html_writer::end_div();
    }
    $filterform .= html_writer::tag('button', get_string('report:analytics_apply', 'mod_videolearningtool'), [
        'type' => 'submit',
        'class' => 'btn btn-primary mb-2 align-self-end',
    ]);
    $filterform .= html_writer::end_tag('form');
    echo $filterform;

    if ($analyticsallcourses) {
        $scopemessage = $analyticsactivitycount > 1
            ? get_string('report:analytics_allcourses_scope', 'mod_videolearningtool', [
                'activities' => $analyticsactivitycount,
                'courses' => $analyticscoursecount,
            ])
            : get_string('report:analytics_allcourses_single', 'mod_videolearningtool');
        echo html_writer::div($scopemessage, 'alert alert-info small');
        echo html_writer::div(
            get_string('report:analytics_allcourses_groups', 'mod_videolearningtool'),
            'alert alert-light small'
        );
    }

    echo \mod_videolearningtool\local\report_view::analytics_methodology(
        $minusers,
        $hasmaskedbins || $hasmaskedrepeats,
        $bookmarkanalyticsenabled,
        $integrityanalyticsenabled || $integrityfocuscontrolsenabled,
        $acknowledgementanalyticsenabled
    );
    if ($analyticsstatefallback) {
        echo $OUTPUT->notification(
            get_string('report:analytics_statefallback', 'mod_videolearningtool'),
            'info'
        );
    }
    if ($reactionclusterstruncated) {
        echo $OUTPUT->notification(
            get_string(
                'report:analytics_reactionlimit',
                'mod_videolearningtool',
                \mod_videolearningtool\local\analytics::MAX_REACTION_CLUSTERS
            ),
            'warning'
        );
    }

    echo \mod_videolearningtool\local\report_summary_view::reaction_summary($reactionsummary);
    if ($bookmarkanalyticsenabled) {
        echo \mod_videolearningtool\local\report_summary_view::bookmark_summary($bookmarksummary, $minusers);
    }
    if ($acknowledgementanalyticsenabled) {
        echo \mod_videolearningtool\local\report_summary_view::acknowledgement_summary(
            $acknowledgementsummary,
            $minusers,
            count($acknowledgementinstances),
            $acknowledgementanytimecount,
            $acknowledgementvideoendcount
        );
    }
    if ($integrityanalyticsenabled) {
        echo \mod_videolearningtool\local\report_integrity_view::integrity_summary(
            $integritysummary,
            $minusers,
            count($integrityinstances),
            $PAGE->url
        );
    } else if ($integrityfocuscontrolsenabled) {
        echo \mod_videolearningtool\local\report_integrity_view::integrity_controls_without_recording_summary();
    } else {
        echo \mod_videolearningtool\local\report_integrity_view::integrity_disabled_summary();
    }
    if (
        $analyticsshowreactions
        && !empty($reactionsummary['hasdata'])
        && !$reactionsummary['suppressed']
        && !$reactionclusters
    ) {
        echo $OUTPUT->notification(
            get_string('report:analytics_reactionclusters_none', 'mod_videolearningtool'),
            'info'
        );
    }

    $downloadparams = [
        'id' => $cm->id,
        'mode' => 'analytics',
        'analyticsbinsize' => $analyticsbinsize,
        'analyticsgroupid' => $analyticsgroupid,
        'analyticsshowreactions' => $analyticsshowreactions,
        'analyticsallcourses' => $analyticsallcourses,
    ];
    if (
        $canexportaggregatereport
        && (
            $summaryexportavailable
            || ($duration > 0 && (int)$analytics['viewers'] > 0 && !$viewingprivacysuppressed)
        )
    ) {
        echo \mod_videolearningtool\local\report_view::analytics_download($analyticsformats, $downloadparams);
    }

    if ($duration <= 0) {
        echo $OUTPUT->notification(get_string('report:analytics_noduration', 'mod_videolearningtool'), 'warning');
        echo $OUTPUT->footer();
        exit;
    }
    if ((int)$analytics['viewers'] === 0) {
        $haseventsummary = !empty($reactionsummary['hasdata']) || !empty($bookmarksummary['hasdata'])
            || $acknowledgementanalyticsenabled
            || count(array_filter($integritysummary, static fn(array $item): bool => !empty($item['hasdata']))) > 0;
        if (!$reactionclusters && !$haseventsummary) {
            echo $OUTPUT->notification(get_string('report:analytics_nodata', 'mod_videolearningtool'), 'notifymessage');
            echo $OUTPUT->footer();
            exit;
        }
        echo $OUTPUT->notification(
            get_string('report:analytics_noviewingdata_events', 'mod_videolearningtool'),
            'info'
        );
        echo \mod_videolearningtool\local\report_timeline_view::reaction_clusters($reactionclusters, $duration, $PAGE->url);
        echo $OUTPUT->footer();
        exit;
    }
    if ($viewingprivacysuppressed) {
        if ($reactionclusters) {
            echo \mod_videolearningtool\local\report_timeline_view::reaction_clusters($reactionclusters, $duration, $PAGE->url);
        }
        echo $OUTPUT->footer();
        exit;
    }

    [$topwatched, $topreplayed, $drops] = \mod_videolearningtool\local\report_support::analytics_highlights(
        $analytics['bins'],
        $repeatmetricsavailable
    );

    $peakinterval = $topwatched
        ? \mod_videolearningtool\local\report_timeline_view::analytics_interval(
            $topwatched[0]['start'],
            $topwatched[0]['end'],
            $duration
        )
        : get_string('report:analytics_none', 'mod_videolearningtool');
    $privacyhidden = get_string('report:analytics_notavailable_privacy', 'mod_videolearningtool');
    $summarycards = [
        [
            get_string('report:analytics_totalviewers', 'mod_videolearningtool'),
            $viewertotalsuppressed ? $privacyhidden : (string)(int)$analytics['viewers'],
        ],
        [
            get_string('report:analytics_uniquetime', 'mod_videolearningtool'),
            $hasmaskedbins ? $privacyhidden : videolearningtool_format_seconds($analytics['uniqueseconds']),
        ],
        [
            get_string('report:analytics_repeattime', 'mod_videolearningtool'),
            !$repeatmetricsavailable
                ? get_string('report:analytics_repeat_unavailable', 'mod_videolearningtool')
                : (($hasmaskedbins || $hasmaskedrepeats)
                    ? $privacyhidden
                    : videolearningtool_format_seconds($analytics['repeatseconds'])),
        ],
        [get_string('report:analytics_peakinterval', 'mod_videolearningtool'), $peakinterval],
    ];
    echo html_writer::start_div('videolearningtool-analytics-summary');
    foreach ($summarycards as [$label, $value]) {
        echo html_writer::div(
            html_writer::div(s($value), 'videolearningtool-analytics-summary-value') .
                html_writer::div(s($label), 'videolearningtool-analytics-summary-label'),
            'videolearningtool-analytics-summary-card'
        );
    }
    echo html_writer::end_div();

    echo $OUTPUT->heading(get_string('report:analytics_heatmap_title', 'mod_videolearningtool'), 4);
    echo \mod_videolearningtool\local\report_timeline_view::analytics_heatmap(
        $analytics['bins'],
        $duration,
        $reactionclusters,
        $minusers
    );
    echo \mod_videolearningtool\local\report_timeline_view::heatmap_legend(
        $showreactionanalytics && !empty($reactionclusters),
        $hasmaskedbins
    );
    echo \mod_videolearningtool\local\report_timeline_view::reaction_clusters($reactionclusters, $duration, $PAGE->url);
    echo $OUTPUT->heading(get_string('report:analytics_retention_title', 'mod_videolearningtool'), 4);
    echo \mod_videolearningtool\local\report_timeline_view::analytics_retention($analytics['bins'], $duration);

    $lists = [
        [get_string('report:analytics_topwatched', 'mod_videolearningtool'), $topwatched, 'watched'],
        [get_string('report:analytics_topreplayed', 'mod_videolearningtool'), $topreplayed, 'replayed'],
        [get_string('report:analytics_largestdrops', 'mod_videolearningtool'), $drops, 'drops'],
    ];
    echo html_writer::start_div('videolearningtool-analytics-highlights');
    foreach ($lists as [$heading, $items, $listtype]) {
        $listitems = [];
        foreach ($items as $item) {
            if ($listtype === 'watched') {
                $listitems[] = get_string('report:analytics_topwatched_item', 'mod_videolearningtool', [
                    'interval' => \mod_videolearningtool\local\report_timeline_view::analytics_interval(
                        $item['start'],
                        $item['end'],
                        $duration
                    ),
                    'viewers' => (int)$item['viewers'],
                ]);
            } else if ($listtype === 'replayed') {
                $listitems[] = get_string('report:analytics_topreplayed_item', 'mod_videolearningtool', [
                    'interval' => \mod_videolearningtool\local\report_timeline_view::analytics_interval(
                        $item['start'],
                        $item['end'],
                        $duration
                    ),
                    'time' => videolearningtool_format_seconds((float)$item['repeatseconds']),
                ]);
            } else {
                $listitems[] = get_string('report:analytics_drop_item', 'mod_videolearningtool', [
                    'from' => \mod_videolearningtool\local\report_timeline_view::analytics_interval(
                        $item['from']['start'],
                        $item['from']['end'],
                        $duration
                    ),
                    'to' => \mod_videolearningtool\local\report_timeline_view::analytics_interval(
                        $item['to']['start'],
                        $item['to']['end'],
                        $duration
                    ),
                    'count' => (int)$item['count'],
                ]);
            }
        }
        $content = $listitems
            ? html_writer::alist($listitems, ['class' => 'mb-0'])
            : html_writer::div(get_string('report:analytics_none', 'mod_videolearningtool'), 'text-muted');
        echo html_writer::div(
            html_writer::tag('h5', s($heading)) . $content,
            'videolearningtool-analytics-highlight-card'
        );
    }
    echo html_writer::end_div();

    $table = new html_table();
    $table->attributes['id'] = 'videolearningtool-analytics-table';
    $table->caption = get_string('report:analytics_tablecaption', 'mod_videolearningtool');
    $table->head = \mod_videolearningtool\local\analytics_table_export::columns($showreactionanalytics);
    $table->data = \mod_videolearningtool\local\analytics_table_export::rows(
        $analytics['bins'],
        $duration,
        $repeatmetricsavailable,
        $showreactionanalytics,
        $minusers
    );
    $keys = \mod_videolearningtool\local\analytics_table_export::sort_keys(
        $analytics['bins'],
        $repeatmetricsavailable,
        $showreactionanalytics
    );
    report_table_sort::apply($table, $PAGE->url, 'analytics', count($table->head), $keys);
    echo html_writer::table($table);
    echo $OUTPUT->footer();
    exit;
}

$sortsql = 'videotime ASC';
if ($sort === 'reaction') {
    $sortsql = 'reactionlabel ASC, videotime ASC';
}

$reactions = videolearningtool_get_reactions($videolearningtool->id);
$reactionmap = [];
foreach ($reactions as $reaction) {
    $reactionmap[(int)$reaction->id] = $reaction;
}

// Standard reaction events only. Personal notes and bookmarks are handled separately.
[$eventconditions, $eventparamsnamed] = \mod_videolearningtool\local\report_event_query::reaction_event_condition(
    (int)$videolearningtool->id,
    $learnerwhere,
    $learnerparams,
    $useridfilter,
    $reactionidfilter,
    $timefrom,
    $timeto
);
// Avoid loading all reaction events into memory. Use count/distinct queries for filters
// and recordsets only where the full event stream is required for CSV or the clustered report.
$eventcount = $DB->count_records_select('videolearningtool_reactev', $eventconditions, $eventparamsnamed);
$eventuserids = array_map('intval', $DB->get_fieldset_select(
    'videolearningtool_reactev',
    'DISTINCT userid',
    $eventconditions,
    $eventparamsnamed
));
$reportreactionssuppressed = $eventcount > 0
    && count($eventuserids) < $reportminusers;
$geteventrecordset = static function () use ($DB, $eventconditions, $eventparamsnamed) {
    return $DB->get_recordset_select(
        'videolearningtool_reactev',
        $eventconditions,
        $eventparamsnamed,
        'videotime ASC',
        'id, userid, reactionid, reactionlabel, videotime'
    );
};
$getstudenteventrecordset = static function () use ($DB, $eventconditions, $eventparamsnamed) {
    return $DB->get_recordset_select(
        'videolearningtool_reactev',
        $eventconditions,
        $eventparamsnamed,
        'userid ASC, videotime ASC, id ASC',
        'id, userid, reactionid, reactionlabel, videotime'
    );
};

$bookmarkcounts = [];
$bookmarkuserids = [];
$reportbookmarksummary = [
    'hasdata' => false,
    'eventcount' => 0,
    'studentcount' => 0,
    'suppressed' => false,
];
if (!empty($videolearningtool->bookmarksenabled)) {
    [$bookmarkconditions, $bookmarkparams] = \mod_videolearningtool\local\report_event_query::bookmark_event_condition(
        (int)$videolearningtool->id,
        $learnerwhere,
        $learnerparams,
        $useridfilter,
        $timefrom,
        $timeto
    );
    $bookmarkrecords = $DB->get_records_sql(
        "SELECT userid, COUNT(id) AS eventcount
           FROM {videolearningtool_reactev}
          WHERE {$bookmarkconditions}
       GROUP BY userid",
        $bookmarkparams
    );
    $bookmarkeventcount = 0;
    foreach ($bookmarkrecords as $bookmarkrecord) {
        $bookmarkuserid = (int)$bookmarkrecord->userid;
        $bookmarkcounts[$bookmarkuserid] = (int)$bookmarkrecord->eventcount;
        $bookmarkuserids[] = $bookmarkuserid;
        $bookmarkeventcount += (int)$bookmarkrecord->eventcount;
    }
    $reportbookmarksummary = \mod_videolearningtool\local\analytics::count_summary(
        $bookmarkeventcount,
        count($bookmarkuserids),
        $reportminusers
    );
}

$integritycounts = [];
$integrityuserids = [];
$reportintegritysummary = \mod_videolearningtool\local\integrity::summarise(
    [],
    $reportminusers
);
if (!empty($videolearningtool->integrityindicatorsenabled)) {
    [$integrityconditions, $integrityparams] = \mod_videolearningtool\local\report_event_query::integrity_event_condition(
        $videolearningtool->id,
        $learnerwhere,
        $learnerparams,
        $useridfilter,
        $timefrom,
        $timeto
    );
    $integritycountrows = $DB->get_records_sql(
        "SELECT userid, COUNT(id) AS eventcount
           FROM {videolearningtool_integrity}
          WHERE {$integrityconditions}
       GROUP BY userid",
        $integrityparams
    );
    foreach ($integritycountrows as $integritycountrow) {
        $integrityuserid = (int)$integritycountrow->userid;
        $integritycounts[$integrityuserid] = (int)$integritycountrow->eventcount;
        $integrityuserids[] = $integrityuserid;
    }
    $integritytyperows = $DB->get_records_sql(
        "SELECT eventtype, COUNT(id) AS eventcount, COUNT(DISTINCT userid) AS studentcount
           FROM {videolearningtool_integrity}
          WHERE {$integrityconditions}
       GROUP BY eventtype",
        $integrityparams
    );
    $reportintegritysummary = \mod_videolearningtool\local\integrity::summarise(
        $integritytyperows,
        $reportminusers
    );
}

$acknowledgementrecords = [];
$acknowledgementuserids = [];
if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
    foreach (\mod_videolearningtool\local\acknowledgement::current_records($videolearningtool) as $record) {
        $ackuserid = (int)$record->userid;
        if (
            !\mod_videolearningtool\local\learner_scope::user_is_visible(
                $context,
                $cm,
                $course,
                (int)$USER->id,
                $ackuserid
            )
        ) {
            continue;
        }
        $acknowledgementrecords[$ackuserid] = $record;
        $acknowledgementuserids[] = $ackuserid;
    }
}

[$stateconditions, $stateparamsnamed] = \mod_videolearningtool\local\report_event_query::state_condition(
    (int)$videolearningtool->id,
    $learnerwhere,
    $learnerparams,
    $useridfilter
);
$statecount = $DB->count_records_select('videolearningtool_state', $stateconditions, $stateparamsnamed);
$stateuserids = array_map('intval', $DB->get_fieldset_select(
    'videolearningtool_state',
    'DISTINCT userid',
    $stateconditions,
    $stateparamsnamed
));
[$segmentuserwhere, $segmentuserparams] = \mod_videolearningtool\local\report_event_query::segment_user_condition(
    (int)$videolearningtool->id,
    $learnerwhere,
    $learnerparams
);
$segmentuserids = array_map('intval', $DB->get_fieldset_select(
    'videolearningtool_seg',
    'DISTINCT userid',
    $segmentuserwhere,
    $segmentuserparams
));
$getstaterecordset = static function () use ($DB, $stateconditions, $stateparamsnamed) {
    return $DB->get_recordset_select(
        'videolearningtool_state',
        $stateconditions,
        $stateparamsnamed,
        'completionpercent DESC, uniquecoveredseconds DESC'
    );
};

// Collect note user ids (they may have neither state nor events).
$noteuserids = [];
if (!empty($videolearningtool->studentnotesenabled)) {
    [$noteuidwhere, $noteuidparams] = \mod_videolearningtool\local\report_event_query::note_user_condition(
        (int)$videolearningtool->id,
        $learnerwhere,
        $learnerparams,
        $useridfilter
    );
    foreach ($DB->get_fieldset_select('videolearningtool_reactev', 'DISTINCT userid', $noteuidwhere, $noteuidparams) as $nuid) {
        $noteuserids[] = (int)$nuid;
    }
}

// Load all required users in a single query instead of N core_user::get_user() calls.
$alluserids = array_values(array_filter(array_unique(array_merge(
    $stateuserids,
    $segmentuserids,
    $eventuserids,
    $noteuserids,
    $bookmarkuserids,
    $integrityuserids,
    $acknowledgementuserids
)), static function (int $userid): bool {
    return $userid > 0;
}));
$usermap = [];
$canviewemail = false;
if ($alluserids) {
    [$insql, $inparams] = $DB->get_in_or_equal($alluserids, SQL_PARAMS_NAMED);
    // Email is visible only to users with the viewreport capability and permission to see email addresses.
    // GDPR minimisation: by default show only the full name.
    $canviewemail = has_capability('moodle/site:viewuseridentity', $context) &&
            in_array('email', \core_user\fields::get_identity_fields($context, false));
    // Select all Moodle name fields required by fullname(). Email is loaded only when permitted.
    $userfields = array_unique(array_merge(
        ['id', 'deleted'],
        \core_user\fields::get_name_fields(),
        $canviewemail ? ['email'] : []
    ));
    foreach ($DB->get_records_select('user', "id $insql", $inparams, '', implode(',', $userfields)) as $u) {
        $usermap[(int)$u->id] = $u;
    }
}

$useroptions = \mod_videolearningtool\local\report_support::user_options(
    [
        $stateuserids,
        $segmentuserids,
        $eventuserids,
        $noteuserids,
        $bookmarkuserids,
        $acknowledgementuserids,
    ],
    $usermap,
    $canviewemail
);

$reactionoptions = [0 => get_string('all')];
foreach ($reactions as $reaction) {
    $reactionoptions[(int)$reaction->id] = $reaction->label;
}

// Define $baseparams once for exports, actions and navigation links.
$baseparams = [
    'id' => $cm->id,
    'mode' => $mode,
    'sort' => $sort,
    'aggregation' => $aggregation,
    'window' => $window,
    'userid' => $useridfilter,
    'reactionid' => $reactionidfilter,
    'timefrom' => $timefrom === null ? '' : videolearningtool_format_video_timestamp(
        $timefrom,
        (float)$videolearningtool->durationseconds
    ),
    'timeto' => $timeto === null ? '' : videolearningtool_format_video_timestamp(
        $timeto,
        (float)$videolearningtool->durationseconds
    ),
    'notecreatedfrom' => $notecreatedfrom,
    'notecreatedto' => $notecreatedto,
];
$baseurl = new moodle_url('/mod/videolearningtool/report.php', $baseparams);
$reporttableurl = new moodle_url($baseurl, $notepage > 0 ? ['notepage' => $notepage] : []);
$hasvideotimefilter = ($timefrom !== null || $timeto !== null);

// Load grade_get_grades once for all report sections.
$hasgrade  = !empty($videolearningtool->grade);
$cangrade = has_capability('mod/videolearningtool:grade', $context);
$gradeinfo = null;
if ($hasgrade && $cangrade && $alluserids) {
    require_once($CFG->libdir . '/gradelib.php');
    $gradeinfo = grade_get_grades(
        $course->id,
        'mod',
        'videolearningtool',
        $videolearningtool->id,
        array_keys($usermap)
    );
}

$clusterlimitreached = false;

$csvdelimiter = \mod_videolearningtool\local\csv_export::delimiter($videolearningtool);
$csvfields = \mod_videolearningtool\local\csv_export::activity_fields($videolearningtool, $context);
$csvusermap = \mod_videolearningtool\local\csv_export::load_users($alluserids, $csvfields);
$videoduration = (float)$videolearningtool->durationseconds;

if ($export === 'custom_csv') {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if (!$canviewindividualreport) {
        require_capability('mod/videolearningtool:viewindividualreport', $context);
    }
    if (!$canexportindividualreport) {
        require_capability('mod/videolearningtool:exportindividualreport', $context);
    }
    if (!$csvincludereactions && !$csvincludenotes && !$csvincludebookmarks) {
        throw new moodle_exception('report:csvexport_selectcontent', 'mod_videolearningtool');
    }
    if ($csvformat === 'overall') {
        $csvuserid = 0;
    }
    if ($csvuserid > 0) {
        if (
            !\mod_videolearningtool\local\learner_scope::user_is_visible(
                $context,
                $cm,
                $course,
                (int)$USER->id,
                $csvuserid
            )
        ) {
            throw new moodle_exception('invaliduser', 'error');
        }
        $exportuserids = [$csvuserid];
    } else {
        $exportuserids = array_map('intval', $DB->get_fieldset_select(
            'videolearningtool_reactev',
            'DISTINCT userid',
            "videolearningtoolid = :vtid AND isdeleted = 0 AND {$learnerwhere}",
            ['vtid' => $videolearningtool->id] + $learnerparams
        ));
    }
    $exportuserids = array_values(array_intersect(
        array_filter(array_unique($exportuserids), static function (int $userid): bool {
            return $userid > 0;
        }),
        $alluserids
    ));
    $exportusermap = \mod_videolearningtool\local\csv_export::load_users($exportuserids, $csvfields);

    \mod_videolearningtool\event\report_exported::create([
        'objectid' => (int)$videolearningtool->id,
        'context' => $context,
        'userid' => (int)$USER->id,
        'other' => [
            'exporttype' => 'custom_csv_' . $csvformat,
            'fieldcount' => count($csvfields),
        ],
    ])->trigger();

    $filename = 'videolearningtool_export_' . $cm->id . '_' . $csvformat . '_' . gmdate('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $fh = fopen('php://output', 'w');
    \mod_videolearningtool\local\csv_export::write_utf8_bom($fh);

    $headers = array_merge(
        \mod_videolearningtool\local\csv_export::identity_headers($csvfields),
        \mod_videolearningtool\local\csv_export::event_headers($csvformat === 'overall')
    );
    \mod_videolearningtool\local\csv_export::write_row($fh, $headers, $csvdelimiter);

    $eventwriter = new \mod_videolearningtool\local\csv_event_writer(
        $fh,
        $csvdelimiter,
        $csvfields,
        new \mod_videolearningtool\local\csv_event_context(
            $course,
            $videolearningtool,
            $exportusermap,
            (int)$cm->id,
            $context,
            $videoduration,
            $csvformat === 'overall'
        )
    );

    $scopewhere = "videolearningtoolid = :vtid AND isdeleted = 0 AND {$learnerwhere}";
    $scopeparams = ['vtid' => $videolearningtool->id] + $learnerparams;
    if ($csvuserid > 0 && $csvformat !== 'overall') {
        $scopewhere .= ' AND userid = :exportuserid';
        $scopeparams['exportuserid'] = $csvuserid;
    }

    if ($csvformat === 'detailed') {
        $typeconditions = [];
        if ($csvincludereactions) {
            $typeconditions[] = "(notetype = '' OR notetype IS NULL)";
        }
        if ($csvincludenotes && !empty($videolearningtool->studentnotesenabled)) {
            $typeconditions[] = "notetype = 'note'";
        }
        if ($typeconditions) {
            $rs = $DB->get_recordset_select(
                'videolearningtool_reactev',
                $scopewhere . ' AND (' . implode(' OR ', $typeconditions) . ')',
                $scopeparams,
                'userid ASC, videotime ASC, timecreated ASC',
                'userid, reactionlabel, notetext, notetype, videotime, timecreated'
            );
            foreach ($rs as $record) {
                $isnote = $record->notetype === 'note';
                $eventwriter->write(
                    (int)$record->userid,
                    get_string($isnote ? 'report:eventtype_note' : 'report:eventtype_reaction', 'mod_videolearningtool'),
                    $isnote ? '' : format_string($record->reactionlabel, true, ['context' => $context]),
                    $isnote ? (string)$record->notetext : '',
                    new \mod_videolearningtool\local\csv_event_timestamps(
                        (float)$record->videotime,
                        (float)$record->videotime,
                        (float)$record->videotime
                    ),
                    1,
                    userdate((int)$record->timecreated)
                );
            }
            $rs->close();
        }
    } else {
        if ($csvincludereactions) {
            $reactionrs = $DB->get_recordset_select(
                'videolearningtool_reactev',
                $scopewhere . " AND (notetype = '' OR notetype IS NULL)",
                $scopeparams,
                $csvformat === 'overall' ? 'videotime ASC' : 'userid ASC, videotime ASC',
                'userid, reactionid, reactionlabel, videotime'
            );
            if ($csvformat === 'overall') {
                foreach (
                    \mod_videolearningtool\local\report_support::cluster_reaction_events(
                        $reactionrs,
                        $window,
                        'type',
                        $reactionmap,
                        $sort,
                        $context,
                        $clusterlimitreached
                    ) as $cluster
                ) {
                    $eventwriter->write(
                        0,
                        get_string('report:eventtype_reaction', 'mod_videolearningtool'),
                        (string)$cluster['reactionlabel'],
                        '',
                        new \mod_videolearningtool\local\csv_event_timestamps(
                            (float)$cluster['timestamp'],
                            (float)$cluster['first'],
                            (float)$cluster['last']
                        ),
                        (int)$cluster['count'],
                        '',
                        (int)$cluster['students']
                    );
                }
            } else {
                $currentuserid = 0;
                $userevents = [];
                $flushclusters = static function (
                    int $userid,
                    array $events
                ) use (
                    &$clusterlimitreached,
                    $window,
                    $eventwriter,
                    $reactionmap,
                    $sort,
                    $context
                ): void {
                    if ($userid <= 0 || !$events) {
                        return;
                    }
                    foreach (
                        \mod_videolearningtool\local\report_support::cluster_reaction_events(
                            $events,
                            $window,
                            'type',
                            $reactionmap,
                            $sort,
                            $context,
                            $clusterlimitreached
                        ) as $cluster
                    ) {
                        $eventwriter->write(
                            $userid,
                            get_string('report:eventtype_reaction', 'mod_videolearningtool'),
                            (string)$cluster['reactionlabel'],
                            '',
                            new \mod_videolearningtool\local\csv_event_timestamps(
                                (float)$cluster['timestamp'],
                                (float)$cluster['first'],
                                (float)$cluster['last']
                            ),
                            (int)$cluster['count'],
                            ''
                        );
                    }
                };
                foreach ($reactionrs as $reactionevent) {
                    $userid = (int)$reactionevent->userid;
                    if ($currentuserid !== 0 && $userid !== $currentuserid) {
                        $flushclusters($currentuserid, $userevents);
                        $userevents = [];
                    }
                    $currentuserid = $userid;
                    $userevents[] = $reactionevent;
                }
                $flushclusters($currentuserid, $userevents);
            }
            $reactionrs->close();
        }
        if ($csvincludenotes && !empty($videolearningtool->studentnotesenabled)) {
            $noters = $DB->get_recordset_select(
                'videolearningtool_reactev',
                $scopewhere . " AND notetype = 'note'",
                $scopeparams,
                $csvformat === 'overall'
                    ? 'videotime ASC, timecreated ASC'
                    : 'userid ASC, videotime ASC, timecreated ASC',
                'userid, notetext, videotime, timecreated'
            );
            if ($csvformat === 'overall') {
                foreach (\mod_videolearningtool\local\csv_export::cluster_notes($noters, $window) as $cluster) {
                    $eventwriter->write(
                        0,
                        get_string('report:eventtype_note', 'mod_videolearningtool'),
                        '',
                        (string)$cluster['comment'],
                        new \mod_videolearningtool\local\csv_event_timestamps(
                            (float)$cluster['timestamp'],
                            (float)$cluster['first'],
                            (float)$cluster['last']
                        ),
                        (int)$cluster['count'],
                        '',
                        (int)$cluster['students']
                    );
                }
            } else {
                foreach ($noters as $note) {
                    $eventwriter->write(
                        (int)$note->userid,
                        get_string('report:eventtype_note', 'mod_videolearningtool'),
                        '',
                        (string)$note->notetext,
                        new \mod_videolearningtool\local\csv_event_timestamps(
                            (float)$note->videotime,
                            (float)$note->videotime,
                            (float)$note->videotime
                        ),
                        1,
                        userdate((int)$note->timecreated)
                    );
                }
            }
            $noters->close();
        }
    }

    if ($csvincludebookmarks) {
        $bookmarkwhere = $scopewhere . " AND notetype = 'bookmark'";
        if ($csvformat === 'overall') {
            $bookmarksummary = $DB->get_record_sql(
                "SELECT COUNT(id) AS eventcount, COUNT(DISTINCT userid) AS studentcount
                   FROM {videolearningtool_reactev}
                  WHERE {$bookmarkwhere}",
                $scopeparams
            );
            $bookmarkcount = (int)($bookmarksummary->eventcount ?? 0);
            if ($bookmarkcount > 0) {
                $eventwriter->write(
                    0,
                    get_string('report:bookmarks_count', 'mod_videolearningtool'),
                    '',
                    '',
                    new \mod_videolearningtool\local\csv_event_timestamps(
                        null,
                        null,
                        null
                    ),
                    $bookmarkcount,
                    '',
                    (int)($bookmarksummary->studentcount ?? 0)
                );
            }
        } else {
            $bookmarkrows = $DB->get_records_sql(
                "SELECT userid, COUNT(id) AS eventcount
                   FROM {videolearningtool_reactev}
                  WHERE {$bookmarkwhere}
               GROUP BY userid
               ORDER BY userid ASC",
                $scopeparams
            );
            foreach ($bookmarkrows as $bookmarkrow) {
                $eventwriter->write(
                    (int)$bookmarkrow->userid,
                    get_string('report:bookmarks_count', 'mod_videolearningtool'),
                    '',
                    '',
                    new \mod_videolearningtool\local\csv_event_timestamps(
                        null,
                        null,
                        null
                    ),
                    (int)$bookmarkrow->eventcount,
                    ''
                );
            }
        }
    }

    fclose($fh);
    exit;
}

if ($export === 'events_csv') {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if (!$canviewindividualreport) {
        require_capability('mod/videolearningtool:viewindividualreport', $context);
    }
    if (!$canexportindividualreport) {
        require_capability('mod/videolearningtool:exportindividualreport', $context);
    }
    if (!optional_param('confirmeventsexport', 0, PARAM_BOOL)) {
        throw new moodle_exception('report:exportallevents_confirmrequired', 'mod_videolearningtool');
    }

    $alleventuserids = array_map('intval', $DB->get_fieldset_select(
        'videolearningtool_reactev',
        'DISTINCT userid',
        "videolearningtoolid = :vtid AND isdeleted = 0 AND {$learnerwhere}",
        ['vtid' => $videolearningtool->id] + $learnerparams
    ));
    $alleventusermap = \mod_videolearningtool\local\csv_export::load_users($alleventuserids, $csvfields);
    $event = \mod_videolearningtool\event\report_exported::create([
        'objectid' => (int)$videolearningtool->id,
        'context' => $context,
        'userid' => (int)$USER->id,
        'other' => [
            'exporttype' => 'events_csv',
            'fieldcount' => count($csvfields),
        ],
    ]);
    $event->trigger();

    $filename = 'videolearningtool_events_' . $cm->id . '_' . gmdate('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $fh = fopen('php://output', 'w');
    \mod_videolearningtool\local\csv_export::write_utf8_bom($fh);
    $headers = array_merge(
        \mod_videolearningtool\local\csv_export::identity_headers($csvfields),
        [
            get_string('report:csvcol_eventtype', 'mod_videolearningtool'),
            get_string('report:reaction', 'mod_videolearningtool'),
            get_string('report:csvcol_comment', 'mod_videolearningtool'),
            get_string('report:timestamp', 'mod_videolearningtool'),
            get_string('report:csvcol_created', 'mod_videolearningtool'),
        ]
    );
    \mod_videolearningtool\local\csv_export::write_row($fh, $headers, $csvdelimiter);

    $rs = $DB->get_recordset_select(
        'videolearningtool_reactev',
        "videolearningtoolid = :vtid AND isdeleted = 0 AND {$learnerwhere} " .
            "AND (notetype = '' OR notetype IS NULL OR notetype = 'note')",
        ['vtid' => $videolearningtool->id] + $learnerparams,
        'userid ASC, videotime ASC, timecreated ASC',
        'userid, reactionlabel, notetext, notetype, videotime, timecreated'
    );
    foreach ($rs as $record) {
        $userid = (int)$record->userid;
        $user = $alleventusermap[$userid] ?? null;
        $row = \mod_videolearningtool\local\csv_export::identity_values(
            $csvfields,
            $course,
            $videolearningtool,
            $user,
            \mod_videolearningtool\local\report_support::user_label($userid, $alleventusermap, false),
            (int)$cm->id,
            $context
        );
        $isnote = $record->notetype === 'note';
        $row = array_merge($row, [
            get_string($isnote ? 'report:eventtype_note' : 'report:eventtype_reaction', 'mod_videolearningtool'),
            $isnote ? '' : format_string($record->reactionlabel, true, ['context' => $context]),
            $isnote ? (string)$record->notetext : '',
            videolearningtool_format_video_timestamp((float)$record->videotime, $videoduration),
            userdate((int)$record->timecreated),
        ]);
        \mod_videolearningtool\local\csv_export::write_row($fh, $row, $csvdelimiter);
    }
    $rs->close();
    fclose($fh);
    exit;
}

if ($export === 'notes_csv' && !empty($videolearningtool->studentnotesenabled)) {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if (!$canviewindividualreport) {
        require_capability('mod/videolearningtool:viewindividualreport', $context);
    }
    if (!$canexportindividualreport) {
        require_capability('mod/videolearningtool:exportindividualreport', $context);
    }
    $confirmnotesexport = optional_param('confirmnotesexport', 0, PARAM_BOOL);
    if (!$confirmnotesexport) {
        throw new moodle_exception('report:exportnotes_confirmrequired', 'mod_videolearningtool');
    }
    if (
        $useridfilter > 0
        && !\mod_videolearningtool\local\learner_scope::user_is_visible(
            $context,
            $cm,
            $course,
            (int)$USER->id,
            $useridfilter
        )
    ) {
        throw new moodle_exception('invaliduser', 'error');
    }
    $event = \mod_videolearningtool\event\notes_exported::create([
        'objectid' => (int)$videolearningtool->id,
        'context'  => $context,
        'userid'   => (int)$USER->id,
        'other'    => [
            'useridfilter' => (int)$useridfilter,
            'createdfrom' => (int)$notecreatedfromts,
            'createdto' => (int)$notecreatedtots,
            'emailincluded' => in_array('email', $csvfields, true),
        ],
    ]);
    $event->trigger();
    $filename = 'videolearningtool_notes_' . $cm->id . '_' . gmdate('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $fh = fopen('php://output', 'w');
    \mod_videolearningtool\local\csv_export::write_utf8_bom($fh);
    $headers = array_merge(
        \mod_videolearningtool\local\csv_export::identity_headers($csvfields),
        [
            get_string('report:timestamp', 'mod_videolearningtool'),
            get_string('report:csvcol_comment', 'mod_videolearningtool'),
            get_string('report:csvcol_created', 'mod_videolearningtool'),
        ]
    );
    \mod_videolearningtool\local\csv_export::write_row($fh, $headers, $csvdelimiter);
    $notecsvwhere = "videolearningtoolid = :vtid AND isdeleted = 0 AND notetype = 'note' AND {$learnerwhere}";
    $notecsvparams = ['vtid' => $videolearningtool->id] + $learnerparams;
    if ($useridfilter > 0) {
        $notecsvwhere .= ' AND userid = :uid';
        $notecsvparams['uid'] = $useridfilter;
    }
    if ($notecreatedfromts) {
        $notecsvwhere .= ' AND timecreated >= :notecreatedfrom';
        $notecsvparams['notecreatedfrom'] = $notecreatedfromts;
    }
    if ($notecreatedtots) {
        $notecsvwhere .= ' AND timecreated <= :notecreatedto';
        $notecsvparams['notecreatedto'] = $notecreatedtots;
    }
    $rs = $DB->get_recordset_select(
        'videolearningtool_reactev',
        $notecsvwhere,
        $notecsvparams,
        'userid ASC, videotime ASC',
        'userid, videotime, notetext, timecreated'
    );
    foreach ($rs as $note) {
        $userid = (int)$note->userid;
        $user = $csvusermap[$userid] ?? null;
        $row = \mod_videolearningtool\local\csv_export::identity_values(
            $csvfields,
            $course,
            $videolearningtool,
            $user,
            \mod_videolearningtool\local\report_support::user_label($userid, $csvusermap, false),
            (int)$cm->id,
            $context
        );
        $row = array_merge($row, [
            videolearningtool_format_video_timestamp((float)$note->videotime, $videoduration),
            $note->notetext,
            userdate((int)$note->timecreated),
        ]);
        \mod_videolearningtool\local\csv_export::write_row($fh, $row, $csvdelimiter);
    }
    $rs->close();
    fclose($fh);
    exit;
}

if ($export === 'csv') {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if ($mode === 'cumulative') {
        if (!$canexportaggregatereport) {
            require_capability('mod/videolearningtool:exportaggregatereport', $context);
        }
    } else if ($mode === 'student' && $canviewindividualreport) {
        if (!$canexportindividualreport) {
            require_capability('mod/videolearningtool:exportindividualreport', $context);
        }
    } else if ($mode !== 'student') {
        throw new moodle_exception('invalidrequest', 'error');
    }
    $filename = 'videolearningtool_report_' . $cm->id . '_' . $mode . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $fh = fopen('php://output', 'w');
    \mod_videolearningtool\local\csv_export::write_utf8_bom($fh);
    if ($mode === 'cumulative') {
        if ($reportreactionssuppressed) {
            \mod_videolearningtool\local\csv_export::write_row(
                $fh,
                [
                    get_string('report:csvcol_warning', 'mod_videolearningtool'),
                    get_string('report:cumulative_privacy_suppressed', 'mod_videolearningtool', $reportminusers),
                ],
                $csvdelimiter
            );
            fclose($fh);
            exit;
        }
        $eventrs = $geteventrecordset();
        $clusters = \mod_videolearningtool\local\report_support::cluster_reaction_events(
            $eventrs,
            $window,
            $aggregation,
            $reactionmap,
            $sort,
            $context,
            $clusterlimitreached
        );
        $eventrs->close();
        if ($clusterlimitreached) {
            $warninglabel = get_string('report:csvcol_warning', 'mod_videolearningtool');
            \mod_videolearningtool\local\csv_export::write_row(
                $fh,
                [$warninglabel, get_string('report:clusterlimitreached_csv', 'mod_videolearningtool')],
                $csvdelimiter
            );
            if (!$hasvideotimefilter) {
                \mod_videolearningtool\local\csv_export::write_row(
                    $fh,
                    [$warninglabel, get_string('report:clusterlimitrequiresfilters_csv', 'mod_videolearningtool')],
                    $csvdelimiter
                );
                \mod_videolearningtool\local\csv_export::write_row(
                    $fh,
                    [$warninglabel, get_string('report:clusterexportblocked_csv', 'mod_videolearningtool')],
                    $csvdelimiter
                );
                fclose($fh);
                exit;
            }
            \mod_videolearningtool\local\csv_export::write_row($fh, [], $csvdelimiter);
        }
        \mod_videolearningtool\local\csv_export::write_row($fh, [
            get_string('report:timestamp', 'mod_videolearningtool'),
            get_string('report:reaction', 'mod_videolearningtool'),
            get_string('report:clicks', 'mod_videolearningtool'),
            get_string('report:students', 'mod_videolearningtool'),
            get_string('report:csvcol_firsttimestamp', 'mod_videolearningtool'),
            get_string('report:csvcol_lasttimestamp', 'mod_videolearningtool'),
        ], $csvdelimiter);
        foreach ($clusters as $cluster) {
            \mod_videolearningtool\local\csv_export::write_row($fh, [
                videolearningtool_format_video_timestamp((float)$cluster['timestamp'], $videoduration),
                $cluster['reactionlabel'],
                $cluster['count'],
                $cluster['students'],
                videolearningtool_format_video_timestamp((float)$cluster['first'], $videoduration),
                videolearningtool_format_video_timestamp((float)$cluster['last'], $videoduration),
            ], $csvdelimiter);
        }
    } else {
        $csvheads = array_merge(
            \mod_videolearningtool\local\csv_export::identity_headers($csvfields),
            [
                get_string('report:csvcol_uniquecoveredtime', 'mod_videolearningtool'),
                get_string('report:completionpercent', 'mod_videolearningtool'),
                get_string('report:lastposition', 'mod_videolearningtool'),
                get_string('report:iscompleted', 'mod_videolearningtool'),
            ]
        );
        if (!empty($videolearningtool->bookmarksenabled)) {
            $csvheads[] = get_string('report:bookmarks_count', 'mod_videolearningtool');
        }
        if (!empty($videolearningtool->integrityindicatorsenabled)) {
            $csvheads[] = get_string('report:integrity_count', 'mod_videolearningtool');
        }
        if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
            $csvheads[] = get_string('report:acknowledgement_status', 'mod_videolearningtool');
            $csvheads[] = get_string('report:acknowledgement_date', 'mod_videolearningtool');
            $csvheads[] = get_string('report:acknowledgement_viewedseconds', 'mod_videolearningtool');
            $csvheads[] = get_string('report:acknowledgement_viewedpercent', 'mod_videolearningtool');
        }
        if ($hasgrade && $cangrade) {
            $csvheads[] = get_string('report:grade', 'mod_videolearningtool');
        }
        \mod_videolearningtool\local\csv_export::write_row($fh, $csvheads, $csvdelimiter);
        $rs = $DB->get_recordset_select(
            'videolearningtool_state',
            $stateconditions,
            $stateparamsnamed,
            'completionpercent DESC'
        );
        foreach ($rs as $state) {
            $userid = (int)$state->userid;
            $user = $csvusermap[$userid] ?? null;
            if (!$user) {
                continue;
            }
            $row = \mod_videolearningtool\local\csv_export::identity_values(
                $csvfields,
                $course,
                $videolearningtool,
                $user,
                \mod_videolearningtool\local\report_support::user_label($userid, $csvusermap, false),
                (int)$cm->id,
                $context
            );
            $row = array_merge($row, [
                videolearningtool_format_video_timestamp((float)$state->uniquecoveredseconds, $videoduration),
                format_float((float)$state->completionpercent, 2),
                videolearningtool_format_video_timestamp((float)$state->lastposition, $videoduration),
                get_string($state->iscompleted ? 'yes' : 'no', 'mod_videolearningtool'),
            ]);
            if (!empty($videolearningtool->bookmarksenabled)) {
                $row[] = (int)($bookmarkcounts[$userid] ?? 0);
            }
            if (!empty($videolearningtool->integrityindicatorsenabled)) {
                $row[] = (int)($integritycounts[$userid] ?? 0);
            }
            if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
                $ackrecord = $acknowledgementrecords[$userid] ?? null;
                $row[] = get_string($ackrecord ? 'yes' : 'no', 'mod_videolearningtool');
                $row[] = $ackrecord
                    ? userdate((int)$ackrecord->timeconfirmed, get_string('strftimedatetimeshort', 'langconfig'))
                    : '';
                $hasackprogress = $ackrecord
                    && $ackrecord->viewedseconds !== null
                    && $ackrecord->viewedpercent !== null;
                $row[] = $hasackprogress
                    ? format_float((float)$ackrecord->viewedseconds, 3)
                    : ($ackrecord ? get_string('report:acknowledgement_progressunavailable', 'mod_videolearningtool') : '');
                $row[] = $hasackprogress ? format_float((float)$ackrecord->viewedpercent, 2) : '';
            }
            if ($hasgrade && $cangrade) {
                $row[] = $gradeinfo->items[0]->grades[$userid]->grade ?? '';
            }
            \mod_videolearningtool\local\csv_export::write_row($fh, $row, $csvdelimiter);
        }
        $rs->close();
    }
    fclose($fh);
    exit;
}

// Recalculate aggregate completion state for all tracked users or one selected user.
if ($action === 'recalculate') {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    require_once(__DIR__ . '/lib.php');
    if ($recalculateuserid > 0 && !in_array($recalculateuserid, $alluserids, true)) {
        throw new moodle_exception('invaliduserid', 'error');
    }
    $updated = 0;
    $cminfo = cm_info::create($cm);
    if ($recalculateuserid > 0) {
        $updated = videolearningtool_recalculate_all_states($videolearningtool->id, $cminfo, $recalculateuserid);
    } else {
        foreach ($alluserids as $learnerid) {
            $updated += videolearningtool_recalculate_all_states($videolearningtool->id, $cminfo, (int)$learnerid);
        }
    }
    redirect(
        new moodle_url('/mod/videolearningtool/report.php', $baseparams),
        get_string('report:recalculated', 'mod_videolearningtool', $updated),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Reset one student's plugin-owned data for this activity.
if ($resetaction === 'resetstudent' && data_submitted()) {
    require_sesskey();
    $resetuserid = required_param('resetuserid', PARAM_INT);
    require_capability('mod/videolearningtool:viewreport', $context);
    require_capability('mod/videolearningtool:managereactions', $context);
    if (
        $resetuserid <= 0
        || !\mod_videolearningtool\local\learner_scope::user_is_visible(
            $context,
            $cm,
            $course,
            (int)$USER->id,
            $resetuserid
        )
    ) {
        throw new moodle_exception('invaliduserid', 'error');
    }
    $resetcounts = [
        'segments' => $DB->count_records(
            'videolearningtool_seg',
            ['videolearningtoolid' => $videolearningtool->id, 'userid' => $resetuserid]
        ),
        'states' => $DB->count_records(
            'videolearningtool_state',
            ['videolearningtoolid' => $videolearningtool->id, 'userid' => $resetuserid]
        ),
        'events' => $DB->count_records(
            'videolearningtool_reactev',
            ['videolearningtoolid' => $videolearningtool->id, 'userid' => $resetuserid]
        ),
        'integrity' => $DB->count_records(
            'videolearningtool_integrity',
            ['videolearningtoolid' => $videolearningtool->id, 'userid' => $resetuserid]
        ),
        'acknowledgements' => $DB->count_records('videolearningtool_acknowledge', [
            'videolearningtoolid' => $videolearningtool->id,
            'userid' => $resetuserid,
        ]),
    ];
    require_once(__DIR__ . '/lib.php');
    $transaction = $DB->start_delegated_transaction();
    videolearningtool_delete_user_progress($videolearningtool, $resetuserid);
    $transaction->allow_commit();
    \mod_videolearningtool\event\student_progress_reset::create([
        'objectid' => $videolearningtool->id,
        'context' => $context,
        'relateduserid' => $resetuserid,
        'other' => $resetcounts,
    ])->trigger();
    // Also reset the gradebook grade when the activity uses grading.
    if (!empty($videolearningtool->grade)) {
        require_once($CFG->libdir . '/gradelib.php');
        grade_update(
            'mod/videolearningtool',
            $course->id,
            'mod',
            'videolearningtool',
            $videolearningtool->id,
            0,
            (object)[
                'userid' => $resetuserid,
                'rawgrade' => null,
            ]
        );
    }
    // Update Moodle completion to INCOMPLETE for this student.
    $cminfo    = cm_info::create($cm);
    $completion = new completion_info($course);
    $completion->update_state($cminfo, COMPLETION_INCOMPLETE, $resetuserid);
    redirect(
        new moodle_url('/mod/videolearningtool/report.php', $baseparams),
        get_string('report:studentreset', 'mod_videolearningtool'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

$PAGE->set_url('/mod/videolearningtool/report.php', ['id' => $cm->id]);
$PAGE->set_context($context);
$PAGE->set_title(format_string($videolearningtool->name, true, ['context' => $context]));
$PAGE->set_heading(format_string($course->fullname, true, ['context' => context_course::instance($course->id)]));
// Plugin styles are in styles.css and are loaded automatically by Moodle.

// The savegrade block must run before $OUTPUT->header() to allow redirect responses.
if ($hasgrade && optional_param('savegrade', 0, PARAM_INT)) {
    if (!data_submitted()) {
        throw new moodle_exception('invalidrequest', 'error');
    }
    require_sesskey();
    if (!$canviewindividualreport) {
        require_capability('mod/videolearningtool:viewindividualreport', $context);
    }
    require_capability('mod/videolearningtool:grade', $context);
    require_once(__DIR__ . '/lib.php');
    require_once($CFG->libdir . '/gradelib.php');
    $gradeuserid = required_param('grade_userid', PARAM_INT);
    if (
        !\mod_videolearningtool\local\learner_scope::user_is_visible(
            $context,
            $cm,
            $course,
            (int)$USER->id,
            $gradeuserid
        )
    ) {
        throw new moodle_exception('invaliduserid', 'error');
    }
    $gradevalue = optional_param('grade_value', '', PARAM_NOTAGS);
    if ($gradevalue !== '') {
        if (!is_numeric($gradevalue)) {
            throw new moodle_exception('invaliddata', 'error');
        }
        if ($videolearningtool->grade > 0) {
            $val = (float)$gradevalue;
            if ($val < 0 || $val > (float)$videolearningtool->grade) {
                throw new moodle_exception('invaliddata', 'error');
            }
        } else {
            $scaleid = -(int)$videolearningtool->grade;
            $scale   = grade_scale::fetch(['id' => $scaleid]);
            $items   = $scale ? $scale->load_items() : [];
            $val     = (int)$gradevalue;
            if ($val < 1 || $val > count($items)) {
                throw new moodle_exception('invaliddata', 'error');
            }
        }
        videolearningtool_set_user_grade($videolearningtool, $gradeuserid, (float)$val);
    } else {
        videolearningtool_set_user_grade($videolearningtool, $gradeuserid, null);
    }
    redirect(
        $PAGE->url,
        get_string('report:gradesaved', 'mod_videolearningtool'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

// Initialise the AMD module that handles the student reset confirmation.
$PAGE->requires->js_call_amd('mod_videolearningtool/report', 'init', [[
    'confirmreset' => get_string('report:resetstudent_confirm', 'mod_videolearningtool'),
    'confirmrecalculate' => get_string('report:recalculate_confirm', 'mod_videolearningtool'),
    'labels' => [
        'confirm' => get_string('confirm', 'moodle'),
        'yes' => get_string('yes', 'moodle'),
        'cancel' => get_string('cancel', 'moodle'),
    ],
]]);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('reportteacher', 'mod_videolearningtool'));

$tabs = \mod_videolearningtool\local\report_support::tabs(
    $cm->id,
    $canviewindividualreport || $canviewownreport,
    $canviewaggregatereport,
    $canviewindividualreport && $canexportindividualreport,
    $canviewfullreport,
    $baseparams
);
echo $OUTPUT->tabtree($tabs, $mode);

if ($mode === 'recalculate') {
    echo $OUTPUT->heading(get_string('report:recalculate_heading', 'mod_videolearningtool'), 3);
    echo html_writer::div(
        get_string('report:recalculate_description', 'mod_videolearningtool'),
        'alert alert-info'
    );
    $recalculateoptions = $useroptions;
    $recalculateoptions[0] = get_string('report:recalculate_all', 'mod_videolearningtool');
    $recalculateform = html_writer::start_tag('form', [
        'method' => 'post',
        'action' => (new moodle_url('/mod/videolearningtool/report.php'))->out(false),
        'class' => 'videolearningtool-recalculate-form',
    ]);
    $recalculateform .= html_writer::empty_tag('input', [
        'type' => 'hidden', 'name' => 'id', 'value' => $cm->id,
    ]);
    $recalculateform .= html_writer::empty_tag('input', [
        'type' => 'hidden', 'name' => 'mode', 'value' => 'recalculate',
    ]);
    $recalculateform .= html_writer::empty_tag('input', [
        'type' => 'hidden', 'name' => 'action', 'value' => 'recalculate',
    ]);
    $recalculateform .= html_writer::empty_tag('input', [
        'type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey(),
    ]);
    $recalculateform .= html_writer::start_div('form-group');
    $recalculateform .= html_writer::label(
        get_string('report:recalculate_users', 'mod_videolearningtool'),
        'id_recalculateuserid',
        false,
        ['class' => 'd-block']
    );
    $recalculateform .= html_writer::select(
        $recalculateoptions,
        'recalculateuserid',
        $recalculateuserid,
        false,
        ['id' => 'id_recalculateuserid', 'class' => 'custom-select']
    );
    $recalculateform .= html_writer::end_div();
    $recalculateform .= html_writer::tag(
        'button',
        get_string('report:recalculate_submit', 'mod_videolearningtool'),
        ['type' => 'submit', 'class' => 'btn btn-primary']
    );
    $recalculateform .= html_writer::end_tag('form');
    echo $recalculateform;
    echo $OUTPUT->footer();
    exit;
}

if ($mode === 'export') {
    echo $OUTPUT->heading(get_string('report:csvexport_heading', 'mod_videolearningtool'), 3);
    echo html_writer::div(
        get_string('report:csvexport_description', 'mod_videolearningtool'),
        'alert alert-info'
    );

    $exportform = html_writer::start_tag('form', [
        'method' => 'post',
        'action' => (new moodle_url('/mod/videolearningtool/report.php'))->out(false),
        'class' => 'videolearningtool-custom-csv-export',
    ]);
    $exportform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'id', 'value' => $cm->id]);
    $exportform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'mode', 'value' => 'export']);
    $exportform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'export', 'value' => 'custom_csv']);
    $exportform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

    $exportuseroptions = $useroptions;
    $exportuseroptions[0] = get_string('report:csvexport_scope_all', 'mod_videolearningtool');
    $exportform .= html_writer::start_div('form-group');
    $exportform .= html_writer::label(
        get_string('report:csvexport_users', 'mod_videolearningtool'),
        'id_csvuserid',
        false,
        ['class' => 'd-block']
    );
    $exportform .= html_writer::select(
        $exportuseroptions,
        'csvuserid',
        $csvuserid,
        false,
        ['id' => 'id_csvuserid', 'class' => 'custom-select']
    );
    $exportform .= html_writer::end_div();

    $exportform .= html_writer::start_tag('fieldset', ['class' => 'form-group']);
    $exportform .= html_writer::tag('legend', get_string('report:csvexport_content', 'mod_videolearningtool'), [
        'class' => 'col-form-label pt-0',
    ]);
    $exportform .= html_writer::start_div('form-check');
    $exportform .= html_writer::empty_tag('input', [
        'type' => 'checkbox', 'name' => 'csvincludereactions', 'value' => 1,
        'id' => 'id_csvincludereactions', 'class' => 'form-check-input',
        'checked' => 'checked',
    ]);
    $exportform .= html_writer::label(
        get_string('report:csvexport_reactions', 'mod_videolearningtool'),
        'id_csvincludereactions',
        false,
        ['class' => 'form-check-label']
    );
    $exportform .= html_writer::end_div();
    if (!empty($videolearningtool->studentnotesenabled)) {
        $exportform .= html_writer::start_div('form-check');
        $exportform .= html_writer::empty_tag('input', [
            'type' => 'hidden', 'name' => 'csvincludenotes', 'value' => 0,
        ]);
        $exportform .= html_writer::empty_tag('input', [
            'type' => 'checkbox', 'name' => 'csvincludenotes', 'value' => 1,
            'id' => 'id_csvincludenotes', 'class' => 'form-check-input',
            'checked' => 'checked',
        ]);
        $exportform .= html_writer::label(
            get_string('report:csvexport_notes', 'mod_videolearningtool'),
            'id_csvincludenotes',
            false,
            ['class' => 'form-check-label']
        );
        $exportform .= html_writer::end_div();
    }
    if (!empty($videolearningtool->bookmarksenabled)) {
        $exportform .= html_writer::start_div('form-check');
        $exportform .= html_writer::empty_tag('input', [
            'type' => 'hidden', 'name' => 'csvincludebookmarks', 'value' => 0,
        ]);
        $exportform .= html_writer::empty_tag('input', [
            'type' => 'checkbox', 'name' => 'csvincludebookmarks', 'value' => 1,
            'id' => 'id_csvincludebookmarks', 'class' => 'form-check-input',
            'checked' => 'checked',
        ]);
        $exportform .= html_writer::label(
            get_string('report:bookmarks_count', 'mod_videolearningtool'),
            'id_csvincludebookmarks',
            false,
            ['class' => 'form-check-label']
        );
        $exportform .= html_writer::div(
            get_string('report:csvexport_bookmarks_help', 'mod_videolearningtool'),
            'form-text text-muted'
        );
        $exportform .= html_writer::end_div();
    }
    $exportform .= html_writer::end_tag('fieldset');

    $exportform .= html_writer::start_div('form-group');
    $exportform .= html_writer::label(
        get_string('report:csvexport_format', 'mod_videolearningtool'),
        'id_csvformat',
        false,
        ['class' => 'd-block']
    );
    $exportform .= html_writer::select([
        'detailed' => get_string('report:csvexport_detailed', 'mod_videolearningtool'),
        'summary' => get_string('report:csvexport_summary', 'mod_videolearningtool'),
        'overall' => get_string('report:csvexport_overall', 'mod_videolearningtool'),
    ], 'csvformat', $csvformat, false, ['id' => 'id_csvformat', 'class' => 'custom-select']);
    $exportform .= html_writer::div(
        get_string('report:csvexport_format_help', 'mod_videolearningtool', $window),
        'form-text text-muted'
    );
    $exportform .= html_writer::end_div();

    $exportform .= html_writer::div(
        get_string('report:csvexport_privacywarning', 'mod_videolearningtool'),
        'alert alert-warning',
        ['id' => 'videolearningtool-csv-export-warning']
    );
    $exportform .= html_writer::tag('button', get_string('report:csvexport_download', 'mod_videolearningtool'), [
        'type' => 'submit',
        'class' => 'btn btn-primary',
    ]);
    $exportform .= html_writer::end_tag('form');
    echo $exportform;
    echo $OUTPUT->footer();
    exit;
}

$filterurl = new moodle_url('/mod/videolearningtool/report.php');
echo html_writer::start_div('videolearningtool-report-filters mb-3');
echo html_writer::start_tag('form', ['method' => 'get', 'action' => $filterurl->out(false), 'class' => 'form-inline']);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'id', 'value' => $cm->id]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'mode', 'value' => $mode]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sort', 'value' => $sort]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'aggregation', 'value' => $aggregation]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'window', 'value' => $window]);
$userfilter = '';
if ($canviewindividualreport) {
    $userfilter = html_writer::label(
        get_string('report:userid', 'mod_videolearningtool'),
        'id_userid',
        false,
        ['class' => 'mr-1']
    ) . html_writer::select(
        $useroptions,
        'userid',
        $useridfilter,
        false,
        ['id' => 'id_userid', 'class' => 'custom-select']
    );
}
$reactionfilter = html_writer::label(
    get_string('report:reaction', 'mod_videolearningtool'),
    'id_reactionid',
    false,
    ['class' => 'mr-1']
) . html_writer::select(
    $reactionoptions,
    'reactionid',
    $reactionidfilter,
    false,
    ['id' => 'id_reactionid', 'class' => 'custom-select']
);
if ($userfilter !== '') {
    echo html_writer::div($userfilter, 'd-inline-flex align-items-center mr-3 mb-2');
}
echo html_writer::div($reactionfilter, 'd-inline-flex align-items-center mr-3 mb-2');
$reportduration = (float)$videolearningtool->durationseconds;
$showtimehours = $reportduration <= 0 || max(
    $reportduration,
    $timefrom ?? 0,
    $timeto ?? 0
) >= HOURSECS;
echo \mod_videolearningtool\local\report_time_filter::duration_filter(
    'timefrom',
    get_string('report:timefrom', 'mod_videolearningtool'),
    $timefrom,
    $showtimehours
);
echo \mod_videolearningtool\local\report_time_filter::duration_filter(
    'timeto',
    get_string('report:timeto', 'mod_videolearningtool'),
    $timeto,
    $showtimehours
);
echo html_writer::div(
    html_writer::label(
        get_string('report:notecreatedfrom', 'mod_videolearningtool'),
        'id_notecreatedfrom',
        false,
        ['class' => 'mr-1']
    ) . html_writer::empty_tag('input', [
        'type' => 'date', 'name' => 'notecreatedfrom',
        'id' => 'id_notecreatedfrom', 'value' => s($notecreatedfrom),
        'class' => 'form-control', 'style' => 'width:10rem',
    ]),
    'd-inline-flex align-items-center mr-3 mb-2'
);
echo html_writer::div(
    html_writer::label(
        get_string('report:notecreatedto', 'mod_videolearningtool'),
        'id_notecreatedto',
        false,
        ['class' => 'mr-1']
    ) . html_writer::empty_tag('input', [
        'type' => 'date', 'name' => 'notecreatedto',
        'id' => 'id_notecreatedto', 'value' => s($notecreatedto),
        'class' => 'form-control', 'style' => 'width:10rem',
    ]),
    'd-inline-flex align-items-center mr-3 mb-2'
);
echo html_writer::empty_tag('input', [
    'type' => 'submit', 'class' => 'btn btn-secondary mr-2 mb-2', 'value' => get_string('filter'),
]);
$resetfilterurl = new moodle_url('/mod/videolearningtool/report.php', [
    'id' => $cm->id,
    'mode' => $mode,
    'sort' => $sort,
    'aggregation' => $aggregation,
    'window' => $window,
]);
echo html_writer::link(
    $resetfilterurl,
    get_string('report:resetfilters', 'mod_videolearningtool'),
    ['class' => 'btn btn-outline-secondary mb-2']
);
echo html_writer::end_tag('form');
echo html_writer::end_div();

if ($mode === 'student') {
    if (!$statecount) {
        echo $OUTPUT->notification(get_string('report:noattempts', 'mod_videolearningtool'), 'notifymessage');
    } else {
        // The $hasgrade and $gradeinfo variables were already loaded at the start of the file.
        $usergrades = [];

        $heads = [
            get_string('report:userid', 'mod_videolearningtool'),
            get_string('report:uniquecoveredseconds', 'mod_videolearningtool'),
            get_string('report:completionpercent', 'mod_videolearningtool'),
            get_string('report:lastposition', 'mod_videolearningtool'),
            get_string('report:iscompleted', 'mod_videolearningtool'),
        ];
        if (!empty($videolearningtool->bookmarksenabled)) {
            $heads[] = get_string('report:bookmarks_count', 'mod_videolearningtool');
        }
        if (!empty($videolearningtool->integrityindicatorsenabled)) {
            $heads[] = get_string('report:integrity_count', 'mod_videolearningtool');
        }
        if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
            $heads[] = get_string('report:acknowledgement_status', 'mod_videolearningtool');
            $heads[] = get_string('report:acknowledgement_date', 'mod_videolearningtool');
            $heads[] = get_string('report:acknowledgement_viewedseconds', 'mod_videolearningtool');
            $heads[] = get_string('report:acknowledgement_viewedpercent', 'mod_videolearningtool');
        }
        if ($hasgrade && $cangrade) {
            $heads[] = get_string('report:grade', 'mod_videolearningtool');
        }
        $sortablecolumns = count($heads);
        if ($canviewfullreport && has_capability('mod/videolearningtool:managereactions', $context)) {
            $heads[] = get_string('report:actions', 'mod_videolearningtool');
        }

        $table = new html_table();
        $table->caption = get_string('report:perstudent', 'mod_videolearningtool');
        $table->head = $heads;
        $progresskeys = [];

        $staters = $getstaterecordset();
        foreach ($staters as $state) {
            $user = $usermap[(int)$state->userid] ?? null;
            if (!$user) {
                continue;
            }
            $row = [
                \mod_videolearningtool\local\report_support::user_profile_link_html(
                    (int)$state->userid,
                    $usermap,
                    $canviewemail,
                    (int)$course->id
                ),
                videolearningtool_format_seconds((float)$state->uniquecoveredseconds),
                format_float((float)$state->completionpercent, 2),
                videolearningtool_format_seconds((float)$state->lastposition),
                $state->iscompleted ? get_string('yes', 'mod_videolearningtool') : get_string('no', 'mod_videolearningtool'),
            ];

            $keys = [
                fullname($user),
                (float)$state->uniquecoveredseconds,
                (float)$state->completionpercent,
                (float)$state->lastposition,
                (int)$state->iscompleted,
            ];

            if (!empty($videolearningtool->bookmarksenabled)) {
                $count = (int)($bookmarkcounts[(int)$state->userid] ?? 0);
                $keys[] = $count;
                $row[] = (string)$count;
            }
            if (!empty($videolearningtool->integrityindicatorsenabled)) {
                $count = (int)($integritycounts[(int)$state->userid] ?? 0);
                $keys[] = $count;
                $row[] = (string)$count;
            }
            if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
                $ackrecord = $acknowledgementrecords[(int)$state->userid] ?? null;
                $row[] = $ackrecord
                    ? get_string('yes', 'mod_videolearningtool')
                    : get_string('acknowledgement:reportpending', 'mod_videolearningtool');
                $row[] = $ackrecord
                    ? userdate(
                        (int)$ackrecord->timeconfirmed,
                        get_string('strftimedatetimeshort', 'langconfig')
                    )
                    : '';
                $hasackprogress = $ackrecord
                    && $ackrecord->viewedseconds !== null
                    && $ackrecord->viewedpercent !== null;
                $row[] = $hasackprogress
                    ? videolearningtool_format_seconds((float)$ackrecord->viewedseconds)
                    : ($ackrecord ? get_string('report:acknowledgement_progressunavailable', 'mod_videolearningtool') : '');
                $row[] = $hasackprogress
                    ? format_float((float)$ackrecord->viewedpercent, 2) . '%'
                    : '';
                array_push(
                    $keys,
                    (int)(bool)$ackrecord,
                    $ackrecord ? (int)$ackrecord->timeconfirmed : null,
                    $hasackprogress ? (float)$ackrecord->viewedseconds : null,
                    $hasackprogress ? (float)$ackrecord->viewedpercent : null
                );
            }

            if ($hasgrade && $cangrade) {
                // Read the current grade for this user.
                $studentname = \mod_videolearningtool\local\report_support::user_label((int)$state->userid, $usermap, false);
                $currentgrade = $gradeinfo->items[0]->grades[(int)$state->userid]->grade ?? '';
                $gradecell = html_writer::start_tag('form', [
                    'method' => 'post',
                    'action' => $PAGE->url->out(false),
                    'class'  => 'videolearningtool-grade-form d-inline-flex align-items-center gap-1',
                ]);
                $gradecell .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'sesskey',
                    'value' => sesskey(),
                ]);
                $gradecell .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'savegrade',
                    'value' => 1,
                ]);
                $gradecell .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'grade_userid',
                    'value' => (int)$state->userid,
                ]);

                if ($videolearningtool->grade > 0) {
                    // Numeric grading: number input constrained by the activity maximum.
                    $gradecell .= html_writer::empty_tag('input', [
                        'type'        => 'number',
                        'name'        => 'grade_value',
                        'class'       => 'form-control form-control-sm',
                        'style'       => 'width:80px',
                        'min'         => 0,
                        'max'         => (int)$videolearningtool->grade,
                        'step'        => 'any',
                        'value'       => ($currentgrade !== '' ? format_float((float)$currentgrade, 2) : ''),
                        'placeholder' => '-',
                        'aria-label' => get_string('report:gradeinputfor', 'mod_videolearningtool', $studentname),
                    ]);
                    $gradecell .= html_writer::tag(
                        'small',
                        '/ ' . (int)$videolearningtool->grade,
                        ['class' => 'text-muted ms-1']
                    );
                } else {
                    // Scale grading: select menu with Moodle one-based scale values.
                    $scaleid = -(int)$videolearningtool->grade;
                    $scale   = grade_scale::fetch(['id' => $scaleid]);
                    $items   = $scale ? $scale->load_items() : [];
                    $options = ['' => '-'];
                    foreach ($items as $k => $label) {
                        $options[$k + 1] = $label; // Moodle scale value: one-based.
                    }
                    $gradecell .= html_writer::select(
                        $options,
                        'grade_value',
                        ($currentgrade !== '' ? (int)$currentgrade : ''),
                        false,
                        [
                            'class' => 'form-control form-control-sm custom-select',
                            'aria-label' => get_string('report:gradeinputfor', 'mod_videolearningtool', $studentname),
                        ]
                    );
                }

                $gradecell .= html_writer::tag(
                    'button',
                    get_string('save'),
                    [
                        'type' => 'submit',
                        'class' => 'btn btn-sm btn-primary ms-1',
                        'aria-label' => get_string('report:savegradefor', 'mod_videolearningtool', $studentname),
                    ]
                );
                $gradecell .= html_writer::end_tag('form');

                // Visual pass-grade indicator when configured.
                if (!empty($videolearningtool->gradepass) && $currentgrade !== '') {
                    $passed = (float)$currentgrade >= (float)$videolearningtool->gradepass;
                    $passlabel = get_string($passed ? 'report:gradepassed' : 'report:gradefailed', 'mod_videolearningtool');
                    $gradecell .= html_writer::tag(
                        'span',
                        html_writer::span($passed ? '✓' : '✗', '', ['aria-hidden' => 'true']) .
                            html_writer::span($passlabel, 'visually-hidden'),
                        [
                            'class' => 'ms-1 ' . ($passed ? 'text-success' : 'text-danger'),
                            'title' => get_string(
                                'report:gradepass_hint',
                                'mod_videolearningtool',
                                format_float((float)$videolearningtool->gradepass, 2)
                            ),
                        ]
                    );
                }

                $row[] = $gradecell;
                $keys[] = $currentgrade === '' ? null : (float)$currentgrade;
            }

            // Reset one student's progress (only for users with the manage capability).
            if ($canviewfullreport && has_capability('mod/videolearningtool:managereactions', $context)) {
                $resetform = html_writer::start_tag('form', [
                    'method' => 'post',
                    'action' => (new moodle_url('/mod/videolearningtool/report.php', $baseparams))->out(false),
                    'class' => 'd-inline videolearningtool-reset-student-form',
                ]);
                $resetform .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'sesskey',
                    'value' => sesskey(),
                ]);
                $resetform .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'resetaction',
                    'value' => 'resetstudent',
                ]);
                $resetform .= html_writer::empty_tag('input', [
                    'type' => 'hidden',
                    'name' => 'resetuserid',
                    'value' => (int)$state->userid,
                ]);
                $resetform .= html_writer::tag('button', get_string('report:resetstudent', 'mod_videolearningtool'), [
                    'type' => 'submit',
                    'class' => 'btn btn-sm btn-outline-danger videolearningtool-reset-student',
                    'data-confirm' => get_string('report:resetstudent_confirm', 'mod_videolearningtool'),
                ]);
                $resetform .= html_writer::end_tag('form');
                $row[] = $resetform;
            }

            $table->data[] = $row;
            $progresskeys[] = $keys;
        }
        $staters->close();
        report_table_sort::apply($table, $reporttableurl, 'progress', $sortablecolumns, $progresskeys);
        echo html_writer::table($table);
    }

    echo html_writer::start_div('videolearningtool-student-reactions mt-4');
    echo $OUTPUT->heading(get_string('report:studentreactions_title', 'mod_videolearningtool'), 3);
    if (!$eventcount) {
        echo $OUTPUT->notification(get_string('report:noreactions', 'mod_videolearningtool'), 'notifymessage');
    } else {
        $reactiontable = new html_table();
        $reactiontable->caption = get_string('report:studentreactions_title', 'mod_videolearningtool');
        $reactiontable->head = [
            get_string('report:userid', 'mod_videolearningtool'),
            get_string('report:timestamp', 'mod_videolearningtool'),
            get_string('report:reaction', 'mod_videolearningtool'),
            get_string('report:replay', 'mod_videolearningtool'),
        ];
        echo $OUTPUT->notification(
            get_string('report:replayoffsetnotice', 'mod_videolearningtool', $window),
            'info',
            false
        );
        $reactionkeys = [];
        $studenteventrs = $getstudenteventrecordset();
        foreach ($studenteventrs as $event) {
            $eventuserid = (int)$event->userid;
            $user = $usermap[$eventuserid] ?? null;
            if (!$user) {
                continue;
            }
            $reaction = $reactionmap[(int)$event->reactionid] ?? null;
            $reactionhtml = $reaction
                ? videolearningtool_render_reaction_icon($reaction, $context)
                : s((string)$event->reactionlabel);
            $replaytimestamp = max(0, (int)round((float)$event->videotime));
            $replayurl = new moodle_url('/mod/videolearningtool/view.php', [
                'id' => $cm->id,
                'replaystart' => max(0, $replaytimestamp - $window),
                'replayend' => $replaytimestamp + $window,
            ]);
            $reactiontable->data[] = [
                \mod_videolearningtool\local\report_support::user_profile_link_html(
                    $eventuserid,
                    $usermap,
                    $canviewemail,
                    (int)$course->id
                ),
                videolearningtool_format_seconds($replaytimestamp),
                html_writer::span($reactionhtml, 'videolearningtool-report-icon'),
                html_writer::span(
                    html_writer::link($replayurl, get_string('report:replay', 'mod_videolearningtool')),
                    'videolearningtool-replay-inline'
                ),
            ];
            $reactionkeys[] = [fullname($user), (float)$event->videotime, (string)($reaction->label ?? $event->reactionlabel)];
        }
        $studenteventrs->close();
        report_table_sort::apply($reactiontable, $reporttableurl, 'reactions', 3, $reactionkeys);
        echo html_writer::table($reactiontable);
    }
    echo html_writer::end_div();
} else {
    if (!empty($videolearningtool->bookmarksenabled)) {
        echo \mod_videolearningtool\local\report_summary_view::bookmark_summary(
            $reportbookmarksummary,
            $reportminusers
        );
    }
    if (!empty($videolearningtool->integrityindicatorsenabled)) {
        echo \mod_videolearningtool\local\report_integrity_view::integrity_summary(
            $reportintegritysummary,
            $reportminusers,
            1,
            $reporttableurl
        );
    }
    if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
        $acknowledgementsuppressed = count($acknowledgementuserids) > 0
            && count($acknowledgementuserids) < $reportminusers;
        if ($acknowledgementsuppressed) {
            echo $OUTPUT->notification(
                get_string('report:cumulative_privacy_suppressed', 'mod_videolearningtool', $reportminusers),
                'warning'
            );
        } else {
            echo html_writer::div(
                get_string('report:acknowledgement_summary', 'mod_videolearningtool', count($acknowledgementrecords)),
                'alert alert-light'
            );
        }
    }
    if (!$eventcount) {
        echo $OUTPUT->notification(get_string('report:noreactions', 'mod_videolearningtool'), 'notifymessage');
    } else if ($reportreactionssuppressed) {
        echo $OUTPUT->notification(
            get_string('report:cumulative_privacy_suppressed', 'mod_videolearningtool', $reportminusers),
            'warning'
        );
    } else {
        $eventrs = $geteventrecordset();
        $clusters = \mod_videolearningtool\local\report_support::cluster_reaction_events(
            $eventrs,
            $window,
            $aggregation,
            $reactionmap,
            $sort,
            $context,
            $clusterlimitreached
        );
        $eventrs->close();
        if ($clusterlimitreached) {
            echo $OUTPUT->notification(get_string('report:clusterlimitreached', 'mod_videolearningtool'), 'notifymessage');
            echo $OUTPUT->notification(get_string('report:clusterlimitreached_help', 'mod_videolearningtool'), 'notifymessage');
            if (!$hasvideotimefilter) {
                echo $OUTPUT->notification(get_string('report:clusterlimitrequiresfilters', 'mod_videolearningtool'), 'warning');
                echo $OUTPUT->notification(get_string('report:clusterdisplayblocked', 'mod_videolearningtool'), 'warning');
                $clusters = [];
            }
        }

        if ($clusters) {
            $topclusters = $clusters;
            usort($topclusters, static fn($a, $b) => $b['count'] <=> $a['count']);
            $topclusters = array_slice($topclusters, 0, 5);
            $items = [];
            foreach ($topclusters as $topcluster) {
                $items[] = get_string('report:topclusteritem', 'mod_videolearningtool', [
                    'time' => videolearningtool_format_seconds($topcluster['timestamp']),
                    'reaction' => s($topcluster['reactionlabel']),
                    'clicks' => (int)$topcluster['count'],
                ]);
            }
            if ($items) {
                echo html_writer::tag('p', get_string('report:topclusterssummary', 'mod_videolearningtool'), [
                    'class' => 'font-weight-bold mb-1',
                ]);
                echo html_writer::alist($items, ['class' => 'small']);
            }
        }

        // Heatmap SVG: show reaction distribution on the video timeline.
        $duration = (float)($DB->get_field('videolearningtool', 'durationseconds', ['id' => $videolearningtool->id]) ?: 0);
        if ($duration > 0 && $clusters) {
            $svgw = 800;
            $svgh = 48;
            $barh = 32;
            $pady = 8;
            $maxcount = max(array_column($clusters, 'count'));
            // Collect per-reaction colours using an accessible rotating palette.
            $palette = [
                '#4e79a7',
                '#f28e2b',
                '#e15759',
                '#76b7b2',
                '#59a14f',
                '#edc948',
                '#b07aa1',
                '#ff9da7',
            ];
            $reactioncolors = [];
            $ci = 0;
            foreach ($reactions as $r) {
                $reactioncolors[(int)$r->id] = $palette[$ci % count($palette)];
                $ci++;
            }
            $svgtitle = s(get_string('report:heatmap_desc', 'mod_videolearningtool'));
            $svgattributes = [
                'viewBox' => "0 0 {$svgw} {$svgh}",
                'xmlns' => 'http://www.w3.org/2000/svg',
                'role' => 'img',
                'aria-label' => $svgtitle,
                'aria-describedby' => 'videolearningtool-heatmap-table',
                'class' => 'videolearningtool-heatmap-svg',
            ];
            $svg = html_writer::start_tag('svg', $svgattributes);
            $svg .= html_writer::tag('title', $svgtitle);
            // Mirror the SVG hatch patterns in the legend so reaction types are not distinguished by colour alone.
            $patternstyles = [
                'repeating-linear-gradient(135deg,transparent 0,transparent 4px,rgba(0,0,0,.25) 4px,rgba(0,0,0,.25) 5px)',
                'repeating-linear-gradient(45deg,transparent 0,transparent 4px,rgba(0,0,0,.25) 4px,rgba(0,0,0,.25) 5px)',
                'repeating-linear-gradient(90deg,transparent 0,transparent 4px,rgba(0,0,0,.25) 4px,rgba(0,0,0,.25) 5px)',
                'repeating-linear-gradient(0deg,transparent 0,transparent 4px,rgba(0,0,0,.25) 4px,rgba(0,0,0,.25) 5px)',
            ];
            $patternpaths = [
                html_writer::empty_tag('path', [
                    'd' => 'M0 6 L6 0',
                    'stroke' => '#000',
                    'stroke-width' => '1',
                    'opacity' => '0.25',
                ]),
                html_writer::empty_tag('path', [
                    'd' => 'M0 0 L6 6',
                    'stroke' => '#000',
                    'stroke-width' => '1',
                    'opacity' => '0.25',
                ]),
                html_writer::empty_tag('path', [
                    'd' => 'M3 0 L3 6',
                    'stroke' => '#000',
                    'stroke-width' => '1',
                    'opacity' => '0.25',
                ]),
                html_writer::empty_tag('path', [
                    'd' => 'M0 3 L6 3',
                    'stroke' => '#000',
                    'stroke-width' => '1',
                    'opacity' => '0.25',
                ]),
            ];
            $svg .= html_writer::start_tag('defs');
            $patternmap = [];
            $pi = 0;
            foreach ($reactions as $r) {
                $reactionid = (int)$r->id;
                $patternid = 'videolearningtool-hatch-' . $reactionid;
                $patternmap[$reactionid] = $patternid;
                $svg .= html_writer::tag('pattern', $patternpaths[$pi % count($patternpaths)], [
                    'id' => $patternid,
                    'width' => '6',
                    'height' => '6',
                    'patternUnits' => 'userSpaceOnUse',
                ]);
                $pi++;
            }
            $svg .= html_writer::end_tag('defs');
            // Timeline background bar.
            $svg .= html_writer::empty_tag('rect', [
                'x' => '0',
                'y' => $pady,
                'width' => $svgw,
                'height' => $barh,
                'rx' => '3',
                'fill' => '#e9ecef',
            ]);
            $labelled = 0;
            $labelthreshold = max(1, (int)ceil($maxcount * 0.75));
            foreach ($clusters as $cluster) {
                $x = (int)min($svgw, max(0, (($cluster['timestamp'] / $duration) * $svgw)));
                $h = max(2, (int)(($cluster['count'] / $maxcount) * $barh));
                $y = $pady + $barh - $h;
                $col = $reactioncolors[(int)$cluster['reactionid']] ?? '#4e79a7';
                $tip = s($cluster['reactionlabel']) . ': ' . $cluster['count'] . ' @ ' .
                    videolearningtool_format_seconds($cluster['timestamp']);
                $rectx = max(0, min($svgw - 6, $x - 3));
                $svg .= html_writer::tag('rect', html_writer::tag('title', $tip), [
                    'x' => $rectx,
                    'y' => $y,
                    'width' => '6',
                    'height' => $h,
                    'rx' => '2',
                    'fill' => $col,
                    'opacity' => '0.85',
                ]);
                $patternid = $patternmap[(int)$cluster['reactionid']] ?? '';
                if ($patternid !== '') {
                    $svg .= html_writer::empty_tag('rect', [
                        'x' => $rectx,
                        'y' => $y,
                        'width' => '6',
                        'height' => $h,
                        'fill' => "url(#{$patternid})",
                        'opacity' => '0.35',
                    ]);
                }
                if ($cluster['count'] >= $labelthreshold && $labelled < 8) {
                    $textx = min($svgw - 24, max(2, $x + 4));
                    $texty = max(8, $y - 2);
                    $svg .= html_writer::tag('text', (string)(int)$cluster['count'], [
                        'x' => $textx,
                        'y' => $texty,
                        'font-size' => '10',
                        'fill' => '#212529',
                    ]);
                    $labelled++;
                }
            }
            $svg .= html_writer::end_tag('svg');
            echo html_writer::tag('p', get_string('report:heatmap_supplementary', 'mod_videolearningtool'), [
                'class' => 'small mb-1',
            ]);
            echo html_writer::link(
                '#videolearningtool-heatmap-table',
                get_string('report:skiptoheatmaptable', 'mod_videolearningtool'),
                [
                    'class' => 'visually-hidden visually-hidden-focusable d-block mb-2',
                ]
            );
            echo html_writer::tag('p', get_string('report:heatmap_desc', 'mod_videolearningtool') . ' ' .
                get_string('report:heatmap_textsummary', 'mod_videolearningtool', [
                    'clusters' => count($clusters),
                    'max' => $maxcount,
                ]), ['class' => 'text-muted small mb-1']);
            $legenditems = [];
            $legendindex = 0;
            foreach ($reactions as $r) {
                $color = $reactioncolors[(int)$r->id] ?? '#4e79a7';
                $patternstyle = $patternstyles[$legendindex % count($patternstyles)];
                $swatchstyle = implode(';', [
                    'background-color:' . $color,
                    'background-image:' . $patternstyle,
                ]);
                $swatch = html_writer::span('', 'videolearningtool-heatmap-swatch', [
                    'aria-hidden' => 'true',
                    'style' => $swatchstyle,
                ]);
                $legenditems[] = html_writer::tag('li', $swatch . s($r->label), ['class' => 'list-inline-item mr-3']);
                $legendindex++;
            }
            if ($legenditems) {
                echo html_writer::tag('ul', implode('', $legenditems), [
                    'class' => 'list-inline small mb-2',
                    'aria-label' => get_string('report:heatmap_legend', 'mod_videolearningtool'),
                ]);
            }
            echo $svg;
        }

        $table = new html_table();
        $table->attributes['id'] = 'videolearningtool-heatmap-table';
        $table->caption = get_string('report:heatmap_textsummary', 'mod_videolearningtool', [
            'clusters' => count($clusters),
            'max' => $clusters ? max(array_column($clusters, 'count')) : 0,
        ]);
        $table->head = [
            get_string('report:timestamp', 'mod_videolearningtool'),
            get_string('report:reaction', 'mod_videolearningtool'),
            get_string('report:clicks', 'mod_videolearningtool'),
            get_string('report:students', 'mod_videolearningtool'),
            get_string('report:replay', 'mod_videolearningtool'),
        ];
        $replayoffset = $window;
        $replaynotice = get_string('report:replayoffsetnotice', 'mod_videolearningtool', $replayoffset);
        echo $OUTPUT->notification($replaynotice, 'info', false);
        $heatmapkeys = [];
        foreach ($clusters as $cluster) {
            $reactionhtml = $cluster['reaction']
                ? videolearningtool_render_reaction_icon($cluster['reaction'], $context)
                : s($cluster['reactionlabel']);
            $replaytimestamp = max(0, (int)round($cluster['timestamp']));
            $start = max(0, $replaytimestamp - $replayoffset);
            $end = $replaytimestamp + $replayoffset;
            $replayurl = new moodle_url('/mod/videolearningtool/view.php', [
                'id' => $cm->id,
                'replaystart' => $start,
                'replayend' => $end,
            ]);
            $table->data[] = [
                videolearningtool_format_seconds($replaytimestamp),
                html_writer::span($reactionhtml, 'videolearningtool-report-icon'),
                (int)$cluster['count'],
                (int)$cluster['students'],
                html_writer::span(
                    html_writer::link($replayurl, get_string('report:replay', 'mod_videolearningtool')),
                    'videolearningtool-replay-inline'
                ),
            ];
            $heatmapkeys[] = [
                (float)$cluster['timestamp'],
                (string)$cluster['reactionlabel'],
                (int)$cluster['count'],
                (int)$cluster['students'],
            ];
        }
        report_table_sort::apply($table, $reporttableurl, 'heatmap', 4, $heatmapkeys);
        echo html_writer::table($table);
    }
}

// Student notes section: per-student mode only, and only when notes are enabled.
if ($mode === 'student' && !empty($videolearningtool->studentnotesenabled)) {
    [$notewhere, $noteparams] = \mod_videolearningtool\local\report_event_query::note_event_condition(
        (int)$videolearningtool->id,
        $learnerwhere,
        $learnerparams,
        $useridfilter,
        $notecreatedfromts,
        $notecreatedtots
    );
    $notelimit = videolearningtool_get_config_int('reportnotespagesize', 100, 20, 500);
    $notecount = $DB->count_records_select('videolearningtool_reactev', $notewhere, $noteparams);
    if ($notecount > 0) {
        $notepage = min($notepage, (int)floor(($notecount - 1) / $notelimit));
    }
    [$notecolumn, $notedescending] = report_table_sort::selection('notes', 4);
    if ($notecolumn < 0) {
        $notes = $DB->get_records_select(
            'videolearningtool_reactev',
            $notewhere,
            $noteparams,
            'userid ASC, videotime ASC, id ASC',
            'id, userid, videotime, notetext, timecreated',
            $notepage * $notelimit,
            $notelimit
        );
    } else {
        $userjoin = '';
        if ($notecolumn === 0) {
            [$sortfield, $nameparams] = \core_user\fields::get_sql_fullname('u');
            $noteparams += $nameparams;
            $userjoin = 'LEFT JOIN {user} u ON u.id = n.userid';
        } else {
            $sortfield = match ($notecolumn) {
                1 => 'n.videotime',
                2 => $DB->sql_order_by_text('n.notetext', 4000),
                3 => 'n.timecreated',
            };
        }
        $direction = $notedescending ? 'DESC' : 'ASC';
        $notes = $DB->get_records_sql(
            "SELECT n.id, n.userid, n.videotime, n.notetext, n.timecreated
               FROM (SELECT id, userid, videotime, notetext, timecreated
                       FROM {videolearningtool_reactev}
                      WHERE $notewhere) n
                    $userjoin
           ORDER BY $sortfield $direction, n.id ASC",
            $noteparams,
            $notepage * $notelimit,
            $notelimit
        );
    }

    echo html_writer::start_div('videolearningtool-notes-report mt-4');
    echo $OUTPUT->heading(get_string('report:notes_title', 'mod_videolearningtool'), 3);

    $ntable = new html_table();
    $ntable->head = [
        get_string('report:userid', 'mod_videolearningtool'),
        get_string('report:timestamp', 'mod_videolearningtool'),
        get_string('studentnote_label', 'mod_videolearningtool'),
        get_string('report:notedate', 'mod_videolearningtool'),
    ];
    $ntable->attributes['class'] = 'generaltable';
    $ntable->caption = get_string('report:notes_title', 'mod_videolearningtool');
    foreach ($notes as $note) {
        $username = \mod_videolearningtool\local\report_support::user_profile_link_html(
            (int)$note->userid,
            $usermap,
            $canviewemail,
            (int)$course->id
        );
        $ntable->data[] = [
            $username,
            videolearningtool_format_seconds((float)$note->videotime),
            s($note->notetext),
            userdate((int)$note->timecreated, get_string('strftimedatetimeshort', 'langconfig')),
        ];
    }

    if ($notecount === 0) {
        echo $OUTPUT->notification(get_string('report:nonotes', 'mod_videolearningtool'), 'notifymessage');
    } else {
        report_table_sort::apply($ntable, $reporttableurl, 'notes', 4);
        $pagingurl = report_table_sort::url($baseurl);
        $pagingurl->set_anchor($ntable->attributes['id']);
        echo $OUTPUT->paging_bar($notecount, $notepage, $notelimit, $pagingurl, 'notepage');
        echo html_writer::table($ntable);
        echo $OUTPUT->paging_bar($notecount, $notepage, $notelimit, $pagingurl, 'notepage');

        echo html_writer::link(
            new moodle_url('/mod/videolearningtool/report.php', ['id' => $cm->id, 'mode' => 'export']),
            get_string('report:csvexport_tab', 'mod_videolearningtool'),
            ['class' => 'btn btn-sm btn-outline-secondary mt-2']
        );
    }
    echo html_writer::end_div();
}

echo $OUTPUT->footer();
