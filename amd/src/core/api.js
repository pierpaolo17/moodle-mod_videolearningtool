/**
 * Shared AJAX API helpers for mod_videolearningtool player modules.
 *
 * @module mod_videolearningtool/core/api
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define([
    'mod_videolearningtool/core/debug',
    'mod_videolearningtool/core/api/validator',
    'mod_videolearningtool/core/api/error',
    'mod_videolearningtool/core/api/retry',
    'mod_videolearningtool/core/api/transport',
    'mod_videolearningtool/core/api/scope',
    'mod_videolearningtool/core/segment',
    'mod_videolearningtool/core/session',
    'mod_videolearningtool/core/api/heartbeat_diagnostics',
    'mod_videolearningtool/core/api/segment_delivery'
], function(Debug, Validator, AjaxError, Retry, Transport, Scope, Segment, Session, HeartbeatDiagnostics, SegmentDelivery) {
    'use strict';

    /**
     * Options accepted by the shared AJAX dispatch wrapper.
     *
     * @typedef {Object} RequestOptions
     * @property {number=} timeout Timeout in milliseconds.
     * @property {boolean=} swallowFailures Resolve to null on handled failures.
     * @property {string=} errorMessage Debug prefix for handled failures.
     * @property {number=} retries Number of transient retries.
     * @property {number=} retryDelay Retry delay in milliseconds.
     * @property {boolean=} deferWhenOffline Resolve to null when the browser reports offline.
     * @property {Object=} requestScope Stale-continuation guard created by createRequestScope().
     * @property {Function=} onDeliveryFailure Optional callback for a terminal delivery failure.
     */

    /**
     * Provider-neutral watched-segment payload used by mod_videolearningtool_save_segment.
     *
     * @typedef {Object} SegmentArgs
     * @property {number} cmid Course module id.
     * @property {string} sessionid Tracking session id.
     * @property {string} requestid Idempotency identifier reused by transport retries.
     * @property {number} videotimestart Segment start in seconds.
     * @property {number} videotimeend Segment end in seconds.
     * @property {number} wallclockstart Wallclock start timestamp.
     * @property {number} wallclockend Wallclock end timestamp.
     * @property {number} playbackrate Playback rate used while watching.
     * @property {string} endreason Normalised segment close reason.
     * @property {number} durationseconds Known video duration in seconds.
     */

    /**
     * Dispatch a single Moodle AJAX request through the shared hardening layer.
     *
     * @param {string} methodname Moodle external function name.
     * @param {Object=} args Request arguments.
     * @param {RequestOptions=} options Optional handling flags.
     * @param {number=} options.timeout Timeout in milliseconds.
     * @param {boolean=} options.swallowFailures Resolve to null on failure.
     * @param {string=} options.errorMessage Debug prefix for swallowed failures.
     * @param {number=} options.retries Number of transient retries, capped at two.
     * @param {number=} options.retryDelay Retry delay in milliseconds.
     * @param {boolean=} options.deferWhenOffline Resolve to null immediately when the browser reports offline.
     * @param {Object=} options.requestScope Optional stale-continuation guard.
     * @returns {Promise<Object|null>} AJAX response or null when swallowed.
     */
    function call(methodname, args, options) {
        options = options || {};
        var safeMethodName;
        try {
            safeMethodName = Validator.normaliseMethodName(methodname);
        } catch (error) {
            return Promise.reject(error);
        }

        var safeArgs;
        try {
            safeArgs = Validator.validateArgs(safeMethodName, args || {}, options.maxPayloadBytes);
        } catch (error) {
            return Promise.reject(error);
        }

        var requestScope = options.requestScope || null;
        var requestToken = Scope.nextToken(requestScope);

        if (options.deferWhenOffline && AjaxError.isBrowserOffline()) {
            Debug.log('ajaxdeferredoffline', {method: safeMethodName});
            if (options.onDeliveryFailure) {
                options.onDeliveryFailure('offline');
            }
            return Promise.resolve(null);
        }

        var maxRetries = Retry.normalizeRetryCount(options.retries);

        function attemptRequest(attempt) {
            return Transport.send(safeMethodName, safeArgs, options.timeout).then(function(response) {
                return Scope.resolveIfCurrent(requestScope, requestToken, response);
            }).catch(function(error) {
                if (!Scope.isCurrent(requestScope, requestToken)) {
                    return null;
                }
                if (attempt < maxRetries && AjaxError.isTransientAjaxError(error) && !AjaxError.isBrowserOffline()) {
                    Debug.log('ajaxretry', {method: safeMethodName, message: error.message});
                    return Retry.delay(attempt, options.retryDelay).then(function() {
                        if (!Scope.isCurrent(requestScope, requestToken)) {
                            return null;
                        }
                        return attemptRequest(attempt + 1);
                    });
                }
                throw error;
            });
        }

        return attemptRequest(0).catch(function(error) {
            if (options.onDeliveryFailure) {
                options.onDeliveryFailure(AjaxError.getDeliveryFailureCause(error));
            }
            if (AjaxError.classifyAjaxError(error) === AjaxError.ERROR_CATEGORY_VALIDATION &&
                    AjaxError.getErrorMessage(error) === 'invalid-method') {
                return Promise.reject(error);
            }
            if (options.swallowFailures) {
                var debugContext = options.errorMessage ? String(options.errorMessage) : safeMethodName;
                Debug.log('ajaxswallowed', {
                    context: debugContext,
                    category: AjaxError.classifyAjaxError(error),
                    message: error.message
                });
                return null;
            }
            return Promise.reject(error);
        });
    }

    /**
     * Build the common save_segment payload from a concrete player state.
     *
     * @param {Object} config Player configuration.
     * @param {Object} state Mutable player state.
     * @param {*} start Segment start candidate.
     * @param {*} end Segment end candidate.
     * @param {string} reason Segment close reason.
     * @param {number=} wallclockstart Captured wall-clock start for an already-closed segment.
     * @returns {SegmentArgs|null} AJAX args or null when the segment is empty.
     */
    function buildSegmentArgs(config, state, start, end, reason, wallclockstart) {
        if (!config || config.trackingenabled === false) {
            return null;
        }
        var now = Math.floor(Date.now() / 1000);
        var times = Segment.clampSegmentTimes(start, end, state.duration || config.duration || 0);
        if (times.end <= times.start) {
            return null;
        }
        return {
            cmid: config.cmid,
            sessionid: state.sessionid,
            requestid: Session.uuid(),
            videotimestart: times.start,
            videotimeend: times.end,
            wallclockstart: typeof wallclockstart === 'number' ? wallclockstart : (state.wallclockstart || now),
            wallclockend: now,
            playbackrate: state.playbackrate || 1,
            endreason: Segment.normaliseSaveReason(reason),
            durationseconds: state.duration || config.duration || 0
        };
    }

    /**
     * Persist a watched segment through Moodle AJAX.
     *
     * @param {Object} config Player configuration.
     * @param {Object} state Mutable player state.
     * @param {*} start Segment start candidate.
     * @param {*} end Segment end candidate.
     * @param {string} reason Segment close reason.
     * @param {RequestOptions=} options Optional handling flags.
     * @param {boolean=} options.swallowFailures Resolve to null on AJAX failure.
     * @param {string=} options.errorMessage Debug prefix for swallowed failures.
     * @param {number=} options.retries Number of transient retries, capped at two.
     * @param {number=} options.retryDelay Retry delay in milliseconds.
     * @param {boolean=} options.deferWhenOffline Resolve to null immediately when the browser reports offline.
     * @param {Object=} options.requestScope Optional stale-continuation guard.
     * @returns {Promise<Object|null>} AJAX response or null for empty/skipped segments.
     */
    function saveSegment(config, state, start, end, reason, options) {
        options = options || {};
        if (typeof options.retries === 'undefined') {
            options.retries = Retry.MAX_RETRIES;
        }
        var args = buildSegmentArgs(config, state, start, end, reason, options.wallclockstart);
        if (!args) {
            return Promise.resolve(null);
        }
        if (args.endreason === 'heartbeat') {
            options = Object.assign({}, options, {
                onDeliveryFailure: function(cause) {
                    HeartbeatDiagnostics.record(config, args, cause, call);
                }
            });
        }
        if (state.segmentDelivery) {
            return state.segmentDelivery('mod_videolearningtool_save_segment', args);
        }
        return call('mod_videolearningtool_save_segment', args, options);
    }

    /**
     * Open a server-authoritative playback window before tracking begins.
     *
     * Repeated provider PLAYING notifications share one pending request. A pause
     * invalidates the serial so a late response cannot open a stale segment.
     *
     * @param {Object} config Player configuration.
     * @param {Object} state Mutable player state.
     * @param {*} videotime Current provider time.
     * @param {RequestOptions=} options Optional AJAX options.
     * @returns {Promise<Object|null>} Handshake response or null when cancelled.
     */
    function beginPlayback(config, state, videotime, options) {
        if (!config || config.trackingenabled === false) {
            return Promise.resolve({accepted: true, preview: true});
        }
        HeartbeatDiagnostics.resume(config, call);
        if (state._playbackStartPending && state._playbackStartPromise) {
            return state._playbackStartPromise;
        }
        state._playbackStartSerial = (state._playbackStartSerial || 0) + 1;
        var serial = state._playbackStartSerial;
        state._playbackStartPending = true;
        options = options || {};
        if (typeof options.retries === 'undefined') {
            options.retries = Retry.MAX_RETRIES;
        }
        function clearPending() {
            if (serial === state._playbackStartSerial) {
                state._playbackStartPending = false;
                state._playbackStartPromise = null;
            }
        }
        var previous = state._segmentSaveQueue || Promise.resolve();
        var request = previous.catch(function() {
            return null;
        }).then(function() {
            if (state.focusSuspended || state.heartbeatRecoveryPending || serial !== state._playbackStartSerial ||
                    (typeof document !== 'undefined' && document.hidden)) {
                return null;
            }
            var args = {
                cmid: config.cmid,
                sessionid: state.sessionid,
                requestid: Session.uuid(),
                videotime: Math.max(0, Number(videotime) || 0)
            };
            if (state.segmentDelivery) {
                args.previousstart = state.previousPlaybackStart;
                state.previousPlaybackStart = args.requestid;
                return state.tabIdentity.then(function(tabid) {
                    args.tabid = tabid;
                    return state.segmentDelivery('mod_videolearningtool_start_playback', args);
                });
            }
            return call('mod_videolearningtool_start_playback', args, options);
        }).then(function(response) {
            var result = serial === state._playbackStartSerial && response && response.accepted ? response : null;
            clearPending();
            return result;
        }, function(error) {
            clearPending();
            return Promise.reject(error);
        });
        state._playbackStartPromise = request;
        return request;
    }

    /**
     * Cancel any pending playback handshake.
     *
     * @param {Object} state Mutable player state.
     */
    function cancelPlaybackStart(state) {
        state._playbackStartSerial = (state._playbackStartSerial || 0) + 1;
        state._playbackStartPending = false;
        state._playbackStartPromise = null;
    }

    return {
        call: call,
        attachSegmentDelivery: function(config, state, player) {
            state.tabIdentity = Session.tabIdentity();
            state.previousPlaybackStart = config.previousstart;
            config.reportDeliveryFailure = function(args, cause) {
                HeartbeatDiagnostics.record(config, args, cause, call);
            };
            SegmentDelivery.attach(config, state, call, player);
        },
        createRequestScope: Scope.createRequestScope,
        getNetworkState: AjaxError.getNetworkState,
        classifyAjaxError: AjaxError.classifyAjaxError,
        isBrowserOffline: AjaxError.isBrowserOffline,
        isTransientAjaxError: AjaxError.isTransientAjaxError,
        validateArgs: Validator.validateArgs,
        buildSegmentArgs: buildSegmentArgs,
        beginPlayback: beginPlayback,
        cancelPlaybackStart: cancelPlaybackStart,
        saveSegment: saveSegment
    };
});
