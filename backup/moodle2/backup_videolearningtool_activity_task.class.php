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
 * Video Learning Tool plugin file.
 *
 * @package   mod_videolearningtool
 * @copyright 2026 videotrack contributors
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/** @var stdClass $CFG Moodle configuration injected by the backup subsystem. */
require_once($CFG->dirroot . '/mod/videolearningtool/backup/moodle2/backup_videolearningtool_stepslib.php');

/**
 * Defines the backup task for Video Learning Tool activities.
 */
class backup_videolearningtool_activity_task extends backup_activity_task {
    /**
     * Define backup settings for the activity.
     */
    protected function define_my_settings() {
    }

    /**
     * Define backup steps for the activity.
     */
    protected function define_my_steps() {
        $this->add_step(
            new backup_videolearningtool_activity_structure_step('videolearningtool_structure', 'videolearningtool.xml')
        );
    }

    /**
     * Encode links to Video Learning Tool activity instances in backed up content.
     *
     * @param string $content Content to encode.
     * @return string Encoded content.
     */
    public static function encode_content_links($content) {
        global $CFG;
        $base = preg_quote($CFG->wwwroot, '/');
        $search = '/(' . $base . '\/mod\/videolearningtool\/view.php\?id=)([0-9]+)/';
        return preg_replace($search, '$@VIDEOLEARNINGTOOLVIEWBYID*$2@$', $content);
    }
}
