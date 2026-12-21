<?php
// This file is part of Moodle - https://moodle.org/.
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

namespace mod_videolearningtool;

use context_system;
use mod_videolearningtool\local\acknowledgement;
use mod_videolearningtool\local\report_analytics_query;
use mod_videolearningtool\local\report_event_query;
use mod_videolearningtool\local\report_support;
use mod_videolearningtool\local\report_table_sort;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Behavioural coverage for teacher-report support and query helpers.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(report_support::class)]
#[CoversClass(report_table_sort::class)]
#[CoversClass(report_analytics_query::class)]
#[CoversClass(report_event_query::class)]
final class report_support_test extends \advanced_testcase {
    /**
     * User labels retain privacy behaviour when email visibility is disabled.
     */
    public function test_user_label_respects_email_visibility(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user([
            'firstname' => 'Ada',
            'lastname' => 'Lovelace',
            'email' => 'ada@example.invalid',
        ]);

        $withoutemail = report_support::user_label((int)$user->id, [(int)$user->id => $user], false);
        $withemail = report_support::user_label((int)$user->id, [(int)$user->id => $user], true);

        $this->assertStringContainsString('Ada', $withoutemail);
        $this->assertStringNotContainsString('ada@example.invalid', $withoutemail);
        $this->assertStringContainsString('ada@example.invalid', $withemail);
        $this->assertSame('#99', report_support::user_label(99, [], false));
    }

    /**
     * Profile links keep the report's course context and identity-field policy.
     */
    public function test_report_user_links_to_course_profile(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user(['email' => 'report@example.invalid']);
        $user->firstname = '<b>Ada & Co</b>';
        $users = [$user->id => $user];
        $html = report_support::user_profile_link_html($user->id, $users, false, $course->id);

        $url = new \moodle_url('/user/view.php', ['id' => $user->id, 'course' => $course->id]);
        $this->assertSame(\html_writer::link($url, s(fullname($user))), $html);
        $this->assertStringNotContainsString('report@example.invalid', $html);
        $this->assertSame(
            $html . ' (report@example.invalid)',
            report_support::user_profile_link_html($user->id, $users, true, $course->id)
        );
        $user->deleted = 1;
        $this->assertSame(s(fullname($user)), report_support::user_profile_link_html($user->id, $users, false, $course->id));
    }

    /**
     * Sorting uses numbers instead of formatted labels and keeps unavailable data last.
     */
    public function test_report_sort_keeps_numeric_order_and_masked_rows(): void {
        $rows = ['ten', 'hidden', 'two', 'another two'];
        $this->assertSame(['two', 'another two', 'ten', 'hidden'], report_table_sort::sort_rows($rows, [10, null, 2, 2], false));
        $this->assertSame(['ten', 'two', 'another two', 'hidden'], report_table_sort::sort_rows($rows, [10, null, 2, 2], true));
        $this->assertSame(
            ['Zed', 'Ada', 'another Ada', 'hidden'],
            report_table_sort::sort_rows(['Ada', 'another Ada', 'Zed', 'hidden'], ['Ada', 'Ada', 'Zed', null], true)
        );
    }

    /**
     * Header links preserve the active filters and reverse the selected column.
     */
    public function test_report_sort_links_preserve_filters_and_skip_action_columns(): void {
        $original = $_GET;
        $post = $_POST;
        $_GET = ['vtsort_progress' => '0-asc', 'vtsort_notes' => '3-desc'];
        $_POST = [];
        try {
            $table = new \html_table();
            $table->head = ['Name', 'Actions'];
            $table->data = [['Zed', 'Reset'], ['Ada', 'Reset']];
            $url = new \moodle_url('/mod/videolearningtool/report.php', ['id' => 17, 'userid' => 5]);
            report_table_sort::apply($table, $url, 'progress', 1, [['Zed'], ['Ada']]);

            $this->assertSame([['Ada', 'Reset'], ['Zed', 'Reset']], $table->data);
            $this->assertSame('ascending', $table->head[0]->attributes['aria-sort']);
            $this->assertStringContainsString('vtsort_progress=0-desc', $table->head[0]->text);
            $this->assertStringContainsString('vtsort_notes=3-desc', $table->head[0]->text);
            $this->assertStringContainsString('userid=5', $table->head[0]->text);
            $this->assertStringContainsString('#videolearningtool-progress-table', $table->head[0]->text);
            $this->assertSame('Actions', $table->head[1]);
            $this->assertSame([-1, false], report_table_sort::selection('progress', 0));
        } finally {
            $_GET = $original;
            $_POST = $post;
        }
    }

