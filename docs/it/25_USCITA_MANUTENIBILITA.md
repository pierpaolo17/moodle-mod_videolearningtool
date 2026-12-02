# Audit di uscita U-017: manutenibilità

## Evidenze correnti

La 1.7.258 reale è accettata; l'[audit corrente](09_DOCUMENTATION_AUDIT.md) registra
le evidenze complete e il perimetro della candidata 1.7.259. I checkpoint precedenti
sotto conservano gli stati originari da eseguire come evidenza storica.
Il manuale di accessibilità Moodle 5.3 resta in standby.

## 1.7.258: completamento delle correzioni di sicurezza

Baseline reale accettata257/main d6e8705e:422 file corrispondenti, PHPCS/lint server173
puliti, PHPUnit414/4695 e strict10/0/0 su50/53, build AMD invariati, CI candidata/main a sei
job, Behat52/1154 senza rerun e tre percorsi lifecycle nei job50/53MariaDB previsti.
SHA-256 pacchetto:59fff2d7214a6828c1544b896d489ecebb8bbefb1821e72c6a3384ca845cc504.

La candidata258 aggiunge15 metodi PHPUnit e due scenari browser, compreso backup/ripristino
reale con vecchio XML modificato. PHP/Moodle non disponibili localmente: prove native
PHPCS/lint/statiche/PHPUnit/Behat/lifecycle e accettazione di ZIP/server restano da eseguire.
Grunt AMD Moodle reale Node22 superato: solo due sorgenti e quattro build/mappe cambiano.
Smoke AMD e test adapter passano. Tre script Node storici falliscono ugualmente su257/258:
privacy_static_test e backup_restore_static_test hanno contratti precedenti ai refactor;
tracker_segment_test non ha la dipendenza core/str nel suo harness. È debito preesistente,
non test nativi superati. Un nuovo punteggio di sicurezza richiede una nuova scansione.
I rilievi nativi257 PHPMD28 e Psalm740/768 restano registrati, senza dichiarare zero warning.

Nessuna modifica a schema/savepoint/servizi/task retention/OAuth. Nessuna bonifica generale
dei dati pregressi, come richiesto; dataset demo conservato. Accessibilità manuale5.3 ancora
in standby; verifica visiva Tiles da eseguire. Dopo l'accettazione finale completa si passa
direttamente alla patch successiva, senza riconferma. Nuove sorgenti prima dell'App; prova
App → browser saltata.

[Completamento delle correzioni di sicurezza](29_REVISIONE_SICUREZZA.md).

## 1.7.258: correzioni delle revisioni di sicurezza

La baseline accettata è la 1.7.256 reale/main 26cf86ed: 418 file corrispondenti,
PHPCS/lint server puliti su 171 file, PHPUnit 396/4581 su Moodle 5.0/5.3, build Grunt invariati,
strict 10/0/0 su entrambe le istanze e CI candidata/main a sei job con i percorsi lifecycle previsti.
La candidata 1.7.257 aggiunge 18 metodi di regressione nativi, non eseguiti in questo workspace.
Restano da eseguire controlli canonici/statici/PHPUnit/Behat/lifecycle e accettazione di ZIP/server.
Una nuova scansione esterna è necessaria prima di attribuire un nuovo punteggio alla release.

Restano aperte la cancellazione definitiva di note/segnalibri e la gestione dei backup precedenti.
Il loro comportamento di soft-delete/retention non cambia. Separazione degli helper DDL,
riordino generale dei controller, chiavi browser per utente e download Analytics solo POST restano
lotti distinti. La configurazione OAuth Microsoft resta locale: nessun accesso remoto o nuovo player.
Le nuove sorgenti seguiranno questo lotto di sicurezza e l’App verrà dopo. La prova App → browser
è saltata, l’estensione sottotitoli multilingua è rinviata, il manuale Moodle 5.3 resta in standby
e i dati sintetici della demo sono conservati.

[Correzioni delle revisioni di sicurezza](29_REVISIONE_SICUREZZA.md).

## 1.7.257: base delle connessioni ai provider

La255 reale/main36ab70ed è accettata:415 file corrispondenti, PHPCS/lint server168 puliti, Unit385/4540 su50/53 e strict10/0/0; CI candidata/main a sei job con52/1154 Behat e storie lifecycle selezionate superate. Il benchmark distribuito255 conferma current_userid10 e6/92 query mediane in40 campioni.

