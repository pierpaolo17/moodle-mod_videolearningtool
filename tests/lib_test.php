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
use PHPUnit\Framework\Attributes\CoversFunction;

/**
 * Minimal PHPUnit coverage for the videolearningtool module callbacks.
 *
 * These tests intentionally exercise stable, side-effect-free callbacks first
 * so they can act as a safe baseline before deeper Moodle integration tests are
 * added in later 1.3.x-dev patches.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('videolearningtool_supports')]
#[CoversFunction('videolearningtool_process_player_behavior_fields')]
#[CoversFunction('videolearningtool_process_captions_fields')]
#[CoversFunction('videolearningtool_process_video_fields')]
#[CoversFunction('videolearningtool_save_uploaded_video')]
#[CoversFunction('videolearningtool_save_poster_image')]
#[CoversFunction('videolearningtool_get_upload_url')]
#[CoversFunction('videolearningtool_get_module_context_from_data')]
#[CoversFunction('videolearningtool_whitelist_record')]
#[CoversFunction('videolearningtool_is_valid_reaction_icon_class')]
#[CoversFunction('videolearningtool_build_reaction_definition_record')]
#[CoversFunction('videolearningtool_queue_reaction_icon_file_operation')]
#[CoversFunction('videolearningtool_apply_reaction_icon_file_operations')]
#[CoversFunction('videolearningtool_pluginfile_area_available')]
#[CoversFunction('videolearningtool_pluginfile_timed_text_available')]
#[CoversFunction('videolearningtool_pluginfile_find_file')]
#[CoversFunction('videolearningtool_pluginfile_content_allowed')]
final class lib_test extends advanced_testcase {
    /**
     * Load module callbacks under test.
     */
    protected function setUp(): void {
        parent::setUp();
        require_once(__DIR__ . '/../lib.php');
    }

    /**
     * Basic supported feature flags should remain stable across refactors.
     */
    public function test_supports_expected_core_features(): void {
        $this->assertTrue(\videolearningtool_supports(FEATURE_MOD_INTRO));
        $this->assertTrue(\videolearningtool_supports(FEATURE_SHOW_DESCRIPTION));
        $this->assertTrue(\videolearningtool_supports(FEATURE_COMPLETION_TRACKS_VIEWS));
        $this->assertTrue(\videolearningtool_supports(FEATURE_COMPLETION_HAS_RULES));
        $this->assertTrue(\videolearningtool_supports(FEATURE_BACKUP_MOODLE2));
        $this->assertTrue(\videolearningtool_supports(FEATURE_GRADE_HAS_GRADE));
    }

    /**
     * Group features are intentionally disabled for this activity.
     */
    public function test_groups_are_explicitly_not_supported(): void {
        $this->assertFalse(\videolearningtool_supports(FEATURE_GROUPS));
        $this->assertFalse(\videolearningtool_supports(FEATURE_GROUPINGS));
    }

    /**
     * Activity chooser metadata should remain predictable.
     */
    public function test_activity_chooser_metadata_is_reported(): void {
        $this->assertSame(MOD_ARCHETYPE_RESOURCE, \videolearningtool_supports(FEATURE_MOD_ARCHETYPE));
        $this->assertSame(MOD_PURPOSE_CONTENT, \videolearningtool_supports(FEATURE_MOD_PURPOSE));
    }

    /**
     * Unknown features should keep Moodle's default handling path.
     */
    public function test_unknown_feature_returns_null(): void {
        $this->assertNull(\videolearningtool_supports('mod_videolearningtool_unknown_feature'));
    }

    /**
     * Font Awesome reactions accept one icon name plus the reviewed decorator subset.
     */
    public function test_reaction_icon_class_validation_preserves_allowlist(): void {
        $valid = [
            'fa-solid fa-heart',
            'far fa-thumbs-up fa-fw',
            'fab fa-github fa-2xl',
            '  fa fa-star fa-spin  ',
        ];
        foreach ($valid as $value) {
            $this->assertTrue(\videolearningtool_is_valid_reaction_icon_class($value), $value);
        }

        $invalid = [
            '',
            'fa-solid',
            'fa-heart fa-star',
            'fa-solid fa-heart fa-fw fa-spin fa-lg',
            'fa-solid fa-heart<script>',
            'FA-SOLID FA-HEART',
            'fa-a',
            str_repeat('a', 161),
        ];
        foreach ($invalid as $value) {
            $this->assertFalse(\videolearningtool_is_valid_reaction_icon_class($value), $value);
        }
    }

    /**
     * Saved reaction definitions keep their form order and reject unsafe icon values.
     */
    public function test_reaction_definition_record_keeps_icon_and_completion_boundaries(): void {
        $data = (object)[
            'reactiondescription' => ['  First reaction  ', '  Second reaction  '],
            'reactionicontype' => ['fa', 'file'],
            'reactioniconvalue' => ['fa-solid fa-heart fa-star', 'untrusted-file-name.svg'],
            'reactionrequired' => [1, 0],
        ];

        $first = \videolearningtool_build_reaction_definition_record(17, $data, 0, 'Like', 1, 123);
        $this->assertSame('fa-regular fa-circle', $first->iconvalue);
        $this->assertSame('First reaction', $first->description);
        $this->assertSame(1, $first->requiredforcompletion);
        $this->assertSame(1, $first->sortorder);
        $this->assertSame(17, $first->videolearningtoolid);

        $second = \videolearningtool_build_reaction_definition_record(17, $data, 1, 'Like', 2, 123);
        $this->assertSame('file', $second->icontype);
        $this->assertSame('', $second->iconvalue);
        $this->assertSame(0, $second->requiredforcompletion);
        $this->assertNotSame($first->reactionkey, $second->reactionkey);
    }

    /**
     * Switching away from an uploaded icon clears its old file after commit;
     * an untouched file picker does not erase the existing uploaded icon.
     */
    public function test_reaction_icon_file_operations_preserve_missing_draft_and_clear_on_switch(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $context = \context_module::instance((int)$activity->cmid);
        $fs = get_file_storage();
        $fs->create_file_from_string([
            'contextid' => $context->id,
            'component' => 'mod_videolearningtool',
            'filearea' => 'reactionicon',
            'itemid' => 47,
            'filepath' => '/',
            'filename' => 'reaction.png',
        ], 'not-processed-image');

        $fileops = [];
        \videolearningtool_queue_reaction_icon_file_operation((object)[], 0, 47, 'file', $context, $fileops);
        $this->assertSame([], $fileops);
        $this->assertTrue($fs->file_exists($context->id, 'mod_videolearningtool', 'reactionicon', 47, '/', 'reaction.png'));

        \videolearningtool_queue_reaction_icon_file_operation((object)[], 0, 47, 'emoji', $context, $fileops);
        \videolearningtool_apply_reaction_icon_file_operations($fileops);
        $this->assertFalse($fs->file_exists($context->id, 'mod_videolearningtool', 'reactionicon', 47, '/', 'reaction.png'));
    }

    /**
     * Uploaded media and timed text remain hidden unless the activity enables their areas.
     */
    public function test_file_serving_respects_activity_source_and_timed_text_settings(): void {
        global $DB;

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $cm = (object)['instance' => (int)$activity->id];

        $this->assertFalse(\videolearningtool_pluginfile_area_available($cm, 'videocontent'));
        $this->assertFalse(\videolearningtool_pluginfile_area_available($cm, 'subtitles'));

        $DB->set_field('videolearningtool', 'videosource', 'upload', ['id' => $activity->id]);
        $DB->set_field('videolearningtool', 'captions', 0, ['id' => $activity->id]);
        $DB->set_field('videolearningtool', 'showtranscript', 0, ['id' => $activity->id]);
        $DB->set_field('videolearningtool', 'showchapters', 0, ['id' => $activity->id]);
        $this->assertTrue(\videolearningtool_pluginfile_area_available($cm, 'videocontent'));
        $this->assertFalse(\videolearningtool_pluginfile_area_available($cm, 'subtitles'));
        $this->assertFalse(\videolearningtool_pluginfile_area_available($cm, 'transcripts'));
        $this->assertFalse(\videolearningtool_pluginfile_area_available($cm, 'chapters'));

        $DB->set_field('videolearningtool', 'captions', 1, ['id' => $activity->id]);
        $DB->set_field('videolearningtool', 'showtranscript', 1, ['id' => $activity->id]);
        $DB->set_field('videolearningtool', 'showchapters', 1, ['id' => $activity->id]);
        $this->assertTrue(\videolearningtool_pluginfile_area_available($cm, 'subtitles'));
        $this->assertTrue(\videolearningtool_pluginfile_area_available($cm, 'transcripts'));
        $this->assertTrue(\videolearningtool_pluginfile_area_available($cm, 'chapters'));
    }

    /**
     * Stored uploads reject unsafe extensions, wrong media types and invalid VTT contents.
     */
    public function test_file_serving_checks_stored_file_content_before_delivery(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $context = \context_module::instance((int)$activity->cmid);
        $fs = get_file_storage();
        $files = [
            ['safe.png', 'image/png', 'image', true, 'posterimage'],
            ['unsafe.svg', 'image/svg+xml', 'image', false, 'posterimage'],
            ['wrong.png', 'text/plain', 'text', false, 'posterimage'],
            ['valid.vtt', 'text/vtt', "WEBVTT\n\n00:00.000 --> 00:01.000\nText", true, 'transcripts'],
            ['invalid.vtt', 'text/vtt', 'not a VTT', false, 'transcripts'],
        ];
        foreach ($files as [$name, $mimetype, $content, $expected, $area]) {
            $fs->create_file_from_string([
                'contextid' => $context->id,
                'component' => 'mod_videolearningtool',
                'filearea' => $area,
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $name,
                'mimetype' => $mimetype,
            ], $content);
            $file = \videolearningtool_pluginfile_find_file($context, $area, [0, $name]);
            $this->assertInstanceOf(\stored_file::class, $file);
            $this->assertSame($expected, \videolearningtool_pluginfile_content_allowed($area, $file), $name);
        }
        $this->assertFalse(\videolearningtool_pluginfile_find_file($context, 'posterimage', [0]));
    }

    /**
     * Video-source normalisation accepts only the Moodle form contract or null.
     */
    public function test_video_field_processing_rejects_unknown_form_objects(): void {
        $this->expectException(\coding_exception::class);
        \videolearningtool_process_video_fields((object)['videosource' => 'upload'], new \stdClass());
    }

    /**
     * File saves can resolve the module context from the persisted instance id.
     */
    public function test_uploaded_files_resolve_context_without_coursemodule_form_field(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videolearningtool', ['course' => $course->id]);
        $usercontext = \context_user::instance((int)$user->id);
        $fs = get_file_storage();

        $videodraftid = file_get_unused_draft_itemid();
        $fs->create_file_from_string([
            'contextid' => $usercontext->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $videodraftid,
            'filepath' => '/',
            'filename' => 'video.mp4',
        ], 'video');
        \videolearningtool_save_uploaded_video((int)$activity->id, (object)[
            'course' => $course->id,
            'videofile' => $videodraftid,
        ]);

        $posterdraftid = file_get_unused_draft_itemid();
        $fs->create_file_from_string([
            'contextid' => $usercontext->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $posterdraftid,
            'filepath' => '/',
            'filename' => 'poster.png',
        ], 'poster');
        \videolearningtool_save_poster_image((int)$activity->id, (object)[
            'course' => $course->id,
            'posterimage' => $posterdraftid,
        ]);

        $context = \context_module::instance((int)$activity->cmid);
        $this->assertTrue($fs->file_exists($context->id, 'mod_videolearningtool', 'videocontent', 0, '/', 'video.mp4'));
        $this->assertTrue($fs->file_exists($context->id, 'mod_videolearningtool', 'posterimage', 0, '/', 'poster.png'));
    }

    /**
     * Uploaded-media URLs are returned only for the matching activity instance.
     */
    public function test_upload_url_rejects_course_module_instance_mismatch(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('videolearningtool', [
            'course' => $course->id,
            'behathtml5fixture' => 1,
        ]);

        $this->assertInstanceOf(
            \moodle_url::class,
            \videolearningtool_get_upload_url((int)$activity->id, (int)$activity->cmid)
        );
        $this->assertNull(\videolearningtool_get_upload_url((int)$activity->id + 1, (int)$activity->cmid));
    }

    /**
     * The instance bookmark checkbox must be persisted as a strict boolean field.
     */
    public function test_player_behavior_fields_normalise_bookmark_setting(): void {
        $disabled = (object)[];
        \videolearningtool_process_player_behavior_fields($disabled);
        $this->assertSame(0, $disabled->bookmarksenabled);
        $this->assertSame(0, $disabled->studentnotesenabled);

        $enabled = (object)[
            'bookmarksenabled' => '1',
            'studentnotesenabled' => '1',
            'integrityindicatorsenabled' => '1',
            'pauseonfocusloss' => '1',
            'preventpictureinpicture' => '1',
            'randomfocuspauses' => '1',
        ];
        \videolearningtool_process_player_behavior_fields($enabled);
        $this->assertSame(1, $enabled->bookmarksenabled);
        $this->assertSame(1, $enabled->studentnotesenabled);
        $this->assertSame(1, $enabled->integrityindicatorsenabled);
        $this->assertSame(1, $enabled->pauseonfocusloss);
        $this->assertSame(1, $enabled->preventpictureinpicture);
        $this->assertSame(1, $enabled->randomfocuspauses);
    }

    /**
     * Provider transcript and chapter switches must survive caption normalisation.
     */
    public function test_caption_normalisation_preserves_provider_timed_text_settings(): void {
        $data = (object)[
            'videosource' => 'youtube',
            'captions' => 0,
            'captionslang' => '',
            'showtranscript' => 1,
            'showchapters' => 1,
        ];

        \videolearningtool_process_captions_fields($data);

        $this->assertSame(1, $data->showtranscript);
        $this->assertSame(1, $data->showchapters);
        $this->assertSame(0, $data->captions);
    }

    /**
     * Record whitelisting keeps table columns and discards form-only fields.
     */
    public function test_whitelist_record_discards_non_table_fields(): void {
        $record = \videolearningtool_whitelist_record((object)[
            'course' => 17,
            'name' => 'Whitelisted activity',
            'videofile' => 42,
        ]);

        $this->assertSame(17, $record->course);
        $this->assertSame('Whitelisted activity', $record->name);
        $this->assertFalse(property_exists($record, 'videofile'));
    }
}
