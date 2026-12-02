# Installazione, upgrade, backup e restore

## Installazione pulita

Installare l'unica directory `videolearningtool/` sotto `mod/` oppure usare l'installer plugin Moodle. Moodle legge
`db/install.xml`, capability, servizi, eventi e task pianificati, quindi registra la versione del plugin.

Dopo l'installazione:

1. dalla root Moodle eseguire `php mod/videolearningtool/cli/validate.php --json`;
2. confermare 7 tabelle, 151 campi, 22 indici espliciti, 22 foreign key/indici generati, 9 servizi AJAX,
   8 lingue e 48 sorgenti AMD;
3. verificare impostazioni retention, privacy, prestazioni, player, focus ed export;
4. svuotare le cache e creare un'attività di prova per ogni sorgente usata dal sito.

## Upgrade

`db/upgrade.php` è una sequenza ordinata e riprendibile. Ogni operazione schema verifica lo stato corrente quando
può essere ritentata e termina con `upgrade_mod_savepoint()`. Il codice di upgrade usa operazioni database/DDL
adatte alla fase; assunzioni runtime su course module, completion o browser non appartengono alle migrazioni.

Non modificare soltanto `db/install.xml` per un plugin già rilasciato. Le installazioni nuove usano `install.xml`;
i siti esistenti richiedono uno step di upgrade esplicito e un `$plugin->version` maggiore.

La release 1.7.119 aggiunge i metadata delle relazioni stabili tramite `add_key()`. Moodle crea o riusa un indice
esatto per ogni chiave, ma non crea foreign key fisiche né cascade nel database. L'upgrade è idempotente a livello
di indici e non elimina o riscrive dati. Al termine va eseguito il validatore con `--strict`: ogni orfano o incoerenza
corso/course module è un failure di qualità dati da indagare, mai una riparazione automatica. I campi condizionali
`linkedforumid` e `reactionid` vengono controllati separatamente solo quando contengono un riferimento.

La revisione correttiva `2026082901` mantiene il numero di release 1.7.119 e riesegue la riparazione gradebook sicura
per la fase di upgrade. Un grade item Video Learning Tool canonico deve ora risolvere un'attività nello stesso corso e un solo
course module corrispondente. L'incremento della versione interna è necessario per i siti che hanno già installato
la build originaria `2026082803`.

## Contenuto del backup

Senza dati utente il backup include configurazione attività, reazioni definite e file gestiti da Moodle. Con dati
utente include inoltre segmenti conservabili, eventi reazione/nota/bookmark, integrità e prese visione. La tabella
derivata `videolearningtool_state` non viene intenzionalmente salvata.

Tutte le definizioni di reazione, comprese quelle soft-deleted richiamate da eventi storici, entrano nel backup per
rimappare coerentemente gli identificatori. I record utente precedenti al cutoff di retention sono esclusi.

I consumatori runtime ottengono le definizioni attive tramite `videolearningtool_get_reactions()`. Il codice che richiede
la collezione lifecycle completa può chiamare esplicitamente `videolearningtool_get_all_reactions()`; nessuno dei due
contratti espone un flag di comportamento include-deleted.

L'hook della struttura di backup svolge intenzionalmente soltanto orchestrazione. Fasi mirate creano i nodi
dell'attività, delle reazioni e dei dati utente opzionali, li collegano nell'ordine canonico, configurano sorgenti e
filtri di retention e registrano le aree file. La separazione non deve cambiare nomi o annidamento degli elementi
XML: i percorsi di restore dipendono da questo contratto esatto.

## Comportamento del restore

Il restore crea l'attività, rimappa Forum opzionale, reazioni e utenti, ripristina file ed eventi granulari
conservabili, quindi ricostruisce stato derivato e input di completion. Se il Forum non è disponibile, la funzione
viene disabilitata con warning. Una reazione non rimappabile genera difensivamente un placeholder nascosto invece
di trasformare tacitamente l'evento in sentinella nota/bookmark.

La riparazione gradebook avviene dopo il restore core dei voti per normalizzare item duplicati o obsoleti senza
perdere valutazioni.

Prima di inserire o aggiornare la configurazione dell'attività, `videolearningtool_whitelist_record()` conserva soltanto
le colonne presenti nella tabella `videolearningtool` installata. I valori riservati al form non possono quindi entrare nei
record DML. I metadata delle colonne sono memorizzati per la richiesta corrente e l'helper non espone modalità di
reset della cache.

## Reset e cancellazione

Reset corso e cancellazione istanza rimuovono stato, segmenti, eventi reazione, integrità, prese visione e reazioni
configurate nello scope, con un ordine che evita orfani del plugin. File area e grade item passano dalle API Moodle.
La cancellazione Privacy usa operazioni proprie per contesto/utente.

## Disinstallazione del plugin

La disinstallazione è distruttiva e richiede un backup verificato di database e file. Moodle esegue
`db/uninstall.php` prima di eliminare course module Video Learning Tool, contesti modulo e registro `modules`. Video Learning Tool usa
questo hook anticipato per eliminare tramite Grade API i grade item con contesto valido. I record già orfani o
ambigui passano da un fallback DML strettamente circoscritto, che cancella prima le righe attive `grade_grades`, poi
i `grade_items`, e marca per il ricalcolo i corsi ancora esistenti.