Questa candidata aggiunge il riferimento al servizio OAuth Microsoft nelle impostazioni sito (predefinito: Nessuno), un servizio di verifica locale in sola lettura e provider_status.php. Le credenziali restano gestite dal core. I controlli verificano tipo provider, abilitazione/uso per servizi, configurazione client, HTTPS degli endpoint/sito e stato locale dell’account di sistema/scopi core. Non scambiano o rinnovano token e non contattano Microsoft. OneDrive/SharePoint non è ancora una sorgente video selezionabile.

Il manutentore dà ora priorità alle sorgenti autenticate: OneDrive/SharePoint, Zoom Cloud Recording e poi Google Drive; l’App seguirà. La prova App → browser/HTTPS è esplicitamente saltata. L’estensione completa dei sottotitoli multilingua è rinviata perché non è circoscrivibile con sufficiente affidabilità a una sola release tra HTML5 e overlay dei provider. Trascrizioni e sottotitoli esistenti restano disponibili. Il manuale di accessibilità Moodle 5.3 resta in standby.

La validazione nativa della candidata256 resta da eseguire. Inventari attesi:442 file repository/418 distribuiti,170 PHP distribuiti più1 helper repository,1141 callable PHP nominati (1134 distribuiti+7 solo repository),654 callable AMD e8 pacchetti da1001 chiavi. Schema, AMD, AJAX/player/tracking e CI restano invariati. I nuovi11 metodi PHPUnit richiedono esecuzione nativa; nessun PASS App o provider remoto è dichiarato. Le sezioni precedenti in attesa di prove sono checkpoint storici.

Albero corrente: Video Learning Tool **1.7.256** (`2026111301`).

## Decisione ed evidenze accettate

**U-017 è chiuso.** La sequenza pianificata di estrazioni strutturali termina con la 1.7.234 accettata. Conservare
le 24 segnalazioni revisionate sotto elencate con proprietari e condizioni di riapertura. Ulteriore lavoro
strutturale richiede un difetto concreto o un beneficio funzionale, non è un prerequisito automatico della fase successiva.

La baseline di uscita accettata è lo ZIP reale 1.7.234 di 399 file, SHA-256
`91c06840b8f832887e44f4ae737c59bb095d36233afecbfd00aa99a6aa870c54`, identico al commit unito
`4fa98cf9bcfabc4a411515af3678b3981f181538`. CI corretta e post-merge superano tutti i sei job con 369 test PHPUnit,
3.988 asserzioni, 24 scenari Behat / 357 step, dieci strict e 24 segnalazioni PHPMD invariate. PHPCS e lint PHP sono
puliti su 164 file. Il report server esatto su Moodle 5.0/5.3 supera PHPCS, lint, Grunt e la stessa suite PHPUnit.
Entrambi gli strict forniti danno 10 PASS / 0 WARN / 0 FAIL. Tutti i gate di uscita sono soddisfatti.

L’evidenza runtime corrente accettata è 1.7.240: sei job release/main superano Behat 50/1074,
PHPUnit 379/4076 e strict 10/0/0; ZIP reale/server/strict sono accettati. U-007 è chiuso nel
[proprio audit uscita](26_USCITA_BROWSER.md). La candidata 1.7.241 modifica solo documentazione/metadati.

## Revisione delle responsabilità

| Area | Proprietari attuali e confine conservato | Decisione di uscita |
|---|---|---|
| Report e Analytics | `report_access`, servizi query/filtri temporali/aggregazione, loader Analytics e servizi di presentazione/export. I controller mantengono routing e controlli di accesso espliciti. | Conservare scope e privacy esistenti; nessuna ulteriore piccola estrazione selezionata. |
| Pagina attività | `view.php` conserva contesto/bootstrap, configurazione e rendering. La route POST di presa visione richiede partecipazione, POST e sesskey, poi delega conferma e completamento. | Mantenere la route esplicita senza duplicare policy della presa visione negli helper di presentazione. |
| Form attività | `form_definition`, `form_playback_settings`, `form_reaction_settings`, proprietari di preprocessing e validazione. Il form mantiene hook Moodle, conteggio righe e ciclo delle bozze file. | La tranche pianificata sui campi è completa. L'orchestrazione residua è accettata. |
| Tracker PHP | Algebra intervalli, guardie del registro, aggiornamento atomico e completamento restano in `tracker`; la configurazione del completamento ha il proprio proprietario. | Conservare il proprietario coeso della transazione. Spostare rami di guardia fra servizi cambia il perimetro da dimostrare. |
| Tracking browser condiviso | `core/tracker` delega eventi, stato/tempo, heartbeat, lifecycle e coda segmenti a moduli dedicati. `core/api` centralizza validazione, trasporto, retry e scope delle richieste. | Le responsabilità condivise sono già esplicite. Le policy indipendenti dal provider restano qui. |
| Provider concreti | `player.js` è YouTube; `html5_player.js` possiede media/controlli nativi; `vimeo_player.js` lifecycle SDK, recupero e callback seek. Tutti usano tracker/player/API/adapter condivisi. | La sola dimensione non giustifica l'unificazione dei comportamenti asincroni. Piccoli wrapper/adattatori di configurazione sono duplicazione accettata. |
| Export | `csv_export` resta facciata; selezione campi, identità, writer eventi e valori timestamp hanno proprietari dedicati. | Conservare chiamanti e confini privacy/contesto. |
| Lifecycle Moodle | Callback, upgrade storici, retention privacy, backup/restore e gradebook mantengono gli ingressi del framework. | Conservare compatibilità e cronologia delle migrazioni. |

