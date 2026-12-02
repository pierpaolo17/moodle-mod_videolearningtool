# Video Learning Tool 1.0.0 documentation

Current component: **1.0.0** (`2026120100`). [Release](46_RELEASE_1_0_0.md).

# Video Learning Tool documentation index

This is the authoritative English documentation for Video Learning Tool **1.0.0** (`2026120100`),
supporting Moodle 5.0–5.3. It describes the current tree only. Release history belongs in the
root `CHANGELOG.md` and in the source tag for the relevant version.

## Start here

1. [`funzionalita.md`](funzionalita.md) — complete user and administrator guide.
2. [`01_DEVELOPER_GUIDE.md`](01_DEVELOPER_GUIDE.md) — safe development workflow and trust boundaries.
3. [`02_ARCHITECTURE.md`](02_ARCHITECTURE.md) — components, responsibilities and integrations.
4. [`struttura_tecnica.md`](struttura_tecnica.md) — compact technical map for orientation.

## Reference documentation

5. [`03_FILE_INVENTORY.md`](03_FILE_INVENTORY.md) — every distributed non-documentation file.
6. [`04_FUNCTION_INVENTORY.md`](04_FUNCTION_INVENTORY.md) — named PHP and AMD callables.
7. [`05_VARIABLE_INVENTORY.md`](05_VARIABLE_INVENTORY.md) — tables, settings, capabilities, services and file areas.
8. [`06_RUNTIME_FLOWS.md`](06_RUNTIME_FLOWS.md) — current runtime sequences from page load to persistence.
9. [`07_BUILD_TEST_RELEASE.md`](07_BUILD_TEST_RELEASE.md) — build, validation and release gates.
10. [`08_MAINTENANCE_RULES.md`](08_MAINTENANCE_RULES.md) — mandatory rules for safe maintenance.
11. [`09_DOCUMENTATION_AUDIT.md`](09_DOCUMENTATION_AUDIT.md) — scope, freshness and parity audit.
12. [`10_BOOKMARKS_AND_ANALYTICS.md`](10_BOOKMARKS_AND_ANALYTICS.md) — personal study data and aggregate analytics.
13. [`11_INTEGRITY_AND_FOCUS.md`](11_INTEGRITY_AND_FOCUS.md) — diagnostic signals and focus policy.
14. [`12_ACKNOWLEDGEMENT.md`](12_ACKNOWLEDGEMENT.md) — versioned learner acknowledgement.
15. [`13_SECURITY_TRUST_BOUNDARIES.md`](13_SECURITY_TRUST_BOUNDARIES.md) — server authority and security model.
16. [`14_INSTALL_UPGRADE_BACKUP_RESTORE.md`](14_INSTALL_UPGRADE_BACKUP_RESTORE.md) — data lifecycle operations.
17. [`15_MEDIA_PROVIDERS_DURATION.md`](15_MEDIA_PROVIDERS_DURATION.md) — HTML5, YouTube and Vimeo contracts.
18. [`16_ROLES_CAPABILITIES.md`](16_ROLES_CAPABILITIES.md) — participation and permission model.
19. [`17_TRACKING_COMPLETION_GRADEBOOK.md`](17_TRACKING_COMPLETION_GRADEBOOK.md) — watched evidence and outcomes.
20. [`18_PRIVACY_RETENTION.md`](18_PRIVACY_RETENTION.md) — personal data, Privacy API and retention.
21. [`19_ACCESSIBILITY.md`](19_ACCESSIBILITY.md) — keyboard, focus, reflow and assistive-technology contract.
22. [`20_TROUBLESHOOTING.md`](20_TROUBLESHOOTING.md) — symptom-led operational diagnostics.
23. [`21_CLI_DIAGNOSTICS.md`](21_CLI_DIAGNOSTICS.md) — read-only validator and analytics benchmark.
24. [`22_BEHAT_BROWSER_TESTS.md`](22_BEHAT_BROWSER_TESTS.md) — deterministic browser coverage.
25. [`23_GITHUB_ACTIONS_CI.md`](23_GITHUB_ACTIONS_CI.md) — repository CI matrix, gates, artifacts and diagnostics.
26. [`24_STATIC_ANALYSIS.md`](24_STATIC_ANALYSIS.md) — PHPStan, Psalm and PHPMD scope, execution and remediation policy.

