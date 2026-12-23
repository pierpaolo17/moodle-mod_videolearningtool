/**
 * Shared progress UI helpers for mod_videolearningtool player modules.
 *
 * Keeps progress percent, accessible fallback progress and interval canvas in
 * sync after save_segment/save_reaction/save_note AJAX responses.
 *
 * @module mod_videolearningtool/core/progress
 */
/* eslint-disable jsdoc/require-jsdoc, jsdoc/require-param, jsdoc/require-param-type, jsdoc/check-param-names, max-len, no-control-regex, promise/always-return, promise/no-nesting, promise/catch-or-return, no-throw-literal, promise/no-return-wrap, complexity */
define(['mod_videolearningtool/core/tracker'], function(Tracker) {
    'use strict';


    /**
     * Return the first numeric property available on a response object.
     *
     * @param {Object} response AJAX response.
     * @param {Array} names Candidate property names.
     * @returns {number|null} Finite number or null.
     */
    function pickNumber(response, names) {
        var i;
        var value;
        if (!response) {
            return null;
        }
        for (i = 0; i < names.length; i++) {
            if (typeof response[names[i]] !== 'undefined') {
                value = Number(response[names[i]]);
                if (Number.isFinite(value)) {
                    return value;
                }
            }
        }
        return null;
    }

    /**
     * Format a percentage with a stable, compact representation.
     *
     * @param {number} percent Progress percentage.
     * @returns {string} Formatted percentage.
     */
    function formatPercent(percent) {
        percent = Math.max(0, Math.min(100, Number(percent) || 0));
        return percent.toFixed(2).replace(/\.00$/, '').replace(/(\.\d)0$/, '$1') + '%';
    }

    /**
     * Update the text percentage in the sidebar.
     *
     * @param {number} percent Progress percentage.
     */
    function updatePercentText(percent) {
        var target = document.getElementById('videolearningtool-progress-percent');
        if (target) {
            target.textContent = formatPercent(percent);
        }
    }

    /**
     * Keep the visible watched percentage monotonic during one page session.
     *
     * Live playback intentionally shows the open in-memory segment before its
     * next AJAX flush. A later successful response can therefore describe an
     * earlier snapshot and must not make the visible percentage jump backwards.
     * Rejected segment responses remain authoritative and are allowed to reset
     * the display to the persisted server value.
     *
     * @param {Object} state Mutable player state.
     * @param {number} percent Candidate percentage.
     * @param {boolean=} allowDecrease Whether a server rejection may lower it.
     * @returns {number} Percentage to render.
     */
    function monotonicPercent(state, percent, allowDecrease) {
        var previous = state ? Number(state._displayedProgressPercent) : NaN;
        percent = Math.max(0, Math.min(100, Number(percent) || 0));
        if (!allowDecrease && Number.isFinite(previous)) {
            percent = Math.max(previous, percent);
        }
        if (state) {
            state._displayedProgressPercent = percent;
        }
        return percent;
    }

    /**
     * Update the accessible progress fallback used with the interval canvas.
     *
     * @param {number} percent Progress percentage.
     */
    function updateFallbackProgress(percent, updateStatus) {
        var fallback = document.getElementById('videolearningtool-interval-progress');
        var status = document.getElementById('videolearningtool-interval-bar-status');
        var label = formatPercent(percent);
        if (fallback) {
            fallback.value = Math.max(0, Math.min(100, Number(percent) || 0));
            fallback.textContent = label;
        }
        if (status && updateStatus !== false) {
            if (/—\s*[\d.,']+\s*%$/.test(status.textContent)) {
                status.textContent = status.textContent.replace(/—\s*[\d.,']+\s*%$/, '— ' + label);
            } else {
                status.textContent = status.textContent + ' — ' + label;
            }
        }
    }

    /**
     * Update progress-related UI from an AJAX response.
     *
     * @param {Object|null} response AJAX response.
     * @param {Object} state Mutable player state.
     * @param {Object} Utils Shared utility module.
     * @param {Object} PlayerCore Shared player core module.
     * @param {Object} Log Moodle log module.
     * @returns {Object|null} The original response for promise chaining.
     */
    function updateProgress(response, state, Utils, PlayerCore, Log) {
        var percent;
        var duration;
        var intervaljson;
        if (!response) {
            return response;
        }

        percent = pickNumber(response, ['completionpercent', 'percent', 'percentage']);
        duration = pickNumber(response, ['durationseconds', 'duration']);
        intervaljson = typeof response.intervaljson === 'string' ? response.intervaljson : null;
        if (intervaljson !== null && state) {
            if (PlayerCore && typeof PlayerCore.parseIntervals === 'function') {
                var known = PlayerCore.parseIntervals(state.intervaljson || '[]', Log);
                var received = PlayerCore.parseIntervals(intervaljson, Log);
                var merged = known.concat(received).sort(function(a, b) { return a[0] - b[0]; })
                    .reduce(function(result, interval) {
                        var last = result.length ? result[result.length - 1] : null;
                        if (last && interval[0] <= last[1]) {
                            last[1] = Math.max(last[1], interval[1]);
                        } else {
                            result.push([interval[0], interval[1]]);
                        }
                        return result;
                    }, []);
                intervaljson = JSON.stringify(merged);
            }
            state.intervaljson = intervaljson;
        }


        if (duration !== null && duration > 0 && state) {
            state.configuredduration = duration;
        }

        duration = state && (state.configuredduration || state.duration) || duration;
        if (intervaljson && duration > 0 && PlayerCore && typeof PlayerCore.updateIntervalBar === 'function') {
            PlayerCore.updateIntervalBar(intervaljson, duration, Log);
        }

        var coveredNode = document.getElementById('videolearningtool-covered-seconds');
        var covered = pickNumber(response, ['uniquecoveredseconds']);
        if (state && covered !== null) {
            // A response may describe an earlier save. Only confirmed seconds contribute to this floor.
            state.confirmedCovered = Math.max(Number(state.confirmedCovered) || 0, covered);
            if (intervaljson && PlayerCore && typeof PlayerCore.parseIntervals === 'function') {
                var confirmed = PlayerCore.parseIntervals(intervaljson, Log).reduce(function(total, interval) {
                    return total + Math.max(0, interval[1] - interval[0]);
                }, 0);
                state.confirmedCovered = Math.max(state.confirmedCovered, confirmed);
            }
            covered = state.confirmedCovered;
        }
        if (percent !== null) {
            if (covered !== null && duration > 0) {
                percent = Math.max(percent, 100 * covered / duration);
            }
            percent = monotonicPercent(state, percent, response.accepted === false);
            updatePercentText(percent);
            updateFallbackProgress(percent, !intervaljson);
        }
        if (state && state.playing && state.segmentstart !== null) {
            updateLiveProgress(state, state.lasttime, Utils, PlayerCore, Log);
        } else if (coveredNode && covered !== null && Utils && typeof Utils.formatSeconds === 'function') {
            coveredNode.textContent = Utils.formatSeconds(covered);
        }

        if (Utils && typeof Utils.updateCompletionInfo === 'function') {
            Utils.updateCompletionInfo(response);
        }

        return response;
    }


    /**
     * Merge confirmed coverage, queued boundaries and the current in-memory segment.
     *
     * @param {Object} state Mutable player state.
     * @param {number} current Current media time.
     * @param {Object} PlayerCore Shared player core module.
     * @param {Object} Log Moodle log module.
     * @returns {{intervals: Array, covered: number, percent: number}} Live progress snapshot.
     */
    function buildLiveSnapshot(state, current, PlayerCore, Log) {
        var intervals = [];
        var duration = state ? Number(state.configuredduration || state.duration) || 0 : 0;
        var start;
        var end;
        var covered = 0;
        var percent = 0;
        if (PlayerCore && typeof PlayerCore.parseIntervals === 'function') {
            intervals = PlayerCore.parseIntervals((state && state.intervaljson) || '[]', Log);
        }
        if (state && state.pendingDeliveryIntervals) {
            state.pendingDeliveryIntervals.forEach(function(interval) {
                intervals.push(interval.slice());
            });
        }
        if (state && state.pendingSegmentSnapshots) {
            state.pendingSegmentSnapshots.forEach(function(snapshot) {
                intervals.push([snapshot.cursor.start, snapshot.end]);
            });
        }
        if (state && state.playing && !state.isSeeking && !state.seekblocked && duration > 0 && state.segmentstart !== null &&
                typeof state.segmentstart !== 'undefined') {
            start = Math.max(0, Number(state.segmentstart) || 0);
            end = Math.min(duration, Math.max(start, Number(current) || 0));
            if (end > start) {
                intervals.push([start, end]);
            }
        }
        intervals = intervals.map(function(seg) {
            if (!Array.isArray(seg) || seg.length < 2 || duration <= 0) {
                return null;
            }
            start = Math.max(0, Number(seg[0]) || 0);
            end = Math.min(duration, Math.max(start, Number(seg[1]) || 0));
            return end > start ? [start, end] : null;
        }).filter(function(seg) {
            return !!seg;
        }).sort(function(a, b) {
            return a[0] - b[0];
        }).reduce(function(merged, seg) {
            var last = merged.length ? merged[merged.length - 1] : null;
            if (last && seg[0] <= last[1]) {
                last[1] = Math.max(last[1], seg[1]);
            } else {
                merged.push([seg[0], seg[1]]);
            }
            return merged;
        }, []);
        intervals.forEach(function(seg) {
            covered += Math.max(0, seg[1] - seg[0]);
        });
        if (duration > 0) {
            covered = Math.min(duration, Math.max(covered, Number(state.confirmedCovered) || 0));
            percent = Math.min(100, Math.max(0, (covered / duration) * 100));
        }
        return {intervals: intervals, covered: covered, percent: percent};
    }

    /**
     * Update visible progress while the video is playing, before the next AJAX save.
     *
     * @param {Object} state Mutable player state.
     * @param {number} current Current media time.
     * @param {Object} Utils Shared utility module.
     * @param {Object} PlayerCore Shared player core module.
     * @param {Object} Log Moodle log module.
     * @param {boolean=} allowDecrease Reconcile the display after a failed seek snapshot.
     */
    function updateLiveProgress(state, current, Utils, PlayerCore, Log, allowDecrease) {
        var coveredNode;
        var snapshot;
        if (!state || !(state.configuredduration || state.duration) || !PlayerCore ||
                typeof PlayerCore.updateIntervalBar !== 'function') {
            return;
        }
        if ((state.segmentstart === null || typeof state.segmentstart === 'undefined') && !(state.pendingSegmentSnapshots || []).length && !allowDecrease) {
            return;
        }
        snapshot = buildLiveSnapshot(state, current, PlayerCore, Log);
        snapshot.percent = monotonicPercent(state, snapshot.percent, allowDecrease);
        PlayerCore.updateIntervalBar(snapshot.intervals, state.configuredduration || state.duration, Log);
        updatePercentText(snapshot.percent);
        updateFallbackProgress(snapshot.percent, false);
        coveredNode = document.getElementById('videolearningtool-covered-seconds');
        if (coveredNode && Utils && typeof Utils.formatSeconds === 'function') {
            coveredNode.textContent = Utils.formatSeconds(snapshot.covered);
        }
    }

    /**
     * Flush the watched part before a seek and remove tentative progress if the save fails.
     *
     * @param {Object} state Mutable player state.
     * @param {number} end Last position before the jump.
     * @param {Function} saveSegment Provider persistence callback.
     * @param {Object} Utils Shared utility module.
     * @param {Object} PlayerCore Shared player module.
     * @param {Object} Log Moodle log module.
     */
    function saveSeekSnapshot(state, end, saveSegment, Utils, PlayerCore, Log) {
        if (state.segmentstart === null || end <= state.segmentstart) {
            return;
        }
        Tracker.saveOpenSegmentSnapshot(state, end, saveSegment, 'seek').then(function(response) {
            updateLiveProgress(state, state.lasttime, Utils, PlayerCore, Log, !response || response.accepted === false);
        }).catch(function(error) {
            updateLiveProgress(state, state.lasttime, Utils, PlayerCore, Log, true);
            Log.debug(error);
        });
    }

    return {
        saveSeekSnapshot: saveSeekSnapshot,
        updateProgress: updateProgress,
        updateLiveProgress: updateLiveProgress,
        formatPercent: formatPercent
    };
});
