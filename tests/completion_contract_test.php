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

namespace mod_videolearningtool;

use advanced_testcase;
use mod_videolearningtool\local\acknowledgement;
use mod_videolearningtool\local\completion_config;
use mod_videolearningtool\local\tracker;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Completion integration contracts.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(acknowledgement::class)]
#[CoversClass(completion_config::class)]
#[CoversClass(tracker::class)]
final class completion_contract_test extends advanced_testcase {
    /**
     * Individually required reactions participate in custom completion only when reactions are enabled.
     */
    public function test_required_reactions_activate_custom_completion(): void {
        $instance = (object)[
            'id' => 101,
            'completionpercent' => 0,
            'completionacknowledgement' => 0,
            'acknowledgementenabled' => 0,
            'reactionsenabled' => 1,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
        ];

        $this->assertTrue(completion_config::has_custom_rules($instance, true));
        $instance->reactionsenabled = 0;
        $this->assertFalse(completion_config::has_custom_rules($instance, true));
    }

    /**
     * Composite Moodle completion preserves Video Learning Tool OR semantics for individually required reactions.
     */
    public function test_required_reaction_or_semantics_match_tracker(): void {
        $instance = (object)[
            'id' => 102,
            'completionpercent' => 0,
            'completionacknowledgement' => 0,
            'reactionsenabled' => 1,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
            'completionlogic' => 'or',
        ];
        $summary = ['uniquecount' => 1, 'uniqueids' => [10]];

        $this->assertTrue(tracker::completion_satisfied($instance, null, $summary, [10, 11]));
        $instance->completionlogic = 'and';
        $this->assertFalse(tracker::completion_satisfied($instance, null, $summary, [10, 11]));
    }

    /**
     * The all-types rule counts active definitions and ignores a deleted reaction.
     */
    public function test_all_reaction_types_check_uses_only_active_definitions(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->get_plugin_generator('mod_videolearningtool')->create_instance([
            'course' => $course->id,
            'reactionsenabled' => 1,
        ]);
        $first = $DB->get_record('videolearningtool_react', [
            'videolearningtoolid' => $activity->id,
            'isdeleted' => 0,
        ], '*', MUST_EXIST);
        $second = clone $first;
        unset($second->id);
        $second->reactionkey = 'all_types_second_reaction';
        $second->sortorder = (int)$first->sortorder + 1;
        $secondid = $DB->insert_record('videolearningtool_react', $second);
        $activity->requireallreactiontypes = 1;

        $summary = ['uniquecount' => 1, 'uniqueids' => [(int)$first->id]];
        $this->assertFalse(tracker::completion_satisfied($activity, null, $summary, []));

        $summary = ['uniquecount' => 2, 'uniqueids' => [(int)$first->id, (int)$secondid]];
        $this->assertTrue(tracker::completion_satisfied($activity, null, $summary, []));

        $DB->set_field('videolearningtool_react', 'isdeleted', 1, ['id' => $secondid]);
        $summary = ['uniquecount' => 1, 'uniqueids' => [(int)$first->id]];
        $this->assertTrue(tracker::completion_satisfied($activity, null, $summary, []));
    }

    /**
     * Disabled acknowledgement cannot leave a stale acknowledgement rule blocking completion.
     */
    public function test_disabled_acknowledgement_is_excluded_from_tracker_completion(): void {
        $instance = (object)[
            'id' => 104,
            'completionpercent' => 50,
            'completionacknowledgement' => 1,
            'acknowledgementenabled' => 0,
            'reactionsenabled' => 0,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
            'completionlogic' => 'and',
        ];
        $state = (object)['completionpercent' => 75, 'userid' => 7];

        $this->assertTrue(tracker::completion_satisfied(
            $instance,
            $state,
            ['uniquecount' => 0, 'uniqueids' => []],
            []
        ));
    }

