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

    /**
     * Remember the latest position, including a deliberate rewind.
     *
     * @param {Object} config Player configuration.
     * @param {number} position Trusted player position in seconds.
     */
    function remember(config, position) {
        if (!config || !config.resumestoragekey || config.resumeenabled === false || !Number.isFinite(position)) {
            return;
        }
        try {
            window.localStorage.setItem(config.resumestoragekey,
                JSON.stringify({position: Math.max(0, position), saved: Date.now()}));
        } catch (error) {
            // Server resume remains available if browser storage is disabled.
        }
    }

    /**
     * Resolve the latest position and enforce the server-validated frontier.
     *
     * @param {Object} config Player configuration.
     * @param {number} frontier Furthest end of saved certified intervals.
     * @returns {number} Resume position in seconds.
     */
    function resolve(config, frontier) {
        if (config.resumeenabled === false) {
            return 0;
        }
        var server = Math.max(0, Number(config.resumeposition) || 0);
        var position = server;
        try {
            var hint = config.resumestoragekey && JSON.parse(window.localStorage.getItem(config.resumestoragekey));
            if (hint && Number.isFinite(hint.position) && hint.saved >= (config.resumemodified || 0) * 1000) {
                position = Math.max(0, hint.position);
            } else if (!server && Number.isFinite(hint)) {
                position = Math.max(0, hint);
            }
        } catch (error) {
            // Older, malformed or unavailable hints can fall back to the server.
        }
        return config.allowseekforward === false ? Math.min(position, Math.max(server, frontier)) : position;
    }

    return {
        remember: remember,
        resolve: resolve,
        showNotice: showNotice
    };
});
