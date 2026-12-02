# PHPStan, Psalm e PHPMD

L'analisi statica è un percorso di hardening progressivo, non sostituisce i test runtime Moodle. Video Learning Tool conserva
le configurazioni nel plugin affinché esecuzioni locali, server e GitHub usino lo stesso perimetro di produzione.

## Configurazione e responsabilità

| Strumento | Configurazione | Policy iniziale | Scopo |
|---|---|---|---|
| PHPStan | `phpstan.neon.dist` | livello 1, baseline consultiva | Analisi dei tipi e dei contratti di chiamata. |
| Psalm | `psalm.xml` | error level 8, baseline consultiva | Analisi indipendente di tipi e flusso dati. |
| PHPMD | `phpmd.xml` | finding revisionati consultivi | Complessità, dimensione, design, flag booleani e codice inutilizzato. |
| Moodle PHPCS | `phpcs.xml.dist` | zero warning, bloccante | Stile, naming e regole di compatibilità Moodle. |

PHPStan e Psalm coprono soltanto directory ed entry point di produzione. Escludono test, dipendenze e core Moodle
dalla scansione, ma caricano le definizioni core dal sito installato. PHPMD esclude test, language pack,
documentazione e strumenti nel proprio ruleset. Crash, configurazione invalida o report mancante non sono finding
consultivi: sono errori infrastrutturali.

## Bootstrap Moodle

`tools/static-analysis/bootstrap.php` carica il `config.php` del Moodle installato prima dell'analisi. Usa
`MOODLE_ROOT` quando definita, poi verifica le root deterministiche ricavate dai layout classico `mod/videolearningtool` e
Moodle `public/mod/videolearningtool`. Carica le API stabili di upgrade, CLI, gruppi, API esterna Forum, amministrazione e
form, seguite dai grafi di include canonici di backup e restore Moodle prima delle librerie step Moodle 2 usate dal
perimetro di produzione. L'ordine è necessario perché le librerie step dichiarano immediatamente le sottoclassi.
Questo bootstrap esplicito serve perché gli analizzatori non seguono in modo affidabile ogni `require` legacy basata
su variabili. Non scandisce l'intero filesystem e non seleziona mirror `.types` generati. Il sito scelto deve essere
già installato e il database deve essere raggiungibile.

`psalm.xml` carica anche `tools/static-analysis/moodle-legacy-aliases.phpstub`. Lo stub dichiara staticamente il nome
globale di compatibilità `renderable` come estensione di `core\output\renderable`. Rappresenta così l'alias runtime
di Moodle 5.0 in una forma indicizzabile da Psalm: gli stub vengono analizzati per le dichiarazioni, mentre una
chiamata eseguibile a `class_alias()` non è efficace.

La policy opzionale Psalm `ensureOverrideAttribute` è disabilitata esplicitamente. L'attributo nativo
`#[\Override]` è disponibile da PHP 8.3, mentre la matrice Moodle 5.0 supportata include PHP 8.2. L'analisi di
ereditarietà e firme resta attiva; viene disabilitata soltanto la regola stilistica incompatibile sulla presenza
dell'attributo.

## Comando maintainer

Dalla root Moodle, dopo aver sincronizzato l'esatta candidata:

```bash
moodle-test -p mod_videolearningtool -m 50,53 -c phpstan,phpdoc,phpmd,psalm
```

Il runner usa le configurazioni versionate. PHPStan avanza dal livello 1 all'8 e Psalm dall'error level 8 all'1,
fermandosi al primo livello fallito. PHPMD e PHPDoc usano il reale exit status. Conservare report completo e log di
ogni livello; non riportare soltanto il livello massimo superato.

Per esecuzioni PHPStan/Psalm dirette fuori da un percorso plugin installato, esportare prima la root reale:

```bash
export MOODLE_ROOT=/percorso/assoluto/moodle
vendor/bin/phpstan analyse --configuration=/percorso/assoluto/videolearningtool/phpstan.neon.dist
vendor/bin/psalm --config=/percorso/assoluto/videolearningtool/psalm.xml --no-cache
```