    /**
     * Report tabs keep learner-only and full-report visibility separated.
     */
    public function test_tabs_preserve_capability_dependent_set(): void {
        $learner = report_support::tabs(123, true, false, false, false, ['userid' => 7]);
        $aggregateassistant = report_support::tabs(123, false, true, false, false, ['userid' => 7]);
        $teacher = report_support::tabs(123, true, true, true, true, ['userid' => 7]);

        $this->assertSame(['student'], array_column($learner, 'id'));
        $this->assertSame(['cumulative', 'analytics'], array_column($aggregateassistant, 'id'));
        $this->assertSame(
            ['student', 'cumulative', 'analytics', 'export', 'recalculate'],
            array_column($teacher, 'id')
        );
    }

    /**
     * Empty Analytics/acknowledgement scope sets must never broaden the SQL result.
     */
    public function test_empty_scope_conditions_remain_deny_all(): void {
        [$analyticssql, $analyticsparams] = report_analytics_query::analytics_scope_condition([], 'analytics', 7);
        [$acksql, $ackparams] = report_analytics_query::acknowledgement_scope_condition([], 'ack', 7);

        $this->assertSame('1 = 0', $analyticssql);
        $this->assertSame([], $analyticsparams);
        $this->assertSame('1 = 0', $acksql);
        $this->assertSame([], $ackparams);
    }

    /**
     * State fallback selection preserves viewer priority and the existing unique-time epsilon.
     */
    public function test_analytics_prefers_state_fallback_preserves_selection_rules(): void {
        $raw = ['viewers' => 4, 'uniqueseconds' => 120.0];

        $this->assertTrue(report_support::analytics_prefers_state_fallback(
            $raw,
            ['viewers' => 5, 'uniqueseconds' => 10.0]
        ));
        $this->assertFalse(report_support::analytics_prefers_state_fallback(
            $raw,
            ['viewers' => 3, 'uniqueseconds' => 500.0]
        ));
        $this->assertTrue(report_support::analytics_prefers_state_fallback(
            $raw,
            ['viewers' => 4, 'uniqueseconds' => 120.002]
        ));
        $this->assertFalse(report_support::analytics_prefers_state_fallback(
            $raw,
            ['viewers' => 4, 'uniqueseconds' => 120.001]
        ));
        $this->assertFalse(report_support::analytics_prefers_state_fallback($raw, $raw));
    }

    /**
     * Analytics highlight extraction preserves visibility, ordering, discontinuity and top-five rules.
     */
    public function test_analytics_highlights_preserve_report_semantics(): void {
        $bins = [
            ['start' => 0, 'viewers' => 10, 'uniqueseconds' => 10.0, 'repeatseconds' => 2.0, 'repeatviewers' => 2],
            ['start' => 10, 'viewers' => 8, 'uniqueseconds' => 20.0, 'repeatseconds' => 0.0, 'repeatviewers' => 0],
            [
                'start' => 20,
                'viewers' => 100,
                'uniqueseconds' => 100.0,
                'repeatseconds' => 100.0,
                'repeatviewers' => 100,
                'suppressed' => true,
            ],
            ['start' => 30, 'viewers' => 7, 'uniqueseconds' => 30.0, 'repeatseconds' => 5.0, 'repeatviewers' => 3],
            ['start' => 40, 'viewers' => 6, 'uniqueseconds' => 40.0, 'repeatseconds' => 6.0, 'repeatviewers' => 2],
            ['start' => 50, 'viewers' => 6, 'uniqueseconds' => 50.0, 'repeatseconds' => 6.0, 'repeatviewers' => 4],
            ['start' => 60, 'viewers' => 5, 'uniqueseconds' => 60.0, 'repeatseconds' => 1.0, 'repeatviewers' => 1],
            ['start' => 70, 'viewers' => null, 'uniqueseconds' => 70.0, 'repeatseconds' => null, 'repeatviewers' => 0],
            ['start' => 80, 'viewers' => 4, 'uniqueseconds' => 80.0, 'repeatseconds' => 7.0, 'repeatviewers' => 1],
            ['start' => 90, 'viewers' => 3, 'uniqueseconds' => 90.0, 'repeatseconds' => 8.0, 'repeatviewers' => 1],
        ];

        [$topwatched, $topreplayed, $drops] = report_support::analytics_highlights($bins, true);

        $this->assertSame([0, 10, 30, 50, 40], array_column($topwatched, 'start'));
        $this->assertSame([90, 80, 50, 40, 30], array_column($topreplayed, 'start'));
        $this->assertSame([2, 1, 1, 1], array_column($drops, 'count'));
        $this->assertSame([], report_support::analytics_highlights($bins, false)[1]);
    }

