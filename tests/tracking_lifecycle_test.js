#!/usr/bin/env node
/* Production AMD regressions with deterministic provider/AJAX/time doubles.
 * No Moodle database, live provider or browser acceptance is claimed here.
 * Run: node tests/tracking_lifecycle_test.js [--build]
 */
const assert = require('assert');
const fs = require('fs');
const path = require('path');
const vm = require('vm');
const root = process.env.VLT_TRACKING_BASELINE_ROOT || path.resolve(__dirname, '..');
const built = process.argv.includes('--build');
const pause = () => new Promise(setImmediate);
const json = value => JSON.parse(JSON.stringify(value));
function deferred() {
    let resolve;
    const promise = new Promise(r => { resolve = r; });
    return {promise, resolve};
}
function harness() {
    let now = 100000;
    let id = 0;
    const modules = new Map();
    const listeners = {};
    const timers = new Map();
    const requests = [];
    const nodes = new Map();
    const document = {
        hidden: false,
        addEventListener: (name, fn) => { (listeners[name] ||= []).push(fn); },
        removeEventListener: (name, fn) => { listeners[name] = (listeners[name] || []).filter(x => x !== fn); },
        getElementById: name => nodes.get(name) || null,
        querySelector: () => null,
        hasFocus: () => true
    };
    const window = {
        setInterval: fn => { timers.set(++id, fn); return id; },
        clearInterval: key => timers.delete(key),
        setTimeout: fn => { timers.set(++id, fn); return id; },
        clearTimeout: key => timers.delete(key),
        addEventListener: document.addEventListener,
        removeEventListener: document.removeEventListener,
        crypto: {getRandomValues: a => { a[0] = 0; return a; }},
        localStorage: {setItem() {}, getItem() { return null; }}
    };
    const Clock = class extends Date { static now() { return now; } };
    const noop = () => {};
    const log = {debug: noop, log: noop};
    const core = {parseIntervals: v => JSON.parse(v), updateIntervalBar: noop,
        configureStatus: noop, setButtons: noop, showBlockedForwardSeekNotice: noop};
    const stubs = {
        'core/log': log,
        'mod_videolearningtool/core/debug': log,
        'mod_videolearningtool/core/api/validator': {normaliseMethodName: v => v, validateArgs: (m, a) => a},
        'mod_videolearningtool/core/api/retry': {MAX_RETRIES: 0, normalizeRetryCount: () => 0},
        'mod_videolearningtool/core/api/error': {isBrowserOffline: () => false, classifyAjaxError: () => 'unknown'},
        'mod_videolearningtool/core/session': {uuid: () => String(++id).padStart(32, '0')},
        'mod_videolearningtool/core/api/transport': {send: (method, args) => {
            requests.push({method, args: json(args)});
            return Promise.resolve({accepted: true});
        }},
        'mod_videolearningtool/core/utils': {formatSeconds: n => String(n), updateCompletionInfo: noop},
        'mod_videolearningtool/core/ui': {},
        'mod_videolearningtool/core/reactions': {createState: () => ({}), setButtons: noop},
        'mod_videolearningtool/core/player': core,
        'mod_videolearningtool/core/player/forum': {},
        'mod_videolearningtool/core/player/timed_text': {}
    };
    const context = vm.createContext({console, Promise, Number, Date: Clock, window, document,
        CustomEvent: class { constructor(type) { this.type = type; } },
        navigator: {onLine: true}, YT: {PlayerState: {PLAYING: 1, PAUSED: 2, ENDED: 0}}, setTimeout, clearTimeout});
    function load(name) {
        if (modules.has(name)) return modules.get(name);
        if (stubs[name]) return stubs[name];
        const rel = name.replace('mod_videolearningtool/', '');
        let source = fs.readFileSync(path.join(root, 'amd', built ? 'build' : 'src', rel + (built ? '.min.js' : '.js')), 'utf8');
        // Expose private provider entrypoints only in this VM; shipped AMD stays unchanged.
        if (rel === 'player') {
            source = source.replace(/\binit\s*:\s*function\s*\(/, `
                testSetup: function(c, p) { config = c; player = p; },
                testState: state, testStart: startCurrentSegment,
                testSetFocus: function(guard) { focusGuard = guard; },
                testEvent: onPlayerStateChange, testLifecycle: installGlobalListeners,
                testReplay: replayFragment,
                init: function (`);
        }
        if (rel === 'vimeo_player') {
            source = source.replace(/\binit\s*:\s*function\s*\(/, `
                testSetup: function(c, p) { config = c; player = p; },
                testReplay: replayVimeoFragment,
                init: function (`);
        }
        context.define = (...args) => {
            if (typeof args[0] === 'string') args.shift();
            const deps = args[0];
            const factory = args[1];
            modules.set(name, factory(...deps.map(load)));
        };
        vm.runInContext(source, context, {filename: rel + '.js'});
        return modules.get(name);
    }
    const resume = load('mod_videolearningtool/core/player/resume');
    core.rememberResumePosition = resume.remember;
    core.resolveResumePosition = resume.resolve;
    return {load, stubs, requests, timers, nodes, document, window, core,
        time: value => { now = value; }, emit: name => (listeners[name] || []).slice().forEach(fn => fn()),
        observerCount: () => /IntersectionObserver/.test(fs.readFileSync(path.join(root, 'amd/src/core/player/focus_guard.js'), 'utf8'))};
}
async function boundaryRace() {
    const h = harness();
    const t = h.load('mod_videolearningtool/core/tracker');
    const api = h.load('mod_videolearningtool/core/api');
    const state = {segmentstart: null, sessionid: 'browser1'};
    const response = deferred();
    const calls = [];
    let current = 30;
    t.openSegment(state, 0, 100, 1);
    const heartbeat = t.saveHeartbeatIfDue(state, 30, () => current, (a, b) => {
        calls.push([a, b]); return response.promise;
    }, 130);
    await pause();
    current = 31;
    const closed = t.closeAndSaveSegment(state, () => current, (a, b, reason) => {
        calls.push([a, b, reason]); return Promise.resolve({accepted: true});
    }, 'pause', true);
    assert.strictEqual(state.playing, false, 'pause detaches the segment immediately');
    current = 0; // A provider reset after the event must not change the captured end.
    const restart = api.beginPlayback({cmid: 47}, state, 31);
    await pause();
    assert.strictEqual(h.requests.length, 0, 'resume cannot overtake the final segment');
    response.resolve({accepted: true});
    assert.strictEqual(await heartbeat, true);
    assert.strictEqual(await closed, true);
    await restart;
    assert.deepStrictEqual(calls, [[0, 30], [30, 31, 'pause']], 'pending heartbeat must not be charged twice');
    assert.strictEqual(state.segmentstart, null, 'late success never reopens a paused segment');
    assert.strictEqual(h.requests[0].method, 'mod_videolearningtool_start_playback');
    t.openSegment(state, 31, 131, 1);
    await t.saveCurrentProgress(state, () => 40, (a, b, reason) => {
        assert.deepStrictEqual([a, b, reason], [31, 40, 'note']); return {accepted: true};
    }, 'note', true);
    assert.strictEqual(state.segmentstart, 40);
}
async function rejectionAndNewSegment() {
    const h = harness();
    const t = h.load('mod_videolearningtool/core/tracker');
    const state = {segmentstart: null};
    t.openSegment(state, 10, 100, 1);
    assert.strictEqual(await t.saveHeartbeatIfDue(state, 30, () => 40, () => ({accepted: false}), 130), false);
    assert.strictEqual(state.segmentstart, 10, 'rejected heartbeat cannot discard the open range');
    const response = deferred();
    const pending = t.saveHeartbeatIfDue(state, 30, () => 40, () => response.promise, 130);
    await pause();
    t.openSegment(state, 5, 131, 1); // Seek/rewatch while the old response is in flight.
    response.resolve({accepted: true});
    await pending;
    assert.strictEqual(state.segmentstart, 5, 'late heartbeat cannot overwrite a new seek/rewatch');
    h.document.hidden = true;
    assert.strictEqual(t.shouldSaveHeartbeat(state, 30, 200), false, 'hidden time cannot be credited');
}
async function tabPauseAndScroll() {
    const h = harness();
    const t = h.load('mod_videolearningtool/core/tracker');
    const fg = h.load('mod_videolearningtool/core/player/focus_guard');
    const state = {segmentstart: null, sessionid: 'browser1'};
    let current = 157;
    const saved = [];
    t.openSegment(state, 10, 100, 1);
    t.installLifecycleHandlers({state,
        closeSegment: reason => t.closeAndSaveSegment(state, () => current, (a, b, why) => {
            saved.push([a, b, why]); return {accepted: true};
        }, reason, true)});
    const guard = fg.create({state, config: {cmid: 47, integrityindicatorsenabled: true}, getCurrentTime: () => current});
    guard.setPlaying(true);
    h.emit('scroll');
    await pause();
    assert.strictEqual(state.playing, true);
    assert.strictEqual(saved.length, 0, 'scroll does not close the watched segment');
    assert.strictEqual(h.requests.length, 0, 'scroll records no integrity signal');
    assert.strictEqual(h.observerCount(), false, 'viewport changes have no observer');
    h.document.hidden = true;
    h.emit('visibilitychange');
    current = 0;
    await state._segmentSaveQueue;
    assert.deepStrictEqual(saved, [[10, 157, 'tab']], 'the full pre-hide range is retained');
    assert.strictEqual(state.playing, false);
    guard.destroy();
}
async function strictFocusBoundary() {
    const h = harness();
    const t = h.load('mod_videolearningtool/core/tracker');
    const api = h.load('mod_videolearningtool/core/api');
    const focus = h.load('mod_videolearningtool/core/player/focus_guard');
    const state = {sessionid: 'strict', duration: 100, intervaljson: '[[0,20]]', segmentstart: null};
    const config = {cmid: 47, duration: 100, focuslosspolicy: 'strict', pauseonfocusloss: true, focuslossgracems: 5000};
    const saved = [];
    let pauses = 0, current = 20, focused = true;
    const iframe = {tagName: 'IFRAME'};
    h.document.hasFocus = () => focused;
    h.document.activeElement = iframe;
    h.document.querySelector = s => s.endsWith('-wrap') ? {contains: n => n === iframe} : null;
    const guard = focus.create({state, config, getCurrentTime: () => current, pause: () => { pauses++; },
        saveSegment: (a, b, why) => { saved.push([a, b, why]); return {accepted: true}; }});
    t.openSegment(state, 20, 100, 1);
    guard.setPlaying(true);
    h.emit('blur'); // Parent window blur on a click inside the still-focused YouTube iframe.
    h.time(106000);
    guard.checkStrictFocus();
    assert.strictEqual(pauses, 0);
    focused = false; current = 26;
    guard.checkStrictFocus(); // No additional parent blur event when switching monitors.
    h.time(110999);
    guard.checkStrictFocus();
    assert.strictEqual(pauses, 0);
    focused = true;
    h.emit('focus');
    assert.strictEqual(pauses, 0, 'return within grace');
    focused = false; current = 31;
    h.emit('blur');
    const pending = api.beginPlayback(config, state, current);
    h.time(118000);
    current = 39;
    guard.checkStrictFocus();
    assert.strictEqual(pauses, 1);
    assert.strictEqual(await pending, null, 'a stale playback handshake cannot start a segment');
    await state._segmentSaveQueue;
    assert.deepStrictEqual(saved, [[20, 36, 'focuspause']], 'a delayed timer cannot credit beyond the five-second grace');
    assert.strictEqual(t.openSegment(state, 99, 118, 1), null);
    assert.strictEqual(state.segmentstart, null);
    assert.strictEqual(t.shouldSaveHeartbeat(state, 5, 200), false);
    assert.strictEqual(guard.mayAnnounceEnd(36), false);
    assert.strictEqual(guard.setPlaying(true), false, 'provider restart while unfocused');
    guard.setPlaying(false);
    focused = true; h.emit('focus');
    assert.strictEqual(state.focusSuspended, true, 'focus alone cannot restart playback');
    assert.strictEqual(guard.setPlaying(true), true);
    assert.deepStrictEqual(JSON.parse(state.intervaljson), [[0, 20]]);
    assert.strictEqual(guard.mayAnnounceEnd(36), false, 'resume position is insufficient');
    assert.strictEqual(guard.mayAnnounceEnd(99.1), true, 'saved final interval');
    t.openSegment(state, 36, 118, 1);
    current = 40;
    h.document.hidden = true;
    h.emit('visibilitychange');
    assert.strictEqual(pauses, 2, 'tab hiding pauses immediately');
    await state._segmentSaveQueue;
    assert.deepStrictEqual(saved[1], [36, 40, 'focuspause']);
    assert.strictEqual(guard.mayAnnounceEnd(100), false, 'background ended callback');
    guard.destroy();
}
async function youtubeStrictEnded() {
    const h = harness();
    let time = 20, focused = true, notices = 0, pauses = 0;
    h.document.hasFocus = () => focused;
    h.stubs['mod_videolearningtool/core/ui'].notifyVideoEnded = () => { notices++; };
    const youtube = h.load('mod_videolearningtool/player');
    const config = {cmid: 47, duration: 100, pauseonfocusloss: true, focuslosspolicy: 'strict', focuslossgracems: 0};
    youtube.testSetup(config, {getDuration: () => 100, getCurrentTime: () => time,
        getPlaybackRate: () => 1, getPlayerState: () => 1});
    const state = youtube.testState;
    state.sessionid = 'test-youtube-strict';
    state.intervaljson = '[[0,20]]';
    const guard = h.load('mod_videolearningtool/core/player/focus_guard').create({
        config, state, getCurrentTime: () => time, pause: () => { pauses++; },
        saveSegment: () => ({accepted: true})
    });
    youtube.testSetFocus(guard);
    youtube.testEvent({data: 1});
    await pause();
    focused = false; time = 24;
    guard.checkStrictFocus();
    time = 100;
    youtube.testEvent({data: 0});
    await pause();
    assert.strictEqual(pauses, 1);
    assert.strictEqual(notices, 0, 'a late provider ENDED cannot enable the confirmation');
    assert.strictEqual(state.segmentstart, null);
    focused = true; time = 95;
    youtube.testEvent({data: 1});
    await pause();
    h.time(105000); // Five seconds of normal playback from 95 to the end.
    time = 100;
    h.stubs['mod_videolearningtool/core/api/transport'].send = () =>
        Promise.resolve({accepted: true, intervaljson: '[[0,24],[95,100]]'});
    youtube.testEvent({data: 0});
    await pause();
    assert.strictEqual(notices, 1, 'a saved final interval enables confirmation after resuming');
    guard.destroy();
}
async function configuredEndDuringCredits() {
    const h = harness();
    const provider = h.load('mod_videolearningtool/player');
    const ack = h.load('mod_videolearningtool/core/player/acknowledgement');
    const config = {cmid: 47, duration: 585, ackendpending: true, trackingenabled: true};
    let current = 580, writes = 0, emitted = 0;
    const pending = deferred();
    const checkbox = {disabled: true, removeAttribute() {}};
    const button = {disabled: true};
    let listener;
    const form = {dataset: {}, addEventListener(name, fn) { listener = fn; },
        dispatchEvent() { emitted++; if (listener) listener(); }};
    h.nodes.set('videolearningtool-acknowledgement-form', form);
    h.nodes.set('check', checkbox);
    h.nodes.set('submit', button);
    ack.init({formid: 'videolearningtool-acknowledgement-form', checkboxid: 'check', buttonid: 'submit'});
    provider.testSetup(config, {getDuration: () => 600, getCurrentTime: () => current,
        getPlaybackRate: () => 1, getPlayerState: () => 1});
    h.stubs['mod_videolearningtool/core/api/transport'].send = (method, args) => {
        if (method !== 'mod_videolearningtool_save_segment') return Promise.resolve({accepted: true});
        writes++;
        assert.strictEqual(args.videotimeend, 585);
        assert.strictEqual(args.endreason, 'heartbeat');
        return writes === 1 ? Promise.resolve({accepted: false, intervaljson: '[[0,585]]'}) : pending.promise;
    };
    provider.testState.sessionid = 'configured-end-test';
    provider.testEvent({data: 1});
    await pause();
    const poll = h.timers.get(provider.testState.heartbeatid);
    for (let second = 1; second <= 10; second++) {
        current = 580 + second;
        h.time(100000 + second * 1000);
        poll();
        await pause();
        if (second < 5) assert.strictEqual(writes, 0);
        if (second >= 5 && second < 10) assert.strictEqual(writes, 1);
        assert.strictEqual(checkbox.disabled, true);
    }
    assert.strictEqual(writes, 2, 'retry follows an unconfirmed save');
    poll();
    assert.strictEqual(writes, 2, 'one in-flight boundary save');
    pending.resolve({accepted: true, intervaljson: '[[580,585]]'});
    await pause();
    assert.strictEqual(emitted, 1);
    assert.strictEqual(checkbox.disabled, false);
    assert.strictEqual(button.disabled, false);
    assert.strictEqual(checkbox.checked, undefined, 'learner must still tick the box');
    assert.strictEqual(provider.testState.playing, true, 'credits keep playing');
    poll();
    await pause();
    assert.strictEqual(writes, 2);
}
async function configuredEndScopeAndSeek() {
    const h = harness();
    const ack = h.load('mod_videolearningtool/core/player/acknowledgement');
    const t = h.load('mod_videolearningtool/core/tracker');
    const config = {duration: 585, ackendpending: true};
    const state = {};
    let saves = 0;
    const save = () => { saves++; return Promise.resolve({accepted: true}); };
    t.openSegment(state, 580, 100, 1);
    for (const key of ['focusSuspended', 'seekblocked', 'isSeeking']) {
        state[key] = true;
        ack.observe(config, state, 585, save);
        state[key] = false;
    }
    h.document.hidden = true;
    ack.observe(config, state, 585, save);
    h.document.hidden = false;
    ack.observe({...config, ackendpending: false}, state, 585, save);
    assert.strictEqual(state.ackSavePending, undefined);
    const waiting = deferred();
    state._segmentSaveQueue = waiting.promise;
    ack.observe(config, state, 585, save);
    t.openSegment(state, 100, 101, 1);
    waiting.resolve();
    await pause();
    assert.strictEqual(saves, 0, 'a crossed threshold cannot be applied to a different segment');
    const form = {dataset: {}, dispatchEvent() {}};
    h.nodes.set('videolearningtool-acknowledgement-form', form);
    for (const evidence of [null, '[]', 'invalid', '[[0,584.7]]', '[[585,585]]', '[[585,600]]']) {
        ack.confirmCoverage(config, evidence, false);
        assert.strictEqual(form.dataset.acknowledgementReady, undefined);
    }
    ack.confirmCoverage(config, '[[580,584.7]]', true);
    assert.strictEqual(form.dataset.acknowledgementReady, '1', 'preserve natural-end tolerance');
}
async function focusPolicyScope() {
    for (const [policy, enabled, grace, expected] of [
        ['strict', true, 0, 1], ['strict', true, 12000, 0],
        ['hiddenonly', true, 0, 1], ['strict', false, 0, 0], ['exception', true, 0, 0]
    ]) {
        const h = harness();
        let pauses = 0, focused = true;
        h.document.hasFocus = () => focused;
        const guard = h.load('mod_videolearningtool/core/player/focus_guard').create({
            state: {}, config: {focuslosspolicy: policy, pauseonfocusloss: enabled, focuslossgracems: grace,
                focuswindowpause: policy !== 'exception'},
            pause: () => { pauses++; }
        });
        guard.setPlaying(true);
        focused = false;
        h.emit('blur');
        h.time(105000);
        guard.checkStrictFocus();
        assert.strictEqual(pauses, expected);
        if (policy !== 'strict' || !enabled) assert.strictEqual(guard.mayAnnounceEnd(0), true);
        guard.destroy();
    }
}
async function randomPause() {
    const h = harness();
    const t = h.load('mod_videolearningtool/core/tracker');
    const fg = h.load('mod_videolearningtool/core/player/focus_guard');
    const state = {segmentstart: null, intervaljson: '[[0,30]]'};
    const saved = [];
    t.openSegment(state, 30, 100, 1);
    const guard = fg.create({state, config: {randomfocuspauses: true, randompauseminseconds: 60,
        randompausemaxseconds: 60}, pause: () => t.closeAndSaveSegment(state, () => 90,
        (a, b, why) => { saved.push([a, b, why]); return {accepted: true}; }, 'pause', true)});
    guard.setPlaying(true);
    // Watchdog is the first timer; the random deadline is the last registered timer.
    Array.from(h.timers.values()).at(-1)();
    await state._segmentSaveQueue;
    assert.deepStrictEqual(saved, [[30, 90, 'pause']]);
    assert.strictEqual(state.intervaljson, '[[0,30]]');
    t.openSegment(state, 90, 160, 1);
    assert.strictEqual(state.intervaljson, '[[0,30]]', 'resume preserves the acknowledged earlier intervals');
    guard.destroy();
}
async function focusRewindAndResume() {
    for (const accepted of [true, false]) {
        const h = harness();
        let focused = true, time = 20;
        h.document.hasFocus = () => focused;
        const state = {intervaljson: '[[0,20]]', segmentstart: null};
        const track = h.load('mod_videolearningtool/core/tracker');
        const pending = deferred();
        const seeks = [];
        const guard = h.load('mod_videolearningtool/core/player/focus_guard').create({
            state, config: {focuswindowpause: true, pauseonfocusloss: true, focuslosspolicy: 'hiddenonly',
                focuslossgracems: 5000}, getCurrentTime: () => time, pause() {},
            saveSegment: (a, b) => { assert.deepStrictEqual([a, b], [20, 33]); return pending.promise; },
            rewind: target => seeks.push(target)
        });
        track.openSegment(state, 20, 100, 1);
        guard.setPlaying(true);
        focused = false; time = 28;
        h.emit('blur');
        h.time(110000); time = 39;
        guard.checkStrictFocus();
        focused = true;
        h.emit('focus');
        assert.strictEqual(guard.setPlaying(true), false);
        pending.resolve({accepted});
        await pause();
        assert.deepStrictEqual(seeks, [accepted ? 28 : 20]);
        assert.strictEqual(guard.setPlaying(true), true);
        guard.destroy();
    }
    const h = harness(), resume = h.load('mod_videolearningtool/core/player/resume');
    const config = {resumeposition: 599, resumestoragekey: 'scoped', allowseekforward: false};
    const hints = new Map();
    h.window.localStorage = {getItem: k => hints.get(k) || null, setItem: (k, v) => hints.set(k, v)};
    resume.remember(config, 592);
    assert.strictEqual(resume.resolve(config, 585), 592);
    resume.remember(config, 46);
    assert.strictEqual(resume.resolve(config, 585), 46);
    config.resumemodified = 101;
    assert.strictEqual(resume.resolve(config, 585), 599);
    config.resumeenabled = false;
    assert.strictEqual(resume.resolve(config, 585), 0);
}
async function personalItemClickTime() {
    for (const [module, item, time] of [['notes', 'note', 590], ['bookmarks', 'bookmark', 595]]) {
        const h = harness();
        let click, position = time;
        const noop = () => {};
        const requests = [];
        const flush = deferred();
        const button = {
            setAttribute: noop, removeAttribute: noop, classList: {add: noop, remove: noop, toggle: noop},
            addEventListener(event, handler) { if (event === 'click') click = handler; }
        };
        h.nodes.set('videolearningtool-' + item + '-save', button);
        h.nodes.set('videolearningtool-' + item + '-input', {value: 'Observation', addEventListener: noop});
        h.nodes.set('videolearningtool-bookmarks-list', {addEventListener: noop});
        h.load('mod_videolearningtool/core/player/' + module).installHandler({
            config: {studentnotesenabled: true, bookmarksenabled: true, cmid: 47},
            state: {sessionid: 'timeline'},
            Utils: {safeInt: (v, fallback) => Number(v) || fallback},
            Api: {call(method, args) { requests.push([method, args.videotime]); return Promise.resolve({}); }},
            getCurrentVideoTime: () => Promise.resolve(position),
            saveCurrentProgress(reason) { assert.strictEqual(reason, item); return flush.promise; },
            showStatusMessage: noop
        });
        click({preventDefault: noop});
        position = 599;
        await pause();
        assert.deepStrictEqual(requests, []);
        flush.resolve({accepted: true, savedvideotimeend: 585});
        await pause();
        assert.deepStrictEqual(requests, [['mod_videolearningtool_save_' + item, time]]);
    }
}
async function vimeoReplayStorage() {
    const h = harness(), removed = [], seeks = [];
    const key = 'videolearningtool:lastposition:fixture';
    h.window.localStorage = {removeItem: name => removed.push(name)};
    const provider = h.load('mod_videolearningtool/vimeo_player');
    const pending = deferred(); // The previous resume hint must be gone while the SDK seek is pending.
    provider.testSetup({resumestoragekey: key}, {
        setCurrentTime: target => { seeks.push(target); return pending.promise; }
    });
    provider.testReplay(42, 48, 'fixture');
    assert.deepStrictEqual(removed, [key]);
    assert.deepStrictEqual(seeks, [42]);
}
async function durationAndStaleResponses() {
    const h = harness();
    const adapter = h.load('mod_videolearningtool/core/adapter');
    const progress = h.load('mod_videolearningtool/core/progress');
    const state = {configuredduration: 1172, duration: 1172, intervaljson: '[[0,96]]'};
    assert.strictEqual(adapter.getDuration(state, () => 2344), 2344, 'provider owns the player timeline');
    progress.updateProgress({accepted: true, intervaljson: '[[0,32]]'}, state, {}, h.core, {});
    assert.strictEqual(state.intervaljson, '[[0,96]]', 'out-of-order responses cannot shrink known coverage');
    h.nodes.set('videolearningtool-progress-percent', {});
    state.segmentstart = 96;
    state.playing = true;
    progress.updateLiveProgress(state, 96, {}, h.core, {});
    assert.strictEqual(h.nodes.get('videolearningtool-progress-percent').textContent, '8.19%');
    state.playing = false;
    state.segmentstart = null;
    h.nodes.set('videolearningtool-covered-seconds', {});
    progress.updateProgress({accepted: false, uniquecoveredseconds: 0, completionpercent: 0, intervaljson: '[]'},
        state, {formatSeconds: String}, h.core, {});
    assert.strictEqual(h.nodes.get('videolearningtool-covered-seconds').textContent, '96');
    assert.strictEqual(h.nodes.get('videolearningtool-progress-percent').textContent, '8.19%');
}
async function youtubeHeartbeat() {
    const h = harness();
    const provider = h.load('mod_videolearningtool/player');
    let current = 0;
    const fakePlayer = {getCurrentTime: () => current, getDuration: () => 1172,
        getPlaybackRate: () => 1, getPlayerState: () => 1};
    provider.testSetup({cmid: 47, duration: 1172, allowseekforward: false}, fakePlayer);
    provider.testState.sessionid = 'browser1';
    provider.testState.intervaljson = '[]';
    provider.testStart();
    const poll = Array.from(h.timers.values())[0];
    for (let second = 1; second <= 440; second++) {
        current = second;
        h.time(100000 + second * 1000);
        poll();
        await pause();
    }
    provider.testEvent({data: 2});
    await provider.testState._segmentSaveQueue;
    const segments = h.requests.filter(x => x.method === 'mod_videolearningtool_save_segment').map(x => x.args);
    assert.ok(segments.length >= 14, 'natural no-forward-seek playback still sends heartbeats');
    assert.strictEqual(segments[0].videotimestart, 0);
    assert.strictEqual(segments.at(-1).videotimeend, 440);
    segments.forEach((s, i) => {
        assert.ok(s.videotimeend - s.videotimestart <= 31, 'no starvation-sized segment reaches the strict server ledger');
        if (i) assert.strictEqual(s.videotimestart, segments[i - 1].videotimeend, 'coverage stays contiguous');
    });
}
async function programmaticSeekStateEvents() {
    for (const event of ['playing', 'paused', 'ended', 'destroyed']) {
        const h = harness();
        const tracker = h.load('mod_videolearningtool/core/tracker');
        const state = {playing: event !== 'playing'};
        tracker.markProgrammaticSeek(state);
        tracker.setTrackerState(state, event, {reason: 'later-provider-event'});
        const token = tracker.getTransitionToken(state);
        assert.strictEqual(tracker.consumeProgrammaticSeek(state, 25), true);
        assert.strictEqual(tracker.getTrackerState(state), event, 'seek completion cannot replace a later ' + event + ' event');
        assert.strictEqual(tracker.getTransitionToken(state), token, 'consumption cannot add a stale state transition');
        assert.strictEqual(state.playing, event === 'playing');
        assert.strictEqual(state.isSeeking, false);
        assert.strictEqual(state.lasttime, 25);
        assert.strictEqual(tracker.consumeProgrammaticSeek(state, 26), false, 'a seek is consumed once');
    }
    for (const playing of [false, true]) {
        const h = harness();
        const tracker = h.load('mod_videolearningtool/core/tracker');
        const state = {playing};
        tracker.markProgrammaticSeek(state);
        assert.strictEqual(tracker.consumeProgrammaticSeek(state, 25), true);
        assert.strictEqual(state.playing, playing, 'pending seeks retain the previous fallback without a newer provider event');
        assert.strictEqual(state.isSeeking, false);
    }
}
async function youtubeReportReplay() {
    for (const tracking of [false, true]) {
        for (const penalty of [50, 75, 100]) {
            const h = harness();
            const provider = h.load('mod_videolearningtool/player');
            let current = 100;
            let rate = 1;
            const seeks = [], rates = [];
            const fake = {getCurrentTime: () => current, getDuration: () => 1172,
                getPlaybackRate: () => rate, getPlayerState: () => 1,
                seekTo: target => {seeks.push(target); current = target;},
                setPlaybackRate: value => {rates.push(value); rate = value;},
                playVideo: () => provider.testEvent({data: 1}), pauseVideo: () => provider.testEvent({data: 2})};
            provider.testSetup({cmid: 47, duration: 1172, trackingenabled: tracking,
                allowseekforward: false, blockedseekplaybackrate: penalty, intervaljson: '[]'}, fake);
            provider.testState.sessionid = 'report-replay-fixture';
            provider.testReplay(100, 160, true);
            await pause();
            assert.strictEqual(provider.testState.playing, true);
            const poll = h.timers.get(provider.testState.heartbeatid);
            for (let second = 1; second <= 35; second++) {
                current = 100 + second;
                h.time(100000 + second * 1000);
                poll();
                await pause();
                assert.strictEqual(provider.testState.playing, true, 'polling must preserve the later PLAYING event');
            }
            provider.testEvent({data: 2});
            await provider.testState._segmentSaveQueue;
            assert.deepStrictEqual(seeks, [100], 'normal fragment playback cannot bounce back to its opening seconds');
            assert.deepStrictEqual(rates, [], 'the blocked-seek rate is irrelevant without a forbidden seek');
            assert.strictEqual(rate, 1);
            assert.strictEqual(provider.testState.playing, false, 'a real pause must remain effective');
            if (tracking) {
                const segments = h.requests.filter(x => x.method === 'mod_videolearningtool_save_segment').map(x => x.args);
                assert.ok(segments.length >= 2, 'learner replay still sends heartbeats and a final pause');
                assert.strictEqual(segments[0].videotimestart, 100);
                assert.strictEqual(segments.at(-1).videotimeend, 135);
                segments.forEach((segment, index) => {
                    if (index) assert.strictEqual(segment.videotimestart, segments[index - 1].videotimeend);
                });
            } else {
                assert.deepStrictEqual(h.requests, [], 'staff replay creates no learner telemetry');
            }
        }
    }
}
async function youtubeForbiddenSeekAfterReplay() {
    const h = harness();
    const provider = h.load('mod_videolearningtool/player');
    let current = 100, rate = 1;
    const seeks = [], rates = [];
    const fake = {getCurrentTime: () => current, getDuration: () => 1172,
        getPlaybackRate: () => rate, getPlayerState: () => 1,
        seekTo: target => {seeks.push(target); current = target;},
        setPlaybackRate: value => {rates.push(value); rate = value;},
        playVideo: () => provider.testEvent({data: 1})};
    provider.testSetup({cmid: 47, duration: 1172, trackingenabled: true,
        allowseekforward: false, blockedseekplaybackrate: 50, intervaljson: '[]'}, fake);
    provider.testState.sessionid = 'forbidden-seek-fixture';
    provider.testReplay(100, 160, true);
    await pause();
    const poll = h.timers.get(provider.testState.heartbeatid);
    for (let second = 1; second <= 5; second++) {
        current = 100 + second;
        h.time(100000 + second * 1000);
        poll();
        await pause();
    }
    assert.deepStrictEqual(rates, []);
    provider.testState.intervaljson = '[[0,105],[200,220]]';
    current = 500;
    h.time(106000);
    poll();
    await provider.testState._segmentSaveQueue;
    assert.deepStrictEqual(seeks, [100, 105], 'a forbidden jump returns to the preceding position despite later historical coverage');
    assert.ok(rates.length > 0 && rates.every(value => value === 0.5), 'genuine violations still apply the configured recovery');
    const segments = h.requests.filter(x => x.method === 'mod_videolearningtool_save_segment').map(x => x.args);
    assert.ok(segments.length > 0);
    segments.forEach(segment => assert.ok(segment.videotimeend <= 105, 'the skipped gap is never credited'));
}
async function queuedHeartbeatRecovery() {
    const h = harness();
    const prefix = 'mod_videolearningtool/';
    const config = {trackingenabled: true, deliverykey: 'learner-video', cmid: 47, heartbeatinterval: 5};
    const state = {sessionid: 'tab', duration: 100, intervaljson: '[[0,5]]', playing: true, segmentstart: 10};
    const storage = new Map();
    h.window.localStorage = {
        get length() { return storage.size; }, key: i => [...storage.keys()][i],
        setItem: (k, v) => storage.set(k, v), getItem: k => storage.get(k), removeItem: k => storage.delete(k)
    };
    h.stubs[prefix + 'core/api/error'].getDeliveryFailureCause = () => 'network';
    config.reportDeliveryFailure = () => {};
    const sent = [], confirmations = [];
    const method = 'mod_videolearningtool_save_segment';
    const args = {cmid: 47, sessionid: 'tab', requestid: 'same-request', endreason: 'heartbeat',
        videotimestart: 5, videotimeend: 10, wallclockstart: 90};
    const send = async (name, payload) => {
        sent.push(json(payload));
        if (sent.length === 1) throw Error('offline');
        return {accepted: true, intervaljson: '[[0,10]]'};
    };
    h.load(prefix + 'core/api/segment_delivery').attach(config, state, send, {
        notice() {}, playing: () => false, close() {}, confirm: r => confirmations.push(r)
    });
    await pause();
    const pending = await state.segmentDelivery(method, args);
    assert.ok(pending.pending);
    assert.strictEqual(storage.size, 1);
    const counter = {textContent: ''};
    h.nodes.set('videolearningtool-covered-seconds', counter);
    h.load(prefix + 'core/progress').updateLiveProgress(state, 11, {formatSeconds: String}, h.core);
    assert.strictEqual(counter.textContent, '11', 'pending heartbeat bridges confirmed coverage and live tail');
    assert.strictEqual(state.intervaljson, '[[0,5]]', 'provisional coverage stays separate');
    await pause();
    for (const [id, callback] of [...h.timers]) { h.timers.delete(id); callback(); }
    await pause();
    assert.deepStrictEqual(sent, [args, {...args, recovered: true}]);
    assert.strictEqual(storage.size, 0);
    assert.strictEqual(state.pendingDeliveryIntervals.size, 0);
    assert.strictEqual(confirmations.length, 1);
}

(async () => {
    for (const test of [queuedHeartbeatRecovery, boundaryRace, rejectionAndNewSegment, tabPauseAndScroll, strictFocusBoundary, youtubeStrictEnded,
        configuredEndDuringCredits, configuredEndScopeAndSeek, focusPolicyScope, randomPause,
        personalItemClickTime, vimeoReplayStorage, focusRewindAndResume, durationAndStaleResponses, youtubeHeartbeat, programmaticSeekStateEvents,
        youtubeReportReplay, youtubeForbiddenSeekAfterReplay]) {
        if (process.env.VLT_TRACKING_TEST && process.env.VLT_TRACKING_TEST !== test.name) continue;
        await test();
        console.log('PASS ' + test.name + (built ? ' (build)' : ' (source)'));
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