## Job baseline GitHub

Il workflow del repository installa le versioni dirette esatte dichiarate in
`.github/static-analysis/composer.json`. PHPStan e Psalm vengono eseguiti dopo l'installazione del sito ordinario
nei job MariaDB Moodle 5.0 e 5.3. Output completi e versioni installate sono conservati in `phpstan.txt`, `psalm.txt`
e `static-tools.txt`. PHPMD viene eseguito nel job qualità canonico Moodle 5.0.

L'exit 2 di Psalm viene accettato soltanto come esito documentato di analisi completata con finding; l'exit 1 e ogni
altro stato non zero restano errori bloccanti. L'exit 1 di PHPStan è consultivo soltanto quando è presente il normale
riepilogo numerico e non compare alcun indicatore di errore interno o analisi incompleta. Anche l'exit 2 di PHPMD
viene convertito in esito consultivo. I finding restano visibili senza accettare crash o report parziali come
evidenze valide.

## Lettura e risanamento dei finding

1. Rifiutare risultati dominati da simboli Moodle irrisolti, percorsi core/vendor o errori di setup.
2. Raggruppare i finding validi per regola e causa comune, registrando i conteggi per file di produzione.
3. Correggere un gruppo circoscritto senza cambiare firme pubbliche Moodle o indebolire validazioni runtime.
4. Rieseguire PHPCS, PHPDoc, lint e i gate PHPUnit/Behat/lifecycle coinvolti dopo ogni tranche di codice.
5. Rieseguire tutti e tre gli analizzatori su Moodle 5.0 e 5.3 e confrontare i report esatti, non solo i totali.
6. Rendere uno strumento bloccante solo con baseline accettata a zero o policy di baseline revisionata e versionata.

Le soppressioni sono eccezionali. Ognuna deve usare la forma più circoscritta supportata, stare accanto al contratto
framework inevitabile, spiegare perché il codice non può cambiare in sicurezza e avere un test di regressione dove
il comportamento è rilevante. Baseline generate, ignore globali e riduzioni del perimetro non devono mai servire
soltanto a ottenere un output verde.

Le firme degli helper privati e i relativi DocBlock canonici devono esprimere lo stesso contratto. Usare il tipo
nativo `stdClass` per i record DML Moodle quando la forma del record è una precondizione intenzionale, e passare un
valore primitivo invece di un oggetto framework quando l'helper usa soltanto quel valore. Conservare un vero
contratto generico `object` quando l'helper non ispeziona membri specifici dell'implementazione. Non aggiungere
blocchi inline `@var` destinati soltanto ai parametri, né tag `@phpstan-param`/`@psalm-param`: Moodle Code Checker
rifiuta queste forme. Per gli array validati, mantenere il contratto canonico `array` ed eseguire i cast nel punto in
cui il valore scalare concreto viene salvato o passato a un'API tipizzata. Un `@var` inline è riservato a una vera
assegnazione il cui nome di variabile coincide con la riga di codice immediatamente successiva, non alla nuova
dichiarazione di un parametro di metodo.

## Stato corrente

- PHPStan e Psalm completano l'analisi su entrambi i rami limite supportati. I riepiloghi bloccanti/errori sono
  puliti; l'output consultivo completo resta negli artifact CI e non viene copiato in questa guida.
- I globali forniti dai loader Moodle hanno contratti di tipo circoscritti. Cinque entry point diretti mantengono
  soltanto l'eccezione PHPCS necessaria attorno alle dichiarazioni inline PHPStan; il controllo degli ignore non più
  utilizzati resta attivo.
- Lo stub legacy riservato a Psalm rappresenta l'alias globale `renderable` e il tipo di ritorno Moodle errato
  `xmlddb_field`. Non esegue codice runtime, non sopprime categorie e non riduce il perimetro analizzato.