La revisione provider segue import/deleghe reali e percorsi seek, resume, salvataggio e lifecycle. Behat esistente
copre playback/seek/completamento/presa visione HTML5 e contratti adapter YouTube/Vimeo. Gli SDK esterni dei test
deterministici sono sostituiti da double: non costituiscono certificazione completa di provider/browser reali.
Estrarre ulteriormente alias o wrapper di configurazione cosmetici aggiungerebbe un ciclo build/validazione senza
isolare una nuova responsabilità di dominio. Riaprire il confine quando un difetto o una funzione ne dimostra l'utilità.

## Revisione degli effetti del tracker

`update_state()` conserva questo ordine: lock canonico attività/utente, transazione delegata, caricamento/creazione
stato, risoluzione replay, guardie sessione attiva/frontiera seek, credito server cumulativo, persistenza delle
evidenze accettate, aggregazione copertura validata e completamento, commit e rilascio. L'evento di completamento
segue il commit riuscito. L'endpoint emette eventi significativi e sincronizza il completamento Moodle solo per una
richiesta nuova accettata. Le uscite anticipate per replay e rifiuto restano distinte.

La revisione sorgente conferma che il percorso eccezioni richiede rollback e rilascio del lock. Questa release non
dichiara test con processi concorrenti per contesa del lock o guasti database iniettati: tali limiti restano espliciti
nell'audit di produzione/lifecycle. L'ordine delle mutazioni non viene riscritto per abbassare le metriche.

| Contratto | Evidenza |
|---|---|
| Credito da tempo server, velocità limitata e debito di tolleranza cumulativo | Test comportamentali esistenti in `tracker_test.php`. |
| Proprietà della sessione attiva, rifiuto tab obsoleto, chiusure pausa/lifecycle | Test esistenti sullo stato persistito in `tracker_test.php`; contratti lifecycle/provider condivisi. |
| Replay accettato e copertura unica invariata | Test persistito esistente; rafforzato dal nuovo caso endpoint/completamento. |
| Una richiesta rifiutata per budget resta rifiutata se ritentata più tardi | Nuovo `tracking_effects_test::test_budget_rejection_retry_preserves_state_and_audit_row()`. |
| Il seek rifiutato conserva la frontiera; il suo replay non azzera un budget successivo | Nuovo `tracking_effects_test::test_forward_rejection_keeps_frontier_and_does_not_replay_its_budget_reset()`. |
| Al limite intervalli, la copertura esatta è ricostruita soltanto dal registro validato | Nuovo `tracking_effects_test::test_live_interval_cap_rebuild_preserves_exact_validated_coverage()`. |
| Il retry autenticato conserva la riga completamento Moodle ed emette una volta gli eventi significativi/completamento | Nuovo `tracking_effects_test::test_external_completion_retry_keeps_persisted_effects_and_events_once()`. |
| Confini lock, commit, rollback ed effetti successivi | Revisione sorgente; contratti sorgente e test lifecycle/privacy esistenti mantenuti. Nessuna nuova dichiarazione su concorrenza/guasti iniettati. |

I test di uscita usano attività reali, studenti iscritti, tabelle registro/stato e sink eventi Moodle. I casi tracker
usano un tempo server fornito; il caso endpoint usa il tempo di produzione dopo un handshake esplicito precedente.
Non servono sleep o richieste di rete ai provider. Le righe rifiutate restano evidenze di audit e non entrano nella
copertura validata. Il caso limite intervalli verifica la ricostruzione database reale, non soltanto l'helper puro.

## Segnalazioni PHPMD residue revisionate

