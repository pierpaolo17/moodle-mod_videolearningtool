# Sicurezza e confini di fiducia

## Controlli sulle sorgenti del sito

La policy viene verificata prima di salvataggio, output player/completamento su
apertura, file locali e nuova telemetria autenticata. I ruoli amministratore/docente
non aggirano la disabilitazione. Le cancellazioni personali restano disponibili con
i controlli di sessione, partecipazione, contesto e proprietà già previsti.
Vedere [policy sorgenti](31_SOURCE_POLICY.md).

Video Learning Tool considera browser e SDK dei provider pubblici client non attendibili. Possono richiedere operazioni e
comunicare stato, ma soltanto servizi Moodle autenticati ed evidenze lato server avanzano il progresso autorevole.

## Confine delle richieste

Ogni scrittura AJAX è dichiarata in `db/services.php` e implementata in `classes/external/`. La sequenza comune è:

1. validare i parametri external e normalizzare i valori scalari;
2. caricare il course module come `videolearningtool` e il contesto modulo;
3. richiedere login e `mod/videolearningtool:participate`;
4. verificare scope attività, corso, utente e proprietà;
5. acquisire un lock circoscritto quando scritture concorrenti possono collidere;
6. applicare la validazione di dominio e scrivere con DML Moodle;
7. restituire soltanto la forma di risposta dichiarata.

La protezione CSRF/sessione è fornita dal framework AJAX autenticato di Moodle. Le azioni pagina dirette usano
inoltre `require_sesskey()` quando necessario. I servizi di scrittura originati dal browser chiamano il confine
comune `external\helper::require_ajax_sesskey()` prima di ogni mutazione. I callback lifecycle Moodle (`lib.php`),
upgrade, installazione/disinstallazione, backup/ripristino e Privacy API sono invocati da orchestratori core fidati,
non come azioni browser dirette; aggiungere controlli sesskey di richiesta dentro tali callback ne violerebbe il
contratto core.

I file procedurali condivisi (`locallib.php` e `db/repairlib.php`) rifiutano l'esecuzione diretta tramite il guard
standard `MOODLE_INTERNAL`. Le pagine dirette inizializzano Moodle con `config.php` prima di caricare le librerie.
Lo standard di codice Moodle non richiede il guard in questi file di sole definizioni, privi di effetti collaterali;
perciò l'eccezione `MoodleInternalNotNeeded` è circoscritta intenzionalmente alla singola riga di ciascun guard. Il
controllo aggiuntivo resta come difesa in profondità, nessuna regola PHPCS viene disabilitata a livello di file e il
contratto di release protegge sia il guard sia l'ambito ristretto dell'eccezione.

## Autorità sul playback

`start_playback` apre una finestra di credito legata alla sessione di riproduzione browser. `save_segment` confronta
tempo media richiesto, tempo server trascorso, velocità consentita, sessione corrente e credito esistente. Gli eventi
terminali accettati chiudono la finestra. Righe obsolete, cross-session o oltre budget non aumentano la copertura
unica anche se conservate per audit.

Il server non deduce attenzione da focus, posizione massima o percentuali client. La navigazione consentita non
dimostra che il tratto saltato sia stato visto.

## Timestamp delle interazioni

Timestamp di reazioni, note, bookmark e Forum devono ricadere in evidenze viste attendibili o in altra regola server
esplicitamente autorizzata. I client scaricano il progresso pendente prima dell'interazione e usano l'estremo salvato,
ma la validazione server resta obbligatoria.

`save_note::execute()` mantiene separata l'orchestrazione della richiesta dalle fasi interne senza spostare alcun
guard oltre il confine di scrittura. Sesskey, contesto, partecipazione e abilitazione precedono normalizzazione in
testo semplice, limite alla durata, evidenza del punto visto e limite per learner/attività. Il predicato del rate
limit omette intenzionalmente l'id della sessione di riproduzione, quindi schede parallele non moltiplicano la quota.
Solo dopo viene inserita la riga nota canonica; consegna evento e warning di troncamento non annullano una nota
personale altrimenti valida.

`save_reaction::execute()` segue lo stesso ordine conservando la concorrenza specifica delle reazioni. Validazione,
sesskey, contesto, partecipazione e abilitazione precedono lettura della reazione attiva, limite alla durata,
evidenza vista e predicato burst tra sessioni. Un lock Moodle per utente/attività racchiude quindi query duplicati
esatta e insert. Mancata acquisizione del lock e click duplicati sono soft-ignore riusciti; soltanto una riga
inserita raggiunge il servizio mirato `reaction_write_service`, che conserva nell'ordine invalidazione cache,
consegna evento, conteggio aggregato e refresh completion. Errori di evento
o completion restituiscono warning limitati senza trasformare una reazione già salvata in una scrittura fallita.

