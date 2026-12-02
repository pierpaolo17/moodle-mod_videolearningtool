# Flussi runtime

## Disponibilità delle sorgenti nel sito

L'amministratore può abilitare separatamente YouTube, Vimeo e HTML5/file caricati.
Le tre sorgenti sono abilitate per impostazione predefinita, anche dopo aggiornamento
senza valori già salvati. Una sorgente disabilitata non è selezionabile per nuove
attività e non consente riproduzione/nuovo tracciamento. Dati e report sono conservati.
Il modulo identifica la sorgente disabilitata esistente senza sostituirla.
Vedere [policy sorgenti e integrazioni opzionali](31_SOURCE_POLICY.md).

## Apertura attività e avvio player

`view.php` carica l’attività, verifica `mod/videolearningtool:view`, legge lo stato dell’utente e i file del docente, risolve policy sito/istanza e scrive una configurazione JSON. Inizializza poi un solo adapter: HTML5, YouTube o Vimeo. I moduli condivisi collegano stato, progresso, barra intervalli, reazioni, note, segnalibri, trascrizione, capitoli, forum e controlli focus.

## Tracciamento segmenti

La copertura aggregata corregge soltanto micro-gap strumentali ai bordi: fino a 0,25 s all’avvio e fino a 1,25 s in coda esclusivamente per un segmento validato con `ended`; i timestamp grezzi restano invariati e il ricalcolo usa la stessa regola.

Le callback provider aggiornano un tracker condiviso. Un evento PLAY chiama prima `mod_videolearningtool_start_playback`, che stabilisce un timestamp server senza assegnare tempo visto. Dopo il successo dell’handshake, la riproduzione attiva apre un segmento limitato. Ogni segmento riceve un identificativo generato prima dei retry di trasporto; `mod_videolearningtool_save_segment` riusa un risultato identico già persistito e rifiuta il riutilizzo dello stesso identificativo con dati differenti. Il servizio valida contesto, `mod/videolearningtool:participate`, velocità consentita, frontiera di seek e credito cumulativo basato sul tempo server. `local\tracker` salva la richiesta grezza, unisce gli intervalli validati in `videolearningtool_state`, mantiene la copertura unica esatta e monotona oltre la rappresentazione compatta di 500 intervalli, ricalcola percentuale/completamento ed emette gli eventi una sola volta. Il lifecycle esegue flush su pausa, fine, cambio visibilità e unload tramite AJAX o beacon limitato.

## Seek, resume e replay

Il seek utente rispetta le policy avanti/indietro. Prima di ogni seek accettato o bloccato, l’adapter salva soltanto il segmento realmente riprodotto fino alla posizione pre-seek affidabile; il tratto saltato non viene mai accreditato come visione continua. Un avanzamento bloccato torna all’ultimo punto consentito e può usare la velocità di recupero. Durante il rollback, Forum, reazioni, note e segnalibri usano l’ultimo timestamp affidabile invece della posizione provider transitoria e vietata. Resume e replay da report sono seek programmatici distinti per evitare falsi indicatori. Trascrizione, capitoli, note e segnalibri usano la stessa policy dell’adapter.

## Reazioni, note e segnalibri

Le definizioni delle reazioni sono configurate in un'unica sezione richiudibile **Reazioni**. La funzione parte disabilitata e per abilitarla serve almeno una definizione attiva completa. Il form mostra almeno quattro righe modificabili, mantiene una riga libera dopo le definizioni esistenti e può essere esteso con **Aggiungi reazione** fino al limite di 30. Controlli e cronologia personale compaiono soltanto quando sono presenti sia l'abilitazione sia una definizione. I learner canonici possono attivare le reazioni durante riproduzione o pausa; prima dell'interazione il client esegue il flush del progresso e usa l'estremo salvato restituito dal server. I timestamp di reazioni, note, segnalibri e Forum sono accettati soltanto se coperti da evidenza di visione validata dal server; il permesso di seek avanti non rende mai autorevole una riga `playstart`. Chi può consultare i report riceve un'anteprima visibile ma disabilitata e non può salvare telemetria learner. Note, segnalibri e Forum restano governati in modo indipendente dai rispettivi flag e dalla destinazione. Il servizio reazioni applica validazione della richiesta e abilitazione prima di leggere la definizione attiva, limitare il timestamp alla durata, richiedere evidenza vista e applicare il burst limit di dieci in dieci secondi condiviso tra sessioni. Un lock per utente/attività serializza il predicato duplicati esatto e l'insert; contesa del lock e click duplicati sono soft-ignore riusciti. Dopo la persistenza, il collaboratore mirato `reaction_write_service` conserva l'ordine invalidazione cache, evento Moodle non bloccante, unica lettura aggregata e refresh completion non bloccante; il servizio external mappa poi i risultati nella risposta invariata. Il servizio note applica i guard in una pipeline fissa: normalizzazione in testo semplice e troncamento configurato, limite alla durata, evidenza del punto visto, rate limit di cinque note in dieci secondi condiviso tra le sessioni browser, persistenza canonica, quindi evento Moodle dedicato e warning non bloccanti. Il servizio segnalibri segue la pipeline esplicita corrispondente: etichetta in testo semplice con lunghezza limitata, limite alla durata, evidenza vista precedente o della sessione corrente, rate limit di dieci segnalibri in dieci secondi condiviso tra le sessioni browser, persistenza canonica ed evento Moodle dedicato. I servizi verificano abilitazione, scope learner, proprietà e lunghezze massime. I record eliminati mantengono una tombstone limitata fino a retention/cancellazione; il testo privato non entra negli aggregati docente.

