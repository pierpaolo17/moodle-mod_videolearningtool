# Repository e primo rilascio

Video Learning Tool **1.0.0** (`2026120100`), release candidate.

Repository: `pierpaolo17/moodle-mod_videolearningtool`. Nella radice si trovano
`version.php`, `classes`, `lang` e gli altri file del plugin. Lo ZIP installabile
ha il solo prefisso `videolearningtool/`. Un unico codice copre i rami obiettivo
Moodle 5.0–5.3 tramite i sei job CI; non servono rami distinti per ciascuna versione.

## Primo push

Il proprietario crea un repository vuoto, senza README/licenza generati da GitHub.
L'assistente prepara e verifica; il proprietario decide la pubblicazione.
Si possono conservare gli antenati Git del progetto interno, senza pubblicarne i
vecchi tag come release del nuovo componente.

Dopo la consegna della patch completa `videolearningtool-1.0.0.patch`, verificata
con build native, usare una copia locale separata. Non applicarla nel checkout
che distribuisce il vecchio plugin. Sequenza Git Bash esemplificativa:

```bash
git clone https://github.com/pierpaolo17/videotrack.git moodle-mod_videolearningtool &&
cd moodle-mod_videolearningtool &&
git branch -m predecessor-main &&
git switch -c release/v1.0.0 7f859ec80e4a93937b0b3da29bba204379899738 &&
git remote rename origin predecessor &&
git remote add origin https://github.com/pierpaolo17/moodle-mod_videolearningtool.git &&
git apply --index "C:/Users/Pierpaolo/Downloads/videolearningtool-1.0.0.patch" &&
git diff --cached --stat &&
git commit -m "Start independent Video Learning Tool 1.0.0" &&
git push -u origin release/v1.0.0
```

Dopo i sei job verdi, creare il primo `main` del nuovo repository dal ramo accettato
e pubblicarlo. Non è un merge nel `main` del vecchio repository. Impostare `main`
come ramo predefinito una volta creato; proteggerlo da force push/cancellazione e
richiedere i sei contesti CI realmente comparsi. Abilitare Issues e Actions;
mantenere permessi Actions minimi (`contents: read`). La pubblicazione delle
versioni sul Marketplace resta un'operazione esplicita del proprietario.

```bash
git switch -c main release/v1.0.0 &&
git push -u origin main
```

## Installazione e archivio finale

Installare prima il componente indipendente su un sito isolato di test. Non usare
il vecchio `videotrack-update`, ancora legato al precedente repository/destinazione:
un nuovo helper di sincronizzazione deve indicare esplicitamente repository e
cartella del nuovo modulo.

Il lifecycle è distruttivo e riservato ai database usa e getta GitHub Actions;
non eseguirlo su un sito reale. La sola preparazione delle build non installa o
aggiorna il database Moodle. Sono escluse prove diagnostiche attive in produzione
con il requisito di zero modifiche del manutentore.

L'accettazione finale richiede CI del nuovo componente, ZIP effettivo e controlli
sul server di test. Il proprietario crea tag e ZIP installabile localmente:

```bash
git archive --format=zip --prefix=videolearningtool/ \
  --output=../videolearningtool-1.0.0.zip v1.0.0
sha256sum ../videolearningtool-1.0.0.zip
```

Creare `v1.0.0` soltanto sul commit finale accettato. Il sorgente corrente è RC:
la maturità stabile richiede una modifica esplicita verificata e un numero Moodle
crescente se è stata già installata una candidata precedente. Non sovrascrivere tag.

Il lifecycle iniziale non simula migrazioni da versioni VideoTrack. Per le release
successive si aggiungerà l'aggiornamento dalla vera `v1.0.0` accettata. Backup,
doppio ruolo e soglia YouTube 100% restano segnalazioni separate, non risolte dalla
conversione dell'identità.