- `analytics_scope::matching_accessible_instances()` resta la facciata pubblica, mentre `analytics_scope_matcher`
  separa SQL dei candidati, predicati della sorgente, filtro URL esterni, filtro capability, fallback corrente e
  ordinamento. La separazione conserva ogni confine di fiducia eliminando tre finding PHPMD dalla classe facciata.
- L'hook della struttura di backup delega a fasi private nominate la creazione dei nodi radice, reazioni e dati
  utente, il collegamento canonico, la configurazione delle sorgenti e le annotazioni delle aree file. I contratti
  sorgente preservano annidamento XML, filtri retention/utente positivo, annotazioni degli identificatori e aree file
  indipendentemente dalla riduzione della lunghezza del metodo.
- `report_support`, `report_analytics_query` e `report_event_query` espongono ciascuno sette contratti pubblici coesi.
  SQL Analytics/provider/prese visione e SQL eventi/individuazione learner sono separati dal supporto per
  presentazione, opzioni, highlight e clustering. Il servizio mirato `report_time_filter` possiede quattro contratti
  pubblici coesi per limiti data, parsing richiesta e rendering dei
  controlli durata; il parser strutturato delega presenza, cifre, normalizzazione e limiti a fasi private nominate.
  Il servizio `report_aggregation` possiede individuazione pura dei cali di viewer e ordinamento dei cluster. Questi
  confini preservano il contratto del controller eliminando la complessità di metodo prima assegnata a
  `report_support::optional_time_param()`. Anche la scelta del delimitatore CSV usa entry point distinti per sito e
  attività; nessuna delle due API usa flag di comportamento.
- `videolearningtool_render_reaction_icon()` restituisce sempre l'icona insieme alla relativa etichetta accessibile visibile.
  I chiamanti non passano più un flag booleano di presentazione inutilizzato.
- La lettura delle reazioni usa funzioni distinte per scope attivo e lifecycle completo. Il filtro dei record ha un
  solo contratto stabile con cache per richiesta; nessuna delle due API usa uno switch booleano opzionale.
- La lettura timed text usa metodi canonici per trascrizioni/capitoli e metodi di fallback legacy nominati
  esplicitamente. I percorsi di compatibilità mantengono la precedenza canonica senza switch booleani.
- La policy delle velocità espone un contratto pubblico supportato da fasi nominate per parsing, limite effettivo,
  filtro e garanzia della velocità normale. Anche parsing emoji TinyMCE e rendering di intestazione/tab/corpo del
  selettore reazioni sono isolati, mentre il salvataggio retention separa conferma e audit successivo al salvataggio.
- La presentazione Analytics docente è divisa tra quattro proprietari focalizzati. `report_view` ha tre metodi per
  controlli condivisi, `report_timeline_view` cinque metodi per intervalli/grafici, `report_summary_view` tre metodi
  per riepiloghi aggregati e `report_integrity_view` tre stati pubblici espliciti più helper markup privati. Geometria
  e markup di heatmap/retention e decisioni su valori/avvisi delle prese visione usano ora fasi private nominate.
  Firme pubbliche, confini di soppressione e contratti renderizzati restano invariati.
- Le righe dell'export Analytics combinato usano fasi private nominate per padding della timeline, ordine dei
  riepiloghi evento, fallback integrità e valori delle prese visione. Firma pubblica, colonne selezionate, masking
  privacy e ordine delle righe restano invariati; un contratto combinato copre tutte e tre le famiglie di righe.
- La scrittura delle note personali espone un solo entry point external supportato da fasi nominate per testo,
  timestamp, evidenza vista, rate limit tra sessioni, persistenza e warning. I contratti su ordine dei guard e scope
  del limite impediscono al refactoring di complessità di indebolire il confine di scrittura. I contratti privati
  dei record DML usano il tipo nativo `stdClass`, mentre la persistenza riceve l'id scalare del modulo che salva.
- La scrittura dei segnalibri personali espone le corrispondenti fasi nominate per etichetta, timestamp, evidenza
  vista, rate limit tra sessioni, persistenza ed evento. I contratti sorgente mantengono l'ordine di validazione e
  sicurezza e impediscono che il limite di dieci in dieci secondi per utente/attività venga ristretto a una sola
  sessione browser.
