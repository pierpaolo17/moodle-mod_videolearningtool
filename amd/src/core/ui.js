/**
 * Shared UI helpers for mod_videolearningtool AMD player modules.
 *
 * @module mod_videolearningtool/core/ui
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define([], function() {
    'use strict';


    /**
     * Enables or disables reaction buttons using one accessible state pattern.
     *
     * Reaction controls remain keyboard-focusable when unavailable so the
     * scoped key/click handlers can announce why the action is blocked. For
     * that reason this helper uses aria-disabled and CSS only, not the native
     * disabled attribute.
     *
     * @param {boolean} available True when reactions are available.
     * @param {boolean} playing True when the player is currently playing.
     */
    function setReactionButtons(available, playing) {
        var root = document.querySelector('.videolearningtool-player-shell');
        document.dispatchEvent(new CustomEvent('videolearningtool:playstate', {detail: {playing: !!playing}}));
        if (!root) {
            return;
        }
        var hint = document.getElementById('videolearningtool-reactions-hint');
        root.querySelectorAll('.videolearningtool-reaction-btn').forEach(function(button) {
            button.removeAttribute('disabled');
            button.setAttribute('aria-disabled', available ? 'false' : 'true');
            if (hint && hint.id) {
                button.setAttribute('aria-describedby', hint.id);
            }
            button.classList.toggle('videolearningtool-reaction-disabled', !available);
        });
    }

    /**
     * Checks whether an icon src points to an allowed local plugin file URL.
     *
     * @param {string} value URL candidate.
     * @returns {boolean} True when the URL is safe.
     */
    function isSafeIconSrc(value) {
        if (!value) { return false; }
        var trimmed = String(value).replace(/[\u0000-\u001f\u007f]/g, '').trim();
        var lower = trimmed.toLowerCase();
        // eslint-disable-next-line no-script-url
        if (lower.indexOf('javascript:') === 0 || lower.indexOf('data:') === 0 || lower.indexOf('vbscript:') === 0) {
            return false;
        }
        try {
            var url = new URL(trimmed, window.location.origin);
            if (url.origin !== window.location.origin || url.username || url.password || url.hash) {
                return false;
            }
            var path = decodeURIComponent(url.pathname).replace(/\\/g, '/').replace(/\/+/g, '/');
            if (/(?:^|\/)\.\.(?:\/|$)/.test(path)) {
                return false;
            }
            if (!/\.(?:jpe?g|png|gif|webp)$/i.test(path)) {
                return false;
            }
            return path.indexOf('/pluginfile.php/') !== -1 ||
                path.indexOf('/webservice/pluginfile.php/') !== -1;
        } catch (e) {
            return false;
        }
    }

    /**
     * Checks whether a Font Awesome class list matches the subset emitted by the
     * server-side form validation. This avoids parsing arbitrary HTML while still
     * allowing teacher-configured icon classes.
     *
     * @param {string} value Candidate class list.
     * @returns {boolean} True when the class list is safe.
     */
    function isSafeIconClass(value) {
        if (!value) {
            return false;
        }
        var parts = String(value).trim().split(/\s+/);
        if (parts.length === 0 || parts.length > 4 || parts.some(function(part) { return part.length > 48; })) {
            return false;
        }
        var hasIconName = parts.some(function(part) {
            return /^fa-[a-z0-9-]+$/.test(part);
        });
        return hasIconName && parts.every(function(part) {
            return /^(fa|fas|far|fab|fa-[a-z0-9-]+)$/.test(part);
        });
    }

    /**
     * Safely appends a reaction icon from structured data attributes.
     *
     * No HTML string is parsed here: the server exposes the selected icon type,
     * local pluginfile URL, Font Awesome class list, or plain-text fallback as
     * separate data attributes. This removes the previous regex-based HTML parser
     * and avoids accepting malformed/custom markup at runtime.
     *
     * @param {HTMLElement} target Target node.
     * @param {Object|string} icon Icon descriptor or legacy plain text fallback.
     */
    function appendIconSafe(target, icon) {
        if (!target || !icon) {
            return;
        }
        if (typeof icon === 'string') {
            var legacy = String(icon).replace(/[\u0000-\u001f\u007f]/g, '').trim();
            if (legacy === '') {
                return;
            }
            if (legacy.length > 64) {
                legacy = legacy.substring(0, 64);
            }
            target.appendChild(document.createTextNode(legacy));
            return;
        }

        var type = String(icon.type || icon.icontype || 'emoji');
        if (['emoji', 'file', 'fa', 'text'].indexOf(type) === -1) {
            return;
        }
        var src = icon.src || icon.iconsrc || '';
        if (type === 'file' && isSafeIconSrc(src)) {
            var img = document.createElement('img');
            img.setAttribute('src', String(src));
            img.setAttribute('alt', '');
            img.setAttribute('aria-hidden', 'true');
            img.className = 'videolearningtool-reaction-icon-file';
            target.appendChild(img);
            return;
        }

        if (type === 'fa' && isSafeIconClass(icon.iconclass)) {
            var fa = document.createElement('i');
            fa.className = String(icon.iconclass).trim();
            fa.setAttribute('aria-hidden', 'true');
            target.appendChild(fa);
            return;
        }

        var text = String(icon.text || icon.icontext || '').trim();
        if (text.length > 64) {
            text = text.substring(0, 64);
        }
        if (text !== '') {
            var span = document.createElement('span');
            span.className = 'videolearningtool-reaction-icon-text';
            span.textContent = text;
            target.appendChild(span);
        }
    }


    /**
     * Announce that the current player reached the natural end after progress was saved.
     */
    function notifyVideoEnded() {
        document.dispatchEvent(new CustomEvent('videolearningtool:ended'));
    }

    return {
        setReactionButtons: setReactionButtons,
        appendIconSafe: appendIconSafe,
        notifyVideoEnded: notifyVideoEnded
    };
});
