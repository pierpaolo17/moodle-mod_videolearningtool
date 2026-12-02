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

namespace mod_videolearningtool\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use core_external\external_warnings;
use mod_videolearningtool\local\personal_item;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib.php');

/**
 * External function that permanently deletes a personal note owned by the current user.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delete_note extends external_api {
    /**
     * Returns the external function parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
            'noteeventid' => new external_value(PARAM_INT, 'Personal note event ID', VALUE_DEFAULT, 0),
            'reactioneventid' => new external_value(PARAM_INT, 'Legacy personal note event ID', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Permanently deletes a personal note owned by the current user.
     *
     * The method is intentionally separate from delete_reaction so AJAX service
     * names and privacy semantics remain explicit. Only records with
     * notetype='note' can be deleted through this endpoint. Repeated calls for
     * an already deleted note are idempotent and do not duplicate Moodle logs.
     *
     * @param int $cmid Course module id.
     * @param int $noteeventid Note event id.
     * @param int $reactioneventid Legacy note event id.
     * @return array
     */
    public static function execute(int $cmid, int $noteeventid = 0, int $reactioneventid = 0): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), compact('cmid', 'noteeventid', 'reactioneventid'));
        $params['cmid'] = helper::validate_positive_id((int)$params['cmid'], 'cmid');
        $noteeventid = (int)$params['noteeventid'];
        if ($noteeventid <= 0) {
            $noteeventid = (int)$params['reactioneventid'];
        }
        $noteeventid = helper::validate_positive_id($noteeventid, 'noteeventid');
        helper::require_ajax_sesskey();
        $loaded = helper::load_and_validate_participant_context((int)$params['cmid']);
        $videolearningtool = $loaded['videolearningtool'];
        $context = $loaded['context'];

        personal_item::erase($videolearningtool, $context, (int)$USER->id, $noteeventid, 'note');

        $state = $DB->get_record('videolearningtool_state', [
            'videolearningtoolid' => $videolearningtool->id,
            'userid' => (int)$USER->id,
        ]);

        return [
            'deleted' => true,
            'iscompleted' => !empty($state->iscompleted),
            'warnings' => [],
        ];
    }

    /**
     * Returns the external function result structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'deleted' => new external_value(PARAM_BOOL, 'Deleted'),
            'iscompleted' => new external_value(PARAM_BOOL, 'Completion status'),
            'warnings' => new external_warnings(),
        ]);
    }
}
