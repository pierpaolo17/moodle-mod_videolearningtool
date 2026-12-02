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
use coding_exception;
use PHPUnit\Framework\Attributes\CoversFunction;
use stdClass;

/**
 * PHPUnit coverage for side-effect-free helpers in locallib.php.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversFunction('videolearningtool_extract_videoid')]
#[CoversFunction('videolearningtool_extract_vimeo_id')]
#[CoversFunction('videolearningtool_parse_https_media_url')]
#[CoversFunction('videolearningtool_normalise_youtube_video_id')]
#[CoversFunction('videolearningtool_format_seconds')]
#[CoversFunction('videolearningtool_format_video_timestamp')]
#[CoversFunction('videolearningtool_parse_video_timestamp')]
#[CoversFunction('videolearningtool_parse_report_timestamp')]
#[CoversFunction('videolearningtool_get_config_int')]
#[CoversFunction('videolearningtool_get_playback_speeds')]
#[CoversFunction('videolearningtool_normalise_playback_speeds')]
#[CoversFunction('videolearningtool_effective_playback_rate_cap')]
#[CoversFunction('videolearningtool_cap_playback_speeds')]
#[CoversFunction('videolearningtool_ensure_normal_playback_speed')]
#[CoversFunction('videolearningtool_get_tracking_playback_speeds')]
#[CoversFunction('videolearningtool_parse_moodle_reaction_emoji_source')]
#[CoversFunction('videolearningtool_reaction_icon_picker')]
#[CoversFunction('videolearningtool_reaction_icon_picker_header')]
#[CoversFunction('videolearningtool_reaction_icon_picker_tabs')]
#[CoversFunction('videolearningtool_reaction_icon_picker_body')]
#[CoversFunction('videolearningtool_get_compatible_forum_types')]
#[CoversFunction('videolearningtool_build_replay_url')]
#[CoversFunction('videolearningtool_build_forum_subject')]
#[CoversFunction('videolearningtool_render_reaction_icon')]
#[CoversFunction('videolearningtool_get_reactions')]
#[CoversFunction('videolearningtool_get_all_reactions')]
final class locallib_test extends advanced_testcase {
    /**
     * Load helper functions under test.
     */
    protected function setUp(): void {
        parent::setUp();
        require_once(__DIR__ . '/../locallib.php');
    }

    /**
     * YouTube extraction accepts supported HTTPS URL shapes and rejects unsafe input.
     */
    public function test_extract_videoid_accepts_supported_youtube_urls(): void {
        $this->assertSame('AbCdEfGhIj1', \videolearningtool_extract_videoid('https://youtu.be/AbCdEfGhIj1'));
        $this->assertSame('AbCdEfGhIj1', \videolearningtool_extract_videoid('https://www.youtube.com/watch?v=AbCdEfGhIj1'));
        $this->assertSame('AbCdEfGhIj1', \videolearningtool_extract_videoid('https://youtube.com/embed/AbCdEfGhIj1'));
        $this->assertSame('AbCdEfGhIj1', \videolearningtool_extract_videoid('https://music.youtube.com/shorts/AbCdEfGhIj1'));
        $this->assertSame('AbCdEfGhIj1', \videolearningtool_extract_videoid('HTTPS://WWW.YOUTUBE.COM./watch?v=AbCdEfGhIj1'));

        $this->assertNull(\videolearningtool_extract_videoid('http://youtu.be/AbCdEfGhIj1'));
        $this->assertNull(\videolearningtool_extract_videoid("https://youtu.be/AbCdEfGhIj1\n"));
        $this->assertNull(\videolearningtool_extract_videoid('https://example.com/watch?v=AbCdEfGhIj1'));
        $this->assertNull(\videolearningtool_extract_videoid('https://youtu.be/not-valid'));
        $this->assertNull(\videolearningtool_extract_videoid('https://youtube.com/watch?v[]=AbCdEfGhIj1'));
    }

    /**
     * Vimeo extraction accepts supported HTTPS URL shapes and rejects unsafe input.
     */
    public function test_extract_vimeo_id_accepts_supported_vimeo_urls(): void {
        $this->assertSame('123456789', \videolearningtool_extract_vimeo_id('https://vimeo.com/123456789'));
        $this->assertSame('123456789', \videolearningtool_extract_vimeo_id('https://player.vimeo.com/video/123456789'));
        $this->assertSame('123456789', \videolearningtool_extract_vimeo_id('https://vimeo.com/channels/staffpicks/123456789'));
        $this->assertSame('123456789', \videolearningtool_extract_vimeo_id('HTTPS://WWW.VIMEO.COM./123456789'));

        $this->assertNull(\videolearningtool_extract_vimeo_id('http://vimeo.com/123456789'));
        $this->assertNull(\videolearningtool_extract_vimeo_id("https://vimeo.com/123456789\n"));
        $this->assertNull(\videolearningtool_extract_vimeo_id('https://example.com/123456789'));
        $this->assertNull(\videolearningtool_extract_vimeo_id('https://vimeo.com/not-a-number'));
    }

    /**
     * Human-readable time formatting clamps negative values and switches to hours when needed.
     */
    public function test_format_seconds_clamps_and_formats_duration(): void {
        $this->assertSame('00:00', \videolearningtool_format_seconds(-5));
        $this->assertSame('00:01', \videolearningtool_format_seconds(1.4));
        $this->assertSame('01:01', \videolearningtool_format_seconds(61));
        $this->assertSame('01:00:01', \videolearningtool_format_seconds(3601));
    }

    /**
     * Video timestamps use the total duration to keep one stable display format.
     */
    public function test_format_video_timestamp_uses_total_duration(): void {
        $this->assertSame('01:01', \videolearningtool_format_video_timestamp(61, 3599));
        $this->assertSame('00:01:01', \videolearningtool_format_video_timestamp(61, 3600));
        $this->assertSame('01:00:01', \videolearningtool_format_video_timestamp(3601, 7200));
    }

    /**
     * Video-time filters accept seconds, MM:SS and HH:MM:SS.
     */
    public function test_parse_video_timestamp_accepts_supported_formats(): void {
        $this->assertSame(90.0, \videolearningtool_parse_video_timestamp('90'));
        $this->assertSame(90.0, \videolearningtool_parse_video_timestamp('01:30'));
        $this->assertSame(3690.0, \videolearningtool_parse_video_timestamp('01:01:30'));
        $this->assertSame(62.0, \videolearningtool_parse_video_timestamp('1:2'));
        $this->assertSame(3723.0, \videolearningtool_parse_video_timestamp('1:2:3'));
        $this->assertSame(0.0, \videolearningtool_parse_video_timestamp('-10'));
        $this->assertNull(\videolearningtool_parse_video_timestamp(''));
        $this->assertNull(\videolearningtool_parse_video_timestamp('01:70'));
        $this->assertNull(\videolearningtool_parse_video_timestamp('1:99:00'));
        $this->assertNull(\videolearningtool_parse_video_timestamp('1::03'));
        $this->assertNull(\videolearningtool_parse_video_timestamp('1:2:3:4'));
    }

    /**
     * Report filters accept only MM:SS and HH:MM:SS durations.
     */
    public function test_parse_report_timestamp_requires_colon_format(): void {
        $this->assertSame(65.0, \videolearningtool_parse_report_timestamp('1:05'));
        $this->assertSame(3723.0, \videolearningtool_parse_report_timestamp('1:02:03'));
        $this->assertNull(\videolearningtool_parse_report_timestamp('65'));
        $this->assertNull(\videolearningtool_parse_report_timestamp('1:75'));
        $this->assertNull(\videolearningtool_parse_report_timestamp('text'));
    }

    /**
     * Bounded integer settings preserve explicit zero and clamp out-of-range values.
     */
    public function test_get_config_int_preserves_zero_and_clamps_values(): void {
        $this->resetAfterTest();

        set_config('testint', '0', 'mod_videolearningtool');
        $this->assertSame(0, \videolearningtool_get_config_int('testint', 10, 0, 100));

        set_config('testint', '500', 'mod_videolearningtool');
        $this->assertSame(100, \videolearningtool_get_config_int('testint', 10, 0, 100));

        set_config('testint', 'notnumeric', 'mod_videolearningtool');
        $this->assertSame(10, \videolearningtool_get_config_int('testint', 10, 0, 100));
    }

    /**
     * Invalid helper bounds should fail loudly for developers.
     */
    public function test_get_config_int_rejects_invalid_bounds(): void {
        $this->expectException(coding_exception::class);
        \videolearningtool_get_config_int('testint', 10, 100, 0);
    }

    /**
     * Instance playback speeds override site defaults and remain capped by the site maximum.
     */
    public function test_get_playback_speeds_filters_and_applies_site_cap(): void {
        $this->resetAfterTest();
        set_config('maxplaybackrate', '150', 'mod_videolearningtool');

        $videolearningtool = new stdClass();
        $videolearningtool->playbackspeeds = '2, 1.5, 1, 0, invalid, 4.5';

        $this->assertSame([1.0, 1.5], \videolearningtool_get_playback_speeds($videolearningtool));

        $videolearningtool->maxplaybackrate = 125;
        $this->assertSame([1.0], \videolearningtool_get_playback_speeds($videolearningtool));

        $videolearningtool->allowplaybackratechange = 0;
        $this->assertSame([1.0], \videolearningtool_get_playback_speeds($videolearningtool));
    }

    /**
     * Playback helper stages preserve defaults, filtering, caps and mandatory normal speed.
     */
    public function test_playback_speed_helper_stages_are_deterministic(): void {
        $this->resetAfterTest();
        set_config('maxplaybackrate', '175', 'mod_videolearningtool');

        $this->assertSame([0.75, 1.0, 1.25, 1.5, 2.0], \videolearningtool_normalise_playback_speeds(''));
        $this->assertSame([0.75, 1.0, 1.25, 1.5, 2.0], \videolearningtool_normalise_playback_speeds('0'));
        $this->assertSame([1.0], \videolearningtool_normalise_playback_speeds('0,invalid,5'));
        $this->assertSame([0.5, 1.0], \videolearningtool_normalise_playback_speeds('1,0.5,1'));

        $videolearningtool = (object)['maxplaybackrate' => 125];
        $this->assertSame(1.25, \videolearningtool_effective_playback_rate_cap($videolearningtool));
        $this->assertSame([0.75, 1.0, 1.25], \videolearningtool_cap_playback_speeds([0.75, 1.0, 1.25, 1.5], 1.25));
        $this->assertSame([0.5, 1.0], \videolearningtool_ensure_normal_playback_speed([0.5]));
    }

    /**
     * Tracking accepts the internal blocked-seek penalty speed without exposing it as a normal learner speed.
     */
    public function test_tracking_playback_speeds_include_blocked_seek_penalty_only_when_needed(): void {
        $this->resetAfterTest();
        set_config('maxplaybackrate', '0', 'mod_videolearningtool');

        $videolearningtool = new stdClass();
        $videolearningtool->playbackspeeds = '0.75,1,1.25';
        $videolearningtool->allowplaybackratechange = 1;
        $videolearningtool->allowseekforward = 0;
        $videolearningtool->blockedseekplaybackrate = 50;

        $this->assertSame([0.5, 0.75, 1.0, 1.25], \videolearningtool_get_tracking_playback_speeds($videolearningtool));
        $this->assertSame([0.75, 1.0, 1.25], \videolearningtool_get_playback_speeds($videolearningtool));

        $videolearningtool->allowseekforward = 1;
        $this->assertSame([0.75, 1.0, 1.25], \videolearningtool_get_tracking_playback_speeds($videolearningtool));

        $videolearningtool->allowseekforward = 0;
        $videolearningtool->allowplaybackratechange = 0;
        $videolearningtool->blockedseekplaybackrate = 75;
        $this->assertSame([0.75, 1.0], \videolearningtool_get_tracking_playback_speeds($videolearningtool));
    }

    /**
     * TinyMCE emoji parsing deduplicates characters and rejects HTML image entries.
     */
    public function test_parse_moodle_reaction_emoji_source_filters_and_groups_values(): void {
        $source = 'char:"👍",category:"people";char:"👍",category:"people";'
            . 'char:"💡",category:"objects";char:"<img src=x>",category:"objects";';

        $this->assertSame(
            ['people' => ['👍'], 'objects' => ['💡']],
            \videolearningtool_parse_moodle_reaction_emoji_source($source)
        );
        $this->assertSame(
            \videolearningtool_get_fallback_reaction_emoji_catalog(),
            \videolearningtool_parse_moodle_reaction_emoji_source('not an emoji database')
        );
    }

    /**
     * Reaction picker fragments preserve the accessible dialog contract.
     */
    public function test_reaction_icon_picker_fragments_build_accessible_markup(): void {
        $pickerid = 'videolearningtool-icon-picker-test';
        $header = \videolearningtool_reaction_icon_picker_header($pickerid);
        $tabs = \videolearningtool_reaction_icon_picker_tabs();
        $body = \videolearningtool_reaction_icon_picker_body([
            'emoji' => ['feedback' => ['👍']],
            'fa' => ['feedback' => ['fa-solid fa-check']],
        ]);

        $this->assertStringContainsString('id="' . $pickerid . '-title"', $header);
        $this->assertStringContainsString('id="' . $pickerid . '-search"', $header);
        $this->assertStringContainsString('role="tablist"', $tabs);
        $this->assertStringContainsString('data-icon-type="emoji"', $tabs);
        $this->assertStringContainsString('data-icon-value="👍"', $body);
        $this->assertStringContainsString('data-icon-value="fa-solid fa-check"', $body);
        $this->assertStringContainsString('videolearningtool-icon-picker-empty', $body);
    }

    /**
     * Forum compatibility is restricted to repeatable discussion types.
     */
    public function test_compatible_forum_types_exclude_single_use_forums(): void {
        $this->assertSame(['general', 'qanda', 'blog'], \videolearningtool_get_compatible_forum_types());
    }

    /**
     * Replay links apply the configured symmetric window and duration cap.
     */
    public function test_build_replay_url_applies_window_and_duration(): void {
        $url = \videolearningtool_build_replay_url(42, 100.0, 30, 110.0);
        $this->assertSame('42', $url->get_param('id'));
        $this->assertSame('70', $url->get_param('replaystart'));
        $this->assertSame('110', $url->get_param('replayend'));

        $url = \videolearningtool_build_replay_url(42, 5.0, 30, 0.0);
        $this->assertSame('0', $url->get_param('replaystart'));
        $this->assertSame('35', $url->get_param('replayend'));
    }

    /**
     * Forum subject templates replace supported placeholders and preserve static text.
     */
    public function test_build_forum_subject_replaces_supported_placeholders(): void {
        $videolearningtool = (object)[
            'name' => 'Security training',
            'forumsubjecttemplate' => '{activity} - Comment at {timestamp}',
        ];
        $this->assertSame(
            'Security training - Comment at 01:02',
            \videolearningtool_build_forum_subject($videolearningtool, '01:02')
        );
    }

    /**
     * Empty Forum subject templates use the language-pack default.
     */
    public function test_build_forum_subject_uses_default_template(): void {
        $videolearningtool = (object)[
            'name' => 'Security training',
            'forumsubjecttemplate' => '',
        ];
        $this->assertSame('Comment at 01:02', \videolearningtool_build_forum_subject($videolearningtool, '01:02'));
    }

    /**
     * Reaction icons always include their visible accessible label.
     */
    public function test_render_reaction_icon_includes_visible_label(): void {
        $reaction = (object)[
            'label' => 'Useful',
            'icontype' => 'emoji',
            'iconvalue' => '👍',
        ];

        $html = \videolearningtool_render_reaction_icon($reaction);

        $this->assertStringContainsString('videolearningtool-reaction-icon-wrapper', $html);
        $this->assertStringContainsString('videolearningtool-reaction-label', $html);
        $this->assertStringContainsString('Useful', $html);
    }

    /**
     * Active and lifecycle reaction APIs expose their distinct deletion scopes.
     */
    public function test_reaction_collections_use_explicit_deletion_scopes(): void {
        global $DB;

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $videolearningtool = $this->getDataGenerator()->create_module('videolearningtool', [
            'course' => $course->id,
        ]);
        $base = [
            'videolearningtoolid' => $videolearningtool->id,
            'description' => '',
            'icontype' => 'emoji',
            'requiredforcompletion' => 0,
            'timecreated' => time(),
            'timemodified' => time(),
        ];
        $activeid = $DB->insert_record('videolearningtool_react', (object)($base + [
            'reactionkey' => 'active',
            'label' => 'Active',
            'iconvalue' => '👍',
            'sortorder' => 1,
            'isdeleted' => 0,
        ]));
        $deletedid = $DB->insert_record('videolearningtool_react', (object)($base + [
            'reactionkey' => 'deleted',
            'label' => 'Deleted',
            'iconvalue' => '👎',
            'sortorder' => 2,
            'isdeleted' => 1,
        ]));

        $active = \videolearningtool_get_reactions($videolearningtool->id);
        $all = \videolearningtool_get_all_reactions($videolearningtool->id);

        $this->assertArrayHasKey($activeid, $active);
        $this->assertArrayNotHasKey($deletedid, $active);
        $this->assertArrayHasKey($activeid, $all);
        $this->assertArrayHasKey($deletedid, $all);
    }
}
