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
use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * Gradebook restore and duplicate-item regression tests.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
final class gradebook_restore_contract_test extends advanced_testcase {
    /**
     * Module-specific restore must leave grade-item creation to Moodle core.
     */
    public function test_restore_step_does_not_create_grade_item_before_core_grade_restore(): void {
        global $CFG;

        $source = file_get_contents(
            $CFG->dirroot . '/mod/videolearningtool/backup/moodle2/restore_videolearningtool_stepslib.php'
        );
        $this->assertIsString($source);
        $this->assertStringNotContainsString('videolearningtool_grade_item_update(', $source);
        $this->assertStringContainsString('restore_activity_grades_structure_step', $source);
    }

    /**
     * Duplicate canonical items are collapsed without discarding a non-conflicting user grade.
     */
    public function test_gradebook_repair_keeps_one_item_and_moves_user_grades(): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);
        require_once($CFG->dirroot . '/mod/videolearningtool/db/repairlib.php');

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_user();
        $videolearningtool = $this->getDataGenerator()->create_module('videolearningtool', [
            'course' => (int)$course->id,
            'name' => 'Duplicate grade item repair',
            'grade' => 100,
            'gradepass' => 50,
        ]);
        $videolearningtoolid = (int)$videolearningtool->id;
        $now = time();
        $original = $DB->get_record('grade_items', [
            'courseid' => (int)$course->id,
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
            'iteminstance' => $videolearningtoolid,
            'itemnumber' => 0,
        ], '*', MUST_EXIST);
        $originalid = (int)$original->id;
        $DB->insert_record('grade_grades', (object)[
            'itemid' => $originalid,
            'userid' => (int)$student->id,
            'rawgrade' => 80,
            'rawgrademax' => 100,
            'rawgrademin' => 0,
            'finalgrade' => 80,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);

        $duplicate = clone $original;
        unset($duplicate->id);
        $duplicateid = (int)$DB->insert_record('grade_items', $duplicate);
        $this->assertGreaterThan((int)$original->id, $duplicateid);

        videolearningtool_repair_preproduction_gradebook_rows();

        $items = $DB->get_records('grade_items', [
            'courseid' => (int)$course->id,
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
            'iteminstance' => $videolearningtoolid,
            'itemnumber' => 0,
        ]);
        $this->assertCount(1, $items);
        $kept = reset($items);
        $this->assertSame($duplicateid, (int)$kept->id);

        $grades = $DB->get_records('grade_grades', ['itemid' => $duplicateid]);
        $this->assertCount(1, $grades);
        $grade = reset($grades);
        $this->assertSame((int)$student->id, (int)$grade->userid);
        $this->assertEquals(80.0, (float)$grade->rawgrade);
        $this->assertFalse($DB->record_exists('grade_grades', ['itemid' => $originalid]));
    }

    /**
     * Gradebook repair must remove an item whose activity has no course module.
     */
    public function test_gradebook_repair_removes_missing_course_module_context(): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);
        require_once($CFG->dirroot . '/mod/videolearningtool/db/repairlib.php');

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_user();
        $videolearningtoolid = (int)$DB->insert_record('videolearningtool', (object)[
            'course' => (int)$course->id,
            'name' => 'Missing course module',
            'grade' => 100,
            'gradepass' => 50,
        ]);
        $now = time();
        $gradeitemid = (int)$DB->insert_record('grade_items', (object)[
            'courseid' => (int)$course->id,
            'itemname' => 'Missing course module',
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
            'iteminstance' => $videolearningtoolid,
            'itemnumber' => 0,
            'grademax' => 100,
            'grademin' => 0,
            'gradepass' => 50,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
        $DB->insert_record('grade_grades', (object)[
            'itemid' => $gradeitemid,
            'userid' => (int)$student->id,
            'rawgrade' => 75,
            'rawgrademax' => 100,
            'rawgrademin' => 0,
            'finalgrade' => 75,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);

        videolearningtool_repair_preproduction_gradebook_rows();

        $this->assertFalse($DB->record_exists('grade_items', ['id' => $gradeitemid]));
        $this->assertFalse($DB->record_exists('grade_grades', ['itemid' => $gradeitemid]));
        $this->assertTrue($DB->record_exists('videolearningtool', ['id' => $videolearningtoolid]));
    }

    /**
     * The custom uninstall hook must clear grades before core removes contexts.
     */
    public function test_uninstall_hook_cleans_valid_and_orphan_grade_items_first(): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);
        require_once($CFG->dirroot . '/mod/videolearningtool/db/uninstall.php');

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_user();
        $videolearningtool = $this->getDataGenerator()->create_module('videolearningtool', [
            'course' => (int)$course->id,
            'name' => 'Uninstall grade cleanup',
            'grade' => 100,
        ]);
        $validitem = $DB->get_record('grade_items', [
            'courseid' => (int)$course->id,
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
            'iteminstance' => (int)$videolearningtool->id,
            'itemnumber' => 0,
        ], '*', MUST_EXIST);
        $now = time();
        $DB->insert_record('grade_grades', (object)[
            'itemid' => (int)$validitem->id,
            'userid' => (int)$student->id,
            'rawgrade' => 90,
            'rawgrademax' => 100,
            'rawgrademin' => 0,
            'finalgrade' => 90,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
        $orphanitemid = (int)$DB->insert_record('grade_items', (object)[
            'courseid' => (int)$course->id,
            'itemname' => 'Orphan uninstall residue',
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
            'iteminstance' => 987654321,
            'itemnumber' => 0,
            'grademax' => 100,
            'grademin' => 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
        $DB->insert_record('grade_grades', (object)[
            'itemid' => $orphanitemid,
            'userid' => (int)$student->id,
            'rawgrade' => 60,
            'rawgrademax' => 100,
            'rawgrademin' => 0,
            'finalgrade' => 60,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);

        $this->assertTrue(\xmldb_videolearningtool_uninstall());

        $this->assertFalse($DB->record_exists('grade_items', [
            'itemtype' => 'mod',
            'itemmodule' => 'videolearningtool',
        ]));
        $this->assertFalse($DB->record_exists('grade_grades', ['itemid' => (int)$validitem->id]));
        $this->assertFalse($DB->record_exists('grade_grades', ['itemid' => $orphanitemid]));
        $this->assertTrue($DB->record_exists('videolearningtool', ['id' => (int)$videolearningtool->id]));
        $this->assertTrue($DB->record_exists('course_modules', ['id' => (int)$videolearningtool->cmid]));
        $this->assertTrue($DB->record_exists('modules', ['name' => 'videolearningtool']));
    }

    /**
     * Uninstall clears only its own completion, including the path without grade items.
     */
    public function test_uninstall_hook_scopes_completion_with_and_without_grades(): void {
        global $CFG, $DB;

        $this->resetAfterTest(true);
        $this->setAdminUser();
        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->dirroot . '/mod/videolearningtool/db/uninstall.php');
        set_config('enablecompletion', 1);
        $CFG->enablecompletion = 1;
        $generator = $this->getDataGenerator();
        $student = $generator->create_user();
        $courses = [
            $generator->create_course(['enablecompletion' => 1]),
            $generator->create_course(['enablecompletion' => 1]),
        ];
        $targets = [];
        foreach ($courses as $course) {
            $generator->enrol_user($student->id, $course->id, 'student');
            $target = $generator->create_module('videolearningtool', [
                'course' => $course->id, 'grade' => 100, 'completion' => COMPLETION_TRACKING_MANUAL,
            ]);
            $result = \grade_update(
                'mod/videolearningtool',
                $course->id,
                'mod',
                'videolearningtool',
                $target->id,
                0,
                (object)['userid' => $student->id, 'rawgrade' => 80]
            );
            $this->assertSame(GRADE_UPDATE_OK, $result);
            $targets[] = $target;
        }
        $neighbour = $generator->create_module('forum', [
            'course' => $courses[1]->id, 'completion' => COMPLETION_TRACKING_MANUAL,
        ]);
        $DB->insert_record('course_modules_completion', (object)[
            'coursemoduleid' => $neighbour->cmid, 'userid' => $student->id,
            'completionstate' => COMPLETION_COMPLETE, 'timemodified' => time(),
        ]);
        $other = $DB->get_records('course_modules_completion', ['coursemoduleid' => $neighbour->cmid], 'id');
        $cmids = array_map(static fn($target) => (int)$target->cmid, $targets);
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->assertSame($attempt === 0 ? 2 : 0, $DB->count_records('grade_items', ['itemmodule' => 'videolearningtool']));
            foreach ($targets as $target) {
                $DB->insert_record('course_modules_completion', (object)[
                    'coursemoduleid' => $target->cmid, 'userid' => $student->id,
                    'completionstate' => COMPLETION_COMPLETE, 'timemodified' => time(),
                ]);
            }
            \videolearningtool_uninstall_delete_completion(0);
            $this->assertCount(2, $DB->get_records_list('course_modules_completion', 'coursemoduleid', $cmids, 'id'));
            $this->assertTrue(\xmldb_videolearningtool_uninstall());
            $this->assertSame([], $DB->get_records_list('course_modules_completion', 'coursemoduleid', $cmids, 'id'));
            $this->assertFalse($DB->record_exists('grade_items', ['itemmodule' => 'videolearningtool']));
            $this->assertEquals(
                $other,
                $DB->get_records('course_modules_completion', ['coursemoduleid' => $neighbour->cmid], 'id')
            );
            foreach ($targets as $target) {
                $this->assertTrue($DB->record_exists('videolearningtool', ['id' => $target->id]));
                $this->assertTrue($DB->record_exists('course_modules', ['id' => $target->cmid]));
            }
        }
        $this->assertTrue(\xmldb_videolearningtool_uninstall());
        $this->assertEquals(
            $other,
            $DB->get_records('course_modules_completion', ['coursemoduleid' => $neighbour->cmid], 'id')
        );
    }
}
