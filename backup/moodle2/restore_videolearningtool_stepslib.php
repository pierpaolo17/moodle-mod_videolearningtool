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

/**
 * Restores Video Learning Tool activity data and related user records.
 */
class restore_videolearningtool_activity_structure_step extends restore_activity_structure_step {
    /** @var int Original optional Forum reference, resolved after every activity is restored. */
    private int $linkedforumid = 0;

    /**
     * Define the restore structure for configuration, viewing, interaction, integrity and acknowledgement records.
     *
     * @return restore_path_element[]
     */
    protected function define_structure() {
        $paths = [
            new restore_path_element('videolearningtool', '/activity/videolearningtool'),
            new restore_path_element('videolearningtool_microsoft_identity', '/activity/videolearningtool/microsoft_identity'),
            new restore_path_element('videolearningtool_reaction', '/activity/videolearningtool/reactions/reaction'),
        ];

        if ($this->get_setting_value('userinfo')) {
            $paths[] = new restore_path_element('videolearningtool_segment', '/activity/videolearningtool/segments/segment');
            $paths[] = new restore_path_element('videolearningtool_state', '/activity/videolearningtool/states/state');
            $paths[] = new restore_path_element(
                'videolearningtool_reactionevent',
                '/activity/videolearningtool/reactionevents/reactionevent'
            );
            $paths[] = new restore_path_element(
                'videolearningtool_integrityevent',
                '/activity/videolearningtool/integrityevents/integrityevent'
            );
            $paths[] = new restore_path_element(
                'videolearningtool_acknowledgement',
                '/activity/videolearningtool/acknowledgements/acknowledgement'
            );
        }

        return $this->prepare_activity_structure($paths);
    }

    /**
     * Restore the main Video Learning Tool activity record.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool($data) {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/videolearningtool/lib.php');
        $data = (object)$data;
        $oldid = $data->id;
        // A raw parent field can never import a source site's OAuth binding.
        $data->microsoftreference = null;
        if (isset($data->loop) && !isset($data->loopenabled)) {
            $data->loopenabled = $data->loop;
        }
        unset($data->loop);
        $data->course = $this->get_courseid();
        $this->linkedforumid = !empty($data->forumpostingenabled) ? (int)($data->linkedforumid ?? 0) : 0;
        // A Forum later in the course has no mapping yet. Never store an old site's raw id.
        $data->forumpostingenabled = 0;
        $data->linkedforumid = 0;
        \mod_videolearningtool\local\random_pause_policy::normalise_overrides($data);
        $newitemid = $DB->insert_record('videolearningtool', videolearningtool_whitelist_record($data));
        $this->apply_activity_instance($newitemid);
        $this->set_mapping('videolearningtool', $oldid, $newitemid);
    }

    /**
     * Resolve the optional Forum after all activity mappings exist, including configuration-only copies.
     */
    protected function after_restore() {
        global $DB;

        if ($this->linkedforumid <= 0) {
            return;
        }
        $forumid = (int)$this->get_mappingid('forum', $this->linkedforumid, 0);
        if (
            $forumid <= 0 && $this->get_task()->is_samesite()
            && (int)$this->get_task()->get_old_courseid() === (int)$this->get_courseid()
        ) {
            // Duplicating only Video Learning Tool keeps the existing destination in the same course.
            $forumid = $this->linkedforumid;
        }
        if ($forumid > 0 && videolearningtool_is_compatible_forum((int)$this->get_courseid(), $forumid)) {
            $DB->update_record('videolearningtool', (object)[
                'id' => $this->get_new_parentid('videolearningtool'),
                'linkedforumid' => $forumid,
                'forumpostingenabled' => 1,
            ]);
        } else {
            $this->log(get_string('forum:restorelinkmissing', 'mod_videolearningtool'), backup::LOG_WARNING);
        }
    }

    /**
     * Retain the resource identity while requiring a deliberate local service binding.
     *
     * @param array|stdClass $data Portable scalar target fields.
     */
    protected function process_videolearningtool_microsoft_identity($data) {
        global $DB;

        $value = \mod_videolearningtool\local\microsoft_activity_reference::from_backup((array)$data);
        $DB->set_field('videolearningtool', 'microsoftreference', $value, ['id' => $this->get_new_parentid('videolearningtool')]);
    }

