# Video Learning Tool changelog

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