    /**
     * Acknowledgement timing counts preserve the canonical timing fallback and buckets.
     */
    public function test_analytics_acknowledgement_timing_counts_preserve_policy_buckets(): void {
        $instances = [
            (object)[],
            (object)['acknowledgementtiming' => acknowledgement::TIMING_VIDEO_END],
            (object)['acknowledgementtiming' => 99],
        ];

        $this->assertSame(
            [2, 1],
            report_support::analytics_acknowledgement_timing_counts($instances)
        );
        $this->assertSame(
            [0, 0],
            report_support::analytics_acknowledgement_timing_counts([])
        );
    }

    /**
     * Reaction Analytics filtering preserves scope, event type and optional provider selection.
     */
    public function test_analytics_reaction_condition_preserves_scope_and_provider_filter(): void {
        [$conditions, $params] = report_analytics_query::analytics_reaction_condition(
            'videolearningtoolid = :analyticsreactionvt0 AND userid = :analyticsreactionlearner0',
            ['analyticsreactionvt0' => 42, 'analyticsreactionlearner0' => 7],
            'provider-video-123'
        );

        $this->assertSame(
            "(videolearningtoolid = :analyticsreactionvt0 AND userid = :analyticsreactionlearner0)" .
                " AND isdeleted = 0 AND (notetype = '' OR notetype IS NULL)" .
                ' AND videoid = :analyticsreactionvideoid',
            $conditions
        );
        $this->assertSame([
            'analyticsreactionvt0' => 42,
            'analyticsreactionlearner0' => 7,
            'analyticsreactionvideoid' => 'provider-video-123',
        ], $params);

        [$minimalconditions, $minimalparams] = report_analytics_query::analytics_reaction_condition(
            'videolearningtoolid = :analyticsreactionvt0',
            ['analyticsreactionvt0' => 42],
            ''
        );
        $this->assertSame(
            "(videolearningtoolid = :analyticsreactionvt0) AND isdeleted = 0 " .
                "AND (notetype = '' OR notetype IS NULL)",
            $minimalconditions
        );
        $this->assertSame(['analyticsreactionvt0' => 42], $minimalparams);
    }

    /**
     * Bookmark Analytics filtering preserves scope, event type and optional provider selection.
     */
    public function test_analytics_bookmark_condition_preserves_scope_and_provider_filter(): void {
        [$conditions, $params] = report_analytics_query::analytics_bookmark_condition(
            'videolearningtoolid = :analyticsbookmarkvt0 AND userid = :analyticsbookmarklearner0',
            ['analyticsbookmarkvt0' => 42, 'analyticsbookmarklearner0' => 7],
            'provider-video-123'
        );

        $this->assertSame(
            "(videolearningtoolid = :analyticsbookmarkvt0 AND userid = :analyticsbookmarklearner0)" .
                " AND isdeleted = 0 AND notetype = 'bookmark'" .
                ' AND videoid = :analyticsbookmarkvideoid',
            $conditions
        );
        $this->assertSame([
            'analyticsbookmarkvt0' => 42,
            'analyticsbookmarklearner0' => 7,
            'analyticsbookmarkvideoid' => 'provider-video-123',
        ], $params);

        [$minimalconditions, $minimalparams] = report_analytics_query::analytics_bookmark_condition(
            'videolearningtoolid = :analyticsbookmarkvt0',
            ['analyticsbookmarkvt0' => 42],
            ''
        );
        $this->assertSame(
            "(videolearningtoolid = :analyticsbookmarkvt0) AND isdeleted = 0 AND notetype = 'bookmark'",
            $minimalconditions
        );
        $this->assertSame(['analyticsbookmarkvt0' => 42], $minimalparams);
    }

