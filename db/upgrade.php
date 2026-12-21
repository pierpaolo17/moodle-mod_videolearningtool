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

/**
 * Upgrade entry point for the independent Video Learning Tool component.
 *
 * @package    mod_videolearningtool
 * @copyright 2026 videotrack contributors
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade Video Learning Tool activity settings.
 *
 * No versions of this component existed before 1.0.0. Fresh installation uses
 * install.xml and does not migrate another plugin's tables or configuration.
 *
 * @param int $oldversion Previously installed version of this component.
 * @return bool True after all applicable steps have completed.
 */
function xmldb_videolearningtool_upgrade(int $oldversion): bool {
    global $DB;

    if ($oldversion < 2026121101) {
        $manager = $DB->get_manager();
        $table = new xmldb_table('videolearningtool');
        $fields = [
            new xmldb_field('ackposition', XMLDB_TYPE_INTEGER, 1, null, XMLDB_NOTNULL, null, 0),
            new xmldb_field('teachervisibility', XMLDB_TYPE_INTEGER, 1, null, XMLDB_NOTNULL, null, 0),
            new xmldb_field('teachercontent', XMLDB_TYPE_TEXT, null, null, null, null, null),
            new xmldb_field('teachercontentformat', XMLDB_TYPE_INTEGER, 4, null, XMLDB_NOTNULL, null, 1),
        ];
        foreach ($fields as $field) {
            if (!$manager->field_exists($table, $field)) {
                $manager->add_field($table, $field);
            }
        }
        upgrade_mod_savepoint(true, 2026121101, 'videolearningtool');
    }
    if ($oldversion < 2026121500) {
        upgrade_mod_savepoint(true, 2026121500, 'videolearningtool');
    }
    return true;
}
