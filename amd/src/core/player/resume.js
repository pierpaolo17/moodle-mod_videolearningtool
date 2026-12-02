/**
 * Resume notice helpers for shared Video Learning Tool player UI.
 *
 * @module mod_videolearningtool/core/player/resume
 */
define([], function() {
    'use strict';

    /**
     * Show the resume-position notice.
     *
     * @param {number} seconds Resume position in seconds.
     * @param {Object} config Player configuration.
     * @param {Object} Utils Utility module.
     */
    function showNotice(seconds, config, Utils) {
        var existing = document.getElementById('videolearningtool-resume-notice');
        if (existing) {
            existing.parentNode.removeChild(existing);
        }
        var formatted = Utils.formatSeconds(seconds);
        var notice = document.createElement('div');
        notice.id = 'videolearningtool-resume-notice';
        notice.className = 'videolearningtool-resume-notice videolearningtool-inline-notice alert alert-info mt-1';
        notice.setAttribute('role', 'status');
        notice.setAttribute('aria-live', 'polite');

        var text = document.createElement('span');
        text.textContent = config.resumelabel + ' ' + formatted + '.';
        notice.appendChild(text);

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn-close videolearningtool-inline-notice-close ms-2';
        btn.setAttribute('aria-label', config.dismisslabel);
        btn.addEventListener('click', function() {
            if (notice.parentNode) {
                notice.parentNode.removeChild(notice);
            }
        });
        notice.appendChild(btn);

        var shell = document.querySelector('.videolearningtool-player-shell');
        var suffix = String(Math.round(seconds * 1000));
        text.id = 'videolearningtool-resume-notice-text-' + suffix;
        notice.setAttribute('aria-describedby', text.id);
        if (shell) {
            shell.insertBefore(notice, shell.firstChild);
        }
        // Keep the resume notice visible until the user dismisses it or starts interacting.
    }

    return {
        showNotice: showNotice
    };
});
