<?php
// This file is part of Moodle - https://moodle.org/.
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

/**
 * Non-destructive Video Learning Tool installation and release validator.
 *
 * @package    mod_videolearningtool
 * @copyright  2026 videotrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');

/** @var stdClass $CFG Moodle configuration initialised by config.php. */
/** @var moodle_database $DB Moodle database connection initialised by config.php. */
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/ddllib.php');

$usage = <<<'USAGE'
Validates the installed Video Learning Tool plugin without modifying Moodle data.

Usage:
    php mod/videolearningtool/cli/validate.php [--json] [--verbose] [--strict]
    php mod/videolearningtool/cli/validate.php --help

Options:
    -h, --help     Print this help.
    --json         Emit the complete report as JSON.
    --verbose      Include successful per-file/per-object detail in text output.
    --strict       Return a non-zero exit code for warnings as well as failures.

Checks:
    - plugin file version vs installed version and supported Moodle branch;
    - XMLDB tables, fields, indexes and foreign-key backing indexes;
    - orphaned references and denormalised course/course-module consistency;
    - Video Learning Tool grade-item uniqueness and resolvable activity contexts;
    - AJAX external functions declared by db/services.php;
    - maintained language-pack key and placeholder parity;
    - AMD src/build/source-map pairing and sourcesContent alignment;
    - current documentation release markers;
    - selected privacy/performance/tracking configuration values.

This command is read-only. It has no repair mode and performs no writes.
USAGE;

[$options, $unrecognised] = cli_get_params([
    'help' => false,
    'json' => false,
    'verbose' => false,
    'strict' => false,
], [
    'h' => 'help',
]);

if ($unrecognised) {
    cli_error('Unknown option(s): ' . implode(', ', $unrecognised), 2);
}
if ($options['help']) {
    cli_writeln($usage);
    exit(0);
}

$pluginroot = dirname(__DIR__);
$checks = [];
$details = [];

$addcheck = static function (string $name, string $status, string $detail) use (&$checks): void {
    $checks[] = [
        'name' => $name,
        'status' => $status,
        'detail' => $detail,
    ];
};

$normalise = static function (string $value): string {
    return str_replace(["\r\n", "\r"], "\n", $value);
};

$plugin = new stdClass();
require($pluginroot . '/version.php');
$installedversion = get_config('mod_videolearningtool', 'version');
$filerelease = (string)$plugin->release;
$fileversion = (int)$plugin->version;

if ($installedversion === false) {
    $addcheck('installed_version', 'warn', 'Plugin version is not present in config_plugins.');
} else if ((int)$installedversion !== $fileversion) {
    $addcheck(
        'installed_version',
        'fail',
        'Installed version ' . (int)$installedversion . ' differs from file version ' . $fileversion . '.'
    );
} else {
    $addcheck('installed_version', 'pass', 'Installed and file versions both equal ' . $fileversion . '.');
}

$supported = $plugin->supported ?? null;
$branch = isset($CFG->branch) ? (int)$CFG->branch : 0;
if (is_array($supported) && count($supported) === 2 && $branch > 0) {
    $minimum = (int)$supported[0];
    $maximum = (int)$supported[1];
    if ($branch < $minimum || $branch > $maximum) {
        $addcheck(
            'moodle_branch',
            'fail',
            'Moodle branch ' . $branch . ' is outside supported range ' . $minimum . '-' . $maximum . '.'
        );
    } else {
        $addcheck('moodle_branch', 'pass', 'Moodle branch ' . $branch . ' is inside the supported range.');
    }
} else {
    $addcheck('moodle_branch', 'warn', 'Unable to evaluate the declared Moodle support range.');
}

