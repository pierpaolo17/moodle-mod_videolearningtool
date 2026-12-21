/* eslint-env node */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function harness(root, built, storage = new Map()) {
    const component = 'mod_' + path.basename(root);
    const requests = [];
    const timers = [];
    const navigator = {onLine: true};
    let defineResult;
    let segmentError = null;
    let segmentResponse = {accepted: true};
    let reportResponse = {received: true};
    const context = vm.createContext({
        window: {
            navigator,
            sessionStorage: {
                getItem: key => storage.get(key) || null,
                setItem: (key, value) => storage.set(key, value),
                removeItem: key => storage.delete(key)
            },
            setTimeout: fn => timers.push(fn)
        },
        define(...args) {
            if (built) {
                assert.equal(typeof args.shift(), 'string');
            }
            const [deps, factory] = args;
            defineResult = factory(...deps.map(load));
        }
    });
    const modules = new Map([
        [component + '/core/debug', {log() {}}],
        [component + '/core/api/transport', {
            send(method, args) {
                requests.push({method, args});
                if (method.endsWith('_save_segment')) {
                    return segmentError ? Promise.reject(segmentError) : Promise.resolve(segmentResponse);
                }
                return Promise.resolve(method.endsWith('_start_playback') ? {accepted: true} : reportResponse);
            }
        }]
    ]);
    function load(id) {
        if (!modules.has(id)) {
            const file = path.join(root, 'amd', built ? 'build' : 'src',
                id.slice(component.length + 1) + (built ? '.min.js' : '.js'));
            vm.runInContext(fs.readFileSync(file, 'utf8'), context, {filename: file});
            modules.set(id, defineResult);
        }
        return modules.get(id);
    }
    const api = load(component + '/core/api');
    const config = {cmid: 5, resumestoragekey: 'scoped-learner-key'};
    const state = {sessionid: '0123456789abcdef0123456789abcdef'};
    const tick = async() => {
        assert.ok(timers.length);
        timers.shift()();
        await new Promise(resolve => setImmediate(resolve));
    };
    return {
        navigator, requests, timers, storage, state, tick,
        save: (reason = 'heartbeat', options = {}) => api.saveSegment(config, state, 10, 40, reason, {
            swallowFailures: true, retries: 0, ...options
        }),
        begin: () => api.beginPlayback(config, state, 10, {retries: 0}),
        failSegment: error => { segmentError = error; },
        setSegmentResponse: response => { segmentResponse = response; },
        setReportResponse: response => { reportResponse = response; },
        diagnostics: () => requests.filter(item => item.method.endsWith('_report_heartbeat_delivery_failure'))
    };
}

async function run(root, built) {
    const ui = harness(root, built);
    ui.setSegmentResponse({accepted: false});
    assert.equal((await ui.save()).accepted, false);
    assert.equal(ui.timers.length, 0, 'Moodle rejection is logged by the server, not by delivery diagnostics');

    ui.failSegment({status: 403});
    assert.equal(await ui.save(), null);
    assert.equal(ui.timers.length, 0, 'permission failure is not a network diagnostic');

    ui.failSegment({status: 0, statusText: 'error'});
    assert.equal(await ui.save('pause'), null);
    assert.equal(ui.timers.length, 0, 'delivery reports target heartbeats');
    assert.equal(await ui.save(), null);
    const firstHeartbeat = ui.requests.at(-1).args;
    assert.equal(await ui.save(), null);
    assert.equal(ui.timers.length, 1, 'repeated failed heartbeats share a report');

    ui.navigator.onLine = false;
    await ui.tick();
    assert.equal(ui.diagnostics().length, 0);
    ui.navigator.onLine = true;
    ui.setReportResponse({received: false});
    await ui.tick();
    const [diagnostic] = ui.diagnostics();
    assert.equal(diagnostic.args.cause, 'network');
    assert.equal(diagnostic.args.requestid, firstHeartbeat.requestid);
    assert.equal(diagnostic.args.videotime, 40);
    assert.ok(diagnostic.args.occurredat > 0);
    ui.setReportResponse({received: true});
    await ui.tick();
    assert.equal(ui.diagnostics()[1].args.requestid, firstHeartbeat.requestid);
    assert.equal(ui.storage.size, 0);
    assert.equal(ui.timers.length, 0);

    const offline = harness(root, built);
    offline.navigator.onLine = false;
    assert.equal(await offline.save('heartbeat', {deferWhenOffline: true}), null);
    assert.equal(offline.requests.length, 0);
    const reloaded = harness(root, built, offline.storage);
    await reloaded.begin();
    await reloaded.tick();
    assert.equal(reloaded.diagnostics()[0].args.cause, 'offline');
    assert.equal(reloaded.storage.size, 0);

    for (const [failure, cause] of [
        [new Error('ajax-timeout'), 'timeout'],
        [{originalError: '', message: 'ajax-error'}, 'network'],
        [{status: 503}, 'http']
    ]) {
        const test = harness(root, built);
        test.failSegment(failure);
        await test.save();
        await test.tick();
        assert.equal(test.diagnostics()[0].args.cause, cause);
    }
}

(async() => {
    const root = path.resolve(__dirname, '..');
    if (!['videotrack', 'videolearningtool'].includes(path.basename(root))) {
        throw new Error('Run this test from either plugin tree with its standard directory name.');
    }
    await run(root, false);
    await run(root, true);
    console.log('Heartbeat delivery diagnostics passed for source and distributed AMD.');
})().catch(error => {
    console.error(error);
    process.exitCode = 1;
});
