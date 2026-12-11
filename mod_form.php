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

/** @var stdClass $CFG Moodle configuration provided by the activity form loader. */
require_once($CFG->dirroot . '/course/moodleform_mod.php');
require_once(__DIR__ . '/locallib.php');

/**
 * Activity settings form for the Video Learning Tool module.
 */
class mod_videolearningtool_mod_form extends moodleform_mod {
    /** Minimum number of reaction configuration rows shown to teachers. */
    private const MIN_REACTION_ROWS = 4;

    /** Maximum number of reaction definitions accepted by the instance form. */
    private const MAX_REACTION_ROWS = 30;

    /** @var int */
    protected $reactionrepeatcount = 0;

    /**
     * Defines the activity settings form.
     */
    public function definition() {
        global $COURSE, $PAGE;
        $mform = $this->_form;

        // Course context for settings and per-course override permissions.
        $coursecontext = context_course::instance($COURSE->id);

        $mform->addElement('text', 'name', get_string('videoname', 'mod_videolearningtool'), ['size' => '64']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        $this->standard_intro_elements();

        $currentsource = !empty($this->_instance) ? (string)($this->current->videosource ?? '') : '';
        \mod_videolearningtool\local\form_definition::add_source_elements($mform, $currentsource);

        // YouTube URL.
        $mform->addElement('text', 'youtubeurl', get_string('youtubeurl', 'mod_videolearningtool'), ['size' => '80']);
        $mform->setType('youtubeurl', PARAM_URL);
        $mform->addHelpButton('youtubeurl', 'youtubeurl', 'mod_videolearningtool');
        $mform->hideIf('youtubeurl', 'videosource', 'neq', 'youtube');

        // Vimeo URL.
        $mform->addElement('text', 'vimeourl', get_string('vimeourl', 'mod_videolearningtool'), ['size' => '80']);
        $mform->setType('vimeourl', PARAM_URL);
        $mform->addHelpButton('vimeourl', 'vimeourl', 'mod_videolearningtool');
        $mform->hideIf('vimeourl', 'videosource', 'neq', 'vimeo');

        $mform->addElement(
            'static',
            'externalprovider_notice',
            '',
            html_writer::tag(
                'small',
                get_string('externalprovider_notice', 'mod_videolearningtool'),
                ['class' => 'text-muted form-text']
            )
        );
        $mform->hideIf('externalprovider_notice', 'videosource', 'eq', 'upload');

        // Upload file.
        $fileoptions = [
            'subdirs'        => false,
            'maxfiles'       => 1,
            'accepted_types' => ['.mp4', '.webm', '.mp3', '.m4v', '.mov', '.aac', '.m4a'],
        ];
        $mform->addElement(
            'filepicker',
            'videofile',
            get_string('videofile', 'mod_videolearningtool'),
            null,
            $fileoptions
        );
        $mform->setType('videofile', PARAM_INT);
        $mform->addHelpButton('videofile', 'videofile', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'videofile_notice',
            '',
            html_writer::tag('small', get_string('videofile_notice', 'mod_videolearningtool'), ['class' => 'text-muted form-text'])
        );
        $mform->hideIf('videofile', 'videosource', 'neq', 'upload');
        // Poster / preview image for all video sources.
        $posteropt = ['subdirs' => false, 'maxfiles' => 1,
            'accepted_types' => ['.jpg', '.jpeg', '.png', '.webp', '.gif']];
        $mform->addElement(
            'filepicker',
            'posterimage',
            get_string('posterimage', 'mod_videolearningtool'),
            null,
            $posteropt
        );
        $mform->setType('posterimage', PARAM_INT);
        $mform->addHelpButton('posterimage', 'posterimage', 'mod_videolearningtool');
        $mform->addElement(
            'static',
            'posterimage_notice',
            '',
            html_writer::tag(
                'small',
                get_string('posterimage_notice', 'mod_videolearningtool'),
                ['class' => 'text-muted form-text']
            )
        );

        $mform->hideIf('videofile_notice', 'videosource', 'neq', 'upload');

        \mod_videolearningtool\local\form_definition::add_duration_elements($mform, $PAGE);

        $mform->addElement('advcheckbox', 'countbyvideotime', get_string('countbyvideotime', 'mod_videolearningtool'));

        $mform->setType('countbyvideotime', PARAM_BOOL);
        $mform->addHelpButton('countbyvideotime', 'countbyvideotime', 'mod_videolearningtool');
        $mform->setDefault('countbyvideotime', 1);

        \mod_videolearningtool\local\form_definition::add_player_behavior_elements($mform, $coursecontext);

        \mod_videolearningtool\local\form_playback_settings::add_elements($mform, $coursecontext);

        \mod_videolearningtool\local\form_definition::add_playback_speed_elements($mform, $coursecontext);

        \mod_videolearningtool\local\form_definition::add_caption_elements($mform, $coursecontext);

        \mod_videolearningtool\local\form_definition::add_html5_control_elements($mform, $coursecontext);

        \mod_videolearningtool\local\form_definition::add_csv_elements(
            $mform,
            $this->context ?: $coursecontext
        );

        \mod_videolearningtool\local\form_reaction_settings::add_elements($mform, $this->context, $coursecontext);

        $this->add_reaction_elements();
        \mod_videolearningtool\local\form_reaction_settings::apply_completion_lock(
            $mform,
            $coursecontext,
            $this->reactionrepeatcount
        );

        \mod_videolearningtool\local\form_definition::add_forum_elements(
            $mform,
            (int)$COURSE->id,
            $this->current ?? null
        );

        // Personal study tools.
        $mform->addElement(
            'header',
            'personalstudytoolsheader',
            get_string('personalstudytoolsheader', 'mod_videolearningtool')
        );
        $mform->addElement(
            'static',
            'personalstudytoolsintro',
            '',
            get_string('personalstudytoolsintro', 'mod_videolearningtool')
        );

        // Student personal notes.
        $mform->addElement(
            'advcheckbox',
            'studentnotesenabled',
            get_string('studentnotesenabled', 'mod_videolearningtool'),
            get_string('studentnotesenabled_desc', 'mod_videolearningtool')
        );

        $mform->setType('studentnotesenabled', PARAM_BOOL);
        $mform->setDefault('studentnotesenabled', (int)get_config('mod_videolearningtool', 'studentnotesenabled'));
        $mform->addHelpButton('studentnotesenabled', 'studentnotesenabled', 'mod_videolearningtool');
        $mform->addElement(
            'advcheckbox',
            'bookmarksenabled',
            get_string('bookmarksenabled', 'mod_videolearningtool'),
            get_string('bookmarksenabled_desc', 'mod_videolearningtool')
        );
        $mform->setType('bookmarksenabled', PARAM_BOOL);
        $mform->setDefault('bookmarksenabled', (int)get_config('mod_videolearningtool', 'bookmarksenabled'));
        $mform->addHelpButton('bookmarksenabled', 'bookmarksenabled', 'mod_videolearningtool');

        \mod_videolearningtool\local\form_definition::add_integrity_elements($mform);

        \mod_videolearningtool\local\form_definition::add_acknowledgement_elements(
            $mform,
            $this->context
        );

        $mform->addElement('header', 'teachercontentheader', get_string('teachercontent', 'mod_videolearningtool'));
        $mform->addElement('select', 'teachervisibility', get_string('teachervisibility', 'mod_videolearningtool'), [
            0 => get_string('hide'),
            1 => get_string('teacherimmediate', 'mod_videolearningtool'),
            2 => get_string('teacherafter', 'mod_videolearningtool'),
        ]);
        $mform->setType('teachervisibility', PARAM_INT);
        $mform->addElement(
            'editor',
            'teachercontent_editor',
            get_string('teachercontent', 'mod_videolearningtool'),
            null,
            \mod_videolearningtool\local\teacher_content::options($this->context)
        );
        $mform->hideIf('teachercontent_editor', 'teachervisibility', 'eq', 0);
        $mform->setExpanded('teachercontentheader', false);

        \mod_videolearningtool\form\microsoft_activity_reference_form::add_elements($mform, (int)($this->_cm->id ?? 0));

        // Grading section using standard Moodle grading elements.
        $this->standard_grading_coursemodule_elements();

        // The standard grading elements already add and configure gradepass.

        // Show the grade to the student in view.php.
        $mform->addElement(
            'advcheckbox',
            'showgradeto',
            get_string('showgradeto', 'mod_videolearningtool')
        );

        $mform->setType('showgradeto', PARAM_BOOL);
        $mform->setDefault('showgradeto', 0);
        $mform->disabledIf('showgradeto', 'grade[modgrade_type]', 'eq', 'none');

        // Register the AMD module that pre-populates reactions when the preset changes.
        videolearningtool_require_preset_amd($this->reactionrepeatcount ?: 4);

        $this->standard_coursemodule_elements();
        $this->apply_default_section_expansion();
        $PAGE->requires->js_amd_inline(<<<'JS'
(function() {
    const maximum = document.getElementById('id_maxplaybackrate');
    if (maximum && maximum.form) {
        maximum.addEventListener('change', function() {
            const limit = Number(maximum.value);
            maximum.form.querySelectorAll('input[type="checkbox"][name^="playbackspeed_"]').forEach(function(box) {
                if (!box.disabled) {
                    box.checked = limit === 0 || Number(box.value) * 100 <= limit;
                }
            });
        });
    }
})();
JS
        );
        $this->add_action_buttons();
    }

    /**
     * Applies the default collapsed state to the instance configuration sections.
     *
     * The video source remains open so the primary activity input is immediately visible.
     */
    protected function apply_default_section_expansion(): void {
        $mform = $this->_form;
        $headers = [
            'videosourceheader' => true,
            'microsoftreferenceheader' => false,
            'playerbehaviorheader' => false,
            'captionsheader' => false,
            'html5controlsheader' => false,
            'playbackspeedsheader' => false,
            'csvexportheader' => false,
            'forumlinkheader' => false,
            'reactionsheader' => false,
            'personalstudytoolsheader' => false,
            'integritysettingsheader' => false,
            'acknowledgementheader' => false,
            'modoutcomes' => false,
            'modstandardgrade' => false,
            'modstandardelshdr' => false,
            'availabilityconditionsheader' => false,
            'activitycompletionheader' => false,
            'tagshdr' => false,
            'modstandardratings' => false,
        ];
        foreach ($headers as $header => $expanded) {
            if ($mform->elementExists($header)) {
                $mform->setExpanded($header, $expanded);
            }
        }
    }

    /**
     * Adds a client-side accept attribute to repository upload inputs.
     *
     * Moodle validates filemanager accepted_types on submit and upload, but the
     * repository upload dialog does not add an HTML accept attribute to its file
     * input. This small enhancement mirrors the accepted_types hidden fields into
     * the browser file chooser, so teachers see only the expected file types.
     */
    protected function require_filepicker_accept_filter(): void {
        global $PAGE;

        $PAGE->requires->js_init_code(<<<'JS'
(function() {
    'use strict';

    var applyAcceptFilter = function(root) {
        var inputs = (root || document).querySelectorAll('input[type="file"][name="repo_upload_file"]');
        inputs.forEach(function(input) {
            var form = input.closest('form');
            if (!form) {
                return;
            }
            var values = Array.prototype.map.call(
                form.querySelectorAll('input[name="accepted_types[]"]'),
                function(node) {
                    return (node.value || '').trim();
                }
            ).filter(Boolean);
            if (!values.length || values.indexOf('*') !== -1) {
                return;
            }
            input.setAttribute('accept', values.join(','));
        });
    };

    applyAcceptFilter(document);
    if (window.MutationObserver && document.body) {
        new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1) {
                        applyAcceptFilter(node);
                    }
                });
            });
        }).observe(document.body, {childList: true, subtree: true});
    }
}());
JS);
    }

    /**
     * Adds repeated form elements used to configure reaction buttons.
     */
    protected function add_reaction_elements(): void {
        $mform = $this->_form;
        $repeatcount = $this->get_reaction_repeat_count();
        $this->reactionrepeatcount = $repeatcount;
        $this->require_filepicker_accept_filter();

        $mform->addElement('hidden', 'reaction_repeats', $repeatcount);
        $mform->setType('reaction_repeats', PARAM_INT);

        $reactionimagefiletypes = ['.jpg', '.jpeg', '.png', '.webp', '.gif'];
        $options = [
            'subdirs'        => 0,
            'maxfiles'       => 1,
            'accepted_types' => $reactionimagefiletypes,
            'maxbytes'       => 0,
            'return_types'   => FILE_INTERNAL,
        ];

        for ($i = 0; $i < $repeatcount; $i++) {
            \mod_videolearningtool\local\form_reaction_settings::add_row_elements($mform, $i, $options);
        }

        if ($repeatcount < self::MAX_REACTION_ROWS) {
            $mform->registerNoSubmitButton('reaction_add_fields');
            $mform->addElement(
                'submit',
                'reaction_add_fields',
                get_string('addreaction', 'mod_videolearningtool')
            );
        }
    }

    /**
     * Returns the number of reaction rows to render in the form.
     *
     * @return int Number of reaction rows.
     */
    protected function get_reaction_repeat_count(): int {
        global $DB;

        $count = optional_param('reaction_repeats', 0, PARAM_INT);
        if ($count <= 0) {
            $activecount = 0;
            if (!empty($this->_instance)) {
                $activecount = (int)$DB->count_records(
                    'videolearningtool_react',
                    ['videolearningtoolid' => $this->_instance, 'isdeleted' => 0]
                );
            }
            // Always show several editable rows and one spare row when existing
            // definitions already fill the initial set. The Add reaction button
            // can continue expanding the form up to the explicit safety cap.
            $count = max(self::MIN_REACTION_ROWS, $activecount + 1);
        }
        if (optional_param('reaction_add_fields', '', PARAM_ALPHANUMEXT) !== '') {
            $count++;
        }
        return min(max($count, self::MIN_REACTION_ROWS), self::MAX_REACTION_ROWS);
    }

    /**
     * Adds Video Learning Tool-specific completion rules.
     *
     * @return array List of completion rule element names.
     */
    public function add_completion_rules() {
        global $COURSE;
        $mform = $this->_form;
        $coursecontext = context_course::instance($COURSE->id);
        $canoverride = has_capability('mod/videolearningtool:overridecompletionsettings', $coursecontext);
        $defaultpercent = (int)(get_config('mod_videolearningtool', 'default_completionpercent') ?: 0);
        $suffix = $this->get_suffix();
        $completionpercent = 'completionpercent' . $suffix;
        $completionpercentgroup = 'completionpercentgroup' . $suffix;
        $completionacknowledgement = 'completionacknowledgement' . $suffix;
        $completionlogic = 'completionlogic' . $suffix;
        $completionreactionrules = 'completionreactionrules' . $suffix;

        $group = [];
        $group[] = $mform->createElement('text', $completionpercent, '', ['size' => 3]);
        $mform->setType($completionpercent, PARAM_INT);
        $mform->setDefault($completionpercent, $defaultpercent);
        $mform->addGroup(
            $group,
            $completionpercentgroup,
            get_string('completionpercent', 'mod_videolearningtool'),
            ' ',
            false
        );

        $mform->addElement(
            'advcheckbox',
            $completionacknowledgement,
            get_string('completionacknowledgement', 'mod_videolearningtool'),
            get_string('completionacknowledgement_desc', 'mod_videolearningtool')
        );
        $mform->setType($completionacknowledgement, PARAM_BOOL);
        $mform->setDefault($completionacknowledgement, 0);
        $mform->disabledIf($completionacknowledgement, 'acknowledgementenabled', 'notchecked');

        $mform->addElement('select', $completionlogic, get_string('completionlogic', 'mod_videolearningtool'), [
            'and' => get_string('logicand', 'mod_videolearningtool'),
            'or' => get_string('logicor', 'mod_videolearningtool'),
        ]);
        $mform->setType($completionlogic, PARAM_ALPHA);
        $mform->setDefault($completionlogic, 'and');

        $mform->addElement(
            'static',
            $completionreactionrules,
            '',
            get_string('completionreactionrules_desc', 'mod_videolearningtool')
        );

        if (!$canoverride) {
            $mform->freeze($completionpercentgroup);
            $mform->freeze($completionacknowledgement);
            $mform->freeze($completionlogic);
        }

        return [
            $completionpercentgroup,
            $completionacknowledgement,
            $completionlogic,
            $completionreactionrules,
        ];
    }

    /**
     * Checks whether the custom completion rule is enabled.
     *
     * @param array $data Submitted form data.
     * @return bool True when at least one custom completion condition is active.
     */
    public function completion_rule_enabled($data) {
        return \mod_videolearningtool\local\form_validation::completion_rule_enabled(
            $data,
            $this->get_suffix()
        );
    }

    /**
     * Prepares default values and draft areas before the form is displayed.
     *
     * @param array $defaultvalues Default values passed by reference.
     */
    public function data_preprocessing(&$defaultvalues) {
        parent::data_preprocessing($defaultvalues);
        $content = (object)($defaultvalues + ['teachercontent' => '', 'teachercontentformat' => FORMAT_HTML]);
        $item = file_prepare_standard_editor(
            $content,
            'teachercontent',
            \mod_videolearningtool\local\teacher_content::options($this->context),
            $this->context,
            'mod_videolearningtool',
            'teachercontent',
            $this->_instance ? 0 : null
        );
        $defaultvalues['teachercontent_editor'] = $item->teachercontent_editor;


        \mod_videolearningtool\local\form_preprocessing::reaction_defaults(
            $defaultvalues,
            (int)$this->_instance,
            $this->reactionrepeatcount
        );
        \mod_videolearningtool\local\form_preprocessing::completion_defaults(
            $defaultvalues,
            $this->get_suffix(),
            (int)$this->_instance
        );
        \mod_videolearningtool\local\form_preprocessing::playback_defaults($defaultvalues);
        \mod_videolearningtool\local\form_preprocessing::csv_defaults($defaultvalues, $this->context);
        \mod_videolearningtool\local\form_preprocessing::site_defaults($defaultvalues);

        // Prepare timed-text draft areas for every provider and upload-only media areas when needed.
        if (!empty($this->_instance)) {
            $cmtimedtext = get_coursemodule_from_instance(
                'videolearningtool',
                $this->_instance,
                0,
                false,
                IGNORE_MISSING
            );
            if ($cmtimedtext) {
                $timedtextcontext = context_module::instance($cmtimedtext->id);
                $transcriptdraft = file_get_submitted_draft_itemid('transcriptfiles');
                file_prepare_draft_area(
                    $transcriptdraft,
                    $timedtextcontext->id,
                    'mod_videolearningtool',
                    'transcripts',
                    0,
                    \mod_videolearningtool\local\timed_text::file_options(
                        \mod_videolearningtool\local\timed_text::MAX_TRANSCRIPT_FILES
                    )
                );
                $defaultvalues['transcriptfiles'] = $transcriptdraft;

                $chapterdraft = file_get_submitted_draft_itemid('chapterfile');
                file_prepare_draft_area(
                    $chapterdraft,
                    $timedtextcontext->id,
                    'mod_videolearningtool',
                    'chapters',
                    0,
                    \mod_videolearningtool\local\timed_text::file_options(1)
                );
                $defaultvalues['chapterfile'] = $chapterdraft;

                if (($defaultvalues['videosource'] ?? 'youtube') === 'upload') {
                    $subtitleid = file_get_submitted_draft_itemid('vttfile');
                    file_prepare_draft_area(
                        $subtitleid,
                        $timedtextcontext->id,
                        'mod_videolearningtool',
                        'subtitles',
                        0,
                        \mod_videolearningtool\local\timed_text::file_options(1)
                    );
                    $defaultvalues['vttfile'] = $subtitleid;

                    $videodraft = file_get_submitted_draft_itemid('videofile');
                    file_prepare_draft_area($videodraft, $timedtextcontext->id, 'mod_videolearningtool', 'videocontent', 0, [
                        'subdirs' => false,
                        'maxfiles' => 1,
                        'accepted_types' => ['.mp4', '.webm', '.mp3', '.m4v', '.mov', '.aac', '.m4a'],
                    ]);
                    $defaultvalues['videofile'] = $videodraft;
                }
            }
        }
        \mod_videolearningtool\local\form_preprocessing::reaction_notice_defaults($defaultvalues);

        // Prepare the poster image draft area for all video sources.
        if (!empty($this->_instance)) {
            $cmforposter = get_coursemodule_from_instance('videolearningtool', $this->_instance, 0, false, IGNORE_MISSING);
            if ($cmforposter) {
                $ctxposter    = context_module::instance($cmforposter->id);
                $draftposter  = file_get_submitted_draft_itemid('posterimage');
                file_prepare_draft_area($draftposter, $ctxposter->id, 'mod_videolearningtool', 'posterimage', 0, [
                    'subdirs'        => false,
                    'maxfiles'       => 1,
                    'accepted_types' => ['.jpg', '.jpeg', '.png', '.webp', '.gif'],
                ]);
                $defaultvalues['posterimage'] = $draftposter;
            }
        }
    }

    /**
     * Checks that a reaction icon draft area contains only allowed image files.
     *
     * @param int $draftitemid Draft item id.
     * @param array $allowedextensions Allowed lowercase extensions without leading dots.
     * @return bool True when every file in the draft area is an allowed image.
     */
    protected function draft_area_contains_only_reaction_images(int $draftitemid, array $allowedextensions): bool {
        global $USER;

        if ($draftitemid <= 0) {
            return true;
        }

        $usercontext = context_user::instance($USER->id);
        $files = get_file_storage()->get_area_files(
            $usercontext->id,
            'user',
            'draft',
            $draftitemid,
            'id',
            false
        );

        foreach ($files as $file) {
            $extension = strtolower(pathinfo($file->get_filename(), PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedextensions, true)) {
                return false;
            }
            if (strpos((string)$file->get_mimetype(), 'image/') !== 0) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check that a draft area contains only valid WebVTT files.
     *
     * @param int $draftitemid Draft item id.
     * @return bool True when all files are valid WebVTT payloads.
     */
    protected function draft_area_contains_only_vtt(int $draftitemid): bool {
        global $USER;

        if ($draftitemid <= 0) {
            return true;
        }
        $files = get_file_storage()->get_area_files(
            context_user::instance($USER->id)->id,
            'user',
            'draft',
            $draftitemid,
            'id ASC',
            false
        );
        foreach ($files as $file) {
            if (core_text::strtolower(pathinfo($file->get_filename(), PATHINFO_EXTENSION)) !== 'vtt') {
                return false;
            }
            if (!\mod_videolearningtool\local\timed_text::is_valid_vtt_content($file->get_content())) {
                return false;
            }
        }
        return true;
    }

    /**
     * Checks the selected video source and its required media.
     *
     * @param array $data Submitted form data.
     * @return array Source validation errors.
     */
    protected function source_errors(array $data): array {
        $source = $data['videosource'] ?? 'youtube';
        $errors = \mod_videolearningtool\local\form_validation::source_availability_errors((string)$source);
        if ($errors) {
            return $errors;
        }
        if ($source === 'youtube') {
            return self::youtube_source_errors($data);
        }
        if ($source === 'vimeo') {
            return self::vimeo_source_errors($data);
        }
        if ($source === 'upload') {
            return self::upload_source_errors($data);
        }
        return ['videosource' => get_string('invalidvideosource', 'mod_videolearningtool')];
    }

    /**
     * Checks the required YouTube URL.
     *
     * @param array $data Submitted form data.
     * @return array YouTube validation errors.
     */
    private static function youtube_source_errors(array $data): array {
        if (empty($data['youtubeurl']) || !videolearningtool_extract_videoid((string)$data['youtubeurl'])) {
            return ['youtubeurl' => get_string('invalidyoutubeurl', 'mod_videolearningtool')];
        }
        return [];
    }

    /**
     * Checks the required Vimeo URL.
     *
     * @param array $data Submitted form data.
     * @return array Vimeo validation errors.
     */
    private static function vimeo_source_errors(array $data): array {
        if (empty($data['vimeourl']) || !videolearningtool_extract_vimeo_id((string)$data['vimeourl'])) {
            return ['vimeourl' => get_string('invalidvimeourl', 'mod_videolearningtool')];
        }
        return [];
    }

    /**
     * Checks a new upload while preserving the file on edit.
     *
     * @param array $data Submitted form data.
     * @return array Upload validation errors.
     */
    private static function upload_source_errors(array $data): array {
        // For new activities, the video file is required.
        // For edits, the existing file is kept even when the file picker is empty.
        $draftitemid = (int)($data['videofile'] ?? 0);
        $fileinfo    = $draftitemid > 0 ? file_get_draft_area_info($draftitemid) : [];
        $isnew       = empty($data['instance']); // The instance value is zero for a new activity.
        if ($isnew && empty($fileinfo['filecount'])) {
            return ['videofile' => get_string('required')];
        }
        return [];
    }

    /**
     * Checks draft WebVTT files and enabled timed-text options.
     *
     * @param array $data Submitted form data.
     * @param string $source Selected video source.
     * @return array Timed-text validation errors.
     */
    protected function timed_text_errors(array $data, string $source): array {
        $transcriptdraft = (int)($data['transcriptfiles'] ?? 0);
        $chapterdraft = (int)($data['chapterfile'] ?? 0);
        $subtitleid = (int)($data['vttfile'] ?? 0);
        $transcriptinfo = $transcriptdraft > 0 ? file_get_draft_area_info($transcriptdraft) : [];
        $chapterinfo = $chapterdraft > 0 ? file_get_draft_area_info($chapterdraft) : [];
        $subtitleinfo = $subtitleid > 0 ? file_get_draft_area_info($subtitleid) : [];
        $haslegacytimedtext = $source === 'upload' && !empty($data['captions']) && !empty($subtitleinfo['filecount']);

        $errors = $this->timed_text_draft_errors($transcriptdraft, $chapterdraft, $transcriptinfo, $chapterinfo);
        return array_replace(
            $errors,
            self::timed_text_required_errors($data, $transcriptinfo, $chapterinfo, $haslegacytimedtext)
        );
    }

    /**
     * Checks the content types in populated transcript and chapter drafts.
     *
     * @param int $transcriptdraft Transcript draft item id.
     * @param int $chapterdraft Chapter draft item id.
     * @param array $transcriptinfo Transcript draft information.
     * @param array $chapterinfo Chapter draft information.
     * @return array Invalid draft errors.
     */
    private function timed_text_draft_errors(
        int $transcriptdraft,
        int $chapterdraft,
        array $transcriptinfo,
        array $chapterinfo
    ): array {
        $errors = [];
        if (!empty($transcriptinfo['filecount']) && !$this->draft_area_contains_only_vtt($transcriptdraft)) {
            $errors['transcriptfiles'] = get_string('err:invalidvttfile', 'mod_videolearningtool');
        }
        if (!empty($chapterinfo['filecount']) && !$this->draft_area_contains_only_vtt($chapterdraft)) {
            $errors['chapterfile'] = get_string('err:invalidvttfile', 'mod_videolearningtool');
        }
        return $errors;
    }

    /**
     * Requires a timed-text file when its activity option is enabled.
     *
     * @param array $data Submitted form data.
     * @param array $transcriptinfo Transcript draft information.
     * @param array $chapterinfo Chapter draft information.
     * @param bool $haslegacytimedtext Whether a legacy upload VTT can satisfy the requirement.
     * @return array Missing-file errors.
     */
    private static function timed_text_required_errors(
        array $data,
        array $transcriptinfo,
        array $chapterinfo,
        bool $haslegacytimedtext
    ): array {
        $errors = [];
        if (!empty($data['showtranscript']) && empty($transcriptinfo['filecount']) && !$haslegacytimedtext) {
            $errors['transcriptfiles'] = get_string('err:transcriptfilerequired', 'mod_videolearningtool');
        }
        if (!empty($data['showchapters']) && empty($chapterinfo['filecount']) && !$haslegacytimedtext) {
            $errors['chapterfile'] = get_string('err:chapterfilerequired', 'mod_videolearningtool');
        }

        return $errors;
    }

    /**
     * Validates a reaction icon file, including an existing icon during edits.
     *
     * @param array $data Submitted form data.
     * @param int $i Reaction row index.
     * @param int $reactionid Existing reaction id.
     * @param array $allowedimageextensions Image extensions allowed in a draft.
     * @param bool $reactionsenabled Whether reactions are enabled.
     * @param bool $rowhastext Whether this row contains a label or description.
     * @return array Icon presence and file validation errors.
     */
    protected function reaction_file_icon_errors(
        array $data,
        int $i,
        int $reactionid,
        array $allowedimageextensions,
        bool $reactionsenabled,
        bool $rowhastext
    ): array {
        $errors = [];
        $draftitemid = (int)($data['reactioniconfile_' . $i] ?? 0);
        $fileinfo    = $draftitemid > 0 ? file_get_draft_area_info($draftitemid) : [];
        $hasfile     = !empty($fileinfo['filecount']);

        if (!$hasfile) {
            $hasfile = $this->existing_reaction_icon_file($reactionid);
        }

        $hasicon = $hasfile;
        $hasvalidimagefile = $this->draft_area_contains_only_reaction_images(
            $draftitemid,
            $allowedimageextensions
        );
        if ($reactionsenabled && $rowhastext && !$hasfile) {
            $errors['reactioniconfile_' . $i] =
                get_string('err:reactioniconfilerequired', 'mod_videolearningtool');
        } else if ($hasfile && !$hasvalidimagefile) {
            $errors['reactioniconfile_' . $i] =
                get_string('err:reactioniconfileinvalid', 'mod_videolearningtool');
        }
        return ['hasicon' => $hasicon, 'errors' => $errors];
    }

    /**
     * Keeps an existing icon when an edit has no populated draft area.
     *
     * @param int $reactionid Existing reaction id.
     * @return bool Whether the reaction has a stored icon.
     */
    protected function existing_reaction_icon_file(int $reactionid): bool {
        if ($reactionid <= 0 || empty($this->_instance)) {
            return false;
        }
        $cm = get_coursemodule_from_instance('videolearningtool', $this->_instance, 0, false, IGNORE_MISSING);
        if (!$cm) {
            return false;
        }
        $context = context_module::instance($cm->id);
        return !get_file_storage()->is_area_empty(
            $context->id,
            'mod_videolearningtool',
            'reactionicon',
            $reactionid
        );
    }

    /**
     * Checks the selected forum when forum posting is enabled.
     *
     * @param array $data Submitted form data.
     * @return array Forum validation errors.
     */
    protected function forum_errors(array $data): array {
        global $COURSE;
        $errors = [];
        if (!empty($data['forumpostingenabled'])) {
            $forumid = isset($data['linkedforumid']) ? (int)$data['linkedforumid'] : 0;
            if ($forumid <= 0) {
                $errors['linkedforumid'] = get_string('forum:errorforumrequired', 'mod_videolearningtool');
            } else if (!videolearningtool_is_compatible_forum((int)$COURSE->id, $forumid)) {
                $errors['linkedforumid'] = get_string('forum:errorinvaliddestination', 'mod_videolearningtool');
            }
        }

        return $errors;
    }

    /**
     * Validates the repeated reaction rows and the enabled configuration.
     *
     * @param array $data Submitted form data.
     * @return array Validation errors indexed by form element name.
     */
    protected function reaction_errors(array $data): array {
        $errors = [];
        $configuredreactioncount = 0;
        for ($i = 0; $i < $this->reactionrepeatcount; $i++) {
            $row = $this->reaction_row_errors($data, $i);
            $errors = array_replace($errors, $row['errors']);
            if ($row['configured']) {
                $configuredreactioncount++;
            }
        }
        if (!empty($data['reactionsenabled']) && $configuredreactioncount === 0) {
            $errors['reactionsenabled'] = get_string('err:reactionconfigurationrequired', 'mod_videolearningtool');
        }

        return $errors;
    }

    /**
     * Validates the icon and required fields of one repeated reaction.
     *
     * @param array $data Submitted form data.
     * @param int $i Reaction row index.
     * @return array Errors and whether this row configures a reaction.
     */
    private function reaction_row_errors(array $data, int $i): array {
        $label = trim((string)($data['reactionlabel'][$i] ?? ''));
        $description = trim((string)($data['reactiondescription'][$i] ?? ''));
        $type = (string)($data['reactionicontype'][$i] ?? '');
        $rowhastext = $label !== '' || $description !== '';
        $reactionsenabled = !empty($data['reactionsenabled']);

        if (!in_array($type, ['emoji', 'fa', 'file'], true)) {
            $errors = [];
            if ($reactionsenabled && $rowhastext) {
                $errors['reactionicontype[' . $i . ']'] = get_string('err:reactionicontyperequired', 'mod_videolearningtool');
            }
            return ['errors' => $errors, 'configured' => false];
        }

        if ($type === 'file') {
            $icon = $this->reaction_file_icon_errors(
                $data,
                $i,
                (int)($data['reactionid'][$i] ?? 0),
                ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                $reactionsenabled,
                $rowhastext
            );
        } else {
            $icon = \mod_videolearningtool\local\reaction_form_validation::reaction_text_icon_errors(
                $data,
                $i,
                $type,
                $reactionsenabled,
                $rowhastext
            );
        }

        $details = \mod_videolearningtool\local\reaction_form_validation::reaction_details_errors(
            $label,
            $description,
            $reactionsenabled,
            $icon['hasicon'],
            $i
        );
        return [
            'errors' => array_replace($icon['errors'], $details['errors']),
            'configured' => $details['configured'],
        ];
    }

    /**
     * Validates submitted activity settings.
     *
     * @param array $data Submitted form data.
     * @param array $files Submitted files.
     * @return array Validation errors indexed by form element name.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $errors = array_replace($errors, \mod_videolearningtool\form\microsoft_activity_reference_form::errors(
            $data,
            !empty($this->_instance) ? $this->current : null
        ));
        $source = $data['videosource'] ?? 'youtube';
        $errors = array_replace($errors, $this->source_errors($data));
        $errors = array_replace($errors, $this->timed_text_errors($data, $source));

        $errors = array_replace(
            $errors,
            \mod_videolearningtool\local\form_validation::scalar_settings_errors($data, $this->get_suffix())
        );

        $errors = array_replace($errors, $this->reaction_errors($data));

        $errors = array_replace(
            $errors,
            \mod_videolearningtool\local\form_validation::acknowledgement_errors($data)
        );

        $errors = array_replace($errors, $this->forum_errors($data));

        $errors = array_replace(
            $errors,
            \mod_videolearningtool\local\form_validation::duration_errors($data)
        );

        return $errors;
    }
}
