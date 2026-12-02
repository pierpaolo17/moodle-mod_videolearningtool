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

use advanced_testcase;
use mod_videolearningtool\local\analytics;
use mod_videolearningtool\local\course_analytics;
use mod_videolearningtool\local\course_analytics_loader;
use mod_videolearningtool\local\learner_scope;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * PHPUnit coverage for privacy-safe course dashboard calculations.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(course_analytics::class)]
#[CoversClass(course_analytics_loader::class)]
#[CoversClass(learner_scope::class)]
final class course_analytics_test extends advanced_testcase {
    /**
     * The dashboard loader keeps the requested activity and its empty aggregate shape.
     */
    public function test_course_rows_keep_activity_filter_and_empty_aggregates(): void {
        global $USER;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $first = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $second = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $viewerid = (int)$USER->id;

        $rows = course_analytics::get_course_rows($course, $viewerid, 2, (int)$second->id);

        $this->assertCount(1, $rows);
        $this->assertArrayNotHasKey((int)$first->id, $rows);
        $this->assertArrayHasKey((int)$second->id, $rows);
        $this->assertSame(0, $rows[$second->id]->summary['started']['eventcount']);
        $this->assertSame(0, $rows[$second->id]->reactions['eventcount']);
    }

    /**
     * Median supports odd, even and empty datasets.
     */
    public function test_median_handles_common_dataset_shapes(): void {
        $this->assertSame(30.0, course_analytics::median([10, 50, 30]));
        $this->assertSame(25.0, course_analytics::median([10, 20, 30, 40]));
        $this->assertNull(course_analytics::median([]));
    }

    /**
     * Course summaries expose mean, median, completion and the main visible drop.
     */
    public function test_state_summary_reuses_timeline_analytics(): void {
        $states = [
            $this->state(1, 100, true, '[[0,40]]', 40),
            $this->state(2, 100, true, '[[0,40]]', 40),
            $this->state(3, 50, false, '[[0,20]]', 40),
            $this->state(4, 50, false, '[[0,20]]', 40),
            $this->state(5, 25, false, '[[0,10]]', 40),
        ];

        $summary = course_analytics::summarise_states($states, 40, 2);

        $this->assertFalse($summary['datasetsuppressed']);
        $this->assertSame(5, $summary['started']['eventcount']);
        $this->assertSame(65.0, $summary['averagepercent']);
        $this->assertSame(50.0, $summary['medianpercent']);
        $this->assertSame(2, $summary['completions']['eventcount']);
        $this->assertSame(3, $summary['noncompleted']['eventcount']);
        $this->assertSame(20.0, $summary['maindrop']['timestamp']);
        $this->assertSame(40.0, $summary['maindrop']['percentagepoints']);
    }

    /**
     * The last state for each learner replaces earlier snapshots; invalid users do not count.
     */
    public function test_state_summary_uses_last_valid_state_per_learner(): void {
        $states = [
            $this->state(1, 100, true, '[[0,40]]', 40),
            $this->state(0, 100, true, '[[0,40]]', 40),
            $this->state(1, 25, false, '[[0,10]]', 40),
            $this->state(2, 50, true, '[[0,20]]', 40),
        ];

        $summary = course_analytics::summarise_states($states, 40, analytics::EXACT_REPORT_MIN_USERS);

        $this->assertSame(2, $summary['started']['eventcount']);
        $this->assertSame(37.5, $summary['averagepercent']);
        $this->assertSame(37.5, $summary['medianpercent']);
        $this->assertSame(1, $summary['completions']['eventcount']);
    }

    /**
     * A suppressed positive timeline bin hides the retention denominator and main drop.
     */
    public function test_state_summary_hides_drop_when_retention_denominator_is_suppressed(): void {
        $states = [
            $this->state(1, 100, true, '[[0,40]]', 40),
            $this->state(2, 75, true, '[[0,30]]', 40),
            $this->state(3, 50, false, '[[0,20]]', 40),
            $this->state(4, 50, false, '[[0,20]]', 40),
            $this->state(5, 25, false, '[[0,10]]', 40),
        ];

        $summary = course_analytics::summarise_states($states, 40, 2);

        $this->assertFalse($summary['datasetsuppressed']);
        $this->assertNull($summary['maindrop']);
    }

