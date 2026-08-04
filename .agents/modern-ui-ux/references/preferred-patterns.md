# Preferred Patterns

## 1. Scopo

Questo documento raccoglie i pattern UI e UX preferiti per la progettazione di applicazioni web e mobile.

I pattern non devono essere applicati automaticamente. Devono essere scelti in base a:

- compito;
- frequenza;
- rischio;
- quantità di dati;
- dispositivo;
- livello dell'utente;
- contesto.

---

## 2. Navigazione primaria

### Pattern preferiti

#### Sidebar compatta

Usare quando:

- esistono più sezioni operative;
- l'uso è prevalentemente desktop;
- la navigazione è frequente;
- le etichette sono stabili.

Caratteristiche:

- massimo 6–8 voci principali;
- raggruppamenti chiari;
- icone coerenti;
- stato attivo evidente;
- possibilità di collasso;
- accesso rapido alle funzioni frequenti.

#### Top navigation

Usare quando:

- le sezioni principali sono poche;
- il prodotto è semplice;
- il contenuto ha natura editoriale;
- la larghezza è sufficiente.

#### Bottom navigation mobile

Usare quando:

- esistono 3–5 destinazioni principali;
- l'app è mobile-first;
- le sezioni vengono aperte frequentemente.

Evitare menu hamburger per tutte le azioni principali.

---

## 3. Navigazione contestuale

Pattern preferiti:

- tab per viste parallele dello stesso oggetto;
- breadcrumb per gerarchie profonde;
- menu contestuale per azioni secondarie;
- side panel per dettagli rapidi;
- sub-navigation stabile per sezioni complesse.

Le tab non devono essere usate per rappresentare fasi di un processo.

---

## 4. Elenco e dettaglio

### Split view

Usare quando:

- l'utente confronta o consulta molti record;
- è importante mantenere il contesto;
- la larghezza desktop è sufficiente.

### Drawer laterale

Usare quando:

- il dettaglio è breve o medio;
- l'utente deve rimanere nell'elenco;
- l'azione non richiede un flusso complesso.

### Pagina dedicata

Usare quando:

- il record ha molte sezioni;
- sono presenti allegati, cronologia o relazioni;
- l'attività richiede concentrazione;
- sono previste modifiche complesse.

---

## 5. Tabelle dati

Le tabelle sono preferite quando l'utente deve:

- confrontare;
- ordinare;
- filtrare;
- selezionare;
- modificare;
- analizzare più record.

### Caratteristiche consigliate

- header persistente;
- ordinamento;
- filtri;
- colonne ridimensionabili, quando utile;
- colonne fissabili;
- densità selezionabile;
- selezione multipla;
- azioni batch;
- stato vuoto;
- paginazione o virtualizzazione;
- allineamento numerico a destra;
- cifre tabulari;
- tooltip per contenuti troncati;
- conservazione delle preferenze.

### Mobile

Su mobile:

- mostrare le informazioni essenziali;
- usare liste strutturate;
- consentire espansione;
- evitare scroll orizzontale come unica soluzione;
- spostare azioni secondarie in menu contestuali.

---

## 6. Card

Usare card quando:

- gli elementi sono indipendenti;
- rappresentano oggetti omogenei;
- beneficiano di separazione visiva;
- hanno una singola azione principale.

Non usare card per ogni blocco della pagina.

Preferire sezioni aperte e separazione tramite spazio quando il contenuto appartiene allo stesso flusso.

---

## 7. Form

### Struttura

Preferire:

- una colonna per form complessi;
- due colonne solo per campi brevi e correlati;
- gruppi semantici;
- label persistenti;
- aiuto vicino al campo;
- validazione contestuale;
- riepilogo finale per flussi critici.

### Campi

- Input testuale per testo libero.
- Select per elenchi lunghi.
- Radio per poche opzioni.
- Segmented control per 2–4 opzioni equivalenti.
- Toggle per stato binario immediato.
- Checkbox per selezioni multiple.
- Date picker per date.
- Time picker per orari.
- Autocomplete per dataset ampi.
- Stepper per quantità frequenti.

### Azioni

- azione primaria chiara;
- annulla o indietro;
- salvataggio bozza;
- sticky action bar per form lunghi;
- conferma solo per azioni ad alto rischio.

---

## 8. Ricerca

Pattern preferiti:

- ricerca globale per entità trasversali;
- ricerca locale dentro elenchi;
- autocomplete con suggerimenti;
- cronologia recente;
- evidenziazione delle corrispondenze;
- gestione errori di battitura;
- filtri integrati.

La ricerca deve distinguere tra:

- nessun dato;
- nessun risultato;
- errore;
- ricerca non ancora avviata.

---

## 9. Filtri

### Pattern preferiti

- filtri visibili per i criteri principali;
- pannello espandibile per filtri avanzati;
- chip per filtri applicati;
- conteggio risultati;
- reset;
- viste salvate;
- persistenza per sessione o utente.

### Regole

