# Dichiarazione di presa visione

La durata configurata indica il termine della copertura certificata. Riproduzione, ripresa e annotazioni personali usano la linea temporale del video, inclusi i titoli di coda. Il server valida i segmenti per verificare i tempi delle interazioni e limita la copertura utile al completamento all’intervallo configurato.

La funzione è disabilitata per default e ha una sezione autonoma nel form. Il docente inserisce testo formattato e sceglie “in qualsiasi momento” oppure “dopo l’ultimo secondo”. L’hash versione include testo, formato e modalità.

Quando la visione raggiunge la durata impostata dal docente, il player invia subito il segmento a Moodle. Se il tratto salvato copre quel punto, la casella diventa disponibile anche mentre scorrono i titoli di coda. Lo studente deve spuntarla e inviare la conferma. Al termine naturale del video si applica la tolleranza di un secondo. Il server verifica nuovamente il progresso salvato quando riceve il form POST con `sesskey`.

In entrambe le modalità, se è attiva la pausa per perdita di focus e lo studente è fuori dal gruppo di eccezione, una nuova conferma a fine video richiede un intervallo di visione salvato che raggiunga l’ultimo secondo. La sola posizione di ripresa del player non abilita la conferma. Le conferme già registrate conservano l’hash originale della dichiarazione.

`videolearningtool_acknowledge` salva utente/attività, hash, versione attività, data e fotografia immutabile di secondi/percentuale. I record storici senza fotografia sono “non disponibili”, non zero. Cambiare testo/modalità richiede una nuova conferma corrente.

Il completamento può richiedere la conferma corrente. I report individuali mostrano stato, data e fotografia. Analytics/export mostrano conferme correnti, studenti distinti, medie e conteggio legacy, con soppressione separata per conteggi e contributori alle medie.

Privacy API, retention, reset e backup/restore con dati utente includono le prese visione. Il testo completo non viene duplicato in ogni riga utente.

## Presa visione, AND/OR e completamento complessivo Moodle

Se abilitata come condizione di completamento, la presa visione corrente è un input della regola custom
Video Learning Tool, insieme alle eventuali condizioni percentuale e reazioni. AND richiede tutte le condizioni
Video Learning Tool abilitate; OR può essere soddisfatta da una sola. La presa visione quindi non è un prerequisito
incondizionato se OR ha un’altra condizione soddisfatta. L’attività Moodle può avere ulteriori requisiti.
`videolearningtool_state.iscompleted` memorizza l’esito custom Video Learning Tool, non lo stato complessivo dell’attività
Moodle. L’API di completamento ricalcola la stessa regola custom quando interrogata. Nessuna regola cambia.