- La scrittura delle reazioni espone fasi nominate per validazione richiesta, definizione attiva, timestamp,
  evidenza vista, burst limit, duplicati e soft-ignore. L'endpoint external possiede ogni decisione pre-insert di
  sicurezza e concorrenza; il servizio mirato `reaction_write_service` possiede il lavoro
  cache/evento/conteggio/completion successivo alla persistenza. I contratti sorgente preservano entrambi gli ordini,
  il mapping stabile della risposta e il contratto generico del contesto usato dall'helper export. Il contratto
  completion tra servizi verifica questo proprietario corrente invece di imporre che le chiamate estratte restino
  nell'endpoint pubblico. Il suo guard esplicito `MOODLE_INTERNAL` mantiene una sola eccezione PHPCS sulla riga,
  perché la classe autoloaded non ha effetti collaterali top-level.
- Quattro helper interni media/file consumano l'intera firma tramite contratti runtime: validazione del Moodle
  form, risoluzione del contesto modulo consapevole dell'istanza e controllo di coerenza tra modulo corso e
  istanza. I parametri richiesti dei callback Moodle restano invariati anche quando l'invocazione appartiene al
  framework.
- Il callback delle feature Moodle è una tabella diretta feature-valore, mentre la validazione delle reazioni Font
  Awesome separa il sottoinsieme revisionato dei decoratori da un solo nome icona. Contratti pubblici, limiti e
  default fail-closed sono coperti indipendentemente dalla riduzione di complessità.
- PHPMD resta consultivo. La CI della 1.7.217 ha confermato 38 rilievi,
  contro i 39 della 1.7.216 senza nuovi rilievi: la facciata CSV e i due
  servizi dedicati restano sotto la soglia di complessità della classe.
  La candidata 1.7.218 separa disponibilità delle aree, ricerca dei file,
  validazione del contenuto e regole di download/cache del callback Moodle
  mantenendone firma pubblica e ordine dei controlli di accesso. La CI dovrà
  confermare la rimozione dei due rilievi di complessità senza nuovi rilievi.
  La prima CI della candidata ha rilevato 37 rilievi totali, incluso un nuovo
  rilievo di complessità nell’helper delle aree; la correzione separa i
  controlli delle aree e del testo temporizzato e richiede la conferma CI
  dei 36 attesi senza nuovi rilievi.
  Rimangono quelli revisionati su complessità, dimensioni, classi pubbliche
  ampie, parametri obbligatori dei callback Moodle e flag booleani.
- La CI finale 1.7.218 ha confermato 36 rilievi PHPMD senza nuovi rilievi. La candidata 1.7.219 suddivide la
  validazione del form in controlli per sorgenti, file VTT, icone salvate e forum, mantenendo le API Moodle;
  la prima CI supera tutti i controlli bloccanti ma sale a 38 rilievi: un CyclomaticComplexity sulla sorgente
  e CyclomaticComplexity/NPathComplexity sul testo temporizzato. La correzione incrementale separa URL/upload,
  validazione dei draft e obbligo dei file; la CI corretta e i sei job dopo il merge confermano 35 rilievi senza
  novità. La candidata 1.7.220 separa validazione delle righe, del valore icona e dei campi obbligatori,
  mantenendo l'ordine degli errori. La prima CI supera tutti i sei job e riporta 34 rilievi, tra cui il nuovo
  `TooManyMethods` sul form. Una correzione incrementale sposta i due controlli puri in una classe dedicata
  `reaction_form_validation`. I sei job CI confermano 33 rilievi senza novità, ma il job qualità Moodle
  5.0/MariaDB trova nove errori PHPCS di formattazione. Una seconda correzione incrementale sistema le
  chiamate multilinea e la chiusura della classe. I sei job corretti e i sei job dopo il merge passano
  con gli stessi 33 rilievi e senza novità. La candidata 1.7.221 sposta i default del form in una
  classe dedicata mantenendo chiamata al parent e ordine delle bozze; la CI deve confermare i rilievi
  di lunghezza, complessità ciclomatica e NPath senza nuovi rilievi.
