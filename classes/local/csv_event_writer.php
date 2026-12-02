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

use context;
use stdClass;

/**
 * Writes custom teacher-report CSV event rows with stable export context.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class csv_event_writer {
    /** @var resource Output stream. */
    private $handle;

    /** @var string CSV delimiter. */
    private readonly string $delimiter;

    /** @var string[] Selected identity/context fields. */
    private readonly array $fields;

    /** @var stdClass Course record. */
    private readonly stdClass $course;

    /** @var stdClass Activity record. */
    private readonly stdClass $videolearningtool;

    /** @var array<int, stdClass> Export users keyed by id. */
    private readonly array $usermap;

    /** @var int Course-module id. */
    private readonly int $cmid;

    /** @var context Module context. */
    private readonly context $context;

    /** @var float Video duration in seconds. */
    private readonly float $duration;

    /** @var bool Whether the export is the aggregate overall format. */
    private readonly bool $overall;

    /**
     * Creates a writer for one custom CSV export response.
     *
     * @param resource $handle Output stream.
     * @param string $delimiter CSV delimiter.
     * @param array $fields Selected identity/context fields.
     * @param csv_event_context $exportcontext Stable activity, learner and export context.
     */
    public function __construct(
        $handle,
        string $delimiter,
        array $fields,
        csv_event_context $exportcontext
    ) {
        $this->handle = $handle;
        $this->delimiter = $delimiter;
        $this->fields = $fields;
        $this->course = $exportcontext->course;
        $this->videolearningtool = $exportcontext->videolearningtool;
        $this->usermap = $exportcontext->usermap;
        $this->cmid = $exportcontext->cmid;
        $this->context = $exportcontext->context;
        $this->duration = $exportcontext->duration;
        $this->overall = $exportcontext->overall;
    }

    /**
     * Writes one event row, silently skipping an unknown positive user id.
     *
     * @param int $userid User id, or 0 for aggregate rows.
     * @param string $eventtype Localised event type.
     * @param string $reactionlabel Reaction label.
     * @param string $comment Note/comment text.
     * @param csv_event_timestamps $times Representative, first and last video timestamps.
     * @param int $count Event count.
     * @param string $created Localised creation time for non-overall exports.
     * @param int $studentcount Distinct student count for overall exports.
     * @return void
     */
    public function write(
        int $userid,
        string $eventtype,
        string $reactionlabel,
        string $comment,
        csv_event_timestamps $times,
        int $count,
        string $created,
        int $studentcount = 1
    ): void {
        $user = $userid > 0 ? ($this->usermap[$userid] ?? null) : null;
        if ($userid > 0 && !$user) {
            return;
        }

        $timestamp = $times->timestamp;
        $firsttimestamp = $times->firsttimestamp;
        $lasttimestamp = $times->lasttimestamp;

        $row = csv_export::identity_values(
            $this->fields,
            $this->course,
            $this->videolearningtool,
            $user,
            $userid > 0 ? report_support::user_label($userid, $this->usermap, false) : '',
            $this->cmid,
            $this->context
        );
        $row = array_merge($row, [
            $eventtype,
            $reactionlabel,
            $comment,
            $timestamp === null ? '' : videolearningtool_format_video_timestamp($timestamp, $this->duration),
            $firsttimestamp === null ? '' : videolearningtool_format_video_timestamp($firsttimestamp, $this->duration),
            $lasttimestamp === null ? '' : videolearningtool_format_video_timestamp($lasttimestamp, $this->duration),
            $count,
        ]);
        if ($this->overall) {
            $row[] = $studentcount;
        } else {
            $row[] = $created;
        }
        csv_export::write_row($this->handle, $row, $this->delimiter);
    }
}
