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
 * Scheduled GDPR retention cleanup task.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_videolearningtool\task;

use mod_videolearningtool\local\privacy_manager;

/**
 * Scheduled GDPR retention cleanup.
 */
class cleanup_task extends \core\task\scheduled_task {
    /**
     * Returns the task name.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('task:cleanup', 'mod_videolearningtool');
    }

    /**
     * Executes the retention task.
     */
    public function execute(): void {
        try {
            $counts = privacy_manager::delete_expired_records();
        } catch (\Throwable $e) {
            mtrace(get_string('privacy_cleanup_failed', 'mod_videolearningtool', get_class($e)));
            throw $e;
        }

        if (!empty($counts['legacy'])) {
            mtrace(get_string('privacy_cleanup_legacy', 'mod_videolearningtool', $counts['legacy']));
        }
        if (!empty($counts['skipped'])) {
            mtrace(get_string('privacy_cleanup_unlimited', 'mod_videolearningtool'));
            return;
        }

        $message = get_string('privacy_cleanup_deleted', 'mod_videolearningtool', (object) [
            'segments' => $counts['segments'],
            'events' => $counts['events'],
            'integrity' => $counts['integrity'],
            'acknowledgements' => $counts['acknowledgements'],
            'statesrebuilt' => $counts['statesrebuilt'],
            'statesdeleted' => $counts['statesdeleted'],
            'processed' => $counts['processed'],
        ]);
        if (!empty($counts['completionerrors'])) {
            $message .= ' ' . get_string(
                'privacy_cleanup_completionerrors',
                'mod_videolearningtool',
                $counts['completionerrors']
            );
        }
        if (!empty($counts['remaining'])) {
            $message .= ' ' . get_string('privacy_cleanup_remaining', 'mod_videolearningtool');
        }
        mtrace($message);
    }
}
