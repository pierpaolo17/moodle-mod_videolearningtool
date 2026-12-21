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

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib.php');

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use mod_videolearningtool\event\playback_transition;

/**
 * Accepts delayed, client-reported heartbeat delivery diagnostics.
 *
 * @package mod_videolearningtool
 * @copyright 2026 videolearningtool contributors
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report_heartbeat_delivery_failure extends external_api {
    /** Minimum time between delivery diagnostic logs for the same learner and activity. */
    private const LOG_INTERVAL = 30;

    /**
     * Describe the browser diagnostic payload.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
            'sessionid' => new external_value(PARAM_ALPHANUMEXT, 'Playback session ID'),
            'requestid' => new external_value(PARAM_ALPHANUMEXT, 'Heartbeat request ID'),
            'videotime' => new external_value(PARAM_FLOAT, 'Video position in seconds'),
            'occurredat' => new external_value(PARAM_INT, 'Failure time reported by the browser'),
            'cause' => new external_value(PARAM_ALPHA, 'Browser diagnostic category'),
        ]);
    }

    /**
     * Record the first delivery problem reported for this learner and activity within the log interval.
     *
     * @param int $cmid Activity course module ID.
     * @param string $sessionid Playback session identifier.
     * @param string $requestid Failed heartbeat identifier.
     * @param float $videotime Position reached in the player.
     * @param int $occurredat Client-reported UNIX timestamp.
     * @param string $cause Diagnostic category.
     * @return array Receipt acknowledgement.
     */
    public static function execute(
        int $cmid,
        string $sessionid,
        string $requestid,
        float $videotime,
        int $occurredat,
        string $cause
    ): array {
        global $USER;
        $params = self::validate_parameters(
            self::execute_parameters(),
            compact('cmid', 'sessionid', 'requestid', 'videotime', 'occurredat', 'cause')
        );
        helper::require_ajax_sesskey();
        $cmid = helper::validate_positive_id($params['cmid'], 'cmid');
        $loaded = helper::load_and_validate_context($cmid);
        $sessionid = helper::validate_session_id($params['sessionid']);
        $requestid = helper::validate_request_id($params['requestid']);
        $videotime = helper::validate_bounded_float($params['videotime'], 'videotime', 0.0, 86400.0);
        $cause = $params['cause'];
        if (!in_array($cause, ['offline', 'network', 'timeout', 'http'], true)) {
            throw new \invalid_parameter_exception('Invalid delivery diagnostic category');
        }

        $key = $USER->id . '_' . $cmid;
        $factory = \core\lock\lock_config::get_lock_factory('mod_videolearningtool');
        $lock = $factory->get_lock('heartbeat_delivery_' . $key, 1);
        if (!$lock) {
            return ['received' => false];
        }
        try {
            $cache = \cache::make('mod_videolearningtool', 'heartbeatdiagnostics');
            $now = time();
            $occurredat = $params['occurredat'];
            if ($occurredat < $now - DAYSECS || $occurredat > $now + 300) {
                $occurredat = 0;
            }
            $previous = $cache->get($key);
            if (!$previous || ($previous['requestid'] !== $requestid && $previous['time'] <= $now - self::LOG_INTERVAL)) {
                playback_transition::create([
                    'context' => $loaded['context'],
                    'other' => ['origin' => \mod_videolearningtool\local\playback_origin::label($sessionid),
                        'action' => 'heartbeatdeliveryfailure',
                        'videotime' => $videotime,
                        'cause' => $cause,
                        'occurredat' => $occurredat,
                        'sessionid' => $sessionid,
                    ],
                ])->trigger();
                $cache->set($key, ['requestid' => $requestid, 'time' => $now]);
            }
        } finally {
            $lock->release();
        }
        return ['received' => true];
    }

    /**
     * Return whether Moodle received the report.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'received' => new external_value(PARAM_BOOL, 'Whether Moodle processed the diagnostic'),
        ]);
    }
}