    /**
     * A small activity population does not expose exact dashboard values.
     */
    public function test_state_summary_masks_small_activity_population(): void {
        $states = [
            $this->state(1, 100, true, '[[0,40]]', 40),
            $this->state(2, 50, false, '[[0,20]]', 40),
        ];

        $summary = course_analytics::summarise_states($states, 40, 5);

        $this->assertTrue($summary['datasetsuppressed']);
        $this->assertTrue($summary['started']['suppressed']);
        $this->assertNull($summary['started']['eventcount']);
        $this->assertNull($summary['averagepercent']);
        $this->assertNull($summary['medianpercent']);
        $this->assertTrue($summary['completions']['suppressed']);
        $this->assertTrue($summary['noncompleted']['suppressed']);
        $this->assertNull($summary['maindrop']);
    }

    /**
     * Completion subgroups remain masked even when the total population is visible.
     */
    public function test_state_summary_masks_small_completion_subgroups(): void {
        $states = [
            $this->state(1, 100, true, '[[0,40]]', 40),
            $this->state(2, 75, false, '[[0,30]]', 40),
            $this->state(3, 50, false, '[[0,20]]', 40),
            $this->state(4, 50, false, '[[0,20]]', 40),
            $this->state(5, 25, false, '[[0,10]]', 40),
        ];

        $summary = course_analytics::summarise_states($states, 40, 5);

        $this->assertFalse($summary['datasetsuppressed']);
        $this->assertSame(5, $summary['started']['eventcount']);
        $this->assertSame(60.0, $summary['averagepercent']);
        $this->assertTrue($summary['completions']['suppressed']);
        $this->assertTrue($summary['noncompleted']['suppressed']);
    }

    /**
     * Suppressed timeline bins are excluded from main-drop calculations.
     */
    public function test_largest_drop_ignores_suppressed_bins(): void {
        $drop = course_analytics::largest_adjacent_drop([
            ['start' => 0.0, 'retention' => 100.0, 'suppressed' => false],
            ['start' => 10.0, 'retention' => null, 'suppressed' => true],
            ['start' => 20.0, 'retention' => 60.0, 'suppressed' => false],
            ['start' => 30.0, 'retention' => 20.0, 'suppressed' => false],
        ]);

        $this->assertSame(30.0, $drop['timestamp']);
        $this->assertSame(40.0, $drop['percentagepoints']);
    }

    /**
     * Period summaries ignore historical playback even when the learner is recently active.
     */
    public function test_period_summary_uses_only_segments_created_inside_period(): void {
        $now = 2000000000;
        $start = $now - (7 * DAYSECS);
        $segments = [
            (object)[
                'id' => 1,
                'userid' => 11,
                'videotimestart' => 0.0,
                'videotimeend' => 80.0,
                'servervalidated' => 1,
                'timecreated' => $start - 10,
            ],
            (object)[
                'id' => 2,
                'userid' => 11,
                'videotimestart' => 0.0,
                'videotimeend' => 5.0,
                'servervalidated' => 1,
                'timecreated' => $start + 10,
            ],
            (object)[
                'id' => 3,
                'userid' => 12,
                'videotimestart' => 0.0,
                'videotimeend' => 70.0,
                'servervalidated' => 1,
                'timecreated' => $start - 20,
            ],
            (object)[
                'id' => 4,
                'userid' => 12,
                'videotimestart' => 10.0,
                'videotimeend' => 15.0,
                'servervalidated' => 1,
                'timecreated' => $start + 20,
            ],
        ];

        $summary = course_analytics::summarise_period_segments(
            $segments,
            [11 => true, 12 => false],
            100.0,
            2,
            $start,
            $now
        );

        $this->assertSame(2, $summary['started']['eventcount']);
        $this->assertSame(5.0, $summary['averagepercent']);
        $this->assertSame(5.0, $summary['medianpercent']);
        $this->assertTrue($summary['completions']['suppressed']);
        $this->assertNull($summary['completions']['eventcount']);
        $this->assertTrue($summary['noncompleted']['suppressed']);
        $this->assertNull($summary['noncompleted']['eventcount']);
    }

