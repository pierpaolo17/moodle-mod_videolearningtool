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

namespace mod_videolearningtool\event;

/**
 * Fired when a teacher resets a student's Video Learning Tool data for an activity.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class student_progress_reset extends \core\event\base {
    /**
     * Initialise event metadata.
     */
    protected function init(): void {
        $this->data['objecttable'] = 'videolearningtool';
        $this->data['crud']        = 'd';
        $this->data['edulevel']    = self::LEVEL_TEACHING;
    }

    /**
     * Return the event display name.
     *
     * @return string Event name.
     */
    public static function get_name(): string {
        return get_string('event:student_progress_reset', 'mod_videolearningtool');
    }

    /**
     * Return a human-readable event description.
     *
     * @return string Event description.
     */
    public function get_description(): string {
        $segments = (int)($this->other['segments'] ?? 0);
        $states   = (int)($this->other['states'] ?? 0);
        $events = (int)($this->other['events'] ?? 0);
        $integrity = (int)($this->other['integrity'] ?? 0);
        $acknowledgements = (int)($this->other['acknowledgements'] ?? 0);
        return "The user with id '{$this->userid}' reset Video Learning Tool data for user with id " .
            "'{$this->relateduserid}' in the activity with course module id '{$this->contextinstanceid}' " .
            "(deleted {$segments} segments, {$states} state records, {$events} interaction events, " .
            "{$integrity} integrity events and {$acknowledgements} acknowledgement records).";
    }

    /**
     * Validate event data before dispatch.
     */
    protected function validate_data(): void {
        parent::validate_data();
        if (empty($this->relateduserid)) {
            throw new \coding_exception('The relateduserid must be set for student_progress_reset events.');
        }
        foreach (['segments', 'states', 'events', 'integrity', 'acknowledgements'] as $key) {
            if (!isset($this->other[$key])) {
                throw new \coding_exception('The ' . $key . ' count must be set in other.');
            }
        }
    }

    /**
     * Return the URL associated with this event.
     *
     * @return \moodle_url Event URL.
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/mod/videolearningtool/report.php', ['id' => $this->contextinstanceid]);
    }

    /**
     * Return object id mapping information for backup and restore.
     *
     * @return array Mapping information.
     */
    public static function get_objectid_mapping(): array {
        return ['db' => 'videolearningtool', 'restore' => 'videolearningtool'];
    }
}
