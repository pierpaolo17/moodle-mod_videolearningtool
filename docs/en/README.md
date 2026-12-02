# Video Learning Tool documentation

This directory contains the current English user, administrator and developer documentation for
Video Learning Tool 1.0.0. Start with [`00_INDEX.md`](00_INDEX.md).

The documentation is deliberately version-local: it explains the code shipped in this release and
does not embed the evolution of older releases. Use the root `CHANGELOG.md` for a concise release
history and the corresponding Git tag when older implementation details are required.

Documentation changes must be mirrored in `docs/it/`, checked against the source and included in the
same release evidence as code changes.

Maintainers configuring or reading repository automation should use
[`23_GITHUB_ACTIONS_CI.md`](23_GITHUB_ACTIONS_CI.md).

The maintainability exit decision and debt register are in [`25_MAINTAINABILITY_EXIT.md`](25_MAINTAINABILITY_EXIT.md).

- [Security review corrections](29_SECURITY_REVIEW.md)

- [Optional Microsoft activity references and portable backup](41_MICROSOFT_ACTIVITY_REFERENCES.md).

- [Report replay and authoritative provider events](42_REPORT_REPLAY_STATE.md).

- [Every-save source duration validation](43_SOURCE_DURATION_VALIDATION.md).

- [Activity copies, CSV availability and recalculation](44_ACTIVITY_COPY_CSV_MAINTENANCE.md).

[Administrator check of the saved Microsoft activity reference](45_MICROSOFT_ACTIVITY_CHECK.md).

Release **1.8.0**, 30 November 2026: [release and upgrade notes](46_RELEASE_1_0_0.md).