    /**
     * Period endpoints are inclusive while unvalidated, out-of-period and invalid-user rows are ignored.
     */
    public function test_period_summary_keeps_both_boundaries_and_ignores_invalid_rows(): void {
        $segments = [
            (object)[
                'userid' => 11,
                'servervalidated' => 1,
                'timecreated' => 99,
                'videotimestart' => 0.0,
                'videotimeend' => 100.0,
            ],
            (object)[
                'userid' => 11,
                'servervalidated' => 1,
                'timecreated' => 100,
                'videotimestart' => 0.0,
                'videotimeend' => 20.0,
            ],
            (object)[
                'userid' => 0,
                'servervalidated' => 1,
                'timecreated' => 150,
                'videotimestart' => 0.0,
                'videotimeend' => 100.0,
            ],
            (object)[
                'userid' => 12,
                'servervalidated' => 0,
                'timecreated' => 150,
                'videotimestart' => 0.0,
                'videotimeend' => 100.0,
            ],
            (object)[
                'userid' => 12,
                'servervalidated' => 1,
                'timecreated' => 200,
                'videotimestart' => 20.0,
                'videotimeend' => 50.0,
            ],
            (object)[
                'userid' => 12,
                'servervalidated' => 1,
                'timecreated' => 201,
                'videotimestart' => 0.0,
                'videotimeend' => 100.0,
            ],
        ];

        $summary = course_analytics::summarise_period_segments(
            $segments,
            [11 => true, 12 => false],
            100.0,
            2,
            100,
            200
        );

        $this->assertSame(2, $summary['started']['eventcount']);
        $this->assertSame(25.0, $summary['averagepercent']);
        $this->assertSame(25.0, $summary['medianpercent']);
        $this->assertTrue($summary['completions']['suppressed']);
    }

    /**
     * Period loading is anchored to validated segment creation time, not state modification time.
     */
    public function test_period_loader_uses_segment_creation_time(): void {
        $source = file_get_contents(__DIR__ . '/../classes/local/course_analytics_loader.php');
        $this->assertIsString($source);
        $this->assertStringContainsString('AND seg.servervalidated = 1', $source);
        $this->assertStringContainsString('seg.timecreated >= :segmenttimestart', $source);
        $this->assertStringContainsString('seg.timecreated <= :segmenttimeend', $source);
        $this->assertStringNotContainsString('timemodified >= :statetimestart', $source);
    }

    /**
     * Explicit participation remains available to a learner who also has report access.
     */
    public function test_participation_scope_is_independent_from_report_access(): void {
        global $DB;

        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $user = $generator->create_user();
        $studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        $teacherroleid = $DB->get_field('role', 'id', ['shortname' => 'teacher'], MUST_EXIST);
        $generator->enrol_user($user->id, $course->id, $studentroleid);
        role_assign($teacherroleid, $user->id, \context_course::instance($course->id)->id);
        $forum = $generator->create_module('forum', [
            'course' => $course->id,
            'type' => 'general',
        ]);
        $cm = get_coursemodule_from_id('forum', $forum->cmid, 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);

        $this->assertTrue(has_capability('mod/videolearningtool:viewreport', $context, $user->id));
        $this->assertTrue(has_capability('mod/videolearningtool:participate', $context, $user->id, false));
        $this->assertTrue(learner_scope::user_is_visible(
            $context,
            $cm,
            $course,
            $user->id,
            $user->id
        ));

        $teacher = $generator->create_user();
        $generator->enrol_user($teacher->id, $course->id, $teacherroleid);
        $this->assertFalse(has_capability('mod/videolearningtool:participate', $context, $teacher->id, false));
    }

