# Video Learning Tool 1.0.0 documentation

Current component: **1.0.0** (`2026120100`). [Release](46_RELEASE_1_0_0.md).

# Indice della documentazione Video Learning Tool

Questa è la documentazione italiana autorevole di Video Learning Tool **1.0.0** (`2026120100`), compatibile
con Moodle 5.0–5.3. Descrive esclusivamente l'albero corrente. La cronologia delle release appartiene
al `CHANGELOG.md` principale e al tag sorgente della versione interessata.

## Da dove iniziare

1. [`funzionalita.md`](funzionalita.md) — guida completa per utenti e amministratori.
2. [`01_DEVELOPER_GUIDE.md`](01_DEVELOPER_GUIDE.md) — workflow di sviluppo sicuro e confini di fiducia.
3. [`02_ARCHITECTURE.md`](02_ARCHITECTURE.md) — componenti, responsabilità e integrazioni.
4. [`struttura_tecnica.md`](struttura_tecnica.md) — mappa tecnica sintetica per orientarsi.

## Documentazione di riferimento

5. [`03_FILE_INVENTORY.md`](03_FILE_INVENTORY.md) — tutti i file non documentali distribuiti.
6. [`04_FUNCTION_INVENTORY.md`](04_FUNCTION_INVENTORY.md) — callable PHP e AMD nominati.
7. [`05_VARIABLE_INVENTORY.md`](05_VARIABLE_INVENTORY.md) — tabelle, impostazioni, capability, servizi e file area.
8. [`06_RUNTIME_FLOWS.md`](06_RUNTIME_FLOWS.md) — flussi correnti dal caricamento pagina alla persistenza.
9. [`07_BUILD_TEST_RELEASE.md`](07_BUILD_TEST_RELEASE.md) — build, validazione e gate di release.
10. [`08_MAINTENANCE_RULES.md`](08_MAINTENANCE_RULES.md) — regole obbligatorie di manutenzione.
11. [`09_DOCUMENTATION_AUDIT.md`](09_DOCUMENTATION_AUDIT.md) — audit di copertura, freschezza e parità.
12. [`10_BOOKMARKS_AND_ANALYTICS.md`](10_BOOKMARKS_AND_ANALYTICS.md) — dati di studio personali e analytics aggregati.
13. [`11_INTEGRITY_AND_FOCUS.md`](11_INTEGRITY_AND_FOCUS.md) — segnali diagnostici e politica focus.
14. [`12_ACKNOWLEDGEMENT.md`](12_ACKNOWLEDGEMENT.md) — presa visione learner versionata.
15. [`13_SECURITY_TRUST_BOUNDARIES.md`](13_SECURITY_TRUST_BOUNDARIES.md) — autorità server e modello di sicurezza.
16. [`14_INSTALL_UPGRADE_BACKUP_RESTORE.md`](14_INSTALL_UPGRADE_BACKUP_RESTORE.md) — operazioni sul ciclo di vita dati.
17. [`15_MEDIA_PROVIDERS_DURATION.md`](15_MEDIA_PROVIDERS_DURATION.md) — contratti HTML5, YouTube e Vimeo.
18. [`16_ROLES_CAPABILITIES.md`](16_ROLES_CAPABILITIES.md) — partecipazione e modello dei permessi.
19. [`17_TRACKING_COMPLETION_GRADEBOOK.md`](17_TRACKING_COMPLETION_GRADEBOOK.md) — evidenze viste e risultati.
20. [`18_PRIVACY_RETENTION.md`](18_PRIVACY_RETENTION.md) — dati personali, Privacy API e retention.
21. [`19_ACCESSIBILITY.md`](19_ACCESSIBILITY.md) — tastiera, focus, reflow e tecnologie assistive.
22. [`20_TROUBLESHOOTING.md`](20_TROUBLESHOOTING.md) — diagnostica operativa per sintomo.
23. [`21_CLI_DIAGNOSTICS.md`](21_CLI_DIAGNOSTICS.md) — validatore in sola lettura e benchmark Analytics.
24. [`22_TEST_BROWSER_BEHAT.md`](22_TEST_BROWSER_BEHAT.md) — copertura browser deterministica.
25. [`23_GITHUB_ACTIONS_CI.md`](23_GITHUB_ACTIONS_CI.md) — matrice CI, gate, artefatti e diagnostica del repository.
26. [`24_ANALISI_STATICA.md`](24_ANALISI_STATICA.md) — perimetro, esecuzione e risanamento PHPStan, Psalm e PHPMD.

