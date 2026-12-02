# Ruoli, capability e partecipazione

Video Learning Tool non deduce lo stato learner dal nome del ruolo o dal permesso di report. Sono autorevoli le capability
Moodle nel contesto corretto e uno stesso utente può avere legittimamente permessi learner e staff.

## Mappa delle capability

| Capability | Contesto | Scopo |
|---|---|---|
| `mod/videolearningtool:addinstance` | Corso | Aggiungere l'attività. |
| `mod/videolearningtool:view` | Modulo | Aprire l'attività. |
| `mod/videolearningtool:participate` | Modulo | Generare tracking learner e dati di studio personali. |
| `mod/videolearningtool:viewownreport` | Modulo | Vedere progresso/interazioni proprie. |
| `mod/videolearningtool:viewreport` | Modulo | Permesso generale/legacy di ingresso ai report. |
| `mod/videolearningtool:viewaggregatereport` | Modulo | Vedere aggregati con soglia privacy senza filtro learner. |
| `mod/videolearningtool:viewindividualreport` | Modulo | Vedere dati learner ed esatti entro lo scope. |
| `mod/videolearningtool:exportaggregatereport` | Modulo | Esportare dati aggregati. |
| `mod/videolearningtool:exportindividualreport` | Modulo | Esportare dati personali learner. |
| `mod/videolearningtool:viewcoursereport` | Corso | Aprire la dashboard Video Learning Tool del corso. |
| `mod/videolearningtool:managereactions` | Modulo | Reimpostare dal report completo i dati attività di uno studente visibile; chiave tecnica storica conservata. |
| `mod/videolearningtool:grade` | Modulo | Gestire voti Video Learning Tool. |
| `mod/videolearningtool:overrideplayersettings` | Corso | Superare i default player imposti dal sito. |
| `mod/videolearningtool:overridecompletionsettings` | Corso | Superare i default completion Video Learning Tool del sito. |

## Contratto di partecipazione

Gli utenti con `participate` sono nel runtime learner: sessioni playback, progresso, reazioni, note, bookmark,
presa visione ed eventi correlati possono essere scritti quando abilitati. Senza la capability vedono un'anteprima
non tracciata anche se possono aprire i report. Un utente con doppio ruolo e partecipazione+report resta learner
tracciato e riceve anche i controlli report autorizzati.

I report corso applicano iscrizione Moodle, gruppi e cohort oltre alle capability. Utenti nascosti/cancellati e
cambi ruolo vanno gestiti con API Moodle, non con assunzioni sugli archetipi.

## Gruppo di eccezione focus

`mod_videolearningtool_focus_exception` è un gruppo corso nascosto e non partecipante usato soltanto con policy focus
strict. L'appartenenza riduce il blur della finestra visibile da strict a hidden-only. Non concede capability e non
bypassa scheda nascosta, credito playback, completion o report.

## Indicazioni amministrative

- concedere capability report/export di dati personali solo ai ruoli necessari;
- non assegnare `participate` allo staff in sola anteprima salvo tracking intenzionale;
- revocare le capability override quando la policy deve essere centralizzata;
- testare ruoli personalizzati e doppi dopo modifiche ai permessi;
- verificare scope gruppo/cohort prima di interpretare o esportare dati.

## Autorizzazione reset del singolo studente nel report

Il POST reset richiede accesso completo al report, `mod/videolearningtool:managereactions`, sesskey valido e studente
nello scope del lettore prima di cancellare. Corrisponde al gate già usato dal pulsante. Il solo permesso di
lettura non autorizza il reset. Chiave capability e grant restano invariati; le definizioni delle reazioni
seguono il distinto permesso Moodle di modifica attività. Report in lettura, voti, ownership, gruppi e altre
mutazioni conservano le regole esistenti. Gli scenari POST negato e reset autorizzato attendono CI nativa:
vedere la [review corrente](27_REVISIONE_LINGUE.md).