$dbman = $DB->get_manager();
$installxml = new xmldb_file($pluginroot . '/db/install.xml');
if (!$installxml->loadXMLStructure() || !$installxml->getStructure()) {
    $addcheck('xmldb_schema', 'fail', 'Unable to parse db/install.xml.');
} else {
    $missing = [];
    $orphaned = [];
    $tablecount = 0;
    $fieldcount = 0;
    $indexcount = 0;
    $foreignkeycount = 0;
    foreach ($installxml->getStructure()->getTables() as $table) {
        $tablecount++;
        if (!$dbman->table_exists($table)) {
            $missing[] = 'table:' . $table->getName();
            continue;
        }
        foreach ($table->getFields() as $field) {
            $fieldcount++;
            if (!$dbman->field_exists($table, $field)) {
                $missing[] = 'field:' . $table->getName() . '.' . $field->getName();
            }
        }
        foreach ($table->getIndexes() as $index) {
            $indexcount++;
            if (!$dbman->index_exists($table, $index)) {
                $missing[] = 'index:' . $table->getName() . '.' . $index->getName();
            }
        }
        foreach ($table->getKeys() as $key) {
            if ($key->getType() !== XMLDB_KEY_FOREIGN) {
                continue;
            }
            $foreignkeycount++;
            $backingindex = new xmldb_index(
                $key->getName() . '_idx',
                XMLDB_INDEX_NOTUNIQUE,
                $key->getFields()
            );
            if (!$dbman->index_exists($table, $backingindex)) {
                $missing[] = 'foreign-index:' . $table->getName() . '.' . $key->getName();
            }

            $comparisons = [];
            foreach (array_combine($key->getFields(), $key->getRefFields()) as $field => $reffield) {
                $comparisons[] = 'parentrow.' . $reffield . ' = childrow.' . $field;
            }
            $sql = 'SELECT COUNT(1)
                      FROM {' . $table->getName() . '} childrow
                     WHERE NOT EXISTS (
                               SELECT 1
                                 FROM {' . $key->getRefTable() . '} parentrow
                                WHERE ' . implode(' AND ', $comparisons) . '
                           )';
            $orphancount = (int)$DB->count_records_sql($sql);
            if ($orphancount > 0) {
                $orphaned[$table->getName() . '.' . $key->getName()] = $orphancount;
            }
        }
    }
    $details['xmldb'] = [
        'tables' => $tablecount,
        'fields' => $fieldcount,
        'indexes' => $indexcount,
        'explicit_indexes' => $indexcount,
        'foreign_keys' => $foreignkeycount,
        'foreign_key_indexes' => $foreignkeycount,
        'missing' => $missing,
        'orphans' => $orphaned,
    ];
    if ($missing || $orphaned) {
        $issues = [];
        if ($missing) {
            $issues[] = 'missing schema objects: ' . implode(', ', $missing);
        }
        if ($orphaned) {
            $orphanlabels = [];
            foreach ($orphaned as $relation => $count) {
                $orphanlabels[] = $relation . '=' . $count;
            }
            $issues[] = 'orphaned references: ' . implode(', ', $orphanlabels);
        }
        $addcheck('xmldb_schema', 'fail', ucfirst(implode('; ', $issues)) . '.');
    } else {
        $addcheck(
            'xmldb_schema',
            'pass',
            $tablecount . ' tables, ' . $fieldcount . ' fields, ' . $indexcount . ' explicit indexes and ' .
                $foreignkeycount . ' foreign keys match db/install.xml; no orphans found.'
        );
    }

    $relationissues = [];
    $usertables = [
        'videolearningtool_seg',
        'videolearningtool_state',
        'videolearningtool_integrity',
        'videolearningtool_reactev',
        'videolearningtool_acknowledge',
    ];
    foreach ($usertables as $tablename) {
        $sql = 'SELECT COUNT(1)
                  FROM {' . $tablename . '} child
             LEFT JOIN {videolearningtool} activity ON activity.id = child.videolearningtoolid
             LEFT JOIN {course_modules} cm ON cm.id = child.cmid
             LEFT JOIN {modules} md ON md.id = cm.module
                 WHERE activity.id IS NULL
                    OR child.courseid <> activity.course
                    OR cm.id IS NULL
                    OR cm.course <> child.courseid
                    OR cm.instance <> child.videolearningtoolid
                    OR md.name <> :modulename';
        $mismatchcount = (int)$DB->count_records_sql($sql, ['modulename' => 'videolearningtool']);
        if ($mismatchcount > 0) {
            $relationissues[$tablename . '.context'] = $mismatchcount;
        }
    }

    $linkedforumsql = "SELECT COUNT(1)
                         FROM {videolearningtool} activity
                        WHERE activity.linkedforumid > 0
                          AND NOT EXISTS (
                                  SELECT 1
                                    FROM {forum} forum
                                    JOIN {course_modules} cm
                                      ON cm.instance = forum.id
                                    JOIN {modules} md
                                      ON md.id = cm.module
                                   WHERE forum.id = activity.linkedforumid
                                     AND cm.course = activity.course
                                     AND md.name = :forumname
                              )";
    $linkedforumcount = (int)$DB->count_records_sql($linkedforumsql, ['forumname' => 'forum']);
    if ($linkedforumcount > 0) {
        $relationissues['videolearningtool.linkedforumid'] = $linkedforumcount;
    }

    $reactionsql = "SELECT COUNT(1)
                      FROM {videolearningtool_reactev} reactionevent
                     WHERE (reactionevent.reactionid > 0
                            AND NOT EXISTS (
                                SELECT 1
                                  FROM {videolearningtool_react} reaction
                                 WHERE reaction.id = reactionevent.reactionid
                                   AND reaction.videolearningtoolid = reactionevent.videolearningtoolid
                            ))
                        OR (reactionevent.reactionid = 0 AND reactionevent.notetype NOT IN (:note, :bookmark))";
    $reactioncount = (int)$DB->count_records_sql($reactionsql, [
        'note' => 'note',
        'bookmark' => 'bookmark',
    ]);
    if ($reactioncount > 0) {
        $relationissues['videolearningtool_reactev.reactionid'] = $reactioncount;
    }

    $details['reference_integrity'] = [
        'checked_user_tables' => $usertables,
        'issues' => $relationissues,
        'conditional_references' => [
            'videolearningtool.linkedforumid' => '0 or a forum instance in the same course',
            'videolearningtool_reactev.reactionid' => '0 for notes/bookmarks or a reaction in the same activity',
        ],
    ];
    if ($relationissues) {
        $relationlabels = [];
        foreach ($relationissues as $relation => $count) {
            $relationlabels[] = $relation . '=' . $count;
        }
        $addcheck('reference_integrity', 'fail', 'Inconsistent references: ' . implode(', ', $relationlabels) . '.');
    } else {
        $addcheck(
            'reference_integrity',
            'pass',
            'Course, course-module and conditional application references are consistent.'
        );
    }
}