    /**
     * Integrity Analytics filtering preserves scope and optional provider selection.
     */
    public function test_analytics_integrity_condition_preserves_scope_and_provider_filter(): void {
        [$conditions, $params] = report_analytics_query::analytics_integrity_condition(
            'videolearningtoolid = :analyticsintegrityvt0 AND userid = :analyticsintegritylearner0',
            ['analyticsintegrityvt0' => 42, 'analyticsintegritylearner0' => 7],
            'provider-video-123'
        );

        $this->assertSame(
            '(videolearningtoolid = :analyticsintegrityvt0 AND userid = :analyticsintegritylearner0)' .
                ' AND videoid = :analyticsintegrityvideoid',
            $conditions
        );
        $this->assertSame([
            'analyticsintegrityvt0' => 42,
            'analyticsintegritylearner0' => 7,
            'analyticsintegrityvideoid' => 'provider-video-123',
        ], $params);

        [$minimalconditions, $minimalparams] = report_analytics_query::analytics_integrity_condition(
            'videolearningtoolid = :analyticsintegrityvt0',
            ['analyticsintegrityvt0' => 42],
            ''
        );
        $this->assertSame('videolearningtoolid = :analyticsintegrityvt0', $minimalconditions);
        $this->assertSame(['analyticsintegrityvt0' => 42], $minimalparams);
    }

    /**
     * State Analytics provider filtering applies to the complete multi-activity scope.
     */
    public function test_analytics_state_condition_preserves_scope_and_provider_filter(): void {
        [$conditions, $params] = report_analytics_query::analytics_state_condition(
            '(videolearningtoolid = :analyticsstatevt0) OR (videolearningtoolid = :analyticsstatevt1)',
            ['analyticsstatevt0' => 42, 'analyticsstatevt1' => 43],
            'provider-video-123'
        );

        $this->assertSame(
            '((videolearningtoolid = :analyticsstatevt0) OR (videolearningtoolid = :analyticsstatevt1))' .
                ' AND videoid = :analyticsstatevideoid',
            $conditions
        );
        $this->assertSame([
            'analyticsstatevt0' => 42,
            'analyticsstatevt1' => 43,
            'analyticsstatevideoid' => 'provider-video-123',
        ], $params);

        [$minimalconditions, $minimalparams] = report_analytics_query::analytics_state_condition(
            'videolearningtoolid = :analyticsstatevt0',
            ['analyticsstatevt0' => 42],
            ''
        );
        $this->assertSame('videolearningtoolid = :analyticsstatevt0', $minimalconditions);
        $this->assertSame(['analyticsstatevt0' => 42], $minimalparams);
    }

    /**
     * Segment Analytics filtering preserves validated rows, scope and optional provider selection.
     */
    public function test_analytics_segment_condition_preserves_scope_and_provider_filter(): void {
        [$conditions, $params] = report_analytics_query::analytics_segment_condition(
            'videolearningtoolid = :analyticssegmentvt0 AND userid = :analyticssegmentlearner0',
            ['analyticssegmentvt0' => 42, 'analyticssegmentlearner0' => 7],
            'provider-video-123'
        );

        $this->assertSame(
            '(videolearningtoolid = :analyticssegmentvt0 AND userid = :analyticssegmentlearner0)' .
                ' AND servervalidated = 1 AND videoid = :analyticssegmentvideoid',
            $conditions
        );
        $this->assertSame([
            'analyticssegmentvt0' => 42,
            'analyticssegmentlearner0' => 7,
            'analyticssegmentvideoid' => 'provider-video-123',
        ], $params);

        [$minimalconditions, $minimalparams] = report_analytics_query::analytics_segment_condition(
            'videolearningtoolid = :analyticssegmentvt0',
            ['analyticssegmentvt0' => 42],
            ''
        );
        $this->assertSame(
            '(videolearningtoolid = :analyticssegmentvt0) AND servervalidated = 1',
            $minimalconditions
        );
        $this->assertSame(['analyticssegmentvt0' => 42], $minimalparams);
    }

