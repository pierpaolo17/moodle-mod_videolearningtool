#!/usr/bin/env node
// Static smoke tests for the Moodle backup/restore implementation of mod_videolearningtool.
// These tests intentionally avoid bootstrapping Moodle: they verify that the XML
// structure, user-data paths, id mappings and related files stay aligned.

'use strict';

const assert = require('assert');
const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');
const backupPath = path.join(root, 'backup', 'moodle2', 'backup_videolearningtool_stepslib.php');
const restorePath = path.join(root, 'backup', 'moodle2', 'restore_videolearningtool_stepslib.php');

const backup = fs.readFileSync(backupPath, 'utf8');
const restore = fs.readFileSync(restorePath, 'utf8');

function contains(source, needle, message) {
    assert.ok(source.includes(needle), message || `Missing expected snippet: ${needle}`);
}

function containsAll(source, needles, context) {
    needles.forEach((needle) => contains(source, needle, `${context}: ${needle}`));
}

function assertOrdered(source, first, second, context) {
    const firstIndex = source.indexOf(first);
    const secondIndex = source.indexOf(second);
    assert.ok(firstIndex !== -1, `${context}: missing first marker ${first}`);
    assert.ok(secondIndex !== -1, `${context}: missing second marker ${second}`);
    assert.ok(firstIndex < secondIndex, `${context}: ${first} should appear before ${second}`);
}

containsAll(backup, [
    "set_source_table('videolearningtool', ['id' => backup::VAR_ACTIVITYID])",
    "set_source_table('videolearningtool_react', ['videolearningtoolid' => backup::VAR_PARENTID])",
    "set_source_table('videolearningtool_seg', ['videolearningtoolid' => backup::VAR_PARENTID])",
    "set_source_table('videolearningtool_state', ['videolearningtoolid' => backup::VAR_PARENTID])",
    "set_source_table('videolearningtool_reactev', ['videolearningtoolid' => backup::VAR_PARENTID])",
], 'backup source tables');

containsAll(backup, [
    "$segment->annotate_ids('user', 'userid')",
    "$state->annotate_ids('user', 'userid')",
    "$reactionevent->annotate_ids('user', 'userid')",
], 'backup user id annotations');

containsAll(backup, [
    "$videolearningtool->annotate_files('mod_videolearningtool', 'intro',        null)",
    "$videolearningtool->annotate_files('mod_videolearningtool', 'videocontent', null)",
    "$videolearningtool->annotate_files('mod_videolearningtool', 'subtitles',    null)",
    "$videolearningtool->annotate_files('mod_videolearningtool', 'posterimage',  null)",
    "$reaction->annotate_files('mod_videolearningtool',   'reactionicon', 'id')",
], 'backup file annotations');

containsAll(restore, [
    "new restore_path_element('videolearningtool', '/activity/videolearningtool')",
    "new restore_path_element('videolearningtool_reaction', '/activity/videolearningtool/reactions/reaction')",
    "new restore_path_element('videolearningtool_segment', '/activity/videolearningtool/segments/segment')",
    "new restore_path_element('videolearningtool_state', '/activity/videolearningtool/states/state')",
    "new restore_path_element('videolearningtool_reactionevent', '/activity/videolearningtool/reactionevents/reactionevent')",
], 'restore paths');

containsAll(restore, [
    "$this->set_mapping('videolearningtool', $oldid, $newitemid)",
    "$this->set_mapping('videolearningtool_react', $oldid, $newitemid, true)",
    "$this->get_mappingid('user', $data->userid)",
    "$this->get_mappingid('videolearningtool_react', $oldreactionid)",
], 'restore mappings');

containsAll(restore, [
    "$this->add_related_files('mod_videolearningtool', 'intro',        null)",
    "$this->add_related_files('mod_videolearningtool', 'reactionicon', 'videolearningtool_react')",
    "$this->add_related_files('mod_videolearningtool', 'videocontent', null)",
    "$this->add_related_files('mod_videolearningtool', 'subtitles',    null)",
    "$this->add_related_files('mod_videolearningtool', 'posterimage',  null)",
], 'restore related files');

containsAll(restore, [
    '$data->cmid = $this->get_restored_cmid()',
    "'cmid' => (int)$data->cmid",
    'videolearningtool_grade_item_update($videolearningtool)',
], 'restore cmid and grade fixups');

assertOrdered(restore, "$this->add_related_files('mod_videolearningtool', 'reactionicon', 'videolearningtool_react')", 'videolearningtool_grade_item_update($videolearningtool)', 'after_execute order');

console.log('backup_restore_static_test: OK');