- mostrare chiaramente che un filtro è attivo;
- non azzerare filtri al ritorno;
- evitare filtri duplicati;
- usare default comprensibili;
- permettere rimozione singola.

---

## 10. Dashboard

### Pattern preferiti

- gerarchia tra KPI principali e secondari;
- contesto temporale;
- confronto;
- trend;
- anomalie;
- drill-down;
- filtri globali;
- timestamp aggiornamento;
- spiegazione metriche.

### KPI

Ogni KPI dovrebbe includere, quando utile:

- valore;
- unità;
- periodo;
- confronto;
- trend;
- stato;
- accesso al dettaglio.

Non trasformare ogni metrica in una card separata.

---

## 11. Grafici

Scegliere il grafico in base alla domanda.

### Pattern

- linea per andamento temporale;
- barre per confronto;
- barre stacked per composizione;
- area solo quando il volume è rilevante;
- scatter per correlazioni;
- funnel per progressione reale;
- tabella per precisione;
- heatmap per densità o distribuzione.

### Regole

- etichette leggibili;
- legende limitate;
- tooltip utili;
- colori coerenti;
- scale non ingannevoli;
- alternativa testuale;
- evidenza delle anomalie.

---

## 12. Stati

### Badge

Usare per stati brevi.

Caratteristiche:

- testo chiaro;
- colore semantico;
- non usare solo colore;
- forma compatta;
- massimo poche varianti.

### Timeline

Usare per:

- cronologia;
- avanzamento;
- eventi;
- approvazioni;
- stati successivi.

### Stepper

Usare per processi lineari con fasi note.

Non usare stepper per navigazione generica.

---

## 13. Modali, drawer e popover

### Dialog modale

Usare per:

- conferme critiche;
- attività brevi;
- decisioni bloccanti;
- contenuti che richiedono attenzione.

### Drawer

Usare per:

- dettaglio contestuale;
- filtri;
- modifica breve;
- attività secondarie.

### Popover

Usare per:

- informazioni brevi;
- controlli contestuali;
- menu;
- selettori compatti.

Evitare modali annidate.

---

## 14. Azioni distruttive

Pattern preferiti:

- testo specifico;
- spiegazione dell'impatto;
- conferma proporzionata;
- possibilità di annullare;
- soft delete;
- undo;
- richiesta di digitazione solo per azioni ad altissimo rischio.

Il pulsante distruttivo non deve essere l'azione primaria predefinita.

---

## 15. Notifiche e feedback

### Toast

Usare per:

- successo breve;
- conferma non bloccante;
- errore recuperabile;
- azione annullabile.

### Banner

Usare per:

- avvisi persistenti;
- problemi di sistema;
- stato offline;
- configurazioni mancanti.

### Inline message

Usare per:

- errori di campo;
- informazioni contestuali;
- dipendenze;
- limiti.

---

## 16. Empty state

Un buon empty state include:

- cosa manca;
- perché;
- cosa può fare l'utente;
- eventuale esempio;
- azione principale.

Distinguere:

- vuoto iniziale;
- nessun risultato;
- contenuto rimosso;
- permessi insufficienti;
- errore di caricamento.

---

## 17. Loading

Pattern preferiti:

- skeleton per contenuti strutturati;
- progress bar per attività misurabili;
- stato inline per azioni locali;
- caricamento progressivo;
- optimistic UI quando sicuro.

Evitare spinner a pagina intera per attività locali.

---

## 18. Onboarding

Preferire:

- onboarding contestuale;
- checklist;
- dati di esempio;
- progressive disclosure;
- suggerimenti durante l'uso;
- tour brevi e facoltativi.

Evitare walkthrough lunghi prima di consentire l'accesso al prodotto.

---

## 19. Command palette

Usare quando:

- il prodotto è complesso;
- gli utenti sono frequenti;
- esistono molte destinazioni o azioni;
- la tastiera è centrale.

Supportare:

- ricerca;
- navigazione;
- azioni;
- recenti;
- scorciatoie;
- permessi.

---

## 20. Responsive

Pattern preferiti:

- priorità dei contenuti;
- navigazione adattiva;
- bottom sheet;
- sticky action bar;
- liste al posto delle tabelle;
- step progressivi;
- azioni a portata di pollice;
- contenuto secondario collassabile.

---

## 21. Accessibilità

Pattern obbligatori:

- focus ring visibile;
- skip link;
- label associate;
- messaggi live per errori;
- aria solo quando necessario;
- target minimo 44 × 44 px;
- ordine di tab logico;
- contrasto adeguato;
- stato non comunicato solo dal colore.

---

## 22. Checklist

Prima di scegliere un pattern:

- Qual è il compito?
- Quanto è frequente?
- Quanto è rischioso?
- Quanti dati sono presenti?
- Il contesto deve essere conservato?
- L'utente è esperto?
- Qual è il dispositivo?
- Il pattern è accessibile?
- Esiste un pattern già nel prodotto?
- Il comportamento è prevedibile?