$gradebookissues = [];
$gradeitemcount = (int)$DB->count_records('grade_items', [
    'itemtype' => 'mod',
    'itemmodule' => 'videolearningtool',
]);
$graderowcount = (int)$DB->count_records_sql(
    "SELECT COUNT(1)
       FROM {grade_grades} gradevalue
       JOIN {grade_items} gradeitem
         ON gradeitem.id = gradevalue.itemid
      WHERE gradeitem.itemtype = :itemtype
        AND gradeitem.itemmodule = :itemmodule",
    ['itemtype' => 'mod', 'itemmodule' => 'videolearningtool']
);
if ($dbman->table_exists('videolearningtool')) {
    $invalidcontextsql = "SELECT COUNT(1)
                            FROM {grade_items} gradeitem
                       LEFT JOIN {videolearningtool} activity
                              ON activity.id = gradeitem.iteminstance
                           WHERE gradeitem.itemtype = :itemtype
                             AND gradeitem.itemmodule = :itemmodule
                             AND (
                                    activity.id IS NULL
                                    OR gradeitem.courseid <> activity.course
                                    OR gradeitem.itemnumber IS NULL
                                    OR gradeitem.itemnumber <> 0
                                    OR (
                                        SELECT COUNT(1)
                                          FROM {course_modules} coursemodule
                                          JOIN {modules} module
                                            ON module.id = coursemodule.module
                                         WHERE coursemodule.instance = gradeitem.iteminstance
                                           AND coursemodule.course = gradeitem.courseid
                                           AND module.name = :modulename
                                    ) <> 1
                                 )";
    $invalidcontextcount = (int)$DB->count_records_sql($invalidcontextsql, [
        'itemtype' => 'mod',
        'itemmodule' => 'videolearningtool',
        'modulename' => 'videolearningtool',
    ]);
    if ($invalidcontextcount > 0) {
        $gradebookissues['invalid_context'] = $invalidcontextcount;
    }

    $duplicatesql = "SELECT COUNT(1)
                       FROM (
                            SELECT gradeitem.courseid, gradeitem.iteminstance, gradeitem.itemnumber
                              FROM {grade_items} gradeitem
                             WHERE gradeitem.itemtype = :itemtype
                               AND gradeitem.itemmodule = :itemmodule
                          GROUP BY gradeitem.courseid, gradeitem.iteminstance, gradeitem.itemnumber
                            HAVING COUNT(1) > 1
                       ) duplicateitems";
    $duplicatecount = (int)$DB->count_records_sql($duplicatesql, [
        'itemtype' => 'mod',
        'itemmodule' => 'videolearningtool',
    ]);
    if ($duplicatecount > 0) {
        $gradebookissues['duplicate_canonical_items'] = $duplicatecount;
    }
} else if ($gradeitemcount > 0) {
    $gradebookissues['missing_activity_table'] = $gradeitemcount;
}

