# Video Learning Tool

[![Moodle Plugin CI](https://github.com/pierpaolo17/moodle-mod_videolearningtool/actions/workflows/ci.yml/badge.svg)](https://github.com/pierpaolo17/moodle-mod_videolearningtool/actions/workflows/ci.yml)

Release corrente documentata da questo albero: **1.0.3**. Versione Moodle: **2026122300**.
Rami obiettivo: Moodle **5.0–5.3**, con un solo codice e una matrice CI condivisa.

Video Learning Tool supporta la didattica attiva con video: gli studenti guardano,
esprimono reazioni nei punti significativi, tengono note/segnalibri personali e
individuano contenuti da rivedere. Il docente consulta report aggregati/individuali
ed esportazioni CSV configurabili. Il completamento può combinare copertura della
visione, reazioni e presa visione. Questi dati non dimostrano attenzione o apprendimento.

## Riproduzione in caso di interruzione del collegamento con Moodle

Durante una sessione di visione già avviata, il browser conserva localmente le richieste da inviare. Se manca la conferma di un heartbeat, il video può proseguire per un breve intervallo prima della pausa. Il player riprova ogni cinque secondi. Dopo la conferma di Moodle, la riproduzione può riprendere automaticamente quando la finestra del video è attiva. Se il browser impedisce la ripartenza automatica, premi Play. Un segmento respinto da Moodle non viene conteggiato.

Nei log di riproduzione, S1, S2, … identificano le sessioni di accesso dello studente. T1, T2, … distinguono le schede della stessa sessione, comprese quelle aperte in un’altra finestra.

## Sorgenti e funzioni

HTML5, YouTube e Vimeo sono abilitate di default e controllabili dall'amministratore.
Restano evidenze di visione validate dal server, regole di avanzamento/velocità,
ripresa, testi temporizzati, collegamento facoltativo al Forum, report attività/corso,
privacy/retention e ricalcolo ordinario del completamento.

Microsoft è preparazione/diagnostica amministrativa con OAuth Moodle, non un player
studente tracciato. Google Drive, Zoom e App restano in roadmap. Vedere la
[guida funzionale completa](docs/it/funzionalita.md).

## Nuova installazione

Installare la cartella singola `videolearningtool/` in `mod/` del sito Moodle
(`public/mod/` nel layout pubblico). Completare Notifiche o il normale upgrade CLI
amministrativo prima sul **sito di test** previsto.

Componente: `mod_videolearningtool`. È indipendente dal predecessore interno
`mod_videotrack`: nessuna migrazione di attività/dati/configurazioni, alias,
disinstallazione o bonifica della produzione. Le nuove attività hanno nuovi ID.
Configurare esplicitamente le impostazioni e i permessi del nuovo componente.
Attività e MBZ precedenti restano associati al vecchio componente. Vedere la
[provenienza](PROVENANCE.md).

## Controlli e segnalazioni aperte

Sono incluse le build native dei 48 moduli AMD. Restano i controlli PHP
canonici, PHPUnit/Behat, strict e lifecycle
di installazione nuova/disinstallazione popolata. La CI conserva sei job sui rami
Moodle 5.0–5.3, MariaDB e PostgreSQL secondo la matrice. I risultati del predecessore
non vengono attribuiti alla nuova candidata.

Su richiesta del manutentore sono rinviati dopo la conversione: backup corso fallito
nella produzione Moodle 5.0, tracciamento con doppio ruolo studente/docente non editor
e alcuni casi YouTube con soglia100%. Questa candidata mantiene la base funzionale
e non dichiara risolte queste segnalazioni. Diagnostiche attive solo su copia isolata
di test; in produzione esclusivamente letture di dati/log già presenti secondo
il requisito di zero modifiche del manutentore.

## Documentazione e supporto

- [Indice italiano](docs/it/00_INDEX.md) e [documentazione inglese](docs/en/00_INDEX.md).
- [Cronologia e modifiche della 1.0.3](CHANGELOG.md).
- [Schema database](docs/VIDEOLEARNINGTOOL_DB_ER_SCHEMA.md).
- [Privacy](PRIVACY_IT.md).
- [Segnalazioni](https://github.com/pierpaolo17/moodle-mod_videolearningtool/issues).

GPLv3 o successiva. Conservate le attribuzioni originali del codice.

Il messaggio di rete compare sotto il video. Gli intervalli pendenti sono provvisori fino alla conferma di Moodle. Il log distingue il guasto nel browser dalla registrazione su Moodle, entrambi nel fuso orario di chi consulta il log.

Verifica futura: caratterizzare il dispositivo indicato nella prova a due schermi (https://amzn.eu/d/07siyWE2) e registrare gli eventi di focus e visibilità osservati dal browser.
