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

namespace mod_videolearningtool\local;

/**
 * Editor and access rules shared by the activity page and embedded files.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 Video Learning Tool contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class teacher_content {
    /**
     * Return Moodle editor options for module-owned media.
     *
     * @param \context $context Editor context.
     * @return array
     */
    public static function options(\context $context): array {
        return ['context' => $context, 'maxfiles' => -1, 'subdirs' => true, 'trusttext' => false];
    }

    /**
     * Transfer submitted draft files and store portable embedded URLs.
     *
     * @param \stdClass $data Submitted module data.
     */
    public static function save_editor(\stdClass $data): void {
        // A hidden Moodle editor can submit just the draft ID. Preserve stored content and files.
        if (!isset($data->teachercontent_editor['text'], $data->teachercontent_editor['format'])) {
            return;
        }
        $context = \videolearningtool_get_module_context_from_data($data, (int)($data->instance ?? 0));
        if (!$context) {
            throw new \coding_exception('Missing module context for teacher content.');
        }
        file_postupdate_standard_editor(
            $data,
            'teachercontent',
            self::options($context),
            $context,
            'mod_videolearningtool',
            'teachercontent',
            0
        );
    }

    /**
     * Resolve visibility for the current user, including direct embedded file requests.
     *
     * @param \stdClass $instance Activity instance.
     * @param \stdClass $course Owning course.
     * @param \cm_info $cm Course module.
     * @return bool
     */
    public static function visible(\stdClass $instance, \stdClass $course, \cm_info $cm): bool {
        global $DB, $USER;
        $mode = (int)($instance->teachervisibility ?? 0);
        if ($mode !== 2) {
            return $mode === 1;
        }
        if (has_capability('moodle/course:manageactivities', \context_module::instance($cm->id))) {
            return true;
        }
        if (isguestuser()) {
            return false;
        }
        $completion = new \completion_info($course);
        if ($completion->is_enabled($cm)) {
            $state = $completion->get_data($cm, false, $USER->id);
            $finished = [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS, COMPLETION_COMPLETE_FAIL];
            return in_array((int)$state->completionstate, $finished, true);
        }
        $duration = (float)$instance->durationseconds;
        $coverage = $DB->get_field('videolearningtool_state', 'uniquecoveredseconds', [
            'videolearningtoolid' => $instance->id,
            'userid' => $USER->id,
        ]);
        return $duration > 0 && (float)$coverage >= $duration;
    }
}
