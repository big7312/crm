# Forbidden Patterns

## 1. Scopo

Questo documento elenca pattern visivi, interattivi e architetturali da evitare.

Un pattern vietato può essere usato soltanto se:

- esiste una motivazione specifica;
- il beneficio è dimostrabile;
- non esiste una soluzione più semplice;
- accessibilità e usabilità sono state verificate;
- la scelta è documentata.

---

## 2. Interfacce SaaS generiche

Evitare:

- sidebar scura standard senza identità;
- dashboard composta solo da card;
- gradienti viola-blu arbitrari;
- glassmorphism senza funzione;
- hero section in strumenti operativi;
- illustrazioni decorative casuali;
- widget tutti uguali;
- grandi numeri senza contesto;
- icone casuali dentro cerchi colorati;
- contenuti fittizi non segnalati.

---

## 3. Cardification

Non racchiudere automaticamente ogni contenuto in una card.

Problemi:

- frammentazione;
- rumore visivo;
- eccesso di bordi;
- scarsa gerarchia;
- riduzione dello spazio utile;
- layout prevedibile e generico.

Preferire:

- sezioni aperte;
- separazione tramite spazio;
- titoli;
- divisori;
- layout editoriali;
- tabelle;
- pannelli solo quando necessari.

---

## 4. Pill abuse

Non usare forme pill per:

- tutti i pulsanti;
- tutti gli input;
- tutte le tab;
- tutti i menu;
- ogni badge;
- ogni filtro.

Le pill sono appropriate per:

- tag;
- badge;
- chip;
- filtri compatti;
- segmented control;
- azioni molto brevi.

---

## 5. Ombre eccessive

Vietato usare ombre su ogni superficie.

Problemi:

- scarsa gerarchia;
- interfaccia pesante;
- riduzione della qualità percepita;
- incoerenza con la profondità reale.

Usare ombre solo per elevazione temporanea o sovrapposizione.

---

## 6. Colore senza funzione

Evitare:

- colori decorativi casuali;
- colori semantici usati per branding;
- troppi accenti;
- gradienti non motivati;
- testo colorato senza significato;
- stato comunicato solo tramite colore.

---

## 7. Contrasto insufficiente

Vietato:

- testo grigio chiaro su bianco;
- placeholder come label;
- testo sopra immagini senza protezione;
- controlli disabilitati illeggibili;
- focus quasi invisibile;
- bordi insufficienti nei campi.

---

## 8. Azioni ambigue

Evitare pulsanti come:

- “OK”
- “Continua”
- “Conferma”
- “Procedi”
- “Invia”

quando non è chiaro cosa accadrà.

Usare etichette specifiche.

---

## 9. Icon-only non necessarie

Non usare sole icone per azioni:

- ambigue;
- rare;
- critiche;
- distruttive;
- specifiche del dominio.

Se l'icona non è universalmente comprensibile, aggiungere testo o tooltip.

---

## 10. Placeholder come label

Vietato usare il placeholder come unica etichetta.

Problemi:

- scompare durante la digitazione;
- riduce accessibilità;
- aumenta errori;
- peggiora la verifica dei dati.

---

## 11. Modali eccessive

Evitare:

- modali per attività lunghe;
- modali annidate;
- modali per informazioni non critiche;
- conferme per azioni reversibili;
- apertura automatica ripetuta;
- modali su mobile quando un flusso dedicato è più adatto.

---

## 12. Scroll orizzontale non gestito

Non usare lo scroll orizzontale come unica strategia responsive.

In particolare evitare:

- tabelle desktop semplicemente ristrette;
- contenitori più larghi del viewport;
- controlli fuori schermo;
- azioni non raggiungibili.

---

## 13. Hover-only

Nessuna funzione essenziale deve dipendere esclusivamente dall'hover.

Problemi:

- touch;
- tastiera;
- accessibilità;
- scarsa scopribilità.

---

## 14. Azioni nascoste

Non nascondere azioni frequenti dietro:

- menu a tre puntini;
- hover;
- gesture non spiegate;
- livelli multipli di navigazione;
- menu contestuali non visibili.

Le azioni secondarie possono essere raccolte, quelle principali devono essere evidenti.

---

## 15. Conferme inutili

Evitare conferme come:

- “Sei sicuro di voler salvare?”
- “Confermi di voler continuare?”
- “Operazione completata” in una modale.

Preferire:

- feedback inline;
- toast;
- undo;
- salvataggio automatico;
- conferma solo per rischio reale.

---

## 16. Errori generici

Vietato mostrare soltanto:

- “Errore”
- “Qualcosa è andato storto”
- “Operazione fallita”
- codici tecnici;
- stack trace;
- messaggi backend non elaborati.

