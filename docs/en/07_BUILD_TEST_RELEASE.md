# Build, test and release

Every result belongs to the exact source tree on which it ran. A later documentation, generated-asset, schema
or version change requires a new package identity and a proportionate gate.

## Baseline and change classification

1. Start from the latest real archive supplied or published by the maintainer.
2. Record release/version, file list, modes and SHA-256 before editing.
3. Classify the delta: PHP, XMLDB, AMD, browser UI, language, privacy/backup, documentation or packaging.
4. Run every gate capable of detecting a defect in that delta; document why omitted gates are irrelevant.

## Required static gates

From the Moodle root, the maintainer wrapper may run:

```bash
videolearningtool-update
moodle-test -p mod_videolearningtool -m 50,51,52,53 -c canon,lint,phpunit,behat
```

Add `grunt` whenever `amd/src` changes. The repository `phpcs.xml.dist` is the canonical full
`moodle-extra` gate and has no Video Learning Tool-specific exclusions. Any PHPCS error or warning is blocking.

Minimum direct checks when wrappers are unavailable:

```bash
find mod/videolearningtool -name '*.php' -print0 | xargs -0 -n1 php -l
php admin/tool/phpunit/cli/util.php --buildcomponentconfigs
vendor/bin/phpunit --testsuite mod_videolearningtool_testsuite
```

For AMD changes, run Moodle's real Grunt task from the Moodle tree and distribute every changed `.min.js`
and `.map`. Syntax-only JavaScript checks do not replace Grunt/ESLint.

PHPDoc Checker is a blocking repository-CI gate with `--max-warnings 0`. The versioned `phpmd.xml` ruleset analyses
production PHP with reviewed clean-code, size, design and unused-code rules; naming is left to Moodle PHPCS. PHPMD
findings remain advisory during staged remediation, but an analyser/configuration failure is blocking.

`phpstan.neon.dist` (initial level 1) and `psalm.xml` (initial level 8) limit analysis to production Video Learning Tool code.
Both load `tools/static-analysis/bootstrap.php`, which prefers `MOODLE_ROOT`, recognises the classic and `public/`
plugin layouts, and bootstraps an installed Moodle site so core symbols resolve without analysing unrelated code. The repository
workflow pins PHPStan 2.2.13 and Psalm 6.16.1 in `.github/static-analysis/composer.json`; its first Moodle 5.0/5.3
reports establish the valid remediation baseline. Findings are advisory at this stage, while installation or tool
execution failures remain visible failures. Record every tool version, configuration and complete output; warnings
are never silently suppressed. These analysers complement, but do not replace, Moodle PHPCS, PHP lint, PHPUnit,
Behat or Grunt.

With the current maintainer runner, execute the complete static tranche from the Moodle root:

```bash
moodle-test -p mod_videolearningtool -m 50,53 -c phpstan,phpdoc,phpmd,psalm
```

The runner progressively tests PHPStan levels `1` through `8` and Psalm levels `8` through `1`, stopping at the
first failing level and retaining each attempted-level log. It uses the committed configurations and temporary
Psalm level copies; it must not modify the plugin tree. For a direct run outside an installed plugin path, set
`MOODLE_ROOT` to the actual Moodle root and use the analyser binaries installed for maintenance.

## Behavioural gates

- PHPUnit: all component tests, no failure, error, warning, notice or unexpected deprecation.
- Behat: `@mod_videolearningtool` across Moodle 5.0–5.3 for changes affecting browser-visible contracts.
- Manual provider smoke: public HTML5, YouTube and Vimeo when provider/network behaviour is relevant.
- Manual accessibility: keyboard, focus, reflow, forced colours and screen reader for UI changes.
- Lifecycle: fresh install, upgrade, backup/restore, reset, populated-gradebook uninstall and Privacy API when
  related code/schema changes.

The current distributed suites contain 448 PHPUnit test methods and 54 Behat scenarios / 1,194 steps per supported
Moodle branch. Assertion totals are run evidence rather than a static contract and must be recorded from the
candidate CI. These numbers are expectations, not a pass claim.

## Repository continuous integration

