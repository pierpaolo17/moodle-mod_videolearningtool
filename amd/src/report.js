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
 * AMD module for the mod_videolearningtool report page.
 *
 * Handles accessible confirmation dialogs for POST actions on the report.
 *
 * @module     mod_videolearningtool/report
 * @copyright  2024 mod_videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define(['core/log', 'mod_videolearningtool/core/confirm', 'mod_videolearningtool/core/debug'], function(Log, Confirm, Debug) {
    'use strict';


    /**
     * Attach an accessible Moodle modal confirmation to matching forms.
     *
     * @param {string} selector CSS selector for the form(s).
     * @param {string} fallbackMessage Fallback confirmation text.
     * @param {Object} labels Fallback button labels from PHP.
     */
    var attachConfirm = function(selector, fallbackMessage, labels) {
        labels = labels || {};
        Confirm.attachToForms(selector, {
            message: fallbackMessage,
            okString: {key: 'yes', component: 'moodle'},
            fallbackLabels: {
                confirm: labels.confirm,
                ok: labels.yes,
                cancel: labels.cancel
            },
            logger: Log,
            logPrefix: 'mod_videolearningtool/report'
        });
    };

    /**
     * Forces the all-students scope for the overall export format.
     */
    var initialiseExportFormat = function() {
        var format = document.getElementById('id_csvformat');
        var users = document.getElementById('id_csvuserid');
        if (!format || !users) {
            return;
        }
        var update = function() {
            var overall = format.value === 'overall';
            if (overall) {
                users.value = '0';
            }
            users.disabled = overall;
        };
        format.addEventListener('change', update);
        update();
    };

    return {
        /**
         * Initialise the report page JS.
         *
         * @param {Object} config Configuration object from PHP.
         * @param {string} config.confirmreset Localised reset confirmation message.
         * @param {string} config.confirmrecalculate Localised recalculation confirmation message.
         */
        init: function(config) {
            config = config || {};
            attachConfirm('.videolearningtool-reset-student-form',
                config.confirmreset, config.labels);
            attachConfirm('.videolearningtool-recalculate-form',
                config.confirmrecalculate, config.labels);
            initialiseExportFormat();
            Debug.log('reportinitialised');
        }
    };
});
