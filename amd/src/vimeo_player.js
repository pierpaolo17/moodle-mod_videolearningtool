/**
 * Vimeo player module for mod_videolearningtool.
 *
 * Wraps the Vimeo Player SDK (loaded from player.vimeo.com) and mirrors
 * the segment-tracking contract of the YouTube player module:
 *  - heartbeat every HEARTBEAT_INTERVAL wallclock seconds
 *  - segment saved on pause, seek, tab-change and page-hide
 *  - seek blocking when allowseekforward / allowseekbackward are off
 *
 * @module mod_videolearningtool/vimeo_player
 */

/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define([
    'core/log',
    'mod_videolearningtool/core/api',
    'mod_videolearningtool/core/adapter',
    'mod_videolearningtool/core/utils',
    'mod_videolearningtool/core/ui',
    'mod_videolearningtool/core/progress',
    'mod_videolearningtool/core/state',
    'mod_videolearningtool/core/reactions',
    'mod_videolearningtool/core/tracker',
    'mod_videolearningtool/core/player',
    'mod_videolearningtool/core/player/forum',
    'mod_videolearningtool/core/player/timed_text',
    'mod_videolearningtool/core/player/focus_guard',
    'mod_videolearningtool/core/player/acknowledgement',
    'mod_videolearningtool/core/debug'
], function(Log, Api, Adapter, Utils, Ui, Progress, State, Reactions, Tracker, PlayerCore, Forum, TimedText, FocusGuard, Acknowledgement, Debug) {
    'use strict';


    var player  = null;
    var config  = null;
    var vimeoSdkPromise = null;
    var reactionState = Reactions.createState();
    var focusGuard = null;
    var HEARTBEAT_INTERVAL = 30;

    var state = State.create();
    state.ajaxRequestScope = Api.createRequestScope();

    // ── Utilities ─────────────────────────────────────────────────────────


    /**
     * Resolve the full player configuration.
     *
     * Moodle debug warns when large payloads are passed directly through
     * js_call_amd(). The PHP view stores the full JSON in the page and passes
     * only the DOM id to the AMD init method.
     *
     * @param {Object} initConfig Minimal init configuration from PHP.
     * @return {Object} Full player configuration.
     */
    function resolveConfig(initConfig) {
        if (initConfig && initConfig.configid) {
            var node = document.getElementById(initConfig.configid);
            if (!node) {
                throw new Error('Video Learning Tool player configuration not found.');
            }
            return JSON.parse(node.textContent || node.innerText || '{}');
        }
        return initConfig;
    }

    function uuid() {
        return PlayerCore.uuid();
    }


    function saveSegment(start, end, reason, wallclockstart) {
        var interactionSave = ['reaction', 'note', 'bookmark', 'interaction'].indexOf(reason) !== -1;
        return Api.saveSegment(config, state, start, end, reason, {
            swallowFailures: !interactionSave,
            errorMessage: 'vimeo-player-event',
            requestScope: state.ajaxRequestScope,
            wallclockstart: wallclockstart
        }).then(function(response) {
            if (response && response.accepted === true) {
                Acknowledgement.confirmCoverage(config, response.intervaljson, false);
            }
            return response && response.pending ? response : updateProgress(response);
        });
    }

    function hasPlayer(methods, capability) {
        return Adapter.hasCapability(player, 'vimeo', capability, methods);
    }

    function saveCurrentProgress(reason) {
        return PlayerCore.saveCurrentProgress(
            state,
            getInteractionVideoTime,
            saveSegment,
            reason,
            hasPlayer(null, 'currentTime')
        );
    }

    function updateProgress(response) {
        return Progress.updateProgress(response, state, Utils, PlayerCore, Log);
    }

    /**
     * Resolve a reaction timestamp from the progress save response.
     *
     * @param {Object|null} progressResponse Progress save response.
     * @param {number} fallbackTime Current player time fallback.
     * @returns {number} Timestamp known to be inside the just-saved segment when available.
     */
    function resolveReactionTime(progressResponse, fallbackTime) {
        var savedEnd = progressResponse && Number(progressResponse.savedvideotimeend);
        var time = Number(fallbackTime);
        if (Number.isFinite(savedEnd) && savedEnd > 0) {
            return Math.max(0, savedEnd);
        }
        return Number.isFinite(time) ? Math.max(0, time) : 0;
    }

    function updateLiveIntervalBar(current) {
        Progress.updateLiveProgress(state, current, Utils, PlayerCore, Log);
    }

    function markAllowedForwardTime(current) {
        current = Tracker.normaliseTime(current);
        state.maxallowedtime = Math.max(Number(state.maxallowedtime) || 0, current);
    }

    function getAllowedForwardLimit() {
        return Math.max(Number(state.maxallowedtime) || 0, getMaxWatchedFromIntervals(state.intervaljson));
    }

    function getBlockedForwardGuardLimit(baseLimit) {
        var limit = typeof baseLimit === 'number' ? Tracker.normaliseTime(baseLimit) : getAllowedForwardLimit();
        var fallback = Number(state._vimeoBlockedForwardSeekFallback);
        if (state._vimeoBlockedForwardSeekUntil && Date.now() <= state._vimeoBlockedForwardSeekUntil &&
                isFinite(fallback)) {
            limit = Math.min(limit, Math.max(0, fallback));
        }
        return limit;
    }

    function getBlockedForwardRecoveryLimit() {
        var started = Number(state._vimeoBlockedForwardRecoveryStartAt);
        var fallback = Number(state._vimeoBlockedForwardRecoveryFallback);
        var elapsed;
        var rate;
        if (!state._vimeoBlockedForwardSeekUntil || Date.now() > state._vimeoBlockedForwardSeekUntil ||
                !isFinite(started) || started <= 0 || !isFinite(fallback)) {
            return null;
        }
        elapsed = Math.max(0, (Date.now() - started) / 1000);
        rate = Math.max(Number(state.playbackrate) || 1, 1);
        return Math.max(0, fallback) + (elapsed * rate) + 1.5;
    }

    function isBlockedForwardRecoveryPlayback(current) {
        var recoveryLimit = getBlockedForwardRecoveryLimit();
        return recoveryLimit !== null && Tracker.normaliseTime(current) <= recoveryLimit;
    }

    function isVimeoForwardTimeBlocked(current, baseLimit) {
        var limit = getBlockedForwardGuardLimit(baseLimit);
        return config && config.allowseekforward === false && !isReplaySeekActive() &&
                !isBlockedForwardRecoveryPlayback(current) && Tracker.normaliseTime(current) > limit + 0.75;
    }

    function markVimeoProgrammaticSeek(target) {
        state._vimeoProgrammaticSeekTarget = Tracker.normaliseTime(target);
        state._vimeoProgrammaticSeekUntil = Date.now() + 5000;
        Tracker.markProgrammaticSeek(state);
    }

    function clearVimeoProgrammaticSeekTarget() {
        state._vimeoProgrammaticSeekTarget = null;
        state._vimeoProgrammaticSeekUntil = 0;
    }

    function consumeVimeoProgrammaticSeek(current) {
        var target = Number(state._vimeoProgrammaticSeekTarget);
        var time = Tracker.normaliseTime(current);
        if (state.isProgrammaticSeek && isFinite(target) && state._vimeoProgrammaticSeekUntil &&
                Date.now() <= state._vimeoProgrammaticSeekUntil && Math.abs(time - target) > 1.25) {
            return false;
        }
        if (Tracker.consumeProgrammaticSeek(state, time)) {
            clearVimeoProgrammaticSeekTarget();
            return true;
        }
        clearVimeoProgrammaticSeekTarget();
        return false;
    }

    function isNormalForwardPlayback(current, rate) {
        var start = Number(state.segmentstart);
        var wallclock = Number(state.wallclockstart);
        var now = Math.floor(Date.now() / 1000);
        var elapsed;
        if (!state.playing || !isFinite(start) || !isFinite(wallclock) || wallclock <= 0) {
            return false;
        }
        elapsed = Math.max(0, now - wallclock) * Math.max(Number(rate) || state.playbackrate || 1, 1);
        return Tracker.normaliseTime(current) <= start + elapsed + 2;
    }

    function isForwardSeekRecoveryPlayback(current, previous, threshold, now) {
        return state.forwardseekrecoveryuntil && now <= state.forwardseekrecoveryuntil && state.playing &&
                current >= previous && current <= previous + threshold;
    }

    function resetForwardSeekRecovery(fallback) {
        var safeFallback = Tracker.normaliseTime(fallback);
        Tracker.syncTime(state, safeFallback);
        state.lastSeekPollAt = Date.now();
        state.forwardseekrecoveryuntil = Date.now() + 4000;
        state._vimeoBlockedForwardRecoveryStartAt = Date.now();
        state._vimeoBlockedForwardRecoveryFallback = safeFallback;
        if (state.playing) {
            Tracker.openSegment(state, safeFallback, Math.floor(Date.now() / 1000), state.playbackrate);
        }
        markAllowedForwardTime(safeFallback);
        updateLiveIntervalBar(safeFallback);
    }

    function getMaxWatchedFromIntervals(intervaljson) {
        var max = 0;
        var intervals;
        try {
            intervals = JSON.parse(intervaljson || '[]');
        } catch (e) {
            return 0;
        }
        if (!Array.isArray(intervals)) {
            return 0;
        }
        intervals.forEach(function(interval) {
            if (Array.isArray(interval) && interval.length > 1) {
                var end = Number(interval[1]);
                if (isFinite(end) && end > max) {
                    max = end;
                }
            }
        });
        return Tracker.normaliseTime(max);
    }

    function isVimeoBackwardSeekAllowed(target, previous) {
        target = Tracker.normaliseTime(target);
        previous = Tracker.normaliseTime(previous);
        return target < previous;
    }

    function isReplaySeekActive() {
        return !!(state._vimeoReplaySeekUntil && Date.now() <= state._vimeoReplaySeekUntil);
    }

    function getRecentVimeoUserSeek() {
        var seek = state._vimeoUserSeek;
        if (!seek || !seek.until || Date.now() > seek.until) {
            state._vimeoUserSeek = null;
            return null;
        }
        return seek;
    }

    function clearRecentVimeoUserSeek() {
        state._vimeoUserSeek = null;
    }

    function markVimeoPlaybackObserved() {
        state._vimeoRecentPlayingAt = Date.now();
    }

    function resolveVimeoSeekWasPlaying() {
        var recentPause = state._vimeoRecentPauseAt && Date.now() - state._vimeoRecentPauseAt <= 6000;
        var recentPlayback = state._vimeoRecentPlayingAt && Date.now() - state._vimeoRecentPlayingAt <= 6000;
        return !!state.playing || !!state.wasPlayingBeforeSeekBlock || !!recentPlayback ||
                !!(recentPause && state._vimeoRecentPauseWasPlaying);
    }

    function rememberVimeoUserSeek(target) {
        if (state.isProgrammaticSeek || state.seekblocked || state._vimeoBlockedSeekInProgress || isReplaySeekActive()) {
            return null;
        }
        var pending = getRecentVimeoUserSeek();
        if (pending) {
            pending.target = Tracker.normaliseTime(target);
            pending.until = Date.now() + 3500;
            return pending;
        }
        state._vimeoUserSeek = {
            target: Tracker.normaliseTime(target),
            previous: Tracker.normaliseTime(state.lasttime),
            allowedLimit: getAllowedForwardLimit(),
            wasPlaying: resolveVimeoSeekWasPlaying(),
            until: Date.now() + 3500
        };
        return state._vimeoUserSeek;
    }


    function clearBlockedSeekRecoveryTimers() {
        var timers = Array.isArray(state._vimeoBlockedSeekRecoveryTimers) ?
            state._vimeoBlockedSeekRecoveryTimers : [];
        timers.forEach(function(timer) {
            window.clearTimeout(timer);
        });
        state._vimeoBlockedSeekRecoveryTimers = [];
    }

    function nextBlockedSeekRecoveryId() {
        clearBlockedSeekResumeState();
        clearBlockedSeekRecoveryTimers();
        state._vimeoBlockedSeekRecoveryId = (Number(state._vimeoBlockedSeekRecoveryId) || 0) + 1;
        return state._vimeoBlockedSeekRecoveryId;
    }

    function isBlockedSeekRecoveryCurrent(recoveryId) {
        return Number(state._vimeoBlockedSeekRecoveryId) === Number(recoveryId);
    }

    function scheduleBlockedSeekRecoveryTimer(recoveryId, callback, delay) {
        var timer;
        if (!isBlockedSeekRecoveryCurrent(recoveryId)) {
            return null;
        }
        timer = window.setTimeout(function() {
            if (!isBlockedSeekRecoveryCurrent(recoveryId)) {
                return;
            }
            callback();
        }, delay);
        if (!Array.isArray(state._vimeoBlockedSeekRecoveryTimers)) {
            state._vimeoBlockedSeekRecoveryTimers = [];
        }
        state._vimeoBlockedSeekRecoveryTimers.push(timer);
        return timer;
    }

    function clearBlockedSeekResumeState() {
        if (state._vimeoBlockedSeekResumeTimer) {
            window.clearTimeout(state._vimeoBlockedSeekResumeTimer);
            state._vimeoBlockedSeekResumeTimer = null;
        }
        state._vimeoPlayAfterSeekToken = null;
        state._vimeoBlockedSeekResume = null;
        state.wasPlayingBeforeSeekBlock = false;
    }

    function clearBlockedSeekResumeRequest() {
        clearBlockedSeekRecoveryTimers();
        state._vimeoBlockedSeekRecoveryId = (Number(state._vimeoBlockedSeekRecoveryId) || 0) + 1;
        clearBlockedSeekResumeState();
        state._vimeoBlockedForwardSeekUntil = 0;
        state._vimeoBlockedForwardSeekFallback = 0;
        state._vimeoBlockedForwardRecoveryStartAt = 0;
        state._vimeoBlockedForwardRecoveryFallback = 0;
    }

    /**
     * Retry Vimeo play() after seek operations.
     *
     * Vimeo can reject a play() call with PlayInterrupted when its internal player
     * is still processing a pause/seek transition. A single delayed play() is not
     * reliable enough after blocked forward seek recovery or replay seeks.
     *
     * @param {string} label Debug label.
     * @param {number[]} delays Retry delays in milliseconds.
     */
    function playVimeoAfterSeek(label, delays, options) {
        var attempts = Array.isArray(delays) && delays.length ? delays : [350, 900, 1600, 2600];
        var token = Date.now() + Math.random();
        var observedPlaying = 0;
        var requiredPlaying = 1;
        var recoveryId;
        options = options || {};
        recoveryId = Number(options.recoveryId);
        if (typeof options.requiredPlayingObservations === 'number' && options.requiredPlayingObservations > 1) {
            requiredPlaying = options.requiredPlayingObservations;
        }
        state._vimeoPlayAfterSeekToken = token;

        function recoveryIsCurrent() {
            return !isFinite(recoveryId) || isBlockedSeekRecoveryCurrent(recoveryId);
        }

        function attemptIsCurrent() {
            return !!player && state._vimeoPlayAfterSeekToken === token && recoveryIsCurrent();
        }

        function complete(success, current) {
            if (!recoveryIsCurrent()) {
                return;
            }
            if (state._vimeoPlayAfterSeekToken === token) {
                state._vimeoPlayAfterSeekToken = null;
            }
            if (!success) {
                return;
            }
            if (typeof current === 'number' && isFinite(current)) {
                ensureVimeoRuntimePlaying(current);
            }
            if (options.clearBlockedSeekResumeState) {
                clearBlockedSeekResumeState();
            } else if (options.clearBlockedSeekResume) {
                clearBlockedSeekResumeRequest();
            }
        }

        function attempt(index) {
            if (!player || typeof player.play !== 'function' || !attemptIsCurrent()) {
                return;
            }
            window.setTimeout(function() {
                var pausedPromise;
                if (!player || typeof player.play !== 'function' || !attemptIsCurrent()) {
                    return;
                }
                pausedPromise = typeof player.getPaused === 'function' ? player.getPaused() : Promise.resolve(true);
                pausedPromise.then(function(paused) {
                    if (!attemptIsCurrent()) {
                        return;
                    }
                    if (paused === false && !options.forcePlay) {
                        markVimeoPlaybackObserved();
                        return readVimeoValue('getCurrentTime', options.fallback || state.lasttime || 0).then(function(current) {
                            var fallback = Number(options.fallback);
                            if (!attemptIsCurrent()) {
                                return null;
                            }
                            current = Tracker.normaliseTime(current);
                            if (isFinite(fallback) && isVimeoForwardTimeBlocked(current, fallback)) {
                                markVimeoProgrammaticSeek(fallback);
                                return player.setCurrentTime(Tracker.normaliseTime(fallback)).then(function() {
                                    if (!attemptIsCurrent()) {
                                        return null;
                                    }
                                    consumeVimeoProgrammaticSeek(fallback);
                                    observedPlaying = 0;
                                    if (index + 1 < attempts.length) {
                                        attempt(index + 1);
                                    } else {
                                        complete(false);
                                    }
                                    return null;
                                });
                            }
                            if (options.requireTimeAdvance && isFinite(fallback) &&
                                    current <= Tracker.normaliseTime(fallback) + 0.25) {
                                observedPlaying = 0;
                                return player.play().catch(function(error) {
                                    Log.debug(label + ': ' + error);
                                }).then(function() {
                                    if (!attemptIsCurrent()) {
                                        return null;
                                    }
                                    if (index + 1 < attempts.length) {
                                        attempt(index + 1);
                                    } else {
                                        complete(false);
                                    }
                                    return null;
                                });
                            }
                            observedPlaying++;
                            if (observedPlaying >= requiredPlaying || index + 1 >= attempts.length) {
                                complete(true, current);
                                return null;
                            }
                            attempt(index + 1);
                            return null;
                        });
                    }
                    observedPlaying = 0;
                    return player.play().then(function() {
                        return readVimeoValue('getCurrentTime', options.fallback || state.lasttime || 0).then(function(current) {
                            var fallback = Number(options.fallback);
                            if (!attemptIsCurrent()) {
                                return null;
                            }
                            current = Tracker.normaliseTime(current);
                            markVimeoPlaybackObserved();
                            if (isFinite(fallback) && isVimeoForwardTimeBlocked(current, fallback)) {
                                markVimeoProgrammaticSeek(fallback);
                                return player.setCurrentTime(Tracker.normaliseTime(fallback)).then(function() {
                                    if (!attemptIsCurrent()) {
                                        return null;
                                    }
                                    consumeVimeoProgrammaticSeek(fallback);
                                    if (index + 1 < attempts.length) {
                                        attempt(index + 1);
                                    } else {
                                        complete(false);
                                    }
                                    return null;
                                });
                            }
                            if (options.forcePlay || index + 1 >= attempts.length) {
                                complete(true, current);
                                return null;
                            }
                            attempt(index + 1);
                            return null;
                        });
                    }).catch(function(error) {
                        Log.debug(label + ': ' + error);
                        if (!attemptIsCurrent()) {
                            return;
                        }
                        if (index + 1 < attempts.length) {
                            attempt(index + 1);
                        } else {
                            complete(false);
                        }
                    });
                }).catch(function(error) {
                    observedPlaying = 0;
                    Log.debug(label + ': ' + error);
                    if (!attemptIsCurrent()) {
                        return;
                    }
                    if (index + 1 < attempts.length) {
                        attempt(index + 1);
                    } else {
                        complete(false);
                    }
                });
            }, attempts[index]);
        }

        attempt(0);
    }


    function ensureVimeoRuntimePlaying(current) {
        var safeCurrent = Tracker.normaliseTime(current);
        if (document.hidden) {
            return Promise.resolve(false);
        }
        if (!state.playing || state.segmentstart === null || typeof state.segmentstart === 'undefined') {
            return Api.beginPlayback(config, state, safeCurrent, {
                swallowFailures: true,
                errorMessage: 'vimeo-runtime-playback-start'
            }).then(function(response) {
                if (!response || document.hidden || state.playing) {
                    return false;
                }
                return player.getPaused().then(function(paused) {
                    if (paused || document.hidden || state.playing || state.focusSuspended || state.heartbeatRecoveryPending ||
                            (config.pauseonfocusloss && config.focuslosspolicy === 'strict' && focusGuard &&
                            !focusGuard.setPlaying(true)) || startSegment(safeCurrent) === false) {
                        return false;
                    }
                    startHeartbeat();
                    startVimeoRuntimePolling();
                    setReactionButtons(true);
                    markVimeoPlaybackObserved();
                    return true;
                });
            }).catch(function(error) {
                Log.debug(error);
                return false;
            });
        }
        startHeartbeat();
        startVimeoRuntimePolling();
        setReactionButtons(true);
        markVimeoPlaybackObserved();
        return Promise.resolve(true);
    }

    function rememberResumePosition(position) {
        PlayerCore.rememberResumePosition(config, Tracker.normaliseTime(position));
    }

    function resolveResumePosition() {
        return PlayerCore.resolveResumePosition(config, getMaxWatchedFromIntervals(state.intervaljson || config.intervaljson));
    }

    function startVimeoRuntimePolling() {
        if (state._vimeoRuntimePollId) {
            return;
        }
        state._vimeoRuntimePollId = window.setInterval(pollVimeoRuntime, 1000);
        pollVimeoRuntime();
    }

    function stopVimeoRuntimePolling() {
        if (state._vimeoRuntimePollId) {
            window.clearInterval(state._vimeoRuntimePollId);
            state._vimeoRuntimePollId = null;
        }
        cleanupPlaybackRateGuard();
    }

    function readVimeoValue(method, fallback) {
        if (!player || typeof player[method] !== 'function') {
            return Promise.resolve(fallback);
        }
        return player[method]().catch(function(error) {
            Log.debug(error);
            return fallback;
        });
    }

    function pauseRuntimeSegment(current) {
        if (!state.playing) {
            return;
        }
        stopHeartbeat();
        rememberResumePosition(current);
        closeSegment('pause');
        setReactionButtons(false);
    }

    function pollVimeoRuntime() {
        if (!player || state.focusSuspended || state.seekblocked || state.heartbeatRecoveryPending || document.hidden) {
            return;
        }
        Promise.all([
            readVimeoValue('getCurrentTime', state.lasttime),
            readVimeoValue('getPaused', !state.playing),
            readVimeoValue('getPlaybackRate', state.playbackrate || 1),
            readVimeoValue('getDuration', state.duration || config.duration || 0)
        ]).then(function(values) {
            if (state.heartbeatRecoveryPending) {
                return;
            }
            var current = Tracker.normaliseTime(values[0]);
            var paused = values[1] !== false;
            var rate = Number(values[2]) || state.playbackrate || 1;
            var duration = Number(values[3]) || state.duration || config.duration || 0;
            if (duration > 0) {
                state.duration = duration;
            }
            rate = enforcePlaybackRateValue(rate, 'Vimeo runtime playback rate');
            if (paused) {
                if (state._vimeoBlockedSeekInProgress || state._vimeoBlockedSeekResume) {
                    return;
                }
                // An unchanged idle sample is not a new learner position.
                if (!state.playing && current === state.lasttime) {
                    return;
                }
                handleVimeoTime(current, rate, duration);
                pauseRuntimeSegment(current);
                return;
            }
            markVimeoPlaybackObserved();
            if (!state.playing || state.segmentstart === null || typeof state.segmentstart === 'undefined') {
                ensureVimeoRuntimePlaying(current);
                return;
            }
            handleVimeoTime(current, rate, duration);
            Tracker.runHeartbeat({
                state: state,
                heartbeatInterval: HEARTBEAT_INTERVAL,
                getCurrentTime: function() {
                    return state.lasttime;
                },
                shouldSkip: function() { return state.seekblocked || !!getRecentVimeoUserSeek(); },
                saveSegment: saveSegment,
                onRejected: function(start, response) {
                    var paused = focusGuard.pauseAfterRejectedHeartbeat(start, response);
                    updateProgress(response);
                    return paused;
                },
                hasPlayer: function() {
                    return hasPlayer(['getCurrentTime']);
                },
                log: Log
            });
        }).catch(Log.debug);
    }

    function handleVimeoTime(current, playbackRate, duration) {
        if (focusGuard) {
            focusGuard.checkStrictFocus();
        }
        if (state.focusSuspended) {
            return;
        }
        if (document.hidden) {
            return;
        }
        var previous = Tracker.normaliseTime(state.lasttime);
        var now = Date.now();
        var elapsed = state.lastSeekPollAt ? Math.max(0, (now - state.lastSeekPollAt) / 1000) : 0;
        var rate = enforcePlaybackRateValue(playbackRate, 'Vimeo timeupdate playback rate');
        var expectedDelta;
        var threshold;
        if (duration) {
            state.duration = Number(duration) || state.duration;
        }
        state.lastSeekPollAt = now;
        if (state.seekblocked) {
            return;
        }
        if (isReplaySeekActive()) {
            Tracker.syncTime(state, current, rate);
            updateLiveIntervalBar(current);
            Acknowledgement.observe(config, state, current, saveSegment);
            if (Tracker.shouldStopReplay(state, current)) {
                state._vimeoReplaySeekUntil = 0;
                Adapter.pause(function() {
                    return player.pause();
                }, Log, 'Vimeo replay pause');
            }
            return;
        }
        expectedDelta = state.playing && elapsed > 0 ? elapsed * Math.max(rate, 1) : 0;
        threshold = state.playing ? Math.max(1.5, expectedDelta + 1.0) : 0.5;
        var allowedLimit = getAllowedForwardLimit();
        var pendingUserSeek = getRecentVimeoUserSeek();
        var guardLimit = pendingUserSeek ? pendingUserSeek.allowedLimit : getBlockedForwardGuardLimit(allowedLimit);
        var looksLikePlayback = current > previous && current <= previous + threshold &&
                (isNormalForwardPlayback(current, rate) || isForwardSeekRecoveryPlayback(current, previous, threshold, now) ||
                isBlockedForwardRecoveryPlayback(current));
        if (config.allowseekforward === false && state._vimeoBlockedForwardSeekUntil && !state._vimeoBlockedSeekResume) {
            if (now > state._vimeoBlockedForwardSeekUntil || current <= guardLimit + 0.75 || looksLikePlayback) {
                clearBlockedSeekResumeRequest();
            }
        }
        if (config.allowseekforward === false && current > guardLimit + 0.75) {
            if (!looksLikePlayback || current > previous + threshold) {
                blockForwardSeek(current, guardLimit, pendingUserSeek ? pendingUserSeek.wasPlaying : undefined);
                return;
            }
            Tracker.syncTime(state, current, rate);
            rememberResumePosition(current);
            markAllowedForwardTime(current);
            updateLiveIntervalBar(current);
            Acknowledgement.observe(config, state, current, saveSegment);
            return;
        }
        if (pendingUserSeek) {
            return;
        }
        if (Math.abs(current - previous) > threshold) {
            if (config.allowseekforward === false && current > previous &&
                    current > getAllowedForwardLimit() + 0.75 &&
                    blockForwardSeek(current, getAllowedForwardLimit())) {
                return;
            }
            if (config.allowseekbackward === false && current < previous &&
                    !isVimeoBackwardSeekAllowed(current, previous)) {
                recoverBlockedSeek(previous, !!state.playing, 'Vimeo blocked backward seek resume');
                return;
            }
            if (state.playing) {
                Progress.saveSeekSnapshot(state, previous, saveSegment, Utils, PlayerCore, Log);
                startSegment(current);
            }
        }
        Tracker.syncTime(state, current, rate);
        rememberResumePosition(current);
        if (current >= previous) {
            markAllowedForwardTime(current);
        }
        updateLiveIntervalBar(current);
        Acknowledgement.observe(config, state, current, saveSegment);
        if (Tracker.shouldStopReplay(state, current)) {
            Adapter.pause(function() {
                return player.pause();
            }, Log, 'Vimeo replay pause');
        }
    }

    function initialiseKnownProgress(position) {
        var current = Tracker.normaliseTime(position);
        state.lasttime = current;
        state.intervaljson = state.intervaljson || config.intervaljson || '[]';
        if (config.duration && !state.duration) {
            state.duration = Number(config.duration) || 0;
        }
        markAllowedForwardTime(Math.max(current, getMaxWatchedFromIntervals(state.intervaljson)));
        updateLiveIntervalBar(current);
    }

    function resumeBlockedSeekIfPaused(label, recoveryId) {
        var pausedpromise;
        if (!player || typeof player.play !== 'function' || !state._vimeoBlockedSeekResume ||
                !isBlockedSeekRecoveryCurrent(recoveryId)) {
            return;
        }
        pausedpromise = typeof player.getPaused === 'function' ? player.getPaused() : Promise.resolve(true);
        pausedpromise.then(function(paused) {
            if (!state._vimeoBlockedSeekResume || !isBlockedSeekRecoveryCurrent(recoveryId) || paused === false) {
                return;
            }
            return player.play().catch(function(error) {
                Log.debug((label || 'Vimeo blocked seek resume') + ': ' + error);
            });
        }).catch(function(error) {
            Log.debug((label || 'Vimeo blocked seek paused check') + ': ' + error);
        });
    }

    function scheduleBlockedSeekResume(wasPlaying, label, recoveryId) {
        var resumelabel = label || 'Vimeo blocked seek resume';
        if (!wasPlaying || !player || typeof player.play !== 'function' ||
                !isBlockedSeekRecoveryCurrent(recoveryId)) {
            return;
        }
        clearBlockedSeekResumeState();
        state._vimeoBlockedSeekResume = {
            label: resumelabel,
            until: Date.now() + 5000
        };
        state.wasPlayingBeforeSeekBlock = true;
        player.play().catch(function(error) {
            Log.debug(resumelabel + ': ' + error);
        });
        [350, 1000, 2200, 3600].forEach(function(delay) {
            scheduleBlockedSeekRecoveryTimer(recoveryId, function() {
                resumeBlockedSeekIfPaused(resumelabel, recoveryId);
            }, delay);
        });
        state._vimeoBlockedSeekResumeTimer = scheduleBlockedSeekRecoveryTimer(recoveryId, function() {
            clearBlockedSeekResumeRequest();
        }, 5000);
    }

    function recoverBlockedSeek(fallback, wasPlaying, label, recoveryRate) {
        var completed = false;
        var timeoutid = null;
        var recoveryId;
        fallback = Math.max(0, Tracker.normaliseTime(fallback));
        if (state._vimeoBlockedSeekInProgress) {
            return Promise.resolve();
        }
        recoveryId = nextBlockedSeekRecoveryId();
        state._vimeoBlockedSeekInProgress = true;
        markVimeoProgrammaticSeek(fallback);
        Tracker.blockSeek(state, 900);
        // Tracker.blockSeek snapshots state.playing. Preserve the provider-level
        // evidence captured before the seek so the first Vimeo seek can resume
        // even while the asynchronous playback handshake is still settling.
        state.wasPlayingBeforeSeekBlock = !!wasPlaying;

        function finish(error) {
            if (completed) {
                return;
            }
            if (!isBlockedSeekRecoveryCurrent(recoveryId)) {
                state._vimeoBlockedSeekInProgress = false;
                return;
            }
            completed = true;
            if (timeoutid) {
                window.clearTimeout(timeoutid);
                timeoutid = null;
            }
            if (error) {
                Log.debug(error);
            }
            consumeVimeoProgrammaticSeek(fallback);
            resetForwardSeekRecovery(fallback);
            // The rollback itself is complete. Do not keep a forward-seek guard
            // alive after returning to the valid timestamp: normal seeking/seeked
            // handlers will catch any new user seek. Keeping these flags alive can
            // turn natural post-rollback playback into another recovery cycle.
            state._vimeoBlockedForwardSeekUntil = 0;
            state._vimeoBlockedForwardSeekFallback = 0;
            Tracker.clearSeekBlock(state);
            state._vimeoBlockedSeekInProgress = false;
            // Resume is independent from the playback-rate write. Vimeo can leave
            // setPlaybackRate() pending while the seek has already completed; the
            // learner must not remain paused waiting for that Promise.
            scheduleBlockedSeekResume(wasPlaying, label, recoveryId);
            if (recoveryRate) {
                Promise.resolve(
                    applyBlockedSeekPenalty((label || 'Vimeo blocked seek') + ' playback rate confirm', recoveryRate)
                ).catch(function(penaltyerror) {
                    Log.debug((label || 'Vimeo blocked seek playback rate confirm') + ': ' + penaltyerror);
                });
                retryBlockedSeekPenalty(
                    (label || 'Vimeo blocked seek') + ' playback rate confirm',
                    recoveryRate,
                    recoveryId
                );
            }
        }

        timeoutid = window.setTimeout(function() {
            finish('Vimeo blocked seek rollback timed out');
        }, 1500);

        player.setCurrentTime(fallback).then(function() {
            finish();
        }).catch(finish);
        return Promise.resolve();
    }

    function getBlockedSeekPlaybackRate(fallback, previousTime) {
        var previous = typeof previousTime === 'number' ? previousTime : state.lasttime;
        var limit = Tracker.normaliseTime(fallback);
        if (Tracker.normaliseTime(previous) < limit - 0.75) {
            return 1;
        }
        return getPlaybackRatePenalty();
    }

    function persistBlockedSeekFrontier(fallback) {
        return Tracker.saveOpenSegmentSnapshot(state, fallback, saveSegment, 'seek').catch(function(error) {
            Debug.log('vimeoblockedseekfrontiersavefailed', {message: error && error.message});
            return null;
        });
    }

    function blockForwardSeek(target, fallbackTime, wasPlayingOverride) {
        var fallback = typeof fallbackTime === 'number' ? fallbackTime : Tracker.normaliseTime(state.lasttime);
        var recentSeek = getRecentVimeoUserSeek();
        var wasPlaying = typeof wasPlayingOverride === 'boolean' ? wasPlayingOverride :
                (recentSeek ? recentSeek.wasPlaying : resolveVimeoSeekWasPlaying());
        var recoveryRate = getBlockedSeekPlaybackRate(fallback, recentSeek ? recentSeek.previous : state.lasttime);
        fallback = Math.max(0, Tracker.normaliseTime(fallback));
        if (target <= fallback + 0.75) {
            return false;
        }
        if (focusGuard) {
            focusGuard.noteAction('forwardseek');
            focusGuard.record('forwardseek');
        }
        persistBlockedSeekFrontier(fallback);
        // A user-originated illegal forward seek should resume at the permitted point
        // even when Vimeo emits seeking before our runtime has observed a stable
        // play state. Otherwise the rollback succeeds but the player remains paused.
        wasPlaying = wasPlaying || !!recentSeek || !!state.wasPlayingBeforeSeekBlock;
        state.wasPlayingBeforeSeekBlock = wasPlaying;
        state._vimeoBlockedForwardSeekUntil = Date.now() + 5000;
        state._vimeoBlockedForwardSeekFallback = fallback;
        PlayerCore.showBlockedForwardSeekNotice(config, recoveryRate);
        recoverBlockedSeek(fallback, wasPlaying, 'Vimeo blocked forward seek resume', recoveryRate);
        return true;
    }


    function getConfiguredMaxPlaybackRate() {
        var configured = Number(config && config.maxplaybackrate ? config.maxplaybackrate : 0) / 100;
        if (isFinite(configured) && configured > 0) {
            return configured;
        }
        if (config && config.allowplaybackratechange === false) {
            return 1;
        }
        return 0;
    }

    function getPlaybackRatePenalty() {
        var configured = Number(config && config.blockedseekplaybackrate ? config.blockedseekplaybackrate : 50) / 100;
        if ([0.5, 0.75, 1].indexOf(configured) >= 0) {
            return configured;
        }
        return 0.5;
    }

    function applyBlockedSeekPenalty(label, rate) {
        return writePlaybackRate(rate || getPlaybackRatePenalty(), label || 'Vimeo blocked seek playback rate');
    }

    function retryBlockedSeekPenalty(label, rate, recoveryId) {
        [0, 250, 750, 1500, 3000].forEach(function(delay) {
            scheduleBlockedSeekRecoveryTimer(recoveryId, function() {
                if (!player || typeof player.getPlaybackRate !== 'function') {
                    return;
                }
                player.getPlaybackRate().then(function(currentRate) {
                    if (!isBlockedSeekRecoveryCurrent(recoveryId)) {
                        return;
                    }
                    if (Math.abs(Number(currentRate) - (rate || getPlaybackRatePenalty())) > 0.01) {
                        applyBlockedSeekPenalty((label || 'Vimeo blocked seek playback rate') + ' retry', rate);
                    }
                }).catch(Log.debug);
            }, delay);
        });
    }

    function writePlaybackRate(rate, label) {
        var safeRate = Number(rate);
        if (!isFinite(safeRate) || safeRate <= 0) {
            safeRate = getPlaybackRatePenalty();
        }
        state.playbackrate = safeRate;
        if (player && typeof player.setPlaybackRate === 'function') {
            return player.setPlaybackRate(safeRate).catch(function(error) {
                Log.debug((label || 'Vimeo playback rate limit') + ': ' + error);
            });
        }
        return null;
    }

    function retryPlaybackRateLimit(maxRate, resetRate, label) {
        [50, 150, 300, 600, 1000].forEach(function(delay) {
            window.setTimeout(function() {
                if (!player || typeof player.getPlaybackRate !== 'function') {
                    return;
                }
                player.getPlaybackRate().then(function(rate) {
                    if (Number(rate) > maxRate) {
                        writePlaybackRate(resetRate, (label || 'Vimeo playback rate limit') + ' retry');
                    }
                }).catch(Log.debug);
            }, delay);
        });
    }

    function enforcePlaybackRateValue(currentRate, label) {
        var maxRate = getConfiguredMaxPlaybackRate();
        var rate = Number(currentRate);
        var resetRate;
        if (!isFinite(rate) || rate <= 0) {
            rate = state.playbackrate || 1;
        }
        if (maxRate > 0 && rate > maxRate) {
            if (focusGuard) {
                focusGuard.record('ratechange');
            }
            resetRate = getPlaybackRatePenalty();
            writePlaybackRate(resetRate, label || 'Vimeo playback rate limit');
            retryPlaybackRateLimit(maxRate, resetRate, label || 'Vimeo playback rate limit');
            return resetRate;
        }
        state.playbackrate = rate;
        return rate;
    }

    function enforceMaxPlaybackRate(label) {
        if (!player || typeof player.getPlaybackRate !== 'function') {
            return Promise.resolve(state.playbackrate || 1);
        }
        return player.getPlaybackRate().then(function(rate) {
            return enforcePlaybackRateValue(rate, label || 'Vimeo playback rate guard');
        }).catch(function(error) {
            Log.debug(error);
            return state.playbackrate || 1;
        });
    }

    function installPlaybackRateGuard() {
        if (state._playbackRateGuard || getConfiguredMaxPlaybackRate() <= 0) {
            return;
        }
        state._playbackRateGuard = window.setInterval(function() {
            enforceMaxPlaybackRate('Vimeo playback-rate guard');
        }, 250);
    }

    function cleanupPlaybackRateGuard() {
        if (state._playbackRateGuard) {
            window.clearInterval(state._playbackRateGuard);
            state._playbackRateGuard = null;
        }
    }

    // Segment lifecycle.

    function startSegment(currentTime) {
        var current = Tracker.normaliseTime(currentTime);
        var allowedLimit = getAllowedForwardLimit();
        if (isVimeoForwardTimeBlocked(current, allowedLimit)) {
            blockForwardSeek(current, allowedLimit, true);
            return false;
        }
        Tracker.openSegment(state, current, Math.floor(Date.now() / 1000));
        state.lastSeekPollAt = Date.now();
        markAllowedForwardTime(current);
        updateLiveIntervalBar(current);
        return true;
    }

    function closeSegment(reason) {
        return Tracker.closeAndSaveSegment(state, function() {
            var seek = getRecentVimeoUserSeek();
            return seek ? seek.previous : (player ? player.getCurrentTime() : state.lasttime);
        }, saveSegment, reason, hasPlayer(null, 'currentTime')).catch(Log.debug);
    }

    // ── Heartbeat ─────────────────────────────────────────────────────────

    function startHeartbeat() {
        Tracker.startPolling(state, function() {
            if (focusGuard) {
                focusGuard.checkStrictFocus();
            }
            Tracker.runHeartbeat({
                state: state,
                heartbeatInterval: HEARTBEAT_INTERVAL,
                getCurrentTime: function() {
                    return state.lasttime;
                },
                shouldSkip: function() { return state.seekblocked || !!getRecentVimeoUserSeek(); },
                saveSegment: saveSegment,
                onRejected: function(start, response) {
                    var paused = focusGuard.pauseAfterRejectedHeartbeat(start, response);
                    updateProgress(response);
                    return paused;
                },
                hasPlayer: function() {
                    return hasPlayer(['getCurrentTime']);
                },
                log: Log
            });
        }, HEARTBEAT_INTERVAL);
    }

    function stopHeartbeat() {
        Tracker.stopPolling(state);
    }

    // ── Global listeners ──────────────────────────────────────────────────

    /**
     * Shows a temporary banner informing the student about automatic resume.
     * @param {number} seconds Resume position in seconds.
     */
    function showResumeNotice(seconds) {
        PlayerCore.showResumeNotice(seconds, config, Utils);
    }

    function installGlobalListeners() {
        Tracker.installLifecycleHandlers({
            state: state,
            closeSegment: closeSegment,
            onVisible: function() {
                if (!player || state.playing) {
                    return null;
                }
                return player.getPaused().then(function(paused) {
                    if (paused || document.hidden || state.playing) {
                        return null;
                    }
                    return player.getCurrentTime().then(function(time) {
                        var frontier = getAllowedForwardLimit();
                        if (config.allowseekforward === false && time > frontier + 0.75) {
                            return player.pause().then(function() {
                                markVimeoProgrammaticSeek(frontier);
                                return player.setCurrentTime(frontier);
                            });
                        }
                        return Api.beginPlayback(config, state, time).then(function(response) {
                            if (response && !document.hidden && !state.playing && startSegment(time) !== false) {
                                startHeartbeat();
                                startVimeoRuntimePolling();
                            }
                        });
                    });
                });
            },
            stopPolling: stopHeartbeat,
            onHidden: function() {
                setReactionButtons(false);
            },
            hasPlayer: function() { return hasPlayer(['getCurrentTime']); },
            sendBeacon: function() {
                return Tracker.sendUnloadBeacon({
                    state: state,
                    hasPlayer: function() { return hasPlayer(['getCurrentTime']); },
                    sendSegment: function(start, end) {
                        return PlayerCore.sendBeaconSegment(config, state, start, end, Utils, Log);
                    }
                });
            }
        });
    }

    // ── Vimeo SDK ─────────────────────────────────────────────────────────

    function forgetRequireModule(loader, moduleId) {
        if (typeof loader.undef !== 'function') {
            return;
        }
        if (typeof loader.specified === 'function' && !loader.specified(moduleId)) {
            return;
        }
        loader.undef(moduleId);
    }

    function loadVimeoSDK() {
        var vimeoUrl = 'https://player.vimeo.com/api/player.js';
        if (window.Vimeo && typeof window.Vimeo.Player === 'function') {
            return Promise.resolve(window.Vimeo.Player);
        }
        if (vimeoSdkPromise) {
            return vimeoSdkPromise;
        }
        vimeoSdkPromise = new Promise(function(resolve, reject) {
            var loader = window.requirejs || window.require;
            if (typeof loader !== 'function') {
                reject(new Error('RequireJS is unavailable for Vimeo Player SDK'));
                return;
            }
            loader([vimeoUrl], function(Player) {
                if (typeof Player === 'function') {
                    resolve(Player);
                    return;
                }
                if (window.Vimeo && typeof window.Vimeo.Player === 'function') {
                    resolve(window.Vimeo.Player);
                    return;
                }
                forgetRequireModule(loader, vimeoUrl);
                reject(new Error('Vimeo Player SDK returned no Player constructor'));
            }, function(error) {
                forgetRequireModule(loader, vimeoUrl);
                reject(error || new Error('Vimeo Player SDK failed to load'));
            });
        }).catch(function(error) {
            vimeoSdkPromise = null;
            throw error;
        });
        return vimeoSdkPromise;
    }

    function showVimeoSdkError(error) {
        Debug.log('vimeosdkfailed');
        Log.debug('Video Learning Tool Vimeo SDK load failed: ' + error);
        var wrap = document.getElementById('mod-videolearningtool-player');
        if (!wrap || document.getElementById('videolearningtool-vimeo-sdk-error')) {
            return;
        }
        var notice = document.createElement('div');
        notice.id = 'videolearningtool-vimeo-sdk-error';
        notice.className = 'alert alert-warning mt-2';
        notice.setAttribute('role', 'alert');
        notice.textContent = config.sdkerrorlabel;
        wrap.parentNode.insertBefore(notice, wrap.nextSibling);
    }

    /**
     * Extracts a Vimeo id and optional privacy hash from plugin configuration.
     *
     * @returns {{id: string, hash: string}} Normalised Vimeo source data.
     */
    function resolveVimeoSource() {
        var result = {id: '', hash: ''};
        var rawurl = (config.videourl || '').toString().trim();
        var rawid = (config.videoid || '').toString().trim();
        var source = rawurl || rawid;
        var match = source.match(/(?:vimeo\.com\/(?:video\/)?)(\d+)(?:[/?#]|$)/) || source.match(/^(\d+)$/);
        if (match) {
            result.id = match[1];
        }
        try {
            if (rawurl && window.URL) {
                var parsed = new URL(rawurl, window.location.href);
                result.hash = parsed.searchParams.get('h') || '';
                if (!result.hash && result.id) {
                    var parts = parsed.pathname.split('/').filter(Boolean);
                    var idindex = parts.indexOf(result.id);
                    if (idindex >= 0 && parts[idindex + 1]) {
                        result.hash = parts[idindex + 1];
                    }
                }
            }
        } catch (e) {
            var hashmatch = rawurl.match(/[?&]h=([a-zA-Z0-9]+)/);
            result.hash = hashmatch ? hashmatch[1] : '';
        }
        return result;
    }

    /**
     * Builds an explicit Vimeo iframe, avoiding SDK URL parsing differences.
     *
     * @param {HTMLElement} container Player container.
     * @param {{id: string, hash: string}} source Vimeo source data.
     * @returns {HTMLIFrameElement|null} Created iframe, or null when no id exists.
     */
    function buildVimeoIframe(container, source) {
        if (!source.id) {
            return null;
        }
        var params = [];
        if (source.hash) {
            params.push('h=' + encodeURIComponent(source.hash));
        }
        params.push('api=1');
        params.push('dnt=1');
        params.push('autoplay=' + (config.autoplay ? '1' : '0'));
        params.push('loop=' + (config.loop ? '1' : '0'));
        params.push('muted=' + ((config.autoplay || config.startmuted) ? '1' : '0'));
        params.push('controls=' + (config.showcontrols === false ? '0' : '1'));
        params.push('playsinline=1');
        var iframe = document.createElement('iframe');
        iframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent(source.id) + '?' + params.join('&');
        iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
        iframe.setAttribute('allowfullscreen', 'allowfullscreen');
        iframe.setAttribute('title', config.title || 'Vimeo video');
        iframe.setAttribute('frameborder', '0');
        iframe.className = 'videolearningtool-vimeo-iframe';
        container.textContent = '';
        container.appendChild(iframe);
        return iframe;
    }

    /**
     * Seek Vimeo to an explicit replay fragment and request playback.
     *
     * The operation is shared by report links and in-page replay buttons. It
     * cancels automatic resume state so the requested fragment cannot be
     * replaced by the last saved position.
     *
     * @param {number} start Replay start in seconds.
     * @param {number|null} end Optional replay end in seconds.
     * @param {string} label Debug label.
     * @return {Promise} Replay seek promise.
     */
    function replayVimeoFragment(start, end, label) {
        var target = Math.max(0, Tracker.normaliseTime(start));
        var debugLabel = label || 'Vimeo replay';
        state.currentReplayEnd = typeof end === 'number' && isFinite(end) && end > 0 ? end : null;
        state._vimeoReplaySeekUntil = Date.now() + 10000;
        state._pendingResume = null;
        state._pendingReplayStart = target;
        try {
            if (config && config.resumestoragekey && window.localStorage) {
                window.localStorage.removeItem(config.resumestoragekey);
            }
        } catch (storageError) {
            // Browser storage may be disabled; ignore.
        }
        clearBlockedSeekResumeRequest();
        markVimeoProgrammaticSeek(target);
        state.isProgrammaticSeek = true;
        markAllowedForwardTime(target);
        return player.setCurrentTime(target).then(function() {
            Tracker.syncTime(state, target, state.playbackrate || 1);
            consumeVimeoProgrammaticSeek(target);
            state.isProgrammaticSeek = false;
            state._pendingReplayStart = null;
            startSegment(target);
            startHeartbeat();
            startVimeoRuntimePolling();
            setReactionButtons(true);
            state._vimeoReplaySeekUntil = Date.now() + 10000;
            playVimeoAfterSeek(debugLabel + ' play', [300, 900, 1800, 3200], {
                fallback: target,
                forcePlay: true
            });
        }).catch(function(error) {
            Log.debug(debugLabel + ' seek: ' + error);
            state.isProgrammaticSeek = false;
            state._pendingReplayStart = target;
            state._vimeoReplaySeekUntil = Date.now() + 10000;
            playVimeoAfterSeek(debugLabel + ' deferred play', [400, 1100, 2200, 3800], {
                fallback: target,
                forcePlay: true
            });
        });
    }

    function buildPlayer(VimeoPlayer) {
        var container = document.getElementById('mod-videolearningtool-player');
        if (!container) { return; }

        var vimeosource = resolveVimeoSource();
        var iframe = buildVimeoIframe(container, vimeosource);
        if (iframe) {
            if (focusGuard) {
                focusGuard.applyPictureInPicturePolicy(iframe);
            }
            player = new VimeoPlayer(iframe);
        } else {
            player = new VimeoPlayer(container, {
                responsive:  true,
                controls:    config.showcontrols !== false,
                autoplay:    !!config.autoplay,
                loop:        !!config.loop,
                muted:       !!(config.autoplay || config.startmuted),
                fullscreen:  config.showfullscreen !== false,
                speed:       true,
                playsinline: true,
                dnt:         true
            });
        }

        // Set allowed playback speeds if the Vimeo player supports it.
        if (config.playbackspeeds && config.playbackspeeds.length) {
            // Vimeo does not have a "restrict speeds" API, but we can
            // set the initial speed to the closest available value.
            var defaultspeed = config.playbackspeeds.indexOf(1) >= 0 ? 1 :
                config.playbackspeeds[Math.floor(config.playbackspeeds.length / 2)];
            player.setPlaybackRate(defaultspeed).catch(Log.debug);
        }

        player.ready().then(function() {
            if (focusGuard && typeof player.getElement === 'function') {
                player.getElement().then(function(element) {
                    focusGuard.applyPictureInPicturePolicy(element);
                }).catch(Log.debug);
            }
            return player.getDuration();
        }).then(function(d) {
            state.duration = Adapter.getDuration(state, function() {
                return d;
            }, Log, 'Vimeo duration');
            state.intervaljson = state.intervaljson || config.intervaljson || '[]';
            if (config.intervaljson && state.duration) {
                PlayerCore.updateIntervalBar(config.intervaljson, config.duration || state.duration, Log);
            }
            var resumePosition = resolveResumePosition();
            var directReplayStart = typeof config.replaystart === 'number' && config.replaystart >= 0
                ? config.replaystart : null;
            initialiseKnownProgress(directReplayStart !== null ? 0 : (resumePosition || 0));
            var initialSeek;
            // An explicit report/replay link takes precedence over the saved resume point.
            if (directReplayStart !== null) {
                initialSeek = replayVimeoFragment(
                    directReplayStart,
                    typeof config.replayend === 'number' ? config.replayend : null,
                    'Vimeo direct replay'
                );
            } else if (resumePosition > 0) {
                markVimeoProgrammaticSeek(resumePosition);
                markAllowedForwardTime(resumePosition);
                initialSeek = player.setCurrentTime(resumePosition).then(function() {
                    consumeVimeoProgrammaticSeek(resumePosition);
                    showResumeNotice(resumePosition);
                }).catch(function() {
                    // iOS Safari may silently fail on setCurrentTime before play.
                    // The seek will be retried on the first 'play' event.
                    state.isProgrammaticSeek = false;
                    state._pendingResume = resumePosition;
                });
            }
            // Enforce maxplaybackrate when the media loads.
            installPlaybackRateGuard();
            enforceMaxPlaybackRate('Vimeo loaded playback rate');
            // Read the SDK clock only after it has applied the initial playback position.
            return initialSeek;
        }).then(startVimeoRuntimePolling).catch(function(error) {
            Log.debug(error);
            startVimeoRuntimePolling();
        });

        // Captions: activate the pre-loaded Vimeo track matching the language code.
        if (config.captions && config.captionslang) {
            player.enableTextTrack(config.captionslang).catch(function() {
                // Silently ignore: track may not exist on this video.
            });
        }

        // Rewind / fast-forward overlay buttons.
        buildVimeoSkipButtons();

        player.on('play', function() {
            if (focusGuard && !focusGuard.setPlaying(true)) {
                return;
            }
            state.ended = false;
            markVimeoPlaybackObserved();
            if (state.playing) {
                // Vimeo can emit duplicate play notifications while the current
                // segment is already open. Do not reset the server ledger window.
                installPlaybackRateGuard();
                enforceMaxPlaybackRate('Vimeo repeated play playback rate');
                return;
            }
            player.getCurrentTime().then(function(t) {
                return Api.beginPlayback(config, state, t, {
                    swallowFailures: true,
                    errorMessage: 'vimeo-playback-start'
                }).then(function(response) {
                    if (!response || state.playing) {
                        return;
                    }
                    var pendingUserSeek = getRecentVimeoUserSeek();
                    var allowedLimit = pendingUserSeek ? pendingUserSeek.allowedLimit : getAllowedForwardLimit();
                    allowedLimit = getBlockedForwardGuardLimit(allowedLimit);
                    if (state._vimeoBlockedSeekResume) {
                        var fallback = Tracker.normaliseTime(state._vimeoBlockedForwardSeekFallback || allowedLimit);
                        var recoveryId = state._vimeoBlockedSeekRecoveryId;
                        var recoveryLabel = state._vimeoBlockedSeekResume.label;
                        if (isVimeoForwardTimeBlocked(t, fallback)) {
                            markVimeoProgrammaticSeek(fallback);
                            player.setCurrentTime(fallback).then(function() {
                                if (!isBlockedSeekRecoveryCurrent(recoveryId)) {
                                    return;
                                }
                                consumeVimeoProgrammaticSeek(fallback);
                                resetForwardSeekRecovery(fallback);
                                scheduleBlockedSeekResume(true, recoveryLabel, recoveryId);
                            }).catch(function(error) {
                                Log.debug('Vimeo blocked seek play fallback: ' + error);
                            });
                            return;
                        }
                        clearRecentVimeoUserSeek();
                        Tracker.syncTime(state, t, state.playbackrate || 1);
                        ensureVimeoRuntimePlaying(t);
                        // Keep blocked-seek recovery active until playVimeoAfterSeek confirms stable playback.
                        return;
                    }
                    if (isVimeoForwardTimeBlocked(t, allowedLimit)) {
                        blockForwardSeek(t, allowedLimit, pendingUserSeek ? pendingUserSeek.wasPlaying : true);
                        return;
                    }
                    clearRecentVimeoUserSeek();
                    // Retry an explicit replay seek if Vimeo deferred setCurrentTime until playback.
                    if (state._pendingReplayStart !== null && typeof state._pendingReplayStart !== 'undefined') {
                        var replayStart = state._pendingReplayStart;
                        state._pendingReplayStart = null;
                        markVimeoProgrammaticSeek(replayStart);
                        markAllowedForwardTime(replayStart);
                        player.setCurrentTime(replayStart).then(function() {
                            Tracker.syncTime(state, replayStart, state.playbackrate || 1);
                            consumeVimeoProgrammaticSeek(replayStart);
                            state.isProgrammaticSeek = false;
                            startSegment(replayStart);
                            startHeartbeat();
                            startVimeoRuntimePolling();
                            setReactionButtons(true);
                        }).catch(function() {
                            state.isProgrammaticSeek = false;
                        });
                        return;
                    }
                    // iOS Safari workaround: setCurrentTime may fail before play.
                    // Retry the seek on first playback when it was pending.
                    if (state._pendingResume && state._pendingResume > 2) {
                        var resumePos = state._pendingResume;
                        state._pendingResume = null;
                        markVimeoProgrammaticSeek(resumePos);
                        markAllowedForwardTime(resumePos);
                        player.setCurrentTime(resumePos).then(function() {
                            consumeVimeoProgrammaticSeek(resumePos);
                            showResumeNotice(resumePos);
                        }).catch(function() {
                            state.isProgrammaticSeek = false;
                        });
                        return;
                    }
                    if (startSegment(t) === false) {
                        return;
                    }
                    startHeartbeat();
                    startVimeoRuntimePolling();
                    setReactionButtons(true);
                    // Enforce max rate on every play event because the student may have changed it.
                    installPlaybackRateGuard();
                    enforceMaxPlaybackRate('Vimeo play playback rate');
                });
            }).catch(Log.debug);
        });

        player.on('pause', function() {
            var recoveryId = state._vimeoBlockedSeekRecoveryId;
            var resumelabel = state._vimeoBlockedSeekResume && state._vimeoBlockedSeekResume.label;
            state._vimeoRecentPauseAt = Date.now();
            state._vimeoRecentPauseWasPlaying = !!state.playing;
            if (state.ended || state.seekblocked || state.isProgrammaticSeek || state._vimeoBlockedSeekResume ||
                    state._vimeoBlockedSeekInProgress || state._vimeoBlockedForwardSeekUntil) {
                // Vimeo can emit a transient pause while settling a programmatic
                // rollback. Ignore it completely: do not cancel beginPlayback or
                // mark the focus guard paused. If this is an active blocked-seek
                // recovery, request play again without performing another seek.
                if (state._vimeoBlockedSeekResume && state.wasPlayingBeforeSeekBlock) {
                    scheduleBlockedSeekRecoveryTimer(recoveryId, function() {
                        resumeBlockedSeekIfPaused(resumelabel, recoveryId);
                    }, 80);
                }
                return;
            }
            Api.cancelPlaybackStart(state);
            if (focusGuard) {
                focusGuard.setPlaying(false);
            }
            stopHeartbeat();
            if (!state.focusSuspended) {
                rememberResumePosition(state.lasttime);
            }
            closeSegment('pause');
            setReactionButtons(false);
        });

        player.on('ended', function() {
            Api.cancelPlaybackStart(state);
            if (focusGuard) {
                focusGuard.setPlaying(false);
            }
            state.ended = true;
            stopHeartbeat();
            if (!state.focusSuspended) {
                rememberResumePosition(state.lasttime);
            }
            closeSegment('ended').then(function() {
                if (!focusGuard || focusGuard.mayAnnounceEnd(getMaxWatchedFromIntervals(state.intervaljson))) {
                    Acknowledgement.confirmCoverage(config, state.intervaljson, true);
                    Ui.notifyVideoEnded();
                }
            });
            setReactionButtons(false); // Keep learner controls available while recording the ended state.
        });

        player.on('seeking', function(data) {
            if (focusGuard && !state.isProgrammaticSeek) {
                focusGuard.noteAction('seek');
            }
            var target = Tracker.normaliseTime(data && data.seconds);
            var pendingUserSeek = rememberVimeoUserSeek(target);
            if (pendingUserSeek && config.allowseekforward === false && target > pendingUserSeek.allowedLimit + 0.75) {
                blockForwardSeek(target, pendingUserSeek.allowedLimit, pendingUserSeek.wasPlaying);
            }
        });

        player.on('seeked', function(data) {
            var pendingUserSeek = getRecentVimeoUserSeek();
            // Ignore programmatic seeks (replay, resume): they must not trigger
            // the anti-skip block or close the current segment.
            if (consumeVimeoProgrammaticSeek(data.seconds)) { return; }
            if (state.seekblocked) { return; }
            if (isReplaySeekActive()) {
                Tracker.syncTime(state, data.seconds, state.playbackrate || 1);
                startSegment(data.seconds);
                startHeartbeat();
                startVimeoRuntimePolling();
                setReactionButtons(true);
                return;
            }
            var seekAllowedLimit = pendingUserSeek ? pendingUserSeek.allowedLimit : getAllowedForwardLimit();
            if (config.allowseekforward === false && data.seconds > Tracker.normaliseTime(state.lasttime) &&
                    data.seconds > seekAllowedLimit + 0.75 &&
                    blockForwardSeek(data.seconds, seekAllowedLimit,
                            pendingUserSeek ? pendingUserSeek.wasPlaying : undefined)) {
                return;
            }
            var seekConfig = Object.assign({}, config, {allowseekbackward: true});
            if (config.allowseekforward === false && data.seconds > Tracker.normaliseTime(state.lasttime) &&
                    data.seconds <= getAllowedForwardLimit() + 0.75) {
                seekConfig.allowseekforward = true;
            }
            var seek = Tracker.resolveSeek(
                pendingUserSeek ? {lasttime: pendingUserSeek.previous} : state,
                data.seconds,
                seekConfig,
                0
            );

            if (seek.blocked) {
                recoverBlockedSeek(
                    seek.fallbackTime,
                    resolveVimeoSeekWasPlaying(),
                    'Vimeo blocked seek resume',
                    seek.forward ? getBlockedSeekPlaybackRate(seek.fallbackTime, seek.oldTime) : undefined
                );
                return;
            }
            if (state.playing && seek.changed) {
                // Valid seek: close current segment, open new one.
                Progress.saveSeekSnapshot(state, seek.oldTime, saveSegment, Utils, PlayerCore, Log);
                if (startSegment(seek.newTime) === false) {
                    clearRecentVimeoUserSeek();
                    return;
                }
            } else {
                Tracker.syncTime(state, seek.newTime);
            }
            rememberResumePosition(seek.newTime);
            clearRecentVimeoUserSeek();
        });

        player.on('playbackratechange', function(data) {
            var rate = data && typeof data === 'object' ? data.playbackRate || data.playbackrate : data;
            enforcePlaybackRateValue(rate, 'Vimeo playback-rate change');
        });

        player.on('timeupdate', function(data) {
            if (focusGuard) {
                focusGuard.noteProgress(Tracker.normaliseTime(data.seconds));
            }
            if (state.playing) {
                markVimeoPlaybackObserved();
            }
            handleVimeoTime(Tracker.normaliseTime(data.seconds), data.playbackRate, data.duration);
        });

        window.addEventListener('pagehide', stopVimeoRuntimePolling, {once: true});
        window.addEventListener('beforeunload', stopVimeoRuntimePolling, {once: true});

        var root = PlayerCore.getPlayerShell(Log);
        if (!root) { return; }

        function handleReplayClick(e) {
            var btn = e.target.closest('.videolearningtool-replay');
            if (!btn || !player) { return false; }
            e.preventDefault();
            e.stopPropagation();
            var start = parseFloat(btn.dataset.time);
            if (!isFinite(start)) {
                start = parseFloat(btn.dataset.start) || 0;
            }
            var end   = parseFloat(btn.dataset.end)   || 0;
            replayVimeoFragment(start, end, 'Vimeo replay');
            return true;
        }

        // Replay buttons can live outside the player shell in the reactions table.
        root.addEventListener('click', handleReplayClick);
        var reactionsTable = document.getElementById('videolearningtool-my-reactions');
        if (reactionsTable) {
            reactionsTable.addEventListener('click', handleReplayClick);
        }
    }

    /**
     * Builds rewind and fast-forward overlay buttons for the Vimeo player.
     *
     * Visibility rules (AND logic):
     *  - Rewind:       rewindstep > 0  AND  allowseekbackward !== false
     *  - Fast-forward: fastforwardstep > 0  AND  allowseekforward !== false
     */
    function buildVimeoSkipButtons() {
        var showRewind = (config.rewindstep > 0) && (config.allowseekbackward !== false);
        var showFF     = (config.fastforwardstep > 0) && (config.allowseekforward !== false);
        if (!showRewind && !showFF) { return; }

        var container = document.getElementById('mod-videolearningtool-player');
        if (!container) { return; }
        var wrap = container.closest('.videolearningtool-player-wrap') || container.parentElement;

        var bar = document.createElement('div');
        bar.className = 'videolearningtool-skip-bar';

        if (showRewind) {
            var rwBtn = document.createElement('button');
            rwBtn.type = 'button';
            rwBtn.className = 'btn btn-sm btn-dark videolearningtool-skip-btn';
            var rwIcon = document.createElement('span');
            rwIcon.setAttribute('aria-hidden', 'true');
            rwIcon.textContent = '⏪ ';
            rwBtn.appendChild(rwIcon);
            rwBtn.appendChild(document.createTextNode(config.rewindstep + 's'));
            rwBtn.setAttribute('aria-label',
                (config.rewindlabel) + ' ' + config.rewindstep +
                ' ' + (config.secondslabel));
            rwBtn.addEventListener('click', function() {
                player.getCurrentTime().then(function(t) {
                    Adapter.seek(
                        Adapter.resolveSkipTarget(t, -config.rewindstep, state.duration),
                        function(target) {
                            return player.setCurrentTime(target);
                        },
                        Log,
                        'Vimeo rewind'
                    );
                });
            });
            bar.appendChild(rwBtn);
        }

        if (showFF) {
            var ffBtn = document.createElement('button');
            ffBtn.type = 'button';
            ffBtn.className = 'btn btn-sm btn-dark videolearningtool-skip-btn';
            ffBtn.appendChild(document.createTextNode(config.fastforwardstep + 's '));
            var ffIcon = document.createElement('span');
            ffIcon.setAttribute('aria-hidden', 'true');
            ffIcon.textContent = '⏩';
            ffBtn.appendChild(ffIcon);
            ffBtn.setAttribute('aria-label',
                (config.fastforwardlabel) + ' ' + config.fastforwardstep +
                ' ' + (config.secondslabel));
            ffBtn.addEventListener('click', function() {
                player.getCurrentTime().then(function(t) {
                    Adapter.seek(
                        Adapter.resolveSkipTarget(t, config.fastforwardstep, state.duration),
                        function(target) {
                            return player.setCurrentTime(target);
                        },
                        Log,
                        'Vimeo fast-forward'
                    );
                });
            });
            bar.appendChild(ffBtn);
        }

        if (wrap.parentNode) {
            wrap.parentNode.insertBefore(bar, wrap.nextSibling);
        } else {
            wrap.appendChild(bar);
        }
    }


    // ── Reaction buttons ──────────────────────────────────────────────────────

    /**
     * Enables or disables the reaction buttons based on playback state.
     * Uses only aria-disabled to keep inactive controls keyboard-focusable.
     * The click/keydown handlers block saving and announce why the action is unavailable.
     * By-design: reactions can only be saved while the video is playing.
     *
     * @param {boolean} playing  True = enable buttons; false = disable them.
     */
    function setReactionButtons(playing) {
        Reactions.setButtons(playing, config, reactionState, Ui);
    }


    function announceReactionUnavailable() {
        PlayerCore.announceReactionUnavailable(config, reactionState);
    }


    function installReactionHandler() {
        var root = PlayerCore.getPlayerShell(Log);
        if (!root) { return; }

        function appendReactionRow(eventid, reaction, videotime) {
            var tbody = document.getElementById('videolearningtool-my-reactions');
            if (!tbody) { return; }
            // Remove the 'no reactions yet' placeholder row when the first reaction is added.
            var placeholder = tbody.querySelector('.videolearningtool-no-reactions-placeholder');
            if (placeholder) { placeholder.parentNode.removeChild(placeholder); }
            var tr = document.createElement('tr');
            tr.setAttribute('data-eventid', eventid);
            // Timestamp cell, formatted as MM:SS for readability.
            var tdtime = document.createElement('td');
            tdtime.textContent = Utils.formatSeconds(videotime);
            tr.appendChild(tdtime);
            // Icon + label cell.
            var tdicon = document.createElement('td');
            var span = document.createElement('span');
            span.className = 'videolearningtool-report-icon';
            var iconDescriptor = {
                type: reaction.type || reaction.icontype || 'emoji',
                src: reaction.src || reaction.iconsrc || '',
                iconclass: reaction.iconclass || '',
                text: reaction.text || reaction.icontext || ''
            };
            Ui.appendIconSafe(span, iconDescriptor);
            if (reaction.label) {
                var labelspan = document.createElement('span');
                labelspan.className = 'videolearningtool-reaction-label';
                labelspan.textContent = reaction.label;
                span.appendChild(document.createTextNode(' '));
                span.appendChild(labelspan);
            }
            tdicon.appendChild(span);
            tr.appendChild(tdicon);
            // Description
            var tddesc = document.createElement('td');
            tddesc.textContent = reaction.description || '';
            tr.appendChild(tddesc);
            // Replay
            var tdreplay = document.createElement('td');
            var replaybtn = document.createElement('button');
            replaybtn.type = 'button';
            replaybtn.className = 'btn btn-secondary btn-sm videolearningtool-replay';
            replaybtn.textContent = config.replaylabel;
            replaybtn.setAttribute('aria-label',
                (config.replaylabel) + ' — ' + Utils.formatSeconds(videotime));
            replaybtn.dataset.start = Math.max(0, videotime - 30);
            replaybtn.dataset.end   = videotime + 30;
            replaybtn.dataset.time  = videotime;
            tdreplay.appendChild(replaybtn);
            tr.appendChild(tdreplay);
            // Delete
            var tddel = document.createElement('td');
            var delbtn = document.createElement('button');
            delbtn.type = 'button';
            delbtn.className = 'btn btn-link btn-sm videolearningtool-delete-reaction';
            delbtn.textContent = config.removelabel;
            delbtn.setAttribute('data-eventid', eventid);
            // Descriptive aria-label for screen readers: contextualises the action.
            delbtn.setAttribute('aria-label',
                (config.removelabel) + ' — ' + (reaction.label || '') + ' — ' + Utils.formatSeconds(videotime));
            tddel.appendChild(delbtn);
            tr.appendChild(tddel);
            tbody.appendChild(tr);
        }

        // A1 fix: keydown handler for Enter/Space on aria-disabled reaction buttons.
        // Browsers do not consistently fire 'click' for Enter/Space on buttons with
        // aria-disabled=true, so screen reader users got no feedback.
        if (state._reactionRootCleanup) {
            state._reactionRootCleanup();
        }
        var reactionKeydownHandler = function(e) {
            if (e.key !== 'Enter' && e.key !== ' ') { return; }
            var reactionbtn = e.target.closest('.videolearningtool-reaction-btn');
            if (reactionbtn && reactionbtn.getAttribute('aria-disabled') === 'true') {
                e.preventDefault();
                announceReactionUnavailable();
            }
        };

        var reactionClickHandler = function(e) {
            var reactionbtn = e.target.closest('.videolearningtool-reaction-btn');
            if (reactionbtn && reactionbtn.getAttribute('aria-disabled') === 'true') {
                e.preventDefault();
                e.stopPropagation();
                announceReactionUnavailable();
                return;
            }
            if (reactionbtn) {
                e.preventDefault();
                if (reactionbtn.getAttribute('aria-busy') === 'true' || state._reactionSavePending) {
                    return;
                }
                state._reactionSavePending = true;
                var currentTime = 0;
                reactionbtn.classList.add('videolearningtool-saving');
                reactionbtn.setAttribute('aria-busy', 'true');
                reactionbtn.disabled = true;
                saveCurrentProgress('reaction').then(function(progressResponse) {
                    return Promise.resolve(getInteractionVideoTime()).then(function(time) {
                        currentTime = resolveReactionTime(progressResponse, time);
                    });
                }).then(function() {
                    return Api.call('mod_videolearningtool_save_reaction', {
                        cmid:       config.cmid,
                        sessionid:  state.sessionid,
                        reactionid: Utils.safeInt(reactionbtn.getAttribute('data-reactionid'), 0),
                        videotime:  currentTime,
                        playbackrate: state.playbackrate || 1,
                    }, {timeout: 60000});
                }).then(function(response) {
                    state._reactionSavePending = false;
                    reactionbtn.classList.remove('videolearningtool-saving');
                    reactionbtn.removeAttribute('aria-busy');
                    reactionbtn.disabled = false;
                    if (response && response.reactioneventid) {
                        try {
                            appendReactionRow(response.reactioneventid, {
                                label: reactionbtn.getAttribute('data-reactionlabel') || '',
                                description: reactionbtn.getAttribute('data-reactiondesc') || '',
                                icontype: reactionbtn.getAttribute('data-reactionicontype') || 'emoji',
                                iconclass: reactionbtn.getAttribute('data-reactioniconclass') || '',
                                iconsrc: reactionbtn.getAttribute('data-reactioniconsrc') || '',
                                icontext: reactionbtn.getAttribute('data-reactionicontext') || '',
                            }, currentTime);
                        } catch (appendError) {
                            Debug.log('reactionrowappendfailed', {message: appendError && appendError.message});
                        }
                    }
                }).catch(function(err) {
                    state._reactionSavePending = false;
                    reactionbtn.classList.remove('videolearningtool-saving');
                    reactionbtn.removeAttribute('aria-busy');
                    reactionbtn.disabled = false;
                    PlayerCore.showErrorStatusMessage(err, config.reactionerrorlabel, config.dismisslabel);
                });
                return;
            }

            var deletebtn = e.target.closest('.videolearningtool-delete-reaction');
            if (deletebtn) {
                var eventid = Utils.safeInt(deletebtn.getAttribute('data-eventid'), 0);
                if (deletebtn.getAttribute('aria-busy') === 'true' || state._reactionDeletePending === eventid) {
                    return;
                }
                state._reactionDeletePending = eventid;
                deletebtn.setAttribute('aria-busy', 'true');
                deletebtn.disabled = true;
                var row   = deletebtn.closest('tr');
                var tbody = document.getElementById('videolearningtool-my-reactions');
                var rows  = tbody ? Array.from(tbody.querySelectorAll('tr[data-eventid]')) : [];
                var idx   = rows.indexOf(row);
                Api.call('mod_videolearningtool_delete_reaction', {
                    cmid: config.cmid,
                    reactioneventid: eventid,
                }).then(updateProgress).then(function(response) {
                    state._reactionDeletePending = null;
                    deletebtn.removeAttribute('aria-busy');
                    deletebtn.disabled = false;
                    if (response && response.deleted) {
                        if (row) { row.remove(); }
                        var remaining = tbody
                            ? Array.from(tbody.querySelectorAll('tr[data-eventid]'))
                            : [];
                        if (remaining.length > 0) {
                            var target = remaining[Math.min(idx, remaining.length - 1)];
                            var focusBtn = target.querySelector('button');
                            if (focusBtn) { focusBtn.focus(); }
                        } else if (tbody) {
                            tbody.setAttribute('tabindex', '-1');
                            tbody.focus();
                            tbody.removeAttribute('tabindex');
                        }
                    }
                }).catch(function(err) {
                    state._reactionDeletePending = null;
                    deletebtn.removeAttribute('aria-busy');
                    deletebtn.disabled = false;
                    PlayerCore.showErrorStatusMessage(err, config.reactionerrorlabel, config.dismisslabel);
                });
            }
        };
        root.addEventListener('keydown', reactionKeydownHandler);
        root.addEventListener('click', reactionClickHandler);
        var cleanupReactionRootHandlers = function() {
            root.removeEventListener('keydown', reactionKeydownHandler);
            root.removeEventListener('click', reactionClickHandler);
            window.removeEventListener('pagehide', cleanupReactionRootHandlers);
            window.removeEventListener('beforeunload', cleanupReactionRootHandlers);
            if (state._reactionRootCleanup === cleanupReactionRootHandlers) {
                state._reactionRootCleanup = null;
            }
        };
        state._reactionRootCleanup = cleanupReactionRootHandlers;
        window.addEventListener('pagehide', cleanupReactionRootHandlers, {once: true});
        window.addEventListener('beforeunload', cleanupReactionRootHandlers, {once: true});
    }






    /** Returns the current video timestamp for the Vimeo player, using lasttime as sync fallback. */
    function getCurrentVideoTime() {
        var seek = getRecentVimeoUserSeek();
        if (seek) {
            return seek.previous;
        }
        if (player && typeof player.getCurrentTime === 'function') {
            return player.getCurrentTime().then(function(seconds) {
                return Tracker.normaliseTime(seconds);
            }).catch(function(error) {
                Log.debug(error);
                return Tracker.normaliseTime(state.lasttime);
            });
        }
        return Tracker.normaliseTime(state.lasttime);
    }

    /**
     * Return the trusted pre-rollback timestamp while a blocked seek is settling.
     *
     * @returns {number|Promise<number>} Safe timestamp for learner interactions.
     */
    function getInteractionVideoTime() {
        if (state.seekblocked || state._vimeoBlockedSeekInProgress || state._vimeoBlockedSeekResume) {
            return Tracker.normaliseTime(state.lasttime);
        }
        var previous = Tracker.normaliseTime(state.lasttime);
        var frontier = getAllowedForwardLimit();
        return Promise.resolve(readVimeoValue('getCurrentTime', previous)).then(function(value) {
            var time = Tracker.normaliseTime(value);
            if (config.allowseekforward === false && time > Math.max(previous, frontier) + Math.max(2, 1 + (Number(state.playbackrate) || 1))) {
                return previous;
            }
            return time;
        });
    }


    /** Initialise privacy-safe integrity indicators and optional focus controls. */
    function initialiseFocusGuard() {
        focusGuard = FocusGuard.create({
            config: config,
            state: state,
            getCurrentTime: getCurrentVideoTime,
            saveSegment: saveSegment,
            rewind: function(target) {
                markVimeoProgrammaticSeek(target);
                rememberResumePosition(target);
                return player.setCurrentTime(target);
            },
            pause: function() {
                return player && player.pause ? player.pause() : null;
            },
            showMessage: function(message) {
                PlayerCore.showStatusMessage(message, false, config.dismisslabel, config.statusinfotimeoutms);
            }
        });
    }

    /**
     * Toggle the notes panel through the shared helper.
     */
    function installNotesToggle() {
        PlayerCore.installNotesToggle(config, Utils, 'Vimeo notes panel state');
    }

    /**
     * Feature 11: student personal notes.
     * Handle saving and deleting timestamped text notes.
     * The "Save" button is active only during playback (aria-disabled).
     */
    function installNoteHandler() {
        PlayerCore.installNoteHandler({
            Api: Api,
            Log: Log,
            Utils: Utils,
            config: config,
            state: state,
            getCurrentVideoTime: getInteractionVideoTime,
            saveCurrentProgress: saveCurrentProgress
        });
    }

    /**
     * Install private bookmark handling for the Vimeo player.
     */
    function installBookmarkHandler() {
        PlayerCore.installBookmarkHandler({
            Api: Api,
            Log: Log,
            Utils: Utils,
            config: config,
            state: state,
            getCurrentVideoTime: getInteractionVideoTime,
            saveCurrentProgress: saveCurrentProgress
        });
    }

    /**
     * Navigate from transcript or chapter controls while respecting seek policy.
     *
     * @param {number} target Target timestamp.
     * @returns {Promise<boolean>} Whether navigation was accepted.
     */
    function navigateTimedText(target) {
        if (!player || typeof player.setCurrentTime !== 'function') {
            return Promise.resolve(false);
        }
        var destination = Tracker.normaliseTime(target);
        return Promise.resolve(getCurrentVideoTime()).then(function(currentTime) {
            var current = Tracker.normaliseTime(currentTime);
            if (destination > current + 0.5 && config.allowseekforward === false &&
                    destination > getAllowedForwardLimit() + 0.75) {
                return false;
            }
            if (destination < current - 0.5 && config.allowseekbackward === false) {
                return false;
            }
            if (state.playing) {
                closeSegment('seek');
            }
            Tracker.markProgrammaticSeek(state);
            return player.setCurrentTime(destination).then(function(actualTime) {
                Tracker.syncTime(state, actualTime);
                updateLiveIntervalBar(actualTime);
                return true;
            }).catch(function(error) {
                Debug.log('timedtextseekfailed', {message: error});
                Tracker.consumeProgrammaticSeek(state, current);
                return false;
            });
        });
    }

    /**
     * Feature 12: Gestione overlay poster pre-play.
     * Removes the overlay on the first PLAYING event or overlay play button click.
     */
    function installPosterHandler() {
        var overlay = document.getElementById('videolearningtool-poster-overlay');
        if (!overlay) { return; } // Nessun poster caricato.

        function removePoster() {
            PlayerCore.removePoster(overlay);
        }

        var playBtn = document.getElementById('videolearningtool-poster-play-btn');
        var posterClickHandler = function() {
            removePoster();
            // Start playback with the Vimeo SDK API (not player.playVideo, which is YouTube).
            if (player && player.play) {
                var posterPlay = Adapter.play(function() {
                    return player.play();
                }, Log, 'Vimeo poster play');
                if (posterPlay && typeof posterPlay.catch === 'function') {
                    posterPlay.catch(function(err) {
                        Debug.log('playrequestfailed', {message: err});
                    });
                }
            }
        };
        if (playBtn) {
            playBtn.addEventListener('click', posterClickHandler);
        }

        // Remove the poster on the first Vimeo play event.
        state._posterRemoved = false;
        state._posterPlayListener = function(e) {
            PlayerCore.onFirstPlay(e, state, removePoster);
        };
        document.addEventListener('videolearningtool:playstate', state._posterPlayListener);

        state._posterCleanup = function() {
            if (playBtn) {
                playBtn.removeEventListener('click', posterClickHandler);
            }
            if (state._posterPlayListener) {
                document.removeEventListener('videolearningtool:playstate', state._posterPlayListener);
                state._posterPlayListener = null;
            }
            window.removeEventListener('pagehide', state._posterCleanup);
            window.removeEventListener('beforeunload', state._posterCleanup);
            state._posterCleanup = null;
        };
        window.addEventListener('pagehide', state._posterCleanup, {once: true});
        window.addEventListener('beforeunload', state._posterCleanup, {once: true});
    }
    // ── Public API ────────────────────────────────────────────────────────

    return {
        init: function(initConfig) {
            config             = resolveConfig(initConfig);
            state.intervaljson = config.intervaljson || '[]';
            state.configuredduration = Math.max(0, Number(config.duration) || 0);
            state.duration = state.configuredduration || state.duration;
            PlayerCore.configureStatus(config);
            PlayerCore.showForwardSeekPolicyNotice(config);
            // Reaction timing caps match settings.php limits and are centralised in core/reactions.
            var interval = parseInt(config.reactionannouncementinterval, 10);
            reactionState.unavailableInterval = interval === 0 ? Number.MAX_SAFE_INTEGER :
                Math.max(Reactions.MIN_UNAVAILABLE_ANNOUNCE_INTERVAL,
                    Math.min(Reactions.MAX_UNAVAILABLE_ANNOUNCE_INTERVAL,
                        interval || Reactions.DEFAULT_UNAVAILABLE_ANNOUNCE_INTERVAL));
            var debounce = parseInt(config.reactionreadydebouncems, 10);
            reactionState.debounceMs = debounce === 0 ? Reactions.MIN_READY_DEBOUNCE_MS :
                Math.max(Reactions.MIN_READY_DEBOUNCE_MS,
                    Math.min(Reactions.MAX_READY_DEBOUNCE_MS, debounce || Reactions.DEFAULT_READY_DEBOUNCE_MS));
            HEARTBEAT_INTERVAL = Tracker.normaliseHeartbeatInterval(config, 30);
            state.sessionid    = uuid();
            initialiseFocusGuard();
            if (Api.attachSegmentDelivery) {
                Api.attachSegmentDelivery(config, state, {
                    playing: () => player ? player.getPaused().then(paused => !paused) : false,
                    pause: () => player && player.pause(),
                    play: () => player.play(),
                    seek: t => player.setCurrentTime(t),
                    close: () => closeSegment('pause'),
                    notice: (kind, detail) => PlayerCore.showDeliveryNotice(config, kind, detail),
                    confirm: function(response) {
                        updateProgress(response);
                        Acknowledgement.confirmCoverage(config, response.intervaljson, false);
                    },
                    rejected: function(entry, response, held) {
                        var start = Number(entry.args.videotimestart || entry.args.videotime || 0);
                        var end = Number(entry.args.videotimeend || start);
                        PlayerCore.showDeliveryNotice(config, 'rejected', start.toFixed(1) + ' – ' + end.toFixed(1) + ' s');
                        if (held && entry.args.sessionid === state.sessionid && entry.args.endreason === 'heartbeat') {
                            focusGuard.pauseAfterRejectedHeartbeat(start, response).catch(Log.debug);
                        }
                    }
                });
            }
            if (config.intervaljson && config.duration) {
                state.duration = Number(config.duration) || state.duration;
                PlayerCore.updateIntervalBar(config.intervaljson, config.duration || state.duration, Log);
            }
            installGlobalListeners();
            installReactionHandler();
            installNoteHandler();
            installNotesToggle();
            installBookmarkHandler();
            installPosterHandler();
            Forum.install({
                buttonId: config.forumpostbuttonid,
                statusId: config.forumpoststatusid,
                composerUrl: config.forumposturl,
                sessionId: state.sessionid,
                getCurrentTime: getInteractionVideoTime,
                saveCurrentProgress: config.trackingenabled ? saveCurrentProgress : null,
                getDuration: function() {
                    return state.duration || Number(config.duration) || 0;
                },
                errorLabel: config.forumposterrorlabel
            });
            loadVimeoSDK().then(buildPlayer).catch(showVimeoSdkError);
            state._timedTextController = TimedText.create({
                config: config,
                getCurrentTime: getCurrentVideoTime,
                navigate: navigateTimedText
            });
        }
    };
});
