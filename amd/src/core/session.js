/**
 * Session identity helpers for mod_videolearningtool player modules.
 *
 * Kept separate from core/player so identifiers can be tested and reused by
 * future APIs without pulling DOM/player UI helpers into those modules.
 *
 * @module mod_videolearningtool/core/session
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define([], function() {
    'use strict';


    /**
     * Create a compact session identifier.
     *
     * @security This identifier is not an authentication token. Legacy fallback
     * browsers without Web Crypto receive a deterministic uniqueness-oriented
     * identifier used only for client-side request grouping.
     * @returns {string} Session identifier.
     */
    function uuid() {
        var cryptoApi = typeof window !== 'undefined' && window.crypto ? window.crypto : null;
        if (cryptoApi && cryptoApi.randomUUID) {
            return cryptoApi.randomUUID().replace(/-/g, '');
        }
        if (cryptoApi && cryptoApi.getRandomValues) {
            var bytes = new Uint8Array(16);
            cryptoApi.getRandomValues(bytes);
            return Array.prototype.map.call(bytes, function(byte) {
                return ('0' + byte.toString(16)).slice(-2);
            }).join('');
        }
        // Last-resort fallback for legacy browsers without Web Crypto.
        // This identifier is not used as an authentication token; keep it unique
        // enough for client-side request grouping without relying on non-cryptographic randomness.
        // Keep at least 16 base36 characters after the `sess` prefix so it always
        // satisfies the server-side session id validator.
        uuid.counter = (uuid.counter || 0) + 1;
        var perfApi = typeof window !== 'undefined' && window.performance ? window.performance : null;
        var perf = perfApi && typeof perfApi.now === 'function' ?
            Math.floor(perfApi.now() * 1000).toString(36) : '0';
        var identifier = Date.now().toString(36) + perf + uuid.counter.toString(36);
        while (identifier.length < 16) {
            identifier += Date.now().toString(36) + uuid.counter.toString(36);
        }
        return ('sess' + identifier).substring(0, 52);
    }

    function tabIdentity() {
        var key = 'mod_videolearningtool:playback-tab';
        var id = uuid();
        try {
            var stored = window.sessionStorage.getItem(key);
            var channel = typeof window.BroadcastChannel === 'function' ? new window.BroadcastChannel(key) : null;
            if (stored && channel) {
                id = stored;
            }
            window.sessionStorage.setItem(key, id);
            if (!channel) {
                return Promise.resolve(id);
            }
            var owner = uuid();
            var ready = !stored;
            channel.onmessage = function(event) {
                var msg = event.data || {};
                if (msg.id !== id || msg.owner === owner) {
                    return;
                }
                if (msg.probe && (ready || owner < msg.owner)) {
                    channel.postMessage({id: id, owner: owner, reply: msg.owner});
                } else if (msg.reply === owner && !ready) {
                    id = uuid();
                    window.sessionStorage.setItem(key, id);
                }
            };
            window.addEventListener('pagehide', function(event) {
                if (!event.persisted) {
                    channel.close();
                }
            });
            if (ready) {
                return Promise.resolve(id);
            }
            channel.postMessage({id: id, owner: owner, probe: true});
            return new Promise(function(resolve) {
                window.setTimeout(function() { ready = true; resolve(id); }, 100);
            });
        } catch (error) {
            return Promise.resolve(id);
        }
    }

    return {
        uuid: uuid,
        tabIdentity: tabIdentity
    };
});
