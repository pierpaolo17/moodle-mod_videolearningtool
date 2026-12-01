# Audit documentazione — 1.8.0 / 2026-11-30

VideoTrack **1.8.0** (`2026113000`).

Release: **1.8.0**. Versione numerica Moodle: **2026113000**.
Rami Moodle supportati invariati: **5.0–5.3**.

## Ambito

Questa release porta nella serie 1.8 il codice funzionale della **1.7.275**, su
richiesta del manutentore. Cambiano soltanto versione, note di rilascio e
documentazione. Non vengono introdotti altri player né modifiche a tracciamento,
completamento, voti, permessi, esportazioni, backup/ripristino, privacy o schema DB.

Rimangono disponibili HTML5/file caricato, YouTube e Vimeo; avanzamento validato
dal server; reazioni, note e segnalibri personali; testi temporizzati; completamento
e presa visione; report docente, Analytics ed esportazioni configurabili. Restano
incluse le correzioni della serie 1.7 su tracciamento, verifica della durata della
sorgente, duplicazione dell'attività e campi CSV. La
[guida completa](funzionalita.md) descrive configurazione e limiti.

Microsoft resta un percorso di preparazione e diagnostica per amministratori,
compreso il collegamento dall'attività salvata introdotto nella 1.7.275. Non è
ancora una sorgente di riproduzione abilitata agli studenti. Accesso delegato reale,
autenticazione iframe e telemetria affidabile del player richiedono ancora verifica.
Google, Zoom e App restano in roadmap: il cambio di versione non ne dichiara
completata l'integrazione.

## Aggiornamento dalla 1.7.275

Si usa il normale aggiornamento del plugin Moodle. La versione numerica passa da
`2026112700` a `2026113000`. Non si aggiungono migrazioni dello schema, bonifiche
dei dati o caricamenti demo. Impostazioni delle attività e dati utente rimangono
preservati. Il solo passaggio di versione non richiede un nuovo ricalcolo del
completamento. Restano la logica di calcolo corretta e il ricalcolo ordinario.

## Base verificata e nuovi controlli

La base è il commit main `5bdca2b40d6b38095203d3c3f9728c7529becad2`, albero
`bdda75a4bd03718d3fbd80aad5310675a858a234`, corrispondente al tag `v1.7.275`.
I 505 file dello ZIP effettivo della 1.7.275 coincidono byte per byte con
l'esportazione Git. SHA256 dello ZIP:
`ca9f21d79f0ce1b5ca2b6e1ac04afa2684b6a37c61185a1b8e71388f7b078cc8`.

Per la **1.7.275**, i run candidato `45979564263` e main `46023712064` hanno
superato tutti i sei job CI. Ogni matrice ha superato PHPUnit con **671 test /
6988 asserzioni** e Behat con **86 scenari / 1600 passi** al primo tentativo.
Superate anche entrambe le matrici lifecycle con dati presenti. I report effettivi
del server Moodle 5.0 e 5.3 riportano esito positivo per controlli canonici, lint
PHP, Grunt nativo e PHPUnit; le validazioni strict fornite riportano ciascuna
**10 pass, 0 warn, 0 fail**. Rimangono registrati gli avvisi sull'età dei dati
Browserslist, i rilievi consultivi PHPMD e quelli informativi Psalm già esistenti:
lo strict non equivale ad assenza di rilievi in tutti gli strumenti di analisi.

Non è stato comunicato l'esito delle prove manuali della nuova interfaccia
diagnostica Microsoft della 1.7.275. La promozione di versione richiesta non ne
implica il superamento. I report CI e del server di prova della **1.8.0** andranno
prodotti dopo aver applicato la patch. I risultati della 1.7.275 documentano la
base, non sono nuove esecuzioni sulla 1.8.0. La preparazione locale della release
non disponeva di un runtime PHP/Moodle.

## Inventario

536 file nel repository / 507 distribuiti; 211 file PHP nel repository / 210
distribuiti; 1639 funzioni o metodi PHP nominati (1632 distribuiti), 668 callable
AMD nominati; 671 metodi di test unitari; 86 scenari Behat espansi / 1600 passi;
otto lingue con 1083 chiavi; 48 gruppi AMD sorgente/build/map. XMLDB invariato:
7 tabelle, 152 campi, 22 indici espliciti e 22 chiavi esterne; 9 metodi AJAX.

Le posizioni dell'inventario funzioni sono invariate; l'inventario file aggiunge solo le due note di rilascio bilingui. Le guide storiche conservano la versione che ha introdotto la funzione descritta.