27. [`25_MAINTAINABILITY_EXIT.md`](25_MAINTAINABILITY_EXIT.md) — U-017 exit decision, residual debt and acceptance gates.

28. [`26_BROWSER_EXIT_AUDIT.md`](26_BROWSER_EXIT_AUDIT.md) — U-007 exit evidence, coverage scope and handoff to manual U-020.

29. [`27_LANGUAGE_REVIEW.md`](27_LANGUAGE_REVIEW.md) — complete assisted semantic scope, reset authorisation findings and scoped manual evidence.

30. [`28_PRODUCTION_EXIT_AUDIT.md`](28_PRODUCTION_EXIT_AUDIT.md) — integrated lifecycle tests, standard reset discovery and remaining production evidence.

## Database and ER artefacts

- [Database/ER reference](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md)
- [Mermaid source](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.mmd)
- [Accessible SVG](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.svg)

The ER reference distinguishes XMLDB declarations, standard Moodle links, conditional references and
denormalised snapshots. Do not infer a physical database constraint from a diagram line alone.

## Language parity

The Italian tree under `docs/it/` has the same scope and document structure. File names differ only
where an established Italian name is retained. A release is not documentation-complete until both
trees and the root README pair agree with the current code.

- [Security review corrections](29_SECURITY_REVIEW.md)

31. [`30_MICROSOFT_GRAPH.md`](30_MICROSOFT_GRAPH.md) — explicit authenticated metadata diagnostics; playback remains a later gate.

32. [`31_SOURCE_POLICY.md`](31_SOURCE_POLICY.md) — site source switches, enforcement and optional Zoom repository assessment.

33. [`32_MICROSOFT_WEB_CHECK.md`](32_MICROSOFT_WEB_CHECK.md) — administrator Microsoft diagnostic page and explicit metadata form.

34. [`33_MICROSOFT_USER_ACCESS.md`](33_MICROSOFT_USER_ACCESS.md) — separate system/current-user diagnostics and the learner-authorisation boundary.

35. [`34_MICROSOFT_PROVIDER_PAGE.md`](34_MICROSOFT_PROVIDER_PAGE.md) — personal provider-page handoff, private URL and browser identity boundary.

36. [`35_MICROSOFT_USER_CONNECTION.md`](35_MICROSOFT_USER_CONNECTION.md) — explicit personal core OAuth connection and one-use return boundary.

37. [`36_CI_BEHAT_EVIDENCE.md`](36_CI_BEHAT_EVIDENCE.md) — browser dump retention across retries and completion-state interpretation.

38. [`37_MICROSOFT_PRIVATE_PREVIEW.md`](37_MICROSOFT_PRIVATE_PREVIEW.md) — caller-only native Microsoft preview, request boundaries and remaining telemetry gates.

39. [`38_MICROSOFT_VIDEO_REFERENCES.md`](38_MICROSOFT_VIDEO_REFERENCES.md) — reusable identity and fresh personal video diagnostics.

- [39_TRACKING_RECOVERY_HOTFIX.md](39_TRACKING_RECOVERY_HOTFIX.md) — Tracking continuity, explicit historical repair and data-preserving deployment.

- [40_MICROSOFT_VIDEO_SEARCH.md](40_MICROSOFT_VIDEO_SEARCH.md) — personal Microsoft video search.

- [Optional Microsoft activity references and portable backup](41_MICROSOFT_ACTIVITY_REFERENCES.md).

- [Report replay and authoritative provider events](42_REPORT_REPLAY_STATE.md).

- [Every-save source duration validation](43_SOURCE_DURATION_VALIDATION.md).

- [Activity copies, CSV availability and recalculation](44_ACTIVITY_COPY_CSV_MAINTENANCE.md).

[Administrator check of the saved Microsoft activity reference](45_MICROSOFT_ACTIVITY_CHECK.md).

Release **1.8.0**, 30 November 2026: [release and upgrade notes](46_RELEASE_1_0_0.md).

- [Repository and initial release workflow](47_REPOSITORY_RELEASE_WORKFLOW.md).