27. [`25_USCITA_MANUTENIBILITA.md`](25_USCITA_MANUTENIBILITA.md) — decisione di uscita U-017, debito residuo e gate di accettazione.

28. [`26_USCITA_BROWSER.md`](26_USCITA_BROWSER.md) — evidenze uscita U-007, scope copertura e passaggio a U-020 manuale.

29. [`27_REVISIONE_LINGUE.md`](27_REVISIONE_LINGUE.md) — scope semantico assistito completo, permessi reset ed evidenze manuali circoscritte.

30. [`28_USCITA_PRODUZIONE.md`](28_USCITA_PRODUZIONE.md) — test integrati sul ciclo di vita, callback reset standard ed evidenze di produzione residue.

## Artefatti database ed ER

- [Riferimento database/ER](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md)
- [Sorgente Mermaid](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.mmd)
- [SVG accessibile](../VIDEOLEARNINGTOOL_DB_ER_SCHEMA.svg)

Il riferimento ER distingue dichiarazioni XMLDB, collegamenti Moodle standard, riferimenti condizionali
e snapshot denormalizzati. Una linea del diagramma non implica da sola un vincolo fisico nel database.

## Parità linguistica

L'albero inglese in `docs/en/` ha lo stesso perimetro e la stessa struttura documentale. I nomi dei file
differiscono solo dove viene mantenuta una denominazione italiana consolidata. Una release non è completa
finché entrambi gli alberi e le README principali non concordano con il codice corrente.

- [Correzioni delle revisioni di sicurezza](29_REVISIONE_SICUREZZA.md)

31. [`30_MICROSOFT_GRAPH.md`](30_MICROSOFT_GRAPH.md) — diagnostica autenticata esplicita dei metadati; riproduzione da implementare.

32. [`31_SOURCE_POLICY.md`](31_SOURCE_POLICY.md) — interruttori sorgenti, controlli e valutazione del repository Zoom opzionale.

33. [`32_MICROSOFT_WEB_CHECK.md`](32_MICROSOFT_WEB_CHECK.md) — pagina diagnostica Microsoft per amministratori e verifica esplicita dei metadati.

34. [`33_MICROSOFT_USER_ACCESS.md`](33_MICROSOFT_USER_ACCESS.md) — diagnostica separata sistema/utente corrente e confine dell’autorizzazione studente.

35. [`34_MICROSOFT_PROVIDER_PAGE.md`](34_MICROSOFT_PROVIDER_PAGE.md) — apertura della pagina provider personale, URL privato e confine dell’identità browser.

36. [`35_MICROSOFT_USER_CONNECTION.md`](35_MICROSOFT_USER_CONNECTION.md) — collegamento OAuth core personale esplicito e ritorno monouso.

37. [`36_CI_BEHAT_EVIDENCE.md`](36_CI_BEHAT_EVIDENCE.md) — conservazione dump browser dopo i rerun e interpretazione dello stato finale.

38. [`37_MICROSOFT_PRIVATE_PREVIEW.md`](37_MICROSOFT_PRIVATE_PREVIEW.md) — anteprima Microsoft privata del richiedente, richieste e gate telemetria rimanenti.

39. [`38_MICROSOFT_VIDEO_REFERENCES.md`](38_MICROSOFT_VIDEO_REFERENCES.md) — identità riutilizzabile e nuova diagnostica video personale.

- [39_TRACKING_RECOVERY_HOTFIX.md](39_TRACKING_RECOVERY_HOTFIX.md) — Continuità della visione, recupero storico esplicito e installazione conservativa.

- [40_MICROSOFT_VIDEO_SEARCH.md](40_MICROSOFT_VIDEO_SEARCH.md) — ricerca video Microsoft personale.

- [Riferimenti Microsoft facoltativi e backup portabile](41_MICROSOFT_ACTIVITY_REFERENCES.md).

- [Replay da report ed eventi autorevoli del provider](42_REPORT_REPLAY_STATE.md).

- [Controllo durata a ogni salvataggio](43_SOURCE_DURATION_VALIDATION.md).

- [Copie delle attività, disponibilità CSV e ricalcolo](44_ACTIVITY_COPY_CSV_MAINTENANCE.md).

[Verifica amministrativa del riferimento Microsoft salvato](45_MICROSOFT_ACTIVITY_CHECK.md).

Release **1.8.0**, 30 novembre 2026: [note di rilascio e aggiornamento](46_RELEASE_1_0_0.md).

- [Repository and initial release workflow](47_REPOSITORY_RELEASE_WORKFLOW.md).
