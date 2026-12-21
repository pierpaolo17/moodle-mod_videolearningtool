/* eslint-env node */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const root = path.resolve(__dirname, '..');
const component = 'mod_' + path.basename(root);
const method = component + '_save_segment';
const tick = () => new Promise(resolve => setImmediate(resolve));

function storage() {
    const values = new Map();
    return {
        get length() { return values.size; },
        key: index => [...values.keys()][index],
        setItem: (key, value) => values.set(key, value),
        getItem: key => values.get(key) ?? null,
        removeItem: key => values.delete(key)
    };
}

function page(built, localStorage, send, initiallyPlaying = true) {
    const config = {cmid: 49, trackingenabled: true, resumestoragekey: '10-49-video', reportDeliveryFailure() {}};
    const timers = [];
    const mods = new Map();
    const events = {};
    let loaded;
    const context = vm.createContext({
        document: {hidden: false, hasFocus: () => true},
        window: {
            localStorage, addEventListener(name, fn) { events[name] = fn; },
            setTimeout(fn, ms) { timers.push({fn, ms}); }
        },
        define(...args) {
            if (built) { args.shift(); }
            const [deps, factory] = args;
            loaded = factory(...deps.map(load));
        }
    });
    function load(id) {
        if (!mods.has(id)) {
            const file = path.join(root, 'amd', built ? 'build' : 'src',
                id.slice(component.length + 1) + (built ? '.min.js' : '.js'));
            vm.runInContext(fs.readFileSync(file, 'utf8'), context, {filename: file});
            mods.set(id, loaded);
        }
        return mods.get(id);
    }
    const state = {sessionid: 'same-tab', previousPlaybackStart: 'none', playing: initiallyPlaying};
    let playing = initiallyPlaying;
    const log = [];
    load(component + '/core/api/segment_delivery').attach(config, state, send, {
        playing: () => playing,
        pause() { playing = false; log.push('pause'); },
        play() { playing = true; log.push('play'); },
        seek(t) { log.push('seek:' + t); },
        close() { state.playing = false; },
        notice(k) { log.push('notice:' + k); },
        rejected() { log.push('rejected'); },
        confirm() { log.push('confirmed'); }
    });
    return {state, log, timers, context, events, config, journal: load(component + '/core/api/segment_journal')};
}

async function test(built) {
    const local = storage();
    const ledger = new Map();
    const sends = [];
    let offline = true;
    const send = async(name, args) => {
        sends.push(args.requestid);
        const payload = JSON.stringify([name, args]);
        if (ledger.has(args.requestid)) {
            assert.equal(ledger.get(args.requestid), payload);
        }
        ledger.set(args.requestid, payload);
        if (offline) { throw new Error('ajax-timeout'); }
        return {accepted: true, intervaljson: '[[0,95]]'};
    };
    const first = page(built, local, send);
    await tick();
    const shared = {cmid: 49, sessionid: 'same-tab'};
    const heartbeat = {...shared, requestid: 'a', videotimestart: 74.768, videotimeend: 95, endreason: 'heartbeat'};
    const tail = {...shared, requestid: 'b', videotimestart: 95, videotimeend: 95.75, endreason: 'pause'};
    assert.equal((await first.state.segmentDelivery(method, heartbeat)).pending, true);
    await tick();
    assert.ok(first.log.includes('pause'));
    assert.equal(first.state.blockDeliveryPlay(), true);
    await first.state.segmentDelivery(method, tail);
    assert.deepEqual(sends, ['a']);
    assert.equal(first.journal.read({...first.config, resumestoragekey: 'other-user'}).length, 0);
    offline = false;
    const retry = first.timers.shift();
    assert.ok(retry.ms > 4900 && retry.ms <= 5000);
    await retry.fn();
    await tick();
    assert.deepEqual(sends, ['a', 'a', 'b']);
    assert.equal(ledger.size, 2);
    assert.equal(first.journal.read(first.config).length, 0);
    assert.equal(first.log.filter(x => x === 'play').length, 1);

    // Offline starts are durable and do not open a client tracking window before confirmation.
    offline = true;
    const start = {...shared, requestid: 'c', videotime: 95.75, previousstart: 'none'};
    assert.equal(await first.state.segmentDelivery(component + '_start_playback', start), null);
    await tick();
    first.events.pagehide();
    offline = false;
    const reloaded = page(built, local, send, false);
    await tick();
    assert.equal(reloaded.journal.read(reloaded.config).length, 0);
    assert.ok(!reloaded.log.includes('play'), 'reload must not autoplay the old session');

    // A confirmed playing window buffers a short outage before the network pause.
    offline = true;
    const grace = page(built, storage(), send);
    grace.config.heartbeatinterval = 30;
    grace.config.pauseonfocusloss = true;
    await tick();
    const delayed = {...heartbeat, requestid: 'grace', wallclockstart: Math.floor(Date.now()/1000) - 30};
    assert.equal((await grace.state.segmentDelivery(method, delayed)).pending, true);
    assert.ok(!grace.log.includes('pause'));
    const limit = grace.timers.shift();
    assert.ok(limit.ms > 0 && limit.ms <= 3000);
    grace.context.window.clearTimeout = () => {};
    limit.fn();
    await tick();
    assert.ok(grace.log.includes('pause'));
    grace.context.document.hasFocus = () => false;
    offline = false;
    await grace.timers.shift().fn();
    await tick();
    assert.ok(grace.log.includes('notice:focus'));
    assert.ok(!grace.log.includes('play'));
    grace.context.document.hasFocus = () => true;
    grace.events.focus();
    await tick();
    assert.equal(grace.log.filter(x => x === 'play').length, 1);

    const rejected = page(built, storage(), async() => ({accepted: false, warnings: [{warningcode: 'suspicioussegment'}]}));
    await tick();
    assert.equal((await rejected.state.segmentDelivery(method, heartbeat)).accepted, false);
    assert.equal(rejected.timers.length, 0);
    const broken = storage();
    broken.setItem = () => { throw new Error('QuotaExceededError'); };
    const full = page(built, broken, send);
    await tick();
    assert.equal(await full.state.segmentDelivery(method, heartbeat), null);
    await tick();
    assert.ok(full.log.includes('pause'));
    assert.ok(full.log.includes('notice:storage'));
    assert.ok(!full.log.includes('play'));
}

(async() => {
    await test(false);
    await test(true);
    console.log('Offline recovery passed on source and build: pause, 5-second retry, stable IDs, resume, reload, rejection and quota.');
})().catch(error => { console.error(error); process.exitCode = 1; });
