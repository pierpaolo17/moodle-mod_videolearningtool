# Tracking, completion e gradebook

## Registro di riproduzione

`videolearningtool_seg` è un registro append-oriented delle richieste playback e del loro esito di validazione server.
Un `requestid` stabile rende i retry idempotenti per attività/utente. `sessionid` lega ogni richiesta a una finestra
di playback autorizzata. `servervalidated=1` indica che la riga può contribuire alle evidenze viste; le altre righe
restano soltanto diagnostiche.

Il budget server dipende da tempo server trascorso e velocità consentita. Gli intervalli richiesti sono limitati
ai confini validi e non consumano più credito del disponibile. Le cause terminali accettate chiudono la finestra.

## Stato derivato

`videolearningtool_state` conserva una riga per attività/utente con intervalli uniti in JSON, secondi unici, ultima
posizione attendibile, percentuale e cache completion. È derivato e ricostruibile dai segmenti validati conservati
e dalle regole correnti di interazione/presa visione.

La copertura è monotona nelle evidenze conservate: il replay non conta due volte e i salti avanti non riempiono
gap. Cambiare durata richiede ricalcolo perché la percentuale dipende dal denominatore salvato dal docente.

## Completion composita Video Learning Tool

I criteri abilitati possono includere percentuale vista, reazioni e presa visione corrente. `completionlogic` li
combina con `and` o `or`. Il plugin li espone come un'unica regola personalizzata perché una OR interna non venga
rappresentata erroneamente come più regole Moodle obbligatorie.

Provider custom completion e tracker usano la stessa configurazione/firma. Ogni mutazione che cambia un criterio
aggiorna lo stato derivato e sincronizza la completion Moodle soltanto al cambio effettivo di stato.

`completion_config::active_condition_descriptions()` costruisce l'elenco pubblico in questo ordine: percentuale
vista, gruppo delle condizioni sulle reazioni e infine presa visione. La routine interna per le descrizioni delle
reazioni non restituisce nulla quando le reazioni sono disabilitate; altrimenti aggiunge numero minimo, reazioni
singolarmente obbligatorie attive ordinate per ordine/id della definizione e condizione su tutti i tipi. Le etichette
delle reazioni sono formattate nel contesto dell'attività prima che il gruppo sia unito con l'etichetta AND/OR
configurata.

Le condizioni core Moodle come apertura attività, voto ricevuto e sufficienza restano separate. Il layout browser
può spostare l'etichetta AND/OR prima dell'elenco, senza cambiare stato o ordinamento.

## Gradebook

L'attività supporta nessun voto, punteggio massimo o scala Moodle. `gradepass` viene inviato al grade item e può
guidare la condizione core di sufficienza. `showgradeto` governa la visualizzazione nella pagina attività; i permessi
Moodle sui voti restano autorevoli.

Creazione/modifica/cancellazione e restore usano le API grade. La riparazione normalizza item legacy duplicati e
sposta i voti utente nell'item canonico conservato quando necessario. Un item canonico deve avere `itemnumber` uguale
a `0`, appartenere allo stesso corso dell'istanza Video Learning Tool e risolvere un solo course module Video Learning Tool.

La disinstallazione completa del plugin non richiama il normale callback di cancellazione per ogni istanza. L'hook
anticipato elimina quindi tramite Grade API i grade item validi prima che il core rimuova i contesti modulo. Solo i
record che non possono risolvere un contesto univoco passano dalla pulizia DML.

## Invarianti di verifica

- lo stesso request id non crea un secondo segmento logico;
- scritture obsolete/cross-session non avanzano la copertura;
- intervalli saltati non entrano in copertura o resume;
- cancellazione reazioni e nuova versione della presa visione aggiornano completion;
- refresh ripetuto senza transizione non duplica eventi/scritture completion;
- backup/restore ricostruisce lo stato e mantiene coerenza voti/completion.
- `gradebook_integrity` del validatore CLI non segnala contesti invalidi o item canonici duplicati prima dell'uninstall.

## Campi diagnostici dell’orologio

Per i normali segmenti playback salvati, `wallclockstart`/`wallclockend` provengono dai parametri browser e
sono limitati da `save_segment`; restano diagnostici. L’handshake `playstart` crea invece entrambi i campi
con il tempo server. Il credito autorevole usa il registro del tempo server separato, incluso
`serverlastactivity`, senza fidarsi di quei valori browser. Le descrizioni degli export conservano questa
distinzione tra tipi di record. Il flag custom `iscompleted` è distinto dal completamento Moodle complessivo;
vedere [presa visione e AND/OR](12_ACKNOWLEDGEMENT.md).

## Percentuale predefinita del sito

`default_completionpercent` fornisce la soglia percentuale per una nuova attività. Zero disabilita soltanto
quella condizione, non tutti gli altri requisiti custom o nativi Moodle. La condizione percentuale abilitata
partecipa alla combinazione AND/OR configurata nell’attività e il docente può cambiarne la soglia. Il testo
aggiornato non modifica valori predefiniti salvati o codice di completamento.

Per la perdita di progresso dopo pausa/cambio scheda, installa [hotfix269e recupero esplicito](39_TRACKING_RECOVERY_HOTFIX.md) dopo backup. Le prove mai registrate non possono essere inventate.

## Istruzioni di completamento esplicite (candidata 1.7.273)

L’intestazione indica ora: «Per completare questa attività devi soddisfare TUTTE
le seguenti condizioni» oppure «Per completare questa attività devi soddisfare
ALMENO UNA delle seguenti condizioni». Gli otto pacchetti lingua sono allineati.
I due punti sono aggiunti dal renderer, senza duplicazioni. Cambia soltanto il
testo: condizioni attive, valutazione AND/OR e ulteriori requisiti di completamento
Moodle mantengono il comportamento precedente.
