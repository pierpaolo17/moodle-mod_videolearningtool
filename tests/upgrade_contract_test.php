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

use advanced_testcase;
use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * Fresh-component schema and no-migration lifecycle contracts.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright 2026 videotrack contributors
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
final class upgrade_contract_test extends advanced_testcase {
    /**
     * The initial schema defines only the new component's seven table families.
     */
    public function test_install_schema_uses_distinct_table_and_owner_field_names(): void {
        global $CFG;

        require_once($CFG->libdir . '/ddllib.php');
        $schema = new \xmldb_file(__DIR__ . '/../db/install.xml');
        $this->assertTrue($schema->loadXMLStructure());
        $tables = $schema->getStructure()->getTables();
        $expected = ['videolearningtool', 'videolearningtool_seg', 'videolearningtool_state',
            'videolearningtool_integrity', 'videolearningtool_react', 'videolearningtool_reactev',
            'videolearningtool_acknowledge'];
        $this->assertSame($expected, array_values(array_map(static fn($table) => $table->getName(), $tables)));
        foreach ($tables as $table) {
            $this->assertLessThanOrEqual(\xmldb_table::NAME_MAX_LENGTH, strlen($table->getName()));
            if ($table->getName() !== 'videolearningtool') {
                $this->assertInstanceOf(\xmldb_field::class, $table->getField('videolearningtoolid'));
            }
        }
    }

    /**
     * Repeated initial hooks preserve activities and the other component's config.
     */
    public function test_initial_hooks_preserve_populated_data_and_other_component_settings(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $activity = $generator->create_module('videolearningtool', ['course' => $course->id]);
        // This is an intentional neighbouring-component sentinel, not an import.
        set_config('vlt_namespace_sentinel', 'preserve-old-component', 'mod_videotrack');
        $before = $DB->get_record('videolearningtool', ['id' => $activity->id], '*', MUST_EXIST);
        $reactions = $DB->get_records('videolearningtool_react', ['videolearningtoolid' => $activity->id], 'id');
        require_once(__DIR__ . '/../db/install.php');
        require_once(__DIR__ . '/../db/upgrade.php');
        $plugin = new \stdClass();
        require(__DIR__ . '/../version.php');
        for ($repeat = 0; $repeat < 2; $repeat++) {
            \xmldb_videolearningtool_install();
            $this->assertTrue(\xmldb_videolearningtool_upgrade((int)$plugin->version));
            $this->assertEquals($before, $DB->get_record('videolearningtool', ['id' => $activity->id], '*', MUST_EXIST));
            $this->assertEquals(
                $reactions,
                $DB->get_records('videolearningtool_react', ['videolearningtoolid' => $activity->id], 'id')
            );
            $this->assertSame('preserve-old-component', get_config('mod_videotrack', 'vlt_namespace_sentinel'));
        }
    }
}
