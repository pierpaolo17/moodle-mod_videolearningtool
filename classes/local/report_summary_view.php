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

namespace mod_videolearningtool\local;

use html_writer;

/**
 * Privacy-safe reaction, bookmark and acknowledgement summaries.
 *
 * Presentation-only services keep the request controller auditable without
 * changing Analytics queries, privacy thresholds or rendered contracts.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_summary_view {
    /**
     * Renders a privacy-safe overall reaction summary.
     *
     * @param array $summary Event and distinct-student counts plus suppression state.
     * @return string Plain summary, or an empty string when values are unavailable.
     */
    public static function reaction_summary(array $summary): string {
        if (empty($summary['hasdata']) || !empty($summary['suppressed'])) {
            return '';
        }
        $eventcount = (int)($summary['eventcount'] ?? 0);
        if ($eventcount <= 0) {
            return '';
        }

        $events = get_string('report:analytics_reactions_detected', 'mod_videolearningtool') . ' ' .
            html_writer::tag('strong', (string)$eventcount);
        $students = get_string('report:analytics_students_involved', 'mod_videolearningtool') . ' ' .
            html_writer::tag('strong', (string)(int)($summary['studentcount'] ?? 0));
        return html_writer::div($events . html_writer::empty_tag('br') . $students, 'mb-3');
    }

    /**
     * Renders a privacy-safe bookmark usage summary without exposing labels or timestamps.
     *
     * @param array $summary Event and distinct-student counts plus suppression state.
     * @param int $minusers Privacy threshold.
     * @return string Summary or privacy warning.
     */
    public static function bookmark_summary(array $summary, int $minusers): string {
        global $OUTPUT;

        $hasdata = !empty($summary['hasdata']);
        $suppressed = $hasdata && !empty($summary['suppressed']);
        $hidden = get_string('report:analytics_notavailable_privacy', 'mod_videolearningtool');
        $eventvalue = $suppressed ? $hidden : (string)(int)($summary['eventcount'] ?? 0);
        $studentvalue = $suppressed ? $hidden : (string)(int)($summary['studentcount'] ?? 0);

        $cards = [
            [get_string('report:analytics_bookmarks_saved', 'mod_videolearningtool'), $eventvalue],
            [get_string('report:analytics_bookmark_students', 'mod_videolearningtool'), $studentvalue],
        ];
        $content = html_writer::tag(
            'h4',
            get_string('report:analytics_bookmarks_title', 'mod_videolearningtool'),
            ['id' => 'videolearningtool-analytics-bookmarks-title']
        );
        $content .= html_writer::start_div('videolearningtool-analytics-summary');
        foreach ($cards as [$label, $value]) {
            $content .= html_writer::div(
                html_writer::div(s($value), 'videolearningtool-analytics-summary-value') .
                    html_writer::div(s($label), 'videolearningtool-analytics-summary-label'),
                'videolearningtool-analytics-summary-card'
            );
        }
        $content .= html_writer::end_div();
        $content .= html_writer::tag(
            'p',
            get_string('report:analytics_bookmarks_private', 'mod_videolearningtool'),
            ['class' => 'text-muted small mb-2']
        );

        if (!$hasdata) {
            $content .= html_writer::tag(
                'p',
                get_string('report:analytics_bookmarks_none', 'mod_videolearningtool'),
                ['class' => 'text-muted mb-0']
            );
        } else if ($suppressed) {
            $content .= $OUTPUT->notification(
                get_string('report:analytics_bookmarks_suppressed', 'mod_videolearningtool', $minusers),
                'warning'
            );
        }

        return html_writer::tag(
            'section',
            $content,
            [
                'class' => 'videolearningtool-analytics-bookmarks mb-4',
                'aria-labelledby' => 'videolearningtool-analytics-bookmarks-title',
            ]
        );
    }

    /**
     * Renders privacy-safe acknowledgement Analytics.
     *
     * @param array $summary Confirmation counts and progress averages.
     * @param int $minusers Privacy threshold.
     * @param int $enabledactivitycount Number of activities with acknowledgement enabled.
     * @param int $anytimeactivitycount Number using the anytime policy.
     * @param int $videoendactivitycount Number requiring the final video second.
     * @return string Summary section.
     */
    public static function acknowledgement_summary(
        array $summary,
        int $minusers,
        int $enabledactivitycount,
        int $anytimeactivitycount,
        int $videoendactivitycount
    ): string {
        $hasdata = !empty($summary['hasdata']);
        $suppressed = $hasdata && !empty($summary['suppressed']);
        $progresssuppressed = $hasdata && !empty($summary['progresssuppressed']);
        [$confirmationvalue, $studentvalue, $secondsvalue, $percentvalue] = self::acknowledgement_values(
            $summary,
            $suppressed,
            $progresssuppressed
        );

        $cards = [
            [get_string('report:analytics_acknowledgements_confirmations', 'mod_videolearningtool'), $confirmationvalue],
            [get_string('report:analytics_acknowledgements_students', 'mod_videolearningtool'), $studentvalue],
            [get_string('report:analytics_acknowledgements_average_seconds', 'mod_videolearningtool'), $secondsvalue],
            [get_string('report:analytics_acknowledgements_average_percent', 'mod_videolearningtool'), $percentvalue],
        ];
        $content = html_writer::tag(
            'h4',
            get_string('report:analytics_acknowledgements_title', 'mod_videolearningtool'),
            ['id' => 'videolearningtool-analytics-acknowledgements-title']
        );
        $content .= html_writer::tag(
            'p',
            get_string('report:analytics_acknowledgements_scope', 'mod_videolearningtool', [
                'activities' => $enabledactivitycount,
                'anytime' => $anytimeactivitycount,
                'videoend' => $videoendactivitycount,
            ]),
            ['class' => 'text-muted small']
        );
        $content .= html_writer::start_div('videolearningtool-analytics-summary');
        foreach ($cards as [$label, $value]) {
            $content .= html_writer::div(
                html_writer::div(s($value), 'videolearningtool-analytics-summary-value') .
                    html_writer::div(s($label), 'videolearningtool-analytics-summary-label'),
                'videolearningtool-analytics-summary-card'
            );
        }
        $content .= html_writer::end_div();
        $content .= html_writer::tag(
            'p',
            get_string('report:analytics_acknowledgements_private', 'mod_videolearningtool'),
            ['class' => 'text-muted small mb-2']
        );

        $content .= self::acknowledgement_notice(
            $summary,
            $minusers,
            $hasdata,
            $suppressed,
            $progresssuppressed
        );

        return html_writer::tag('section', $content, [
            'class' => 'videolearningtool-analytics-acknowledgements mb-4',
            'aria-labelledby' => 'videolearningtool-analytics-acknowledgements-title',
        ]);
    }

    /**
     * Resolves acknowledgement card values under the privacy policy.
     *
     * @param array $summary Confirmation counts and progress averages.
     * @param bool $suppressed Whether all values are privacy-suppressed.
     * @param bool $progresssuppressed Whether progress values are privacy-suppressed.
     * @return array{0: string, 1: string, 2: string, 3: string} Display values.
     */
    private static function acknowledgement_values(
        array $summary,
        bool $suppressed,
        bool $progresssuppressed
    ): array {
        $hidden = get_string('report:analytics_notavailable_privacy', 'mod_videolearningtool');
        $confirmationvalue = $suppressed ? $hidden : (string)(int)($summary['confirmationcount'] ?? 0);
        $studentvalue = $suppressed ? $hidden : (string)(int)($summary['studentcount'] ?? 0);

        if ($suppressed || $progresssuppressed) {
            return [$confirmationvalue, $studentvalue, $hidden, $hidden];
        }

        $unavailable = get_string('report:analytics_acknowledgements_unavailable', 'mod_videolearningtool');
        $secondsvalue = $summary['averageviewedseconds'] === null
            ? $unavailable
            : videolearningtool_format_seconds((float)$summary['averageviewedseconds']);
        $percentvalue = $summary['averageviewedpercent'] === null
            ? $unavailable
            : format_float((float)$summary['averageviewedpercent'], 1) . '%';
        return [$confirmationvalue, $studentvalue, $secondsvalue, $percentvalue];
    }

    /**
     * Renders the acknowledgement availability, privacy and legacy notices.
     *
     * @param array $summary Confirmation counts and progress averages.
     * @param int $minusers Privacy threshold.
     * @param bool $hasdata Whether the summary contains confirmations.
     * @param bool $suppressed Whether all values are privacy-suppressed.
     * @param bool $progresssuppressed Whether progress values are privacy-suppressed.
     * @return string Notice markup.
     */
    private static function acknowledgement_notice(
        array $summary,
        int $minusers,
        bool $hasdata,
        bool $suppressed,
        bool $progresssuppressed
    ): string {
        global $OUTPUT;

        $markup = '';
        if (!$hasdata) {
            $markup .= html_writer::tag(
                'p',
                get_string('report:analytics_acknowledgements_none', 'mod_videolearningtool'),
                ['class' => 'text-muted mb-0']
            );
        } else if ($suppressed) {
            $markup .= $OUTPUT->notification(
                get_string('report:analytics_acknowledgements_suppressed', 'mod_videolearningtool', $minusers),
                'warning'
            );
        } else if ($progresssuppressed) {
            $markup .= $OUTPUT->notification(
                get_string('report:analytics_acknowledgements_progress_suppressed', 'mod_videolearningtool', $minusers),
                'warning'
            );
        }

        if (!$suppressed && (int)($summary['progressmissing'] ?? 0) > 0) {
            $markup .= html_writer::tag(
                'p',
                get_string(
                    'report:analytics_acknowledgements_legacy',
                    'mod_videolearningtool',
                    (int)$summary['progressmissing']
                ),
                ['class' => 'text-muted small mb-0']
            );
        }
        return $markup;
    }
}