    /**
     * Disabled reactions cannot leave stale reaction rules blocking completion.
     */
    public function test_disabled_reactions_are_excluded_from_tracker_completion(): void {
        $instance = (object)[
            'id' => 103,
            'completionpercent' => 50,
            'completionacknowledgement' => 0,
            'reactionsenabled' => 0,
            'reactionsrequired' => 1,
            'minreactions' => 2,
            'requireallreactiontypes' => 1,
            'completionlogic' => 'and',
        ];
        $state = (object)['completionpercent' => 75, 'userid' => 7];
        $summary = ['uniquecount' => 0, 'uniqueids' => []];

        $this->assertTrue(tracker::completion_satisfied($instance, $state, $summary, [10, 11]));
    }

    /**
     * Moodle cm_info and custom completion expose one composite rule backed by the tracker.
     */
    public function test_moodle_completion_uses_composite_rule_contract(): void {
        $root = dirname(__DIR__);
        $lib = file_get_contents($root . '/lib.php');
        $customcompletion = file_get_contents($root . '/classes/completion/custom_completion.php');

        $this->assertStringContainsString("customdata['customcompletionrules']", $lib);
        $this->assertStringContainsString('required_reaction_activity_set', $lib);
        $this->assertStringContainsString('custom_completion::RULE', $lib);
        $this->assertStringContainsString("public const RULE = 'videolearningtoolconditions';", $customcompletion);
        $this->assertStringContainsString('return [self::RULE];', $customcompletion);
        $this->assertStringContainsString('tracker::completion_satisfied(', $customcompletion);
    }

    /**
     * Form validation and locking include reaction-based completion inputs.
     */
    public function test_form_includes_required_reactions_in_completion_contract(): void {
        $source = file_get_contents(dirname(__DIR__) . '/mod_form.php');
        $validation = file_get_contents(dirname(__DIR__) . '/classes/local/form_validation.php');
        $settings = file_get_contents(dirname(__DIR__) . '/classes/local/form_reaction_settings.php');

        $this->assertIsString($source);
        $this->assertIsString($settings);
        $this->assertStringContainsString("(array)(\$data['reactionrequired'] ?? [])", $validation);
        $this->assertStringContainsString("\$mform->freeze('reactionrequired[' . \$i . ']');", $settings);
        $this->assertStringContainsString('form_reaction_settings::add_elements(', $source);
        $this->assertStringContainsString('$this->add_reaction_elements();', $source);
        $this->assertStringContainsString('form_reaction_settings::apply_completion_lock(', $source);
        $this->assertLessThan(
            strpos($source, '$this->add_reaction_elements();'),
            strpos($source, 'form_reaction_settings::add_elements(')
        );
        $this->assertLessThan(
            strpos($source, 'form_reaction_settings::apply_completion_lock('),
            strpos($source, '$this->add_reaction_elements();')
        );
        $this->assertStringContainsString('$suffix = $this->get_suffix();', $source);
        $this->assertStringContainsString("'completionreactionrules' . \$suffix", $source);
        $this->assertStringContainsString("'completionlogic' . \$suffix", $source);
        $completionguide = "\$completionreactionrules,\n";
        $completionguide .= "            '',\n";
        $completionguide .= "            get_string('completionreactionrules_desc'";
        $this->assertStringContainsString($completionguide, $source);
        $this->assertStringContainsString("'completionpercent' . \$suffix", $source);
        $this->assertStringNotContainsString('get_suffixed_name(', $source);
        $this->assertStringContainsString('parent::data_preprocessing($defaultvalues);', $source);
    }

    /**
     * Updating completion configuration triggers a full tracked-state recalculation.
     */
    public function test_instance_update_recalculates_changed_completion_configuration(): void {
        $root = dirname(__DIR__);
        $source = file_get_contents($root . '/lib.php');
        $configsource = file_get_contents($root . '/classes/local/completion_config.php');
        $acksource = file_get_contents($root . '/classes/local/acknowledgement.php');

        $this->assertIsString($source);
        $this->assertIsString($configsource);
        $this->assertIsString($acksource);
        $this->assertStringContainsString('completion_config::signature($previous)', $source);
        $this->assertStringContainsString('completion_config::signature($updated)', $source);
        $this->assertStringContainsString('$synchronisemoodle = empty($data->completionunlocked);', $source);
        $this->assertStringContainsString(
            'videolearningtool_recalculate_all_states((int)$data->id, $cm, 0, $synchronisemoodle);',
            $source
        );
        $this->assertStringContainsString('bool $synchronisemoodle = true', $source);
        $this->assertStringContainsString(
            "'acknowledgementhash' => acknowledgement::statement_hash(\$videolearningtool)",
            $configsource
        );
        $this->assertStringContainsString("'statementhash' => self::statement_hash(\$instance)", $acksource);
    }

