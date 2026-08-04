# Target Users

## 1. Scopo del documento

Questo documento descrive gli utenti principali del prodotto, i loro obiettivi, i comportamenti, le difficoltà, i contesti d'uso e i bisogni.

Deve essere usato per guidare:

- architettura dell'informazione;
- priorità delle schermate;
- flussi;
- contenuti;
- design visuale;
- accessibilità;
- responsive design;
- decisioni di prodotto.

Non progettare un'interfaccia per un utente generico. Ogni scelta deve essere collegata a uno o più profili descritti qui.

---

## 2. Segmenti principali

Definire da uno a quattro segmenti principali.

Esempio:

1. Utente operativo quotidiano.
2. Responsabile o supervisore.
3. Amministratore di sistema.
4. Utente occasionale o cliente esterno.

Per ogni segmento indicare:

- frequenza d'uso;
- livello di competenza;
- obiettivi;
- responsabilità;
- dispositivi;
- ambiente;
- vincoli;
- metriche di successo.

---

## 3. Persona 1 — Utente operativo

### Profilo sintetico

L'utente operativo utilizza il prodotto frequentemente per completare attività ripetitive e gestire informazioni, richieste, clienti, progetti o processi.

### Obiettivi principali

- completare rapidamente attività ricorrenti;
- trovare informazioni senza navigazioni lunghe;
- ridurre errori;
- capire cosa richiede attenzione;
- aggiornare dati con pochi passaggi;
- non perdere il contesto;
- lavorare anche con grandi quantità di informazioni.

### Comportamenti

- usa il prodotto ogni giorno;
- preferisce scorciatoie e azioni rapide;
- conosce la terminologia del dominio;
- tende a lavorare da desktop;
- apre più record o viste;
- usa filtri, ricerche e tabelle;
- si aspetta persistenza delle preferenze;
- può lavorare sotto pressione.

### Frustrazioni tipiche

- troppi clic;
- campi ridondanti;
- pagine lente;
- modali eccessive;
- filtri che si azzerano;
- assenza di feedback;
- tabelle poco leggibili;
- perdita di dati;
- messaggi di errore vaghi;
- azioni importanti nascoste.

### Esigenze UX

- densità medio-alta;
- gerarchia chiara;
- azioni principali visibili;
- ricerca efficace;
- filtri persistenti;
- bulk actions;
- autosalvataggio, quando appropriato;
- conferme non invasive;
- gestione della tastiera;
- continuità elenco-dettaglio.

### Metriche indicative

- tempo medio di completamento;
- numero di errori;
- numero di clic;
- task completati;
- frequenza di annullamento;
- utilizzo di ricerca e filtri;
- tempo di apprendimento.

---

## 4. Persona 2 — Responsabile o supervisore

### Profilo sintetico

Il responsabile usa il prodotto per controllare attività, risultati, anomalie, carichi di lavoro, qualità e avanzamento.

### Obiettivi principali

- capire rapidamente la situazione;
- individuare problemi;
- confrontare periodi, team o categorie;
- verificare il rispetto delle scadenze;
- prendere decisioni;
- intervenire solo dove necessario;
- ottenere report affidabili.

### Comportamenti

- utilizzo frequente ma meno operativo;
- consulta dashboard, riepiloghi e dettagli;
- applica filtri;
- esporta dati;
- legge da desktop o tablet;
- preferisce informazioni aggregate con possibilità di approfondimento.

### Frustrazioni tipiche

- KPI senza contesto;
- grafici decorativi;
- dati non aggiornati;
- mancanza di confronto;
- assenza di drill-down;
- filtri incoerenti;
- report difficili da condividere;
- valori non riconciliabili.

### Esigenze UX

- indicatori prioritari;
- confronto con periodo precedente;
- anomalie evidenti;
- filtri globali;
- drill-down;
- spiegazione delle metriche;
- timestamp di aggiornamento;
- esportazioni coerenti;
- viste salvate.

### Metriche indicative

- tempo per individuare un problema;
- frequenza di utilizzo dei report;
- accuratezza delle decisioni;
- numero di esportazioni;
- uso dei filtri;
- riduzione delle verifiche manuali.

---

## 5. Persona 3 — Amministratore

### Profilo sintetico

