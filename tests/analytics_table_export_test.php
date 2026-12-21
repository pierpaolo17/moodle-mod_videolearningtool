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

namespace mod_videolearningtool;

use mod_videolearningtool\local\analytics_table_export;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for privacy-safe analytics table exports.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(analytics_table_export::class)]
final class analytics_table_export_test extends \advanced_testcase {
    /**
     * Load the shared duration-formatting helpers.
     */
    protected function setUp(): void {
        parent::setUp();
        require_once(__DIR__ . '/../locallib.php');
    }

    /**
     * Export rows preserve masking and optional reaction values.
     */
    public function test_rows_match_accessible_table_privacy_rules(): void {
        $rows = analytics_table_export::rows([
            [
                'start' => 0,
                'end' => 10,
                'viewers' => null,
                'suppressed' => true,
            ],
            [
                'start' => 10,
                'end' => 20,
                'viewers' => 7,
                'retention' => 70.0,
                'uniqueseconds' => 60.0,
                'repeatseconds' => null,
                'repeatviewers' => null,
                'suppressed' => false,
                'repeatsuppressed' => true,
                'retentionsuppressed' => true,
                'reactionclusters' => 2,
                'reactionevents' => 9,
            ],
        ], 20, true, true, 5);

        $this->assertCount(2, $rows);
        $this->assertSame(get_string('report:analytics_suppressed_value', 'mod_videolearningtool', 5), $rows[0][1]);
        $this->assertSame('', $rows[0][2]);
        $this->assertSame(7, $rows[1][1]);
        $this->assertSame(get_string('report:analytics_notavailable_privacy', 'mod_videolearningtool'), $rows[1][2]);
        $this->assertSame(get_string('report:analytics_suppressed_value', 'mod_videolearningtool', 5), $rows[1][5]);
        $this->assertSame(get_string('report:analytics_reactions_cell', 'mod_videolearningtool', [
            'clusters' => 2,
            'events' => 9,
        ]), $rows[1][6]);
    }

    /**
     * Analytics sorting must not reveal hidden values through their ordering.
     */
    public function test_sort_keys_keep_suppressed_metrics_unavailable(): void {
        $bin = [
            'start' => 5, 'viewers' => 7, 'retention' => 70.0, 'uniqueseconds' => 60.0,
            'repeatseconds' => 20.0, 'repeatviewers' => 4, 'reactionclusters' => 2,
        ];
        $keys = analytics_table_export::sort_keys([
            $bin + ['suppressed' => true],
            $bin + ['repeatsuppressed' => true, 'retentionsuppressed' => true],
            $bin,
        ], true, true);

        $this->assertSame([
            [5.0, null, null, null, null, null, null],
            [5.0, 7, null, 60.0, null, null, 2],
            [5.0, 7, 70.0, 60.0, 20.0, 4, 2],
        ], $keys);
    }

    /**
     * Aggregate-state fallback exports the replay status without fabricating values.
     */
    public function test_rows_mark_unavailable_replay_metrics(): void {
        $rows = analytics_table_export::rows([[
            'start' => 0,
            'end' => 10,
            'viewers' => 3,
            'retention' => 100.0,
            'uniqueseconds' => 30.0,
            'suppressed' => false,
            'repeatsuppressed' => false,
        ]], 10, false, false, 2);

        $this->assertSame(get_string('report:analytics_repeat_unavailable', 'mod_videolearningtool'), $rows[0][4]);
        $this->assertSame('', $rows[0][5]);
        $this->assertCount(6, $rows[0]);
    }

    /**
     * Combined exports append one privacy-safe acknowledgement summary row.
     */
    public function test_export_rows_include_acknowledgement_summary(): void {
        $columns = analytics_table_export::export_columns(false, true);
        $rows = analytics_table_export::export_rows([], 0, false, false, 5, [
            'hasdata' => true,
            'confirmationcount' => 8,
            'studentcount' => 6,
            'progresscount' => 7,
            'progressstudentcount' => 6,
            'progressmissing' => 1,
            'averageviewedseconds' => 120.5,
            'averageviewedpercent' => 75.25,
            'suppressed' => false,
            'progresssuppressed' => false,
            'enabledactivitycount' => 3,
            'anytimeactivitycount' => 2,
            'videoendactivitycount' => 1,
        ]);

        $this->assertCount(15, $columns);
        $this->assertCount(1, $rows);
        $this->assertCount(15, $rows[0]);
        $this->assertSame(
            get_string('report:analytics_export_row_acknowledgement', 'mod_videolearningtool'),
            $rows[0][0]
        );
        $this->assertSame(8, $rows[0][7]);
        $this->assertSame(6, $rows[0][8]);
        $this->assertSame(120.5, $rows[0][9]);
        $this->assertSame(format_float(75.25, 1) . '%', $rows[0][10]);
        $this->assertSame(1, $rows[0][11]);
        $this->assertSame(3, $rows[0][12]);
        $this->assertSame(2, $rows[0][13]);
        $this->assertSame(1, $rows[0][14]);
    }

