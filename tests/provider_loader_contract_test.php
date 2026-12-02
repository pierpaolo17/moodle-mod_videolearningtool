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
 * Static contracts for external provider SDK loaders.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversNothing]
final class provider_loader_contract_test extends advanced_testcase {
    /**
     * Vimeo loaders must use RequireJS without mutating the global AMD define function.
     */
    public function test_vimeo_loaders_use_requirejs_without_global_define_mutation(): void {
        foreach (['form/duration.js', 'vimeo_player.js'] as $filename) {
            $source = file_get_contents(__DIR__ . '/../amd/src/' . $filename);
            $this->assertIsString($source);
            $this->assertStringContainsString("window.requirejs || window.require", $source);
            $this->assertStringContainsString("loader([vimeoUrl]", $source);
            $this->assertStringContainsString('forgetRequireModule(loader, vimeoUrl)', $source);
            $this->assertStringContainsString('loader.undef(moduleId)', $source);
            $this->assertStringNotContainsString('window.define = undefined', $source);
            $this->assertStringNotContainsString('amdDefine', $source);
        }
    }

    /**
     * Provider load failures must not poison later duration or Vimeo runtime attempts.
     */
    public function test_provider_loader_promises_reset_after_rejection(): void {
        $duration = file_get_contents(__DIR__ . '/../amd/src/form/duration.js');
        $vimeo = file_get_contents(__DIR__ . '/../amd/src/vimeo_player.js');
        $this->assertIsString($duration);
        $this->assertIsString($vimeo);

        $this->assertStringContainsString('youtubeApiPromise = null;', $duration);
        $this->assertStringContainsString('vimeoApiPromise = null;', $duration);
        $this->assertStringContainsString('vimeoSdkPromise = null;', $vimeo);
        $this->assertStringContainsString('cleanup(true);', $duration);
    }

    /**
     * YouTube duration detection must wait for metadata instead of rejecting the first zero value.
     */
    public function test_youtube_duration_probe_waits_for_metadata_after_ready(): void {
        $duration = file_get_contents(__DIR__ . '/../amd/src/form/duration.js');
        $this->assertIsString($duration);

        $this->assertStringContainsString('origin: window.location.origin', $duration);
        $this->assertStringContainsString('event.target.mute();', $duration);
        $this->assertStringContainsString('event.target.playVideo();', $duration);
        $this->assertStringContainsString('metadataPoll = window.setInterval(function()', $duration);
        $this->assertStringContainsString('var duration = Number(player.getDuration());', $duration);
        $this->assertStringContainsString('window.clearInterval(metadataPoll);', $duration);
        $this->assertSame(1, substr_count($duration, "new Error('YouTube duration unavailable')"));
        $this->assertStringContainsString('function formatHumanDuration(value)', $duration);
        $this->assertStringContainsString("}).join(':')", $duration);
        $this->assertStringContainsString('setHumanDuration(elements.human, config.messages.human', $duration);
        $this->assertStringContainsString('formatHumanDuration: formatHumanDuration', $duration);

        $form = file_get_contents(__DIR__ . '/../mod_form.php');
        $definition = file_get_contents(__DIR__ . '/../classes/local/form_definition.php');
        $this->assertIsString($form);
        $this->assertIsString($definition);
        $this->assertStringContainsString('form_definition::add_duration_elements($mform, $PAGE);', $form);
        $this->assertStringContainsString("'humanid' => 'videolearningtool-durationseconds-human'", $definition);
        $this->assertStringContainsString("get_string('durationseconds_human'", $definition);
    }

    /**
     * RequireJS Vimeo imports must be consumed as Player constructors.
     */
    public function test_vimeo_requirejs_result_is_used_as_player_constructor(): void {
        $duration = file_get_contents(__DIR__ . '/../amd/src/form/duration.js');
        $vimeo = file_get_contents(__DIR__ . '/../amd/src/vimeo_player.js');
        $this->assertIsString($duration);
        $this->assertIsString($vimeo);

        $this->assertStringContainsString('loadVimeoApi().then(function(Player)', $duration);
        $this->assertStringContainsString('var player = new Player(iframe);', $duration);
        $this->assertStringContainsString('function buildPlayer(VimeoPlayer)', $vimeo);
        $this->assertStringContainsString('player = new VimeoPlayer(iframe);', $vimeo);
        $this->assertStringContainsString('player = new VimeoPlayer(container, {', $vimeo);
    }

    /**
     * Local provider SDK doubles must remain restricted to their reserved Behat-only activities.
     */
    public function test_provider_behat_sdk_doubles_are_strictly_gated_and_loaded_first(): void {
        $view = file_get_contents(__DIR__ . '/../view.php');
        $this->assertIsString($view);
        $this->assertStringContainsString("defined('BEHAT_SITE_RUNNING')", $view);
        $this->assertStringContainsString("\$source === 'youtube'", $view);
        $this->assertStringContainsString("videoid === 'VTBehat0001'", $view);
        $this->assertStringContainsString("\$source === 'vimeo'", $view);
        $this->assertStringContainsString("videoid === '987654321'", $view);

        $youtubefixtureposition = strpos($view, "requires->js('/mod/videolearningtool/tests/fixtures/behat-youtube-player.js'");
        $youtubeadapterposition = strpos($view, "js_call_amd('mod_videolearningtool/player'");
        $this->assertNotFalse($youtubefixtureposition);
        $this->assertNotFalse($youtubeadapterposition);
        $this->assertLessThan($youtubeadapterposition, $youtubefixtureposition);

        $vimeofixtureposition = strpos($view, "requires->js('/mod/videolearningtool/tests/fixtures/behat-vimeo-player.js'");
        $vimeoadapterposition = strpos($view, "js_call_amd('mod_videolearningtool/vimeo_player'");
        $this->assertNotFalse($vimeofixtureposition);
        $this->assertNotFalse($vimeoadapterposition);
        $this->assertLessThan($vimeoadapterposition, $vimeofixtureposition);
    }
}