## Permessi e proprietà

- partecipazione e accesso ai report sono indipendenti;
- le cancellazioni personali agiscono solo sui record dell'utente corrente;
- permessi report/export aggregati e individuali sono separati;
- contesto corso/modulo e scope gruppi/cohort Moodle limitano le letture;
- possono essere collegati soltanto Forum compatibili dello stesso corso;
- i docenti necessitano capability dedicate per superare i default sito di player/completion.

## Minimizzazione e sicurezza output

L'output usa API Moodle di escaping/formattazione. `html_writer` produce markup strutturale già sottoposto a escaping:
tabelle e link generati vengono emessi direttamente, senza filtri contenuto o un secondo escaping. I file sono
serviti tramite file area e contesti Moodle. Le query usano placeholder DML e array di parametri. Le clausole `IN`
dinamiche sono accettate soltanto come coppie frammento SQL/parametri restituite dagli helper DML Moodle come
`get_in_or_equal()`. Gli Analytics aggregati escludono testo note/bookmark e applicano il mascheramento privacy salvo
accesso individuale. Gli eventi di integrità sono limitati e diagnostici.

## Limiti esterni

Disponibilità, cookie, consenso e iframe YouTube/Vimeo sono esterni. Vincoli UI come il blocco Picture-in-Picture
sono best effort. Le decisioni di sicurezza si basano quindi su credito server e permessi Moodle, non sul presunto
controllo completo di un player esterno.

## Configurazione degli intervalli di attenzione

Solo la durata salvata dal docente e i limiti dell’attività determinano gli intervalli. I metadati browser/provider non cambiano denominatore o configurazione effettiva server. L’interruttore learner esistente governa il controllo client. Pause e diagnostica opzionale non concedono credito di riproduzione né alterano voto/completamento. La validazione raw rifiuta frazioni, valori fuori intervallo e coppie esplicite invertite; la normalizzazione degli import è difensiva.

## Impostazioni dell’evidenza vista e perimetro effettivo

Sono policy esistenti distinte; questa modifica documentale non le cambia:

- Note e reazioni richiedono un timestamp visto validato dal server. Con `strictsessionvalidation` abilitato,
  l’evidenza deve appartenere alla sessione di riproduzione corrente. Se disabilitato può essere usato lo storico.
- Le note passano `validationfallbackdays` alla ricerca storica. Le reazioni chiamano lo stesso validatore
  senza argomento di età: quell’impostazione non applica un filtro di età allo storico delle reazioni.
- Segnalibri e collegamenti video del Forum per gli studenti consultano prima il proprio storico validato,
  con `validationfallbackdays`, anche quando è abilitata la validazione stretta di sessione per note/reazioni.
- Il filtro di età controlla la creazione del segmento conservato o la modifica dello stato aggregato
  conservato. Non è una scadenza indipendente di ogni intervallo contenuto in quello stato.
- Il valore 0 disabilita soltanto questo filtro di età. Retention/cancellazione e controllo della posizione
  vista restano attivi; l’evidenza eliminata non viene ricreata. L’evidenza della sessione corrente è verificata
  separatamente per note/reazioni.

Riferimenti: `tracker::has_watched_videotime()` / `has_watched_videotime_any_session()` e chiamanti note,
reazioni, segnalibri e Forum. Consentire la navigazione seek o il solo avvio playback non autorizza un
istante non visto. Questa review non introduce scorciatoie di riproduzione live né modifica l’evidenza ammessa.

## Autorizzazione reset del singolo studente nel report

Il POST reset richiede accesso completo al report, `mod/videolearningtool:managereactions`, sesskey valido e studente
nello scope del lettore prima di cancellare. Corrisponde al gate già usato dal pulsante. Il solo permesso di
lettura non autorizza il reset. Chiave capability e grant restano invariati; le definizioni delle reazioni
seguono il distinto permesso Moodle di modifica attività. Report in lettura, voti, ownership, gruppi e altre
mutazioni conservano le regole esistenti. Gli scenari POST negato e reset autorizzato attendono CI nativa:
vedere la [review corrente](27_REVISIONE_LINGUE.md).

## Reset corso standard Moodle

La selezione del reset dati studente Video Learning Tool entra ora nel callback canonico `videolearningtool_reset_userdata()`,
che delega all'implementazione `videolearningtool_reset_course_userdata()` conservata. L'opzione
`reset_videolearningtool_userdata` resta disattivata per default. Cancella dati studente/valori voto nel corso scelto,
conservando configurazione attività, reazioni e file condivisi. Moodle controlla separatamente il reset della
completion nativa. La pagina core richiede `moodle/course:reset`; il permesso di gestione per il reset dal
report appartiene a un altro percorso e non cambia. Vedere [le evidenze integrate](28_USCITA_PRODUZIONE.md).
