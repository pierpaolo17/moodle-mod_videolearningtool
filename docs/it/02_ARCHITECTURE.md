# Architettura

## Confine della diagnostica autenticata dei provider

`provider_connection` possiede i controlli locali inerti. `microsoft_graph_probe` valida
ID, configurazione ed endpoint Microsoft prima di ottenere il client core di sistema.
`microsoft_graph` gestisce GET verso host fisso, trasporto limitato, controlli della
risposta e lista di scalari ammessi. La nuova CLI è un'operazione esplicita sul server
per amministratori, non un endpoint AJAX o un percorso del player studente.
Stato OAuth nel core e dati attività intatti. [Protocollo e limiti](30_MICROSOFT_GRAPH.md).

## Livelli

1. **Entry point Moodle** — `view.php`, pagine report, form e callback lifecycle eseguono i controlli e preparano stato posseduto dal server.
2. **Servizi di dominio** — le classi in `classes/local/` implementano tracking, Analytics, scope, export privacy-safe, timed text, integrità e presa visione.
3. **Servizi esterni** — `classes/external/` espone nove scritture AJAX tramite `db/services.php`; la validazione comune è in `external\helper`.
4. **Adapter player** — `html5_player.js`, `player.js` (YouTube) e `vimeo_player.js` traducono le callback dei provider nel contratto condiviso.
5. **Core AMD condiviso** — trasporto/retry API, lifecycle tracker, intervalli, reazioni, note, segnalibri, trascrizione, presa visione, focus guard, stato e UI.
6. **Persistenza** — sette tabelle XMLDB, aree Moodle File API e gradebook core.
7. **Report** — report per studente, dashboard corso/docente e Analytics di istanza/tra corsi con data-format export.

## Confine di validazione del form

`mod_form.php` conserva la validazione che dipende da file draft, stato del database o contesto del corso. La policy
pura sui valori inviati appartiene a `classes/local/form_validation.php`. L'aggregatore scalare mantiene l'ordine
degli errori delegando percentuale di completamento, campi interi limitati, dipendenze delle regole di reazione e
JSON opzionale dei preset a validatori privati mirati. L'attivazione del completamento personalizzato combina allo
stesso modo tre predicati espliciti: la percentuale richiede durata e valore positivo; le regole di reazione
richiedono che le reazioni siano abilitate; la presa visione richiede sia la funzione sia il relativo flag di
completamento. I campi Moodle con suffisso usano come fallback i corrispondenti valori senza suffisso.

## Confine di costruzione del form

`form_playback_settings` costruisce default di riproduzione controllati dal sito, avviso di blocco e limiti
velocità nella posizione originale fra durata e comportamento aggiuntivo del player. L'unico ingresso pubblico usa
la capability del corso originale e congela esattamente sette campi se manca il permesso di override. Resume e
velocità massima restano modificabili e i default sito false/vuoti restano distinti dallo zero.
`form_reaction_settings` costruisce controlli generali reaction, editor avviso sicuro nel contesto,
finestra cluster e selettore preset. Il suo ingresso per riga aggiunge campi, selettore icone e poi le regole
originali di visibilità, usando indice e opzioni file ricevuti. I blocchi di completamento seguono tutte le
righe con conteggio effettivo e capability del corso. Il form conserva scelta del numero, limiti da 4 a 30
righe, pulsante Aggiungi senza invio, registrazione del filtro upload e registrazione AMD dei preset.

`form_definition` conserva nove ingressi pubblici per durata, comportamento aggiuntivo del player,
sottotitoli/testo temporizzato, controlli HTML5, velocità, CSV, Forum, integrità e presa visione.
Il Forum usa opzioni condivise filtrate per corso, tipo e cancellazione, con etichette di stato e un segnaposto
esplicito per la destinazione salvata non disponibile. La presa visione conserva tempi, default, dipendenze
e contesto dell’attività, con allegati e HTML attendibile disabilitati nell’editor.
Il gruppo CSV riceve il contesto effettivo modulo/corso, conserva ereditarietà del delimitatore e nomi dei
checkbox e usa le API CSV esistenti per rendere non modificabili i campi di identità esclusi dai permessi Moodle.
I controlli integrità mantengono default disabilitati e mostrano policy focus, tolleranza e limiti delle pause
tramite le API integrità esistenti. La costruzione resta fra strumenti di studio personali e presa visione;
calcolo della policy e runtime focus/tracking mantengono i proprietari esistenti.
Il form dell’attività mantiene la validazione in invio e la politica finale di espansione delle sezioni.

## Confine di parsing degli input multimediali