    /**
     * Restore a configured reaction.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_reaction($data) {
        global $DB;
        $data = (object)$data;
        $oldid = (int)$data->id;
        $timecreated = (int)($data->timecreated ?? time());
        $icontype = clean_param($data->icontype ?? 'emoji', PARAM_ALPHANUMEXT);
        if (!in_array($icontype, ['emoji', 'file', 'fa', 'text'], true)) {
            $icontype = 'emoji';
        }
        $record = (object)[
            'videolearningtoolid' => $this->get_new_parentid('videolearningtool'),
            'reactionkey' => clean_param($data->reactionkey ?? '', PARAM_ALPHANUMEXT),
            'label' => clean_param($data->label ?? '', PARAM_TEXT),
            'description' => clean_param($data->description ?? '', PARAM_TEXT),
            'icontype' => $icontype,
            'iconvalue' => clean_param($data->iconvalue ?? '', PARAM_TEXT),
            'requiredforcompletion' => empty($data->requiredforcompletion) ? 0 : 1,
            'sortorder' => (int)($data->sortorder ?? 0),
            'isdeleted' => empty($data->isdeleted) ? 0 : 1,
            'timecreated' => $timecreated,
            'timemodified' => (int)($data->timemodified ?? time()),
        ];
        $newitemid = $DB->insert_record('videolearningtool_react', $record);
        $this->set_mapping('videolearningtool_react', $oldid, $newitemid, true);
    }

    /**
     * Restore one user playback segment.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_segment($data) {
        global $DB;
        $data = (object)$data;
        $oldid = (int)($data->id ?? 0);
        $timecreated = (int)($data->timecreated ?? time());
        if (
            (int)($data->userid ?? 0) <= 0
            || !\mod_videolearningtool\local\privacy_manager::timestamp_is_retained($timecreated)
        ) {
            return;
        }
        $data->videolearningtoolid = $this->get_new_parentid('videolearningtool');
        $data->courseid = $this->get_courseid();
        $data->cmid = $this->get_restored_cmid();
        $mappeduserid = $this->get_mappingid('user', $data->userid);
        if (empty($mappeduserid)) {
            return;
        }
        $data->userid = $mappeduserid;
        $requestid = !empty($data->requestid)
            ? substr(clean_param((string)$data->requestid, PARAM_ALPHANUMEXT), 0, 64)
            : '';
        if ($requestid === '') {
            $requestid = 'restore' . substr(hash('sha256', implode(':', [
                $oldid,
                (int)$data->videolearningtoolid,
                (int)($data->userid ?? 0),
                (string)($data->sessionid ?? ''),
                (float)($data->videotimestart ?? 0.0),
                (float)($data->videotimeend ?? 0.0),
                (string)($data->endreason ?? ''),
                (int)($data->timecreated ?? 0),
            ])), 0, 57);
        }
        $record = (object)[
            'videolearningtoolid' => (int)$data->videolearningtoolid,
            'courseid' => (int)$data->courseid,
            'cmid' => (int)$data->cmid,
            'userid' => (int)($data->userid ?? 0),
            'videoid' => clean_param($data->videoid ?? '', PARAM_ALPHANUMEXT),
            'sessionid' => clean_param($data->sessionid ?? '', PARAM_ALPHANUMEXT),
            'requestid' => $requestid,
            'wallclockstart' => (int)($data->wallclockstart ?? 0),
            'wallclockend' => (int)($data->wallclockend ?? 0),
            'videotimestart' => (float)($data->videotimestart ?? 0.0),
            'videotimeend' => (float)($data->videotimeend ?? 0.0),
            'playbackrate' => (float)($data->playbackrate ?? 1.0),
            'endreason' => clean_param($data->endreason ?? 'unknown', PARAM_ALPHANUMEXT),
            'servervalidated' => (int)($data->servervalidated ?? 0),
            'timecreated' => $timecreated,
        ];
        $newitemid = $DB->insert_record('videolearningtool_seg', $record);
        if ($oldid > 0) {
            $this->set_mapping('videolearningtool_seg', $oldid, $newitemid, true);
        }
    }

    /**
     * Restore one persisted user playback state.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_state($data) {
        // Aggregate state is derived data. Backups created by 1.6.33 and later do
        // not contain it; older state rows are ignored and rebuilt after restore
        // from retained server-validated segments and completion inputs.
        unset($data);
    }

    /**
     * Restore one user reaction or note event.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_reactionevent($data) {
        global $DB;
        $data = (object)$data;
        if (\mod_videolearningtool\local\personal_item::is_deleted($data)) {
            return;
        }
        $oldid = (int)($data->id ?? 0);
        $timecreated = (int)($data->timecreated ?? time());
        if (
            (int)($data->userid ?? 0) <= 0
            || !\mod_videolearningtool\local\privacy_manager::timestamp_is_retained($timecreated)
        ) {
            return;
        }
        $data->videolearningtoolid = $this->get_new_parentid('videolearningtool');
        $data->courseid = $this->get_courseid();
        $data->cmid = $this->get_restored_cmid();
        $mappeduserid = $this->get_mappingid('user', $data->userid);
        if (empty($mappeduserid)) {
            return;
        }
        $data->userid = $mappeduserid;
        $transaction = null;
        if (!empty($data->reactionid)) {
            $oldreactionid = (int)$data->reactionid;
            $mappedreactionid = $this->get_mappingid('videolearningtool_react', $oldreactionid);
            if (empty($mappedreactionid)) {
                $transaction = $DB->start_delegated_transaction();
                $mappedreactionid = $this->restore_missing_reaction($data, $oldreactionid, $timecreated);
            }
            $data->reactionid = $mappedreactionid;
        }
        $record = (object)[
            'videolearningtoolid' => (int)$data->videolearningtoolid,
            'courseid' => (int)$data->courseid,
            'cmid' => (int)$data->cmid,
            'userid' => (int)($data->userid ?? 0),
            'videoid' => clean_param($data->videoid ?? '', PARAM_ALPHANUMEXT),
            'sessionid' => clean_param($data->sessionid ?? '', PARAM_ALPHANUMEXT),
            'reactionid' => (int)($data->reactionid ?? 0),
            'reactionkey' => clean_param($data->reactionkey ?? '', PARAM_ALPHANUMEXT),
            'reactionlabel' => clean_param($data->reactionlabel ?? '', PARAM_TEXT),
            'reactiondesc' => clean_param($data->reactiondesc ?? '', PARAM_TEXT),
            'notetext' => clean_param($data->notetext ?? '', PARAM_TEXT),
            'notetype' => clean_param($data->notetype ?? '', PARAM_ALPHANUMEXT),
            'videotime' => (float)($data->videotime ?? 0.0),
            'playbackrate' => (float)($data->playbackrate ?? 1.0),
            'isdeleted' => empty($data->isdeleted) ? 0 : 1,
            'timecreated' => $timecreated,
            'timemodified' => (int)($data->timemodified ?? time()),
        ];
        $newitemid = $DB->insert_record('videolearningtool_reactev', $record);
        if ($oldid > 0) {
            $this->set_mapping('videolearningtool_reactev', $oldid, $newitemid, true);
        }
        if ($transaction !== null) {
            $transaction->allow_commit();
        }
    }

    /**
     * Create a hidden reaction for an event whose original reaction was omitted from the backup.
     *
     * The caller starts the delegated transaction before invoking this fallback.
     *
     * @param stdClass $data Restored event data with its new parent id.
     * @param int $oldreactionid Original reaction id.
     * @param int $timecreated Original event creation time.
     * @return int New reaction id.
     */
    private function restore_missing_reaction(stdClass $data, int $oldreactionid, int $timecreated): int {
        global $DB;

        // Normally all referenced reactions are backed up. Preserve the historical
        // relation for malformed or partial backups instead of storing reactionid = 0.
        $this->log(get_string('restore_missing_reaction_mapping', 'mod_videolearningtool', $oldreactionid), backup::LOG_WARNING);
        $now = time();
        $placeholder = (object)[
            'videolearningtoolid' => $data->videolearningtoolid,
            'reactionkey' => !empty($data->reactionkey)
                ? clean_param($data->reactionkey, PARAM_ALPHANUMEXT)
                : ('restored_' . $oldreactionid),
            'label' => !empty($data->reactionlabel)
                ? clean_param($data->reactionlabel, PARAM_TEXT)
                : get_string('restore_placeholder_reaction', 'mod_videolearningtool'),
            'description' => !empty($data->reactiondesc)
                ? clean_param($data->reactiondesc, PARAM_TEXT)
                : '',
            'icontype' => 'emoji',
            'iconvalue' => '',
            'requiredforcompletion' => 0,
            'sortorder' => 9999,
            'isdeleted' => 1,
            'timecreated' => $timecreated,
            'timemodified' => $now,
        ];
        $mappedreactionid = $DB->insert_record('videolearningtool_react', $placeholder);
        $this->set_mapping('videolearningtool_react', $oldreactionid, $mappedreactionid, true);
        return (int)$mappedreactionid;
    }

