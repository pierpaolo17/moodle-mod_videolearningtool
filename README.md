# Video Learning Tool

[![Moodle Plugin CI](https://github.com/pierpaolo17/moodle-mod_videolearningtool/actions/workflows/ci.yml/badge.svg)](https://github.com/pierpaolo17/moodle-mod_videolearningtool/actions/workflows/ci.yml)

Current release documented by this tree: **1.0.3**. Moodle version: **2026122300**.
Supported target branches: Moodle **5.0–5.3**, verified through one shared CI matrix.

Video Learning Tool supports active learning with video: learners watch, record
reactions at meaningful moments, keep private notes/bookmarks and identify material
to revisit. Teachers inspect aggregate and individual viewing/interaction reports
and configurable CSV exports. Completion can combine configured viewing coverage,
reactions and acknowledgement. These features do not prove attention or learning.

## Playback during a Moodle connection loss

While a tracking window is open, the browser queues the original requests locally. An unconfirmed heartbeat allows a short grace period before playback pauses. The player retries every five seconds. After confirmation, active playback can resume automatically when the video window has focus. If the browser prevents autoplay, press Play. A segment rejected by Moodle earns no credit.

In playback logs, S1, S2, … identify Moodle login sessions for the learner. T1, T2, … identify tabs within a session. A tab opened in another window also receives a tab label.

## Sources and functionality

HTML5, YouTube and Vimeo are enabled by default and can be controlled by the site
administrator. Shared features include server-validated viewing evidence, seek
and speed policies, resume, timed text, optional Forum links, course/activity
reports, privacy/retention and ordinary completion recalculation.

Microsoft is currently administrator preparation/diagnostics using Moodle OAuth,
not an enabled tracked learner source. Google Drive, Zoom and App integrations
remain roadmap work. See the [complete feature guide](docs/en/funzionalita.md).

## New installation

Install the single `videolearningtool/` folder under Moodle's `mod/` directory
(under `public/mod/` for the public layout). Complete Moodle Notifications or the
normal administrator CLI upgrade on the intended **test site** first.

Component: `mod_videolearningtool`. This is independent of the internal predecessor
`mod_videotrack`: no activity/data/config migration, alias, uninstall or production
repair is performed. New activities receive new Moodle ids. Configure the new
component's site defaults and permissions explicitly. Existing old activities and
MBZ backups stay associated with the previous component. See [provenance](PROVENANCE.md).

## Candidate checks and known issues

Native builds for all 48 AMD modules are included. Canonical PHP checks,
PHPUnit/Behat, strict validation and fresh-install/populated-uninstall checks
remain acceptance gates. The six-job CI
covers Moodle 5.0–5.3 with MariaDB and PostgreSQL on the selected branches.
Historical predecessor test results are not new-component passes.

At the maintainer's request the following reports are deferred beyond the identity
conversion: course backup failure on the production Moodle 5.0 site, tracking with
student/nonediting-teacher dual roles, and some YouTube 100% boundary cases. This
candidate preserves the baseline behaviour and does not claim those corrected.
Active diagnostics must run on an isolated test site; production is restricted
to existing-data/log reads under the maintainer's zero-change requirement.

## Documentation and support

- [Documentation index](docs/en/00_INDEX.md) and [Italian documentation](docs/it/00_INDEX.md).
- [Release history and 1.0.3 changes](CHANGELOG.md).
- [Database schema](docs/VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md).
- [Privacy](PRIVACY.md).
- [Issues](https://github.com/pierpaolo17/moodle-mod_videolearningtool/issues).

GPLv3 or later. Original source copyright notices are retained.

The network notice appears below the video. Queued viewing intervals remain provisional until Moodle confirms them. The diagnostic shows browser failure time and Moodle log time in the viewer’s timezone.

Follow-up: verify browser focus and visibility events with the display device reported during the two-screen test (https://amzn.eu/d/07siyWE2).
