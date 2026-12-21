/**
 * Durable, account- and media-scoped queue for player requests.
 *
 * @module mod_videolearningtool/core/api/segment_journal
 */
define([], function() {
    'use strict';

    // Separate keys keep one tab's acknowledgement from replacing another tab's writes.
    var sequence = 0;

    /**
     * Build the storage prefix for this learner and video.
     *
     * @param {Object} config Activity settings.
     * @returns {string} Journal key prefix.
     */
    function prefix(config) {
        return (config.deliverykey || config.resumestoragekey) + ':pending:v1:';
    }

    /**
     * Commit a complete immutable request before attempting delivery.
     *
     * @param {Object} config Player configuration.
     * @param {string} method Service to invoke.
     * @param {Object} args Original request including its idempotency key.
     * @returns {Object} Persisted record.
     */
    function append(config, method, args) {
        var record = {method: method, args: args, created: Date.now(), sequence: ++sequence};
        window.localStorage.setItem(prefix(config) + args.requestid, JSON.stringify(record));
        return record;
    }

    /**
     * Read pending requests in capture order. Disallow unrelated methods or activity IDs.
     *
     * @param {Object} config Player configuration.
     * @returns {Array} Outstanding requests.
     */
    function read(config) {
        var storage = window.localStorage;
        var scope = prefix(config);
        var records = [];
        for (var index = 0; index < storage.length; index++) {
            var key = storage.key(index);
            if (!key || key.indexOf(scope) !== 0) {
                continue;
            }
            var value = storage.getItem(key);
            if (value === null) {
                continue;
            }
            var entry = JSON.parse(value);
            if (!entry || !entry.args || scope + entry.args.requestid !== key ||
                    entry.args.cmid !== config.cmid ||
                    ['mod_videolearningtool_start_playback', 'mod_videolearningtool_save_segment'].indexOf(entry.method) < 0) {
                throw new Error('invalid-playback-journal');
            }
            records.push(entry);
        }
        return records.sort(function(a, b) {
            return a.created - b.created || a.sequence - b.sequence ||
                a.args.requestid.localeCompare(b.args.requestid);
        });
    }

    /**
     * Remove only the request for which Moodle returned a definitive result.
     *
     * @param {Object} config Player configuration.
     * @param {Object} entry Request acknowledged by the server.
     */
    function remove(config, entry) {
        window.localStorage.removeItem(prefix(config) + entry.args.requestid);
    }

    return {append: append, read: read, remove: remove};
});
