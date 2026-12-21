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

use html_table;
use html_table_cell;
use html_writer;
use moodle_url;

/**
 * Adds independent, accessible column sorting to activity report tables.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videolearningtool contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class report_table_sort {
    /** Table names whose sort options can be kept when navigating the report. */
    private const TABLES = ['progress', 'reactions', 'notes', 'integrity', 'heatmap', 'analytics', 'clusters'];

    /**
     * Read a sort selection and reject unavailable or action columns.
     *
     * @param string $name Table name.
     * @param int $columncount Number of sortable leading columns.
     * @return array{int, bool} Column index (-1 for default) and descending flag.
     */
    public static function selection(string $name, int $columncount): array {
        $value = optional_param('vtsort_' . $name, '', PARAM_ALPHANUMEXT);
        if (!preg_match('/^([0-9]{1,2})-(asc|desc)$/D', $value, $match) || (int)$match[1] >= $columncount) {
            return [-1, false];
        }
        return [(int)$match[1], $match[2] === 'desc'];
    }

    /**
     * Keep independent sort choices when going to another page or sorting another table.
     *
     * @param moodle_url $baseurl Report URL containing its active filters.
     * @return moodle_url URL with report sort choices.
     */
    public static function url(moodle_url $baseurl): moodle_url {
        $url = new moodle_url($baseurl);
        foreach (self::TABLES as $name) {
            [$column, $descending] = self::selection($name, 100);
            if ($column >= 0) {
                $url->param('vtsort_' . $name, $column . '-' . ($descending ? 'desc' : 'asc'));
            }
        }
        return $url;
    }

    /**
     * Apply sorting and add links to the table headings.
     *
     * @param html_table $table Report table to render.
     * @param moodle_url $baseurl Report URL with filters and view mode.
     * @param string $name Table name, unique within the report.
     * @param int $columncount Number of sortable leading columns.
     * @param array $keys Sort values indexed by row and column, or empty for a table sorted by its SQL query.
     */
    public static function apply(
        html_table $table,
        moodle_url $baseurl,
        string $name,
        int $columncount,
        array $keys = []
    ): void {
        [$column, $descending] = self::selection($name, $columncount);
        if ($column >= 0 && $keys) {
            $table->data = self::sort_rows($table->data, array_column($keys, $column), $descending);
        }
        $table->attributes['id'] ??= 'videolearningtool-' . $name . '-table';
        $url = self::url($baseurl);
        $url->set_anchor($table->attributes['id']);
        if ($name === 'notes') {
            $url->remove_params('notepage');
        }
        for ($index = 0; $index < $columncount; $index++) {
            $current = $index === $column;
            $link = new moodle_url($url, ['vtsort_' . $name => $index . '-' . ($current && !$descending ? 'desc' : 'asc')]);
            $indicator = $current ? ($descending ? '↓' : '↑') : '↕';
            $text = $table->head[$index] . ' ' . html_writer::span($indicator, '', ['aria-hidden' => 'true']);
            $heading = new html_table_cell(html_writer::link($link, $text));
            $heading->header = true;
            $heading->attributes['scope'] = 'col';
            if ($current) {
                $heading->attributes['aria-sort'] = $descending ? 'descending' : 'ascending';
            }
            $table->head[$index] = $heading;
        }
    }

    /**
     * Sort rows by typed values, keeping missing and masked values last in either direction.
     *
     * @param array $rows Rendered rows.
     * @param array $values Sort keys in the same order as the rows.
     * @param bool $descending Whether to reverse the value order.
     * @return array Ordered rows.
     */
    public static function sort_rows(array $rows, array $values, bool $descending): array {
        $present = array_filter($values, static fn($value): bool => $value !== null);
        $missing = array_diff_key($rows, $present);
        $example = reset($present);
        if (is_int($example) || is_float($example)) {
            if ($descending) {
                arsort($present, SORT_NUMERIC);
            } else {
                asort($present, SORT_NUMERIC);
            }
        } else {
            // Sort distinct labels with Moodle's locale rules, then stably sort rows by the resulting ranks.
            $labels = array_unique($present);
            \core_collator::asort($labels);
            $ranks = array_flip(array_values($labels));
            foreach ($present as $key => $label) {
                $present[$key] = $ranks[$label];
            }
            if ($descending) {
                arsort($present, SORT_NUMERIC);
            } else {
                asort($present, SORT_NUMERIC);
            }
        }

        return array_merge(array_map(static fn($index) => $rows[$index], array_keys($present)), array_values($missing));
    }
}
