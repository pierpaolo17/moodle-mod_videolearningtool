/**
 * Reports heartbeat delivery failures once Moodle can receive AJAX calls again.
 *
 * @module mod_videolearningtool/core/api/heartbeat_diagnostics
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type */
/* eslint-disable promise/always-return, promise/catch-or-return */
define(['mod_videolearningtool/core/api/error'], function(AjaxError) {
    'use strict';

    var RETRY_DELAY_MS = 30000;
    var FIRST_RETRY_DELAY_MS = 3000;
    var MAX_AGE_SECONDS = 86400;
    var queues = Object.create(null);

    function storageKey(config) {
        return config && config.resumestoragekey ? config.resumestoragekey + ':heartbeat-diagnostics' : '';
    }

    function now() {
        return Math.floor(Date.now() / 1000);
    }

    function readPending(key) {
        try {
            return JSON.parse(window.sessionStorage.getItem(key)) || null;
        } catch (error) {
            return null;
        }
    }

    function persist(key, pending) {
        try {
            if (pending) {
                window.sessionStorage.setItem(key, JSON.stringify(pending));
            } else {
                window.sessionStorage.removeItem(key);
            }
        } catch (error) {
            // Browsers that disable storage can still send the in-memory report.
        }
    }

    function getQueue(key) {
        if (!queues[key]) {
            queues[key] = {pending: readPending(key), timer: null, sending: false};
        }
        return queues[key];
    }

    function schedule(key, call, delay) {
        var queue = getQueue(key);
        if (!queue.pending || queue.sending || queue.timer !== null) {
            return;
        }
        queue.timer = window.setTimeout(function() {
            queue.timer = null;
            var pending = queue.pending;
            if (!pending || !(pending.occurredat > 0) || now() - pending.occurredat > MAX_AGE_SECONDS) {
                queue.pending = null;
                persist(key, null);
                return;
            }
            if (AjaxError.isBrowserOffline()) {
                schedule(key, call, RETRY_DELAY_MS);
                return;
            }
            queue.sending = true;
            call('mod_videolearningtool_report_heartbeat_delivery_failure', pending).then(function(response) {
                queue.sending = false;
                if (response && response.received === true) {
                    queue.pending = null;
                    persist(key, null);
                }
                schedule(key, call, RETRY_DELAY_MS);
            }, function(error) {
                queue.sending = false;
                if (!AjaxError.getDeliveryFailureCause(error) && !AjaxError.isTransientAjaxError(error)) {
                    // A permanent error such as expired login is retried on the next activity load.
                    return;
                }
                schedule(key, call, RETRY_DELAY_MS);
            });
        }, delay);
    }

    function resume(config, call) {
        var key = storageKey(config);
        if (key) {
            schedule(key, call, FIRST_RETRY_DELAY_MS);
        }
    }

    function record(config, segment, cause, call) {
        var key = storageKey(config);
        if (!key || !cause) {
            return;
        }
        var queue = getQueue(key);
        if (!queue.pending) {
            // Keep the first failure of an interruption and reuse its request ID on retries.
            queue.pending = {
                cmid: segment.cmid,
                sessionid: segment.sessionid,
                requestid: segment.requestid,
                videotime: segment.videotimeend,
                occurredat: now(),
                cause: cause
            };
            persist(key, queue.pending);
        }
        schedule(key, call, FIRST_RETRY_DELAY_MS);
    }

    return {record: record, resume: resume};
});