    /**
     * Combined exports include the same privacy-safe event summaries shown on the page.
     */
    public function test_export_rows_include_event_summaries_with_privacy_masking(): void {
        $integritysummary = \mod_videolearningtool\local\integrity::summarise([
            (object)[
                'eventtype' => 'forwardseek',
                'eventcount' => 4,
                'studentcount' => 4,
            ],
            (object)[
                'eventtype' => 'windowblur',
                'eventcount' => 2,
                'studentcount' => 1,
            ],
        ], 2);
        $columns = analytics_table_export::export_columns_with_event_summaries(false, false);
        $rows = analytics_table_export::export_rows(
            [],
            0,
            false,
            false,
            2,
            null,
            [
                'hasdata' => true,
                'eventcount' => 9,
                'studentcount' => 4,
                'suppressed' => false,
            ],
            [
                'hasdata' => true,
                'eventcount' => null,
                'studentcount' => null,
                'suppressed' => true,
            ],
            $integritysummary
        );

        $hidden = get_string('report:analytics_notavailable_privacy', 'mod_videolearningtool');
        $this->assertCount(10, $columns);
        $this->assertCount(4, $rows);
        foreach ($rows as $row) {
            $this->assertCount(10, $row);
        }
        $this->assertSame(get_string('report:analytics_export_row_reactions', 'mod_videolearningtool'), $rows[0][0]);
        $this->assertSame(9, $rows[0][8]);
        $this->assertSame(4, $rows[0][9]);
        $this->assertSame(get_string('report:analytics_export_row_bookmarks', 'mod_videolearningtool'), $rows[1][0]);
        $this->assertSame($hidden, $rows[1][8]);
        $this->assertSame($hidden, $rows[1][9]);
        $this->assertSame(get_string('report:analytics_export_row_integrity', 'mod_videolearningtool'), $rows[2][0]);
        $this->assertSame(4, $rows[2][8]);
        $this->assertSame(4, $rows[2][9]);
        $this->assertSame($hidden, $rows[3][8]);
        $this->assertSame($hidden, $rows[3][9]);
    }

    /**
     * Combined exports keep timeline, event and acknowledgement rows aligned.
     */
    public function test_export_rows_preserve_combined_column_alignment(): void {
        $columns = analytics_table_export::export_columns_with_event_summaries(false, true);
        $rows = analytics_table_export::export_rows(
            [[
                'start' => 0,
                'end' => 10,
                'viewers' => 3,
                'retention' => 100.0,
                'uniqueseconds' => 30.0,
                'suppressed' => false,
                'repeatsuppressed' => false,
                'retentionsuppressed' => false,
            ]],
            10,
            false,
            false,
            2,
            [
                'confirmationcount' => 2,
                'studentcount' => 2,
                'progressmissing' => 0,
                'averageviewedseconds' => 5.0,
                'averageviewedpercent' => 50.0,
                'suppressed' => false,
                'progresssuppressed' => false,
                'enabledactivitycount' => 1,
                'anytimeactivitycount' => 1,
                'videoendactivitycount' => 0,
            ],
            [
                'hasdata' => true,
                'eventcount' => 4,
                'studentcount' => 3,
                'suppressed' => false,
            ]
        );

        $this->assertCount(18, $columns);
        $this->assertCount(3, $rows);
        foreach ($rows as $row) {
            $this->assertCount(18, $row);
        }
        $this->assertSame(get_string('report:analytics_export_row_viewing', 'mod_videolearningtool'), $rows[0][0]);
        $this->assertSame(get_string('report:analytics_export_row_reactions', 'mod_videolearningtool'), $rows[1][0]);
        $this->assertSame(get_string('report:analytics_export_row_acknowledgement', 'mod_videolearningtool'), $rows[2][0]);
        $this->assertSame(3, $rows[0][2]);
        $this->assertSame(4, $rows[1][8]);
        $this->assertSame(3, $rows[1][9]);
        $this->assertSame(2, $rows[2][10]);
        $this->assertSame(format_float(50.0, 1) . '%', $rows[2][13]);
        $this->assertSame(0, $rows[2][17]);
    }
}