- La prima CI 1.7.221 riporta 32 rilievi PHPMD: spariscono due rilievi di complessità sul form, ma nasce un
  CyclomaticComplexity nel nuovo helper di completamento. La correzione separa i default di voto e Vimeo dalle
  regole di completamento e risolve due problemi nei test runtime. I sei job corretti e i sei dopo il merge
  confermano 31 rilievi senza novità. La candidata 1.7.222 sposta i default dell'avviso reazioni e dei preset
  nell'helper esistente dopo i draft VTT; la CI deve confermare la rimozione del rilievo di lunghezza (101 righe).
- Configurazione degli analizzatori, perimetro di produzione, schema database e asset AMD non cambiano con queste
  pulizie delle API. I conteggi della candidata diventano autorevoli soltanto dopo aver conservato e revisionato gli
  artifact CI completi.
- La CI e il server della 1.7.222 confermano 30 rilievi PHPMD. La candidata 1.7.223 suddivide
  l’exporter privacy di 343 righe e le sei categorie, conservando percorsi, trasformazioni, blocchi da 500
  e ordine di svuotamento. Due test PHPUnit verificano export e limite; PHPMD e gate runtime attendono la CI.
- La prima CI 1.7.223 supera tutti i sei job bloccanti e riduce PHPMD a 28 rilievi,
  ma aggiunge un rilievo ciclomatico in `format_intervals()`. La correzione estrae
  il controllo degli estremi numerici invariato; il nuovo conteggio attende la CI.
- La CI corretta dopo il merge della 1.7.223 conferma 27 rilievi PHPMD consultivi; nessuno resta nei due exporter
  privacy. La candidata 1.7.224 estrae il gruppo Forum del corso in `form_definition` senza aggiungere metodi
  al form dell’attività. Il confine migliora la testabilità, con conteggio atteso invariato a 27;
  i tre nuovi test runtime e l’elenco completo dei rilievi richiedono conferma nella CI della candidata.
- La prima CI 1.7.224 supera i sei job runtime (340 test PHPUnit, 3.058 asserzioni e 24 scenari Behat),
  ma riporta 28 rilievi PHPMD: il coupling del form arriva a 13 dopo l’aggiunta del costruttore Forum. Il servizio
  corretto `form_definition` costruisce anche la presa visione, rimuovendo la dipendenza diretta del form da
  `acknowledgement` e conservando istruzioni e posizioni dei due gruppi. Quattro test comportamentali coprono
  questi gruppi. I 27 rilievi attesi e il nuovo test sul contesto dell’editor richiedono la CI corretta.
- La CI corretta e dopo il merge della 1.7.224 conferma 27 rilievi senza novità; il coupling del form non è più
  segnalato. La candidata 1.7.225 sposta i campi CSV nel servizio `form_definition` esistente e rimuove la
  dipendenza diretta del form dalla classe CSV. Il conteggio atteso resta 27; due nuovi casi runtime verificano
  ordine, ereditarietà e permessi effettivi del contesto e delle identità nascoste.
  L’elenco completo dei rilievi e tutti i gate runtime richiedono conferma nella CI della candidata.
- La prima CI e quella dopo il merge della 1.7.225 confermano gli stessi 27 rilievi: complessità di `definition()`
  da 29 a 26, NPath da 27.648.000 a 4.608.000 e lunghezza da 974 a 922 righe. La candidata 1.7.226 delega i campi
  integrità al servizio `form_definition` esistente senza aggiungere metodi al form. Due casi runtime verificano
  default disabilitati e presentazione della policy effettiva del sito. Il conteggio atteso resta 27;
  l’elenco completo dei rilievi e il comportamento runtime richiedono la CI della candidata.

