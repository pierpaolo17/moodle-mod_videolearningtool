# Roles, capabilities and participation

Video Learning Tool never infers learner status from a role name or report permission. Moodle capabilities in the relevant
context are authoritative, and one user may legitimately hold learner and staff permissions at the same time.

## Capability map

| Capability | Context | Purpose |
|---|---|---|
| `mod/videolearningtool:addinstance` | Course | Add the activity. |
| `mod/videolearningtool:view` | Module | Open the activity. |
| `mod/videolearningtool:participate` | Module | Generate learner tracking and personal-study data. |
| `mod/videolearningtool:viewownreport` | Module | View own progress/interactions. |
| `mod/videolearningtool:viewreport` | Module | Legacy/general report entry permission. |
| `mod/videolearningtool:viewaggregatereport` | Module | View privacy-thresholded aggregates without learner filter. |
| `mod/videolearningtool:viewindividualreport` | Module | View learner-level and exact in-scope data. |
| `mod/videolearningtool:exportaggregatereport` | Module | Export aggregate report data. |
| `mod/videolearningtool:exportindividualreport` | Module | Export learner-level personal data. |
| `mod/videolearningtool:viewcoursereport` | Course | Open the course Video Learning Tool dashboard. |
| `mod/videolearningtool:managereactions` | Module | Reset a visible learner’s activity data from the full report; legacy technical key retained. |
| `mod/videolearningtool:grade` | Module | Manage Video Learning Tool grades. |
| `mod/videolearningtool:overrideplayersettings` | Course | Override site-enforced player defaults. |
| `mod/videolearningtool:overridecompletionsettings` | Course | Override site-enforced Video Learning Tool completion defaults. |

## Participation contract

Users with `participate` are in learner runtime: playback sessions, progress, reactions, notes, bookmarks,
acknowledgement and related events may be written when the feature is enabled. Users without it see a non-tracking
preview even if they can view reports. A dual-role user with both participation and reporting remains a tracked
learner while also receiving authorised report controls.

Course reports use Moodle enrolment, group and cohort scope in addition to capabilities. Hidden/deleted users and
role changes must be handled through Moodle APIs, not hard-coded archetype assumptions.

## Focus exception group

`mod_videolearningtool_focus_exception` is a hidden, non-participating course group used only when the site focus policy is
strict. Membership changes visible-window blur handling from strict to hidden-only. It grants no capability and
does not bypass hidden-tab, playback-credit, completion or report rules.

## Administration guidance

- grant personal-data report/export capabilities only to roles that need them;
- do not grant `participate` to preview-only staff unless tracking them is intentional;
- revoke override capabilities when player/completion policy must be centrally enforced;
- test custom and dual roles explicitly after permission changes;
- review group/cohort scope before interpreting or exporting report data.

## Per-student report reset authorisation

The reset POST requires full report access, `mod/videolearningtool:managereactions`, a valid sesskey and a learner
inside the viewer's scope before deletion. This matches the existing button gate. Viewing permission alone
does not authorise reset. The technical capability/role grants remain unchanged; activity reaction editing
continues to use Moodle's separate activity-editing permission. Read-only reports, grades, ownership, group
scope and all other mutation paths retain their existing rules. The direct-POST denial and authorised reset
scenarios are candidate regressions awaiting native CI; see the [current review](27_LANGUAGE_REVIEW.md).
