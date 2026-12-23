# Video Learning Tool changelog

## 1.0.3 - 2026-12-18

- Build 2026122301: restore language key ordering and align the browser and snapshot checks with
  the delivery notice placement and the trusted YouTube rollback position.

- Build 2026122300: show delivery notices below the player, keep provisional intervals visible during retries,
  log recovered segments and both diagnostic times, and return blocked YouTube jumps to the preceding position.

- Verify the installed AJAX function names against the component declarations during the lifecycle check.
- Refresh 17 AMD modules and their source maps from the native Moodle build.
- Complete playback-origin API documentation and resolve playback diagnostics coding-standard findings.

- Preserve the original order of identical report labels in descending sorts. Verify automatic attention pauses separately from manual pauses and check the heartbeat diagnostics endpoint in the AJAX contract.

- Persist playback requests locally and pause the player when delivery fails. Retry every five seconds,
  in capture order, with the original request IDs. Resume active playback after server confirmation.
- Keep existing server credit limits and distinguish a rejected segment from a transport failure.
- Scope pending segments to the learner and video. Handle quota failures and delayed playback starts.

## 1.0.2 - development

- Reorganise playback settings and provider preparation. Add formatted teacher content,
  acknowledgement placement, a reaction bar under the player and course navigation.

- Bridge gaps of up to one second between server-validated viewing intervals when updating or rebuilding coverage.
- Pause and rewind after the first explicit heartbeat rejection, allowing the learner to start a fresh tracking window.
- Log playback starts and distinguish player, focus and random attention pauses in Moodle logs.
- Preserve saved coverage during permitted seeks. Keep the existing seek restrictions.
- Add sortable teacher report tables and link student names to course profiles.

## 1.0.1 - 2026-12-11

- Apply the activity focus control in both site modes. Close the active viewing segment
  when focus is lost beyond the grace period, then rewind five seconds from its saved end.
  Keep the course exception for visible split-screen use.
- Require saved coverage at the configured end for end-gated acknowledgement when full
  focus control applies. Continue to support watching the remaining credits.
- Separate the playable media timeline from the teacher's tracking cutoff. Restore the
  latest playback position after rewinding, and use the media position for personal
  notes and bookmarks. Include the Vimeo startup and resume fixes.
- Port the corresponding server, player and regression-test changes from internal
  VideoTrack 1.8.1 through 1.8.3. The existing component schema and data need no migration.

## 1.0.0 - 2026-12-01

### Initial independent component (release candidate)

- Start `mod_videolearningtool`, folder `mod/videolearningtool`, from the verified
  internal VideoTrack 1.8.0 baseline. Keep GPL attribution and a separately labelled
  historical development record; this is unrelated to the catalogue namesake.
- Rename tables/owner fields, callbacks, namespaces, capabilities, services, cache,
  files, backup/restore identifiers, AMD ids, selectors, language packs and docs.
- Use a fresh-install baseline, no old-component migration, and guarded initial
  lifecycle CI. Keep one codebase and the existing six Moodle 5.0–5.3 CI jobs.
- Correct initial CI integration: retain the 22-key fresh-schema contract without
  requiring predecessor migration code, and fix canonical multi-line foreach
  formatting. No schema or tracking behaviour change is introduced.
- Preserve functional behaviour. Defer the reported backup, mixed-role and
  YouTube 100% issues at the maintainer's request; do not claim these solved.
- Include 48 native AMD builds/maps verified under Node 22.23.4, with PHP lint
  passing for 210 files. Correct identity-length PHPCS findings; complete
  canonical/CI/server acceptance of the delivered candidate remains pending.

Historical internal source record: [predecessor changelog](docs/history/INTERNAL_VIDEOTRACK_CHANGELOG_1_8_0.md).
