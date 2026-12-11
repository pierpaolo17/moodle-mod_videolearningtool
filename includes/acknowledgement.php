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
 * Render the activity acknowledgement at the teacher-selected position.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 Video Learning Tool contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if (\mod_videolearningtool\local\acknowledgement::is_enabled($videolearningtool)) {
    echo html_writer::start_tag('section', [
        'class' => 'videolearningtool-acknowledgement mt-4 mb-2',
        'aria-labelledby' => 'videolearningtool-acknowledgement-title',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('acknowledgement:heading', 'mod_videolearningtool'),
        ['id' => 'videolearningtool-acknowledgement-title', 'class' => 'h5 mb-2']
    );
    echo html_writer::div(
        format_text(
            (string)$videolearningtool->acknowledgementtext,
            (int)$videolearningtool->acknowledgementformat,
            ['context' => $context, 'trusted' => false]
        ),
        'videolearningtool-acknowledgement-statement mb-3'
    );
    if ($acknowledgementrecord) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:confirmedat', 'mod_videolearningtool', userdate(
                (int)$acknowledgementrecord->timeconfirmed,
                get_string('strftimedatetimeshort', 'langconfig')
            )),
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else if (!$islearner) {
        echo $OUTPUT->notification(
            get_string('error:learnertrackingstaff', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    } else if (isguestuser()) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:guestunavailable', 'mod_videolearningtool'),
            \core\output\notification::NOTIFY_INFO
        );
    } else {
        if ($acknowledgementrequiresend && !$acknowledgementcanconfirm) {
            echo html_writer::div(
                get_string('acknowledgement:pendingvideoend', 'mod_videolearningtool'),
                'alert alert-info',
                ['id' => 'videolearningtool-acknowledgement-pending', 'role' => 'status']
            );
        }
        $form = html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/mod/videolearningtool/view.php', ['id' => $cm->id]))->out(false),
            'class' => 'videolearningtool-acknowledgement-form',
            'id' => 'videolearningtool-acknowledgement-form',
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'sesskey',
            'value' => sesskey(),
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'ackaction',
            'value' => 'confirm',
        ]);
        $form .= html_writer::start_div('form-check mb-3');
        $checkboxattributes = [
            'type' => 'checkbox',
            'name' => 'ackconfirm',
            'id' => 'id_ackconfirm',
            'value' => 1,
            'class' => 'form-check-input',
            'required' => 'required',
        ];
        if (!$acknowledgementcanconfirm) {
            $checkboxattributes['disabled'] = 'disabled';
            $checkboxattributes['aria-describedby'] = 'videolearningtool-acknowledgement-pending';
        }
        $form .= html_writer::empty_tag('input', $checkboxattributes);
        $form .= html_writer::label(
            get_string('acknowledgement:checkboxlabel', 'mod_videolearningtool'),
            'id_ackconfirm',
            false,
            ['class' => 'form-check-label']
        );
        $form .= html_writer::end_div();
        $buttonattributes = [
            'type' => 'submit',
            'class' => 'btn btn-primary',
            'id' => 'videolearningtool-acknowledgement-submit',
        ];
        if (!$acknowledgementcanconfirm) {
            $buttonattributes['disabled'] = 'disabled';
        }
        $form .= html_writer::tag(
            'button',
            get_string('acknowledgement:confirmbutton', 'mod_videolearningtool'),
            $buttonattributes
        );
        echo $form . html_writer::end_tag('form');
    }
    echo html_writer::tag(
        'p',
        get_string('acknowledgement:privacyhint', 'mod_videolearningtool'),
        ['class' => 'small text-muted mt-3 mb-0']
    );
    echo html_writer::end_tag('section');
}
