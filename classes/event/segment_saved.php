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
 * Fired when a student's viewing segment is saved to the database.
 * Logged on significant validated playback boundaries.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class segment_saved extends \core\event\base {
    /**
     * Initialise event metadata.
     */
    protected function init(): void {
        $this->data['objecttable'] = 'videolearningtool_seg';
        $this->data['crud']        = 'c';
        $this->data['edulevel']    = self::LEVEL_PARTICIPATING;
    }

    /**
     * Return the event display name.
     *
     * @return string Event name.
     */
    public static function get_name(): string {
        return get_string('event:segment_saved', 'mod_videolearningtool');
    }

    /**
     * Return a human-readable event description.
     *
     * @return string Event description.
     */
    public function get_description(): string {
        $origin = empty($this->other['origin']) ? '' : '[' . $this->other['origin'] . '] ';
        if (!empty($this->other['recovered'])) {
            return $origin . get_string('log:queuedsegment', 'mod_videolearningtool', (object)[
                'userid' => $this->userid,
                'start' => $this->other['videotimestart'],
                'end' => $this->other['videotimeend'],
                'reason' => $this->other['endreason'],
                'id' => $this->objectid,
            ]);
        }
        if (in_array($this->other['endreason'], playback_transition::PAUSE_REASONS, true)) {
            $action = playback_transition::action_description($this->other['endreason']);
            return $origin . "{$action} for user '{$this->userid}' in Video Learning Tool module '{$this->contextinstanceid}' "
                . "(start={$this->other['videotimestart']}, end={$this->other['videotimeend']}, "
                . "reason={$this->other['endreason']}, segment validated).";
        }
        return $origin . "The user with id '{$this->userid}' saved a viewing segment " .
               "(start={$this->other['videotimestart']}, end={$this->other['videotimeend']}, " .
               "reason={$this->other['endreason']}) " .
               "in the videolearningtool activity with course module id '{$this->contextinstanceid}'.";
    }

    /**
     * Return the URL associated with this event.
     *
     * @return \moodle_url Event URL.
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/mod/videolearningtool/view.php', ['id' => $this->contextinstanceid]);
    }

    /**
     * Return object id mapping information for backup and restore.
     *
     * @return array Mapping information.
     */
    public static function get_objectid_mapping(): array {
        return ['db' => 'videolearningtool_seg', 'restore' => 'videolearningtool_seg'];
    }
}
