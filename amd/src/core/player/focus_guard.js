/**
 * Provider-neutral integrity indicators and optional learner focus controls.
 *
 * Signals are diagnostic only. They are deliberately bounded, contain no free
 * text and must not be treated as automatic proof of misconduct.
 *
 * @module mod_videolearningtool/core/player/focus_guard
 */
define([
    'mod_videolearningtool/core/api',
    'mod_videolearningtool/core/debug',
    'mod_videolearningtool/core/tracker'
], function(Api, Debug, Tracker) {
    'use strict';

    var CALLBACK_TIMEOUT_MS = 30000;
    var WATCHDOG_INTERVAL_MS = 10000;
    var CLIENT_DEBOUNCE_MS = 5000;

    /**
     * Return a bounded integer from the browser crypto API when available.
     *
     * @param {number} min Inclusive lower bound.
     * @param {number} max Inclusive upper bound.
     * @returns {number} Random integer.
     */
    function randomInteger(min, max) {
        var range = Math.max(1, max - min + 1);
        var cryptoApi = window.crypto || window.msCrypto;
        if (cryptoApi && typeof cryptoApi.getRandomValues === 'function') {
            var values = new Uint32Array(1);
            cryptoApi.getRandomValues(values);
            return min + (values[0] % range);
        }
        return min + Math.floor(Math.random() * range);
    }

    /**
     * Create the focus-control controller for one player instance.
     *
     * @param {Object} options Controller options.
     * @returns {Object} Public controller.
     */
    function create(options) {
        options = options || {};
        var config = options.config || {};
        var state = options.state || {};
        var playing = false;
        var destroyed = false;
        var randomTimer = null;
        var blurTimer = null;
        var watchdogTimer = null;
        var lastProgressAt = Date.now();
        var lastProgressTime = null;
        var lastActionAt = Date.now();
        var lastEventAt = {};
        var shell = document.querySelector('.videolearningtool-player-shell');
        var strict = !!config.pauseonfocusloss && config.focuslosspolicy === 'strict';
        // An individual course accommodation exempts sustained window blur in either site mode.
        var windowPause = !!config.pauseonfocusloss && config.focuswindowpause !== false;
        var rewindPending = false;
        var configuredGrace = Number(config.focuslossgracems);
        var grace = Number.isFinite(configuredGrace) ? Math.max(0, Math.min(30000, configuredGrace)) : 5000;
        var focusCheckTimer = null;
        var blurDeadline = null;
        var blurLimit = null;
        var observedBlur = false;
        var lastPauseRequest = null;
        var playerWrap = document.querySelector('.videolearningtool-player-wrap');

        /**
         * Resolve current playback time without assuming a synchronous provider API.
         *
         * @returns {Promise<number>} Current timestamp.
         */
        function currentTime() {
            var lastSample = Number(state.lasttime) || 0;
            if (typeof options.getCurrentTime !== 'function') {
                return Promise.resolve(Number(state.lasttime) || 0);
            }
            try {
                return Promise.resolve(options.getCurrentTime()).then(function(value) {
                    value = Number(value);
                    return Number.isFinite(value) && value > 0 ? value : lastSample;
                }, function() {
                    return lastSample;
                });
            } catch (error) {
                return Promise.resolve(Number(state.lasttime) || 0);
            }
        }

        /**
         * Record one bounded diagnostic signal when recording is enabled.
         *
         * @param {string} eventType Signal type.
         * @returns {Promise<void>}
         */
        function record(eventType) {
            if (!config.integrityindicatorsenabled || destroyed) {
                return Promise.resolve();
            }
            var now = Date.now();
            if (lastEventAt[eventType] && now - lastEventAt[eventType] < CLIENT_DEBOUNCE_MS) {
                return Promise.resolve();
            }
            lastEventAt[eventType] = now;
            return currentTime().then(function(time) {
                return Api.call('mod_videolearningtool_save_integrity_event', {
                    cmid: Number(config.cmid) || 0,
                    sessionid: String(state.sessionid || ''),
                    eventtype: eventType,
                    videotime: time
                }, {timeout: 30000});
            }).catch(function(error) {
                Debug.log('integrityeventsavefailed', {message: error});
            });
        }

        /** Cancel the current random-pause deadline. */
        function clearRandomTimer() {
            if (randomTimer) {
                window.clearTimeout(randomTimer);
                randomTimer = null;
            }
        }

        /** Cancel a pending strict window-focus check. */
        function clearBlurTimer() {
            if (blurTimer) {
                window.clearTimeout(blurTimer);
                blurTimer = null;
            }
        }

        /**
         * Show a non-error status message through the shared player status area.
         *
         * @param {string} message Message text.
         */
        function showMessage(message) {
            if (message && typeof options.showMessage === 'function') {
                options.showMessage(message);
            }
        }

        /**
         * Pause playback through the provider callback.
         *
         * @param {string} reason Signal reason.
         * @param {string} message Student-facing message.
         */
        function pausePlayback(reason, message) {
            if (!playing || typeof options.pause !== 'function') {
                return;
            }
            playing = false;
            clearRandomTimer();
            record(reason);
            Api.cancelPlaybackStart(state);
            Tracker.closeAndSaveSegment(state, options.getCurrentTime, options.saveSegment, reason, true)
                .catch(function(error) {
                    Debug.log('focussegmentsavefailed', {message: error});
                });
            Tracker.stopPolling(state);
            try {
                Promise.resolve(options.pause()).catch(function(error) {
                    Debug.log('focuspausefailed', {message: error});
                });
            } catch (error) {
                Debug.log('focuspausefailed', {message: error});
            }
            showMessage(message);
        }

        /**
         * Pause after a server rejection and return to the last confirmed position.
         *
         * @param {number} start Start of the rejected interval.
         * @param {Object} response Server response containing confirmed intervals.
         * @returns {Promise<void>} Provider pause and rewind completion.
         */
        function pauseAfterRejectedHeartbeat(start, response) {
            var target = 0;
            try {
                JSON.parse(response.intervaljson || '[]').forEach(function(interval) {
                    if (interval[0] <= start) {
                        target = Math.max(target, Math.min(start, interval[1]));
                    }
                });
            } catch (error) {
                Debug.log('heartbeatintervalsinvalid', {message: error});
                target = 0;
            }
            state.heartbeatRecoveryPending = true;
            playing = false;
            setPlaying(false);
            Api.cancelPlaybackStart(state);
            var pause;
            try {
                pause = options.pause();
            } catch (error) {
                pause = Promise.reject(error);
            }
            showMessage(config.heartbeatpausedlabel);
            return Promise.resolve(pause).then(function() {
                if (!destroyed && typeof options.rewind === 'function') {
                    return options.rewind(target);
                }
                return null;
            }).finally(function() {
                state.heartbeatRecoveryPending = false;
            });
        }

        /** Discard a pending strict deadline after focus returns or playback stops. */
        function clearDeadline() {
            blurDeadline = null;
            blurLimit = null;
            observedBlur = false;
            clearBlurTimer();
        }

        /** Check focus on the document, including its embedded browsing context. */
        function hasDocumentFocus() {
            return typeof document.hasFocus !== 'function' || document.hasFocus();
        }

        /**
         * Close tracking immediately, independently of the provider's asynchronous pause event.
         *
         * @param {string} reason Integrity signal.
         */
        function suspend(reason) {
            if (!state.focusSuspended) {
                state.focusSuspended = true;
                var boundary = currentTime();
                if (blurLimit !== null && Date.now() >= blurDeadline) {
                    boundary = Promise.all([boundary, blurLimit]).then(function(times) {
                        return Math.min(times[0], times[1]);
                    });
                }
                Api.cancelPlaybackStart(state);
                var cursor = state._segmentCursor;
                var closed = Tracker.closeAndSaveSegment(state, function() {
                    return boundary;
                }, options.saveSegment, 'focuspause', true).catch(function(error) {
                    Debug.log('focussegmentsavefailed', {message: error});
                    return false;
                });
                if (typeof options.rewind === 'function') {
                    rewindPending = true;
                    Promise.all([boundary, closed]).then(function(values) {
                        if (destroyed) {
                            return null;
                        }
                        var target = Math.max(0, values[0] - 5);
                        if (!values[1] && cursor) {
                            target = Math.min(target, cursor.start);
                        }
                        return options.rewind(target);
                    }).catch(function(error) {
                        Debug.log('focusrewindfailed', {message: error});
                    }).finally(function() {
                        rewindPending = false;
                    });
                }
                Tracker.stopPolling(state);
                clearRandomTimer();
                clearDeadline();
                record(reason);
                showMessage(config.focuspausedlabel);
            }
            // An iframe provider may acknowledge pause later or miss the first request.
            if (lastPauseRequest === null || Date.now() - lastPauseRequest >= 1000) {
                lastPauseRequest = Date.now();
                try {
                    Promise.resolve(options.pause()).catch(function(error) {
                        Debug.log('focuspausefailed', {message: error});
                    });
                } catch (error) {
                    Debug.log('focuspausefailed', {message: error});
                }
            }
        }

        /** Start the grace period once, including when a child iframe consumed the window blur event. */
        function startDeadline() {
            if (blurDeadline !== null) {
                return;
            }
            blurDeadline = Date.now() + grace;
            var allowance = grace / 1000 * (Number(state.playbackrate) || 1);
            blurLimit = currentTime().then(function(time) {
                return time + allowance;
            });
            blurTimer = window.setTimeout(checkStrictFocus, grace);
        }

        /** Reconcile browser focus before recording progress and while the provider is playing. */
        function checkStrictFocus() {
            if (!config.pauseonfocusloss || !playing || destroyed) {
                return;
            }
            if (document.hidden) {
                suspend('tabhidden');
            } else if (state.focusSuspended) {
                suspend('windowblur');
            } else if (!windowPause) {
                return;
            } else if (hasDocumentFocus()) {
                if (observedBlur && Date.now() >= blurDeadline) {
                    suspend('windowblur');
                }
                clearDeadline();
            } else {
                observedBlur = true;
                startDeadline();
                if (Date.now() >= blurDeadline) {
                    suspend('windowblur');
                }
            }
        }

        /**
         * Decide whether the ended callback can enable the end-gated confirmation.
         *
         * @param {number} watchedEnd Furthest end in the server's saved intervals.
         * @returns {boolean} Whether the current end notification may be published.
         */
        function mayAnnounceEnd(watchedEnd) {
            return !strict || (!state.focusSuspended && config.duration > 0 &&
                watchedEnd > 0 && watchedEnd >= config.duration - 1);
        }

        /** Schedule the next random attention pause while playback is active. */
        function scheduleRandomPause() {
            clearRandomTimer();
            if (!playing || state.focusSuspended || !config.randomfocuspauses || destroyed) {
                return;
            }
            var min = Math.max(60, Number(config.randompauseminseconds) || 300);
            var max = Math.min(7200, Number(config.randompausemaxseconds) || 1800);
            if (max < min) {
                var swap = min;
                min = max;
                max = swap;
            }
            var delay = randomInteger(min, max) * 1000;
            randomTimer = window.setTimeout(function() {
                randomTimer = null;
                pausePlayback('randompause', config.randompausedlabel);
            }, delay);
        }

        /**
         * Register a learner interaction and restart the random-pause interval.
         *
         * @param {string=} action Action label used only for local diagnostics.
         */
        function noteAction(action) {
            lastActionAt = Date.now();
            state.lastFocusAction = action || 'interaction';
            if (playing) {
                scheduleRandomPause();
            }
        }

        /**
         * Update the controller playback state.
         *
         * @param {boolean} value Whether the provider is playing.
         * @returns {boolean} Whether playback can start tracking.
         */
        function setPlaying(value) {
            if (value && state.blockDeliveryPlay && state.blockDeliveryPlay()) {
                return false;
            }
            if (value && state.heartbeatRecoveryPending) {
                Promise.resolve().then(options.pause).catch(function(error) {
                    Debug.log('focuspausefailed', {message: error});
                });
                return false;
            }
            if (config.pauseonfocusloss && !value) {
                checkStrictFocus();
                clearDeadline();
                window.clearInterval(focusCheckTimer);
                focusCheckTimer = null;
            }
            playing = !!value;
            if (config.pauseonfocusloss && playing) {
                if (state.focusSuspended && !rewindPending && !document.hidden && (!windowPause || hasDocumentFocus())) {
                    state.focusSuspended = false;
                    lastPauseRequest = null;
                }
                if (focusCheckTimer === null) {
                    focusCheckTimer = window.setInterval(checkStrictFocus, 250);
                }
                if (rewindPending) {
                    lastPauseRequest = null;
                }
                checkStrictFocus();
                if (state.focusSuspended) {
                    return false;
                }
            }
            noteAction(playing ? 'play' : 'pause');
            if (!playing) {
                clearRandomTimer();
            }
            return playing;
        }

        /**
         * Feed provider progress callbacks to the diagnostics watchdog.
         *
         * @param {number} time Current playback time.
         */
        function noteProgress(time) {
            var now = Date.now();
            var current = Number(time);
            if (!Number.isFinite(current)) {
                return;
            }
            if (playing && lastProgressTime !== null && now - lastActionAt > 2000) {
                var wallDelta = Math.max(0, (now - lastProgressAt) / 1000);
                var videoDelta = current - lastProgressTime;
                if (videoDelta > Math.max(8, wallDelta * 4) || videoDelta < -8) {
                    record('trackinggap');
                }
            }
            lastProgressAt = now;
            lastProgressTime = current;
        }

        /**
         * Apply the configured best-effort Picture-in-Picture policy.
         *
         * @param {HTMLElement} element Media element or provider iframe.
         */
        function applyPictureInPicturePolicy(element) {
            if (!config.preventpictureinpicture || !element) {
                return;
            }
            if (element.tagName && element.tagName.toLowerCase() === 'iframe') {
                var allow = String(element.getAttribute('allow') || '');
                var tokens = allow.split(';').map(function(token) {
                    return token.trim();
                }).filter(function(token) {
                    return token && token.toLowerCase() !== 'picture-in-picture';
                });
                element.setAttribute('allow', tokens.join('; '));
                return;
            }
            try {
                element.disablePictureInPicture = true;
                element.setAttribute('disablepictureinpicture', '');
            } catch (error) {
                Debug.log('pictureinpicturepolicyfailed', {message: error});
            }
            element.addEventListener('enterpictureinpicture', function() {
                record('pipattempt');
                showMessage(config.pipblockedlabel);
                if (document.pictureInPictureElement && typeof document.exitPictureInPicture === 'function') {
                    document.exitPictureInPicture().catch(function(error) {
                        Debug.log('pictureinpictureexitfailed', {message: error});
                    });
                }
            });
        }

        var onVisibilityChange = function() {
            if (config.pauseonfocusloss) {
                checkStrictFocus();
                return;
            }
            if (!document.hidden) {
                clearBlurTimer();
                noteAction('tabvisible');
                return;
            }
            clearBlurTimer();
            if (!playing) {
                return;
            }
            record('tabhidden');
            if (config.pauseonfocusloss) {
                pausePlayback('tabhidden', config.focuspausedlabel);
            }
        };
        var onWindowFocus = function() {
            checkStrictFocus();
            clearDeadline();
            noteAction('windowfocus');
        };
        var onWindowBlur = function() {
            if (windowPause) {
                if (playing && !state.focusSuspended) {
                    observedBlur = observedBlur || !hasDocumentFocus();
                    startDeadline();
                }
                return;
            }
            clearBlurTimer();
            if (document.hidden) {
                return;
            }
            blurTimer = window.setTimeout(function() {
                blurTimer = null;
                if (destroyed || document.hidden) {
                    return;
                }
                var active = document.activeElement;
                if (active && active.tagName && active.tagName.toLowerCase() === 'iframe'
                        && playerWrap && playerWrap.contains(active)) {
                    noteAction('providerinteraction');
                    return;
                }
                if (typeof document.hasFocus === 'function' && document.hasFocus()) {
                    return;
                }
                if (!playing) {
                    return;
                }
                record('windowblur');
            }, grace);
        };
        var onShellInteraction = function(event) {
            if (!event || event.type === 'keydown') {
                if (event && event.key !== 'Enter' && event.key !== ' ') {
                    return;
                }
            }
            noteAction('interaction');
        };

        document.addEventListener('visibilitychange', onVisibilityChange);
        window.addEventListener('blur', onWindowBlur);
        window.addEventListener('focus', onWindowFocus);
        if (shell) {
            shell.addEventListener('click', onShellInteraction, true);
            shell.addEventListener('keydown', onShellInteraction, true);
        }

        watchdogTimer = window.setInterval(function() {
            if (playing && !document.hidden && Date.now() - lastProgressAt > CALLBACK_TIMEOUT_MS) {
                record('callbackmissing');
                lastProgressAt = Date.now();
            }
        }, WATCHDOG_INTERVAL_MS);

        /** Remove listeners and timers. */
        function destroy() {
            destroyed = true;
            window.clearInterval(focusCheckTimer);
            clearRandomTimer();
            clearBlurTimer();
            if (watchdogTimer) {
                window.clearInterval(watchdogTimer);
                watchdogTimer = null;
            }
            document.removeEventListener('visibilitychange', onVisibilityChange);
            window.removeEventListener('blur', onWindowBlur);
            window.removeEventListener('focus', onWindowFocus);
            if (shell) {
                shell.removeEventListener('click', onShellInteraction, true);
                shell.removeEventListener('keydown', onShellInteraction, true);
            }

        }

        window.addEventListener('pagehide', destroy, {once: true});

        return {
            record: record,
            noteAction: noteAction,
            noteProgress: noteProgress,
            checkStrictFocus: checkStrictFocus,
            mayAnnounceEnd: mayAnnounceEnd,
            setPlaying: setPlaying,
            pauseAfterRejectedHeartbeat: pauseAfterRejectedHeartbeat,
            applyPictureInPicturePolicy: applyPictureInPicturePolicy,
            destroy: destroy
        };
    }

    return {
        create: create
    };
});