    /**
     * Standard reaction-event filters preserve learner scope and optional bounds.
     */
    public function test_reaction_event_condition_preserves_filters_and_scope(): void {
        [$conditions, $params] = report_event_query::reaction_event_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7,
            3,
            12.5,
            90.0
        );

        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND (notetype = '' OR notetype IS NULL)" .
                ' AND userid IN (:learnerone, :learnertwo)' .
                ' AND userid = :uid AND reactionid = :rid' .
                ' AND videotime >= :timefrom AND videotime <= :timeto',
            $conditions
        );
        $this->assertSame([
            'vtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'uid' => 7,
            'rid' => 3,
            'timefrom' => 12.5,
            'timeto' => 90.0,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::reaction_event_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0,
            0,
            null,
            null
        );
        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND (notetype = '' OR notetype IS NULL)" .
                ' AND userid = :learner',
            $minimalconditions
        );
        $this->assertSame(['vtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * Bookmark-event filters preserve learner scope and optional bounds.
     */
    public function test_bookmark_event_condition_preserves_filters_and_scope(): void {
        [$conditions, $params] = report_event_query::bookmark_event_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7,
            12.5,
            90.0
        );

        $this->assertSame(
            "videolearningtoolid = :bookmarkvtid AND isdeleted = 0 AND notetype = 'bookmark'" .
                ' AND userid IN (:learnerone, :learnertwo)' .
                ' AND userid = :bookmarkuserid' .
                ' AND videotime >= :bookmarktimefrom AND videotime <= :bookmarktimeto',
            $conditions
        );
        $this->assertSame([
            'bookmarkvtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'bookmarkuserid' => 7,
            'bookmarktimefrom' => 12.5,
            'bookmarktimeto' => 90.0,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::bookmark_event_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0,
            null,
            null
        );
        $this->assertSame(
            "videolearningtoolid = :bookmarkvtid AND isdeleted = 0 AND notetype = 'bookmark' AND userid = :learner",
            $minimalconditions
        );
        $this->assertSame(['bookmarkvtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * Integrity-event filters preserve learner scope and optional bounds.
     */
    public function test_integrity_event_condition_preserves_filters_and_scope(): void {
        [$conditions, $params] = report_event_query::integrity_event_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7,
            12.5,
            90.0
        );

        $this->assertSame(
            'videolearningtoolid = :integrityvtid AND userid IN (:learnerone, :learnertwo)' .
                ' AND userid = :integrityuserid' .
                ' AND videotime >= :integritytimefrom AND videotime <= :integritytimeto',
            $conditions
        );
        $this->assertSame([
            'integrityvtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'integrityuserid' => 7,
            'integritytimefrom' => 12.5,
            'integritytimeto' => 90.0,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::integrity_event_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0,
            null,
            null
        );
        $this->assertSame(
            'videolearningtoolid = :integrityvtid AND userid = :learner',
            $minimalconditions
        );
        $this->assertSame(['integrityvtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * Note-user discovery preserves learner scope and optional user filtering.
     */
    public function test_note_user_condition_preserves_scope_and_optional_user(): void {
        [$conditions, $params] = report_event_query::note_user_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7
        );

        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND notetype = 'note'" .
                ' AND userid IN (:learnerone, :learnertwo) AND userid = :uid',
            $conditions
        );
        $this->assertSame([
            'vtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'uid' => 7,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::note_user_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0
        );
        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND notetype = 'note' AND userid = :learner",
            $minimalconditions
        );
        $this->assertSame(['vtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * Personal-note event filters preserve scope, learner filtering and creation-time bounds.
     */
    public function test_note_event_condition_preserves_scope_user_and_creation_bounds(): void {
        [$conditions, $params] = report_event_query::note_event_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7,
            100,
            200
        );

        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND notetype = 'note'" .
                ' AND userid IN (:learnerone, :learnertwo) AND userid = :uid' .
                ' AND timecreated >= :notecreatedfrom AND timecreated <= :notecreatedto',
            $conditions
        );
        $this->assertSame([
            'vtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'uid' => 7,
            'notecreatedfrom' => 100,
            'notecreatedto' => 200,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::note_event_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0,
            0,
            0
        );
        $this->assertSame(
            "videolearningtoolid = :vtid AND isdeleted = 0 AND notetype = 'note' AND userid = :learner",
            $minimalconditions
        );
        $this->assertSame(['vtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * State-row filters preserve learner scope and optional user filtering.
     */
    public function test_state_condition_preserves_scope_and_optional_user(): void {
        [$conditions, $params] = report_event_query::state_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8],
            7
        );

        $this->assertSame(
            'videolearningtoolid = :svtid AND userid IN (:learnerone, :learnertwo) AND userid = :suid',
            $conditions
        );
        $this->assertSame([
            'svtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
            'suid' => 7,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::state_condition(
            42,
            'userid = :learner',
            ['learner' => 7],
            0
        );
        $this->assertSame('videolearningtoolid = :svtid AND userid = :learner', $minimalconditions);
        $this->assertSame(['svtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * Segment-user discovery preserves the canonical learner scope and parameter names.
     */
    public function test_segment_user_condition_preserves_scope(): void {
        [$conditions, $params] = report_event_query::segment_user_condition(
            42,
            'userid IN (:learnerone, :learnertwo)',
            ['learnerone' => 7, 'learnertwo' => 8]
        );

        $this->assertSame(
            'videolearningtoolid = :vtid AND userid IN (:learnerone, :learnertwo)',
            $conditions
        );
        $this->assertSame([
            'vtid' => 42,
            'learnerone' => 7,
            'learnertwo' => 8,
        ], $params);

        [$minimalconditions, $minimalparams] = report_event_query::segment_user_condition(
            42,
            'userid = :learner',
            ['learner' => 7]
        );
        $this->assertSame('videolearningtoolid = :vtid AND userid = :learner', $minimalconditions);
        $this->assertSame(['vtid' => 42, 'learner' => 7], $minimalparams);
    }

    /**
     * User options preserve source-group priority, deduplicate ids and omit missing users.
     */
    public function test_user_options_preserve_source_priority_and_privacy(): void {
        $this->resetAfterTest();
        $first = $this->getDataGenerator()->create_user([
            'firstname' => 'First',
            'lastname' => 'Learner',
            'email' => 'first@example.invalid',
        ]);
        $second = $this->getDataGenerator()->create_user([
            'firstname' => 'Second',
            'lastname' => 'Learner',
            'email' => 'second@example.invalid',
        ]);
        $usermap = [
            (int)$first->id => $first,
            (int)$second->id => $second,
        ];

        $options = report_support::user_options(
            [[(int)$second->id, 999], [(int)$first->id, (int)$second->id]],
            $usermap,
            false
        );

        $this->assertSame([0, (int)$second->id, (int)$first->id], array_keys($options));
        $this->assertStringContainsString('Second', $options[(int)$second->id]);
        $this->assertStringNotContainsString('second@example.invalid', $options[(int)$second->id]);
        $this->assertArrayNotHasKey(999, $options);
    }

    /**
     * Reaction clustering preserves per-type windows, unique-student counts and report sorting.
     */
    public function test_cluster_reaction_events_preserves_report_semantics(): void {
        $reactionone = (object)['id' => 1, 'label' => 'Like'];
        $reactiontwo = (object)['id' => 2, 'label' => 'Question'];
        $events = [
            (object)['reactionid' => 2, 'reactionlabel' => 'Question', 'userid' => 10, 'videotime' => 5.0],
            (object)['reactionid' => 1, 'reactionlabel' => 'Like', 'userid' => 10, 'videotime' => 10.0],
            (object)['reactionid' => 1, 'reactionlabel' => 'Like', 'userid' => 11, 'videotime' => 15.0],
            (object)['reactionid' => 2, 'reactionlabel' => 'Question', 'userid' => 11, 'videotime' => 20.0],
        ];
        $limitreached = false;

        $clusters = report_support::cluster_reaction_events(
            $events,
            10,
            'type',
            [1 => $reactionone, 2 => $reactiontwo],
            'reaction',
            context_system::instance(),
            $limitreached
        );

        $this->assertFalse($limitreached);
        $this->assertCount(3, $clusters);
        $this->assertSame('Like', $clusters[0]['reactionlabel']);
        $this->assertSame(2, $clusters[0]['count']);
        $this->assertSame(2, $clusters[0]['students']);
        $this->assertSame(10.0, $clusters[0]['first']);
        $this->assertSame(15.0, $clusters[0]['last']);
        $this->assertSame(12.5, $clusters[0]['timestamp']);
        $this->assertSame($reactionone, $clusters[0]['reaction']);
        $this->assertSame(['Question', 'Question'], array_column(array_slice($clusters, 1), 'reactionlabel'));

        $clickclusters = report_support::cluster_reaction_events(
            $events,
            10,
            'type',
            [1 => $reactionone, 2 => $reactiontwo],
            'clicks',
            context_system::instance(),
            $limitreached
        );
        $this->assertSame([2, 1, 1], array_column($clickclusters, 'count'));

        $timeclusters = report_support::cluster_reaction_events(
            $events,
            10,
            'type',
            [1 => $reactionone, 2 => $reactiontwo],
            'time',
            context_system::instance(),
            $limitreached
        );
        $this->assertSame([5.0, 12.5, 20.0], array_column($timeclusters, 'timestamp'));
    }
}
