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

namespace mod_videolearningtool\local;

use html_writer;

/**
 * Builds source, duration, player/timed-text, CSV, Forum, integrity and acknowledgement form groups.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class form_definition {
    /**
     * Add the source selector with enabled defaults and an explicit disabled edit value.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param string $current Existing source, or empty when creating an activity.
     */
    public static function add_source_elements(\MoodleQuickForm $mform, string $current = ''): void {
        $mform->addElement('header', 'videosourceheader', get_string('videosource', 'mod_videolearningtool'));
        $options = video_source_policy::options($current);
        $mform->addElement('select', 'videosource', get_string('videosource', 'mod_videolearningtool'), $options);
        $mform->setType('videosource', PARAM_ALPHA);
        $mform->setDefault('videosource', (string)array_key_first($options));
    }

    /**
     * Add duration fields and register the matching DOM JSON configuration on the supplied page.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \moodle_page $page Original activity form page.
     */
    public static function add_duration_elements(\MoodleQuickForm $mform, \moodle_page $page): void {
        $durationelement = $mform->addElement(
            'text',
            'durationseconds',
            get_string('durationseconds', 'mod_videolearningtool'),
            ['size' => 10]
        );
        $mform->setType('durationseconds', PARAM_FLOAT);
        $mform->setDefault('durationseconds', 0);
        $mform->addHelpButton('durationseconds', 'durationseconds', 'mod_videolearningtool');
        // Ephemeral browser metadata, bound to the submitted source; never an activity field.
        $mform->addElement('hidden', 'durationprobe', '', ['id' => 'id_durationprobe']);
        $mform->setType('durationprobe', PARAM_RAW_TRIMMED);
        $mform->addElement(
            'static',
            'durationseconds_auto_note',
            '',
            html_writer::tag(
                'small',
                get_string('durationseconds_auto_note', 'mod_videolearningtool'),
                [
                    'id' => 'videolearningtool-durationseconds-auto-note',
                    'class' => 'text-muted form-text',
                    'role' => 'status',
                    'aria-live' => 'polite',
                ]
            )
        );
        $durationhumantoken = '__VIDEOLEARNINGTOOL_DURATION_HUMAN__';
        $mform->addElement(
            'static',
            'durationseconds_human',
            '',
            html_writer::tag(
                'small',
                get_string('durationseconds_human', 'mod_videolearningtool', '00:00:00'),
                [
                    'id' => 'videolearningtool-durationseconds-human',
                    'class' => 'text-muted form-text',
                    'role' => 'status',
                    'aria-live' => 'polite',
                    'aria-atomic' => 'true',
                ]
            )
        );
        $durationelement->updateAttributes([
            'aria-describedby' => 'videolearningtool-durationseconds-auto-note videolearningtool-durationseconds-human',
        ]);

        $durationtoken = '__VIDEOLEARNINGTOOL_DURATION__';
        $durationconfigid = 'videolearningtool-duration-config';
        $durationconfig = [
            'sourceid' => 'id_videosource',
            'youtubeid' => 'id_youtubeurl',
            'vimeoid' => 'id_vimeourl',
            'fileid' => 'id_videofile',
            'durationid' => 'id_durationseconds',
            'probeid' => 'id_durationprobe',
            'noteid' => 'videolearningtool-durationseconds-auto-note',
            'humanid' => 'videolearningtool-durationseconds-human',
            'maximum' => 86400,
            'messages' => [
                'idle' => get_string('durationseconds_auto_note', 'mod_videolearningtool'),
                'detecting' => get_string('durationseconds_auto_detecting', 'mod_videolearningtool'),
                'success' => get_string('durationseconds_auto_success', 'mod_videolearningtool', $durationtoken),
                'manual' => get_string('durationseconds_auto_manual', 'mod_videolearningtool', $durationtoken),
                'unavailable' => get_string('durationseconds_auto_unavailable', 'mod_videolearningtool'),
                'human' => get_string('durationseconds_human', 'mod_videolearningtool', $durationhumantoken),
                'exceeds' => get_string('durationseconds_exceeds_source', 'mod_videolearningtool', (object)[
                    'configured' => '__VIDEOLEARNINGTOOL_CONFIGURED_DURATION__',
                    'detected' => $durationtoken,
                ]),
                'title' => get_string('durationseconds', 'mod_videolearningtool'),
                'close' => get_string('closebuttontitle'),
                'save' => get_string('savechanges'),
                'cancelnotice' => get_string('durationseconds_cancel_notice', 'mod_videolearningtool'),
            ],
        ];
        $durationconfigjson = json_encode(
            $durationconfig,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        if ($durationconfigjson === false) {
            $durationconfigjson = '{}';
        }
        $mform->addElement(
            'html',
            html_writer::tag(
                'script',
                $durationconfigjson,
                [
                    'type' => 'application/json',
                    'id' => $durationconfigid,
                ]
            )
        );
        $page->requires->js_call_amd(
            'mod_videolearningtool/form/duration',
            'init',
            [['configid' => $durationconfigid]]
        );
    }

    /**
     * Add captions and timed-text fields with provider visibility and course override permissions.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context_course $coursecontext Original course context used by the activity form.
     */
    public static function add_caption_elements(\MoodleQuickForm $mform, \context_course $coursecontext): void {
        // Captions and subtitles.
        $mform->addElement(
            'header',
            'captionsheader',
            get_string('captionsheader', 'mod_videolearningtool')
        );

        $mform->addElement('advcheckbox', 'captions', get_string('captions', 'mod_videolearningtool'));

        $mform->setType('captions', PARAM_BOOL);
        $mform->setDefault('captions', (int)(bool)get_config('mod_videolearningtool', 'default_captions'));
        $mform->addHelpButton('captions', 'captions', 'mod_videolearningtool');

        $mform->addElement(
            'text',
            'captionslang',
            get_string('captionslang', 'mod_videolearningtool'),
            ['size' => 8]
        );
        $mform->setType('captionslang', PARAM_NOTAGS);
        $captionslang = get_config('mod_videolearningtool', 'default_captionslang');
        $mform->setDefault('captionslang', $captionslang === false ? '' : $captionslang);
        $mform->addHelpButton('captionslang', 'captionslang', 'mod_videolearningtool');
        $mform->disabledIf('captionslang', 'captions', 'notchecked');

        // VTT file upload is available only for uploaded videos.
        $vttopt = ['subdirs' => false, 'maxfiles' => 1, 'accepted_types' => ['.vtt']];
        $mform->addElement(
            'filepicker',
            'vttfile',
            get_string('vttfile', 'mod_videolearningtool'),
            null,
            $vttopt
        );
        $mform->setType('vttfile', PARAM_INT);
        $mform->addHelpButton('vttfile', 'vttfile', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'vttfile_notice',
            '',
            html_writer::tag('small', get_string('vttfile_notice', 'mod_videolearningtool'), ['class' => 'text-muted form-text'])
        );
        $mform->hideIf(
            'vttfile',
            'videosource',
            'neq',
            'upload'
        );
        $mform->hideIf('vttfile_notice', 'videosource', 'neq', 'upload');
        $mform->hideIf(
            'vttfile',
            'captions',
            'notchecked'
        );
        $mform->hideIf('vttfile_notice', 'captions', 'notchecked');

        self::add_transcript_and_chapter_elements($mform);

        // Notice for Vimeo: captions must be pre-loaded on Vimeo.com.
        $mform->addElement(
            'static',
            'vimeo_captions_notice',
            '',
            html_writer::tag('div', get_string('vimeo_captions_notice', 'mod_videolearningtool'), ['class' => 'alert alert-info'])
        );
        $mform->hideIf('vimeo_captions_notice', 'videosource', 'neq', 'vimeo');
        $mform->hideIf('vimeo_captions_notice', 'captions', 'notchecked');

        if (!has_capability('mod/videolearningtool:overrideplayersettings', $coursecontext)) {
            $mform->freeze('captions');
            $mform->freeze('captionslang');
        }
    }

    /**
     * Add provider-independent transcript and chapter files with the canonical WebVTT options.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     */
    private static function add_transcript_and_chapter_elements(\MoodleQuickForm $mform): void {
        // Interactive transcript files are independent from the player provider.
        $mform->addElement(
            'filemanager',
            'transcriptfiles',
            get_string('transcriptfiles', 'mod_videolearningtool'),
            null,
            \mod_videolearningtool\local\timed_text::file_options(
                \mod_videolearningtool\local\timed_text::MAX_TRANSCRIPT_FILES
            )
        );
        $mform->setType('transcriptfiles', PARAM_INT);
        $mform->addHelpButton('transcriptfiles', 'transcriptfiles', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'transcriptfiles_notice',
            '',
            html_writer::tag(
                'small',
                get_string('transcriptfiles_notice', 'mod_videolearningtool'),
                ['class' => 'text-muted form-text']
            )
        );
        $mform->addElement(
            'static',
            'transcriptfiles_provider_notice',
            '',
            html_writer::tag(
                'small',
                get_string('transcriptfiles_provider_notice', 'mod_videolearningtool'),
                ['class' => 'text-muted form-text']
            )
        );
        $mform->hideIf('transcriptfiles_provider_notice', 'videosource', 'eq', 'upload');

        $mform->addElement(
            'advcheckbox',
            'showtranscript',
            get_string('showtranscript', 'mod_videolearningtool'),
            get_string('showtranscript_desc', 'mod_videolearningtool')
        );
        $mform->setType('showtranscript', PARAM_BOOL);
        $mform->setDefault('showtranscript', 0);
        $mform->addHelpButton('showtranscript', 'showtranscript', 'mod_videolearningtool');

        // Chapters use a dedicated WebVTT file; each cue represents one chapter.
        $mform->addElement(
            'filepicker',
            'chapterfile',
            get_string('chapterfile', 'mod_videolearningtool'),
            null,
            \mod_videolearningtool\local\timed_text::file_options(1)
        );
        $mform->setType('chapterfile', PARAM_INT);
        $mform->addHelpButton('chapterfile', 'chapterfile', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'chapterfile_notice',
            '',
            html_writer::tag(
                'small',
                get_string('chapterfile_notice', 'mod_videolearningtool'),
                ['class' => 'text-muted form-text']
            )
        );
        $mform->addElement(
            'advcheckbox',
            'showchapters',
            get_string('showchapters', 'mod_videolearningtool'),
            get_string('showchapters_desc', 'mod_videolearningtool')
        );
        $mform->setType('showchapters', PARAM_BOOL);
        $mform->setDefault('showchapters', 0);
        $mform->addHelpButton('showchapters', 'showchapters', 'mod_videolearningtool');
    }

    /**
     * Add player behaviour with inherited numeric defaults and course-scoped override permissions.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context_course $coursecontext Original course context used by the activity form.
     */
    public static function add_player_behavior_elements(\MoodleQuickForm $mform, \context_course $coursecontext): void {
        $canoverrideplayer = has_capability('mod/videolearningtool:overrideplayersettings', $coursecontext);
        // Additional player behaviour: autoplay, loop, mute and download.
        $mform->addElement(
            'header',
            'playerbehaviorheader',
            get_string('setting:heading_playerbehavior', 'mod_videolearningtool')
        );

        // Maximum player width in pixels. Zero uses the site default.
        $playerwidthelement = $mform->addElement(
            'text',
            'playerwidth',
            get_string('setting:playerwidth', 'mod_videolearningtool'),
            ['size' => 6]
        );
        $mform->setType('playerwidth', PARAM_INT);
        $mform->setDefault('playerwidth', 0);
        $mform->addHelpButton('playerwidth', 'playerwidth', 'mod_videolearningtool');
        $mform->addElement('static', 'playerwidthnote', '', get_string('playerwidth_zero_note', 'mod_videolearningtool'));
        if ($canoverrideplayer) {
            $playerwidthelement->updateAttributes(['aria-describedby' => 'id_playerwidthnote']);
        }

        $mform->addElement('advcheckbox', 'autoplay', get_string('autoplay', 'mod_videolearningtool'));

        $mform->setType('autoplay', PARAM_BOOL);
        $mform->setDefault('autoplay', (int)(bool)get_config('mod_videolearningtool', 'default_autoplay'));
        $mform->addHelpButton('autoplay', 'autoplay', 'mod_videolearningtool');

        $mform->addElement('advcheckbox', 'loopenabled', get_string('loop', 'mod_videolearningtool'));

        $mform->setType('loopenabled', PARAM_BOOL);
        $mform->setDefault('loopenabled', (int)(bool)get_config('mod_videolearningtool', 'default_loop'));

        $mform->addElement('advcheckbox', 'startmuted', get_string('startmuted', 'mod_videolearningtool'));

        $mform->setType('startmuted', PARAM_BOOL);
        $mform->setDefault('startmuted', (int)(bool)get_config('mod_videolearningtool', 'default_startmuted'));
        $mform->addHelpButton('startmuted', 'startmuted', 'mod_videolearningtool');

        // Rewind step in seconds. Zero uses the site default.
        $mform->addElement(
            'text',
            'rewindstep',
            get_string('setting:rewindstep', 'mod_videolearningtool'),
            ['size' => 4]
        );
        $mform->setType('rewindstep', PARAM_INT);
        $mform->setDefault('rewindstep', 0);
        $mform->addHelpButton('rewindstep', 'rewindstep', 'mod_videolearningtool');

        // Fast-forward step in seconds. Zero uses the site default.
        $mform->addElement(
            'text',
            'fastforwardstep',
            get_string('setting:fastforwardstep', 'mod_videolearningtool'),
            ['size' => 4]
        );
        $mform->setType('fastforwardstep', PARAM_INT);
        $mform->setDefault('fastforwardstep', 0);
        $mform->addHelpButton('fastforwardstep', 'fastforwardstep', 'mod_videolearningtool');

        // Allow download is visible only for uploaded videos.
        $mform->addElement('advcheckbox', 'allowdownload', get_string('allowdownload', 'mod_videolearningtool'));

        $mform->setType('allowdownload', PARAM_BOOL);
        $mform->setDefault('allowdownload', (int)(bool)get_config('mod_videolearningtool', 'default_allowdownload'));
        $mform->hideIf('allowdownload', 'videosource', 'neq', 'upload');

        if (!$canoverrideplayer) {
            $lockedfields = [
                'playerwidth',
                'autoplay',
                'loopenabled',
                'startmuted',
                'rewindstep',
                'fastforwardstep',
                'allowdownload',
            ];
            foreach ($lockedfields as $field) {
                $mform->freeze($field);
            }
        }
    }

    /**
     * Add site-permitted HTML5 controls with course-scoped override permissions.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context_course $coursecontext Original course context used by the activity form.
     */
    public static function add_html5_control_elements(\MoodleQuickForm $mform, \context_course $coursecontext): void {
        // HTML5 player controls visible only for upload source.
        $sitecontrols     = videolearningtool_get_html5controls((object)['html5controls' => '']);
        $allctrl          = [
            'play'        => get_string('ctrl:play', 'mod_videolearningtool'),
            'rewind'      => get_string('ctrl:rewind', 'mod_videolearningtool'),
            'fastforward' => get_string('ctrl:fastforward', 'mod_videolearningtool'),
            'progress'    => get_string('ctrl:progress', 'mod_videolearningtool'),
            'current'     => get_string('ctrl:current', 'mod_videolearningtool'),
            'duration'    => get_string('ctrl:duration', 'mod_videolearningtool'),
            'mute'        => get_string('ctrl:mute', 'mod_videolearningtool'),
            'volume'      => get_string('ctrl:volume', 'mod_videolearningtool'),
            'speed'       => get_string('ctrl:speed', 'mod_videolearningtool'),
            'pip'         => get_string('ctrl:pip', 'mod_videolearningtool'),
            'fullscreen' => get_string('ctrl:fullscreen', 'mod_videolearningtool'),
            'download'    => get_string('ctrl:download', 'mod_videolearningtool'),
        ];
        // Only show controls that admin enabled at site level.
        $availablectrl = array_filter(
            $allctrl,
            fn($k) => in_array($k, $sitecontrols),
            ARRAY_FILTER_USE_KEY
        );

        if (!empty($availablectrl)) {
            $mform->addElement(
                'header',
                'html5controlsheader',
                get_string('setting:heading_html5controls', 'mod_videolearningtool')
            );
            $mform->hideIf('html5controlsheader', 'videosource', 'neq', 'upload');

            $mform->addElement(
                'static',
                'html5controls_desc',
                '',
                html_writer::tag(
                    'small',
                    get_string('setting:html5controls_teacher_desc', 'mod_videolearningtool'),
                    ['class' => 'text-muted']
                )
            );
            $mform->hideIf('html5controls_desc', 'videosource', 'neq', 'upload');

            $ctrlgroup = [];
            foreach ($availablectrl as $key => $label) {
                $ctrlgroup[] = $mform->createElement(
                    'advcheckbox',
                    "html5ctrl_{$key}",
                    '',
                    $label,
                    [],
                    [0, $key]
                );
                $mform->setType("html5ctrl_{$key}", PARAM_TEXT);
                $mform->hideIf("html5ctrl_{$key}", 'videosource', 'neq', 'upload');
            }
            $mform->addGroup(
                $ctrlgroup,
                'html5controlsgroup',
                get_string('setting:html5controls', 'mod_videolearningtool'),
                ' ',
                false
            );
            $mform->hideIf('html5controlsgroup', 'videosource', 'neq', 'upload');

            if (!has_capability('mod/videolearningtool:overrideplayersettings', $coursecontext)) {
                $mform->freeze('html5controlsgroup');
            }
        }
    }

    /**
     * Add site-permitted playback speeds with stable flat field names and course permissions.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context_course $coursecontext Original course context used by the activity form.
     */
    public static function add_playback_speed_elements(\MoodleQuickForm $mform, \context_course $coursecontext): void {
        // Playback speeds available from the site configuration.
        $allspeeds = [
            '0.25' => '0.25×', '0.5' => '0.5×', '0.75' => '0.75×',
            '1'    => '1× (' . get_string('setting:speed_normal', 'mod_videolearningtool') . ')',
            '1.25' => '1.25×', '1.5' => '1.5×', '1.75' => '1.75×',
            '2' => '2×', '3' => '3×', '4' => '4×',
        ];
        // Only show speeds that admin has enabled at site level.
        $sitespeeds = videolearningtool_get_site_playback_speeds();
        $availablespeeds = array_filter($allspeeds, fn($k) => in_array((float)$k, $sitespeeds), ARRAY_FILTER_USE_KEY);

        if (!empty($availablespeeds)) {
            $mform->addElement(
                'header',
                'playbackspeedsheader',
                get_string('setting:playbackspeeds', 'mod_videolearningtool')
            );
            form_playback_settings::add_maximum_rate($mform);
            $mform->addElement(
                'static',
                'playbackspeeds_desc',
                '',
                html_writer::tag(
                    'small',
                    get_string('setting:playbackspeeds_teacher_desc', 'mod_videolearningtool'),
                    ['class' => 'text-muted']
                )
            );
            $checkboxgroup = [];
            foreach ($availablespeeds as $val => $label) {
                $fieldname = videolearningtool_playback_speed_field_name((string)$val);
                $checkboxgroup[] = $mform->createElement(
                    'advcheckbox',
                    $fieldname,
                    '',
                    $label,
                    [],
                    [0, $val]
                );
                $mform->setType($fieldname, PARAM_TEXT);
            }
            $mform->addGroup(
                $checkboxgroup,
                'playbackspeedsgroup',
                get_string('setting:playbackspeeds', 'mod_videolearningtool'),
                ' ',
                false
            );

            if (!has_capability('mod/videolearningtool:overrideplayersettings', $coursecontext)) {
                $mform->freeze('playbackspeedsgroup');
            }
        }
    }

    /**
     * Add CSV choices with identity fields enabled only when allowed by Moodle.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context $csvcontext Effective activity or course context.
     */
    public static function add_csv_elements(\MoodleQuickForm $mform, \context $csvcontext): void {
        // CSV export settings.
        $mform->addElement(
            'header',
            'csvexportheader',
            get_string('setting:heading_csvexport', 'mod_videolearningtool')
        );
        $mform->addElement(
            'select',
            'csvdelimiter',
            get_string('setting:csvdelimiter', 'mod_videolearningtool'),
            \mod_videolearningtool\local\csv_export::delimiter_options_with_inherit()
        );
        $mform->setType('csvdelimiter', PARAM_ALPHA);
        $mform->setDefault('csvdelimiter', \mod_videolearningtool\local\csv_export::DELIMITER_INHERIT);
        $mform->addHelpButton('csvdelimiter', 'setting:csvdelimiter', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'csvexportfields_desc',
            '',
            html_writer::tag(
                'small',
                get_string('setting:csvexportfields_teacher_desc', 'mod_videolearningtool'),
                ['class' => 'text-muted']
            )
        );
        $csvfieldoptions = \mod_videolearningtool\local\csv_export::form_field_options($csvcontext);
        $allowedcsvfields = array_keys(\mod_videolearningtool\local\csv_export::field_options($csvcontext));
        $unavailablereasons = \mod_videolearningtool\local\csv_export::unavailable_reasons($csvcontext);
        $csvfieldcheckboxes = [];
        foreach ($csvfieldoptions as $field => $label) {
            $elementname = \mod_videolearningtool\local\csv_export::form_element_name($field);
            $isallowedcsvfield = in_array($field, $allowedcsvfields, true);
            $attributes = [];
            if (!$isallowedcsvfield) {
                $reasonkey = $unavailablereasons[$field] ?? 'report:csvfield_unavailable_profile';
                $reason = get_string($reasonkey, 'mod_videolearningtool');
                $label .= ' (' . get_string('notavailable') . ': ' . $reason . ')';
                $attributes['disabled'] = 'disabled';
            }
            $csvfieldcheckboxes[] = $mform->createElement(
                'advcheckbox',
                $elementname,
                '',
                $label,
                $attributes,
                [0, 1]
            );
            $mform->setType($elementname, PARAM_BOOL);
        }
        if ($csvfieldcheckboxes) {
            $mform->addGroup(
                $csvfieldcheckboxes,
                'csvexportfieldsgroup',
                get_string('setting:csvexportfields', 'mod_videolearningtool'),
                ' ',
                false
            );
        }
    }

    /**
     * Add Forum fields while retaining unavailable saved destinations and field order.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param int $courseid Course whose compatible forums are offered.
     * @param \stdClass|null $current Current activity settings, or null for a new activity.
     */
    public static function add_forum_elements(\MoodleQuickForm $mform, int $courseid, ?\stdClass $current): void {
        // Optional link to a Forum activity in the same course.
        $mform->addElement('header', 'forumlinkheader', get_string('forum:settingsheader', 'mod_videolearningtool'));
        $forumoptions = videolearningtool_get_compatible_forum_options($courseid);
        $currentforumid = isset($current->linkedforumid) ? (int)$current->linkedforumid : 0;
        if ($currentforumid > 0 && !isset($forumoptions[$currentforumid])) {
            $forumoptions[$currentforumid] = get_string('forum:configuredunavailable', 'mod_videolearningtool');
        }
        $enableattributes = [];
        if (!$forumoptions) {
            $enableattributes['disabled'] = 'disabled';
        }
        $mform->addElement(
            'advcheckbox',
            'forumpostingenabled',
            get_string('forum:enable', 'mod_videolearningtool'),
            get_string('forum:enable_help', 'mod_videolearningtool'),
            $enableattributes
        );
        $mform->setDefault('forumpostingenabled', 0);
        $mform->setType('forumpostingenabled', PARAM_BOOL);

        $selectoptions = [0 => get_string('forum:selectforum', 'mod_videolearningtool')] + $forumoptions;
        $mform->addElement(
            'select',
            'linkedforumid',
            get_string('forum:linkedforum', 'mod_videolearningtool'),
            $selectoptions
        );
        $mform->setType('linkedforumid', PARAM_INT);
        $mform->setDefault('linkedforumid', 0);
        $mform->hideIf('linkedforumid', 'forumpostingenabled', 'notchecked');
        $mform->disabledIf('linkedforumid', 'forumpostingenabled', 'notchecked');

        $mform->addElement(
            'text',
            'forumsubjecttemplate',
            get_string('forum:subjecttemplate', 'mod_videolearningtool'),
            ['size' => 64, 'maxlength' => 255]
        );
        $mform->setType('forumsubjecttemplate', PARAM_TEXT);
        $mform->setDefault(
            'forumsubjecttemplate',
            get_string('forum:subjecttemplatedefault', 'mod_videolearningtool')
        );
        $mform->addHelpButton('forumsubjecttemplate', 'forum:subjecttemplate', 'mod_videolearningtool');
        $mform->hideIf('forumsubjecttemplate', 'forumpostingenabled', 'notchecked');
        if (!$forumoptions) {
            $mform->freeze('linkedforumid');
            $mform->addElement(
                'static',
                'forumnoneavailable',
                '',
                get_string('forum:nocompatibleforums', 'mod_videolearningtool')
            );
        }
        $mform->addElement(
            'static',
            'forumprivacyinfo',
            '',
            get_string('forum:privacyinfo', 'mod_videolearningtool')
        );
    }

    /**
     * Add integrity controls and the effective site focus-policy summary.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     */
    public static function add_integrity_elements(\MoodleQuickForm $mform): void {
        // Integrity indicators and optional focus controls.
        $mform->addElement(
            'header',
            'integritysettingsheader',
            get_string('integrity:settingsheader', 'mod_videolearningtool')
        );
        $mform->addElement(
            'static',
            'integritysettingsintro',
            '',
            get_string('integrity:settingsintro', 'mod_videolearningtool')
        );
        $mform->addElement(
            'advcheckbox',
            'integrityindicatorsenabled',
            get_string('integrity:enable', 'mod_videolearningtool'),
            get_string('integrity:enable_desc', 'mod_videolearningtool')
        );
        $mform->setType('integrityindicatorsenabled', PARAM_BOOL);
        $mform->setDefault('integrityindicatorsenabled', 0);
        $mform->addHelpButton('integrityindicatorsenabled', 'integrity:enable', 'mod_videolearningtool');
        $mform->addElement(
            'advcheckbox',
            'pauseonfocusloss',
            get_string('integrity:pauseonfocusloss', 'mod_videolearningtool'),
            get_string('integrity:pauseonfocusloss_desc', 'mod_videolearningtool')
        );
        $mform->setType('pauseonfocusloss', PARAM_BOOL);
        $mform->setDefault('pauseonfocusloss', 0);
        $mform->addElement(
            'advcheckbox',
            'preventpictureinpicture',
            get_string('integrity:preventpip', 'mod_videolearningtool'),
            get_string('integrity:preventpip_desc', 'mod_videolearningtool')
        );
        $mform->setType('preventpictureinpicture', PARAM_BOOL);
        $mform->setDefault('preventpictureinpicture', 0);
        $mform->addElement(
            'advcheckbox',
            'randomfocuspauses',
            get_string('integrity:randompauses', 'mod_videolearningtool'),
            get_string('integrity:randompauses_desc', 'mod_videolearningtool')
        );
        $mform->setType('randomfocuspauses', PARAM_BOOL);
        $mform->setDefault('randomfocuspauses', 0);
        self::add_random_pause_override_elements($mform);

        $randompausebounds = \mod_videolearningtool\local\integrity::random_pause_bounds();
        $focuslosspolicy = \mod_videolearningtool\local\integrity::focus_loss_policy();
        $focuslossgrace = \mod_videolearningtool\local\integrity::focus_loss_grace_seconds();
        $focuspolicylabel = $focuslosspolicy === \mod_videolearningtool\local\integrity::FOCUS_POLICY_STRICT
            ? get_string('setting:focuslosspolicy_strict', 'mod_videolearningtool')
            : get_string('setting:focuslosspolicy_hiddenonly', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'integritysitepolicy',
            get_string('integrity:sitepolicy', 'mod_videolearningtool'),
            get_string('integrity:sitepolicy_desc', 'mod_videolearningtool', (object)[
                'minimum' => $randompausebounds['min'],
                'maximum' => $randompausebounds['max'],
                'policy' => $focuspolicylabel,
                'grace' => $focuslossgrace,
            ])
        );
    }

    /**
     * Add optional whole-second bounds using the existing site-setting labels.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     */
    private static function add_random_pause_override_elements(\MoodleQuickForm $mform): void {
        foreach (['randompauseminseconds', 'randompausemaxseconds'] as $field) {
            $mform->addElement('text', $field, get_string('setting:' . $field, 'mod_videolearningtool'), [
                'size' => 8,
                'aria-describedby' => 'videolearningtool-randompause-automatic-info',
            ]);
            // Preserve raw input so server validation can reject fractions and malformed values.
            $mform->setType($field, PARAM_RAW_TRIMMED);
            $mform->setDefault($field, 0);
            $mform->addHelpButton($field, 'setting:' . $field, 'mod_videolearningtool');
            $mform->hideIf($field, 'randomfocuspauses', 'notchecked');
        }
        $mform->addElement(
            'static',
            'randompauseautomaticinfo',
            '',
            html_writer::span(
                get_string('integrity:randompauseautomatic', 'mod_videolearningtool'),
                '',
                ['id' => 'videolearningtool-randompause-automatic-info']
            )
        );
    }

    /**
     * Add acknowledgement settings with the current activity context and safe editor options.
     *
     * @param \MoodleQuickForm $mform Activity settings form.
     * @param \context $context Activity form context.
     */
    public static function add_acknowledgement_elements(\MoodleQuickForm $mform, \context $context): void {
        $mform->addElement(
            'header',
            'acknowledgementheader',
            get_string('acknowledgement:header', 'mod_videolearningtool')
        );
        $mform->setExpanded('acknowledgementheader', false);
        $mform->addElement('select', 'ackposition', get_string('ackposition', 'mod_videolearningtool'), [
            0 => get_string('pagebottom', 'mod_videolearningtool'),
            1 => get_string('belowplayer', 'mod_videolearningtool'),
        ]);
        $mform->setType('ackposition', PARAM_INT);

        $mform->addElement(
            'advcheckbox',
            'acknowledgementenabled',
            get_string('acknowledgement:enabled', 'mod_videolearningtool'),
            get_string('acknowledgement:enabled_desc', 'mod_videolearningtool')
        );
        $mform->setType('acknowledgementenabled', PARAM_BOOL);
        $mform->setDefault('acknowledgementenabled', 0);

        $mform->addElement(
            'select',
            'acknowledgementtiming',
            get_string('acknowledgement:timing', 'mod_videolearningtool'),
            [
                \mod_videolearningtool\local\acknowledgement::TIMING_ANYTIME =>
                    get_string('acknowledgement:timing_anytime', 'mod_videolearningtool'),
                \mod_videolearningtool\local\acknowledgement::TIMING_VIDEO_END =>
                    get_string('acknowledgement:timing_videoend', 'mod_videolearningtool'),
            ]
        );
        $mform->setType('acknowledgementtiming', PARAM_INT);
        $mform->setDefault(
            'acknowledgementtiming',
            \mod_videolearningtool\local\acknowledgement::TIMING_ANYTIME
        );
        $mform->addHelpButton('acknowledgementtiming', 'acknowledgement:timing', 'mod_videolearningtool');
        $mform->disabledIf('acknowledgementtiming', 'acknowledgementenabled', 'notchecked');
        $acknowledgementoptions = [
            'context' => $context,
            'maxfiles' => 0,
            'maxbytes' => 0,
            'trusttext' => false,
            'noclean' => false,
        ];
        $mform->addElement(
            'editor',
            'acknowledgement_editor',
            get_string('acknowledgement:text', 'mod_videolearningtool'),
            null,
            $acknowledgementoptions
        );
        $mform->addHelpButton('acknowledgement_editor', 'acknowledgement:text', 'mod_videolearningtool');
        $mform->disabledIf('acknowledgement_editor', 'acknowledgementenabled', 'notchecked');
    }
}