- La CI iniziale e post-merge 1.7.226 conferma le stesse 27 segnalazioni senza nuove voci. `definition()` scende
  a complessità 25, NPath 2.304.000 e lunghezza 860 righe. Lo ZIP reale e i controlli server Moodle 5.0/5.3
  confermano 345 test, 3.109 asserzioni e dieci PASS in entrambi i validator strict. La candidata 1.7.227 delega
  i gruppi controlli HTML5 e velocità consentiti dal sito al proprietario esistente `form_definition`. Ogni
  helper usa il contesto corso originale per i permessi di override; non aggiunge flag booleani di comportamento.
  Tre test runtime coprono ordine e valori piatti, visibilità per upload, permessi reali per corso,
  configurazione assente e scelte vuote. Il form mantiene 25 metodi. Il conteggio PHPMD atteso resta 27;
  elenco completo delle segnalazioni e comportamento runtime richiedono conferma nella CI della candidata.
- La CI iniziale 1.7.227 conferma le stesse 27 segnalazioni senza nuove voci: `definition()` ha complessità 19,
  NPath 92.160 e lunghezza 713 righe. I sei ambienti superano 348 test PHPUnit, 3.152 asserzioni, 24 scenari
  Behat e dieci controlli strict; PHPStan e Psalm non rilevano errori. PHPCS canonico rifiuta l'array inline
  multilinea nel nuovo test dei gruppi vuoti. La correzione incrementale usa una lista locale nominata senza
  modificare asserzioni o codice di produzione. Release/version restano 1.7.227 / 2026110402;
  la CI corretta della candidata deve passare prima del merge.
- La CI corretta e post-merge 1.7.227 conferma i sei job e le stesse 27 segnalazioni PHPMD. Lo ZIP reale e
  i controlli server Moodle 5.0/5.3 superano PHPCS, lint, Grunt e 348 test con 3.152 asserzioni; entrambi i
  validator strict danno dieci PASS senza warning. La candidata 1.7.228 delega il gruppo comportamento del
  player al proprietario esistente `form_definition` usando il contesto corso originale. I default booleani
  sito conservano il fallback per false/vuoto dopo la conversione booleana/intera già presente; lo zero numerico
  continua a indicare ereditarietà. Tre test runtime coprono default, valori salvati, ereditarietà, visibilità
  per upload, accessibilità della descrizione larghezza e permessi reali di override per corso. Il form mantiene
  25 metodi. Il conteggio PHPMD atteso resta 27; elenco completo e gate runtime richiedono conferma nella CI.
- La CI iniziale e post-merge 1.7.228 conferma le stesse 27 segnalazioni senza nuove voci. `definition()` scende
  da complessità 19 a 16, NPath da 92.160 a 15.360 e lunghezza da 713 a 632 righe. Lo ZIP reale e i controlli
  server Moodle 5.0/5.3 superano PHPCS, lint, Grunt e 351 test con 3.219 asserzioni; entrambi i validator strict
  superano dieci controlli senza warning. La candidata 1.7.229 delega i sottotitoli a `form_definition`, con uno
  stadio privato dedicato a trascrizioni/capitoli indipendenti dal provider. I due stadi conservano ordine dei
  campi, fallback sito, dipendenze provider, opzioni WebVTT e blocco di override per corso. Tre test runtime
  coprono default, dipendenze, opzioni upload effettive per un utente ordinario e permessi reali per corso.
  Il form mantiene 25 metodi. Il conteggio PHPMD atteso resta 27; la CI deve confermare elenco completo e gate runtime.
- La CI iniziale e post-merge 1.7.229 conferma le stesse 27 segnalazioni senza nuove voci. `definition()` scende
  a complessità 15, NPath 7.680 e lunghezza 490 righe. Lo ZIP reale e i controlli server Moodle 5.0/5.3 superano
  PHPCS, lint, Grunt e 354 test con 3.292 asserzioni; entrambi i validator strict danno dieci PASS senza warning.
  La candidata 1.7.230 delega campo durata, stati accessibili, JSON DOM e init AMD al proprietario esistente
  `form_definition` con la pagina originale. Due test runtime coprono decimali manuali, accessibilità,
  configurazione DOM decodificata e registrazione sulla pagina fornita. Il contratto sorgente provider segue
  la delega mantenendo le asserzioni sui messaggi della durata. Il form mantiene 25 metodi. Il conteggio PHPMD
  atteso resta 27; la CI deve confermare elenco completo e tutti i gate runtime.