La gestione server degli URL YouTube e Vimeo inizia in `locallib.php` con un unico normalizzatore HTTPS neutrale
rispetto al provider. Rifiuta interruzioni di riga, host mancanti e schemi non HTTPS, poi rende canonici host,
percorso e query. Solo dopo questo passaggio gli estrattori applicano le rispettive allowlist esplicite di host e
percorsi. Gli identificatori YouTube attraversano un validatore dedicato per scalarità, lunghezza e alfabeto,
compresi i valori decodificati dalla query. I timestamp video accettano secondi numerici oppure una grammatica
ancorata a due/tre componenti; solo minuti e secondi sono limitati a 0–59. I filtri report restano più restrittivi e
richiedono il formato con due punti prima di usare il parser condiviso.

## Helper di configurazione e presentazione delle reazioni

Gli helper procedurali in `locallib.php` espongono contratti pubblici stabili e delegano trasformazioni indipendenti
a fasi nominate. La policy delle velocità separa parsing, scelta del limite, filtro e garanzia obbligatoria di `1.0`.
Il caricamento emoji TinyMCE separa l'accesso al file dal parsing della sorgente; elementi inutilizzabili o
rappresentati da immagini HTML non entrano nel catalogo e un risultato vuoto usa il fallback locale. Il selettore
reazioni compone renderer indipendenti per intestazione, tab del tipo e corpo del catalogo. Tutto il markup continua
a passare da `html_writer`, quindi la scomposizione non introduce percorsi di input HTML grezzo.

## Confine della scrittura reazioni

`classes/external/save_reaction.php` possiede il contratto AJAX stabile, la validazione della richiesta, i guard di
posizione vista e burst, il lock per utente/attività, il predicato duplicati esatto e l'insert canonico. Dopo che la
riga esiste, `classes/local/reaction_write_service.php` possiede invalidazione cache, consegna non bloccante
dell'evento Moodle, unica lettura aggregata e refresh completion non bloccante. Il collaboratore restituisce
soltanto conteggio aggregato, stato completion e warning limitati necessari al servizio external per costruire la
risposta invariata. Questo confine impedisce l'accumulo delle dipendenze framework post-scrittura nell'endpoint
pubblico senza spostare fuori da esso decisioni di sicurezza o concorrenza.

## Confini dei servizi del report docente

`classes/local/report_time_filter.php` possiede limiti data, parsing dei campi strutturati ore/minuti/secondi,
compatibilità con il formato legacy a due punti e markup accessibile dei controlli durata. Il parser mantiene in fasi
esplicite rilevamento dei componenti inviati, controllo delle cifre, normalizzazione e limiti minuti/secondi; nomi
dei parametri, semantica dei valori vuoti, timezone ed eccezioni di validazione restano invariati.
`classes/local/report_analytics_query.php` possiede la costruzione SQL capability-safe per Analytics, provider e
prese visione correnti, mentre `classes/local/report_event_query.php` possiede la costruzione SQL per eventi e
individuazione learner. Ogni servizio query espone sette contratti pubblici focalizzati.
`classes/local/report_support.php` conserva sette contratti per presentazione, opzioni, highlight e clustering
reazioni, mentre `classes/local/report_aggregation.php` possiede due fasi pure deterministiche.
Anche la presentazione Analytics docente è divisa per responsabilità: `report_view` possiede metodologia, avvisi
privacy e controlli download condivisi; `report_timeline_view` possiede intervalli, grafici, legende e cluster;
`report_summary_view` possiede riepiloghi di reazioni, segnalibri e prese visione; `report_integrity_view` possiede i
tre stati espliciti dell'integrità. I quattro servizi si occupano solo di presentazione e non selezionano o aggregano dati.
Nel proprietario timeline, bin e marker heatmap, stato privacy retention, griglia, percorsi contigui e markup dei
punti sono fasi private nominate. I bin soppressi continuano a separare i percorsi retention e non espongono valori
nascosti. Nel proprietario dei riepiloghi, valori visualizzati e avvisi delle prese visione sono fasi private
distinte che applicano le stesse decisioni di soppressione completa o del solo progresso prima del markup.
`analytics_table_export` costruisce i download combinati tramite fasi private separate per padding della timeline,
riepiloghi ordinati di reazioni/segnalibri/integrità e valori delle prese visione. Il contratto pubblico di export
possiede i conteggi delle colonne selezionate e conserva larghezza delle righe, ordine e policy privacy in CSV,
Excel e ODS.
I cali di viewer Analytics vengono
individuati soltanto tra bin visibili e contigui, quindi un bin soppresso o non disponibile resta un confine privacy.
I cluster completati vengono ordinati separatamente dopo aver finalizzato finestra, insieme studenti e stato del
limite di sicurezza. Le separazioni non modificano input del controller, scope di capability, regole privacy o forma
del report restituito.

## Contratto player

Ogni adapter deve fornire tempo corrente, durata, play/pausa, seek, velocità e fine. I moduli condivisi non assumono comportamenti uguali tra provider. Resume, replay e correzione seek programmatici sono distinti dal seek utente. I limiti SDK di YouTube e Vimeo sono trattati esplicitamente.

## Modello dati