$details['gradebook_integrity'] = [
    'grade_items' => $gradeitemcount,
    'grade_rows' => $graderowcount,
    'issues' => $gradebookissues,
];
if ($gradebookissues) {
    $gradelabels = [];
    foreach ($gradebookissues as $issue => $count) {
        $gradelabels[] = $issue . '=' . $count;
    }
    $addcheck(
        'gradebook_integrity',
        'fail',
        'Video Learning Tool gradebook inconsistencies: ' . implode(', ', $gradelabels) . '.'
    );
} else {
    $addcheck(
        'gradebook_integrity',
        'pass',
        $gradeitemcount . ' grade items and ' . $graderowcount . ' grade rows have canonical activity contexts.'
    );
}

$functions = [];
require($pluginroot . '/db/services.php');
$serviceissues = [];
foreach ($functions as $name => $definition) {
    $classname = $definition['classname'] ?? '';
    $methodname = $definition['methodname'] ?? '';
    if (empty($definition['ajax'])) {
        $serviceissues[] = $name . ':ajax=false';
    }
    if ($classname === '' || !class_exists($classname)) {
        $serviceissues[] = $name . ':missing-class';
        continue;
    }
    if ($methodname === '' || !method_exists($classname, $methodname)) {
        $serviceissues[] = $name . ':missing-method';
    }
}
$details['services'] = [
    'count' => count($functions),
    'issues' => $serviceissues,
];
if ($serviceissues) {
    $addcheck('ajax_services', 'fail', 'Service declaration issues: ' . implode(', ', $serviceissues));
} else {
    $addcheck('ajax_services', 'pass', count($functions) . ' AJAX services resolve to declared external methods.');
}

