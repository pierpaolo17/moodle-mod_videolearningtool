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

namespace mod_videolearningtool\local;

/**
 * Short diagnostic labels for one Moodle login and its browser tabs.
 *
 * @package mod_videolearningtool
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class playback_origin {
    /** Register a playback session without storing browser credentials in logs. */
    public static function register(string $playback, string $tab): string {
        global $SESSION, $USER;
        if ($tab === '') {
            return '';
        }
        if (empty($SESSION->videolearningtoolorigin)) {
            $factory = \core\lock\lock_config::get_lock_factory('mod_videolearningtool');
            $lock = $factory->get_lock('origin:' . $USER->id, 3);
            if (!$lock) {
                return '';
            }
            try {
                global $DB;
                $where = ['userid' => $USER->id, 'name' => 'mod_videolearningtool_originsequence'];
                $number = 1 + (int)$DB->get_field('user_preferences', 'value', $where);
                set_user_preference($where['name'], $number, $USER->id);
                $SESSION->videolearningtoolorigin = (object)['number' => $number, 'tabs' => [], 'playbacks' => []];
            } finally {
                $lock->release();
            }
        }
        $origin = $SESSION->videolearningtoolorigin;
        $origin->tabs[$tab] ??= count($origin->tabs) + 1;
        $label = 'S' . $origin->number . ' T' . $origin->tabs[$tab];
        $origin->playbacks[$playback] = $label;
        return $label;
    }

    /** Return the already registered origin of a segment, if known. */
    public static function label(string $playback): string {
        global $SESSION;
        return $SESSION->videolearningtoolorigin->playbacks[$playback] ?? '';
    }
}
