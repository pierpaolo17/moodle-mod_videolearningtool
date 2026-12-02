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

use context_module;
use stdClass;

/**
 * Resolves capability-safe Analytics scopes for the same technical video.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class analytics_scope {
    /**
     * Returns matching Video Learning Tool activities for which the user can view reports.
     *
     * YouTube and Vimeo are matched by provider id. Uploaded files are matched by
     * Moodle content hash, so equal filenames alone are not sufficient. A future
     * external HTML5 source is matched by a normalised URL.
     *
     * @param stdClass $videolearningtool Current activity record.
     * @param stdClass $cm Current course-module record.
     * @param int $userid User whose report capability must be checked.
     * @return array Accessible activity records, keyed by Video Learning Tool instance id.
     */
    public static function matching_accessible_instances(
        stdClass $videolearningtool,
        stdClass $cm,
        int $userid
    ): array {
        return analytics_scope_matcher::matching_accessible_instances($videolearningtool, $cm, $userid);
    }

    /**
     * Returns the effective Moodle group mode for one Analytics scope.
     *
     * Moodle requires synthetic course-module records to contain both the
     * course id and the activity group mode.
     *
     * @param stdClass $instance Analytics scope record.
     * @return int Effective group mode.
     */
    public static function effective_groupmode(stdClass $instance): int {
        global $CFG;

        require_once($CFG->libdir . '/grouplib.php');

        $course = (object)[
            'id' => (int)$instance->course,
            'groupmode' => (int)$instance->coursegroupmode,
            'groupmodeforce' => (int)$instance->groupmodeforce,
        ];
        $cm = (object)[
            'course' => (int)$instance->course,
            'groupmode' => (int)$instance->groupmode,
            'groupingid' => (int)$instance->groupingid,
        ];

        return groups_get_activity_groupmode($cm, $course);
    }

    /**
     * Returns the group ids whose learners are visible to a report viewer.
     *
     * Null means no group restriction. An empty array means the viewer has no
     * permitted group in a grouped activity and therefore no learner data may be
     * queried. Visible groups expose all groups in the activity grouping; separate
     * groups expose only the viewer's own groups unless access-all-groups is held.
     *
     * @param stdClass $instance Analytics scope descriptor.
     * @param int $userid Report viewer id.
     * @param bool|null $coursehasgroups Optional preloaded course-level group existence.
     * @return array|null Permitted group ids, or null for an unrestricted scope.
     */
    public static function accessible_group_ids(
        stdClass $instance,
        int $userid,
        ?bool $coursehasgroups = null
    ): ?array {
        global $CFG, $DB;

        require_once($CFG->libdir . '/grouplib.php');

        $context = context_module::instance((int)$instance->cmid, MUST_EXIST);
        $groupmode = self::effective_groupmode($instance);
        $canaccessallgroups = has_capability('moodle/site:accessallgroups', $context, $userid);
        if ($coursehasgroups === null) {
            $coursehasgroups = $DB->record_exists('groups', ['courseid' => (int)$instance->course]);
        }
        if ($canaccessallgroups || $groupmode === NOGROUPS || !$coursehasgroups) {
            return null;
        }

        $groupuserid = analytics::restrict_to_own_groups($groupmode, $canaccessallgroups)
            ? $userid
            : 0;
        $groups = groups_get_all_groups(
            (int)$instance->course,
            $groupuserid,
            (int)$instance->groupingid,
            'g.id'
        );
        return array_map('intval', array_keys($groups));
    }

    /**
     * Resolves the stable technical identity of one configured video.
     *
     * @param stdClass $videolearningtool Activity record.
     * @param int $cmid Course-module id.
     * @return array|null Identity with source, kind and key, or null if unavailable.
     */
    public static function technical_identity(stdClass $videolearningtool, int $cmid): ?array {
        $source = trim((string)($videolearningtool->videosource ?? ''));
        if ($source === 'youtube' || $source === 'vimeo') {
            $videoid = trim((string)($videolearningtool->videoid ?? ''));
            return $videoid === '' ? null : [
                'source' => $source,
                'kind' => 'providerid',
                'key' => $videoid,
            ];
        }
        if ($source === 'upload') {
            $context = context_module::instance($cmid, IGNORE_MISSING);
            if (!$context) {
                return null;
            }
            $files = get_file_storage()->get_area_files(
                $context->id,
                'mod_videolearningtool',
                'videocontent',
                0,
                'id ASC',
                false
            );
            if (!$files) {
                return null;
            }
            $file = reset($files);
            return [
                'source' => $source,
                'kind' => 'contenthash',
                'key' => $file->get_contenthash(),
            ];
        }

        $url = self::normalise_external_url((string)($videolearningtool->videourl ?? ''));
        return $url === '' ? null : [
            'source' => $source,
            'kind' => 'url',
            'key' => $url,
        ];
    }

    /**
     * Normalises an external media URL for technical-identity comparisons.
     *
     * Fragments are ignored, host and scheme are lower-cased, default ports are
     * removed and query parameters are sorted. Query values are preserved.
     *
     * @param string $url External URL.
     * @return string Normalised URL, or an empty string for invalid input.
     */
    public static function normalise_external_url(string $url): string {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return '';
        }
        $scheme = \core_text::strtolower((string)($parts['scheme'] ?? 'https'));
        $authority = self::normalise_external_authority($parts, $scheme);
        $path = self::normalise_external_path($parts);
        $query = self::normalise_external_query($parts);
        return $scheme . '://' . $authority . $path . ($query === '' ? '' : '?' . $query);
    }

    /**
     * Builds the canonical authority for an external media URL.
     *
     * @param array $parts Parsed URL parts containing the validated host and optional port.
     * @param string $scheme Lowercase URL scheme.
     * @return string Lowercase host with a non-default port when present.
     */
    private static function normalise_external_authority(array $parts, string $scheme): string {
        $host = \core_text::strtolower((string)$parts['host']);
        $port = isset($parts['port']) ? (int)$parts['port'] : 0;
        $isdefaultport = ($scheme === 'http' && $port === 80)
            || ($scheme === 'https' && $port === 443);

        return $port > 0 && !$isdefaultport ? $host . ':' . $port : $host;
    }

    /**
     * Builds the canonical path for an external media URL.
     *
     * @param array $parts Parsed URL parts.
     * @return string Non-empty path with repeated separators collapsed.
     */
    private static function normalise_external_path(array $parts): string {
        $path = (string)($parts['path'] ?? '/');
        return $path === '' ? '/' : (string)preg_replace('#/{2,}#', '/', $path);
    }

    /**
     * Builds the canonical query for an external media URL.
     *
     * @param array $parts Parsed URL parts.
     * @return string RFC 3986 query with top-level keys sorted, or an empty string.
     */
    private static function normalise_external_query(array $parts): string {
        if (empty($parts['query'])) {
            return '';
        }

        parse_str((string)$parts['query'], $queryparts);
        ksort($queryparts);
        return http_build_query($queryparts, '', '&', PHP_QUERY_RFC3986);
    }
}