## Testo temporizzato

Il WebVTT caricato è analizzato da `local\timed_text`. I sottotitoli nativi YouTube/Vimeo restano nel provider e non sono ricercabili da Video Learning Tool. Trascrizioni e capitoli sono risorse File API separate. I metodi canonici non leggono mai la vecchia area sottotitoli. Quando un'attività con video caricato conserva ancora quel file legacy, `view.php` seleziona metodi di compatibilità espliciti che preferiscono le risorse dedicate e usano il sottotitolo soltanto se l'area canonica corrispondente è vuota. Lingua, ricerca, cue attiva e navigazione capitoli sono gestite dal modulo condiviso.

## Focus e integrità

`focus_guard` applica i controlli abilitati. La pausa su documento nascosto è il default accessibile. Il blur finestra è ritardato e mette in pausa solo in modalità rigida. Le pause casuali ricevono `random_pause_policy::activity_bounds()` da `view.php`: terzi della durata salvata con limiti operativi e valori docente indipendenti, oppure riserva del sito con durata zero. Le azioni riconosciute studente/player riavviano il timer invariato. Gli eventi ammessi sono salvati da `save_integrity_event`, con validazione e rate limit server.

## Presa visione

La versione è l’hash di testo/formato/modalità correnti. Il form POST usa `sesskey`. In modalità “fine video”, i controlli si abilitano dopo il salvataggio dell’ultimo segmento e il server verifica autonomamente la posizione persistita. La conferma salva hash, data e fotografia immutabile del progresso, poi aggiorna completamento/stato. Cambiare dichiarazione o modalità richiede una nuova conferma.

## Report ed export

I report per studente includono soltanto utenti con `mod/videolearningtool:participate` e possono mostrare identità, progresso, reazioni, data/fotografia della presa visione e conteggi diagnostici solo con accesso ai report individuali. Chi dispone del solo accesso aggregato non può filtrare per studente e mantiene il masking minimo configurato. Le dashboard aggregano attività accessibili. La dashboard di corso usa renderer distinti per percentuali testuali e percentuali con barra compatta accessibile. Gli Analytics di istanza usano bin e riepiloghi evento esatti soltanto quando l’accesso individuale copre tutto lo scope selezionato; altrimenti applicano la soglia configurata. I download aggregati CSV/Excel/ODS mantengono lo stesso livello di privacy. Il relativo costruttore delle intestazioni espone entry point distinti per l’export standard e quello con riepiloghi evento, rendendo esplicita la forma selezionata nel chiamante. La costruzione delle righe applica poi il padding alla timeline, aggiunge nell’ordine i riepiloghi di reazioni/segnalibri/integrità e infine la riga delle prese visione; ogni fase riceve soltanto aggregati già privacy-safe. Gli export CSV individuali richiedono il permesso dedicato di export individuale e conferma esplicita quando contengono dati personali.

## Privacy, retention e cancellazione

L’export Privacy elabora ogni famiglia in blocchi limitati. La cancellazione utente/contesto usa `privacy_manager`; eliminazione attività e reset rimuovono i record corrispondenti. Il task elimina le righe granulari scadute, ricostruisce `videolearningtool_state` dalle evidenze attendibili ancora conservate, azzera il credito di riproduzione non più attivo e sincronizza il completamento personalizzato. Non viene mantenuta alcuna copia pseudonima deterministica. Il backup con dati utente include soltanto righe con utente positivo comprese nella retention del sito sorgente e omette lo stato derivato. Il restore applica la retention del sito destinazione, rimappa gli utenti e ricostruisce lo stato dopo il ripristino del completamento del modulo Moodle.

## Proposta della durata nel form attività

1. Il docente seleziona YouTube, Vimeo o un caricamento locale e indica la sorgente.
2. `mod_videolearningtool/form/duration` valida la sorgente ed esegue un rilevamento best effort dei metadati: YouTube IFrame API, Vimeo Player SDK oppure metadati HTML media same-origin del file draft Moodle.
3. I secondi proposti vengono scritti soltanto nel campo modificabile del form docente e annunciati tramite una regione live non invasiva. Una modifica manuale viene preservata; il cambio di sorgente avvia una nuova proposta.
4. `videolearningtool_add_instance()` o `videolearningtool_update_instance()` salva il valore revisionato nel form. Solo questo valore salvato è autorevole per percentuale, completamento e presa visione vincolata alla fine. I metadati del player learner non possono aggiornarlo.
5. Quando i metadati non sono disponibili, il campo resta manuale e `0` mantiene disabilitate le funzioni dipendenti dalla percentuale. La durata riportata dal provider può differire leggermente dal timer visibile arrotondato ai secondi interi; il valore salvato dal docente resta autorevole e solo la fine naturale validata usa la tolleranza di coda descritta nel tracciamento segmenti.

### Layout delle interazioni studente

La pagina studente mantiene visibili i controlli attivi e collassabili le cronologie personali salvate. **Reazioni** è seguito da una riga dedicata di pulsanti e da **Le mie reazioni**; il composer delle note è introdotto da **Note studente** e seguito da **Le mie note**; il composer dei segnalibri è introdotto da **Segnalibri studente**, conserva l’avviso sulla natura privata dello strumento ed è seguito da **I miei segnalibri**. Quando il Forum è abilitato, **Post nel forum** spiega che il pulsante porta al forum scelto dal docente per creare un post riferito al punto corrente del video. La presa visione resta dopo l’azione Forum ma viene resa nel normale flusso della pagina, senza card o riquadro.