- La CI iniziale e post-merge 1.7.230 conferma le stesse 27 segnalazioni senza nuove voci. `definition()` ha
  complessità 14, NPath 3.840 e lunghezza 403 righe. Lo ZIP reale e i controlli server Moodle 5.0/5.3 superano
  PHPCS, lint, Grunt e 356 test con 3.315 asserzioni; entrambi i validator strict danno dieci PASS senza warning.
  La candidata 1.7.231 assegna il gruppo riproduzione controllato dal sito al proprietario dedicato
  `form_playback_settings`, con un solo ingresso pubblico. Il costruttore esistente resta a nove metodi pubblici
  e il form a 25. Lo stadio privato per i limiti velocità conserva ordine, valori in centesimi, default e blocco
  dei sette campi per corso. Tre test runtime coprono valori sito false/vuoti/zero, permessi reali per corso,
  controlli modificabili e selezioni salvate. Il conteggio PHPMD atteso resta 27; la CI deve confermare elenco
  completo e tutti i gate runtime.
- La CI iniziale e post-merge 1.7.231 conferma le stesse 27 segnalazioni senza nuove voci. `definition()` ha
  complessità 11, NPath 640 e lunghezza 305 righe. Lo ZIP reale e i controlli server Moodle 5.0/5.3 superano
  PHPCS, lint, Grunt e 359 test con 3.427 asserzioni; entrambi i validator strict danno dieci PASS senza warning.
  La candidata 1.7.232 separa impostazioni generali reaction e blocco completamento dopo le righe in
  `form_reaction_settings`; il form mantiene costruzione e conteggio effettivo delle righe. Tre test runtime
  coprono default, contesto editor, guardia preset e permessi di completamento per corso/numero righe. I contratti
  sorgente esistenti mantengono le asserzioni sul nuovo proprietario e verificano l'ordine delle deleghe.
  Il conteggio PHPMD atteso è 25, mirando alle segnalazioni ciclomatiche/NPath residue su `definition()`;
  la CI deve confermare elenco completo e tutti i gate runtime.
- La CI iniziale e post-merge 1.7.232 conferma 25 segnalazioni, prima 27, senza nuove voci. Scompaiono entrambe
  le segnalazioni di complessità su `definition()`, la cui lunghezza riportata è 192 righe. ZIP reale e controlli
  server Moodle 5.0/5.3 superano PHPCS, lint, Grunt e 362 test con 3.553 asserzioni; entrambi gli strict danno dieci
  PASS senza warning. La candidata 1.7.233 trasferisce campi delle righe e visibilità icone al proprietario reaction
  esistente, con un ingresso pubblico per riga e uno stadio privato di visibilità. Il form mantiene conteggio,
  limiti, filtro upload, pulsante Aggiungi senza invio e registrazione preset, poi blocca il completamento usando
  il numero effettivo. Tre test runtime aggiuntivi coprono contratto righe/selettore/file, dipendenze isolate e
  valori salvati, oltre a conteggio/aggiunta/limite del form reale. I casi di permesso ora usano righe reali.
  Il form ha 23 metodi e il proprietario tre metodi pubblici. Il conteggio PHPMD atteso è 24; la CI deve confermare
  elenco completo e tutti i gate runtime. Non sono previste altre estrazioni dal form prima dell'audit di uscita
  U-017 su responsabilità tracker/player, effetti critici sullo stato e segnalazioni residue motivate.