    /**
     * Course Analytics delegates participant SQL to the canonical learner scope helper.
     */
    public function test_course_analytics_reuses_canonical_learner_scope_sql(): void {
        $source = file_get_contents(__DIR__ . '/../classes/local/course_analytics_loader.php');
        $this->assertIsString($source);
        $this->assertStringContainsString('learner_scope::sql_for_group_ids(', $source);
        $this->assertStringContainsString("'course' . (int)\$instance->id", $source);
        $this->assertStringNotContainsString('private static function learner_scope_sql', $source);
        $this->assertStringNotContainsString('get_enrolled_sql(', $source);
    }

    /**
     * The exact report threshold exposes a one-learner current-state summary.
     */
    public function test_exact_report_threshold_exposes_single_learner_state_summary(): void {
        $summary = course_analytics::summarise_states(
            [$this->state(1, 50, true, '[[0,20]]', 40)],
            40,
            analytics::EXACT_REPORT_MIN_USERS
        );

        $this->assertFalse($summary['datasetsuppressed']);
        $this->assertFalse($summary['started']['suppressed']);
        $this->assertSame(1, $summary['started']['eventcount']);
        $this->assertSame(50.0, $summary['averagepercent']);
        $this->assertSame(50.0, $summary['medianpercent']);
        $this->assertFalse($summary['completions']['suppressed']);
        $this->assertSame(1, $summary['completions']['eventcount']);
        $this->assertFalse($summary['noncompleted']['suppressed']);
        $this->assertSame(0, $summary['noncompleted']['eventcount']);
    }

    /**
     * The exact report threshold exposes a one-learner period summary.
     */
    public function test_exact_report_threshold_exposes_single_learner_period_summary(): void {
        $summary = course_analytics::summarise_period_segments(
            [(object)[
                'id' => 1,
                'userid' => 11,
                'videotimestart' => 0.0,
                'videotimeend' => 10.0,
                'servervalidated' => 1,
                'timecreated' => 100,
            ]],
            [11 => false],
            100.0,
            analytics::EXACT_REPORT_MIN_USERS,
            1,
            200
        );

        $this->assertFalse($summary['datasetsuppressed']);
        $this->assertFalse($summary['started']['suppressed']);
        $this->assertSame(1, $summary['started']['eventcount']);
        $this->assertSame(10.0, $summary['averagepercent']);
        $this->assertSame(10.0, $summary['medianpercent']);
        $this->assertFalse($summary['noncompleted']['suppressed']);
        $this->assertSame(1, $summary['noncompleted']['eventcount']);
    }

    /**
     * Course counts are rendered through the shared privacy-aware helper.
     */
    public function test_course_report_controller_uses_privacy_aware_counts(): void {
        $source = file_get_contents(__DIR__ . '/../reports_course.php');
        $this->assertIsString($source);
        $this->assertStringContainsString("require_capability('mod/videolearningtool:viewcoursereport'", $source);
        $this->assertStringContainsString('function videolearningtool_course_report_percentage_bar_cell(', $source);
        $this->assertStringContainsString('report_support::dashboard_count_cell(', $source);
        $this->assertStringContainsString("\$instance->summary['minusers']", $source);
    }

    /**
     * Creates one aggregate state fixture.
     *
     * @param int $userid User id.
     * @param float $percent Completion percentage.
     * @param bool $completed Completion state.
     * @param string $intervaljson Encoded watched intervals.
     * @param float $duration Video duration.
     * @return \stdClass State fixture.
     */
    private function state(
        int $userid,
        float $percent,
        bool $completed,
        string $intervaljson,
        float $duration
    ): \stdClass {
        return (object)[
            'userid' => $userid,
            'completionpercent' => $percent,
            'iscompleted' => $completed ? 1 : 0,
            'intervaljson' => $intervaljson,
            'durationseconds' => $duration,
        ];
    }
}