    /**
     * Restore one privacy-safe integrity signal.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_integrityevent($data) {
        global $DB;
        $data = (object)$data;
        $oldid = (int)($data->id ?? 0);
        $userid = (int)($data->userid ?? 0);
        $timecreated = (int)($data->timecreated ?? time());
        if (
            $userid <= 0
            || !\mod_videolearningtool\local\privacy_manager::timestamp_is_retained($timecreated)
        ) {
            return;
        }
        $userid = (int)$this->get_mappingid('user', $userid, 0);
        if ($userid <= 0) {
            return;
        }
        $eventtype = clean_param($data->eventtype ?? '', PARAM_ALPHANUMEXT);
        if (!in_array($eventtype, \mod_videolearningtool\local\integrity::EVENT_TYPES, true)) {
            return;
        }
        $record = (object)[
            'videolearningtoolid' => (int)$this->get_new_parentid('videolearningtool'),
            'courseid' => (int)$this->get_courseid(),
            'cmid' => (int)$this->get_restored_cmid(),
            'userid' => $userid,
            'videoid' => clean_param($data->videoid ?? '', PARAM_ALPHANUMEXT),
            'sessionid' => clean_param($data->sessionid ?? '', PARAM_ALPHANUMEXT),
            'eventtype' => $eventtype,
            'videotime' => max(0.0, (float)($data->videotime ?? 0.0)),
            'timecreated' => $timecreated,
        ];
        $newitemid = $DB->insert_record('videolearningtool_integrity', $record);
        if ($oldid > 0) {
            $this->set_mapping('videolearningtool_integrity', $oldid, $newitemid, true);
        }
    }

    /**
     * Restore one versioned learner acknowledgement.
     *
     * @param array|stdClass $data Restored backup data.
     */
    protected function process_videolearningtool_acknowledgement($data) {
        global $DB;

        $data = (object)$data;
        $oldid = (int)($data->id ?? 0);
        $userid = (int)($data->userid ?? 0);
        $timeconfirmed = (int)($data->timeconfirmed ?? time());
        if (
            $userid <= 0
            || !\mod_videolearningtool\local\privacy_manager::timestamp_is_retained($timeconfirmed)
        ) {
            return;
        }
        $userid = (int)$this->get_mappingid('user', $userid, 0);
        if ($userid <= 0) {
            return;
        }
        $statementhash = strtolower(clean_param((string)($data->statementhash ?? ''), PARAM_ALPHANUM));
        if (strlen($statementhash) !== 64) {
            return;
        }
        $record = (object)[
            'videolearningtoolid' => (int)$this->get_new_parentid('videolearningtool'),
            'courseid' => (int)$this->get_courseid(),
            'cmid' => (int)$this->get_restored_cmid(),
            'userid' => $userid,
            'statementhash' => $statementhash,
            'instanceversion' => (int)($data->instanceversion ?? 0),
            'viewedseconds' => isset($data->viewedseconds) ? max(0.0, (float)$data->viewedseconds) : null,
            'viewedpercent' => isset($data->viewedpercent)
                ? min(100.0, max(0.0, (float)$data->viewedpercent))
                : null,
            'timeconfirmed' => $timeconfirmed,
        ];
        $newitemid = $DB->insert_record('videolearningtool_acknowledge', $record);
        if ($oldid > 0) {
            $this->set_mapping('videolearningtool_acknowledge', $oldid, $newitemid, true);
        }
    }

    /**
     * Return the new course module id created by the restore task.
     *
     * @return int
     */
    protected function get_restored_cmid(): int {
        return (int)$this->task->get_moduleid();
    }

    /**
     * Restore related files after the Video Learning Tool records are restored.
     *
     * Grade items are deliberately not created here. Moodle's common
     * restore_activity_grades_structure_step runs after this module-specific
     * step and restores the activity grade item from grades.xml. Creating it
     * here as well produces duplicate canonical grade_items during activity
     * duplication.
     */
    protected function after_execute() {
        $this->add_related_files('mod_videolearningtool', 'intro', null);
        $this->add_related_files('mod_videolearningtool', 'teachercontent', null);
        $this->add_related_files('mod_videolearningtool', 'reactionicon', 'videolearningtool_react');
        $this->add_related_files('mod_videolearningtool', 'videocontent', null);
        $this->add_related_files('mod_videolearningtool', 'subtitles', null);
        $this->add_related_files('mod_videolearningtool', 'transcripts', null);
        $this->add_related_files('mod_videolearningtool', 'chapters', null);
        $this->add_related_files('mod_videolearningtool', 'posterimage', null);
    }
}
