# UX Principles

## 1. Scopo

Questo documento definisce i principi UX da applicare nella progettazione e nello sviluppo del prodotto.

I principi devono guidare decisioni relative a:

- flussi;
- navigazione;
- gerarchia;
- componenti;
- contenuti;
- feedback;
- errori;
- accessibilità;
- responsive design;
- performance percepita.

Quando due soluzioni sembrano equivalenti, preferire quella più coerente con questi principi.

---

## 2. Chiarezza prima dell'estetica

L'interfaccia deve rendere evidente:

- dove si trova l'utente;
- cosa può fare;
- cosa è già successo;
- cosa richiede attenzione;
- quale sarà l'effetto di un'azione.

La bellezza non deve dipendere da elementi che riducono leggibilità, contrasto o comprensione.

---

## 3. Un obiettivo dominante per schermata

Ogni schermata deve avere un compito principale.

Gli elementi secondari devono supportarlo senza competere.

### Regole

- Un'azione primaria chiaramente riconoscibile.
- Azioni secondarie meno prominenti.
- Contenuti organizzati per priorità.
- Riduzione delle scelte simultanee.
- Evitare schermate che mescolano troppi flussi.

---

## 4. Ridurre il carico cognitivo

L'utente non deve ricordare informazioni che il sistema può mostrare.

### Applicazioni

- mostrare contesto;
- precompilare dati noti;
- raggruppare elementi correlati;
- usare progressive disclosure;
- evitare terminologia incoerente;
- mantenere le scelte visibili;
- usare default ragionevoli;
- non sovraccaricare di opzioni.

---

## 5. Coerenza con il dominio

L'interfaccia deve usare:

- termini conosciuti dagli utenti;
- strutture coerenti con il processo reale;
- stati comprensibili;
- relazioni riconoscibili;
- ordine logico.

Non esporre la struttura tecnica del sistema se non è utile.

---

## 6. Feedback immediato

Ogni azione deve produrre un feedback proporzionato.

### Tipi di feedback

- visuale;
- testuale;
- tattile;
- sonoro, solo quando appropriato;
- aggiornamento dello stato;
- conferma non invasiva.

### Regole

- Mostrare subito che l'azione è stata ricevuta.
- Distinguere caricamento, successo ed errore.
- Non lasciare l'utente in dubbio.
- Evitare conferme modali per azioni reversibili.
- Usare undo quando possibile.

---

## 7. Prevenire gli errori

È preferibile impedire un errore piuttosto che spiegarlo dopo.

### Strategie

- validazione contestuale;
- controlli adeguati al dato;
- limiti chiari;
- default sicuri;
- anteprima;
- conferma per azioni distruttive;
- disabilitazione motivata;
- rilevamento duplicati;
- conservazione dei dati.

---

## 8. Rendere gli errori recuperabili

Un errore deve spiegare:

1. cosa è successo;
2. cosa può fare l'utente;
3. cosa è stato conservato;
4. se è necessario supporto.

### Evitare

- codici non spiegati;
- messaggi generici;
- perdita silenziosa dei dati;
- errori mostrati lontano dal problema;
- colpevolizzazione dell'utente.

---

## 9. Visibilità dello stato del sistema

L'utente deve poter capire:

- se i dati sono aggiornati;
- se un'azione è in corso;
- se esistono modifiche non salvate;
- se una sincronizzazione è riuscita;
- se il sistema è offline;
- se un record è bloccato;
- se un processo è completato.

---

## 10. Progressive disclosure

Mostrare prima ciò che serve più spesso.

Rendere disponibili i dettagli quando l'utente ne ha bisogno.

### Applicazioni

- sezioni espandibili;
- dettagli contestuali;
- drawer;
- filtri avanzati;
- impostazioni secondarie;
- spiegazioni su richiesta.

Non nascondere azioni frequenti dietro menu multipli.

---

## 11. Efficienza per utenti abituali

Gli utenti frequenti devono poter lavorare più velocemente.

### Supportare

- scorciatoie da tastiera;
- azioni inline;
- bulk actions;
- viste salvate;
- filtri persistenti;
- ricerca recente;
- duplicazione;
- comandi rapidi;
- preferenze.

L'efficienza non deve compromettere la comprensione degli utenti nuovi.

---

## 12. Accessibilità come requisito di base

Ogni flusso deve poter essere completato:

- da tastiera;
- con focus visibile;
- con contrasto adeguato;
- con label corrette;
- senza dipendere solo dal colore;
- con tecnologie assistive;
- con movimento ridotto.

L'accessibilità non è un'aggiunta finale.

---

## 13. Linguaggio umano e specifico

I testi devono essere:

- brevi;
- concreti;
- coerenti;
- orientati all'azione;
- comprensibili.

### Preferire

- “Salva modifiche”
- “Invia offerta”
- “Assegna operatore”
- “Riprova il caricamento”

### Evitare

- “OK”
- “Conferma”
- “Continua” senza contesto
- “Errore”
- “Valore non valido” senza spiegazione