L'amministratore configura il sistema, gestisce permessi, integrazioni, strutture dati e impostazioni.

### Obiettivi principali

- configurare il prodotto in modo sicuro;
- capire l'impatto delle modifiche;
- gestire utenti e ruoli;
- risolvere problemi;
- monitorare integrazioni;
- mantenere coerenza e controllo.

### Comportamenti

- utilizzo periodico;
- alta competenza tecnica o funzionale;
- lavora su configurazioni sensibili;
- necessita di log e storico;
- usa principalmente desktop;
- accetta maggiore complessità, se ben organizzata.

### Frustrazioni tipiche

- impostazioni sparse;
- dipendenze non visibili;
- modifiche irreversibili;
- assenza di audit log;
- permessi poco chiari;
- errori non diagnosticabili;
- configurazioni senza anteprima.

### Esigenze UX

- sezioni ben organizzate;
- descrizioni contestuali;
- anteprime;
- conferme forti per azioni distruttive;
- audit trail;
- ricerca nelle impostazioni;
- stato delle integrazioni;
- log leggibili;
- gestione dei ruoli;
- rollback, quando possibile.

---

## 6. Persona 4 — Utente occasionale o esterno

### Profilo sintetico

L'utente occasionale accede raramente per completare un'attività specifica, consultare informazioni, approvare, inviare dati o seguire uno stato.

### Obiettivi principali

- capire subito cosa fare;
- completare una singola attività;
- non dover imparare il prodotto;
- ricevere conferme;
- tornare al proprio contesto.

### Comportamenti

- uso sporadico;
- bassa conoscenza del sistema;
- accesso spesso da mobile;
- dipendenza da email, notifiche o link diretti;
- attenzione limitata.

### Frustrazioni tipiche

- onboarding lungo;
- navigazione complessa;
- termini interni;
- richieste di dati non spiegate;
- assenza di conferma;
- sessioni scadute;
- form troppo lunghi.

### Esigenze UX

- flusso lineare;
- linguaggio semplice;
- pochi campi;
- salvataggio progressivo;
- conferma finale;
- supporto contestuale;
- compatibilità mobile;
- accesso diretto al compito.

---

## 7. Contesto d'uso

Per ogni progetto compilare:

### Dispositivo principale

- desktop;
- laptop;
- tablet;
- smartphone;
- terminale condiviso;
- dispositivo industriale.

### Ambiente

- ufficio;
- mobilità;
- magazzino;
- negozio;
- abitazione;
- ambiente rumoroso;
- connessione instabile;
- utilizzo con guanti;
- luce intensa;
- uso con una mano.

### Frequenza

- più volte al giorno;
- quotidiana;
- settimanale;
- occasionale;
- una tantum.

### Durata delle sessioni

- micro-sessioni;
- sessioni brevi;
- sessioni prolungate;
- attività continuativa.

### Vincoli

- scadenze;
- pressione;
- privacy;
- autorizzazioni;
- dati sensibili;
- conformità;
- accessibilità;
- connessione;
- dispositivi datati.

---

## 8. Compiti principali

Elencare i cinque-dieci compiti più importanti.

Per ogni compito indicare:

| Compito | Frequenza | Criticità | Dispositivo | Successo |
|---|---|---|---|---|
| `[Compito]` | Alta/Media/Bassa | Alta/Media/Bassa | Desktop/Mobile | `[Criterio]` |

### Regola di priorità

I compiti ad alta frequenza e alta criticità devono ricevere:

- accesso rapido;
- minore numero di passaggi;
- maggiore visibilità;
- miglior supporto da tastiera;
- feedback più chiari;
- maggior numero di test.

---

## 9. Modello mentale

Descrivere come l'utente pensa al dominio.

Esempio:

- il cliente appartiene a un'azienda;
- una richiesta diventa un'opportunità;
- un'attività appartiene a una commessa;
- uno stato rappresenta una fase;
- un documento può essere approvato o rifiutato.

L'interfaccia dovrebbe riflettere il modello mentale dell'utente, salvo quando questo introduce rischi o incoerenze.

Evitare di esporre direttamente:

- struttura del database;
- nomi tecnici delle API;
- vincoli interni;
- concetti implementativi;
- logiche non rilevanti.

---