`.github/workflows/ci.yml` applies the maintained `moodle-plugin-ci` v4 workflow model to six explicit
Moodle/PHP/database environments. It runs on pushes to `main` and `release/**`, pull requests and manual dispatch.
The workflow uses read-only repository permissions, retains no checkout credential and uploads command logs plus
Behat faildumps. See [`23_GITHUB_ACTIONS_CI.md`](23_GITHUB_ACTIONS_CI.md) for the exact matrix, strict/advisory
classification and result interpretation.

The workflow limits Grunt to the AMD task. `moodle-plugin-ci grunt` removes the installed build directory,
regenerates it, compares the result with the backed-up plugin and fails when tracked artifacts are stale; it then
restores the installed copy. Its exit status and retained `grunt.txt` are therefore the authoritative build gate,
not a later Git diff against the untouched repository checkout. The workflow resolves the plugin deterministically
from the known Moodle root, prefers the Moodle 5.1+ `public/` layout, falls back to the classic layout and rejects
generated `.types` mirrors. The retained `paths.txt` records the exact plugin and installer selected before the
ordinary database and strict Video Learning Tool validator are run.

## Schema and data checks

- edit `db/install.xml` with XMLDB-compatible definitions;
- add an idempotent `db/upgrade.php` step and savepoint for installed sites;
- verify fresh install and upgrade separately;
- compare installed schema through `cli/validate.php --json`;
- inspect data for orphans before adding keys or changing null/default semantics;
- validate backup/restore and Privacy API against the changed relations.

## Patch and package validation

Patch files are generated from the plugin root with relative paths:

```bash
git apply --check videolearningtool-x.y.z.patch
patch -p1 --dry-run < videolearningtool-x.y.z.patch
```

GNU `patch` cannot apply Git binary-diff records. When a delta adds or changes a binary asset, `git apply` is the
authoritative patch path and the GNU dry run is expected to stop at that record; use the complete release ZIP when
Git is unavailable. Also verify application, rollback, reapplication rejection and byte/mode identity with the candidate. A release
ZIP must contain one top-level `videolearningtool/` directory, no unsafe/duplicate paths and no development-only files.
Generated evidence directories and archives (`reports-*`, `videolearningtool-ci-*.zip` and
`report_completo_videolearningtool_*.zip`) must remain outside both the repository and the release package. Repository
`.gitignore` prevents accidental staging, while the distributed `.gitattributes` and `.moodleignore` protect Git
archives and Moodle package validation respectively. Rebuild twice and require identical SHA-256 when
reproducible packaging is part of the gate.

## Release evidence

Record package SHA-256, commit/tag, Moodle/PHP/database versions, exact commands, test counts, failures/warnings,
manual smoke results and any deferred gate. Do not promote a candidate while a required result is missing.

The read-only `cli/validate.php` installation validator and
`cli/benchmark_course_analytics.php` Analytics benchmark are documented in
[`21_CLI_DIAGNOSTICS.md`](21_CLI_DIAGNOSTICS.md); browser coverage is in
[`22_BEHAT_BROWSER_TESTS.md`](22_BEHAT_BROWSER_TESTS.md), and repository automation is in
[`23_GITHUB_ACTIONS_CI.md`](23_GITHUB_ACTIONS_CI.md).

## Accepted browser exit and documentary changes

The [U-007 exit](26_BROWSER_EXIT_AUDIT.md) is accepted on exact 1.7.240 evidence. Its complete six-job Chrome
milestone covers Moodle 5.0–5.3. Live-provider availability and other engines are recorded separately when
exercised; they are not retroactively imposed automation prerequisites. U-020 manual perception remains open.
Candidate 1.7.241 changes documentation/version metadata only and retains the ordinary six-job workflow,
all runtime/tests and their counts. Record its actual CI and final ZIP/server/strict evidence separately;
prior package hashes do not identify the new documentary release. No AMD rebuild is needed for unchanged sources.

## Microsoft provider gate

The 19 new Graph regression methods use core-client mocks and fake OAuth records.
Native success does not replace the explicit tenant probe or future playback testing.
[Provider guide](30_MICROSOFT_GRAPH.md).
