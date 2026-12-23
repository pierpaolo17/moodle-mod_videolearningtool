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
use core_external\external_value;
use core_external\external_single_structure;
use core_external\external_warnings;
use mod_videolearningtool\local\tracker;
use mod_videolearningtool\event\segment_saved;
use mod_videolearningtool\event\playback_transition;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../lib.php');

/**
 * External function that persists a watched video segment.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class save_segment extends external_api {
    /** Maximum accepted duration from trusted activity configuration, in seconds. */
    private const MAX_DURATION_SECONDS = 86400;

    /**
     * Returns the external function parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
            'sessionid' => new external_value(PARAM_ALPHANUMEXT, 'Browser session ID'),
            'requestid' => new external_value(PARAM_ALPHANUMEXT, 'Idempotency request ID'),
            'videotimestart' => new external_value(PARAM_FLOAT, 'Video time segment start'),
            'videotimeend' => new external_value(PARAM_FLOAT, 'Video time segment end'),
            'wallclockstart' => new external_value(PARAM_INT, 'Wallclock segment start'),
            'wallclockend' => new external_value(PARAM_INT, 'Wallclock segment end'),
            'playbackrate' => new external_value(PARAM_FLOAT, 'Playback rate'),
            'endreason' => new external_value(PARAM_ALPHANUMEXT, 'End reason'),
            'durationseconds' => new external_value(PARAM_FLOAT, 'Known duration in seconds', VALUE_DEFAULT, 0),
            'recovered' => new external_value(PARAM_BOOL, 'Delivery from the pending queue', VALUE_DEFAULT, false),
        ]);
    }

    /**
     * Saves a watched video segment and refreshes aggregate progress.
     *
     * @param int $cmid Course module id.
     * @param string $sessionid Browser session id.
     * @param string $requestid Idempotency request id.
     * @param float $videotimestart Segment start time in seconds.
     * @param float $videotimeend Segment end time in seconds.
     * @param int $wallclockstart Client wallclock start timestamp.
     * @param int $wallclockend Client wallclock end timestamp.
     * @param float $playbackrate Playback rate reported by the player.
     * @param string $endreason Segment end reason.
     * @param float $durationseconds Client-known duration in seconds.
     * @param bool $recovered Whether the client is delivering a deferred segment.
     * @return array
     */
    public static function execute(
        int $cmid,
        string $sessionid,
        string $requestid,
        float $videotimestart,
        float $videotimeend,
        int $wallclockstart,
        int $wallclockend,
        float $playbackrate,
        string $endreason,
        float $durationseconds = 0.0,
        bool $recovered = false
    ): array {
        global $USER, $DB;
        $input = compact('cmid', 'sessionid', 'requestid', 'videotimestart', 'videotimeend');
        $input += compact('wallclockstart', 'wallclockend', 'playbackrate', 'endreason', 'durationseconds');
        $input['recovered'] = $recovered;
        $params = self::validated_parameters($input);
        helper::require_ajax_sesskey();
        $loaded = helper::load_and_validate_context((int)$params['cmid']);
        $videolearningtool = $loaded['videolearningtool'];

        // The activity duration is authoritative only when configured by the teacher.
        // Client-reported duration is diagnostic input and must never unlock completion.
        $knownduration = (float)($videolearningtool->durationseconds ?? 0);
        $normaliseduration = $knownduration > 0
            ? min($knownduration, self::MAX_DURATION_SECONDS)
            : 0.0;
        $interval = tracker::normalise_interval(
            (float)$params['videotimestart'],
            (float)$params['videotimeend']
        );
        if ($interval === null) {
            // Empty provider callbacks must not erase progress already persisted.
            $state = $DB->get_record('videolearningtool_state', [
                'videolearningtoolid' => $videolearningtool->id,
                'userid' => $USER->id,
            ]);
            return [
                'accepted'             => false,
                'requestreplayed'      => false,
                'uniquecoveredseconds' => (float)($state->uniquecoveredseconds ?? 0.0),
                'completionpercent'    => (float)($state->completionpercent ?? 0.0),
                'iscompleted'          => !empty($state->iscompleted),
                'intervaljson'         => (string)($state->intervaljson ?? '[]'),
                'durationseconds'      => $normaliseduration,
                'savedvideotimestart' => 0.0,
                'savedvideotimeend'   => 0.0,
                'warnings'             => [],
            ];
        }

        $playbackrate = (float)$params['playbackrate'];
        self::require_allowed_playback_rate($videolearningtool, $playbackrate);

        $persistence = self::persist_segment($params, $interval, $loaded, $USER, $playbackrate);
        [$state, $segmentid, $requestreplayed] = $persistence;

        if ($segmentid === -1) {
            if (!$requestreplayed && $params['endreason'] === 'heartbeat') {
                playback_transition::create([
                    'context' => $loaded['context'],
                    'other' => ['origin' => \mod_videolearningtool\local\playback_origin::label($params['sessionid']),
                        'action' => 'heartbeatrejected',
                        'start' => $interval[0],
                        'videotime' => $interval[1],
                        'sessionid' => $params['sessionid'],
                    ],
                ])->trigger();
            }
            if (!$requestreplayed && in_array($params['endreason'], playback_transition::PAUSE_REASONS, true)) {
                playback_transition::create([
                    'context' => $loaded['context'],
                    'other' => [
                        'origin' => \mod_videolearningtool\local\playback_origin::label($params['sessionid']),
                        'action' => $params['endreason'],
                        'videotime' => $interval[1],
                    ],
                ])->trigger();
            }
            return [
                'accepted'             => false,
                'requestreplayed'      => $requestreplayed,
                'uniquecoveredseconds' => (float)$state->uniquecoveredseconds,
                'completionpercent'    => (float)$state->completionpercent,
                'iscompleted'          => (bool)$state->iscompleted,
                'intervaljson'         => (string)($state->intervaljson ?? '[]'),
                'durationseconds'      => (float)($state->durationseconds ?? 0),
                'savedvideotimestart' => 0.0,
                'savedvideotimeend'   => 0.0,
                'warnings'             => [[
                    'item' => 'segment',
                    'itemid' => 0,
                    'warningcode' => 'suspicioussegment',
                    'message' => get_string('warning:suspicioussegment', 'mod_videolearningtool'),
                ]],
            ];
        }

        if ($segmentid === 0) {
            return [
                'accepted'             => false,
                'requestreplayed'      => $requestreplayed,
                'uniquecoveredseconds' => (float)$state->uniquecoveredseconds,
                'completionpercent'    => (float)$state->completionpercent,
                'iscompleted'          => (bool)$state->iscompleted,
                'intervaljson'         => (string)($state->intervaljson ?? '[]'),
                'durationseconds'      => (float)($state->durationseconds ?? 0),
                'savedvideotimestart' => (float)$interval[0],
                'savedvideotimeend'   => (float)$interval[1],
                'warnings'             => [],
            ];
        }

        return self::finalise_accepted_segment($params, $interval, $loaded, $persistence, $USER);
    }

    /**
     * Validates all service fields before checking the sesskey and loading context.
     *
     * @param array $input Raw external-service fields.
     * @return array Sanitised segment fields.
     */
    private static function validated_parameters(array $input): array {
        $params = self::validate_parameters(self::execute_parameters(), $input);
        $params['cmid'] = helper::validate_positive_id((int)$params['cmid'], 'cmid');
        $params['sessionid'] = helper::validate_session_id($params['sessionid']);
        $params['requestid'] = helper::validate_request_id($params['requestid']);
        $params['endreason'] = helper::validate_end_reason($params['endreason']);
        $params['videotimestart'] = helper::validate_bounded_float(
            (float)$params['videotimestart'],
            'videotimestart',
            0.0,
            self::MAX_DURATION_SECONDS
        );
        $params['videotimeend'] = helper::validate_bounded_float(
            (float)$params['videotimeend'],
            'videotimeend',
            0.0,
            self::MAX_DURATION_SECONDS
        );
        $params['playbackrate'] = helper::validate_bounded_float(
            (float)$params['playbackrate'],
            'playbackrate',
            0.25,
            4.0
        );
        $params['durationseconds'] = helper::validate_bounded_float(
            (float)$params['durationseconds'],
            'durationseconds',
            0.0,
            self::MAX_DURATION_SECONDS
        );
        return $params;
    }

    /**
     * Persists one validated segment through the tracker transaction.
     *
     * @param array $params Validated service fields.
     * @param array $interval Normalised start and end times.
     * @param array $loaded Course, activity and module loaded by the endpoint.
     * @param \stdClass $user Current Moodle user.
     * @param float $playbackrate Validated and permitted playback rate.
     * @return array State, segment id and idempotent replay flag.
     */
    private static function persist_segment(
        array $params,
        array $interval,
        array $loaded,
        \stdClass $user,
        float $playbackrate
    ): array {
        $course = $loaded['course'];
        $videolearningtool = $loaded['videolearningtool'];
        $cm = $loaded['cm'];

        $now = time();
        $nowmilliseconds = (int)round(microtime(true) * 1000);
        // Client wallclock values remain diagnostic only.
        $wstart = max(0, min($params['wallclockstart'], $now + 5));
        $wend = max($wstart, min($params['wallclockend'], $now + 5));
        $heartbeat = \videolearningtool_get_config_int('heartbeatinterval', 30, 5, 300);

        $segment = (object)[
            'videolearningtoolid' => $videolearningtool->id,
            'courseid'     => $course->id,
            'cmid'         => $cm->id,
            'userid'       => $user->id,
            'videoid'      => $videolearningtool->videoid,
            'sessionid'    => $params['sessionid'],
            'requestid'    => $params['requestid'],
            'wallclockstart' => $wstart,
            'wallclockend'   => $wend,
            'videotimestart' => $interval[0],
            'videotimeend'   => $interval[1],
            'playbackrate'   => $playbackrate, // Already clamped to [0.25, 4.0] above.
            'endreason'      => $params['endreason'],
            'servervalidated' => 1,
            'timecreated'    => $now,
        ];
        // Insert the raw segment and update the aggregate state in a single atomic
        // transaction managed by update_state. If update_state fails, rollback also
        // removes the inserted segment, leaving no orphan records.
        $segmentid = null;
        $requestreplayed = false;
        $state = tracker::update_state(
            $videolearningtool,
            $cm,
            (int)$user->id,
            $interval,
            $interval[1],
            $segment,
            $segmentid,
            [
                'nowmilliseconds' => $nowmilliseconds,
                'heartbeat' => $heartbeat,
                'playbackrate' => $playbackrate,
                'allowseekforward' => !empty($videolearningtool->allowseekforward),
            ],
            $requestreplayed
        );

        return [$state, $segmentid, $requestreplayed];
    }

    /**
     * Emits significant segment events and synchronises native completion after persistence.
     *
     * @param array $params Validated service fields.
     * @param array $interval Normalised start and end times.
     * @param array $loaded Course, module and context loaded by the endpoint.
     * @param array $persistence Updated state, stored segment id and replay flag.
     * @param \stdClass $user Current Moodle user.
     * @return array Accepted external-service response.
     */
    private static function finalise_accepted_segment(
        array $params,
        array $interval,
        array $loaded,
        array $persistence,
        \stdClass $user
    ): array {
        [$state, $segmentid, $requestreplayed] = $persistence;
        $course = $loaded['course'];
        $cm = $loaded['cm'];
        $context = $loaded['context'];

        // Log only significant actions; heartbeats produce too many log entries.
        $loggable = array_merge(playback_transition::PAUSE_REASONS, ['seek', 'ended', 'beforeunload', 'pagehide']);
        $logsegment = $params['recovered'] || in_array($params['endreason'], $loggable, true);
        if (!$requestreplayed && $segmentid !== null && $logsegment) {
            $event = segment_saved::create([
                'objectid' => $segmentid,
                'context'  => $context,
                'other'    => ['origin' => \mod_videolearningtool\local\playback_origin::label($params['sessionid']),
                    'videotimestart' => $interval[0],
                    'videotimeend'   => $interval[1],
                    'endreason'      => $params['endreason'],
                    'recovered'      => $params['recovered'],
                ],
            ]);
            $event->trigger();
        }

        $completion = new \completion_info($course);
        if (!$requestreplayed) {
            tracker::update_moodle_completion_if_changed($completion, $cm, (bool)$state->iscompleted, (int)$user->id);
        }
        return [
            'accepted'             => true,
            'requestreplayed'      => $requestreplayed,
            'uniquecoveredseconds' => (float)$state->uniquecoveredseconds,
            'completionpercent'    => (float)$state->completionpercent,
            'iscompleted'          => (bool)$state->iscompleted,
            'intervaljson'         => (string)($state->intervaljson ?? '[]'),
            'durationseconds'      => (float)($state->durationseconds ?? 0),
            'savedvideotimestart'  => (float)$interval[0],
            'savedvideotimeend'    => (float)$interval[1],
            'warnings'             => [],
        ];
    }

    /**
     * Reject a playback rate outside the configured tracking speeds.
     *
     * @param \stdClass $videolearningtool Activity configuration.
     * @param float $playbackrate Validated playback rate from the request.
     * @return void
     * @throws \invalid_parameter_exception When the rate is not allowed.
     */
    private static function require_allowed_playback_rate(\stdClass $videolearningtool, float $playbackrate): void {
        $allowedspeeds = \videolearningtool_get_tracking_playback_speeds($videolearningtool);
        $rateallowed = false;
        foreach ($allowedspeeds as $allowedspeed) {
            if (abs((float)$allowedspeed - $playbackrate) <= 0.001) {
                $rateallowed = true;
                break;
            }
        }
        if (!$rateallowed) {
            throw new \invalid_parameter_exception('Playback rate is not allowed for this activity');
        }
    }

    /**
     * Returns the external function result structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'accepted'             => new external_value(PARAM_BOOL, 'Whether the segment was accepted'),
            'requestreplayed'      => new external_value(PARAM_BOOL, 'Whether an earlier result was replayed'),
            'uniquecoveredseconds' => new external_value(PARAM_FLOAT, 'Unique covered seconds'),
            'completionpercent'    => new external_value(PARAM_FLOAT, 'Computed completion percentage'),
            'iscompleted'          => new external_value(PARAM_BOOL, 'Whether completion threshold has been met'),
            'intervaljson'         => new external_value(PARAM_RAW, 'JSON array of watched intervals for the progress bar'),
            'durationseconds'      => new external_value(PARAM_FLOAT, 'Total video duration in seconds'),
            'savedvideotimestart' => new external_value(PARAM_FLOAT, 'Saved segment start time in seconds'),
            'savedvideotimeend'   => new external_value(PARAM_FLOAT, 'Saved segment end time in seconds'),
            'warnings'             => new external_warnings(),
        ]);
    }
}
