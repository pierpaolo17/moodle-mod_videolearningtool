/**
 * Serialize playback writes, pause on missing delivery and retry the original request.
 *
 * @module mod_videolearningtool/core/api/segment_delivery
 */
define(['mod_videolearningtool/core/api/segment_journal', 'mod_videolearningtool/core/api/error'],
function(Journal, AjaxError) {
    'use strict';

    const RETRY_MS = 5000;
    const TIMEOUT_MS = 3000;

    /**
     * Attach the persistent delivery queue to a tracked player.
     *
     * @param {Object} config Activity settings.
     * @param {Object} state Playback state.
     * @param {Function} send AJAX transport.
     * @param {Object} player Provider controls and notices.
     */
    function attach(config, state, send, player) {
        if (!config.trackingenabled || !(config.deliverykey || config.resumestoragekey)) {
            return;
        }
        const waiters = new Map();
        const immediate = new Set();
        state.pendingDeliveryIntervals = new Map();
        let sending = false;
        let timer = null;
        let lastAttempt = 0;
        let held = false;
        let graceTimer = null;
        let graceCursor = null;
        let resumeOnFocus = false;
        let resume = false;
        let rewind = null;
        let stopped = Promise.resolve();
        let fatal = '';
        let refused = false;
        let leaving = false;

        /**
         * Pause active playback and close its capture cursor.
         *
         * @param {*} reallyPlaying Provider playback status.
         */
        function stop(reallyPlaying) {
            stopped = Promise.resolve(reallyPlaying).then(async function(playing) {
                if (playing && !leaving) {
                    resume = true;
                    await player.pause();
                }
                // Provider pause notifications may arrive later or be absent.
                // The normal close detaches the cursor once and snapshots its real endpoint.
                if (state.playing) {
                    await player.close();
                }
            }).catch(function() {
                resume = false;
                player.notice('manual');
            });
        }

        /**
         * Suspend playback until Moodle confirms delivery.
         *
         * @param {Object} entry Pending request.
         */
        function hold(entry) {
            if (held || fatal) {
                return;
            }
            held = true;
            refused = false;
            if (entry && entry.args.sessionid === state.sessionid && entry.method.endsWith('_start_playback')) {
                rewind = entry.args.videotime;
            }
            if (entry && entry.args.sessionid === state.sessionid && entry.method.endsWith('_start_playback')) {
                resume = true;
            }
            player.notice('pending');
            stop(player.playing());
        }

        /**
         * Stop delivery and notify the learner about an unrecoverable error.
         *
         * @param {string} reason Notice identifier.
         */
        function fail(reason) {
            fatal = reason;
            resume = false;
            held = true;
            Promise.resolve().then(player.pause).catch(function() {});
            player.notice(reason);
            waiters.forEach(function(resolve) { resolve(null); });
            waiters.clear();
        }

        /**
         * Schedule a retry relative to the most recent send attempt.
         */
        function schedule() {
            if (timer !== null || fatal || leaving) {
                return;
            }
            timer = window.setTimeout(function() {
                timer = null;
                flush();
            }, Math.max(0, RETRY_MS - (Date.now() - lastAttempt)));
        }

        /**
         * Resolve the caller waiting for this request.
         *
         * @param {Object} entry Journal entry.
         * @param {?Object} response Server response or pending result.
         * @returns {boolean} Whether a caller was waiting.
         */
        function acknowledge(entry, response) {
            const waiter = waiters.get(entry.args.requestid);
            if (waiter) {
                waiters.delete(entry.args.requestid);
                waiter(response);
            }
            return Boolean(waiter);
        }

        /**
         * Retain the original request and arrange another delivery attempt.
         *
         * @param {Object} entry Pending journal entry.
         * @param {string=} cause Transport failure category.
         */
        function defer(entry, cause) {
            if (entry.method.endsWith('_save_segment')) {
                state.pendingDeliveryIntervals.set(entry.args.requestid, [entry.args.videotimestart, entry.args.videotimeend]);
            }
            immediate.clear();
            // Let the heartbeat advance its capture cursor before its queued pause closes the tail.
            acknowledge(entry, entry.method.endsWith('_start_playback') ? null : {pending: true});
            if (cause && entry.args.endreason === 'heartbeat') {
                config.reportDeliveryFailure(entry.args, cause);
            }
            // Only a previously opened window can earn credit while disconnected.
            const activeHeartbeat = entry.args.sessionid === state.sessionid &&
                entry.args.endreason === 'heartbeat' && state.playing && !held;
            if (activeHeartbeat && graceTimer === null) {
                const remaining = (Number(config.heartbeatinterval) + 4) * 1000 -
                    (Date.now() - Number(entry.args.wallclockstart) * 1000);
                const grace = Math.max(0, Math.min(3000, remaining || 0));
                if (grace > 0) {
                    graceCursor = state._segmentCursor;
                    graceTimer = window.setTimeout(function() {
                        graceTimer = null;
                        hold(entry);
                    }, grace);
                } else {
                    hold(entry);
                }
            } else if (!activeHeartbeat) {
                hold(entry);
            }
            waiters.forEach(function(resolve) { resolve({pending: true}); });
            waiters.clear();
            schedule();
        }

        /**
         * Resume eligible playback once the journal is empty.
         *
         * @returns {Promise<void>} Resolves after processing the recovery state.
         */
        async function release() {
            if (!held || fatal || leaving) {
                return;
            }
            await stopped;
            if (Journal.read(config).length) {
                schedule();
                return;
            }
            held = false;
            if (refused) {
                resume = false;
                rewind = null;
                return;
            }
            const wanted = resume;
            const canResume = resume && !document.hidden && !state.focusSuspended && !state.ended &&
                (!config.pauseonfocusloss || typeof document.hasFocus !== 'function' || document.hasFocus());
            resume = false;
            const target = rewind;
            rewind = null;
            if (canResume) {
                try {
                    if (target !== null) {
                        await player.seek(target);
                    }
                    if (document.hidden || state.focusSuspended || leaving) {
                        player.notice('manual');
                        return;
                    }
                    await player.play();
                    player.notice('');
                    window.setTimeout(function() {
                        Promise.resolve(player.playing()).then(function(playing) {
                            if (!playing && !held && !leaving) {
                                player.notice('manual');
                            }
                        }).catch(function() {});
                    }, 1500);
                } catch (error) {
                    player.notice('manual');
                }
            } else if (wanted && !leaving && !state.ended && !refused) {
                rewind = target;
                resumeOnFocus = true;
                player.notice('focus');
            } else {
                player.notice('manual');
            }
        }

        /**
         * Deliver queued requests in capture order.
         *
         * @returns {Promise<void>} Resolves after the current delivery attempt.
         */
        async function flush() {
            if (sending || timer !== null || fatal || leaving) {
                return;
            }
            sending = true;
            try {
                for (const entry of Journal.read(config)) {
                    lastAttempt = Date.now();
                    let response;
                    try {
                        const firstAttempt = immediate.delete(entry.args.requestid);
                        const recovered = entry.method.endsWith('_save_segment') && !firstAttempt;
                        const args = recovered ? Object.assign({}, entry.args, {recovered: true}) : entry.args;
                        response = await send(entry.method, args, {timeout: TIMEOUT_MS, retries: 0});
                    } catch (error) {
                        const cause = AjaxError.getDeliveryFailureCause(error);
                        if (cause || AjaxError.isTransientAjaxError(error)) {
                            defer(entry, cause);
                        } else {
                            fail('service');
                        }
                        return;
                    }
                    // A lock timeout on save_segment does not produce a ledger decision.
                    if (!response || typeof response.accepted !== 'boolean' || (!response.accepted &&
                            response.savedvideotimeend > response.savedvideotimestart &&
                            response.warnings && response.warnings.length === 0)) {
                        defer(entry);
                        return;
                    }
                    if (graceTimer !== null) {
                        window.clearTimeout(graceTimer);
                        graceTimer = null;
                    }
                    Journal.remove(config, entry);
                    state.pendingDeliveryIntervals.delete(entry.args.requestid);
                    const live = acknowledge(entry, response);
                    if (!response.accepted) {
                        refused = true;
                        if (entry.method.endsWith('_start_playback')) {
                            fail('service');
                            return;
                        }
                        resume = false;
                        rewind = null;
                        if (!live) {
                            player.rejected(entry, response, held || Boolean(graceCursor && state._segmentCursor === graceCursor));
                        }
                    } else if (!live && response.intervaljson) {
                        player.confirm(response);
                    }
                    graceCursor = null;
                }
                await release();
            } catch (error) {
                fail('storage');
            } finally {
                sending = false;
                if (waiters.size && timer === null && !fatal && !leaving) {
                    Promise.resolve().then(flush);
                }
            }
        }

        /**
         * Retry a deferred automatic resume when the video window regains focus.
         */
        function recoverFocus() {
            if (!resumeOnFocus || fatal || leaving || document.hidden ||
                    (typeof document.hasFocus === 'function' && !document.hasFocus())) {
                return;
            }
            resumeOnFocus = false;
            const target = rewind;
            rewind = null;
            Promise.resolve().then(function() {
                return target === null ? null : player.seek(target);
            }).then(function() {
                if (!leaving && !document.hidden && !held && !state.ended) {
                    return player.play();
                }
                return null;
            }).then(function() { player.notice(''); }).catch(function() { player.notice('manual'); });
        }
        window.addEventListener('focus', recoverFocus);
        window.addEventListener('visibilitychange', recoverFocus, true);
        state.blockDeliveryPlay = function() {
            if (!held && !fatal) {
                resumeOnFocus = false;
                return false;
            }
            if (!fatal) {
                resume = true;
            }
            Promise.resolve().then(player.pause).catch(function() {});
            return true;
        };

        state.segmentDelivery = function(method, args) {
            if (fatal) {
                player.notice(fatal);
                return Promise.resolve(null);
            }
            try {
                Journal.append(config, method, args);
                if (!held && timer === null) {
                    immediate.add(args.requestid);
                }
            } catch (error) {
                fail('storage');
                return Promise.resolve(null);
            }
            if (held || leaving) {
                schedule();
                return Promise.resolve(method.endsWith('_start_playback') ? null : {pending: true});
            }
            return new Promise(function(resolve) {
                waiters.set(args.requestid, resolve);
                flush();
            });
        };

        state.journalUnload = function(args, sendBeacon) {
            try {
                const entries = Journal.read(config).filter(entry => entry.args.sessionid === state.sessionid);
                const tail = entries[entries.length - 1];
                if (tail && tail.method.endsWith('_save_segment') && tail.args.videotimestart === args.videotimestart) {
                    args.videotimestart = Math.max(args.videotimestart, tail.args.videotimeend);
                }
                if (args.videotimeend > args.videotimestart) {
                    Journal.append(config, 'mod_videolearningtool_save_segment', args);
                    if (!held && timer === null) {
                        immediate.add(args.requestid);
                    }
                    if (!entries.length && sendBeacon) {
                        sendBeacon(args);
                    }
                    flush();
                }
                return true;
            } catch (error) {
                fail('storage');
                return false;
            }
        };

        try {
            Journal.read(config).forEach(function(entry) {
                if (entry.method.endsWith('_start_playback') && entry.args.previousstart === state.previousPlaybackStart) {
                    state.previousPlaybackStart = entry.args.requestid;
                }
            });
        } catch (error) {
            fail('storage');
            return;
        }
        window.addEventListener('pagehide', function() { leaving = true; });
        window.addEventListener('pageshow', function() {
            leaving = false;
            flush();
        });
        flush();
    }

    return {attach: attach};
});
