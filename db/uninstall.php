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

/**
 * Video Learning Tool uninstall hook.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Remove Video Learning Tool grades and native completion before core deletes module contexts.
 *
 * Moodle invokes this hook before mod plugin cleanup removes course_modules,
 * module contexts and the modules registry row. Grade items with one valid
 * activity context therefore use the Grade API, preserving its normal file,
 * history and regrade behaviour. Already malformed rows cannot safely resolve
 * a module context and are removed through the existing DML-only repair helper.
 * Core's full module uninstall bypasses per-activity completion cleanup. Use its
 * completion API for resolvable courses and scoped DML only for orphan modules.
 *
 * @return bool Always true after successful cleanup.
 */
function xmldb_videolearningtool_uninstall(): bool {
    global $CFG, $DB;

    require_once($CFG->libdir . '/gradelib.php');
    require_once(__DIR__ . '/repairlib.php');
    \mod_videolearningtool\local\focus_policy::delete_exception_groups();

    $moduleid = (int)$DB->get_field('modules', 'id', ['name' => 'videolearningtool'], IGNORE_MISSING);
    $gradeitems = $DB->get_records('grade_items', [
        'itemtype' => 'mod',
        'itemmodule' => 'videolearningtool',
    ], 'id ASC');
    if (!$gradeitems) {
        videolearningtool_uninstall_delete_completion($moduleid);
        return true;
    }

    $dbman = $DB->get_manager();
    $hasactivitytable = $dbman->table_exists('videolearningtool');
    $fallbackids = [];
    $fallbackcourses = [];

    foreach ($gradeitems as $gradeitem) {
        if (!videolearningtool_uninstall_has_canonical_grade_context($gradeitem, $hasactivitytable, $moduleid)) {
            $fallbackids[] = (int)$gradeitem->id;
            $fallbackcourses[] = (int)$gradeitem->courseid;
            continue;
        }

        $gradeitemobject = new grade_item($gradeitem, false);
        if (!$gradeitemobject->delete('moduninstall')) {
            $fallbackids[] = (int)$gradeitem->id;
            $fallbackcourses[] = (int)$gradeitem->courseid;
        }
    }

    videolearningtool_repair_preproduction_delete_grade_items($fallbackids);
    foreach (array_unique(array_filter($fallbackcourses)) as $courseid) {
        if ($DB->record_exists('course', ['id' => (int)$courseid])) {
            grade_force_full_regrading((int)$courseid);
        }
    }

    videolearningtool_uninstall_delete_completion($moduleid);
    return true;
}

/**
 * Delete native completion only while its Video Learning Tool course-module ownership is resolvable.
 *
 * @param int $moduleid Registered Video Learning Tool module id, or zero when missing.
 */
function videolearningtool_uninstall_delete_completion(int $moduleid): void {
    global $CFG, $DB;

    if ($moduleid <= 0) {
        return;
    }
    require_once($CFG->libdir . '/completionlib.php');
    $modules = $DB->get_recordset('course_modules', ['module' => $moduleid], 'course, id', 'id, course');
    try {
        foreach ($modules as $cm) {
            $course = $DB->get_record('course', ['id' => $cm->course]);
            if ($course) {
                $completion = new completion_info($course);
                $completion->delete_all_state($cm);
            } else {
                // A missing course cannot initialise completion_info safely.
                $DB->delete_records('course_modules_completion', ['coursemoduleid' => $cm->id]);
            }
        }
    } finally {
        $modules->close();
    }
}

/**
 * Check whether a grade item belongs to exactly one activity context before calling the Grade API.
 *
 * @param stdClass $gradeitem Gradebook item being removed.
 * @param bool $hasactivitytable Whether the Video Learning Tool table still exists.
 * @param int $moduleid Video Learning Tool module id, or zero when missing.
 * @return bool Whether the item has one canonical activity context.
 */
function videolearningtool_uninstall_has_canonical_grade_context(stdClass $gradeitem, bool $hasactivitytable, int $moduleid): bool {
    global $DB;

    $instancecourse = false;
    if ($hasactivitytable) {
        $instancecourse = $DB->get_field(
            'videolearningtool',
            'course',
            ['id' => (int)$gradeitem->iteminstance],
            IGNORE_MISSING
        );
    }

    $coursemodulecount = 0;
    if ($moduleid > 0 && $instancecourse !== false) {
        $coursemodulecount = $DB->count_records('course_modules', [
            'module' => $moduleid,
            'instance' => (int)$gradeitem->iteminstance,
            'course' => (int)$gradeitem->courseid,
        ]);
    }

    return $instancecourse !== false
        && (int)$instancecourse === (int)$gradeitem->courseid
        && $coursemodulecount === 1;
}