$languages = ['de', 'en', 'es', 'fr', 'hi', 'it', 'pl', 'pt'];
$languagecontracts = [];
$languageissues = [];
foreach ($languages as $language) {
    $path = $pluginroot . '/lang/' . $language . '/videolearningtool.php';
    $source = is_readable($path) ? file_get_contents($path) : false;
    if ($source === false) {
        $languageissues[] = $language . ':missing';
        continue;
    }
    preg_match_all('/\$string\[\'([^\']+)\'\]\s*=/', $source, $keymatches, PREG_OFFSET_CAPTURE);
    $keys = array_map(static fn(array $match): string => $match[0], $keymatches[1]);
    $sortedkeys = $keys;
    sort($sortedkeys);
    if (count($sortedkeys) !== count(array_unique($sortedkeys))) {
        $languageissues[] = $language . ':duplicate-keys';
    }
    $placeholders = [];
    $matchcount = count($keymatches[0]);
    for ($index = 0; $index < $matchcount; $index++) {
        $key = $keymatches[1][$index][0];
        $assignmentstart = $keymatches[0][$index][1] + strlen($keymatches[0][$index][0]);
        $assignmentend = $index + 1 < $matchcount ? $keymatches[0][$index + 1][1] : strlen($source);
        $assignment = substr($source, $assignmentstart, $assignmentend - $assignmentstart);
        preg_match_all('/\{\$a(?:->\w+)?\}/', $assignment, $placeholdermatches);
        $values = array_values(array_unique($placeholdermatches[0]));
        sort($values);
        $placeholders[$key] = $values;
    }
    ksort($placeholders);
    $languagecontracts[$language] = [
        'keys' => $sortedkeys,
        'placeholders' => $placeholders,
    ];
}
if (isset($languagecontracts['en'])) {
    foreach ($languages as $language) {
        if (!isset($languagecontracts[$language])) {
            continue;
        }
        if ($languagecontracts[$language]['keys'] !== $languagecontracts['en']['keys']) {
            $languageissues[] = $language . ':key-mismatch';
        }
        if ($languagecontracts[$language]['placeholders'] !== $languagecontracts['en']['placeholders']) {
            $languageissues[] = $language . ':placeholder-mismatch';
        }
    }
} else {
    $languageissues[] = 'en:reference-missing';
}
$details['languages'] = [
    'languages' => count($languagecontracts),
    'keys' => isset($languagecontracts['en']) ? count($languagecontracts['en']['keys']) : 0,
    'issues' => array_values(array_unique($languageissues)),
];
if ($languageissues) {
    $addcheck('language_contract', 'fail', 'Language contract issues: ' . implode(', ', array_unique($languageissues)));
} else {
    $addcheck(
        'language_contract',
        'pass',
        count($languages) . ' language packs share ' . count($languagecontracts['en']['keys']) . ' keys and placeholders.'
    );
}

$srcroot = $pluginroot . '/amd/src';
$amdissues = [];
$amdcount = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($srcroot, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $fileinfo) {
    if (!$fileinfo->isFile() || $fileinfo->getExtension() !== 'js') {
        continue;
    }
    $amdcount++;
    $sourcepath = $fileinfo->getPathname();
    $relative = substr($sourcepath, strlen($srcroot) + 1);
    $buildpath = $pluginroot . '/amd/build/' . substr($relative, 0, -3) . '.min.js';
    $mappath = $buildpath . '.map';
    if (!is_readable($buildpath)) {
        $amdissues[] = $relative . ':missing-build';
        continue;
    }
    if (!is_readable($mappath)) {
        $amdissues[] = $relative . ':missing-map';
        continue;
    }
    $map = json_decode((string)file_get_contents($mappath), true);
    if (!is_array($map) || empty($map['sourcesContent'][0])) {
        $amdissues[] = $relative . ':invalid-map';
        continue;
    }
    if (!isset($map['mappings']) || !is_string($map['mappings']) || trim($map['mappings']) === '') {
        $amdissues[] = $relative . ':empty-map-mappings';
        continue;
    }
    $source = (string)file_get_contents($sourcepath);
    if ($normalise($source) !== $normalise((string)$map['sourcesContent'][0])) {
        $amdissues[] = $relative . ':map-source-mismatch';
    }
}
$details['amd'] = [
    'sources' => $amdcount,
    'issues' => $amdissues,
];
if ($amdissues) {
    $addcheck('amd_contract', 'fail', 'AMD build/source-map issues: ' . implode(', ', $amdissues));
} else {
    $addcheck(
        'amd_contract',
        'pass',
        $amdcount . ' AMD sources have matching builds, non-empty source maps and matching source content.'
    );
}

