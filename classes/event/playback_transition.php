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
 * Logs playback transitions and heartbeat diagnostics.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videolearningtool contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class playback_transition extends \core\event\base {
    /** Segment reasons representing a pause. */
    public const PAUSE_REASONS = ['pause', 'focuspause', 'randompause'];

    /**
     * Initialise event metadata.
     *
     * @return void
     */
    protected function init(): void {
        $this->data['crud'] = 'u';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }

    /**
     * Return the event name.
     *
     * @return string Localised event name.
     */
    public static function get_name(): string {
        return get_string('event:playback_transition', 'mod_videolearningtool');
    }

    /**
     * Describe the playback action.
     *
     * @param string $action The action code.
     * @return string The action description.
     */
    public static function action_description(string $action): string {
        return match ($action) {
            'focuspause' => 'Automatic pause after loss of focus',
            'randompause' => 'Automatic random attention pause',
            'pause' => 'Playback paused (player pause event)',
            default => 'Playback started or resumed',
        };
    }

    /**
     * Return the event description.
     *
     * @return string Description of the playback transition.
     */
    public function get_description(): string {
        $origin = empty($this->other['origin']) ? '' : '[' . $this->other['origin'] . '] ';
        if ($this->other['action'] === 'heartbeatrejected') {
            return $origin . "Moodle rejected a heartbeat from user '{$this->userid}' in module '{$this->contextinstanceid}' "
                . "(start={$this->other['start']}, end={$this->other['videotime']}, session={$this->other['sessionid']}).";
        }
        if ($this->other['action'] === 'heartbeatdeliveryfailure') {
            $cause = match ($this->other['cause']) {
                'offline' => 'browser reported offline',
                'network' => 'network error reported by browser',
                'timeout' => 'request timed out',
                'http' => 'temporary HTTP or service error',
                default => 'unspecified delivery failure',
            };
            $occurredat = (int)$this->other['occurredat'];
            $format = get_string('strftimedatetimeaccurate', 'langconfig');
            $reportedtime = $occurredat > 0 ? userdate($occurredat, $format) : 'unavailable';
            $times = get_string('log:deliverytimes', 'mod_videolearningtool', (object)[
                'client' => $reportedtime,
                'server' => userdate($this->timecreated, $format),
            ]);
            return $origin . "The browser reported a heartbeat delivery failure for user '{$this->userid}' in module "
                . "'{$this->contextinstanceid}' ({$cause}, {$times}, "
                . "video time={$this->other['videotime']}, session={$this->other['sessionid']}).";
        }
        $action = self::action_description($this->other['action']);
        $detail = $this->other['action'] === 'playstart' ? 'playback window opened' : 'segment rejected';
        return $origin . "{$action} for user '{$this->userid}' in Video Learning Tool module '{$this->contextinstanceid}' "
            . "(time={$this->other['videotime']}, action={$this->other['action']}, {$detail}).";
    }

    /**
     * Return the activity URL.
     *
     * @return \moodle_url Activity URL.
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/mod/videolearningtool/view.php', ['id' => $this->contextinstanceid]);
    }
}
