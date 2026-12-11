# Learner acknowledgement

The configured duration marks the end of certified coverage. Playback, resume and personal annotations use the provider timeline, including the credits. The server validates media segments for interaction timestamps and limits the coverage used for completion to the configured interval.

The feature is disabled by default and has a dedicated activity-form section. The teacher supplies formatted text and selects “any time” or “after the final video second”. The current version hash includes text, format and timing.

When playback reaches the duration set by the teacher, the player immediately sends the viewing segment to Moodle. If the saved interval covers that point, the checkbox becomes available while any remaining credits continue to play. The learner must select it and submit the confirmation. The one-second tolerance applies at the natural media end. The server checks saved progress again on form submission using `sesskey`.

In either site mode, when focus pausing applies to a learner outside the course exception group, a new end-gated confirmation requires a saved viewing interval that reaches the final second. The player’s last resume position alone cannot enable confirmation. Existing confirmations remain valid under the original statement hash.

`videolearningtool_acknowledge` stores the user/activity ids, statement hash, activity version, confirmation time and immutable viewed-seconds/percentage snapshot. Older records without snapshots are reported as unavailable, not zero. A text/timing change requires a new current confirmation.

Custom completion can require the current acknowledgement. Per-student reports show status, date and snapshot. Analytics/export show current-version confirmations, distinct students, average progress and legacy-missing count, with separate privacy suppression for counts and progress contributors.

Privacy API, retention, reset and user-data backup/restore cover acknowledgements. The full statement is not duplicated in each user row.

## Acknowledgement, AND/OR and overall Moodle completion

When enabled as a completion condition, the current acknowledgement is one input to the custom Video Learning Tool
rule, alongside any enabled percentage and reaction conditions. AND requires every enabled Video Learning Tool
condition; OR can be satisfied by any one. Therefore acknowledgement is not an unconditional prerequisite
when OR has another satisfied condition. The native Moodle activity may have additional requirements.
`videolearningtool_state.iscompleted` stores the custom Video Learning Tool result; it is not the complete Moodle activity
state. The completion API recomputes the same custom rule when asked. No completion behaviour is changed.