$readme = file_get_contents($pluginroot . '/README.md');
$readmeit = file_get_contents($pluginroot . '/README_IT.md');
$changelog = file_get_contents($pluginroot . '/CHANGELOG.md');
if (
    $readme === false || $readmeit === false || $changelog === false ||
    !str_contains($readme, 'Current release documented by this tree: **' . $filerelease . '**') ||
    !str_contains($readmeit, 'Release corrente documentata da questo albero: **' . $filerelease . '**') ||
    !str_contains($changelog, '## ' . $filerelease . ' - ')
) {
    $addcheck('documentation_release', 'fail', 'Current public release documentation markers are incomplete or stale.');
} else {
    $addcheck('documentation_release', 'pass', 'README and CHANGELOG track release ' . $filerelease . '.');
}

$criticalsettings = [
    'retentionperioddays',
    'retentionunlimitedconfirmed',
    'validationfallbackdays',
    'heartbeatinterval',
    'analyticsminusers',
    'strictsessionvalidation',
    'maxplaybackrate',
    'focuslosspolicy',
    'focuslossgraceseconds',
    'randompauseminseconds',
    'randompausemaxseconds',
];
$config = get_config('mod_videolearningtool');
if (!is_object($config)) {
    $config = new stdClass();
}
$criticalconfig = [];
foreach ($criticalsettings as $setting) {
    $criticalconfig[$setting] = property_exists($config, $setting) ? $config->{$setting} : null;
}
foreach (\mod_videolearningtool\local\video_source_policy::SOURCES as $source) {
    $criticalconfig['enable' . $source] = \mod_videolearningtool\local\video_source_policy::is_enabled($source);
}
$details['critical_config'] = $criticalconfig;
$addcheck('critical_config', 'pass', 'Selected privacy/performance/tracking configuration captured in the report.');

$failures = count(array_filter($checks, static fn(array $check): bool => $check['status'] === 'fail'));
$warnings = count(array_filter($checks, static fn(array $check): bool => $check['status'] === 'warn'));
$passes = count(array_filter($checks, static fn(array $check): bool => $check['status'] === 'pass'));

$report = [
    'validator' => 'mod_videolearningtool',
    'release' => $filerelease,
    'version' => $fileversion,
    'moodle_release' => $CFG->release,
    'moodle_branch' => $CFG->branch,
    'php_version' => PHP_VERSION,
    'db_family' => $DB->get_dbfamily(),
    'summary' => [
        'pass' => $passes,
        'warn' => $warnings,
        'fail' => $failures,
    ],
    'checks' => $checks,
    'details' => $details,
];

if ($options['json']) {
    cli_writeln(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
} else {
    cli_writeln('Video Learning Tool ' . $filerelease . ' validation');
    cli_writeln('Moodle ' . $CFG->release . ' | PHP ' . PHP_VERSION . ' | DB ' . $DB->get_dbfamily());
    cli_writeln('');
    foreach ($checks as $check) {
        $label = strtoupper($check['status']);
        cli_writeln('[' . $label . '] ' . $check['name'] . ': ' . $check['detail']);
    }
    cli_writeln('');
    cli_writeln('Summary: ' . $passes . ' pass, ' . $warnings . ' warn, ' . $failures . ' fail.');
    if ($options['verbose']) {
        cli_writeln(json_encode($details, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}

if ($failures > 0 || ($options['strict'] && $warnings > 0)) {
    exit(1);
}
exit(0);