---

## 14. Gerarchia visiva intenzionale

La gerarchia deve essere costruita con:

- posizione;
- dimensione;
- contrasto;
- spaziatura;
- tipografia;
- colore;
- densità.

Non affidarsi a un unico segnale.

La priorità informativa deve essere percepibile in pochi secondi.

---

## 15. Navigazione prevedibile

L'utente deve poter:

- capire dove si trova;
- tornare indietro senza perdere lavoro;
- riconoscere i livelli;
- aprire contenuti correlati;
- mantenere filtri e contesto.

### Regole

- Etichette chiare.
- Strutture stabili.
- Breadcrumb solo quando utili.
- Navigazione primaria limitata.
- Nessun cambio di pattern senza motivo.

---

## 16. Continuità tra elenco e dettaglio

Nei prodotti operativi, l'utente deve poter consultare dettagli senza perdere:

- posizione;
- filtri;
- ordinamento;
- selezione;
- pagina;
- query di ricerca.

Usare, quando appropriato:

- split view;
- drawer;
- side panel;
- ritorno con stato conservato.

---

## 17. Controllo e reversibilità

L'utente deve sentirsi in controllo.

### Favorire

- annulla;
- ripristina;
- cronologia;
- anteprima;
- salvataggio bozza;
- conferma per azioni critiche;
- spiegazione dell'impatto.

### Evitare

- azioni irreversibili senza avviso;
- autosalvataggi non segnalati;
- cambiamenti automatici inattesi;
- navigazione che cancella dati.

---

## 18. Performance percepita

Anche quando il sistema richiede tempo, l'interfaccia deve comunicare progresso.

### Strategie

- skeleton coerenti;
- caricamento progressivo;
- optimistic UI quando sicuro;
- caching;
- contenuti prioritari prima;
- messaggi realistici;
- evitare spinner isolati senza contesto.

---

## 19. Densità appropriata

La densità dipende da:

- frequenza d'uso;
- quantità di dati;
- dispositivo;
- esperienza dell'utente;
- criticità del compito.

### Indicazioni

- alta densità per strumenti operativi desktop;
- media densità per gestionali generali;
- bassa densità per onboarding e attività occasionali;
- riduzione intelligente su mobile.

Non confondere spazio vuoto con qualità.

---

## 20. Responsività come riprogettazione

Il responsive design deve ridefinire:

- priorità;
- ordine;
- navigazione;
- azioni;
- densità;
- rappresentazione dei dati.

Non limitarsi a restringere il layout desktop.

---

## 21. Stati non ideali progettati

Ogni flusso significativo deve includere:

- caricamento;
- vuoto iniziale;
- nessun risultato;
- errore recuperabile;
- errore bloccante;
- offline;
- dati incompleti;
- permessi insufficienti;
- stato disabilitato;
- successo.

---

## 22. Fiducia e trasparenza

Il prodotto deve spiegare:

- origine dei dati, quando importante;
- ultima sincronizzazione;
- impatto delle azioni;
- uso dei dati sensibili;
- motivo di una richiesta;
- limiti del sistema.

Non creare falsa sicurezza.

---

## 23. Design basato sulla frequenza

Disporre gli elementi in base a:

1. frequenza;
2. criticità;
3. dipendenza;
4. rischio;
5. contesto.

Le azioni frequenti non devono essere nascoste.

Le azioni rare e distruttive non devono essere troppo accessibili.

---

## 24. Riconoscimento prima del ricordo

Preferire:

- opzioni visibili;
- cronologia;
- suggerimenti;
- esempi;
- anteprime;
- etichette;
- contenuto contestuale.

Evitare di richiedere all'utente di ricordare codici, formati o percorsi.

---

## 25. Decisioni verificabili

Ogni scelta UX importante dovrebbe poter essere verificata tramite:

- test utente;
- analytics;
- confronto prima/dopo;
- metriche di completamento;
- error rate;
- tempo sul task;
- support ticket;
- osservazione.

---

## 26. Criteri di qualità

Un flusso è considerato valido quando:

- l'obiettivo è chiaro;
- i passaggi sono necessari;
- il feedback è sufficiente;
- gli errori sono recuperabili;
- il dispositivo è supportato;
- l'accessibilità è verificata;
- il linguaggio è coerente;
- l'utente mantiene il controllo;
- il completamento è misurabile.

---

## 27. Checklist operativa

Prima di terminare una schermata:

- Qual è il compito principale?
- L'azione primaria è evidente?
- L'utente sa dove si trova?
- Gli stati sono chiari?
- Gli errori sono prevenuti?
- I dati vengono conservati?
- La navigazione è reversibile?
- Gli utenti frequenti possono essere rapidi?
- Gli utenti nuovi possono capire?
- Mobile è progettato?
- La tastiera funziona?
- Il focus è visibile?
- Il colore non è l'unico segnale?
- Il linguaggio è specifico?
- Il risultato è verificabile?
