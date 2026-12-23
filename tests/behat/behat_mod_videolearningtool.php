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
 * Video Learning Tool Behat step definitions.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use Behat\Mink\Exception\ExpectationException;

/**
 * Behat steps for deterministic Video Learning Tool browser contracts.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_mod_videolearningtool extends behat_base {
    /** @var string Previous learner's scoped browser hint, retained across login in one scenario. */
    private string $previousresumekey = '';

    /**
     * Select a local Microsoft service for reference preparation scenarios.
     *
     * @Given /^a local Microsoft service is selected for Video Learning Tool$/
     */
    public function select_local_microsoft_service(): void {
        $service = new \core\oauth2\issuer(0, (object)[
            'name' => 'Microsoft fixture', 'servicetype' => 'microsoft', 'image' => '',
            'clientid' => 'fixture', 'clientsecret' => 'fixture', 'enabled' => true,
            'showonloginpage' => \core\oauth2\issuer::SERVICEONLY,
        ]);
        $service->create();
        set_config('microsoftissuerid', $service->get('id'), 'mod_videolearningtool');
    }

    /**
     * Wait for the player to observe a seek and save the trusted position.
     *
     * @Then /^the Video Learning Tool browser resume position reaches "([0-9]+)" seconds$/
     * @param int $seconds Expected position after the seek.
     */
    public function browser_resume_position_reaches(int $seconds): void {
        $condition = "(function() {var node = document.querySelector('[id^=\"mod-videolearningtool-player-config-\"]');"
            . "var key = JSON.parse(node.textContent).resumestoragekey;"
            . "var hint = JSON.parse(localStorage.getItem(key));"
            . "return !!hint && hint.position === " . $seconds . ";}())";
        if (!$this->getSession()->wait(7000, $condition)) {
            throw new ExpectationException("Player did not record the seek to $seconds seconds.", $this->getSession());
        }
    }

    /**
     * Store a scoped hint and a conflicting legacy hint without writing tracking evidence.
     *
     * @When /^I store a Video Learning Tool browser resume hint of "([0-9]+)" seconds$/
     * @param int $seconds Scoped hint position.
     */
    public function i_store_a_videolearningtool_browser_resume_hint(int $seconds): void {
        $value = json_encode($seconds, JSON_THROW_ON_ERROR);
        $key = $this->getSession()->evaluateScript(
            "(function() {var node = document.querySelector('[id^=\"mod-videolearningtool-player-config-\"]');"
                . "var config = JSON.parse(node.textContent);var key = config.resumestoragekey;"
                . "if (!/^videolearningtool:lastposition:v2:[a-f0-9]{64}$/.test(key)) {return ''; }"
                . "localStorage.setItem(key, String(" . $value . "));"
                . "localStorage.setItem('videolearningtool:lastposition:' + config.cmid, '45');return key;}())"
        );
        if (!is_string($key) || $key === '') {
            throw new ExpectationException('A scoped browser resume key is required.', $this->getSession());
        }
        $this->previousresumekey = $key;
    }

    /**
     * Put known foreign hints in storage after login and before the next player initialises.
     *
     * Moodle may legitimately purge storage when its JS revision changes, and the
     * first player's normal position updates need not keep the literal string 30.
     * Reset only Video Learning Tool hints, preserving Moodle's own cache revision sentinel.
     *
     * @When /^I restore stale Video Learning Tool browser hints before opening "([^"]+)"$/
     * @param string $activityname Destination Video Learning Tool activity.
     */
    public function i_restore_stale_videolearningtool_browser_hints_before_opening(string $activityname): void {
        global $DB;
        if ($this->previousresumekey === '') {
            throw new ExpectationException('The previous learner hint was not recorded.', $this->getSession());
        }
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', $activity->id, $activity->course, false, MUST_EXIST);
        $previous = json_encode($this->previousresumekey, JSON_THROW_ON_ERROR);
        $legacy = json_encode('videolearningtool:lastposition:' . $cm->id, JSON_THROW_ON_ERROR);
        $stored = $this->getSession()->evaluateScript(
            "(function() {Object.keys(localStorage).forEach(function(key) {"
                . "if (key.indexOf('videolearningtool:lastposition:') === 0) {localStorage.removeItem(key);}});"
                . "localStorage.setItem(" . $previous . ", '30');localStorage.setItem(" . $legacy . ", '45');"
                . "return localStorage.getItem(" . $previous . ") === '30'"
                . " && localStorage.getItem(" . $legacy . ") === '45';}())"
        );
        if ($stored !== true) {
            throw new ExpectationException('The foreign resume hints were not stored.', $this->getSession());
        }
    }

    /**
     * Confirm a second login leaves the first hint intact but does not read it.
     *
     * @Then /^the Video Learning Tool browser resume key belongs to a different learner$/
     */
    public function the_videolearningtool_browser_resume_key_belongs_to_a_different_learner(): void {
        $previous = json_encode($this->previousresumekey, JSON_THROW_ON_ERROR);
        $raw = $this->getSession()->evaluateScript(
            "(function() {var node = document.querySelector('[id^=\"mod-videolearningtool-player-config-\"]');"
                . "var config = JSON.parse(node.textContent);var key = config.resumestoragekey;"
                . "return JSON.stringify({versioned:/^videolearningtool:lastposition:v2:[a-f0-9]{64}$/.test(key),"
                . "different:key !== " . $previous . ",previous:localStorage.getItem(" . $previous . "),"
                . "current:localStorage.getItem(key),server:Number(config.resumeposition)});}())"
        );
        $observed = is_string($raw) ? json_decode($raw, true, 512, JSON_THROW_ON_ERROR) : [];
        $expected = ['versioned' => true, 'different' => true, 'previous' => '30', 'current' => null, 'server' => 0];
        if ($observed !== $expected) {
            throw new ExpectationException(
                'Unexpected learner resume state: ' . json_encode($observed, JSON_THROW_ON_ERROR),
                $this->getSession()
            );
        }
    }

    /** @var array End-of-video observations used only by read-only replay assertions. */
    private array $endedbaselines = [];

    /**
     * Verify only the expected denial before restoring a valid page for Moodle's automatic error hook.
     *
     * @When /^I request the Video Learning Tool report for "([^"]+)" and forbidden learner "([^"]+)"$/
     * @param string $activityname Video Learning Tool activity name.
     * @param string $username Deliberately out-of-scope learner username.
     */
    public function i_request_the_videolearningtool_report_for_forbidden_learner(string $activityname, string $username): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $this->i_open_the_videolearningtool_report_for_learner($activityname, $username);
        $page = $this->getSession()->getPage();
        $fatal = $page->findAll('css', '[data-rel="fatalerror"]');
        $link = $page->find('css', '.errorcode a[href]');
        $path = $link ? parse_url($link->getAttribute('href'), PHP_URL_PATH) : '';
        if (
            count($fatal) !== 1
            || strpos($fatal[0]->getText(), get_string('invaliduser', 'error')) === false
            || !is_string($path) || preg_match('~/invaliduser/?$~', $path) !== 1
            || $page->find('css', '#id_userid') !== null
            || $page->find('css', 'table.generaltable') !== null
            || strpos($page->getText(), fullname($user)) !== false
            || $page->find('css', '[data-rel="debugging"], [data-rel="phpdebugmessage"]') !== null
        ) {
            throw new ExpectationException('Expected an isolated invaliduser denial without learner data.', $this->getSession());
        }
        // Keep Moodle's automatic exception checks active on a normal, authorised report page.
        $this->i_open_the_videolearningtool_report_for_learner($activityname, 'all');
    }

    /**
     * Verify the selected learner and the sole rendered progress row independently from available choices.
     *
     * @Then /^the Video Learning Tool report shows only learner "([^"]+)"$/
     * @param string $username Expected selected learner username.
     */
    public function the_videolearningtool_report_shows_only_learner(string $username): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $page = $this->getSession()->getPage();
        $select = $page->find('css', '#id_userid');
        $tables = [];
        foreach ($page->findAll('css', 'table') as $table) {
            $caption = $table->find('css', 'caption');
            if ($caption && trim($caption->getText()) === get_string('report:perstudent', 'mod_videolearningtool')) {
                $tables[] = $table;
            }
        }
        if (!$select || (int)$select->getValue() !== (int)$user->id || count($tables) !== 1) {
            throw new ExpectationException('The report selection or per-student progress table is incorrect.', $this->getSession());
        }
        $rows = $tables[0]->findAll('css', 'tbody tr');
        $label = count($rows) === 1 ? $rows[0]->find('css', 'td') : null;
        $name = fullname($user);
        $allowed = [$name, $name . ' (' . $user->email . ')'];
        if (!$label || !in_array(trim($label->getText()), $allowed, true)) {
            throw new ExpectationException('Filtered progress must contain exactly the selected learner.', $this->getSession());
        }
    }

    /**
     * Observe the effective learner-tracking switch exposed by the actual activity page.
     *
     * @Then /^the Video Learning Tool learner tracking policy is "(enabled|disabled)"$/
     * @param string $policy Expected effective tracking switch.
     */
    public function the_videolearningtool_learner_tracking_policy_is(string $policy): void {
        $actual = $this->getSession()->evaluateScript(
            "(function() {var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
                . "return node ? JSON.parse(node.textContent).trackingenabled : null;}())"
        );
        if ($actual !== ($policy === 'enabled')) {
            throw new ExpectationException(
                'Unexpected effective Video Learning Tool learner-tracking policy.',
                $this->getSession()
            );
        }
    }

    /**
     * Require staff preview to leave no plugin playback records or completed native viewing state.
     *
     * @Then /^preview creates no learner tracking for "([^"]+)" in "([^"]+)"$/
     * @param string $username Previewing Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function preview_creates_no_learner_tracking(string $username, string $activityname): void {
        global $DB;

        $conditions = $this->browser_activity_conditions($username, $activityname);
        $native = $DB->get_record('course_modules_completion', [
            'coursemoduleid' => $conditions['cmid'],
            'userid' => $conditions['userid'],
        ]);
        if (
            $DB->record_exists('videolearningtool_seg', $conditions)
            || $DB->record_exists('videolearningtool_state', $conditions)
            || ($native && (int)$native->completionstate !== COMPLETION_INCOMPLETE)
        ) {
            throw new ExpectationException('Staff preview created learner playback or completion records.', $this->getSession());
        }
    }

    /**
     * Visit the real report endpoint, including deliberate out-of-scope learner requests.
     *
     * @When /^I open the Video Learning Tool report for "([^"]+)" and learner "([^"]+)"$/
     * @param string $activityname Video Learning Tool activity name.
     * @param string $username Learner username, or all for the unfiltered report.
     */
    public function i_open_the_videolearningtool_report_for_learner(string $activityname, string $username): void {
        global $DB;

        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', (int)$activity->id, (int)$activity->course, false, MUST_EXIST);
        $params = ['id' => (int)$cm->id, 'mode' => 'student'];
        if ($username !== 'all') {
            $params['userid'] = (int)$DB->get_field('user', 'id', ['username' => $username], MUST_EXIST);
        }
        $url = new moodle_url('/mod/videolearningtool/report.php', $params);
        $this->getSession()->visit($this->locate_path($url->out_as_local_url(false)));
    }

    /**
     * Compare actual rendered report choices with the exact expected learner ids.
     *
     * @Then /^the Video Learning Tool report learner choices are "([^"]+)"$/
     * @param string $usernames Comma-separated usernames, or none for no visible learners.
     */
    public function the_videolearningtool_report_learner_choices_are(string $usernames): void {
        global $DB;

        $select = $this->getSession()->getPage()->find('css', '#id_userid');
        if (!$select) {
            throw new ExpectationException('The report learner selector is missing.', $this->getSession());
        }
        $actual = [];
        foreach ($select->findAll('css', 'option') as $option) {
            $id = (int)$option->getAttribute('value');
            if ($id > 0) {
                $actual[] = $id;
            }
        }
        $expected = [];
        foreach ($usernames === 'none' ? [] : explode(',', $usernames) as $username) {
            $expected[] = (int)$DB->get_field('user', 'id', ['username' => trim($username)], MUST_EXIST);
        }
        sort($actual, SORT_NUMERIC);
        sort($expected, SORT_NUMERIC);
        if ($actual !== $expected) {
            throw new ExpectationException(
                'Report learner ids differ: expected ' . json_encode($expected) . '; actual ' . json_encode($actual) . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Request a real media/SDK rate selected by the fixture, or an intentional above-cap probe.
     *
     * @When /^I request Video Learning Tool playback rate "([0-9.]+)"$/
     * @param float $rate Requested media playback rate.
     */
    public function i_request_videolearningtool_playback_rate(float $rate): void {
        $target = json_encode($rate, JSON_THROW_ON_ERROR);
        $script = "(function() {var requested = " . $target . ";"
            . "var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
            . "if (!node) {throw new Error('Video Learning Tool configuration missing');}"
            . "var config = JSON.parse(node.textContent); var speeds = config.playbackspeeds;"
            . "var cap = Number(config.maxplaybackrate) / 100;"
            . "if (!config.allowplaybackratechange || !Array.isArray(speeds)"
            . "|| (speeds.map(Number).indexOf(requested) === -1 && !(cap > 0 && requested > cap)))"
            . "{throw new Error('Test rate must be selected or intentionally above the configured cap');}"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "if (media) {media.playbackRate = requested; return;}"
            . "var fixture = window.__videolearningtoolBehatProvider;"
            . "if (!fixture || !fixture.player) {throw new Error('Video Learning Tool SDK fixture missing');}"
            . "fixture.player.setPlaybackRate(requested);}())";
        $this->getSession()->executeScript($script);
    }

    /**
     * Observe a native or asynchronous SDK rate without treating a Promise as a boolean.
     *
     * @Then /^the Video Learning Tool playback rate is "([0-9.]+)"$/
     * @param float $rate Expected effective media rate.
     */
    public function the_videolearningtool_playback_rate_is(float $rate): void {
        $target = json_encode($rate, JSON_THROW_ON_ERROR);
        $this->getSession()->executeScript('window.__videolearningtoolRateProbe = {value: null};');
        $condition = "(function() {var expected = " . $target . ";"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "if (media) {return Math.abs(media.playbackRate - expected) <= 0.001;}"
            . "var fixture = window.__videolearningtoolBehatProvider; var probe = window.__videolearningtoolRateProbe;"
            . "if (!fixture || !fixture.player || !probe) {return false;}"
            . "var value = fixture.player.getPlaybackRate();"
            . "if (value && typeof value.then === 'function') {"
            . "value.then(function(actual) {probe.value = Number(actual);});"
            . "return typeof probe.value === 'number' && Math.abs(probe.value - expected) <= 0.001;}"
            . "return Math.abs(Number(value) - expected) <= 0.001;}())";
        if (!$this->getSession()->wait(5000, $condition)) {
            throw new ExpectationException('Video Learning Tool rate did not settle at ' . $rate . '.', $this->getSession());
        }
    }

    /**
     * Wait for natural fixture end without seeking to it or accelerating the clock.
     *
     * @Then /^the Video Learning Tool player reaches its natural end$/
     */
    public function the_videolearningtool_player_reaches_its_natural_end(): void {
        $condition = "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
            . "if (media) {return media.ended && media.paused && media.currentTime >= 59.75;}"
            . "var fixture = window.__videolearningtoolBehatProvider; if (!fixture) {return false;}"
            . "var time = fixture.getTime(); var state = fixture.getState();"
            . "return time >= 59.75 && (state === 0 || state === 2);}())";
        if (!$this->getSession()->wait(45000, $condition)) {
            throw new ExpectationException('Video Learning Tool did not reach the natural 60-second end.', $this->getSession());
        }
    }

    /**
     * Require an accepted end, closed credit and nearly complete browser-earned coverage.
     *
     * @Then /^an accepted end closes playback for "([^"]+)" in "([^"]+)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function an_accepted_end_closes_playback(string $username, string $activityname): void {
        $conditions = $this->browser_activity_conditions($username, $activityname);
        $deadline = microtime(true) + 8.0;
        do {
            [$start, $end, $state] = $this->read_browser_playback_cycle($conditions, 'ended');
            $intervals = json_decode((string)($state->intervaljson ?? '[]'), true);
            $coversreplay = false;
            foreach (is_array($intervals) ? $intervals : [] as $interval) {
                if (
                    is_array($interval) && count($interval) >= 2
                    && (float)$interval[0] <= 5.0 && (float)$interval[1] >= 20.0
                ) {
                    $coversreplay = true;
                }
            }
            if (
                $this->browser_playback_cycle_is_closed($start, $end, $state)
                && (float)$end->videotimeend >= 59.0 && (float)$end->videotimeend <= 60.001
                && (float)$state->lastposition >= 59.0 && (float)$state->lastposition <= 60.001
                && (float)$state->uniquecoveredseconds >= 58.0 && (float)$state->uniquecoveredseconds <= 60.001
                && (float)$state->completionpercent >= 95.0 && (float)$state->completionpercent <= 100.0
                && (int)$state->iscompleted === 1 && $coversreplay
            ) {
                $key = $conditions['videolearningtoolid'] . ':' . $conditions['userid'];
                $this->endedbaselines[$key] = [
                    'unique' => (float)$state->uniquecoveredseconds,
                    'percent' => (float)$state->completionpercent,
                    'endedid' => (int)$end->id,
                    'sessionid' => (string)$end->sessionid,
                ];
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);
        throw new ExpectationException(
            'Natural end did not persist accepted closed credit and bounded complete coverage in ' . $activityname . '.',
            $this->getSession()
        );
    }

    /**
     * Require a fresh replay handshake and accepted pause without counting watched footage twice.
     *
     * @Then /^replaying watched footage adds no coverage for "([^"]+)" in "([^"]+)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function replaying_watched_footage_adds_no_coverage(string $username, string $activityname): void {
        $conditions = $this->browser_activity_conditions($username, $activityname);
        $key = $conditions['videolearningtoolid'] . ':' . $conditions['userid'];
        $baseline = $this->endedbaselines[$key] ?? null;
        if ($baseline === null) {
            throw new ExpectationException('An accepted natural-end snapshot is required before replay.', $this->getSession());
        }
        $deadline = microtime(true) + 8.0;
        do {
            [$start, $pause, $state] = $this->read_browser_playback_cycle($conditions, 'pause');
            if (
                $this->browser_playback_cycle_is_closed($start, $pause, $state)
                && (int)$start->id > $baseline['endedid']
                && hash_equals($baseline['sessionid'], (string)$start->sessionid)
                && (float)$start->videotimeend >= 4.75 && (float)$start->videotimeend <= 6.25
                && (float)$pause->videotimeend >= 7.5 && (float)$pause->videotimeend <= 15.0
                && abs((float)$state->uniquecoveredseconds - $baseline['unique']) <= 0.001
                && abs((float)$state->completionpercent - $baseline['percent']) <= 0.001
                && (int)$state->iscompleted === 1
            ) {
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);
        throw new ExpectationException(
            'Replay did not retain unique coverage/completion with a fresh accepted playback cycle in ' . $activityname . '.',
            $this->getSession()
        );
    }

    /**
     * Resolve one exact activity/user/course-module scope without writing test progress.
     *
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     * @return array Database conditions for this playback scope.
     */
    private function browser_activity_conditions(string $username, string $activityname): array {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', (int)$activity->id, (int)$activity->course, false, MUST_EXIST);
        return [
            'videolearningtoolid' => (int)$activity->id,
            'userid' => (int)$user->id,
            'courseid' => (int)$activity->course,
            'cmid' => (int)$cm->id,
        ];
    }

    /**
     * Read the latest real handshake, requested terminal event and aggregate state.
     *
     * @param array $conditions Exact playback scope.
     * @param string $reason Terminal reason to observe.
     * @return array Latest start, terminal and state records, or false for absent records.
     */
    private function read_browser_playback_cycle(array $conditions, string $reason): array {
        global $DB;

        $starts = $DB->get_records('videolearningtool_seg', $conditions + ['endreason' => 'playstart'], 'id DESC', '*', 0, 1);
        $terminals = $DB->get_records('videolearningtool_seg', $conditions + ['endreason' => $reason], 'id DESC', '*', 0, 1);
        return [
            $starts ? reset($starts) : false,
            $terminals ? reset($terminals) : false,
            $DB->get_record('videolearningtool_state', $conditions),
        ];
    }

    /**
     * Check a positive same-session terminal write after its start with no active server credit.
     *
     * @param \stdClass|false $start Latest playback start.
     * @param \stdClass|false $terminal Latest requested terminal row.
     * @param \stdClass|false $state Actual aggregate state.
     * @return bool Whether this exact playback cycle was accepted and closed.
     */
    private function browser_playback_cycle_is_closed($start, $terminal, $state): bool {
        return $start && $terminal && $state
            && (int)$start->servervalidated === 0 && (int)$terminal->servervalidated === 1
            && (int)$terminal->id > (int)$start->id
            && hash_equals((string)$start->sessionid, (string)$terminal->sessionid)
            && (float)$terminal->videotimeend > (float)$terminal->videotimestart
            && (string)$state->serverplaybacksessionid === '' && (int)$state->serverlastactivity === 0;
    }

    /**
     * Read the effective per-activity attention configuration without changing it.
     *
     * @Then /^the Video Learning Tool attention policy is "(enabled|disabled)" from "([0-9]+)" to "([0-9]+)" seconds$/
     * @param string $state Expected switch state.
     * @param int $minimum Expected effective minimum seconds.
     * @param int $maximum Expected effective maximum seconds.
     */
    public function the_videolearningtool_attention_policy_is(string $state, int $minimum, int $maximum): void {
        $actual = $this->getSession()->evaluateScript(
            "(function() {var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
                . "if (!node) {return null;} var config = JSON.parse(node.textContent);"
                . "return {enabled: !!config.randomfocuspauses, min: config.randompauseminseconds,"
                . "max: config.randompausemaxseconds};}())"
        );
        $expected = ['enabled' => $state === 'enabled', 'min' => $minimum, 'max' => $maximum];
        if ($actual != $expected) {
            throw new ExpectationException(
                'Effective Video Learning Tool attention policy does not match ' . json_encode($expected)
                    . '; actual=' . json_encode($actual),
                $this->getSession()
            );
        }
    }

    /**
     * Slow the unchanged 60-second fixtures so the real one-minute deadline precedes video end.
     *
     * @When /^I use half speed for the Video Learning Tool attention check$/
     */
    public function i_use_half_speed_for_the_videolearningtool_attention_check(): void {
        $applied = $this->getSession()->evaluateScript(
            "(function() {var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
                . "if (!node) {return false;} var config = JSON.parse(node.textContent);"
                . "var speeds = config.playbackspeeds;"
                . "if (!Array.isArray(speeds) || speeds.map(Number).indexOf(0.5) === -1"
                . "|| config.allowplaybackratechange === false) {return false;}"
                . "var media = document.querySelector('#mod-videolearningtool-player video');"
                . "if (media) {media.playbackRate = 0.5; return media.playbackRate === 0.5;}"
                . "var fixture = window.__videolearningtoolBehatProvider;"
                . "if (!fixture || !fixture.player) {return false;}"
                . "fixture.player.setPlaybackRate(0.5); return true;}())"
        );
        if (!$applied) {
            throw new ExpectationException(
                'Half speed must be allowed by the activity before the attention check.',
                $this->getSession()
            );
        }
    }

    /**
     * Observe the actual timer-driven provider pause and student notice, without clock overrides.
     *
     * @Then /^the Video Learning Tool attention check pauses playback$/
     */
    public function the_videolearningtool_attention_check_pauses_playback(): void {
        $condition = "(function() {var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
            . "if (!node) {return false;} var config = JSON.parse(node.textContent);"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "var fixture = window.__videolearningtoolBehatProvider;"
            . "var paused = media ? media.paused : fixture && fixture.getState() === 2;"
            . "var time = media ? media.currentTime : fixture && fixture.getTime();"
            . "return !!paused && time >= 20 && time <= 40"
            . "&& document.body.textContent.indexOf(config.randompausedlabel) !== -1;}())";
        if (!$this->getSession()->wait(75000, $condition)) {
            throw new ExpectationException(
                'The real one-minute attention deadline did not pause playback near 30 video seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert the effective focus policy exposed by the real player JSON.
     *
     * @Then /^the Video Learning Tool focus policy is "(?P<policy>strict|hiddenonly)"$/
     * @param string $policy Expected effective policy.
     */
    public function the_videolearningtool_focus_policy_is(string $policy): void {
        $actual = $this->getSession()->evaluateScript(
            "(function() {"
                . "var node = document.querySelector('script[id^=\"mod-videolearningtool-player-config-\"]');"
                . "if (!node) { return null; }"
                . "try { return JSON.parse(node.textContent || '{}').focuslosspolicy || null; }"
                . "catch (error) { return null; }"
                . "}())"
        );
        if ($actual !== $policy) {
            throw new ExpectationException(
                'Video Learning Tool focus policy ' . var_export($actual, true)
                    . ' does not match expected policy ' . $policy . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Wait until the deterministic HTML5 fixture has loaded metadata.
     *
     * @Then /^the Video Learning Tool HTML5 media is ready$/
     */
    public function the_videolearningtool_html5_media_is_ready(): void {
        $condition = "(function() {"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "return !!media && Number.isFinite(media.duration) && media.duration >= 30"
            . " && media.seekable && media.seekable.length > 0 && media.seekable.end(0) >= 30;"
            . "}())";
        if (!$this->getSession()->wait(5000, $condition)) {
            throw new ExpectationException(
                'The Video Learning Tool HTML5 fixture did not become ready.',
                $this->getSession()
            );
        }
    }

    /**
     * Seek the deterministic HTML5 player through the browser media API.
     *
     * @When /^I seek the Video Learning Tool HTML5 media to "(?P<seconds>[0-9]+(?:\.[0-9]+)?)" seconds$/
     * @param float $seconds Requested media time.
     */
    public function i_seek_the_videolearningtool_html5_media_to_seconds(float $seconds): void {
        $target = json_encode($seconds, JSON_THROW_ON_ERROR);
        $script = "(function() {"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "if (!media) { throw new Error('Video Learning Tool HTML5 media not found'); }"
            . "window.__videolearningtoolBehatPreSeekTime = media.currentTime;"
            . "media.currentTime = " . $target . ";"
            . "}())";
        $this->getSession()->executeScript($script);
    }

    /**
     * Assert the current HTML5 media time is inside a tolerance window.
     *
     * @Then /^the Video Learning Tool HTML5 media time is between "(?P<minimum>[0-9.]+)" and "(?P<maximum>[0-9.]+)"$/
     * @param float $minimum Minimum accepted timestamp.
     * @param float $maximum Maximum accepted timestamp.
     */
    public function the_videolearningtool_html5_media_time_should_be_between(float $minimum, float $maximum): void {
        $condition = sprintf(
            "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                . "return !!media && media.currentTime >= %.6F && media.currentTime <= %.6F;}())",
            $minimum,
            $maximum
        );
        if (!$this->getSession()->wait(6000, $condition)) {
            $time = $this->getSession()->evaluateScript(
                "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                . "return media ? media.currentTime : null;}())"
            );
            throw new ExpectationException(
                'Video Learning Tool HTML5 media time ' . var_export($time, true)
                . ' is outside the expected range ' . $minimum . '-' . $maximum . ' seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert whether the deterministic HTML5 media is currently playing or paused.
     *
     * @Then /^the Video Learning Tool HTML5 media playback is "(?P<state>playing|paused)"$/
     * @param string $state Expected playback state.
     */
    public function the_videolearningtool_html5_media_playback_is(string $state): void {
        $expectedpaused = $state === 'paused' ? 'true' : 'false';
        $condition = "(function() {"
            . "var media = document.querySelector('#mod-videolearningtool-player video');"
            . "return !!media && media.paused === " . $expectedpaused . ";"
            . "}())";
        if (!$this->getSession()->wait(3000, $condition)) {
            $paused = $this->getSession()->evaluateScript(
                "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                . "return media ? media.paused : null;}())"
            );
            throw new ExpectationException(
                'Video Learning Tool HTML5 media paused=' . var_export($paused, true)
                    . ' while expecting ' . $state . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Wait until a deterministic provider SDK double and the production adapter are ready.
     *
     * @Then /^the deterministic Video Learning Tool "(?P<provider>youtube|vimeo)" provider is ready$/
     * @param string $provider Expected provider type.
     */
    public function the_deterministic_videolearningtool_provider_is_ready(string $provider): void {
        $expected = json_encode($provider, JSON_THROW_ON_ERROR);
        $condition = "(function() {var fixture = window.__videolearningtoolBehatProvider;"
            . "return !!fixture && fixture.kind === " . $expected . " && fixture.ready === true; }())";
        if (!$this->getSession()->wait(5000, $condition)) {
            throw new ExpectationException(
                'The deterministic Video Learning Tool ' . $provider . ' provider did not become ready.',
                $this->getSession()
            );
        }
    }

    /**
     * Drive play or pause through the deterministic provider SDK surface.
     *
     * @When /^I (?P<action>play|pause) the deterministic Video Learning Tool "(?P<provider>youtube|vimeo)" provider$/
     * @param string $action Requested provider action.
     * @param string $provider Expected provider type.
     */
    public function i_control_the_deterministic_videolearningtool_provider(string $action, string $provider): void {
        $expected = json_encode($provider, JSON_THROW_ON_ERROR);
        $requested = json_encode($action, JSON_THROW_ON_ERROR);
        $this->getSession()->executeScript(
            "(function() {var fixture = window.__videolearningtoolBehatProvider;"
                . "if (!fixture || fixture.kind !== " . $expected . ") {"
                . "throw new Error('Video Learning Tool provider fixture not found');}"
                . "fixture[" . $requested . "]();}())"
        );
        $expectedstate = $action === 'play' ? 1 : 2;
        $condition = "(function() {var fixture = window.__videolearningtoolBehatProvider;"
            . "return !!fixture && fixture.getState() === " . $expectedstate . ";}())";
        if (!$this->getSession()->wait(3000, $condition)) {
            throw new ExpectationException(
                'The deterministic Video Learning Tool ' . $provider . ' provider did not ' . $action . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert deterministic provider playback state without invoking another command.
     *
     * @Then /^the "(?P<provider>youtube|vimeo)" provider playback is "(?P<state>playing|paused)"$/
     * @param string $provider Expected provider type.
     * @param string $state Expected playback state.
     */
    public function the_deterministic_videolearningtool_provider_playback_is(string $provider, string $state): void {
        $expectedprovider = json_encode($provider, JSON_THROW_ON_ERROR);
        $expectedstate = $state === 'playing' ? 1 : 2;
        $condition = "(function() {var fixture = window.__videolearningtoolBehatProvider;"
            . "return !!fixture && fixture.kind === " . $expectedprovider
            . " && fixture.getState() === " . $expectedstate . ";}())";
        if (!$this->getSession()->wait(3000, $condition)) {
            throw new ExpectationException(
                'The deterministic Video Learning Tool ' . $provider . ' provider is not ' . $state . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Seek via the deterministic provider SDK surface.
     *
     * @When /^I seek the deterministic Video Learning Tool "(youtube|vimeo)" provider to "([0-9.]+)" seconds$/
     * @param string $provider Expected provider type.
     * @param float $seconds Requested timestamp.
     */
    public function i_seek_the_deterministic_videolearningtool_provider_to_seconds(
        string $provider,
        float $seconds
    ): void {
        $expected = json_encode($provider, JSON_THROW_ON_ERROR);
        $target = json_encode($seconds, JSON_THROW_ON_ERROR);
        $this->getSession()->executeScript(
            "(function() {var fixture = window.__videolearningtoolBehatProvider;"
                . "if (!fixture || fixture.kind !== " . $expected . ") {"
                . "throw new Error('Video Learning Tool provider fixture not found');}"
                . "fixture.seek(" . $target . ");}())"
        );
    }

    /**
     * Require the provider timestamp to remain inside a range for a complete polling window.
     *
     * @Then /^the "(?P<provider>youtube|vimeo)" provider time is between "(?P<minimum>[0-9.]+)" and "(?P<maximum>[0-9.]+)"$/
     * @param string $provider Expected provider type.
     * @param float $minimum Minimum accepted timestamp.
     * @param float $maximum Maximum accepted timestamp.
     */
    public function the_deterministic_videolearningtool_provider_time_is_between(
        string $provider,
        float $minimum,
        float $maximum
    ): void {
        $condition = sprintf(
            "(function() {var fixture = window.__videolearningtoolBehatProvider;"
                . "if (!fixture || fixture.kind !== %s) {return false;}"
                . "var time = fixture.getTime();"
                . "var key = '%.6F:%.6F';"
                . "if (fixture.rangeKey !== key) {fixture.rangeKey = key; fixture.rangeSince = 0;}"
                . "if (time < %.6F || time > %.6F) {fixture.rangeSince = 0; return false;}"
                . "fixture.rangeSince = fixture.rangeSince || Date.now();"
                . "return Date.now() - fixture.rangeSince >= 750;}())",
            json_encode($provider, JSON_THROW_ON_ERROR),
            $minimum,
            $maximum,
            $minimum,
            $maximum
        );
        if (!$this->getSession()->wait(7000, $condition)) {
            $time = $this->getSession()->evaluateScript(
                "(function() {var fixture = window.__videolearningtoolBehatProvider;"
                    . "return fixture ? fixture.getTime() : null;}())"
            );
            throw new ExpectationException(
                'Deterministic Video Learning Tool ' . $provider . ' time ' . var_export($time, true)
                    . ' is outside the stable range ' . $minimum . '-' . $maximum . ' seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Verify that a blocked provider seek returns to the persisted validated frontier.
     *
     * @Then /^the "(?P<provider>youtube|vimeo)" provider matches "(?P<username>[^"]+)" frontier in "(?P<activityname>[^"]+)"$/
     * @param string $provider Expected provider type.
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function the_deterministic_videolearningtool_provider_time_matches_the_validated_frontier(
        string $provider,
        string $username,
        string $activityname
    ): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $videolearningtool = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $conditions = [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
        ];
        $expectedprovider = json_encode($provider, JSON_THROW_ON_ERROR);
        $deadline = microtime(true) + 7.0;
        $stablefrontier = null;
        $stablesince = null;
        $time = null;
        $frontier = null;
        do {
            $frontier = (float)$DB->get_field('videolearningtool_state', 'lastposition', $conditions, MUST_EXIST);
            $time = $this->getSession()->evaluateScript(
                "(function() {var fixture = window.__videolearningtoolBehatProvider;"
                    . "if (!fixture || fixture.kind !== " . $expectedprovider . ") {return null;}"
                    . "return fixture.getTime();}())"
            );
            if (is_numeric($time) && abs((float)$time - $frontier) <= 1.25) {
                if ($stablefrontier === null || abs($stablefrontier - $frontier) > 0.001) {
                    $stablefrontier = $frontier;
                    $stablesince = microtime(true);
                } else if ($stablesince !== null && microtime(true) - $stablesince >= 0.75) {
                    $unchanged = (float)$DB->get_field(
                        'videolearningtool_state',
                        'lastposition',
                        $conditions,
                        MUST_EXIST
                    );
                    if (abs($unchanged - $stablefrontier) <= 0.001) {
                        return;
                    }
                    $stablefrontier = null;
                    $stablesince = null;
                }
            } else {
                $stablefrontier = null;
                $stablesince = null;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'Deterministic Video Learning Tool ' . $provider . ' time ' . var_export($time, true)
                . ' did not stably match validated frontier ' . var_export($frontier, true) . '.',
            $this->getSession()
        );
    }

    /**
     * Assert a real browser play/pause lifecycle against the server-authoritative ledger.
     *
     * @Then /^the playback credit window for "([^"]+)" in "([^"]+)" is closed by an accepted (pause|randompause)$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     * @param string $reason Expected terminal reason.
     */
    public function the_playback_credit_window_is_closed_by_an_accepted_pause(
        string $username,
        string $activityname,
        string $reason
    ): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $videolearningtool = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $conditions = [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
        ];
        $deadline = microtime(true) + 5.0;
        $playstart = false;
        $pause = false;
        $state = false;
        do {
            $playstarts = $DB->get_records(
                'videolearningtool_seg',
                $conditions + ['endreason' => 'playstart'],
                'id DESC',
                '*',
                0,
                1
            );
            $pauses = $DB->get_records(
                'videolearningtool_seg',
                $conditions + ['endreason' => $reason],
                'id DESC',
                '*',
                0,
                1
            );
            $playstart = $playstarts ? reset($playstarts) : false;
            $pause = $pauses ? reset($pauses) : false;
            $state = $DB->get_record('videolearningtool_state', $conditions);
            if (
                $playstart
                && $pause
                && $state
                && (int)$playstart->servervalidated === 0
                && (int)$pause->servervalidated === 1
                && hash_equals((string)$playstart->sessionid, (string)$pause->sessionid)
                && (float)$pause->videotimeend > (float)$pause->videotimestart
                && (string)$state->serverplaybacksessionid === ''
                && (int)$state->serverlastactivity === 0
            ) {
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'The Video Learning Tool playback-credit lifecycle for "' . $activityname . '" and user "' . $username
                . '" did not persist a same-session accepted pause and close the active server window. '
                . 'playstart=' . ($playstart ? json_encode($playstart) : 'missing')
                . '; pause=' . ($pause ? json_encode($pause) : 'missing')
                . '; state=' . ($state ? json_encode($state) : 'missing') . '.',
            $this->getSession()
        );
    }

    /**
     * Assert that browser completion scenarios start without validated ledger evidence.
     *
     * @Then /^no validated playback exists for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function no_validated_playback_exists(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $conditions = [
            'videolearningtoolid' => (int)$activity->id,
            'userid' => (int)$user->id,
            'servervalidated' => 1,
        ];
        if ($DB->record_exists('videolearningtool_seg', $conditions)) {
            throw new ExpectationException(
                'Validated Video Learning Tool evidence already exists before browser playback in "' . $activityname . '".',
                $this->getSession()
            );
        }
    }

    /**
     * Wait for actual browser writes to complete both aggregate and native Moodle completion.
     *
     * @Then /^browser playback completes Moodle tracking for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function browser_playback_completes_moodle_tracking(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance(
            'videolearningtool',
            (int)$activity->id,
            (int)$activity->course,
            false,
            MUST_EXIST
        );
        $required = (float)$activity->durationseconds * (float)$activity->completionpercent / 100;
        if ($required <= 0 || (int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            throw new \coding_exception('Browser completion assertions require a positive automatic viewing threshold.');
        }
        $conditions = ['videolearningtoolid' => (int)$activity->id, 'userid' => (int)$user->id];
        $deadline = microtime(true) + 5.0;
        $state = false;
        $native = false;
        $pause = false;
        do {
            $state = $DB->get_record('videolearningtool_state', $conditions);
            $native = $DB->get_record('course_modules_completion', [
                'coursemoduleid' => (int)$cm->id,
                'userid' => (int)$user->id,
            ]);
            $pauses = $DB->get_records(
                'videolearningtool_seg',
                $conditions + ['servervalidated' => 1, 'endreason' => 'pause'],
                'id DESC',
                '*',
                0,
                1
            );
            $pause = $pauses ? reset($pauses) : false;
            if (
                $state
                && $native
                && $pause
                && (int)$state->iscompleted === 1
                && (float)$state->uniquecoveredseconds >= $required
                && (float)$state->completionpercent >= (float)$activity->completionpercent
                && (int)$native->completionstate === COMPLETION_COMPLETE
                && (float)$pause->videotimeend > (float)$pause->videotimestart
                && preg_match('/^(?:[a-f0-9]{32}|sess[0-9a-z]{16,48})$/', (string)$pause->sessionid) === 1
            ) {
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'Browser playback did not persist validated viewing and native Moodle completion in "' . $activityname . '". '
                . 'required=' . $required
                . '; state=' . ($state ? json_encode($state) : 'missing')
                . '; native=' . ($native ? json_encode($native) : 'missing')
                . '; pause=' . ($pause ? json_encode($pause) : 'missing') . '.',
            $this->getSession()
        );
    }

    /**
     * Check actual allowed-seek evidence without crediting the deliberately skipped middle of the fixture.
     *
     * @Then /^the allowed forward seek for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)" preserves the unwatched gap$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function allowed_forward_seek_preserves_unwatched_gap(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', (int)$activity->id, (int)$activity->course, false, MUST_EXIST);
        if (
            empty($activity->allowseekforward)
            || (int)$activity->durationseconds !== 60
            || (int)$activity->completionpercent !== 50
            || (int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
        ) {
            throw new \coding_exception('Allowed-seek assertions require a 60-second fixture with a 50% viewing threshold.');
        }
        $conditions = ['videolearningtoolid' => (int)$activity->id, 'userid' => (int)$user->id];
        $deadline = microtime(true) + 5.0;
        $state = false;
        $native = false;
        $segments = [];
        do {
            $state = $DB->get_record('videolearningtool_state', $conditions);
            $native = $DB->get_record('course_modules_completion', [
                'coursemoduleid' => (int)$cm->id,
                'userid' => (int)$user->id,
            ]);
            $segments = $DB->get_records('videolearningtool_seg', $conditions + ['servervalidated' => 1], 'id ASC');
            $ledgerintervals = [];
            $seek = false;
            $pause = false;
            foreach ($segments as $segment) {
                $start = (float)$segment->videotimestart;
                $end = (float)$segment->videotimeend;
                $ledgerintervals[] = [$start, $end];
                if ((string)$segment->endreason === 'seek' && $start < 3.0 && $end >= 3.0 && $end <= 12.0) {
                    $seek = $segment;
                }
                if ((string)$segment->endreason === 'pause' && $start >= 29.5 && $end >= 33.0) {
                    $pause = $segment;
                }
            }
            $intervals = $state ? json_decode((string)$state->intervaljson, true) : null;
            $safegap = $this->seek_intervals_exclude_unwatched_gap($ledgerintervals)
                && is_array($intervals) && $this->seek_intervals_exclude_unwatched_gap($intervals);
            $covered = 0.0;
            if ($safegap) {
                foreach ($intervals as $interval) {
                    $covered += (float)$interval[1] - (float)$interval[0];
                }
            }
            if (
                $state
                && $seek
                && $pause
                && $safegap
                && (int)$pause->id > (int)$seek->id
                && hash_equals((string)$seek->sessionid, (string)$pause->sessionid)
                && $covered > 0.0 && $covered < 30.0
                && abs((float)$state->uniquecoveredseconds - $covered) <= 0.01
                && abs((float)$state->completionpercent - $covered * 100 / 60) <= 0.1
                && (float)$state->lastposition >= 33.0
                && (int)$state->iscompleted === 0
                && (!$native || (int)$native->completionstate === COMPLETION_INCOMPLETE)
            ) {
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'The allowed forward seek in "' . $activityname . '" did not retain separate played intervals '
                . 'before 12s and after 29.5s without crossing the 50% viewing threshold. '
                . 'state=' . ($state ? json_encode($state) : 'missing')
                . '; native=' . ($native ? json_encode($native) : 'missing')
                . '; segments=' . json_encode(array_values($segments)) . '.',
            $this->getSession()
        );
    }

    /**
     * Validate the two played regions around the deliberately unwatched 12-29.5 second fixture gap.
     *
     * @param array $intervals Persisted ledger or aggregate intervals.
     * @return bool Whether all intervals are positive, bounded and outside the skipped middle.
     */
    private function seek_intervals_exclude_unwatched_gap(array $intervals): bool {
        if (count($intervals) < 2) {
            return false;
        }
        foreach ($intervals as $interval) {
            if (!is_array($interval) || count($interval) !== 2 || !is_numeric($interval[0]) || !is_numeric($interval[1])) {
                return false;
            }
            $start = (float)$interval[0];
            $end = (float)$interval[1];
            if ($start < 0.0 || $end <= $start || $end > 60.0 || ($start < 29.5 && $end > 12.0)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Observe rollback recovery through native/SDK media APIs, then explicitly pause through the same surface.
     *
     * @When /^I pause the Video Learning Tool player after rollback recovery$/
     */
    public function i_pause_the_videolearningtool_player_after_rollback_recovery(): void {
        $deadline = microtime(true) + 15.0;
        $phasebegan = null;
        $phasetime = null;
        $lasttime = null;
        $waspaused = null;
        $observed = null;
        do {
            $raw = $this->getSession()->evaluateScript(
                "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                    . "if (media) {return JSON.stringify({time: media.currentTime, paused: media.paused,"
                    . "playing: !media.paused && !media.ended});}"
                    . "var fixture = window.__videolearningtoolBehatProvider;"
                    . "if (!fixture) {return null;}"
                    . "var state = fixture.getState();"
                    . "return JSON.stringify({time: fixture.getTime(), paused: state === 2, playing: state === 1});}())"
            );
            $observed = is_string($raw) ? json_decode($raw, true) : null;
            $time = is_array($observed) && is_numeric($observed['time'] ?? null) ? (float)$observed['time'] : null;
            $paused = !empty($observed['paused']);
            $playing = !empty($observed['playing']);
            if ($time !== null && $time >= 0.0 && $time < 25.0 && ($paused || $playing)) {
                if ($phasebegan === null || $waspaused !== $paused || ($lasttime !== null && $time < $lasttime - 0.25)) {
                    $phasebegan = microtime(true);
                    $phasetime = $time;
                }
                // Existing recovery guards last up to six seconds. Observe a stable media phase past that window.
                if (microtime(true) - $phasebegan >= 6.5 && ($paused || $time >= $phasetime + 6.0)) {
                    $this->getSession()->executeScript(
                        "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                            . "if (media) {media.pause(); return;}"
                            . "var fixture = window.__videolearningtoolBehatProvider;"
                            . "if (!fixture) {throw new Error('Video Learning Tool rollback player not found');}"
                            . "fixture.pause();}())"
                    );
                    return;
                }
                $lasttime = $time;
                $waspaused = $paused;
            } else {
                $phasebegan = null;
                $phasetime = null;
                $lasttime = null;
                $waspaused = null;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'Video Learning Tool rollback recovery did not reach a stable paused or advancing playback phase before '
                . 'the refused 30-second target. media=' . json_encode($observed) . '.',
            $this->getSession()
        );
    }

    /**
     * Require a paused native media or SDK-double player to settle at the actual validated frontier.
     *
     * @Then /^the paused Video Learning Tool player matches "(?P<username>[^"]+)" frontier in "(?P<activityname>[^"]+)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function paused_player_matches_validated_frontier(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $conditions = ['videolearningtoolid' => (int)$activity->id, 'userid' => (int)$user->id];
        $deadline = microtime(true) + 7.0;
        $stablefrontier = null;
        $stablesince = null;
        $time = null;
        $frontier = null;
        do {
            $frontier = (float)$DB->get_field('videolearningtool_state', 'lastposition', $conditions, MUST_EXIST);
            $time = $this->getSession()->evaluateScript(
                "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                    . "if (media) {return media.paused ? media.currentTime : null;}"
                    . "var fixture = window.__videolearningtoolBehatProvider;"
                    . "return fixture && fixture.getState() === 2 ? fixture.getTime() : null;}())"
            );
            if (is_numeric($time) && abs((float)$time - $frontier) <= 1.25) {
                if ($stablefrontier === null || abs($stablefrontier - $frontier) > 0.001) {
                    $stablefrontier = $frontier;
                    $stablesince = microtime(true);
                } else if ($stablesince !== null && microtime(true) - $stablesince >= 0.75) {
                    return;
                }
            } else {
                $stablefrontier = null;
                $stablesince = null;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'The paused Video Learning Tool player in "' . $activityname . '" did not settle at validated frontier '
                . var_export($frontier, true) . '; paused media time=' . var_export($time, true) . '.',
            $this->getSession()
        );
    }

    /**
     * Read persisted interactions and the actual Forum composer URL after rollback without changing completion.
     *
     * @Then /^post-rollback interactions for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)" retain safe timestamps$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function post_rollback_interactions_retain_safe_timestamps(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', (int)$activity->id, (int)$activity->course, false, MUST_EXIST);
        if (
            !empty($activity->allowseekforward)
            || (int)$activity->durationseconds !== 60
            || (int)$activity->completionpercent !== 5
            || (int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
        ) {
            throw new \coding_exception('Rollback assertions require a blocked-seek 60-second fixture with 5% completion.');
        }
        $url = $this->getSession()->getCurrentUrl();
        $forumparams = [];
        $query = parse_url($url, PHP_URL_QUERY);
        if (is_string($query)) {
            parse_str($query, $forumparams);
        }
        $forumtime = isset($forumparams['time']) && is_numeric($forumparams['time']) ? (float)$forumparams['time'] : null;
        $forumvalid = basename((string)parse_url($url, PHP_URL_PATH)) === 'forum_post.php'
            && (int)($forumparams['id'] ?? 0) === (int)$cm->id && $forumtime !== null;
        $expected = ['behat_test_reaction' => '', 'note' => 'Post-rollback note', 'bookmark' => 'Post-rollback bookmark'];
        $conditions = ['videolearningtoolid' => (int)$activity->id, 'userid' => (int)$user->id];
        $deadline = microtime(true) + 5.0;
        $state = false;
        $native = false;
        $events = [];
        do {
            $state = $DB->get_record('videolearningtool_state', $conditions);
            $native = $DB->get_record('course_modules_completion', [
                'coursemoduleid' => (int)$cm->id,
                'userid' => (int)$user->id,
            ]);
            $events = $DB->get_records('videolearningtool_reactev', $conditions + ['isdeleted' => 0], 'id ASC');
            $pauses = $DB->get_records(
                'videolearningtool_seg',
                $conditions + ['servervalidated' => 1, 'endreason' => 'pause'],
                'id DESC',
                '*',
                0,
                1
            );
            $pause = $pauses ? reset($pauses) : false;
            $safe = $state && $pause && count($events) === 3 && $forumvalid
                && abs($forumtime - (float)$state->lastposition) <= 1.25
                && hash_equals((string)$pause->sessionid, (string)($forumparams['sessionid'] ?? ''));
            $found = [];
            foreach ($events as $event) {
                $key = (string)$event->reactionkey;
                $found[$key] = true;
                $safe = $safe && array_key_exists($key, $expected)
                    && (int)$event->cmid === (int)$cm->id
                    && (float)$event->videotime >= 0.0
                    && abs((float)$event->videotime - (float)$state->lastposition) <= 1.25
                    && (float)$event->videotime < 22.0
                    && hash_equals((string)$pause->sessionid, (string)$event->sessionid);
                if ($key === 'behat_test_reaction') {
                    $safe = $safe && (int)$event->reactionid > 0 && (string)$event->reactionlabel === 'Test reaction';
                } else {
                    $safe = $safe && (string)$event->notetext === ($expected[$key] ?? null)
                        && (string)$event->notetype === $key;
                }
            }
            if (
                $safe && count($found) === 3 && $native
                && (float)$state->lastposition >= 3.0 && (float)$state->lastposition < 22.0
                && (float)$state->uniquecoveredseconds >= 3.0 && (float)$state->uniquecoveredseconds < 22.0
                && (float)$state->completionpercent >= 5.0 && (int)$state->iscompleted === 1
                && (int)$native->completionstate === COMPLETION_COMPLETE
            ) {
                return;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        throw new ExpectationException(
            'Post-rollback interactions in "' . $activityname . '" did not retain three same-session safe timestamps '
                . 'and completed viewing state. state=' . ($state ? json_encode($state) : 'missing')
                . '; native=' . ($native ? json_encode($native) : 'missing')
                . '; events=' . json_encode(array_values($events)) . '; forum=' . json_encode($forumparams) . '.',
            $this->getSession()
        );
    }

    /**
     * Seed validated watched evidence for a learner before a browser interaction scenario.
     *
     * @Given /^"(?P<username>[^"]+)" watched "(?P<activityname>[^"]+)" through "(?P<seconds>[0-9.]+)" seconds$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     * @param float $seconds End of the validated watched interval.
     */
    public function the_user_has_watched_videolearningtool_through_seconds(
        string $username,
        string $activityname,
        float $seconds
    ): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $videolearningtool = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance(
            'videolearningtool',
            (int)$videolearningtool->id,
            (int)$videolearningtool->course,
            false,
            MUST_EXIST
        );
        $duration = max(1.0, (float)($videolearningtool->durationseconds ?? 0));
        $end = min($duration, max(0.5, $seconds));
        $now = time();
        $videoid = (string)($videolearningtool->videoid ?? '');
        if ($videoid === '') {
            $videoid = 'behat-video';
        }

        $DB->delete_records('videolearningtool_seg', [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
        ]);
        $DB->delete_records('videolearningtool_state', [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
        ]);

        $DB->insert_record('videolearningtool_seg', (object)[
            'videolearningtoolid' => (int)$videolearningtool->id,
            'courseid' => (int)$videolearningtool->course,
            'cmid' => (int)$cm->id,
            'userid' => (int)$user->id,
            'videoid' => $videoid,
            'sessionid' => 'behatseed',
            'requestid' => 'behatseed-' . (int)$videolearningtool->id . '-' . (int)$user->id,
            'wallclockstart' => $now - (int)ceil($end),
            'wallclockend' => $now,
            'videotimestart' => 0.0,
            'videotimeend' => $end,
            'playbackrate' => 1.0,
            'endreason' => 'heartbeat',
            'servervalidated' => 1,
            'timecreated' => $now,
        ]);
        $DB->insert_record('videolearningtool_state', (object)[
            'videolearningtoolid' => (int)$videolearningtool->id,
            'courseid' => (int)$videolearningtool->course,
            'cmid' => (int)$cm->id,
            'userid' => (int)$user->id,
            'videoid' => $videoid,
            'lastposition' => $end,
            'durationseconds' => $duration,
            'serverlastactivity' => $now * 1000,
            'serverbudgetseconds' => $end,
            'servercreditedseconds' => $end,
            'uniquecoveredseconds' => $end,
            'completionpercent' => round(($end / $duration) * 100, 2),
            'intervaljson' => json_encode([[0.0, $end]], JSON_THROW_ON_ERROR),
            'iscompleted' => 0,
            'timemodified' => $now,
            'timecreated' => $now,
        ]);

        if ((int)$cm->completion === COMPLETION_TRACKING_AUTOMATIC) {
            $cminfo = \cm_info::create($cm);
            $state = \mod_videolearningtool\local\tracker::refresh_completion(
                $videolearningtool,
                $cminfo,
                (int)$user->id
            );
            $completion = new \completion_info(get_course((int)$videolearningtool->course));
            \mod_videolearningtool\local\tracker::update_moodle_completion_if_changed(
                $completion,
                $cminfo,
                (bool)$state->iscompleted,
                (int)$user->id
            );
        }
    }

    /**
     * Assert the persisted Moodle completion state after a browser interaction.
     *
     * @Then /^Moodle completion for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)" is "(?P<state>complete|incomplete)"$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     * @param string $state Expected Moodle completion state.
     */
    public function the_moodle_completion_state_for_videolearningtool_is(
        string $username,
        string $activityname,
        string $state
    ): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $videolearningtool = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance(
            'videolearningtool',
            (int)$videolearningtool->id,
            (int)$videolearningtool->course,
            false,
            MUST_EXIST
        );
        $record = $DB->get_record('course_modules_completion', [
            'coursemoduleid' => (int)$cm->id,
            'userid' => (int)$user->id,
        ]);
        $actualstate = $record ? (int)$record->completionstate : COMPLETION_INCOMPLETE;
        $completestates = [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS, COMPLETION_COMPLETE_FAIL];
        $actualcomplete = in_array($actualstate, $completestates, true);
        $expectedcomplete = $state === 'complete';

        if ($actualcomplete !== $expectedcomplete) {
            throw new ExpectationException(
                'Moodle completion for "' . $activityname . '" and user "' . $username
                    . '" is state ' . $actualstate . ' while expecting ' . $state . '.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert the Forum composer URL carries a safe Video Learning Tool timestamp.
     *
     * @Then /^the Video Learning Tool Forum time is between "(?P<minimum>[0-9.]+)" and "(?P<maximum>[0-9.]+)"$/
     * @param float $minimum Minimum accepted timestamp.
     * @param float $maximum Maximum accepted timestamp.
     */
    public function the_videolearningtool_forum_time_should_be_between(float $minimum, float $maximum): void {
        $query = parse_url($this->getSession()->getCurrentUrl(), PHP_URL_QUERY);
        $params = [];
        if (is_string($query)) {
            parse_str($query, $params);
        }
        $time = isset($params['time']) && is_numeric($params['time']) ? (float)$params['time'] : null;
        if ($time === null || $time < $minimum || $time > $maximum) {
            throw new ExpectationException(
                'Video Learning Tool Forum composer time ' . var_export($time, true)
                    . ' is outside the expected range ' . $minimum . '-' . $maximum . ' seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert the persisted seek boundary and the absence of aggregate credit for the skipped gap.
     *
     * @Then /^the seek segment for "(?P<username>[^"]+)" in "(?P<activityname>[^"]+)" matches the pre-seek time$/
     * @param string $username Moodle username.
     * @param string $activityname Video Learning Tool activity name.
     */
    public function the_latest_seek_segment_matches_the_pre_seek_browser_time(
        string $username,
        string $activityname
    ): void {
        global $DB;

        $expected = $this->getSession()->evaluateScript(
            '(function() { return window.__videolearningtoolBehatPreSeekTime ?? null; }())'
        );
        if (!is_numeric($expected)) {
            throw new ExpectationException(
                'The pre-seek Video Learning Tool browser timestamp was not captured.',
                $this->getSession()
            );
        }

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $videolearningtool = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $conditions = [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
            'endreason' => 'seek',
        ];
        $deadline = microtime(true) + 5.0;
        $segment = false;
        do {
            $records = $DB->get_records('videolearningtool_seg', $conditions, 'id DESC', '*', 0, 1);
            if ($records) {
                $segment = reset($records);
                break;
            }
            usleep(100000);
        } while (microtime(true) < $deadline);

        if (!$segment) {
            throw new ExpectationException(
                'No persisted Video Learning Tool seek segment was found for "' . $activityname . '" and user "'
                    . $username . '".',
                $this->getSession()
            );
        }

        $expectedend = (float)$expected;
        $actualstart = (float)$segment->videotimestart;
        $actualend = (float)$segment->videotimeend;
        $state = $DB->get_record('videolearningtool_state', [
            'videolearningtoolid' => (int)$videolearningtool->id,
            'userid' => (int)$user->id,
        ], '*', MUST_EXIST);
        $covered = (float)$state->uniquecoveredseconds;
        $lastposition = (float)$state->lastposition;
        $maximumallowed = $expectedend + 0.75;
        if (
            $actualstart < 0.0
            || $actualend <= $actualstart
            || abs($actualend - $expectedend) > 0.75
            || $covered > $maximumallowed
            || $lastposition > $maximumallowed
        ) {
            throw new ExpectationException(
                'Persisted seek segment [' . $actualstart . ', ' . $actualend . '] with servervalidated='
                    . (int)$segment->servervalidated . ', covered=' . $covered . ' and lastposition='
                    . $lastposition . ' does not preserve pre-seek browser boundary ' . $expectedend
                    . ' within 0.75 seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Assert that Moodle's grouped completion items use separate visual rows.
     *
     * @Then /^the Video Learning Tool completion requirements are stacked vertically$/
     */
    public function the_videolearningtool_completion_requirements_are_stacked_vertically(): void {
        $result = $this->getSession()->evaluateScript(<<<'JS'
(function() {
    const selector = '[data-videolearningtool-completion-grouped="1"]';
    const list = document.querySelector(selector);
    if (!list) {
        return JSON.stringify({found: false});
    }
    const completionRegion = list.closest('[data-region="completionrequirements"]');
    const items = Array.from(list.children).filter((item) =>
        item.matches('li, [role="listitem"]')
    );
    const style = window.getComputedStyle(list);
    const rectangles = items.map((item) => item.getBoundingClientRect());
    const stacked = rectangles.every((rectangle, index) =>
        index === 0 || rectangle.top >= rectangles[index - 1].bottom - 0.5
    );
    return JSON.stringify({
        found: true,
        incompletionregion: Boolean(completionRegion),
        itemcount: items.length,
        display: style.display,
        direction: style.flexDirection,
        stacked: stacked,
    });
}())
JS
        );
        $layout = json_decode((string)$result, true);
        if (
            !is_array($layout)
            || empty($layout['found'])
            || empty($layout['incompletionregion'])
            || ($layout['itemcount'] ?? 0) < 2
            || ($layout['display'] ?? '') !== 'flex'
            || ($layout['direction'] ?? '') !== 'column'
            || empty($layout['stacked'])
        ) {
            throw new ExpectationException(
                'Video Learning Tool completion requirements are not stacked vertically: ' . (string)$result,
                $this->getSession()
            );
        }
    }

    /**
     * Submit a real authenticated reset POST and verify its effects independently from the UI button.
     *
     * @When /^I submit a Video Learning Tool reset for "([^"]+)" in "([^"]+)" expecting "(denied|accepted)"$/
     * @param string $username Learner whose existing data is targeted.
     * @param string $activityname Video Learning Tool activity name.
     * @param string $outcome Expected permission decision.
     */
    public function i_submit_a_videolearningtool_reset_expecting(string $username, string $activityname, string $outcome): void {
        global $DB, $CFG;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('videolearningtool', (int)$activity->id, (int)$activity->course, false, MUST_EXIST);
        if ((int)$activity->grade !== 100) {
            throw new ExpectationException('The reset scenario requires its explicit points-grade fixture.', $this->getSession());
        }

        // Supply an ordinary Moodle grade fixture as well as the browser-earned playback/completion evidence.
        require_once($CFG->libdir . '/gradelib.php');
        $gradestatus = grade_update(
            'mod/videolearningtool',
            (int)$activity->course,
            'mod',
            'videolearningtool',
            (int)$activity->id,
            0,
            (object)['userid' => (int)$user->id, 'rawgrade' => 50]
        );
        if ($gradestatus !== GRADE_UPDATE_OK) {
            throw new ExpectationException('The native grade fixture could not be saved.', $this->getSession());
        }
        $before = $this->videolearningtool_reset_snapshot($activity, $user, (int)$cm->id);
        if (
            empty($before['target']['tables']['videolearningtool_seg'])
            || empty($before['target']['tables']['videolearningtool_state'])
            || empty($before['target']['completion']->completionstate)
            || empty($before['target']['grades'])
        ) {
            throw new ExpectationException('The reset scenario lacks persisted learner evidence.', $this->getSession());
        }
        $url = new moodle_url('/mod/videolearningtool/report.php', ['id' => (int)$cm->id]);
        $params = json_encode([
            'action' => $this->locate_path($url->out_as_local_url(false)),
            'id' => (int)$cm->id,
            'userid' => (int)$user->id,
        ], JSON_THROW_ON_ERROR);
        $script = <<<'JS'
(function(parameters) {
    if (!window.M || !M.cfg || !M.cfg.sesskey) {
        throw new Error('The real report page has no session key');
    }
    var form = document.createElement('form');
    form.method = 'post';
    form.action = parameters.action;
    var fields = {
        id: parameters.id,
        mode: 'student',
        resetaction: 'resetstudent',
        resetuserid: parameters.userid,
        sesskey: M.cfg.sesskey
    };
    Object.keys(fields).forEach(function(name) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = fields[name];
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
})(PARAMETERS);
JS;
        $this->getSession()->executeScript(str_replace('PARAMETERS', $params, $script));
        $success = get_string('report:studentreset', 'mod_videolearningtool');
        $ready = $this->getSession()->wait(
            15000,
            'document.readyState === "complete" && ('
                . 'document.querySelector("[data-rel=\"fatalerror\"]") !== null || '
                . '(document.body && document.body.textContent.indexOf(' . json_encode($success) . ') !== -1))'
        );
        if (!$ready) {
            throw new ExpectationException('The reset POST did not reach a decision page.', $this->getSession());
        }
        $page = $this->getSession()->getPage();
        $fatal = $page->findAll('css', '[data-rel="fatalerror"]');
        if ($outcome === 'denied') {
            $link = $page->find('css', '.errorcode a[href]');
            $path = $link ? parse_url($link->getAttribute('href'), PHP_URL_PATH) : '';
            $message = get_string(
                'nopermissions',
                'error',
                get_string('videolearningtool:managereactions', 'mod_videolearningtool')
            );
            if (
                count($fatal) !== 1 || strpos($fatal[0]->getText(), $message) === false
                || !is_string($path) || preg_match('~/nopermissions/?$~', $path) !== 1
                || $page->find('css', '[data-rel="debugging"], [data-rel="phpdebugmessage"]') !== null
            ) {
                throw new ExpectationException('Expected only the management-permission denial.', $this->getSession());
            }
        } else if (count($fatal) !== 0 || strpos($page->getText(), $success) === false) {
            throw new ExpectationException('The authorised reset did not report success.', $this->getSession());
        }
        $after = $this->videolearningtool_reset_snapshot($activity, $user, (int)$cm->id);
        if ($outcome === 'denied' && json_encode($before) !== json_encode($after)) {
            throw new ExpectationException(
                'The denied reset changed learner data or native grade/completion.',
                $this->getSession()
            );
        }
        if ($outcome === 'accepted') {
            foreach ($after['target']['tables'] as $records) {
                if (!empty($records)) {
                    throw new ExpectationException(
                        'The authorised reset retained plugin-owned learner data.',
                        $this->getSession()
                    );
                }
            }
            foreach ($after['target']['grades'] as $grade) {
                if ($grade->rawgrade !== null || $grade->finalgrade !== null) {
                    throw new ExpectationException('The authorised reset retained the native grade.', $this->getSession());
                }
            }
            if (
                !empty($after['target']['completion']->completionstate)
                || json_encode($before['others']) !== json_encode($after['others'])
            ) {
                throw new ExpectationException('The reset retained completion or changed another learner.', $this->getSession());
            }
        }
        // Restore a normal report before Moodle's automatic exception hook runs; no error hook is disabled.
        $this->i_open_the_videolearningtool_report_for_learner($activityname, $username);
    }

    /**
     * Read target and other-learner snapshots across plugin data, native grades and native completion.
     *
     * @param stdClass $activity Existing Video Learning Tool activity.
     * @param stdClass $user Target learner.
     * @param int $cmid Activity course-module id.
     * @return array Persisted records, without normalising away any mutation.
     */
    private function videolearningtool_reset_snapshot(stdClass $activity, stdClass $user, int $cmid): array {
        global $DB;

        $snapshot = ['target' => ['tables' => []], 'others' => ['tables' => []]];
        $tables = [
            'videolearningtool_seg',
            'videolearningtool_state',
            'videolearningtool_reactev',
            'videolearningtool_integrity',
            'videolearningtool_acknowledge',
        ];
        foreach ($tables as $table) {
            $snapshot['target']['tables'][$table] = $DB->get_records($table, [
                'videolearningtoolid' => (int)$activity->id, 'userid' => (int)$user->id,
            ], 'id ASC');
            $snapshot['others']['tables'][$table] = $DB->get_records_select(
                $table,
                'videolearningtoolid = :activityid AND userid <> :userid',
                ['activityid' => (int)$activity->id, 'userid' => (int)$user->id],
                'id ASC'
            );
        }
        $snapshot['target']['completion'] = $DB->get_record('course_modules_completion', [
            'coursemoduleid' => $cmid, 'userid' => (int)$user->id,
        ]);
        $snapshot['others']['completion'] = $DB->get_records_select(
            'course_modules_completion',
            'coursemoduleid = :cmid AND userid <> :userid',
            ['cmid' => $cmid, 'userid' => (int)$user->id],
            'id ASC'
        );
        $itemid = (int)$DB->get_field('grade_items', 'id', [
            'itemtype' => 'mod', 'itemmodule' => 'videolearningtool', 'iteminstance' => (int)$activity->id, 'itemnumber' => 0,
        ], MUST_EXIST);
        $snapshot['target']['grades'] = $DB->get_records('grade_grades', [
            'itemid' => $itemid, 'userid' => (int)$user->id,
        ], 'id ASC');
        $snapshot['others']['grades'] = $DB->get_records_select(
            'grade_grades',
            'itemid = :itemid AND userid <> :userid',
            ['itemid' => $itemid, 'userid' => (int)$user->id],
            'id ASC'
        );
        return $snapshot;
    }
    /**
     * Verify real accepted rows retain contiguous viewing after a pause/resume cycle.
     *
     * @Then /^the watched Video Learning Tool progress for "([^"]+)" in "([^"]+)" is contiguous and retained$/
     * @param string $username Learner username.
     * @param string $activityname Activity name.
     */
    public function watched_progress_is_contiguous_and_retained(string $username, string $activityname): void {
        global $DB;

        $user = $DB->get_record('user', ['username' => $username], '*', MUST_EXIST);
        $activity = $DB->get_record('videolearningtool', ['name' => $activityname], '*', MUST_EXIST);
        $where = ['videolearningtoolid' => $activity->id, 'userid' => $user->id];
        $rows = $DB->get_records('videolearningtool_seg', $where + ['servervalidated' => 1], 'videotimestart, id');
        $state = $DB->get_record('videolearningtool_state', $where, '*', MUST_EXIST);
        $frontier = 0.0;
        foreach ($rows as $row) {
            if ((float)$row->videotimestart > $frontier + 0.5) {
                throw new ExpectationException('A legitimate watched interval was lost after pause/resume.', $this->getSession());
            }
            $frontier = max($frontier, (float)$row->videotimeend);
        }
        $percent = round(100 * (float)$state->uniquecoveredseconds / (float)$activity->durationseconds, 2);
        if (
            $frontier < 3 || (float)$state->uniquecoveredseconds < $frontier - 0.5 ||
                abs((float)$state->completionpercent - $percent) > 0.01
        ) {
            throw new ExpectationException('Watched seconds or the configured-duration percentage was lost.', $this->getSession());
        }
    }

    /**
     * Allow genuine fixture playback to reach a future timestamp before short range assertions.
     *
     * @When /^I watch the Video Learning Tool player through "(?P<seconds>[0-9.]+)" seconds$/
     * @param float $seconds Target time in the deterministic sixty-second fixture.
     */
    public function i_watch_the_videolearningtool_player_through_seconds(float $seconds): void {
        if ($seconds <= 0 || $seconds > 55) {
            throw new \coding_exception('The deterministic watching step requires a target between zero and 55 seconds.');
        }
        $condition = sprintf(
            "(function() {var media = document.querySelector('#mod-videolearningtool-player video');"
                . "if (media) {return !media.paused && media.currentTime >= %.6F;}"
                . "var fixture = window.__videolearningtoolBehatProvider;"
                . "return !!fixture && fixture.getState() === 1 && fixture.getTime() >= %.6F;}())",
            $seconds,
            $seconds
        );
        if (!$this->getSession()->wait(30000, $condition)) {
            throw new ExpectationException(
                'Real Video Learning Tool playback did not reach the requested fixture time within thirty seconds.',
                $this->getSession()
            );
        }
    }

    /**
     * Submit the reserved sixty-second fixture through the real settings-form handler.
     *
     * Install the SDK double and click in the same browser task, so a pending live
     * SDK load cannot replace the fixture before the submit microtasks execute.
     * This Behat context never changes application code, DB evidence or real video ids.
     *
     * @When /^I submit Video Learning Tool settings with deterministic YouTube duration metadata$/
     */
    public function i_submit_videolearningtool_settings_with_fixture_duration(): void {
        $script = "(function() {var field = document.getElementById('id_youtubeurl');"
            . "var source = document.getElementById('id_videosource');"
            . "var button = document.querySelector('[name=submitbutton2]');"
            . "if (!field || !source || source.value !== 'youtube' || !button"
            . " || field.value !== 'https://www.youtube.com/watch?v=VTBehat0001') {"
            . "throw new Error('Duration fixture requires the reserved YouTube settings form.');}"
            . "window.YT = window.YT || {}; window.YT.Player = function(id, options) {"
            . "if (options.videoId !== 'VTBehat0001') {throw new Error('Unexpected duration fixture video.');}"
            . "var player = {getDuration: function() {return 60;}, mute: function() {},"
            . "playVideo: function() {}, destroy: function() {}};"
            . "Promise.resolve().then(function() {options.events.onReady({target: player});});"
            . "return player;}; window.__videolearningtoolBehatDurationSubmission = true; button.click();}());";
        $this->getSession()->executeScript($script);
        $condition = "!window.__videolearningtoolBehatDurationSubmission && document.readyState === 'complete'";
        if (!$this->getSession()->wait(20000, $condition)) {
            throw new ExpectationException(
                'Fixture duration validation did not reach an ordinary server form response.',
                $this->getSession()
            );
        }
    }

    /**
     * Compare saved settings after real Moodle duplication or a browser form submission.
     *
     * @Then /^the Video Learning Tool settings in "([^"]+)" match "([^"]+)"$/
     * @param string $copyname Activity copy name.
     * @param string $sourcename Original activity name.
     */
    public function the_videolearningtool_settings_match(string $copyname, string $sourcename): void {
        global $DB;

        $source = $DB->get_record('videolearningtool', ['name' => $sourcename], '*', MUST_EXIST);
        $copy = $DB->get_record('videolearningtool', ['name' => $copyname, 'course' => $source->course], '*', MUST_EXIST);
        foreach (get_object_vars($source) as $field => $value) {
            if (in_array($field, ['id', 'name', 'timemodified', 'timecreated'], true)) {
                continue;
            }
            if ($value != $copy->{$field}) {
                throw new ExpectationException('The copied activity lost setting: ' . $field, $this->getSession());
            }
        }
    }
}
