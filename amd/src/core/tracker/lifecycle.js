/**
 * Provider-neutral tracker page lifecycle helpers.
 *
 * @module mod_videolearningtool/core/tracker/lifecycle
 */
define([
    'mod_videolearningtool/core/tracker/events',
    'mod_videolearningtool/core/tracker/state',
    'mod_videolearningtool/core/tracker/heartbeat'
], function(TrackerEvents, TrackerState, TrackerHeartbeat) {
    'use strict';

    var emit = TrackerEvents.emit;
    var normaliseTime = TrackerState.normaliseTime;
    var stopPolling = TrackerHeartbeat.stopPolling;
    var safeBooleanCallback = TrackerHeartbeat.safeBooleanCallback;

    /**
     * Execute an optional callback after tracker lifecycle cleanup.
     *
     * @param {Function|null} callback Optional callback.
     */
    function runAfterStop(callback) {
        if (typeof callback === 'function') {
            callback();
        }
    }

    /**
     * Queue the current open segment through sendBeacon during page unload.
     *
     * @param {Object} options Beacon options.
     * @param {Object} options.state Mutable player state.
     * @param {Function} options.sendSegment Callback that queues the beacon.
     * @param {Function=} options.getCurrentTime Optional synchronous time getter.
     * @param {Function=} options.hasPlayer Optional player availability callback.
     * @returns {boolean} True when the callback accepted the beacon.
     */
    function sendUnloadBeacon(options) {
        options = options || {};
        var state = options.state;
        var hasPlayer = typeof options.hasPlayer === 'function' ? options.hasPlayer : function() {
            return true;
        };

        if (!state || state.segmentstart === null ||
                !safeBooleanCallback(hasPlayer, false, state, 'beacon:providererror')) {
            return false;
        }
        if (state.unloadBeaconQueued) {
            emit(state, 'beacon:skipped', {reason: 'already-queued'});
            return false;
        }
        if (typeof options.sendSegment !== 'function') {
            return false;
        }

        var end = state.lasttime;
        if (typeof options.getCurrentTime === 'function') {
            try {
                end = options.getCurrentTime();
            } catch (error) {
                end = state.lasttime;
            }
        }

        var start = normaliseTime(state.segmentstart);
        var finish = normaliseTime(end);
        if (finish <= start) {
            emit(state, 'beacon:skipped', {reason: 'zero-duration', start: start, end: finish});
            return false;
        }

        var queued = !!options.sendSegment(start, finish);
        if (queued) {
            state.unloadBeaconQueued = true;
            emit(state, 'beacon:queued', {start: start, end: finish});
        }
        return queued;
    }

    /**
     * Stop tracking and optionally close an active segment.
     *
     * @param {Object} state Mutable player state.
     * @param {Object} handlers Lifecycle callbacks.
     * @param {string} reason Close reason.
     * @param {Object=} options Close options.
     */
    function closeThenStop(state, handlers, reason, options) {
        options = options || {};
        var hasOpenSegment = state && state.segmentstart !== null;
        if (!hasOpenSegment) {
            handlers.stop();
            runAfterStop(options.afterStop);
            return;
        }
        if (options.preferBeacon && handlers.sendBeacon) {
            if (handlers.sendBeacon()) {
                handlers.stop();
                runAfterStop(options.afterStop);
                return;
            }
            emit(state, 'lifecycle:beaconfallback', {reason: reason});
        }
        if (handlers.closeSegment) {
            Promise.resolve(handlers.closeSegment(reason)).catch(function(error) {
                emit(state, 'lifecycle:closeerror', {error: error, reason: reason});
            }).then(function() {
                handlers.stop();
                runAfterStop(options.afterStop);
            });
            return;
        }
        handlers.stop();
        runAfterStop(options.afterStop);
    }

    /**
     * Install shared page lifecycle handlers for player modules.
     *
     * @param {Object} options Handler options.
     * @param {Object} options.state Mutable player state.
     * @param {Function} options.closeSegment Function called with the close reason.
     * @param {Function=} options.stopPolling Optional polling stop callback.
     * @param {Function=} options.onHidden Optional callback after hidden close.
     * @param {Function=} options.onVisible Optional fresh-playback check after returning to the tab.
     * @param {Function=} options.sendBeacon Optional beforeunload beacon callback.
     * @param {Function=} options.hasPlayer Optional player availability callback.
     * @param {Function=} options.cancelPendingRequests Optional pending-request cleanup callback.
     * @returns {boolean} True when handlers were installed, false when already installed.
     */
    function installLifecycleHandlers(options) {
        options = options || {};
        var state = options.state;
        var cancelPendingRequests = typeof options.cancelPendingRequests === 'function' ? options.cancelPendingRequests : null;

        if (state && state.lifecycleHandlersInstalled) {
            uninstallLifecycleHandlers(state, cancelPendingRequests);
        }
        if (state) {
            state.lifecycleHandlersInstalled = true;
        }

        var handlers = {
            closeSegment: typeof options.closeSegment === 'function' ? options.closeSegment : null,
            stop: typeof options.stopPolling === 'function' ? options.stopPolling : function() {
                stopPolling(state);
            },
            onHidden: typeof options.onHidden === 'function' ? options.onHidden : null,
            sendBeacon: typeof options.sendBeacon === 'function' ? options.sendBeacon : null,
            hasPlayer: typeof options.hasPlayer === 'function' ? options.hasPlayer : function() {
                return true;
            }
        };

        var onVisibilityChange = function() {
            if (!document.hidden) {
                if (typeof options.onVisible === 'function') {
                    Promise.resolve(options.onVisible()).catch(function(error) {
                        emit(state, 'lifecycle:visibleerror', {error: error});
                    });
                }
                return;
            }
            emit(state, 'lifecycle:hidden', {});
            closeThenStop(state, handlers, 'tab', {afterStop: handlers.onHidden});
        };

        var onPageHide = function() {
            emit(state, 'lifecycle:pagehide', {});
            closeThenStop(state, handlers, 'pagehide', {preferBeacon: true});
        };

        var onBeforeUnload = function() {
            if (!state || state.segmentstart === null ||
                    !safeBooleanCallback(handlers.hasPlayer, false, state, 'lifecycle:providererror')) {
                return;
            }
            emit(state, 'lifecycle:beforeunload', {});
            if (handlers.sendBeacon) {
                handlers.sendBeacon();
            }
        };

        document.addEventListener('visibilitychange', onVisibilityChange);
        window.addEventListener('pagehide', onPageHide);
        window.addEventListener('beforeunload', onBeforeUnload);

        emit(state, 'lifecycle:installed', {});

        if (state) {
            state.lifecycleHandlers = {
                visibilitychange: onVisibilityChange,
                pagehide: onPageHide,
                beforeunload: onBeforeUnload
            };
        }
        return true;
    }

    /**
     * Remove lifecycle handlers previously installed for a player state.
     *
     * @param {Object} state Mutable player state.
     * @param {Function=} cancelPendingRequests Optional pending-request cleanup callback.
     * @returns {boolean} True when handlers were removed.
     */
    function uninstallLifecycleHandlers(state, cancelPendingRequests) {
        if (!state || !state.lifecycleHandlers) {
            return false;
        }

        document.removeEventListener('visibilitychange', state.lifecycleHandlers.visibilitychange);
        window.removeEventListener('pagehide', state.lifecycleHandlers.pagehide);
        window.removeEventListener('beforeunload', state.lifecycleHandlers.beforeunload);

        state.lifecycleHandlers = null;
        state.lifecycleHandlersInstalled = false;
        if (typeof cancelPendingRequests === 'function') {
            cancelPendingRequests(state, 'lifecycle-uninstall');
        }
        emit(state, 'lifecycle:uninstalled', {});
        return true;
    }

    return {
        sendUnloadBeacon: sendUnloadBeacon,
        installLifecycleHandlers: installLifecycleHandlers,
        uninstallLifecycleHandlers: uninstallLifecycleHandlers
    };
});
