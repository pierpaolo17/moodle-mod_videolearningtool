# Video Learning Tool database and Entity–Relationship reference

- **Current tree / albero corrente:** Video Learning Tool 1.0.3 / 2026122300
- **XMLDB source / sorgente XMLDB:** `db/install.xml` (`2026121101`)
- **Supported Moodle / Moodle supportato:** 5.0–5.3

Visual artefacts / artefatti visuali: [Mermaid source](VIDEOLEARNINGTOOL_DB_ER_SCHEMA.mmd) ·
[accessible SVG](VIDEOLEARNINGTOOL_DB_ER_SCHEMA.svg)

Full field dictionaries, indexes, settings, capabilities, services and file areas are maintained in
[`en/05_VARIABLE_INVENTORY.md`](en/05_VARIABLE_INVENTORY.md) and
[`it/05_VARIABLE_INVENTORY.md`](it/05_VARIABLE_INVENTORY.md). They are not duplicated here.

I dizionari completi di campi, indici, impostazioni, capability, servizi e file area sono mantenuti in
[`en/05_VARIABLE_INVENTORY.md`](en/05_VARIABLE_INVENTORY.md) e
[`it/05_VARIABLE_INVENTORY.md`](it/05_VARIABLE_INVENTORY.md), senza duplicarli in questo documento.

## Relationship legend / Legenda delle relazioni

`db/install.xml` declares 22 stable `TYPE="foreign"` XMLDB keys. Moodle uses these declarations as relationship
metadata and generates an exact non-unique backing index for every key; Moodle's DDL layer does not create physical
database foreign-key constraints or cascades. Data lifecycle integrity therefore continues to depend on the plugin's
transactional deletion, reset, Privacy API and backup/restore paths, while `cli/validate.php` detects orphans.

`db/install.xml` dichiara 22 chiavi XMLDB stabili `TYPE="foreign"`. Moodle usa queste dichiarazioni come metadata di
relazione e genera per ciascuna un indice non univoco esatto; il livello DDL Moodle non crea vincoli fisici di
foreign key né cascade nel database. L'integrità del ciclo di vita continua quindi a dipendere da cancellazione
transazionale, reset, Privacy API e backup/restore del plugin, mentre `cli/validate.php` rileva gli orfani.

`REF(C)` identifies a conditional application reference. `videolearningtool.linkedforumid = 0` disables Forum integration;
`videolearningtool_reactev.reactionid = 0` identifies a note or bookmark. Declaring either as a normal XMLDB foreign key
would misclassify valid rows as orphans, so the validator checks only their positive/reference-bearing states.

`REF(C)` identifica un riferimento applicativo condizionale. `videolearningtool.linkedforumid = 0` disabilita l'integrazione
Forum; `videolearningtool_reactev.reactionid = 0` identifica una nota o un bookmark. Dichiararli come normali foreign key
XMLDB classificherebbe come orfani record validi: il validatore controlla quindi solo gli stati con riferimento.

## Plugin tables / Tabelle del plugin

| Table | Responsibility / Responsabilità | Key cardinality / Cardinalità chiave |
|---|---|---|
| `videolearningtool` | Activity configuration / configurazione attività | One row per Moodle activity instance. |
| `videolearningtool_seg` | Playback requests and validated segments / richieste e segmenti validati | Many rows per activity/user; request id unique in that scope. |
| `videolearningtool_state` | Derived watched state / stato visto derivato | At most one row per activity/user. |
| `videolearningtool_integrity` | Optional bounded diagnostics / diagnostica opzionale limitata | Many events per activity/user. |
| `videolearningtool_react` | Configured reaction definitions / definizioni reazioni | Many definitions per activity. |
| `videolearningtool_reactev` | Reactions, notes and bookmarks / reazioni, note e bookmark | Many personal events per activity/user. |
| `videolearningtool_acknowledge` | Versioned acknowledgements / prese visione versionate | Unique per activity/user/statement hash. |

## Moodle core integrations / Integrazioni Moodle core

