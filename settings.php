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
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 */

defined('MOODLE_INTERNAL') || die();

if (has_capability('moodle/site:config', context_system::instance())) {
    $ADMIN->add('modsettings', new admin_externalpage(
        'mod_videolearningtool_providercheck',
        get_string('providercheck:title', 'mod_videolearningtool'),
        new moodle_url('/mod/videolearningtool/provider_check.php'),
        'moodle/site:config',
        true
    ));
}

if ($ADMIN->fulltree) {
    // Source availability is enforced on save, playback and telemetry requests.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_sources',
        get_string('setting:heading_sources', 'mod_videolearningtool'),
        get_string('setting:heading_sources_desc', 'mod_videolearningtool')
    ));
    $sourcecounts = \mod_videolearningtool\local\video_source_policy::usage_counts();
    foreach (\mod_videolearningtool\local\video_source_policy::SOURCES as $source) {
        $settings->add(new admin_setting_configcheckbox(
            'mod_videolearningtool/enable' . $source,
            get_string('setting:enablesource', 'mod_videolearningtool', get_string('source:' . $source, 'mod_videolearningtool')),
            get_string('setting:enablesource_desc', 'mod_videolearningtool', $sourcecounts[$source]),
            1
        ));
    }

    // Reference Moodle's existing OAuth services; credentials remain owned by core.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_providerconnections',
        get_string('setting:heading_providerconnections', 'mod_videolearningtool'),
        get_string('setting:heading_providerconnections_desc', 'mod_videolearningtool')
    ));
    $settings->add(new admin_setting_configselect(
        'mod_videolearningtool/microsoftissuerid',
        get_string('setting:microsoftissuerid', 'mod_videolearningtool'),
        get_string('setting:microsoftissuerid_desc', 'mod_videolearningtool'),
        0,
        \mod_videolearningtool\local\provider_connection::issuer_options('microsoft')
    ));
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/providercheck',
        '',
        html_writer::link(
            new moodle_url('/mod/videolearningtool/provider_check.php'),
            get_string('providercheck:title', 'mod_videolearningtool')
        )
    ));

    // Show a persistent admin warning when GD is not available.
    if (!function_exists('imagecreatefromstring')) {
        $settings->add(new admin_setting_heading(
            'mod_videolearningtool/gd_missing_warning',
            '',
            html_writer::div(
                html_writer::tag(
                    'strong',
                    get_string('setting:gd_missing_title', 'mod_videolearningtool')
                ) . ' ' .
                get_string('setting:gd_missing_desc', 'mod_videolearningtool'),
                'alert alert-warning'
            )
        ));
    }

    // Privacy and data retention.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_privacy',
        get_string('setting:heading_privacy', 'mod_videolearningtool'),
        get_string('setting:heading_privacy_desc', 'mod_videolearningtool')
    ));

    $retentiondays = get_config('mod_videolearningtool', 'retentionperioddays');
    $retentiondays = ($retentiondays === false || $retentiondays === null || $retentiondays === '')
        ? 730 : (int)$retentiondays;
    if ($retentiondays === 0) {
        $settings->add(new admin_setting_heading(
            'mod_videolearningtool/retention_unlimited_warning',
            '',
            html_writer::div(
                html_writer::tag('strong', get_string('setting:retentionunlimitedwarning_title', 'mod_videolearningtool')) . ' ' .
                get_string('setting:retentionunlimitedwarning_desc', 'mod_videolearningtool'),
                'alert alert-warning'
            )
        ));
    }

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/retentionunlimitedconfirmed',
        get_string('setting:retentionunlimitedconfirm', 'mod_videolearningtool'),
        get_string('setting:retentionunlimitedconfirm_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_retention_days(
        'mod_videolearningtool/retentionperioddays',
        get_string('setting:retentionperioddays', 'mod_videolearningtool'),
        get_string('setting:retentionperioddays_desc', 'mod_videolearningtool') . ' ' .
            html_writer::span(get_string('setting:retentionprivacynotice', 'mod_videolearningtool'), 'text-warning fw-semibold'),
        730,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/strictsessionvalidation',
        get_string('setting:strictsessionvalidation', 'mod_videolearningtool'),
        get_string('setting:strictsessionvalidation_desc', 'mod_videolearningtool'),
        0
    ));

    $validationfallbackdesc = get_string('setting:validationfallbackdays_desc', 'mod_videolearningtool') . ' ' .
        html_writer::span(
            get_string('setting:validationfallbackdays_privacywarning', 'mod_videolearningtool'),
            'text-warning fw-semibold'
        );
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/validationfallbackdays',
        get_string('setting:validationfallbackdays', 'mod_videolearningtool'),
        $validationfallbackdesc,
        30,
        0,
        730
    ));

    // Performance.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_performance',
        get_string('setting:heading_performance', 'mod_videolearningtool'),
        ''
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/heartbeatinterval',
        get_string('setting:heartbeatinterval', 'mod_videolearningtool'),
        get_string('setting:heartbeatinterval_desc', 'mod_videolearningtool'),
        30,
        5,
        300
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/reportclusterlimit',
        get_string('setting:reportclusterlimit', 'mod_videolearningtool'),
        get_string('setting:reportclusterlimit_desc', 'mod_videolearningtool'),
        2000,
        500,
        10000
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/reportnotespagesize',
        get_string('setting:reportnotespagesize', 'mod_videolearningtool'),
        get_string('setting:reportnotespagesize_desc', 'mod_videolearningtool'),
        100,
        20,
        500
    ));

    // Privacy threshold for aggregate summaries outside the exact Analytics dashboards.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/analyticsminusers',
        get_string('setting:analyticsminusers', 'mod_videolearningtool'),
        get_string('setting:analyticsminusers_desc', 'mod_videolearningtool'),
        5,
        2,
        50
    ));

    // Integrity indicators and learner focus controls.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_integrity',
        get_string('setting:heading_integrity', 'mod_videolearningtool'),
        get_string('setting:heading_integrity_desc', 'mod_videolearningtool')
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/randompauseminseconds',
        get_string('setting:randompauseminseconds', 'mod_videolearningtool'),
        get_string('setting:randompauseminseconds_desc', 'mod_videolearningtool'),
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_DEFAULT_MIN_SECONDS,
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_ALLOWED_MIN_SECONDS,
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_ALLOWED_MAX_SECONDS
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/randompausemaxseconds',
        get_string('setting:randompausemaxseconds', 'mod_videolearningtool'),
        get_string('setting:randompausemaxseconds_desc', 'mod_videolearningtool'),
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_DEFAULT_MAX_SECONDS,
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_ALLOWED_MIN_SECONDS,
        \mod_videolearningtool\local\integrity::RANDOM_PAUSE_ALLOWED_MAX_SECONDS
    ));

    $settings->add(new admin_setting_configselect(
        'mod_videolearningtool/focuslosspolicy',
        get_string('setting:focuslosspolicy', 'mod_videolearningtool'),
        get_string('setting:focuslosspolicy_desc', 'mod_videolearningtool'),
        \mod_videolearningtool\local\integrity::FOCUS_POLICY_HIDDEN_ONLY,
        [
            \mod_videolearningtool\local\integrity::FOCUS_POLICY_HIDDEN_ONLY =>
                get_string('setting:focuslosspolicy_hiddenonly', 'mod_videolearningtool'),
            \mod_videolearningtool\local\integrity::FOCUS_POLICY_STRICT =>
                get_string('setting:focuslosspolicy_strict', 'mod_videolearningtool'),
        ]
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/focuslossgraceseconds',
        get_string('setting:focuslossgraceseconds', 'mod_videolearningtool'),
        get_string('setting:focuslossgraceseconds_desc', 'mod_videolearningtool'),
        \mod_videolearningtool\local\integrity::FOCUS_LOSS_DEFAULT_GRACE_SECONDS,
        0,
        \mod_videolearningtool\local\integrity::FOCUS_LOSS_MAX_GRACE_SECONDS
    ));

    // Accessibility and assistive technology announcements.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_accessibility',
        get_string('setting:heading_accessibility', 'mod_videolearningtool'),
        get_string('setting:heading_accessibility_desc', 'mod_videolearningtool')
    ));

    // Stored in milliseconds to match the JavaScript configuration value.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/reactionannouncementinterval',
        get_string('setting:reactionannouncementinterval', 'mod_videolearningtool'),
        get_string('setting:reactionannouncementinterval_desc', 'mod_videolearningtool'),
        30000,
        0,
        120000
    ));

    // Stored in milliseconds because the debounce window is sub-second and consumed directly by JavaScript.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/reactionreadydebouncems',
        get_string('setting:reactionreadydebouncems', 'mod_videolearningtool'),
        get_string('setting:reactionreadydebouncems_desc', 'mod_videolearningtool'),
        400,
        0,
        2000
    ));


    // Stored in milliseconds and consumed directly by the shared status-message JavaScript helper.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/statusinfotimeoutms',
        get_string('setting:statusinfotimeoutms', 'mod_videolearningtool'),
        get_string('setting:statusinfotimeoutms_desc', 'mod_videolearningtool'),
        8000,
        4000,
        20000
    ));

    // Error messages stay visible longer than informational feedback for WCAG-friendly recovery.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/statuserrortimeoutms',
        get_string('setting:statuserrortimeoutms', 'mod_videolearningtool'),
        get_string('setting:statuserrortimeoutms_desc', 'mod_videolearningtool'),
        6000,
        6000,
        30000
    ));

    // Player behaviour.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_player',
        get_string('setting:heading_player', 'mod_videolearningtool'),
        ''
    ));

    // Playback speeds: multiselect checkboxes.
    // Admin selects which speeds are available on the platform.
    // Teachers can restrict/extend for individual activities.
    $speedoptions = [
        '0.25' => '0.25×',
        '0.5'  => '0.5×',
        '0.75' => '0.75×',
        '1'    => '1× (' . get_string('setting:speed_normal', 'mod_videolearningtool') . ')',
        '1.25' => '1.25×',
        '1.5'  => '1.5×',
        '1.75' => '1.75×',
        '2'    => '2×',
        '3'    => '3×',
        '4'    => '4×',
    ];
    $settings->add(new admin_setting_configmultiselect(
        'mod_videolearningtool/playbackspeeds',
        get_string('setting:playbackspeeds', 'mod_videolearningtool'),
        get_string('setting:playbackspeeds_desc', 'mod_videolearningtool'),
        ['0.75', '1', '1.25', '1.5', '2'], // Default.
        $speedoptions
    ));

    // Maximum playback rate: students cannot exceed this speed even if a higher.
    // Rate is in the allowed list. 0 = no limit (default).
    // Values are stored as hundredths (150 = 1.5x), matching mod_form.php.
    // And the JS configuration (config.maxplaybackrate / 100). Do not use float strings ('1.5').
    $settings->add(new admin_setting_configselect(
        'mod_videolearningtool/maxplaybackrate',
        get_string('setting:maxplaybackrate', 'mod_videolearningtool'),
        get_string('setting:maxplaybackrate_desc', 'mod_videolearningtool'),
        0, // 0 = no hard cap.
        [
            0   => get_string('setting:maxplaybackrate_nolimit', 'mod_videolearningtool'),
            100 => '1×',
            125 => '1.25×',
            150 => '1.5×',
            175 => '1.75×',
            200 => '2×',
            300 => '3×',
            400 => '4×',
        ]
    ));

    // Distraction-free mode: hides Moodle header/footer for embedded use.
    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/distractionfree',
        get_string('setting:distractionfree', 'mod_videolearningtool'),
        get_string('setting:distractionfree_desc', 'mod_videolearningtool'),
        0
    ));

    // Resume playback: global default.
    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/resumeplayback',
        get_string('setting:resumeplayback', 'mod_videolearningtool'),
        get_string('setting:resumeplayback_desc', 'mod_videolearningtool'),
        0
    ));

    // Personal student notes: global default.
    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/studentnotesenabled',
        get_string('setting:studentnotesenabled', 'mod_videolearningtool'),
        get_string('setting:studentnotesenabled_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/bookmarksenabled',
        get_string('setting:bookmarksenabled', 'mod_videolearningtool'),
        get_string('setting:bookmarksenabled_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/bookmarkmaxlength',
        get_string('setting:bookmarkmaxlength', 'mod_videolearningtool'),
        get_string('setting:bookmarkmaxlength_desc', 'mod_videolearningtool'),
        120,
        20,
        255
    ));

    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/notemaxlength',
        get_string('setting:notemaxlength', 'mod_videolearningtool'),
        get_string('setting:notemaxlength_desc', 'mod_videolearningtool'),
        2000,
        100,
        10000
    ));

    // Default player behaviour.

    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_playerbehavior',
        get_string('setting:heading_playerbehavior', 'mod_videolearningtool'),
        get_string('setting:heading_playerbehavior_desc', 'mod_videolearningtool')
    ));

    // Max player width.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/playerwidth',
        get_string('setting:playerwidth', 'mod_videolearningtool'),
        get_string('setting:playerwidth_desc', 'mod_videolearningtool'),
        960,
        1,
        4096
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_autoplay',
        get_string('autoplay', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_loop',
        get_string('loop', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_startmuted',
        get_string('startmuted', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_allowdownload',
        get_string('allowdownload', 'mod_videolearningtool'),
        get_string('setting:allowdownload_desc', 'mod_videolearningtool'),
        0
    ));

    // Rewind step (seconds). Site value 0 intentionally disables rewind buttons globally.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/rewindstep',
        get_string('setting:rewindstep', 'mod_videolearningtool'),
        get_string('setting:rewindstep_desc', 'mod_videolearningtool'),
        10,
        0,
        300
    ));

    // Fast-forward step (seconds). Site value 0 intentionally disables fast-forward buttons globally.
    $settings->add(new \mod_videolearningtool\admin\setting_int_range(
        'mod_videolearningtool/fastforwardstep',
        get_string('setting:fastforwardstep', 'mod_videolearningtool'),
        get_string('setting:fastforwardstep_desc', 'mod_videolearningtool'),
        10,
        0,
        300
    ));

    // Captions / subtitles.
    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_captions',
        get_string('captions', 'mod_videolearningtool'),
        get_string('setting:default_captions_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configtext(
        'mod_videolearningtool/default_captionslang',
        get_string('captionslang', 'mod_videolearningtool'),
        get_string('setting:captionslang_desc', 'mod_videolearningtool'),
        '',
        PARAM_LANG
    ));

    // HTML5 player controls for upload source only.

    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_html5controls',
        get_string('setting:heading_html5controls', 'mod_videolearningtool'),
        get_string('setting:heading_html5controls_desc', 'mod_videolearningtool')
    ));

    $html5controloptions = [
        'play'        => get_string(
            'ctrl:play',
            'mod_videolearningtool'
        ),
        'rewind'      => get_string(
            'ctrl:rewind',
            'mod_videolearningtool'
        ),
        'fastforward' => get_string('ctrl:fastforward', 'mod_videolearningtool'),
        'progress'    => get_string(
            'ctrl:progress',
            'mod_videolearningtool'
        ),
        'current'     => get_string(
            'ctrl:current',
            'mod_videolearningtool'
        ),
        'duration'    => get_string(
            'ctrl:duration',
            'mod_videolearningtool'
        ),
        'mute'        => get_string(
            'ctrl:mute',
            'mod_videolearningtool'
        ),
        'volume'      => get_string(
            'ctrl:volume',
            'mod_videolearningtool'
        ),
        'speed'       => get_string(
            'ctrl:speed',
            'mod_videolearningtool'
        ),
        'pip'         => get_string(
            'ctrl:pip',
            'mod_videolearningtool'
        ),
        'fullscreen'  => get_string(
            'ctrl:fullscreen',
            'mod_videolearningtool'
        ),
        'download'    => get_string(
            'ctrl:download',
            'mod_videolearningtool'
        ),
    ];
    $settings->add(new admin_setting_configmultiselect(
        'mod_videolearningtool/html5controls',
        get_string('setting:html5controls', 'mod_videolearningtool'),
        get_string('setting:html5controls_desc', 'mod_videolearningtool'),
        ['play', 'rewind', 'fastforward', 'progress', 'current', 'duration',
         'mute', 'volume', 'speed', 'fullscreen'],
        $html5controloptions
    ));

    // Default player behaviour.

    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_defaults',
        get_string('setting:heading_defaults', 'mod_videolearningtool'),
        get_string('setting:heading_defaults_desc', 'mod_videolearningtool')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_showcontrols',
        get_string('showcontrols', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_showfullscreen',
        get_string('showfullscreen', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_disablekeyboard',
        get_string('disablekeyboard', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_allowseekforward',
        get_string('allowseekforward', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_allowseekbackward',
        get_string('allowseekbackward', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'mod_videolearningtool/default_allowplaybackratechange',
        get_string('allowplaybackratechange', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'mod_videolearningtool/default_completionpercent',
        get_string('completionpercent', 'mod_videolearningtool'),
        get_string('setting:default_completionpercent_desc', 'mod_videolearningtool'),
        0,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configselect(
        'mod_videolearningtool/default_clusterwindow',
        get_string('clusterwindow', 'mod_videolearningtool'),
        get_string('setting:default_desc', 'mod_videolearningtool'),
        30,
        [10 => 10, 15 => 15, 20 => 20, 30 => 30, 60 => 60]
    ));

    // CSV export defaults.
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_csvexport',
        get_string('setting:heading_csvexport', 'mod_videolearningtool'),
        get_string('setting:heading_csvexport_desc', 'mod_videolearningtool')
    ));

    $settings->add(new admin_setting_configselect(
        'mod_videolearningtool/csvdelimiter',
        get_string('setting:csvdelimiter', 'mod_videolearningtool'),
        get_string('setting:csvdelimiter_desc', 'mod_videolearningtool'),
        \mod_videolearningtool\local\csv_export::DELIMITER_COMMA,
        \mod_videolearningtool\local\csv_export::delimiter_options()
    ));

    $settings->add(new admin_setting_configmulticheckbox(
        'mod_videolearningtool/csvexportfields',
        get_string('setting:csvexportfields', 'mod_videolearningtool'),
        get_string('setting:csvexportfields_desc', 'mod_videolearningtool'),
        ['coursefullname' => 1, 'instancename' => 1, 'username' => 1, 'email' => 1],
        \mod_videolearningtool\local\csv_export::field_options(null)
    ));

    // Reaction presets.

    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/heading_presets',
        get_string('setting:heading_presets', 'mod_videolearningtool'),
        get_string('setting:heading_presets_desc', 'mod_videolearningtool')
    ));

    $presetsurl = new moodle_url('/mod/videolearningtool/presets.php');
    $settings->add(new admin_setting_heading(
        'mod_videolearningtool/presets_link',
        '',
        html_writer::link(
            $presetsurl,
            get_string('presets:manage', 'mod_videolearningtool'),
            ['class' => 'btn btn-secondary']
        )
    ));
}
