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
use mod_videolearningtool\admin\setting_int_range;
use mod_videolearningtool\admin\setting_nonnegative_int;
use mod_videolearningtool\admin\setting_retention_days;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * PHPUnit coverage for custom admin setting validation.
 *
 * @package    mod_videolearningtool
 * @category   test
 * @copyright  2026
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(setting_nonnegative_int::class)]
#[CoversClass(setting_int_range::class)]
#[CoversClass(setting_retention_days::class)]
final class admin_settings_test extends advanced_testcase {
    /**
     * Load Moodle admin setting base classes before instantiating plugin settings.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->libdir . '/adminlib.php');
    }

    /**
     * Non-negative integer settings accept zero and reject unsafe values.
     */
    public function test_nonnegative_int_validation_accepts_zero_and_rejects_invalid_values(): void {
        $setting = new setting_nonnegative_int('mod_videolearningtool/testnonnegative', 'Test', 'Test', 0, PARAM_INT);

        $this->assertTrue($setting->validate('0'));
        $this->assertTrue($setting->validate('730'));
        $this->assertNotTrue($setting->validate('-1'));
        $this->assertNotTrue($setting->validate('1.5'));
        $this->assertNotTrue($setting->validate('3651'));
    }

    /**
     * Range settings enforce both configured boundaries.
     */
    public function test_int_range_validation_enforces_configured_bounds(): void {
        $setting = new setting_int_range('mod_videolearningtool/testrange', 'Test', 'Test', 100, 20, 500);

        $this->assertTrue($setting->validate('20'));
        $this->assertTrue($setting->validate('500'));
        $this->assertNotTrue($setting->validate('19'));
        $this->assertNotTrue($setting->validate('501'));
        $this->assertNotTrue($setting->validate('abc'));
    }

    /**
     * Unlimited retention cannot be saved without explicit administrator confirmation.
     */
    public function test_unlimited_retention_requires_explicit_confirmation(): void {
        $this->resetAfterTest();

        unset($_POST['s_mod_videolearningtool_retentionunlimitedconfirmed']);
        set_config('retentionperioddays', 730, 'mod_videolearningtool');

        $setting = new setting_retention_days(
            'mod_videolearningtool/retentionperioddays',
            'Retention',
            'Retention',
            730,
            PARAM_INT
        );

        $result = $setting->write_setting('0');

        $this->assertSame(get_string('setting:retentionunlimitedconfirm_required', 'mod_videolearningtool'), $result);
        $this->assertSame('730', get_config('mod_videolearningtool', 'retentionperioddays'));
    }

    /**
     * Confirmed unlimited retention is persisted and finite retention clears the confirmation marker.
     */
    public function test_retention_transition_is_persisted_after_confirmation(): void {
        $this->resetAfterTest();

        $setting = new setting_retention_days(
            'mod_videolearningtool/retentionperioddays',
            'Retention',
            'Retention',
            730,
            PARAM_INT
        );

        $_POST['s_mod_videolearningtool_retentionunlimitedconfirmed'] = '1';
        try {
            set_config('retentionperioddays', 730, 'mod_videolearningtool');
            $this->assertSame('', $setting->write_setting('0'));
            $this->assertSame('0', get_config('mod_videolearningtool', 'retentionperioddays'));

            set_config('retentionunlimitedconfirmed', 1, 'mod_videolearningtool');
            $this->assertSame('', $setting->write_setting('365'));
            $this->assertSame('365', get_config('mod_videolearningtool', 'retentionperioddays'));
            $this->assertSame('0', get_config('mod_videolearningtool', 'retentionunlimitedconfirmed'));
        } finally {
            unset($_POST['s_mod_videolearningtool_retentionunlimitedconfirmed']);
        }
    }
}
