/**
 * Enables end-gated acknowledgement controls after the player reaches the final second.
 *
 * Server-side validation remains authoritative. This module only removes the initial
 * disabled state after Moodle has confirmed coverage of the configured end.
 *
 * @module mod_videolearningtool/core/player/acknowledgement
 */
define(['mod_videolearningtool/core/tracker'], function(Tracker) {
    'use strict';

    /**
     * Request a queued progress save as soon as valid playback reaches the configured end.
     *
     * @param {Object} config Player configuration.
     * @param {Object} state Mutable player state.
     * @param {number} current Validated local playback sample.
     * @param {Function} saveSegment Provider segment writer.
     */
    function observe(config, state, current, saveSegment) {
        var duration = Number(config.duration);
        if (!config.ackendpending || !(duration > 0) || !(current >= duration) ||
                !state.playing || state.focusSuspended || state.isSeeking || state.seekblocked ||
                document.hidden || !state._segmentCursor || state.segmentstart >= duration ||
                state.ackSavePending || Date.now() < (state.ackRetryAfter || 0)) {
            return;
        }
        var cursor = state._segmentCursor;
        state.ackSavePending = true;
        // A seek, pause or tab change can replace the cursor while earlier saves drain.
        Tracker.saveCurrentProgress(state, function() {
            return state._segmentCursor === cursor && !state.focusSuspended &&
                !state.isSeeking && !state.seekblocked && !document.hidden ? duration : 0;
        }, saveSegment, 'heartbeat', true).finally(function() {
            state.ackSavePending = false;
            state.ackRetryAfter = Date.now() + 5000;
        }).catch(function() {
            // A later playback sample may retry. The confirmation stays unavailable.
        });
    }

    /**
     * Enable the confirmation only from watched intervals already persisted by Moodle.
     *
     * @param {Object} config Player configuration.
     * @param {string} intervaljson Server-confirmed watched intervals.
     * @param {boolean} naturalEnd Apply the existing final-second tolerance at the actual media end.
     */
    function confirmCoverage(config, intervaljson, naturalEnd) {
        if (!config.ackendpending || !(config.duration > 0) || !intervaljson) {
            return;
        }
        var intervals;
        try {
            intervals = JSON.parse(intervaljson);
        } catch (error) {
            return;
        }
        var threshold = Math.max(0, config.duration - (naturalEnd ? 1 : 0));
        if (!Array.isArray(intervals) || !intervals.some(function(row) {
            return Array.isArray(row) && Number.isFinite(row[0]) && Number.isFinite(row[1]) &&
                row[1] > row[0] && row[1] >= threshold && row[0] < config.duration;
        })) {
            return;
        }
        var form = document.getElementById('videolearningtool-acknowledgement-form');
        if (form) {
            config.ackendpending = false;
            form.dataset.acknowledgementReady = '1';
            form.dispatchEvent(new CustomEvent('videolearningtool:acknowledgementready'));
        }
    }

    /**
     * Initialise the acknowledgement availability listener.
     *
     * @param {Object} config Element identifiers.
     */
    function init(config) {
        var checkbox = document.getElementById(String(config.checkboxid || ''));
        var button = document.getElementById(String(config.buttonid || ''));
        var pending = document.getElementById(String(config.pendingid || ''));
        var form = document.getElementById(String(config.formid || ''));
        if (!checkbox || !button || !form) {
            return;
        }

        var enable = function() {
            checkbox.disabled = false;
            checkbox.removeAttribute('aria-describedby');
            button.disabled = false;
            if (pending) {
                pending.textContent = String(config.readylabel || '');
                pending.className = 'alert alert-success';
            }
        };
        if (form.dataset.acknowledgementReady === '1') {
            enable();
        } else {
            form.addEventListener('videolearningtool:acknowledgementready', enable, {once: true});
        }
    }

    return {init: init, observe: observe, confirmCoverage: confirmCoverage};
});