- L’accettazione CI/server 1.7.233 conferma 24 segnalazioni, 365 test e 3.920 asserzioni. L’[audit di uscita](25_USCITA_MANUTENIBILITA.md) della 1.7.234 motiva il debito residuo e ferma la sequenza strutturale pianificata dopo il
  consolidamento, subordinato all’accettazione reale della candidata. Quattro nuovi test sugli effetti persistiti
  coprono replay dei rifiuti budget/seek, ricostruzione al limite intervalli e idempotenza completamento/eventi
  dell’endpoint autenticato. Produzione e regole restano invariati: PHPMD atteso 24, da confermare in CI.
- La CI iniziale 1.7.234 conferma le stesse 24 segnalazioni e 369 test con 3.988 asserzioni su tutte le configurazioni.
  Una chiamata multilinea al tracker nel nuovo test causa sei errori di formattazione PHPCS canonico. La correzione
  incrementale della stessa versione cambia solo disposizione degli argomenti e documentazione; CI corretta attesa.
- CI corretta/post-merge 1.7.234 e gate reali server/strict chiudono U-017 con 369 test, 3.988 asserzioni
  e le stesse 24 segnalazioni PHPMD revisionate. La candidata 1.7.235 avvia U-007 con tre scenari di completamento
  dal browser e due asserzioni Behat in sola lettura. Produzione e regole restano invariati: PHPMD atteso 24,
  da verificare con la CI completa della candidata.
- La CI release/main 1.7.235 accettata conserva le 24 segnalazioni PHPMD revisionate, PHPCS canonico pulito
  e gli esiti PHPStan/Psalm nello scope configurato. La candidata 1.7.236 aggiunge soltanto controlli Behat
  e documentazione/marker correnti: confrontare ancora i report completi. Nessun corpo di produzione o regola cambia.
- La CI release/main 1.7.236 accettata conserva le esatte 24 segnalazioni PHPMD revisionate e gli
  esiti PHPStan/Psalm configurati, con PHPCS/lint puliti su 164 file PHP. La candidata 1.7.237 aggiunge
  asserzioni Behat in sola lettura e scenari browser; PHP di produzione e ruleset restano invariati.
  La successiva correzione del recupero HTML5 modifica soltanto AMD, con build Grunt reali e CI corretta obbligatoria.

## Baseline 1.7.238 accettata e tranche di soli test 1.7.239

La CI main accettata conserva le stesse 24 segnalazioni PHPMD revisionate. Le metriche di complessità upgrade
aumentano con i due campi; il gate configurato passa. Gli informativi Psalm sono 732/760 (+5 rispetto alla
1.7.237, invariati nella 1.7.238 corretta), con scope configurato superato: non sono risultati senza advisory.
La candidata 1.7.239 non cambia sorgenti di produzione né regole analisi. Le aggiunte Behat richiedono i normali
PHPCS/lint e CI completa; l’ispezione statica locale non sostituisce questi controlli.

## 1.7.239 accettata e tranche ruoli/gruppi 1.7.240

I sei job release/main corretti superano i gate analisi configurati. PHPCS/lint sono puliti su 166 file PHP;
PHPMD conserva le stesse 24 segnalazioni revisionate e gli informativi Psalm restano 732/760. Questi conteggi
restano espliciti, senza nasconderli o considerarli zero. La candidata 1.7.240 cambia solo helper/feature test,
versione e documentazione; scope/regole produzione sono invariati. Le nuove condizioni multilinea seguono
il layout Moodle/PSR-12 esistente. PHP/PHPCS nativi e browser completo richiedono la CI candidata reale.

## 1.7.240 accettata e 1.7.241 documentale

I sei job release/main finali superano i gate configurati, inclusi PHPCS/lint puliti su 166 file. PHPMD
conserva 24 segnalazioni revisionate e gli informativi Psalm restano 732/760. Il delta 1.7.241 cambia solo
documentazione/metadati versione; regole analisi, corpi produzione/test e CI sono identici. Nessuna nuova
bonifica o dichiarazione advisory zero. Registrare la CI 1.7.241 separatamente dalle evidenze 1.7.240 accettate.