## 10. Livello di competenza

Per ogni profilo valutare:

- competenza digitale;
- competenza nel dominio;
- conoscenza del prodotto;
- tolleranza alla complessità;
- frequenza di utilizzo.

### Adattamento dell'interfaccia

Per utenti esperti:

- scorciatoie;
- densità maggiore;
- azioni in linea;
- preferenze;
- viste salvate;
- comandi rapidi.

Per utenti inesperti:

- progressione guidata;
- etichette esplicite;
- suggerimenti;
- esempi;
- conferme;
- riduzione delle opzioni.

---

## 11. Bisogni di accessibilità

Considerare:

- ridotta capacità visiva;
- daltonismo;
- ridotta capacità motoria;
- uso esclusivo della tastiera;
- tecnologie assistive;
- difficoltà cognitive;
- bassa alfabetizzazione digitale;
- utenti anziani;
- utenti non madrelingua.

Non creare profili stereotipati. Progettare funzionalità accessibili come parte del prodotto standard.

---

## 12. Aspettative emotive

Gli utenti possono voler percepire:

- controllo;
- fiducia;
- velocità;
- chiarezza;
- sicurezza;
- avanzamento;
- riconoscimento;
- tranquillità.

Evitare che il prodotto generi:

- ansia;
- dubbio;
- perdita di controllo;
- paura di commettere errori;
- sovraccarico;
- dipendenza da supporto esterno.

---

## 13. Scenari principali

### Scenario 1 — Attività ricorrente

L'utente apre il prodotto, verifica le priorità, completa una serie di azioni e aggiorna lo stato.

L'interfaccia deve:

- mostrare cosa richiede attenzione;
- consentire azioni rapide;
- mantenere il contesto;
- confermare gli aggiornamenti;
- ridurre interruzioni.

### Scenario 2 — Ricerca di informazioni

L'utente cerca un record, un documento, una persona o un'attività.

L'interfaccia deve:

- offrire ricerca tollerante;
- mostrare risultati pertinenti;
- supportare filtri;
- evidenziare corrispondenze;
- conservare il percorso di ritorno.

### Scenario 3 — Gestione di un errore

L'utente incontra un problema durante un'attività.

L'interfaccia deve:

- spiegare cosa è successo;
- conservare i dati;
- suggerire un'azione;
- distinguere errore recuperabile e bloccante;
- offrire assistenza quando necessario.

### Scenario 4 — Uso mobile

L'utente completa un'attività essenziale da smartphone.

L'interfaccia deve:

- ridurre il carico;
- mostrare una priorità per schermata;
- usare controlli grandi;
- evitare tabelle complesse;
- gestire tastiera e safe area;
- offrire feedback immediato.

---

## 14. Domande da compilare per ogni progetto

- Chi usa realmente il prodotto?
- Chi decide l'acquisto?
- Chi configura il sistema?
- Qual è il compito più frequente?
- Qual è il compito più critico?
- Quali errori sono più costosi?
- Quali dati vengono consultati più spesso?
- Quali termini conosce l'utente?
- Quali termini devono essere evitati?
- Quali dispositivi usa?
- In quale contesto?
- Quali permessi influenzano l'esperienza?
- Quali utenti richiedono accessibilità specifica?
- Quali attività devono funzionare anche con connessione debole?
- Cosa rende l'utente soddisfatto?
- Cosa genera sfiducia?

---

## 15. Checklist finale

Prima di progettare o modificare una schermata verificare:

- È chiaro quale profilo la utilizza?
- È chiaro il compito principale?
- La densità è adeguata?
- Il linguaggio è comprensibile?
- Le azioni frequenti sono rapide?
- Le azioni critiche sono protette?
- L'interfaccia riflette il modello mentale?
- Il dispositivo principale è considerato?
- Gli stati di errore sono progettati?
- L'accessibilità è inclusa?
- Il successo è misurabile?

## CRM personas canoniche

Le personas CRM canoniche sono:

- Operatore Call Center / Inside Sales
- Agente commerciale
- Responsabile commerciale
- Responsabile Call Center
- Marketing
- Backoffice
- Amministratore CRM
- Direzione

Le differenze tra personas devono influenzare workspace, priorità, densità e azioni,
non solo i widget della home.
