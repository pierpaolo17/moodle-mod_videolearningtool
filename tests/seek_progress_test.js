// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/* eslint-env node */
/**
 * Seek regression checks for the source and distributed AMD modules.
 *
 * Run with: node tests/seek_progress_test.js
 */
'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function deferred() {
    let resolve;
    const promise = new Promise(settle => { resolve = settle; });
    return {promise, resolve};
}

async function exercise(build) {
    const dir = path.join(__dirname, '../amd', build ? 'build' : 'src');
    const suffix = build ? '.min.js' : '.js';
    const nodes = {
        'videolearningtool-progress-percent': {},
        'videolearningtool-covered-seconds': {},
    };
    const document = {hidden: false, getElementById: name => nodes[name] || null};
    const window = {setTimeout, clearTimeout, setInterval: () => 1, clearInterval() {}};
    const modules = new Map();
    modules.set('mod_videolearningtool/core/debug', {log() {}});

    function load(name, probe = '') {
        if (modules.has(name)) {
            return modules.get(name);
        }
        let value;
        const filename = path.join(dir, name.replace('mod_videolearningtool/', '') + suffix);
        const define = (...args) => {
            const factory = args.pop();
            const dependencies = args.pop();
            if (build) {
                assert.equal(args[0], name);
            }
            value = factory(...dependencies.map(name => load(name)));
        };
        let source = fs.readFileSync(filename, 'utf8');
        if (probe) {
            assert.match(source, /init: function\(initConfig\)/);
            source = source.replace('init: function(initConfig)', probe + ', init: function(initConfig)');
        }
        vm.runInNewContext(source, {window, document, define}, {filename});
        assert.ok(value, name);
        modules.set(name, value);
        return value;
    }

    const Tracker = load('mod_videolearningtool/core/tracker');
    const State = load('mod_videolearningtool/core/state');
    const Progress = load('mod_videolearningtool/core/progress');
    const Log = {debug: error => { throw error; }};
    const Utils = {formatSeconds: String};
    let painted;
    const PlayerCore = {parseIntervals: JSON.parse, updateIntervalBar: intervals => { painted = JSON.stringify(intervals); }};
    const paint = (state, time) => Progress.updateLiveProgress(state, time, Utils, PlayerCore, Log);
    const drain = () => new Promise(resolve => setImmediate(resolve));

    const state = State.create({duration: 100, intervaljson: '[[0,10]]'});
    Tracker.openSegment(state, 10);
    paint(state, 20);
    assert.equal(nodes['videolearningtool-progress-percent'].textContent, '20%');

    const forward = deferred();
    Progress.saveSeekSnapshot(state, 20, (start, end, reason) => {
        assert.deepEqual([start, end, reason], [10, 20, 'seek']);
        return forward.promise.then(() => Progress.updateProgress({
            accepted: true, intervaljson: '[[0,20]]', uniquecoveredseconds: 20, completionpercent: 20,
        }, state, Utils, PlayerCore, Log));
    }, Utils, PlayerCore, Log);
    Tracker.openSegment(state, 60);
    paint(state, 61);
    assert.equal(nodes['videolearningtool-covered-seconds'].textContent, '21');
    assert.equal(painted, '[[0,20],[60,61]]');
    assert.equal(state.intervaljson, '[[0,10]]');
    forward.resolve();
    await drain();
    assert.equal(state.intervaljson, '[[0,20]]');

    const backward = deferred();
    Progress.saveSeekSnapshot(state, 65, (start, end, reason) => {
        assert.deepEqual([start, end, reason], [60, 65, 'seek']);
        return backward.promise.then(() => Progress.updateProgress({
            accepted: false, intervaljson: '[[0,20]]', uniquecoveredseconds: 20, completionpercent: 20,
        }, state, Utils, PlayerCore, Log));
    }, Utils, PlayerCore, Log);
    Tracker.openSegment(state, 5);
    paint(state, 6);
    assert.equal(painted, '[[0,20],[60,65]]');
    backward.resolve();
    await drain();
    assert.equal(painted, '[[0,20]]');
    assert.equal(nodes['videolearningtool-progress-percent'].textContent, '20%');

    // A queued heartbeat takes a sample just before the cursor is changed.
    // The old timestamp cannot be attached to a different segment.
    const sampled = deferred();
    const recording = State.create({duration: 100});
    Tracker.openSegment(recording, 10, 1);
    let saves = 0;
    const heartbeat = Tracker.runHeartbeat({
        state: recording,
        heartbeatInterval: 30,
        getCurrentTime: () => sampled.promise,
        saveSegment: () => { saves++; return {accepted: true}; },
    });
    await drain();
    assert.equal(recording.heartbeatPending, true);
    Tracker.openSegment(recording, 2, 1);
    sampled.resolve(41);
    assert.equal(await heartbeat, false);
    assert.equal(saves, 0);
    assert.equal(recording.segmentstart, 2);

    // Direct legacy callers can still save when they do not supply a seek predicate.
    assert.equal(await Tracker.saveHeartbeatIfDue(recording, 30, () => 32, () => {
        saves++;
        return {accepted: true};
    }, 31), true);
    assert.equal(saves, 1);
    assert.equal(recording.segmentstart, 32);

    const sent = [];
    const starts = [];
    modules.set('core/log', Log);
    modules.set('mod_videolearningtool/core/api', {
        createRequestScope: () => ({}),
        beginPlayback(config, state, time) {
            starts.push(time);
            return Promise.resolve({accepted: true});
        },
        saveSegment(config, state, start, end, reason) {
            sent.push([start, end, reason]);
            return Promise.resolve({accepted: true, intervaljson: JSON.stringify([[start, end]])});
        },
    });
    modules.set('mod_videolearningtool/core/utils', Utils);
    modules.set('mod_videolearningtool/core/player', {...PlayerCore, rememberResumePosition() {}});
    modules.set('mod_videolearningtool/core/reactions', {createState: () => ({}), setButtons() {}});
    modules.set('mod_videolearningtool/core/player/acknowledgement', {observe() {}, confirmCoverage() {}});
    for (const name of ['core/ui', 'core/player/forum', 'core/player/timed_text', 'core/player/focus_guard']) {
        modules.set('mod_videolearningtool/' + name, {});
    }
    const config = {allowseekforward: true, allowseekbackward: true};
    let videoTime = 10;
    const youtube = load('mod_videolearningtool/player', 'probe: function(fake, settings) {' +
        'player = fake; config = settings; state.duration = 100;' +
        'return {state: state, start: startCurrentSegment, poll: handleSeekByPolling,' +
        'read: getCurrentVideoTime, boundary: getTrackedVideoTime}; }')
        .probe({getCurrentTime: () => videoTime}, config);
    youtube.start();
    videoTime = 60;
    assert.equal(youtube.read(), 60);
    assert.equal(youtube.boundary(), 10);
    youtube.poll();
    assert.equal(youtube.state.segmentstart, 60);
    youtube.state.lastSeekPollAt = Date.now() - 5000;
    videoTime = 65;
    youtube.poll();
    videoTime = 7;
    youtube.poll();
    assert.equal(youtube.state.segmentstart, 7);
    await drain();
    assert.deepEqual(sent.splice(0), [[60, 65, 'seek']]);

    const events = {};
    const media = {
        currentTime: 5, paused: false, seeking: false, duration: 100, playbackRate: 1,
        addEventListener(name, callback) { events[name] = callback; },
    };
    const html5 = load('mod_videolearningtool/html5_player', 'probe: function(fake, settings) {' +
        'media = fake; config = settings; state.duration = 100;' +
        'attachTrackingEvents(); return state; }').probe(media, config);
    Tracker.openSegment(html5, 5);
    Tracker.syncTime(html5, 10);
    media.seeking = true;
    media.currentTime = 70;
    events.seeking();
    media.currentTime = 55;
    events.seeking();
    assert.equal(html5.segmentstart, 5);
    assert.deepEqual(sent, []);
    media.seeking = false;
    events.seeked();
    await drain();
    assert.equal(html5.segmentstart, 55);
    assert.deepEqual(sent.splice(0), [[5, 10, 'seek']]);

    // Play can occur while a seek is still settling, before any cursor exists.
    await Tracker.closeAndSaveSegment(html5, () => 55, () => ({accepted: true}), 'pause', true);
    media.seeking = true;
    media.currentTime = 80;
    events.seeking();
    events.play();
    assert.deepEqual(starts, []);
    media.seeking = false;
    events.seeked();
    await drain();
    assert.deepEqual(starts, [80]);
    assert.equal(html5.segmentstart, 80);

    // Vimeo may emit timeupdate and multiple seeking events before seeked.
    const vimeo = load('mod_videolearningtool/vimeo_player', 'probe: function(fake, settings) {' +
        'player = fake; config = settings; state.duration = 100;' +
        'return {state: state, seek: rememberVimeoUserSeek, progress: handleVimeoTime, read: getCurrentVideoTime}; }')
        .probe({getCurrentTime: () => Promise.resolve(70)}, config);
    Tracker.openSegment(vimeo.state, 5);
    Tracker.syncTime(vimeo.state, 10);
    assert.equal(vimeo.seek(70).previous, 10);
    vimeo.progress(70, 1, 100);
    assert.equal(vimeo.state.lasttime, 10);
    assert.equal(vimeo.seek(50).previous, 10);
    assert.equal(await vimeo.read(), 10);
    assert.equal(vimeo.state.segmentstart, 5);
    assert.deepEqual(sent, []);
}

(async() => {
    await exercise(false);
    await exercise(true);
    console.log('Seek progress and heartbeat regression checks passed for source and distributed AMD.');
})().catch(error => {
    console.error(error);
    process.exitCode = 1;
});
