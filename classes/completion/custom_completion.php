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

namespace mod_videolearningtool\completion;

use context_module;
use core_completion\activity_custom_completion;
use mod_videolearningtool\local\completion_config;
use mod_videolearningtool\local\tracker;

/**
 * Composite custom completion rule for the Video Learning Tool activity module.
 *
 * Video Learning Tool combines enabled viewing, acknowledgement and reaction requirements
 * with the configured AND/OR completion logic. Reaction requirements are first
 * reduced to one reaction-group result using the same AND/OR choice, then that
 * result participates alongside viewing and acknowledgement. Moodle's base
 * activity_custom_completion class aggregates multiple custom rules with AND
 * semantics, so Video Learning Tool exposes one composite rule whose state is calculated
 * by the same tracker service used by runtime writes.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class custom_completion extends activity_custom_completion {
    /** Canonical Moodle custom-rule key for the composite Video Learning Tool condition. */
    public const RULE = 'videolearningtoolconditions';

    /**
     * Return the display order for custom completion rules.
     *
     * @return array
     */
    public function get_sort_order(): array {
        return [
            'completionview',
            self::RULE,
            'completionusegrade',
            'completionpassgrade',
        ];
    }

    /**
     * Return the list of custom completion rules implemented by the activity.
     *
     * @return array
     */
    public static function get_defined_custom_rules(): array {
        return [self::RULE];
    }

    /**
     * Return the completion state for the composite Video Learning Tool rule.
     *
     * @param string $rule The custom completion rule name.
     * @return int Completion state constant.
     */
    public function get_state(string $rule): int {
        global $DB;

        $this->validate_rule($rule);

        $instance = $DB->get_record('videolearningtool', ['id' => $this->cm->instance], '*', MUST_EXIST);
        $state = $DB->get_record('videolearningtool_state', [
            'videolearningtoolid' => $this->cm->instance,
            'userid' => $this->userid,
        ]);
        if (!$state) {
            $state = (object)[
                'userid' => $this->userid,
                'completionpercent' => 0,
            ];
        }
        $summary = !empty($instance->reactionsenabled)
            ? tracker::reaction_counts($this->cm->instance, $this->userid)
            : ['uniquecount' => 0, 'uniqueids' => []];
        $requiredreactionids = !empty($instance->reactionsenabled)
            ? completion_config::required_reaction_ids((int)$instance->id)
            : [];

        return tracker::completion_satisfied($instance, $state, $summary, $requiredreactionids)
            ? COMPLETION_COMPLETE
            : COMPLETION_INCOMPLETE;
    }

    /**
     * Return a human-readable description for the composite custom rule.
     *
     * @return array
     */
    public function get_custom_rule_descriptions(): array {
        $instance = $this->cm->get_instance_record();
        $context = context_module::instance($this->cm->id);
        $conditions = completion_config::active_condition_descriptions($instance, $context);
        if (!$conditions) {
            return [];
        }

        $logic = ($instance->completionlogic ?? 'and') === 'or'
            ? get_string('completiondetail:logicor', 'mod_videolearningtool')
            : get_string('completiondetail:logicand', 'mod_videolearningtool');
        return [
            self::RULE => get_string('completiondetail:videolearningtoolconditions', 'mod_videolearningtool', (object)[
                'logic' => $logic,
                'conditions' => implode('; ', $conditions),
            ]),
        ];
    }
}
