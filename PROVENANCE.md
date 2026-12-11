# Source provenance and independent component

Video Learning Tool 1.0.0 is based on the maintainer's internal VideoTrack 1.8.0:

- Source commit: `7f859ec80e4a93937b0b3da29bba204379899738`.
- Source tree: `93b6c28c62e505eceb3579a74f5f518238c42fc1`.
- Actual install ZIP SHA256: `1727544ed6d334440a77ee5f51caa903170a07364f8cbc31a5eb7ad5437450de`.
- 507 distributed files match that source export exactly; source1.8.0 CI and
  Moodle 5.0/5.3 server automatic checks were reviewed before conversion.

The internal development name collided with an unrelated existing Moodle plugin.
No authorship, code, approvals or history from that unrelated plugin is claimed.
Original copyright and GPL notices remain. Public history for this new component
starts at 1.0.0; older release numbers in inherited design notes refer to the
internal predecessor and are not releases of mod_videolearningtool.

This is a new installation, not an upgrade path from mod_videotrack. It does not
rename the previous plugin's real database tables, transfer its data or uninstall
it. Existing old-component activities and backups remain bound to that component.

Pending issues and deferred functional work are described in the current release
notes. The candidate must receive its own native/CI/server acceptance; previous
results are not relabelled as successful new-component execution.

## Native preparation evidence — 2026-12-02

The test-server return archive has SHA-256 `a2136588267595460ef72d841d14f62dae643b8be82803c26119ae63780d104f`.
Its input source payload matches the prepared candidate exactly. Native Grunt AMD
completed under Node 22.23.4: all 48 source hashes are unchanged, the 48 compiled
modules use the new component id, and all 48 maps include their matching source.
Native PHP lint passed for all 210 PHP files. PHPCBF corrected eight language-file
headers.

The returned canonical report contains zero errors and 53 warnings: 51 long lines
following the longer component name and two unnecessary internal guards in pure
initial-hook libraries. Those findings are addressed in the delivered source;
canonical revalidation of those edits remains a CI gate. No PHPCS exclusions were
added. PHP executable-token comparison preserves the reviewed code behaviour;
the long Behat expressions retain the same positional captures.

This preparation did not bootstrap Moodle or run database commands. It is not a
new-component installation, PHPUnit/Behat run or production acceptance. The six
CI jobs and subsequent test-server installation are still required.

## 1.0.1 functional update

The independent 1.0.0 baseline is commit `92dfcfb2bd09e450106a0bc6581b40b84517fb36`.
The focus, acknowledgement, media timeline and provider changes were ported through
internal VideoTrack commit `21b451d105a2a3f6be4aa561f28512974768c276`.
The component uses its own table names, services, player modules and course exception group.