    /**
     * Acknowledgement content and timing changes alter the canonical completion signature.
     */
    public function test_acknowledgement_policy_changes_completion_signature_behaviorally(): void {
        $this->resetAfterTest(true);

        $instance = (object)[
            'id' => 91001,
            'durationseconds' => 120,
            'completionpercent' => 80,
            'reactionsenabled' => 0,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
            'completionlogic' => 'and',
            'acknowledgementenabled' => 1,
            'completionacknowledgement' => 1,
            'acknowledgementtext' => '<p>Original statement</p>',
            'acknowledgementformat' => FORMAT_HTML,
            'acknowledgementtiming' => acknowledgement::TIMING_ANYTIME,
        ];

        $original = completion_config::signature($instance);
        $this->assertSame($original, completion_config::signature(clone $instance));

        $instance->acknowledgementtext = '<p>Updated statement</p>';
        $updatedtext = completion_config::signature($instance);
        $this->assertNotSame($original, $updatedtext);

        $instance->acknowledgementtext = '<p>Original statement</p>';
        $instance->acknowledgementtiming = acknowledgement::TIMING_VIDEO_END;
        $updatedtiming = completion_config::signature($instance);
        $this->assertNotSame($original, $updatedtiming);
    }

    /**
     * A disabled or empty acknowledgement definition cannot activate a phantom custom rule.
     */
    public function test_empty_acknowledgement_is_not_a_custom_rule(): void {
        $instance = (object)[
            'id' => 105,
            'completionpercent' => 0,
            'completionacknowledgement' => 1,
            'acknowledgementenabled' => 1,
            'acknowledgementtext' => '<p><br></p>',
            'reactionsenabled' => 0,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
        ];

        $this->assertFalse(completion_config::has_custom_rules($instance, false));
    }

    /**
     * Moodle completion can evaluate acknowledgement-only legacy data even when no state row exists yet.
     */
    public function test_completion_adapters_preserve_userid_without_state_row(): void {
        $root = dirname(__DIR__);
        $lib = file_get_contents($root . '/lib.php');
        $customcompletion = file_get_contents($root . '/classes/completion/custom_completion.php');

        $this->assertStringContainsString("'userid' => (int)\$userid", $lib);
        $this->assertStringContainsString("'userid' => \$this->userid", $customcompletion);
        $this->assertStringContainsString('tracker::completion_satisfied($instance, $state,', $customcompletion);
    }

    /**
     * Moodle sort order lists the composite rule together with every standard automatic condition.
     */
    public function test_custom_completion_sort_order_covers_standard_conditions(): void {
        $source = file_get_contents(dirname(__DIR__) . '/classes/completion/custom_completion.php');

        $this->assertStringContainsString("'completionview'", $source);
        $this->assertStringContainsString("'completionusegrade'", $source);
        $this->assertStringContainsString("'completionpassgrade'", $source);
        $this->assertStringContainsString('self::RULE', $source);
    }

    /**
     * Reaction OR logic can satisfy completion as an alternative to viewing percentage.
     */
    public function test_reaction_or_logic_can_be_alternative_to_viewing_percentage(): void {
        $instance = (object)[
            'id' => 106,
            'completionpercent' => 50,
            'completionacknowledgement' => 0,
            'reactionsenabled' => 1,
            'reactionsrequired' => 0,
            'minreactions' => 0,
            'requireallreactiontypes' => 0,
            'completionlogic' => 'or',
        ];
        $summary = ['uniquecount' => 1, 'uniqueids' => [10]];

        $this->assertTrue(tracker::completion_satisfied(
            $instance,
            (object)['completionpercent' => 25, 'userid' => 7],
            $summary,
            [10, 11]
        ));
        $this->assertFalse(tracker::completion_satisfied(
            $instance,
            (object)['completionpercent' => 25, 'userid' => 7],
            ['uniquecount' => 0, 'uniqueids' => []],
            [10, 11]
        ));
        $this->assertTrue(tracker::completion_satisfied(
            $instance,
            (object)['completionpercent' => 75, 'userid' => 7],
            ['uniquecount' => 0, 'uniqueids' => []],
            [10, 11]
        ));
    }

