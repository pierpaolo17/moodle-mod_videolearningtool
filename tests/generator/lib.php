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

/**
 * Video Learning Tool test data generator.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Generator used by PHPUnit and Behat fixtures.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_videolearningtool_generator extends testing_module_generator {
    /**
     * Creates a Video Learning Tool activity for PHPUnit or Behat.
     *
     * @param mixed|null $record Activity properties accepted by the parent generator.
     * @param array|null $options Additional generator options.
     * @return stdClass The created activity record, including its course-module identifier.
     */
    public function create_instance(mixed $record = null, ?array $options = null) {
        global $DB, $USER;

        $record = (array)$record;
        $html5fixture = !empty($record['behathtml5fixture']);
        $providerfixture = strtolower(trim((string)($record['behatproviderfixture'] ?? '')));
        $linkedforumname = trim((string)($record['behatlinkedforum'] ?? ''));
        $emptyreactionfixture = !empty($record['behatemptyreactions']);
        unset(
            $record['behathtml5fixture'],
            $record['behatproviderfixture'],
            $record['behatlinkedforum'],
            $record['behatemptyreactions']
        );

        if ($html5fixture && $providerfixture !== '') {
            throw new coding_exception('Video Learning Tool Behat fixtures cannot combine HTML5 and provider doubles.');
        }
        if (!in_array($providerfixture, ['', 'youtube', 'vimeo'], true)) {
            throw new coding_exception('Unknown Video Learning Tool Behat provider fixture: ' . $providerfixture);
        }

        if ($html5fixture) {
            $record['videosource'] = 'upload';
            $record['durationseconds'] = $record['durationseconds'] ?? 60;
        } else if ($providerfixture === 'youtube') {
            $record['videosource'] = 'youtube';
            $record['youtubeurl'] = 'https://www.youtube.com/watch?v=VTBehat0001';
            $record['durationseconds'] = $record['durationseconds'] ?? 60;
        } else if ($providerfixture === 'vimeo') {
            $record['videosource'] = 'vimeo';
            $record['vimeourl'] = 'https://vimeo.com/987654321';
            $record['durationseconds'] = $record['durationseconds'] ?? 60;
        }

        $record += [
            'videosource' => 'youtube',
            'youtubeurl' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'durationseconds' => 120,
            'reactionsenabled' => 0,
            'studentnotesenabled' => 0,
            'bookmarksenabled' => 0,
        ];

        if ($linkedforumname !== '') {
            $forum = $DB->get_record('forum', [
                'course' => (int)$record['course'],
                'name' => $linkedforumname,
            ], '*', MUST_EXIST);
            $record['forumpostingenabled'] = 1;
            $record['linkedforumid'] = (int)$forum->id;
        }

        // Fixtures model a trusted administrator creating their requested configuration.
        // Production callbacks enforce permissions even when no Moodle form is supplied.
        $originaluser = $USER;
        \core\session\manager::set_user(get_admin());
        try {
            $instance = parent::create_instance($record, (array)$options);
        } finally {
            \core\session\manager::set_user($originaluser);
        }

        if ($html5fixture) {
            $context = context_module::instance((int)$instance->cmid);
            $encodedfixture = file_get_contents(dirname(__DIR__) . '/fixtures/behat-video.mp4.b64');
            $fixturecontent = is_string($encodedfixture) ? base64_decode($encodedfixture, true) : false;
            if ($fixturecontent === false) {
                throw new coding_exception('Invalid Video Learning Tool HTML5 Behat fixture.');
            }
            get_file_storage()->create_file_from_string([
                'contextid' => $context->id,
                'component' => 'mod_videolearningtool',
                'filearea' => 'videocontent',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => 'behat-video.mp4',
            ], $fixturecontent);
        }

        if (
            !empty($record['reactionsenabled'])
            && !$emptyreactionfixture
            && !$DB->record_exists('videolearningtool_react', [
                'videolearningtoolid' => $instance->id,
                'isdeleted' => 0,
            ])
        ) {
            $now = time();
            $DB->insert_record('videolearningtool_react', (object)[
                'videolearningtoolid' => $instance->id,
                'reactionkey' => 'behat_test_reaction',
                'label' => 'Test reaction',
                'description' => 'Deterministic reaction created by the Video Learning Tool test generator.',
                'icontype' => 'emoji',
                'iconvalue' => '👍',
                'requiredforcompletion' => 0,
                'sortorder' => 0,
                'isdeleted' => 0,
                'timecreated' => $now,
                'timemodified' => $now,
            ]);
        }

        return $instance;
    }
}