- `videolearningtool`: configurazione attività.
- `videolearningtool_seg`: segmenti di visione append-only.
- `videolearningtool_state`: intervalli uniti, progresso e completamento per utente/attività.
- `videolearningtool_react`: definizioni delle reazioni configurate.
- `videolearningtool_reactev`: reazioni standard, note personali e segnalibri privati distinti da `notetype`.
- `videolearningtool_integrity`: segnali diagnostici limitati.
- `videolearningtool_acknowledge`: conferme versionate e fotografia del progresso.

Il codice ordinario di presentazione e partecipazione legge le definizioni di reazione attive tramite
`videolearningtool_get_reactions()`. Le operazioni lifecycle che devono preservare i riferimenti degli eventi storici usano
il contratto esplicito `videolearningtool_get_all_reactions()`, che restituisce anche le definizioni soft-deleted. I due
scope sono API separate invece di modalità booleane della stessa funzione, quindi ogni chiamante dichiara il proprio
intento di conservazione dei dati.

Anche lo storage timed text usa scope espliciti. Le letture standard di `timed_text` accedono soltanto alle aree
dedicate `transcripts` e `chapters`. Metodi di compatibilità nominati separatamente preferiscono prima queste
risorse canoniche e poi usano la vecchia area `subtitles` per le attività video caricate migrate. `view.php`
seleziona il contratto di compatibilità soltanto quando esiste la sorgente sottotitoli legacy.

## Identità e scope

Contesto modulo e capability Moodle sono autorevoli. `mod/videolearningtool:participate` identifica esplicitamente gli utenti per cui possono essere scritti telemetria learner e strumenti personali; l’accesso ai report è indipendente. La visibilità dei gruppi usa la modalità effettiva dell’attività. Gli Analytics tra corsi rivalutano partecipazione, report e gruppi per ogni attività e identificano lo stesso video tramite ID provider, content hash del file caricato o URL esterno canonico. `analytics_scope` possiede i contratti pubblici stabili per identità e gruppi, mentre `analytics_scope_matcher` possiede SQL dei candidati, predicati specifici della sorgente, filtro degli URL esterni canonici, controllo capability report per modulo, fallback dell’istanza corrente e ordinamento deterministico con l’attività corrente per prima. L'identità URL esterna espone un solo contratto pubblico; normalizzatori privati per authority, percorso e query rendono esplicite le regole per porte predefinite, separatori, frammenti e ordine della query.

## Confine di fiducia del registro di riproduzione

Un evento PLAY del provider apre un handshake server a credito zero tramite `mod_videolearningtool_start_playback`. Le richieste segmento maturano poi credito cumulativo soltanto dal tempo server trascorso a una velocità consentita. Ogni richiesta possiede un identificativo persistente di idempotenza protetto da indice univoco; i retry riutilizzano il risultato memorizzato senza inserire un nuovo segmento grezzo. `intervaljson` resta una rappresentazione di trasporto limitata, mentre la copertura unica esatta viene ricalcolata dalle righe validate al raggiungimento del limite.

## Architettura privacy

La raccolta è subordinata alle funzioni abilitate. Gli Analytics di istanza espongono aggregati esatti soltanto a chi possiede l’accesso ai report individuali entro capability e scope gruppi Moodle; chi dispone del solo accesso aggregato mantiene la soglia minima configurata. Le dashboard separate di corso e docente mantengono il proprio comportamento capability/privacy in attesa della revisione dedicata. Le etichette dei segnalibri sono visibili solo al proprietario. Il testo delle note personali è visibile al proprietario e può essere consultato/esportato dai docenti autorizzati quando le note sono abilitate; il testo è escluso dagli Analytics aggregati. L’export Privacy elabora collezioni grandi in blocchi limitati. Cancellazione e retention pianificata eliminano i record personali invece di conservare pseudonimi deterministici. `videolearningtool_state` è un dato personale derivato e viene ricostruito soltanto dai segmenti validati e dagli input di completamento ancora conservati. Il backup con dati utente esclude record scaduti e stato derivato; il restore applica la retention del sito destinazione e ricostruisce lo stato dopo il ripristino del completamento Moodle. I file di configurazione dell’attività vengono eliminati dal normale ciclo di vita del modulo, non dalla cancellazione dei dati learner.

## Architettura accessibile

I controlli sono da tastiera e hanno nomi accessibili; gli stati dinamici usano live region; sono supportati movimento ridotto e colori forzati; l’overlay poster espone il pulsante Play alle tecnologie assistive. La politica focus predefinita usa la visibilità del documento, non il semplice blur della finestra. I pulsanti dei capitoli VTT condividono il contratto focus-visible esplicito e mantengono un contorno di stato attivo in modalità colori forzati.

## Asset generati

`amd/src` è canonico. `amd/build` e source map sono artefatti generati e cambiano soltanto dopo una build Moodle reale.