La CI release/main 1.7.240 accettata conferma **24** segnalazioni revisionate, con identità dei rilievi e
scope configurati conservati. La candidata 1.7.241 mantiene corpi di produzione e ruleset. Questo è un registro
esplicito del debito, non una soppressione, una dichiarazione di zero finding o un'accettazione
generica di segnalazioni future.

| File/proprietario | Segnalazioni | Motivo del mantenimento e condizione di riapertura |
|---|---:|---|
| `classes/external/save_segment.php` | 1 sulla lista parametri | La firma AJAX pubblica di dieci campi coincide con dichiarazione e chiamanti. Riaprire solo con una modifica deliberata del contratto. |
| `classes/local/csv_export.php` | 1 sul numero metodi pubblici | Facciata stabile con implementazioni dedicate. Riaprire per una modifica reale dell'API export mantenendo controlli di contesto e identità. |
| `classes/local/tracker.php` | 6 | Dimensione/API/complessità della classe e complessità, NPath e lunghezza di `update_state()`. Conservare insieme registro, stato ed effetti transazionali; ogni futura separazione deve rispettare la matrice sopra. |
| `db/upgrade.php` | 3 | Complessità, NPath e lunghezza riflettono migrazioni storiche ordinate. Non riscrivere upgrade distribuiti per una metrica. Riaprire per un difetto documentato di upgrade. |
| `lib.php` | 11 | Nove parametri formali inutilizzati su firme callback/pubbliche e due argomenti booleani consolidati. Conservare chiamanti Moodle/lifecycle; rivedere solo per una modifica concreta compatibile. |
| `mod_form.php` | 2 | Complessità della classe e lunghezza di `definition()` dopo la separazione di campi, validazione e preprocessing. Il form ha 23 metodi e conserva orchestrazione del framework. Riaprire per una modifica funzionale con un confine utile. |
| **Totale** | **24** | Nessuna riduzione di regole, perimetro o baseline degli analizzatori. |

## Fase corrente della roadmap

U-017 resta chiuso; U-007 è chiuso sulla milestone browser multiversione della 1.7.240 reale accettata.
Vedere le [evidenze uscita browser](26_USCITA_BROWSER.md). Disponibilità della rete pubblica non era un
prerequisito originario dell’automazione deterministica degli adapter; altri motori e risultati deploy
restano evidenze separate esplicite. La decisione documentale non elimina gate runtime/test/provider/analisi.

Segue [U-020/accessibilità manuale](19_ACCESSIBILITY.md#protocollo-evidenze-manuali-u-020), quindi review
semantica lingue e gate integrato produzione/lifecycle/privacy/benchmark su uno ZIP esatto. Il solo audit
non attiva una release funzionale; un finding concreto sì. La candidata 1.7.241 confeziona evidenze e
protocollo con i propri gate CI/pacchetto pendenti. Valutazione Moodle App e base provider autenticati
seguono i gate web, poi OneDrive/SharePoint, Zoom Cloud Recording, Google Drive e consolidamento.
Vedere anche [policy analisi](24_ANALISI_STATICA.md) e [gate release](07_BUILD_TEST_RELEASE.md).

## Aggiornamento roadmap del manutentore, 2026-11-11

U-017 resta chiuso. Dopo il precedente lavoro web e la decisione App, implementare l’estensione concordata
dei sottotitoli VTT multilingue prima della foundation autenticata/OneDrive, Zoom e Google Drive. La scelta
lingua delle trascrizioni esistenti resta distinta. La candidata linguistica non aggiunge runtime VTT e
non chiude U-020 manuale rinviato.

## Scope corrente reset e review

La review assistita di 997 chiavi / 7976 valori resta completa. La 251 reale accetta i due casi backup/
restore/privacy tra corsi con PHPUnit 381/4296, Behat 52/1154 e strict 10/0/0 nativi. La 252 collega il callback
standard di reset Moodle all'implementazione legacy invariata e aggiunge test reali reset corso/cancellazione
attività; attesi 383 metodi PHPUnit, asserzioni da misurare, Behat 52/1154 invariato. Gate nativi e pacchetto reale
sono in attesa. Restano otto PASS manuali sulla 248 / Moodle 5.0 / Academi / Windows 11 / Chrome / NVDA nel loro scope;
5.3 manuale non è registrato. Vedere [il registro integrato](28_USCITA_PRODUZIONE.md). U-017/U-007 restano chiusi;
completare web/App, poi VTT concordati, base autenticata, OneDrive/SharePoint → Zoom → Google Drive e consolidamento.
