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

use context_module;
use stdClass;

/**
 * Canonical helpers for Video Learning Tool custom completion configuration.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class completion_config {
    /** @var array<int, array<int, bool>> Required-reaction activity ids cached per course for this request. */
    private static array $requiredreactioncoursecache = [];

    /**
     * Returns active reaction ids explicitly required for completion.
     *
     * @param int $videolearningtoolid Activity instance id.
     * @return int[] Sorted reaction ids.
     */
    public static function required_reaction_ids(int $videolearningtoolid): array {
        global $DB;

        $records = $DB->get_records('videolearningtool_react', [
            'videolearningtoolid' => $videolearningtoolid,
            'requiredforcompletion' => 1,
            'isdeleted' => 0,
        ], 'sortorder ASC, id ASC', 'id');

        return array_map('intval', array_keys($records));
    }

    /**
     * Evaluate enabled reaction rules before the activity's AND/OR completion policy.
     *
     * Disabled reactions contribute no checks. The all-types rule reads only active
     * definitions and is omitted when no active reaction types exist.
     *
     * @param stdClass $videolearningtool Activity instance.
     * @param array $reactionsummary Distinct reaction counts and ids for this learner.
     * @param array $requiredreactionids Individually required reaction ids.
     * @return array Individual active reaction checks in their original order.
     */
    public static function reaction_checks(
        stdClass $videolearningtool,
        array $reactionsummary,
        array $requiredreactionids
    ): array {
        global $DB;

        $reactionchecks = [];
        if (!empty($videolearningtool->reactionsenabled)) {
            if (!empty($videolearningtool->reactionsrequired) && !empty($videolearningtool->minreactions)) {
                $reactionchecks[] = $reactionsummary['uniquecount'] >= (int)$videolearningtool->minreactions;
            }
            foreach ($requiredreactionids as $reactionid) {
                $reactionchecks[] = in_array((int)$reactionid, $reactionsummary['uniqueids'], true);
            }
            if (!empty($videolearningtool->requireallreactiontypes)) {
                $allreactionids = array_map('intval', array_keys((array)$DB->get_records_menu('videolearningtool_react', [
                    'videolearningtoolid' => $videolearningtool->id,
                    'isdeleted' => 0,
                ], '', 'id,id')));
                if ($allreactionids) {
                    $matchingids = array_intersect($allreactionids, array_map('intval', $reactionsummary['uniqueids']));
                    $reactionchecks[] = count($matchingids) === count($allreactionids);
                }
            }
        }
        return $reactionchecks;
    }

    /**
     * Applies the configured AND/OR policy to a non-empty list of completion checks.
     *
     * Called once for enabled reaction conditions and again for all enabled
     * custom conditions. The caller handles an empty list separately so that
     * Moodle can fall back to page-view completion when no rule is enabled.
     *
     * @param bool[] $checks Enabled completion checks.
     * @param string $logic Completion policy; only "or" selects OR.
     * @return bool Whether the checks satisfy the policy.
     */
    public static function combine_checks(array $checks, string $logic): bool {
        if ($logic === 'or') {
            return in_array(true, $checks, true);
        }
        return !in_array(false, $checks, true);
    }

    /**
     * Returns whether the activity has at least one active Video Learning Tool custom rule.
     *
     * Reaction rules only participate while reactions are enabled. This prevents
     * stale required-reaction definitions from making an activity impossible to complete.
     *
     * @param stdClass $videolearningtool Activity instance.
     * @param bool|null $hasrequiredreactions Optional preloaded existence of an individually required reaction.
     * @return bool True when a custom completion condition is active.
     */
    public static function has_custom_rules(stdClass $videolearningtool, ?bool $hasrequiredreactions = null): bool {
        if (!empty($videolearningtool->completionpercent)) {
            return true;
        }
        if (!empty($videolearningtool->completionacknowledgement) && acknowledgement::is_enabled($videolearningtool)) {
            return true;
        }
        if (empty($videolearningtool->reactionsenabled)) {
            return false;
        }
        if (!empty($videolearningtool->reactionsrequired) && !empty($videolearningtool->minreactions)) {
            return true;
        }
        if (!empty($videolearningtool->requireallreactiontypes)) {
            return true;
        }
        if ($hasrequiredreactions === null) {
            $hasrequiredreactions = self::has_required_reactions((int)$videolearningtool->id);
        }
        return $hasrequiredreactions;
    }

    /**
     * Returns whether the activity has an active individually required reaction.
     *
     * @param int $videolearningtoolid Activity instance id.
     * @return bool True when at least one active reaction is individually required.
     */
    public static function has_required_reactions(int $videolearningtoolid): bool {
        global $DB;

        return $DB->record_exists('videolearningtool_react', [
            'videolearningtoolid' => $videolearningtoolid,
            'requiredforcompletion' => 1,
            'isdeleted' => 0,
        ]);
    }

    /**
     * Returns activity ids with individually required reactions, cached once per course/request.
     *
     * get_coursemodule_info() is called once per activity while rebuilding modinfo.
     * Preloading this set avoids an extra reaction query for every Video Learning Tool whose
     * only possible custom rule is an individually required reaction.
     *
     * @param int $courseid Course id.
     * @return array Set keyed by Video Learning Tool instance id.
     */
    public static function required_reaction_activity_set(int $courseid): array {
        global $DB;

        if (!array_key_exists($courseid, self::$requiredreactioncoursecache)) {
            $sql = "SELECT DISTINCT reaction.videolearningtoolid
                      FROM {videolearningtool_react} reaction
                      JOIN {videolearningtool} vt ON vt.id = reaction.videolearningtoolid
                     WHERE vt.course = :courseid
                       AND reaction.requiredforcompletion = 1
                       AND reaction.isdeleted = 0";
            $ids = array_map('intval', $DB->get_fieldset_sql($sql, ['courseid' => $courseid]));
            self::$requiredreactioncoursecache[$courseid] = array_fill_keys($ids, true);
        }
        return self::$requiredreactioncoursecache[$courseid];
    }

    /**
     * Clears the request-local required-reaction cache after reaction definitions change.
     *
     * @param int|null $courseid Course id, or null to clear all cached courses.
     */
    public static function reset_required_reaction_cache(?int $courseid = null): void {
        if ($courseid === null) {
            self::$requiredreactioncoursecache = [];
            return;
        }
        unset(self::$requiredreactioncoursecache[$courseid]);
    }

    /**
     * Returns human-readable descriptions of the active component conditions.
     *
     * @param stdClass $videolearningtool Activity instance.
     * @param context_module $context Module context used to format reaction labels.
     * @return string[] Active condition descriptions in display order.
     */
    public static function active_condition_descriptions(stdClass $videolearningtool, context_module $context): array {
        $descriptions = [];
        if (!empty($videolearningtool->completionpercent)) {
            $descriptions[] = get_string(
                'completiondetail:percent',
                'mod_videolearningtool',
                $videolearningtool->completionpercent
            );
        }

        $reactiondescriptions = self::reaction_condition_descriptions($videolearningtool, $context);
        if ($reactiondescriptions) {
            $reactionlogic = ($videolearningtool->completionlogic ?? 'and') === 'or'
                ? get_string('logicor', 'mod_videolearningtool')
                : get_string('logicand', 'mod_videolearningtool');
            $descriptions[] = get_string('completionreactionrules', 'mod_videolearningtool')
                . ' — ' . $reactionlogic . ': ' . implode('; ', $reactiondescriptions);
        }

        if (!empty($videolearningtool->completionacknowledgement) && acknowledgement::is_enabled($videolearningtool)) {
            $descriptions[] = get_string('completiondetail:acknowledgement', 'mod_videolearningtool');
        }

        return $descriptions;
    }

    /**
     * Returns descriptions for the enabled reaction-based completion conditions.
     *
     * @param stdClass $videolearningtool Activity instance.
     * @param context_module $context Module context used to format reaction labels.
     * @return string[] Active reaction-condition descriptions in display order.
     */
    private static function reaction_condition_descriptions(stdClass $videolearningtool, context_module $context): array {
        global $DB;

        if (empty($videolearningtool->reactionsenabled)) {
            return [];
        }

        $descriptions = [];
        if (!empty($videolearningtool->reactionsrequired) && !empty($videolearningtool->minreactions)) {
            $descriptions[] = get_string(
                'completiondetail:minreactions',
                'mod_videolearningtool',
                $videolearningtool->minreactions
            );
        }

        $required = $DB->get_records('videolearningtool_react', [
            'videolearningtoolid' => $videolearningtool->id,
            'requiredforcompletion' => 1,
            'isdeleted' => 0,
        ], 'sortorder ASC, id ASC', 'id,label');
        if ($required) {
            $labels = array_map(static function (stdClass $reaction) use ($context): string {
                return format_string($reaction->label, true, ['context' => $context]);
            }, array_values($required));
            $descriptions[] = get_string(
                'completiondetail:requiredreactions',
                'mod_videolearningtool',
                implode(', ', $labels)
            );
        }

        if (!empty($videolearningtool->requireallreactiontypes)) {
            $descriptions[] = get_string('completiondetail:allreactiontypes', 'mod_videolearningtool');
        }

        return $descriptions;
    }

    /**
     * Returns a stable signature for settings that can change persisted completion state.
     *
     * @param stdClass $videolearningtool Activity instance.
     * @return string SHA-256 configuration signature.
     */
    public static function signature(stdClass $videolearningtool): string {
        global $DB;

        $reactions = $DB->get_records('videolearningtool_react', [
            'videolearningtoolid' => $videolearningtool->id,
            'isdeleted' => 0,
        ], 'sortorder ASC, id ASC', 'id,requiredforcompletion');
        $activeids = [];
        $requiredids = [];
        foreach ($reactions as $reaction) {
            $activeids[] = (int)$reaction->id;
            if (!empty($reaction->requiredforcompletion)) {
                $requiredids[] = (int)$reaction->id;
            }
        }

        $payload = [
            'durationseconds' => (float)($videolearningtool->durationseconds ?? 0),
            'completionpercent' => (int)($videolearningtool->completionpercent ?? 0),
            'reactionsenabled' => empty($videolearningtool->reactionsenabled) ? 0 : 1,
            'reactionsrequired' => empty($videolearningtool->reactionsrequired) ? 0 : 1,
            'minreactions' => (int)($videolearningtool->minreactions ?? 0),
            'requireallreactiontypes' => empty($videolearningtool->requireallreactiontypes) ? 0 : 1,
            'completionlogic' => (string)($videolearningtool->completionlogic ?? 'and'),
            'acknowledgementenabled' => empty($videolearningtool->acknowledgementenabled) ? 0 : 1,
            'completionacknowledgement' => empty($videolearningtool->completionacknowledgement) ? 0 : 1,
            'acknowledgementhash' => acknowledgement::statement_hash($videolearningtool),
            'activeids' => $activeids,
            'requiredids' => $requiredids,
        ];

        return hash('sha256', json_encode($payload, JSON_UNESCAPED_SLASHES));
    }
}