    /**
     * Moodle incomplete completion badges remain readable on Video Learning Tool pages.
     */
    public function test_activity_header_completion_badges_have_readable_contrast(): void {
        $source = file_get_contents(dirname(__DIR__) . '/styles.css');
        $this->assertIsString($source);

        $this->assertStringContainsString(
            '.path-mod-videolearningtool .activity-header .badge.bg-light.text-dark',
            $source
        );
        $this->assertStringContainsString('--bs-dark-rgb: 33, 37, 41;', $source);
        $this->assertStringContainsString('white-space: normal;', $source);
    }

    /**
     * Multiple Moodle completion items present the composite Video Learning Tool logic as a separate group label.
     */
    public function test_activity_header_groups_composite_completion_description_safely(): void {
        $root = dirname(__DIR__);
        $view = file_get_contents($root . '/view.php');
        $source = file_get_contents($root . '/amd/src/completion_requirements.js');
        $build = file_get_contents($root . '/amd/build/completion_requirements.min.js');
        $styles = file_get_contents($root . '/styles.css');

        $this->assertIsString($view);
        $this->assertIsString($source);
        $this->assertIsString($build);
        $this->assertIsString($styles);
        $this->assertStringContainsString("'mod_videolearningtool/completion_requirements', 'init'", $view);
        $this->assertStringContainsString("'compositedescription' => get_string(", $view);
        $this->assertStringContainsString('directListItems(list).length < 2', $source);
        $this->assertStringContainsString("heading.textContent = config.logiclabel + ':';", $source);
        $this->assertStringContainsString('description.textContent = config.conditionsdescription;', $source);
        $this->assertStringNotContainsString('innerHTML', $source);
        $this->assertStringContainsString('define("mod_videolearningtool/completion_requirements"', $build);
        $this->assertStringContainsString(
            '.path-mod-videolearningtool [data-videolearningtool-completion-grouped="1"]',
            $styles
        );
        $this->assertStringNotContainsString(
            '[data-region="completionrequirements"][data-videolearningtool-completion-grouped="1"]',
            $styles
        );
        $this->assertStringContainsString('display: flex;', $styles);
        $this->assertStringContainsString('flex-direction: column;', $styles);
        $this->assertStringContainsString('align-items: flex-start;', $styles);
    }

    /**
     * Completion descriptions preserve display order and reaction logic after internal decomposition.
     */
    public function test_active_condition_descriptions_preserve_composite_contract(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_videolearningtool');
        $activity = $generator->create_instance([
            'course' => $course->id,
            'name' => 'Composite completion descriptions',
            'reactionsenabled' => 1,
        ]);
        $reaction = $DB->get_record('videolearningtool_react', [
            'videolearningtoolid' => $activity->id,
            'isdeleted' => 0,
        ], '*', MUST_EXIST);
        $reaction->label = 'Required reaction';
        $reaction->requiredforcompletion = 1;
        $DB->update_record('videolearningtool_react', $reaction);

        $activity->completionpercent = 80;
        $activity->completionacknowledgement = 0;
        $activity->reactionsrequired = 1;
        $activity->minreactions = 2;
        $activity->requireallreactiontypes = 1;
        $activity->completionlogic = 'or';
        $context = \context_module::instance((int)$activity->cmid);

        $reactionconditions = [
            get_string('completiondetail:minreactions', 'mod_videolearningtool', 2),
            get_string('completiondetail:requiredreactions', 'mod_videolearningtool', 'Required reaction'),
            get_string('completiondetail:allreactiontypes', 'mod_videolearningtool'),
        ];
        $this->assertSame([
            get_string('completiondetail:percent', 'mod_videolearningtool', 80),
            get_string('completionreactionrules', 'mod_videolearningtool')
                . ' — ' . get_string('logicor', 'mod_videolearningtool') . ': ' . implode('; ', $reactionconditions),
        ], completion_config::active_condition_descriptions($activity, $context));
    }
}
