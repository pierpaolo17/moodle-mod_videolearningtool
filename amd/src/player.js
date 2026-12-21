/* global YT */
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

    var player = null;
    var config = null;
    var reactionState = Reactions.createState();
    var focusGuard = null;
    // HEARTBEAT_INTERVAL is initialised in init() from the value configured
    // by the administrator in Site administration > Plugins > Activity modules > Video track.
    var HEARTBEAT_INTERVAL = 30; // Fallback value, overridden by config.heartbeatinterval
    var state = State.create();
    state.ajaxRequestScope = Api.createRequestScope();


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

    function loadApi(callback) {
        if (window.YT && window.YT.Player) {
            callback();
            return;
        }
        var previous = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = function() {
            if (typeof previous === 'function') {
                previous();
            }
            callback();
        };
        var tag = document.createElement('script');
        tag.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(tag);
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

    /**
     * Draw the coloured canvas bar representing watched intervals.
     * Green = watched, light grey = not watched.
     *
     * @param {string} intervaljson  JSON array di [start,end] pairs.
     * @param {number} duration Total video duration in seconds.
     */
    function updateIntervalBar(intervaljson, duration) {
        PlayerCore.updateIntervalBar(intervaljson, duration, Log);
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

    function isForwardTargetAlreadyWatched(target, tolerance) {
        var allowed = getAllowedForwardLimit();
        return Tracker.normaliseTime(target) <= allowed + (typeof tolerance === 'number' ? tolerance : 0.75);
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


    function rememberResumePosition(position) {
        PlayerCore.rememberResumePosition(config, Tracker.normaliseTime(position));
    }

    function resolveResumePosition() {
        return PlayerCore.resolveResumePosition(config, getMaxWatchedFromIntervals(state.intervaljson || config.intervaljson));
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

    function getBlockedSeekPlaybackRate(fallback, previousTime) {
        var previous = typeof previousTime === 'number' ? previousTime : state.lasttime;
        var limit = Tracker.normaliseTime(fallback);
        if (Tracker.normaliseTime(previous) < limit - 0.75) {
            return 1;
        }
        return getPlaybackRatePenalty();
    }

    function blockForwardSeek(target, fallbackTime, previousTime) {
        var allowed = getAllowedForwardLimit();
        var previous = typeof previousTime === 'number' ? previousTime : Tracker.normaliseTime(state.lasttime);
        var fallback = typeof fallbackTime === 'number' ? fallbackTime : previous;
        var wasPlaying = !!state.playing;
        var recoveryRate;
        fallback = Math.max(0, Tracker.normaliseTime(Math.max(fallback, allowed)));
        if (target <= fallback + 0.75 || isForwardTargetAlreadyWatched(target, 0.75)) {
            return false;
        }
        if (focusGuard) {
            focusGuard.noteAction('forwardseek');
            focusGuard.record('forwardseek');
        }
        if (wasPlaying) {
            // Persist only what actually played before the forbidden jump. The
            // rollback destination may be farther ahead because it was watched
            // in an older session, but that gap must not consume fresh credit.
            Tracker.saveOpenSegmentSnapshot(state, previous, saveSegment, 'seek').catch(Log.debug);
        }
        recoveryRate = getBlockedSeekPlaybackRate(fallback, previous);
        applyBlockedSeekPenalty('YouTube blocked forward seek playback rate', recoveryRate);
        retryBlockedSeekPenalty('YouTube blocked forward seek playback rate', recoveryRate);
        PlayerCore.showBlockedForwardSeekNotice(config, recoveryRate);
        Tracker.blockSeek(state, 1000);
        Adapter.seek(fallback, function(safeTarget) {
            player.seekTo(safeTarget, true);
            resetForwardSeekRecovery(safeTarget);
            if (wasPlaying) {
                Tracker.openSegment(state, safeTarget, Math.floor(Date.now() / 1000), recoveryRate);
            }
        }, Log, 'YouTube blocked forward seek');
        return true;
    }

    function saveSegment(start, end, reason, wallclockstart) {
        var interactionSave = ['reaction', 'note', 'bookmark', 'interaction'].indexOf(reason) !== -1;
        return Api.saveSegment(config, state, start, end, reason, {
            swallowFailures: !interactionSave,
            errorMessage: 'youtube-player-event',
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
        return Adapter.hasCapability(player, 'youtube', capability, methods);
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

    function closeCurrentSegment(reason) {
        return Tracker.closeAndSaveSegment(state, getTrackedVideoTime, saveSegment, reason, hasPlayer(null, 'currentTime'))
            .catch(Log.debug);
    }



    function getConfiguredMaxPlaybackRate() {
        var configured = Number(config && config.maxplaybackrate ? config.maxplaybackrate : 0) / 100;
        if (isFinite(configured) && configured > 0) {
            return configured;
        }
        // Some courses disable speed changes without setting an explicit maximum.
        // Treat that as a 1x ceiling so native YouTube controls cannot bypass
        // the teacher's intent.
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

    function writePlaybackRate(rate, label) {
        var safeRate = Number(rate);
        if (!isFinite(safeRate) || safeRate <= 0) {
            safeRate = getPlaybackRatePenalty();
        }
        if (player && typeof player.setPlaybackRate === 'function') {
            try {
                player.setPlaybackRate(safeRate);
            } catch (error) {
                Log.debug((label || 'YouTube playback rate limit') + ': ' + error);
            }
        }
        state.playbackrate = safeRate;
        return Adapter.setPlaybackRate(safeRate, function(adapterRate) {
            if (player && typeof player.setPlaybackRate === 'function') {
                return player.setPlaybackRate(adapterRate);
            }
            return null;
        }, state, Log, label || 'YouTube playback rate limit');
    }

    function applyBlockedSeekPenalty(label, rate) {
        return writePlaybackRate(rate || getPlaybackRatePenalty(), label || 'YouTube blocked seek playback rate');
    }

    function retryBlockedSeekPenalty(label, rate) {
        [0, 150, 400, 900, 1600, 3000].forEach(function(delay) {
            window.setTimeout(function() {
                if (player && typeof player.getPlaybackRate === 'function' &&
                        Math.abs(Number(player.getPlaybackRate()) - (rate || getPlaybackRatePenalty())) > 0.01) {
                    applyBlockedSeekPenalty((label || 'YouTube blocked seek playback rate') + ' retry', rate);
                }
            }, delay);
        });
    }

    function enforceMaxPlaybackRate(label) {
        var maxRate;
        var currentRate;
        var resetRate;
        if (!player || typeof player.getPlaybackRate !== 'function' || typeof player.setPlaybackRate !== 'function') {
            return state.playbackrate || 1;
        }
        maxRate = getConfiguredMaxPlaybackRate();
        currentRate = Adapter.getPlaybackRate(state, function() {
            return player.getPlaybackRate();
        }, Log, label || 'YouTube playback rate');
        if (maxRate > 0 && currentRate > maxRate) {
            if (focusGuard) {
                focusGuard.record('ratechange');
            }
            resetRate = getPlaybackRatePenalty();
            writePlaybackRate(resetRate, label || 'YouTube playback rate limit');
            [50, 150, 300, 600, 1000].forEach(function(delay) {
                window.setTimeout(function() {
                    if (player && typeof player.getPlaybackRate === 'function' && player.getPlaybackRate() > maxRate) {
                        writePlaybackRate(resetRate, (label || 'YouTube playback rate limit') + ' retry');
                    }
                }, delay);
            });
            return resetRate;
        }
        state.playbackrate = currentRate;
        return currentRate;
    }

    function installPlaybackRateGuard() {
        if (state._playbackRateGuard || getConfiguredMaxPlaybackRate() <= 0) {
            return;
        }
        state._playbackRateGuard = window.setInterval(function() {
            if (player && typeof player.getPlaybackRate === 'function' && typeof player.setPlaybackRate === 'function') {
                enforceMaxPlaybackRate('YouTube playback-rate guard');
            }
        }, 100);
    }

    function cleanupPlaybackRateGuard() {
        if (state._playbackRateGuard) {
            window.clearInterval(state._playbackRateGuard);
            state._playbackRateGuard = null;
        }
    }

    function startCurrentSegment() {
        var currentTime = player.getCurrentTime();
        var wallclock = Math.floor(Date.now() / 1000);
        // Feature 6: apply the maximum speed limit when configured.
        var currentRate = enforceMaxPlaybackRate('YouTube segment start playback rate');
        Tracker.openSegment(state, currentTime, wallclock, currentRate);
        state.lastSeekPollAt = Date.now();
        markAllowedForwardTime(currentTime);
        updateLiveIntervalBar(currentTime);
        setReactionButtons(true);
        // Restart polling if it was suspended (hidden tab becomes visible again).
        if (!state.heartbeatid) {
            state.heartbeatid = Tracker.startPolling(state, function() {
                if (player && !document.hidden) {
                    handleSeekByPolling();
                    Tracker.runHeartbeat({
                        state: state,
                        heartbeatInterval: HEARTBEAT_INTERVAL,
                        getCurrentTime: function() { return state.lasttime; },
                        saveSegment: saveSegment,
                        onRejected: function(start, response) {
                            var paused = focusGuard.pauseAfterRejectedHeartbeat(start, response);
                            updateProgress(response);
                            return paused;
                        },
                        hasPlayer: function() { return hasPlayer(['getCurrentTime']); },
                        shouldSkip: function() { return state.seekblocked || state.isSeeking || state.isProgrammaticSeek; },
                        log: Log
                    });
                }
            }, HEARTBEAT_INTERVAL);
        }
    }

    function setReactionButtons(playing) {
        Reactions.setButtons(playing, config, reactionState, Ui);
    }


    function announceReactionUnavailable() {
        PlayerCore.announceReactionUnavailable(config, reactionState);
    }

    function seekProgrammatically(target, label) {
        if (!hasPlayer(['seekTo'])) {
            return false;
        }
        var destination = Tracker.normaliseTime(target);
        var previous = Tracker.normaliseTime(player.getCurrentTime());
        var wasPlaying = !!state.playing;
        if (wasPlaying && !state.isProgrammaticSeek) {
            Progress.saveSeekSnapshot(state, previous, saveSegment, Utils, PlayerCore, Log);
        }
        Tracker.markProgrammaticSeek(state);
        Adapter.seek(destination, function(safeTarget) {
            player.seekTo(safeTarget, true);
            Tracker.syncTime(state, safeTarget);
            if (wasPlaying) {
                Tracker.openSegment(state, safeTarget, Math.floor(Date.now() / 1000), state.playbackrate);
            }
        }, Log, label || 'YouTube programmatic seek');
        return true;
    }

    function replayFragment(start, end, autoplay) {
        if (!hasPlayer(['seekTo'])) {
            return;
        }
        state.currentReplayEnd = typeof end === 'number' ? end : null;
        seekProgrammatically(start || 0, 'YouTube replay seek');
        if (autoplay !== false) {
            Adapter.play(function() {
                return player.playVideo();
            }, Log, 'YouTube replay play');
        }
    }

    function handleSeekByPolling() {
        if (focusGuard) {
            focusGuard.checkStrictFocus();
        }
        if (state.focusSuspended) {
            return;
        }
        if (!hasPlayer(['getCurrentTime'])) {
            return;
        }
        var polledTime = player.getCurrentTime();
        if (Tracker.consumeProgrammaticSeek(state, polledTime)) {
            rememberResumePosition(polledTime);
            markAllowedForwardTime(polledTime);
            updateLiveIntervalBar(polledTime);
            return;
        }
        // If a seek was just blocked, ignore polling while the provider
        // completes the bounce back to the allowed fallback time. Do not sync
        // lasttime here: the current provider time may still be the forbidden
        // target for one or more polling cycles.
        if (state.seekblocked) {
            return;
        }
        var current = Tracker.normaliseTime(polledTime);
        if (focusGuard) {
            focusGuard.noteProgress(current);
        }
        var previous = Tracker.normaliseTime(state.lasttime);
        var delta = current - previous;
        var now = Date.now();
        var elapsed = state.lastSeekPollAt ? Math.max(0, (now - state.lastSeekPollAt) / 1000) : 0;
        state.lastSeekPollAt = now;
        if (Math.abs(delta) < 0.2) {
            state.lasttime = current;
            updateLiveIntervalBar(current);
            Acknowledgement.observe(config, state, current, saveSegment);
            return;
        }
        var rate = enforceMaxPlaybackRate('YouTube seek polling playback rate');
        var expectedDelta = state.playing && elapsed > 0 ? elapsed * Math.max(rate || 1, 1) : 0;
        var threshold = state.playing ? Math.max(1.5, expectedDelta + 1.0) : 0.5;
        var allowedLimit = getAllowedForwardLimit();
        var looksLikePlayback = current > previous && current <= previous + threshold &&
                (isNormalForwardPlayback(current, rate) || isForwardSeekRecoveryPlayback(current, previous, threshold, now));
        if (config.allowseekforward === false && current > allowedLimit + 0.75 && !looksLikePlayback &&
                blockForwardSeek(current, allowedLimit)) {
            return;
        }
        if (config.allowseekforward === false && current > allowedLimit + 0.75 && looksLikePlayback) {
            Tracker.syncTime(state, current);
            rememberResumePosition(current);
            markAllowedForwardTime(current);
            updateLiveIntervalBar(current);
            Acknowledgement.observe(config, state, current, saveSegment);
            return;
        }
        if (Math.abs(delta) > threshold) {
            if (config.allowseekforward === false && current > previous && !isForwardTargetAlreadyWatched(current, 0.75) &&
                    blockForwardSeek(current, allowedLimit, previous)) {
                return;
            }
            var seekconfig = config;
            if (config.allowseekforward === false && current > previous && isForwardTargetAlreadyWatched(current, 0.75)) {
                seekconfig = Object.assign({}, config, {allowseekforward: true});
            }
            if (focusGuard) {
                focusGuard.noteAction('seek');
            }
            var seek = Tracker.resolveSeek(state, current, seekconfig, 0);
            var oldtime = seek.oldTime;
            if (seek.blocked && seek.forward) {
                var recoveryRate = getBlockedSeekPlaybackRate(oldtime, previous);
                var wasPlayingBeforeBlock = !!state.playing;
                if (wasPlayingBeforeBlock) {
                    Tracker.saveOpenSegmentSnapshot(state, oldtime, saveSegment, 'seek').catch(Log.debug);
                    // Rotate the in-memory segment at the trusted old position so
                    // the snapshot is not submitted again on the next pause or interaction.
                    Tracker.openSegment(state, oldtime, Math.floor(Date.now() / 1000), recoveryRate);
                }
                applyBlockedSeekPenalty('YouTube blocked forward seek playback rate', recoveryRate);
                retryBlockedSeekPenalty('YouTube blocked forward seek playback rate', recoveryRate);
                Tracker.blockSeek(state, 1000);
                Adapter.seek(oldtime, function(target) {
                    player.seekTo(target, true);
                    Tracker.syncTime(state, target);
                }, Log, 'YouTube blocked forward seek');
                return;
            }
            if (seek.blocked && seek.backward) {
                Tracker.blockSeek(state, 1000);
                Adapter.seek(oldtime, function(target) {
                    player.seekTo(target, true);
                    Tracker.syncTime(state, target);
                }, Log, 'YouTube blocked backward seek');
                return;
            }
            if (state.playing) {
                // Match Vimeo's proven seek contract: persist only up to the
                // pre-seek position and never credit the skipped interval.
                Progress.saveSeekSnapshot(state, seek.oldTime, saveSegment, Utils, PlayerCore, Log);
                Tracker.openSegment(state, seek.newTime, Math.floor(Date.now() / 1000), state.playbackrate);
            }
        }
        Tracker.syncTime(state, current);
        rememberResumePosition(current);
        if (current >= previous && (!config || config.allowseekforward !== false || current <= getAllowedForwardLimit() + 0.75)) {
            markAllowedForwardTime(current);
        }
        updateLiveIntervalBar(current);
        Acknowledgement.observe(config, state, current, saveSegment);
        if (Tracker.shouldStopReplay(state, current)) {
            Adapter.pause(function() {
                return player.pauseVideo();
            }, Log, 'YouTube replay pause');
        }


    }

    function onPlayerStateChange(event) {
        state.duration = Adapter.getDuration(state, function() {
            return player.getDuration ? player.getDuration() : state.duration;
        }, Log, 'YouTube');
        if (event.data === YT.PlayerState.PLAYING) {
            if (focusGuard && !focusGuard.setPlaying(true)) {
                return;
            }
            enforceMaxPlaybackRate('YouTube state-change playback rate');
            // Do not treat the first PLAYING notification as a learner seek.
            // Some providers fire it only after a few seconds of normal playback;
            // blocking here caused the opening seconds to be replayed.
            if (!state.playing) {
                Api.beginPlayback(config, state, player.getCurrentTime(), {
                    swallowFailures: true,
                    errorMessage: 'youtube-playback-start'
                }).then(function(response) {
                    if (!response || !player || player.getPlayerState() !== YT.PlayerState.PLAYING || state.playing) {
                        return;
                    }
                    startCurrentSegment();
                }).catch(Log.debug);
            }
        } else if (event.data === YT.PlayerState.PAUSED) {
            Api.cancelPlaybackStart(state);
            if (focusGuard) {
                focusGuard.setPlaying(false);
            }
            setReactionButtons(false); // Keep reactions available while recording the paused state.
            if (!state.focusSuspended) {
                rememberResumePosition(player && player.getCurrentTime ? player.getCurrentTime() : state.lasttime);
            }
            closeCurrentSegment('pause');
        } else if (event.data === YT.PlayerState.ENDED) {
            Api.cancelPlaybackStart(state);
            if (focusGuard) {
                focusGuard.setPlaying(false);
            }
            if (!state.focusSuspended) {
                rememberResumePosition(player && player.getCurrentTime ? player.getCurrentTime() : state.lasttime);
            }
            state.ended = true;
            setReactionButtons(false); // Keep reactions available while recording the ended state.
            closeCurrentSegment('ended').then(function() {
                if (!focusGuard || focusGuard.mayAnnounceEnd(getMaxWatchedFromIntervals(state.intervaljson))) {
                    Acknowledgement.confirmCoverage(config, state.intervaljson, true);
                    Ui.notifyVideoEnded();
                }
            });
        }
    }

    /**
     * Shows a temporary banner informing the student about automatic resume.
     * @param {number} seconds Resume position in seconds.
     */
    function showResumeNotice(seconds) {
        PlayerCore.showResumeNotice(seconds, config, Utils);
    }

    /**
     * Install lifecycle listeners used for tracking, visibility changes and unload beacons.
     */
    function installGlobalListeners() {
        Tracker.installLifecycleHandlers({
            state: state,
            closeSegment: closeCurrentSegment,
            onVisible: function() {
                if (!player || player.getPlayerState() !== YT.PlayerState.PLAYING || state.playing) {
                    return null;
                }
                var frontier = getAllowedForwardLimit();
                if (config.allowseekforward === false && player.getCurrentTime() > frontier + 0.75) {
                    // Background playback is unwatched; return to saved progress without a seek penalty.
                    player.pauseVideo();
                    Tracker.markProgrammaticSeek(state);
                    player.seekTo(frontier, true);
                    return null;
                }
                return Api.beginPlayback(config, state, player.getCurrentTime()).then(function(response) {
                    if (response && !document.hidden && player.getPlayerState() === YT.PlayerState.PLAYING && !state.playing) {
                        startCurrentSegment();
                    }
                });
            },
            onHidden: function() {
                setReactionButtons(false);
            },
            hasPlayer: function() { return hasPlayer(['getCurrentTime']); },
            sendBeacon: function() {
                return Tracker.sendUnloadBeacon({
                    state: state,
                    hasPlayer: function() { return hasPlayer(['getCurrentTime']); },
                    getCurrentTime: getTrackedVideoTime,
                    sendSegment: function(start, end) {
                        return PlayerCore.sendBeaconSegment(config, state, start, end, Utils, Log);
                    }
                });
            }
        });
        var root = PlayerCore.getPlayerShell(Log);
        if (!root) { return; }
        // A1 fix: keydown handler for Enter/Space on aria-disabled reaction buttons.
        // Browsers do not consistently fire 'click' for Enter/Space on buttons with
        // aria-disabled=true, so screen reader users got no feedback when pressing
        // these keys. The handler mirrors the click guard and calls the same
        // announceReactionUnavailable() function.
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
                // Immediate visual feedback: disable the button while the AJAX save is running.
                reactionbtn.classList.add('videolearningtool-saving');
                reactionbtn.setAttribute('aria-busy', 'true');
                reactionbtn.disabled = true;
                saveCurrentProgress('reaction').then(function(progressResponse) {
                    return Promise.resolve(getInteractionVideoTime()).then(function(time) {
                        currentTime = resolveReactionTime(progressResponse, time);
                    });
                }).then(function() {
                    return Api.call('mod_videolearningtool_save_reaction', {
                        cmid: config.cmid,
                        sessionid: state.sessionid,
                        reactionid: Utils.safeInt(reactionbtn.getAttribute('data-reactionid'), 0),
                        videotime: currentTime,
                        playbackrate: Adapter.getPlaybackRate(state, function() {
                            return player.getPlaybackRate ? player.getPlaybackRate() : state.playbackrate;
                        }, Log, 'YouTube reaction')
                    }, {timeout: 60000});
                }).then(updateProgress).then(function(response) {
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
                                icontext: reactionbtn.getAttribute('data-reactionicontext') || ''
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
                    // Use the server message when available (for example, playback is required).
                    PlayerCore.showErrorStatusMessage(err, config.reactionerrorlabel, config.dismisslabel);
                });
                return;
            }
            var replaybtn = e.target.closest('.videolearningtool-replay');
            if (replaybtn && player) {
                var replayTarget = parseFloat(replaybtn.getAttribute('data-time'));
                if (!isFinite(replayTarget)) {
                    replayTarget = parseFloat(replaybtn.getAttribute('data-start'));
                }
                e.preventDefault();
                replayFragment(
                    replayTarget,
                    parseFloat(replaybtn.getAttribute('data-end')),
                    true
                );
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
                var row = deletebtn.closest('tr');
                // Move focus before removing the row so it is not lost.
                var tbody = document.getElementById('videolearningtool-my-reactions');
                var rows  = tbody ? Array.from(tbody.querySelectorAll('tr[data-eventid]')) : [];
                var idx   = rows.indexOf(row);
                Api.call('mod_videolearningtool_delete_reaction', {
                    cmid: config.cmid,
                    reactioneventid: eventid
                }).then(updateProgress).then(function(response) {
                    state._reactionDeletePending = null;
                    deletebtn.removeAttribute('aria-busy');
                    deletebtn.disabled = false;
                    if (response && response.deleted) {
                        var delrow = deletebtn.closest('tr');
                        if (delrow) { delrow.remove(); }
                        // WCAG 2.4.3: restore focus after removing the row.
                        var remaining = tbody
                            ? Array.from(tbody.querySelectorAll('tr[data-eventid]'))
                            : [];
                        if (remaining.length > 0) {
                            var target = remaining[Math.min(idx, remaining.length - 1)];
                            var focusBtn = target.querySelector('button');
                            if (focusBtn) { focusBtn.focus(); }
                        } else {
                            // No rows left: move focus to the section.
                            var heading = root.querySelector('[id*="videolearningtool-my-reactions"]');
                            if (heading) {
                                heading.setAttribute('tabindex', '-1');
                                heading.focus();
                            }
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
            cleanupPlaybackRateGuard();
        };
        state._reactionRootCleanup = cleanupReactionRootHandlers;
        window.addEventListener('pagehide', cleanupReactionRootHandlers, {once: true});
        window.addEventListener('beforeunload', cleanupReactionRootHandlers, {once: true});
    }





    function appendReactionRow(eventid, reaction, videotime) {
        var tbody = document.getElementById('videolearningtool-my-reactions');
        if (!tbody) {
            return;
        }
        // Remove the 'no reactions yet' placeholder row when the first reaction is added.
        var placeholder = tbody.querySelector('.videolearningtool-no-reactions-placeholder');
        if (placeholder) { placeholder.parentNode.removeChild(placeholder); }
        var start = Math.max(0, videotime - 30);
        var end   = videotime + 30;

        // Build via DOM APIs so reaction data is never parsed as HTML.
        var tr = document.createElement('tr');
        tr.dataset.eventid = eventid;

        // Cella timestamp.
        var tdTime = document.createElement('td');
        tdTime.textContent = Utils.formatSeconds(videotime);
        tr.appendChild(tdTime);

        // Icon and label use the structured reaction descriptor only.
        var tdReaction = document.createElement('td');
        var iconSpan = document.createElement('span');
        iconSpan.className = 'videolearningtool-report-icon';
        var iconDescriptor = {
            type: reaction.type || reaction.icontype || 'emoji',
            src: reaction.src || reaction.iconsrc || '',
            iconclass: reaction.iconclass || '',
            text: reaction.text || reaction.icontext || ''
        };
        Ui.appendIconSafe(iconSpan, iconDescriptor);
        if (reaction.label) {
            var labelSpan = document.createElement('span');
            labelSpan.className = 'videolearningtool-reaction-label';
            labelSpan.textContent = reaction.label;
            iconSpan.appendChild(document.createTextNode(' '));
            iconSpan.appendChild(labelSpan);
        }
        tdReaction.appendChild(iconSpan);
        tr.appendChild(tdReaction);

        // Cella descrizione.
        var tdDesc = document.createElement('td');
        tdDesc.textContent = reaction.description || '';
        tr.appendChild(tdDesc);

        // Cella replay.
        var tdReplay = document.createElement('td');
        var replayBtn = document.createElement('button');
        replayBtn.type = 'button';
        replayBtn.className = 'btn btn-secondary btn-sm videolearningtool-replay';
        replayBtn.dataset.start = start;
        replayBtn.dataset.end   = end;
        replayBtn.dataset.time  = videotime;
        replayBtn.textContent = config.replaylabel;
        replayBtn.setAttribute('aria-label',
            (config.replaylabel) + ' — ' + Utils.formatSeconds(videotime));
        tdReplay.appendChild(replayBtn);
        tr.appendChild(tdReplay);

        // Cella elimina.
        var tdDel = document.createElement('td');
        var delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-link btn-sm videolearningtool-delete-reaction';
        delBtn.dataset.eventid = eventid;
        delBtn.textContent = config.removelabel;
        // WCAG 2.4.6: contextual aria-label distinguishes identical buttons for screen readers.
        delBtn.setAttribute('aria-label',
            (config.removelabel) + ' — ' + (reaction.label || '') + ' — ' + Utils.formatSeconds(videotime));
        tdDel.appendChild(delBtn);
        tr.appendChild(tdDel);

        tbody.appendChild(tr);
    }

    function buildPlayer() {
        var initialStart = 0;
        if (typeof config.replaystart === 'number' && config.replaystart >= 0) {
            initialStart = Math.floor(config.replaystart);
        } else {
            initialStart = Math.floor(resolveResumePosition());
        }
        player = new YT.Player('mod-videolearningtool-player', {
            videoId: config.videoid,
            playerVars: {
                autoplay:       config.autoplay ? 1 : 0,
                mute:           (config.autoplay || config.startmuted) ? 1 : 0,
                loop:           config.loop ? 1 : 0,
                playlist:       config.loop ? config.videoid : undefined,
                start:          initialStart > 2 ? initialStart : undefined,
                controls:       config.showcontrols ? 1 : 0,
                disablekb:      config.disablekeyboard ? 1 : 0,
                fs:             config.showfullscreen ? 1 : 0,
                rel:            0,
                iv_load_policy: 3,
                playsinline:    1,
                enablejsapi:    1,
                origin:         config.origin,
                // Captions: cc_load_policy=1 shows captions by default.
                cc_load_policy: config.captions ? 1 : 0,
                cc_lang_pref:   config.captionslang || '',
            },
            events: {
                onReady: function() {
                    if (focusGuard && player && typeof player.getIframe === 'function') {
                        focusGuard.applyPictureInPicturePolicy(player.getIframe());
                    }
                    state.duration = Adapter.getDuration(state, function() {
                        return player.getDuration ? player.getDuration() : state.duration;
                    }, Log, 'YouTube ready');
                    state.playbackrate = enforceMaxPlaybackRate('YouTube ready playback rate');
                    installPlaybackRateGuard();
                    setReactionButtons(false); // Available to learners; record the initial paused state.
                    // Add rewind/ff overlay buttons if configured.
                    buildYouTubeSkipButtons();
                    // replaystart (direct link to a fragment) takes precedence over resume.
                    // If both are configured, respect the user's explicit navigation.
                    if (typeof config.replaystart === 'number' && config.replaystart >= 0) {
                        replayFragment(config.replaystart,
                            typeof config.replayend === 'number' ? config.replayend : null, true);
                    } else {
                        var resumePosition = resolveResumePosition();
                        if (resumePosition > 0) {
                            initialiseKnownProgress(resumePosition);
                            // The YouTube iframe receives the resume position through
                            // playerVars.start. Calling seekTo() again during onReady can
                            // race with the iframe initialisation and make the next visit
                            // start from 0 instead of the saved position.
                            showResumeNotice(resumePosition);
                        } else {
                            initialiseKnownProgress(0);
                        }
                    }
                },
                onStateChange: onPlayerStateChange,
                onPlaybackRateChange: function() {
                    enforceMaxPlaybackRate('YouTube playback-rate change');
                },
                onAutoplayBlocked: function() {
                    // Browser has blocked autoplay. Show a visible play button
                    // so the student can start manually without confusion.
                    var wrap = document.querySelector('.videolearningtool-player-wrap');
                    if (wrap && !wrap.querySelector('.videolearningtool-autoplay-notice')) {
                        var notice = document.createElement('div');
                        notice.className = 'videolearningtool-autoplay-notice alert alert-info mt-1';
                        notice.setAttribute('role', 'status');
                        notice.setAttribute('aria-live', 'polite');
                        notice.textContent = config.autoblockedlabel;
                        wrap.appendChild(notice);
                        // Remove notice once the user starts playing.
                        // YouTube IFrame API addEventListener uses 'on' prefix: 'onStateChange'.
                        var noticeTimeout = null;
                        var removeNotice = function() {
                            if (noticeTimeout) {
                                window.clearTimeout(noticeTimeout);
                                noticeTimeout = null;
                            }
                            if (notice && notice.parentNode) {
                                notice.parentNode.removeChild(notice);
                            }
                            try {
                                player.removeEventListener('onStateChange', removeNotice);
                            } catch (error) {
                                Debug.log('autoplaycleanupfailed', {message: error});
                            }
                        };
                        player.addEventListener('onStateChange', removeNotice);
                        noticeTimeout = window.setTimeout(removeNotice, 30000);
                    }
                },
                onError: function() { Debug.log('youtubeplayererror'); }
            }
        });
    }

    /**
     * Builds rewind and fast-forward overlay buttons for the YouTube player.
     *
     * Visibility rules (AND logic — both conditions must be true to show a button):
     *  - Rewind:       rewindstep > 0  AND  allowseekbackward === true
     *  - Fast-forward: fastforwardstep > 0  AND  allowseekforward === true
     *
     * This ensures that if the teacher has disabled forward seeking (to prevent
     * skipping ahead) the FF button never appears, even if a step is configured.
     * The same applies to rewind and allowseekbackward.
     */
    function buildYouTubeSkipButtons() {
        var showRewind = (config.rewindstep > 0) && (config.allowseekbackward !== false);
        var showFF     = (config.fastforwardstep > 0) && (config.allowseekforward !== false);
        if (!showRewind && !showFF) { return; }

        var playerNode = document.getElementById('mod-videolearningtool-player');
        if (!playerNode) { return; }
        var container = playerNode.closest('.videolearningtool-player-wrap');
        if (!container) { return; }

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
                (config.rewindlabel) + ' ' + config.rewindstep + ' ' + (config.secondslabel));
            rwBtn.addEventListener('click', function() {
                if (focusGuard) {
                    focusGuard.noteAction('rewind');
                }
                if (player && player.getCurrentTime) {
                    seekProgrammatically(
                        Adapter.resolveSkipTarget(player.getCurrentTime(), -config.rewindstep, state.duration),
                        'YouTube rewind'
                    );
                }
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
                (config.fastforwardlabel) + ' ' + config.fastforwardstep + ' ' + (config.secondslabel));
            ffBtn.addEventListener('click', function() {
                if (focusGuard) {
                    focusGuard.noteAction('fastforward');
                }
                if (player && player.getCurrentTime && player.getDuration) {
                    seekProgrammatically(
                        Adapter.resolveSkipTarget(player.getCurrentTime(), config.fastforwardstep, player.getDuration()),
                        'YouTube fast-forward'
                    );
                }
            });
            bar.appendChild(ffBtn);
        }

        if (container.parentNode) {
            container.parentNode.insertBefore(bar, container.nextSibling);
        } else {
            container.appendChild(bar);
        }
    }


    /** Returns the current video timestamp for the YouTube player. */
    function getCurrentVideoTime() {
        return Adapter.getCurrentTime({lasttime: state.lasttime}, function() {
            return player && player.getCurrentTime ? player.getCurrentTime() : state.lasttime;
        }, Log, 'YouTube');
    }

    /**
     * A pause or hide can arrive before the polling loop has observed a seek.
     *
     * @returns {number} End of the current contiguous playback segment.
     */
    function getTrackedVideoTime() {
        var previous = Tracker.normaliseTime(state.lasttime);
        var current = Tracker.normaliseTime(getCurrentVideoTime());
        var elapsed = state.lastSeekPollAt ? Math.max(0, (Date.now() - state.lastSeekPollAt) / 1000) : 0;
        var expected = elapsed * Math.max(Number(state.playbackrate) || 1, 1);
        return Math.abs(current - previous) > Math.max(1.5, expected + 1) ? previous : current;
    }

    /**
     * Return the trusted pre-rollback timestamp while a blocked seek is settling.
     *
     * @returns {number|Promise<number>} Safe timestamp for learner interactions.
     */
    function getInteractionVideoTime() {
        if (state.seekblocked || (state.forwardseekrecoveryuntil && Date.now() <= state.forwardseekrecoveryuntil)) {
            return Tracker.normaliseTime(state.lasttime);
        }
        var previous = Tracker.normaliseTime(state.lasttime);
        var frontier = getAllowedForwardLimit();
        return Promise.resolve(player && player.getCurrentTime ? player.getCurrentTime() : previous).then(function(value) {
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
            getCurrentTime: getTrackedVideoTime,
            saveSegment: saveSegment,
            rewind: function(target) {
                seekProgrammatically(target, 'YouTube focus rewind');
                rememberResumePosition(target);
            },
            pause: function() {
                return player && player.pauseVideo ? player.pauseVideo() : null;
            },
            showMessage: function(message) {
                PlayerCore.showStatusMessage(message, false, config.dismisslabel, config.statusinfotimeoutms);
            }
        });
    }


    /**
     * Registers the reaction button click handler and replay button click handler.
     * In player.js (YouTube), reaction clicks are handled within installGlobalListeners
     * via event delegation on document. This function is a documented no-op that exists
     * to match the interface of vimeo_player.js and html5_player.js, where
     * installReactionHandler is a standalone function called from init().
     *
     * See the document.addEventListener('click', ...) block inside installGlobalListeners
     * for the actual YouTube reaction handling logic.
     */
    function installReactionHandler() {
        // Reactions for YouTube are handled via event delegation in installGlobalListeners.
        // This function intentionally left empty for API consistency across all player modules.
    }


    /**
     * Toggle the notes panel through the shared helper.
     */
    function installNotesToggle() {
        PlayerCore.installNotesToggle(config, Utils, 'YouTube notes panel state');
    }

    /**
     * Feature 11: student personal notes.
     * Handle saving and deleting timestamped text notes.
     * The save action remains available while playback is paused; the server validates the timestamp.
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
     * Install private bookmark handling for the YouTube player.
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
     * @returns {boolean} True when navigation was accepted.
     */
    function navigateTimedText(target) {
        if (!player || typeof player.seekTo !== 'function') {
            return false;
        }
        var destination = Tracker.normaliseTime(target);
        var current = Tracker.normaliseTime(getCurrentVideoTime());
        if (destination > current + 0.5 && config.allowseekforward === false &&
                destination > getAllowedForwardLimit() + 0.75) {
            return false;
        }
        if (destination < current - 0.5 && config.allowseekbackward === false) {
            return false;
        }
        seekProgrammatically(destination, 'YouTube timed-text seek');
        updateLiveIntervalBar(destination);
        return true;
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
            // Start playback if the player is ready.
            if (player && player.playVideo) {
                Adapter.play(function() {
                    return player.playVideo();
                }, Log, 'YouTube poster play');
            }
        };
        if (playBtn) {
            playBtn.addEventListener('click', posterClickHandler);
        }

        // Remove the poster on the first YouTube PLAYING state,
        // by listening to the custom event already emitted by setReactionButtons.
        // Non riassegniamo onPlayerStateChange (function declaration, non variabile).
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
    return {
        init: function(initConfig) {
            config = resolveConfig(initConfig);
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
            // Read the heartbeat interval from the administrator configuration.
            HEARTBEAT_INTERVAL = Tracker.normaliseHeartbeatInterval(config, 30);
            state.sessionid = uuid();
            initialiseFocusGuard();
            if (Api.attachSegmentDelivery) {
                Api.attachSegmentDelivery(config, state, {
                    playing: () => !!(player && player.getPlayerState && player.getPlayerState() === YT.PlayerState.PLAYING),
                    pause: () => player && player.pauseVideo(),
                    play: () => player.playVideo(),
                    seek: t => player.seekTo(t, true),
                    close: () => closeCurrentSegment('pause'),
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
            // Draw the interval bar with data already saved from previous sessions.
            if (config.intervaljson && config.duration) {
                updateIntervalBar(config.intervaljson, config.duration);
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
            loadApi(buildPlayer);
            state._timedTextController = TimedText.create({
                config: config,
                getCurrentTime: getCurrentVideoTime,
                navigate: navigateTimedText
            });
        }
    };
});