Prima della disinstallazione eseguire `php mod/videolearningtool/cli/validate.php --strict`: `gradebook_integrity` deve
risultare PASS. Su un sito sacrificabile per i test di ciclo di vita, creare almeno un'attività Video Learning Tool valutata e
un voto learner, disinstallare il plugin e verificare l'assenza residua di registro modulo, course module, tabelle
Video Learning Tool, grade item, voti attivi e configurazione plugin. Una disinstallazione interrotta va riparata con una
procedura basata su backup; non reinstallare sopra un modulo rimosso parzialmente senza prima misurare i residui.

## Test richiesti per modifiche al ciclo di vita

- fresh install e validatore;
- upgrade dalla più vecchia baseline dati reale supportata e dalla release precedente;
- upgrade interrotto/ritentato quando rilevante;
- backup/restore con e senza dati utente, Forum collegato e file caricati;
- reset, cancellazione attività, coerenza gradebook e completion;
- disinstallazione completa con gradebook popolato e controllo database a residuo zero;
- export/delete Privacy API e retention pianificata dopo il restore.

## Impostazioni di attenzione 1.7.238

XMLDB `2026110601` aggiunge due campi interi NOT NULL con default `0` a `videolearningtool`. L’upgrade protetto aggiunge soltanto i campi mancanti e conserva i record. Zero seleziona la nuova policy proporzionale alla durata, senza congelare il precedente intervallo di sito. Il backup include entrambi i valori grezzi; il restore li normalizza e assegna default automatici ai vecchi backup. Una nuova prova candidata copre la duplicazione Moodle reale. Non vengono introdotti dati utente, indici o relazioni.

La regressione di duplicazione usa `core_courseformat\formatactions::cm()->duplicate()` quando esiste `cmactions::duplicate()`; Moodle 5.0/5.1 mantengono l’helper supportato `duplicate_module()`. Entrambi eseguono backup/restore reale con le stesse asserzioni sulle impostazioni; nessuna deprecazione viene soppressa.

## Autorizzazione reset del singolo studente nel report

Il POST reset richiede accesso completo al report, `mod/videolearningtool:managereactions`, sesskey valido e studente
nello scope del lettore prima di cancellare. Corrisponde al gate già usato dal pulsante. Il solo permesso di
lettura non autorizza il reset. Chiave capability e grant restano invariati; le definizioni delle reazioni
seguono il distinto permesso Moodle di modifica attività. Report in lettura, voti, ownership, gruppi e altre
mutazioni conservano le regole esistenti. Gli scenari POST negato e reset autorizzato hanno superato la CI sulla 250:
vedere la [review corrente](27_REVISIONE_LINGUE.md).

## Regressione integrata sul ciclo di vita

La 251 accettata verifica backup/restore reali tra corsi con e senza utenti, mapping file/Forum/reazioni,
retention di destinazione ed export/cancellazione Privacy API circoscritti. La 252 aggiunge reset/delete standard.
Vedere [il registro evidenze](28_USCITA_PRODUZIONE.md) per asserzioni esatte e gate di produzione residui.

## Reset corso standard Moodle

La selezione del reset dati studente Video Learning Tool entra ora nel callback canonico `videolearningtool_reset_userdata()`,
che delega all'implementazione `videolearningtool_reset_course_userdata()` conservata. L'opzione
`reset_videolearningtool_userdata` resta disattivata per default. Cancella dati studente/valori voto nel corso scelto,
conservando configurazione attività, reazioni e file condivisi. Moodle controlla separatamente il reset della
completion nativa. La pagina core richiede `moodle/course:reset`; il permesso di gestione per il reset dal
report appartiene a un altro percorso e non cambia. Vedere [le evidenze integrate](28_USCITA_PRODUZIONE.md).

## Task retention registrato dopo il ripristino

La candidata aggiunge un’integrazione reale del task registrato: policy illimitata/finita, scadenza totale,
ripetizione e conservazione di file/configurazione/voti core dopo il restore. CI nativa e report server sono accettati sulla253 reale.
Vedere [evidenze e limiti](28_USCITA_PRODUZIONE.md).

## Storia reale installazione e uninstall nella CI

La candidata aggiunge un gate CI temporaneo per installazioni reali 237/253, stato parziale di un campo,
upgrade normale e ripetuto, uninstall completo popolato e verifica residui operativi. La CI candidata/main
corretta conferma questi percorsi. Vedere [storie esatte e limiti](28_USCITA_PRODUZIONE.md).

## Proprietà della completion nativa nell’uninstall completo

L’hook uninstall pulisce la completion nativa dopo il gradebook e anche senza grade item, quando i course
module Video Learning Tool esistono ancora. La cancellazione usa l’identificatore positivo del modulo registrato;
senza identità non agisce e non tocca altri moduli. La CI254 iniziale ha dimostrato il residuo di completion
nell’uninstall core completo sui due rami. Il controllo fallito resta attivo; CI candidata/main corretta supera le tre storie su entrambi i job.
L’accettazione server254 è bloccata da PHPCS sull’helper; la seconda correzione helper/CI richiede nuove prove.

## 1.7.274: copie e riferimenti facoltativi al Forum

Il riferimento viene risolto nell’hook after_restore dello step dopo la disponibilità delle mappature di tutte le attività, anche senza dati utente. Se manca una mappatura si conserva il Forum compatibile esistente soltanto quando Moodle riconosce lo stesso sito e coincidono gli ID dei corsi originale/destinazione. Destinazioni mancanti, incompatibili o di altri corsi restano disabilitate con avviso. Gli ID originali non sono mai attivati temporaneamente come link. Aggiunte regressioni native per duplicazione/ripristino corso/parziale; esecuzione CI 274 ancora da effettuare. Nessuna migrazione di schema o dati. Le copie già configurate male richiedono correzione manuale rispetto all’originale desiderato.