| Video Learning Tool reference | Core target | Nature / Natura |
|---|---|---|
| `videolearningtool.course`, `*.courseid` | `course.id` | Stable XMLDB foreign keys / foreign key XMLDB stabili. |
| `course_modules.instance` | `videolearningtool.id` | Standard activity-module link when `modules.name = videolearningtool`. |
| `*.cmid` | `course_modules.id` | Stable XMLDB foreign keys plus semantic context check / foreign key stabili e controllo semantico del contesto. |
| `*.userid` | `user.id` | Stable XMLDB foreign keys; users are soft-deleted by Moodle / foreign key stabili; Moodle elimina gli utenti logicamente. |
| `videolearningtool.linkedforumid` | `forum.id` | `REF(C)`: optional same-course relation; `0` means disabled. |
| `files.contextid` + file area/itemid | `context` and plugin records | Moodle File API integration. |
| `grade_items.iteminstance` | `videolearningtool.id` | Gradebook link with `itemmodule = videolearningtool`. |
| `course_modules_completion` | course module + user | Core completion state managed through Completion API. |
| `videolearningtool_reactev.reactionid` | `videolearningtool_react.id` | `REF(C)`: `0` is valid for notes/bookmarks. |

## Ownership and cleanup / Proprietà e pulizia

Activity deletion and course reset delete plugin-owned child rows through Moodle DML/API paths. Privacy deletion
uses user/context scope; scheduled retention removes expired granular data and rebuilds derived state. Backup and
restore remap user, Forum and reaction identifiers. These application guarantees reduce orphan risk but do not
replace validation. XMLDB keys document and index stable relations; the CLI validator also checks orphans,
course/course-module consistency and conditional references without modifying data.

Cancellazione attività e reset eliminano i record figli del plugin tramite DML/API Moodle. La Privacy API opera
per utente/contesto; la retention elimina dati granulari scaduti e ricostruisce lo stato derivato. Backup e restore
rimappano utenti, Forum e reazioni. Le chiavi XMLDB documentano e indicizzano le relazioni stabili; il validatore
CLI verifica inoltre orfani, coerenza corso/course module e riferimenti condizionali senza modificare dati.

## Attention configuration / Configurazione attenzione

The seven tables now contain **156 fields**, with the same 22 explicit indexes and 22 foreign keys.
`videolearningtool.randompauseminseconds` and `videolearningtool.randompausemaxseconds` are NOT NULL `int(4)`, default `0`.
Zero means dynamic thirds of the saved activity duration, or the site fallback for duration zero; explicit
values are whole seconds from 60 to 7200. These activity settings add no personal data or new relationships.

Le sette tabelle contengono ora **156 campi**, con gli stessi 22 indici espliciti e 22 foreign key.
I due campi sono interi NOT NULL con default `0`: terzi dinamici della durata salvata, oppure riserva sito con
durata zero. I valori espliciti sono secondi interi da 60 a 7200. Nessun nuovo dato personale o relazione.

## Microsoft preparation / Preparazione Microsoft

`videolearningtool.microsoftreference` is nullable TEXT, absent by default on existing activities.
It stores an optional versioned drive/video identity and a local service association.
There is no new foreign key, index, token or learner identifier. Course backup omits
the local service id; restore saves an unbound identity requiring deliberate binding.
The active video and all learner tables remain separate.

Il campo TEXT nullable conserva facoltativamente identità drive/video e associazione
al servizio locale. Nessuna nuova foreign key o indice, token o identità studente.
Il backup omette l’ID del servizio; il restore richiede associazione deliberata.
Video attivo e tabelle studente restano separati.

## Activity presentation / Presentazione attività

| `videolearningtool` | XMLDB | Default | Meaning / Significato |
|---|---|---|---|
| `ackposition` | INT(1) NOT NULL | 0 | Acknowledgement position / Posizione della presa visione |
| `teachervisibility` | INT(1) NOT NULL | 0 | Teacher content visibility / Visibilità del contenuto docente |
| `teachercontent` | TEXT nullable | NULL | Formatted teacher content / Contenuto formattato del docente |
| `teachercontentformat` | INT(4) NOT NULL | 1 | Moodle text format / Formato del testo Moodle |