Ogni errore deve essere utile e recuperabile.

---

## 17. Perdita dei dati

Non:

- cancellare input dopo un errore;
- chiudere un form senza avviso;
- azzerare filtri al ritorno;
- perdere selezioni;
- interrompere upload senza possibilità di recupero;
- navigare senza gestire modifiche non salvate.

---

## 18. Spaziatura casuale

Evitare valori arbitrari e incoerenti.

Non usare:

- margini diversi senza motivo;
- gap casuali;
- allineamenti approssimativi;
- altezze variabili di controlli equivalenti;
- padding non basato su token.

---

## 19. Tipografia disordinata

Vietato:

- più di due famiglie senza motivazione;
- troppi pesi;
- titoli enormi in strumenti operativi;
- maiuscolo esteso;
- testo troppo piccolo;
- gerarchie incoerenti;
- line-height insufficiente;
- numeri non allineati nelle tabelle.

---

## 20. Animazioni decorative

Evitare:

- rimbalzi gratuiti;
- loop continui;
- parallasse non necessaria;
- ritardi nell'apertura;
- transizioni troppo lunghe;
- movimento su ogni hover;
- animazioni che spostano il layout.

---

## 21. Infinite scroll per dati gestionali

Non usare infinite scroll quando l'utente deve:

- ritrovare una posizione;
- confrontare;
- selezionare;
- esportare;
- lavorare per pagine;
- gestire grandi dataset.

Preferire paginazione, virtualizzazione o caricamento progressivo controllato.

---

## 22. Carousel per contenuti importanti

Evitare carousel per:

- funzioni principali;
- informazioni critiche;
- confronti;
- contenuti che devono essere trovati;
- onboarding obbligatorio.

---

## 23. Toggle per azioni

Non usare un toggle quando l'azione:

- produce un effetto irreversibile;
- richiede conferma;
- avvia un processo;
- non rappresenta uno stato binario.

Un toggle cambia uno stato immediato.

---

## 24. Select per poche opzioni

Non usare dropdown per due o tre opzioni molto frequenti.

Preferire:

- radio;
- segmented control;
- pulsanti espliciti.

---

## 25. Slider per valori precisi

Non usare slider quando:

- il valore deve essere preciso;
- il range è ampio;
- le unità sono importanti;
- l'utente deve confrontare numeri.

Preferire input numerico, stepper o combinazione input + slider.

---

## 26. Tab come step

Non usare tab per rappresentare fasi sequenziali.

Le tab rappresentano viste parallele.

Per processi sequenziali usare:

- stepper;
- wizard;
- timeline;
- flusso pagina.

---

## 27. Breadcrumb inutili

Non usare breadcrumb:

- su una sola profondità;
- come sostituto della navigazione;
- su mobile senza adattamento;
- con etichette tecniche;
- in flussi lineari.

---

## 28. Dark mode improvvisata

Non creare dark mode tramite semplice inversione dei colori.

Verificare:

- superfici;
- contrasto;
- immagini;
- grafici;
- bordi;
- stati;
- ombre;
- focus;
- colori semantici.

---

## 29. Design senza stati

È vietato consegnare una funzione senza considerare:

- loading;
- empty;
- error;
- success;
- disabled;
- read-only;
- permission denied;
- no results.

---

## 30. Mobile come desktop ridotto

Non limitarsi a:

- ridurre font;
- impilare tutto;
- aggiungere scroll;
- nascondere casualmente;
- trasformare tutto in accordion.

Mobile deve avere priorità e flussi specifici.

---

## 31. Contenuti inventati

Non inventare:

- statistiche;
- testimonianze;
- clienti;
- loghi;
- dati;
- nomi;
- risultati;
- casi d'uso.

Usare placeholder dichiarati o dati di esempio espliciti.

---

## 32. Cambiamenti architetturali non richiesti

Non:

- sostituire framework;
- introdurre librerie pesanti;
- riscrivere il design system;
- modificare API;
- cambiare schema dati;
- rimuovere funzionalità;
- introdurre dipendenze per singoli dettagli.

Prima riutilizzare ciò che esiste.

---

## 33. Checklist anti-pattern

Prima di terminare:

- Ho usato troppe card?
- Ho usato troppe pill?
- Ci sono gradienti non motivati?
- Le azioni principali sono nascoste?
- Ho usato modali inutili?
- Mobile è solo ristretto?
- Gli errori sono generici?
- I dati possono andare persi?
- Il colore è funzionale?
- Le animazioni servono?
- L'interfaccia sembra un template?
- Ho introdotto dipendenze non necessarie?
