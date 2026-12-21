# Video Learning Tool documentation audit

Video Learning Tool **1.0.3** (`2026121900`). Recupero dei segmenti in caso di interruzione della rete.

La build 2026121500 integra anche gli aggiornamenti di tracciamento, report e spostamento nella timeline descritti nel changelog.

Video Learning Tool **1.0.2** (`2026121101`). La versione di sviluppo aggiunge le impostazioni del player, il contenuto del docente e la posizione della presa visione.

Video Learning Tool **1.0.1** (`2026121100`) incorpora le correzioni di VideoTrack fino alla 1.8.3. Vedi la [cronologia](../../CHANGELOG.md).

## Verifiche storiche della 1.0.0

Video Learning Tool **1.0.0** (`2026120100`) è un componente attività
indipendente, derivato dall'albero verificato del progetto interno VideoTrack 1.8.0.
Il progetto interno non è il plugin omonimo già presente nel catalogo Moodle.

Installare in `mod/videolearningtool`. Non si importano attività, file, impostazioni,
voti o dati degli studenti da `mod_videotrack`; il vecchio componente rimane
indipendente. Le nuove attività avranno nuovi ID Moodle. Questa candidata non
esegue migrazioni o bonifiche della produzione.

HTML5, YouTube e Vimeo restano le sorgenti abilitate per impostazione predefinita.
Player, tracciamento, reazioni, note, segnalibri, testi temporizzati, report, CSV,
completamento e privacy mantengono il comportamento della base funzionale accettata.
Microsoft resta preparazione e diagnostica amministrativa, non un player studente
tracciato.

La prima candidata è una release candidate, non una release stabile già accettata
o pubblicata. I 48 moduli AMD hanno build native con il nuovo componente.
Occorrono ancora gli esiti completi CI/server; quelli del predecessore documentano
soltanto la base sorgente. Si conserva la matrice di sei job Moodle 5.0–5.3.

La vecchia catena di aggiornamenti storici non corrisponde a versioni precedenti
di questo componente. L'installazione usa lo schema XMLDB attuale. Gli hook iniziali
non importano o riparano il vecchio componente. Il lifecycle CI, limitato al sito
usa e getta, verifica installazione popolata, ripetizione dell'upgrade core e
disinstallazione popolata, preservando dati estranei e una configurazione sentinella
del vecchio componente. Restano i test esistenti di backup/restore, privacy e reset.

Su richiesta esplicita del manutentore si rinviano tre segnalazioni della base:
fallimento del backup corso nella produzione Moodle 5.0, tracciamento con doppio
ruolo studente/docente non editor e alcuni casi YouTube con soglia 100%. La rinomina
non li dichiara risolti. La diagnostica attiva di backup è vietata in produzione
con il requisito di zero modifiche: per riprodurre usare una copia isolata di test.
Non vengono aggiunte nuove integrazioni provider o App.

Source baseline: commit `7f859ec80e4a93937b0b3da29bba204379899738`, tree `93b6c28c62e505eceb3579a74f5f518238c42fc1`. See [source provenance](../../PROVENANCE.md).

## Preparazione nativa — 2026-12-02

L'archivio restituito dal server di test ha SHA-256 `a2136588267595460ef72d841d14f62dae643b8be82803c26119ae63780d104f`.
Il payload sorgente coincide con la candidata preparata. Grunt AMD è terminato
con Node 22.23.4: i 48 sorgenti sono invariati, i 48 moduli compilati usano il nuovo
componente e le 48 mappe contengono il rispettivo sorgente. Il lint PHP nativo è
passato per tutti i 210 file PHP. PHPCBF ha corretto otto intestazioni delle lingue.

Il report canonico restituito contiene zero errori e 53 warning: 51 righe allungate
dal nuovo nome e due controlli interni superflui nelle librerie degli hook iniziali.
Il sorgente consegnato corregge questi rilievi; la riconvalida canonica delle
modifiche resta un controllo CI. Nessuna esclusione PHPCS aggiunta. Il confronto
dei token PHP preserva il comportamento del codice rivisto; le espressioni Behat
accorciate mantengono le stesse catture posizionali.

Questa preparazione non ha inizializzato Moodle né eseguito comandi sul database.
Non equivale a installazione del nuovo componente, esecuzione PHPUnit/Behat o
accettazione in produzione. Restano i sei job CI e l'installazione sul server di test.

## Revisione della CI iniziale — 2026-12-02

Il run 46862171026 ha verificato il commit eb4e8d8982449437036d9751b3ac4aefb7076882,
il cui albero coincide con la candidata consegnata. Tutti i sei job Moodle 5.0–5.3
superano 86 scenari Behat/1600 passi, 38 gruppi JavaScript più l'harness segmenti,
build AMD nativa e validatore strict (10 pass, 0 warn, 0 fail). I 48 sorgenti e i
96 file compilati/mappe di ogni job coincidono con quelli consegnati. PHPStan e
Psalm non riportano errori bloccanti; restano le rispettive segnalazioni informative.

Ogni job riporta lo stesso fallimento PHPUnit su 668 test: il contratto delle
relazioni cercava ancora nell'hook di upgrade vuoto le stringhe delle migrazioni
del predecessore. La correzione mantiene il controllo completo delle 22 chiavi
esterne in install.xml e i controlli sui riferimenti condizionali e sugli indici.
I test degli hook iniziali verificano già la preservazione dei dati nelle chiamate
ripetute, senza importare un altro componente.

Il job canonico segnala inoltre nove errori di impaginazione in tre foreach su più
righe. Il layout è corretto mantenendo identici i token eseguibili. Non si aggiungono
esclusioni PHPCS né si modificano i controlli del workflow. Il lifecycle iniziale
con dati è stato saltato perché i controlli precedenti erano falliti: resta
obbligatorio. La patch incrementale richiede una nuova CI completa per l'accettazione.


## Measured candidate inventory

539 files; 1628 named PHP callables; 668 named AMD callables; 668 PHPUnit methods; 86 expanded Behat scenarios/1600 steps. Eight language packs with1083 keys;48AMD sources;7tables/152fields/22explicitindexes/22foreignkeys;9AJAX services.
