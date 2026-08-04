# Design System

## 1. Scopo

Questo documento definisce le fondamenta del design system del prodotto.

Il design system deve garantire:

- coerenza;
- velocità di sviluppo;
- accessibilità;
- manutenibilità;
- qualità;
- scalabilità;
- riconoscibilità.

Il sistema deve essere basato su token, componenti riutilizzabili, pattern e regole.

---

## 2. Principi

Il design system deve essere:

- coerente;
- composabile;
- accessibile;
- documentato;
- estendibile;
- indipendente da singole schermate;
- compatibile con il framework esistente;
- basato su casi d'uso reali.

Non creare componenti duplicati con differenze minime.

---

## 3. Design token

### Categorie minime

- colori;
- tipografia;
- spaziatura;
- dimensioni;
- border radius;
- bordi;
- ombre;
- z-index;
- durata;
- easing;
- breakpoint;
- opacità;
- dimensioni dei controlli.

### Nomenclatura

Preferire token semantici.

Esempio:

```css
--color-bg-page
--color-bg-surface
--color-text-primary
--color-text-secondary
--color-border-default
--color-action-primary
--color-status-success
```

Evitare nomi legati direttamente al valore:

```css
--blue-500-button
--gray-card
```

I token primitivi possono esistere internamente, ma i componenti devono usare token semantici.

---

## 4. Colori

### Token di superficie

```text
color.bg.page
color.bg.surface
color.bg.surfaceElevated
color.bg.subtle
color.bg.inverse
color.bg.overlay
```

### Token di testo

```text
color.text.primary
color.text.secondary
color.text.tertiary
color.text.disabled
color.text.inverse
color.text.link
```

### Token di bordo

```text
color.border.default
color.border.subtle
color.border.strong
color.border.focus
color.border.error
```

### Token di azione

```text
color.action.primary
color.action.primaryHover
color.action.primaryActive
color.action.secondary
color.action.disabled
```

### Token semantici

```text
color.status.success
color.status.successBg
color.status.warning
color.status.warningBg
color.status.danger
color.status.dangerBg
color.status.info
color.status.infoBg
```

### Requisiti

- contrasto sufficiente;
- stati distinguibili;
- dark mode progettata;
- grafici accessibili;
- focus evidente;
- colore non unico segnale.

---

## 5. Tipografia

### Famiglie

```text
font.family.base
font.family.display
font.family.mono
```

### Pesi

```text
font.weight.regular
font.weight.medium
font.weight.semibold
font.weight.bold
```

### Scala

```text
font.size.100
font.size.200
font.size.300
font.size.400
font.size.500
font.size.600
font.size.700
font.size.800
```

Esempio:

| Token | Valore |
|---|---:|
| 100 | 11 px |
| 200 | 12 px |
| 300 | 14 px |
| 400 | 16 px |
| 500 | 18 px |
| 600 | 22 px |
| 700 | 28 px |
| 800 | 36 px |

### Line-height

```text
lineHeight.tight
lineHeight.heading
lineHeight.body
lineHeight.relaxed
```

### Stili semantici

- display;
- page title;
- section title;
- component title;
- body;
- body small;
- label;
- caption;
- code;
- numeric.

---

## 6. Spaziatura

Usare una scala coerente.

Esempio:

| Token | Valore |
|---|---:|
| space.0 | 0 |
| space.1 | 4 px |
| space.2 | 8 px |
| space.3 | 12 px |
| space.4 | 16 px |
| space.5 | 20 px |
| space.6 | 24 px |
| space.8 | 32 px |
| space.10 | 40 px |
| space.12 | 48 px |
| space.16 | 64 px |

### Regole

- evitare valori arbitrari;
- usare gap coerenti;
- distinguere spazio interno ed esterno;
- aumentare la spaziatura tra gruppi semantici;
- ridurre tra elementi correlati.

---

## 7. Layout e griglia

### Container

Definire:

- larghezza massima;
- padding mobile;
- padding tablet;
- padding desktop;
- comportamento full-width.

### Griglia

Possibile configurazione:

- 4 colonne mobile;
- 8 colonne tablet;
- 12 colonne desktop;
- gutter basato su token.

### Breakpoint indicativi

```text
breakpoint.sm: 480 px
breakpoint.md: 768 px
breakpoint.lg: 1024 px
breakpoint.xl: 1280 px
breakpoint.2xl: 1536 px
```

I breakpoint devono seguire il contenuto, non dispositivi specifici.

---

## 8. Border radius

Scala consigliata:

```text
radius.none: 0
radius.sm: 4 px
radius.md: 8 px
radius.lg: 12 px
radius.xl: 16 px
radius.full: 9999 px
```

### Regole

- controlli standard: `sm` o `md`;
- pannelli: `md` o `lg`;
- dialog: `lg`;
- pill: `full` solo quando semanticamente appropriato.

---

## 9. Bordi

```text
border.width.thin: 1 px
border.width.medium: 2 px
border.style.default: solid
```

Usare bordi per:

- separazione;
- focus;
- stato;
- contenimento.

Non usare bordi su ogni elemento.

---

## 10. Ombre

Scala limitata:

```text
shadow.none
shadow.sm
shadow.md
shadow.lg
shadow.overlay
```

Usare per:

- dropdown;
- popover;
- menu;
- dialog;
- elementi drag;
- superfici elevate.

Le superfici normali dovrebbero usare spazio o bordo.

---

## 11. Z-index

Definire livelli.

Esempio:

```text
z.base: 0
z.sticky: 100
z.dropdown: 200
z.overlay: 300
z.modal: 400
z.toast: 500
z.tooltip: 600
```

Evitare valori casuali come `99999`.

---

## 12. Movimento

### Durate

```text
duration.instant: 0 ms
duration.fast: 120 ms
duration.normal: 200 ms
duration.slow: 300 ms
```

### Easing

```text
easing.standard
easing.enter
easing.exit
easing.emphasized
```

### Regole

- rispettare reduced motion;
- evitare animazioni layout non necessarie;
- usare transizioni coerenti;
- movimento funzionale.

---

## 13. Dimensioni controlli

Definire almeno:

```text
control.height.sm: 32 px
control.height.md: 40 px
control.height.lg: 48 px
```

Touch target minimo consigliato: `44 × 44 px`.

I componenti equivalenti devono avere altezze coerenti.

---

## 14. Focus

Il focus deve essere:

- visibile;
- coerente;
- ad alto contrasto;
- non coperto da outline reset;
- distinto da hover e active.

Token suggeriti:

```text
focus.color
focus.width
focus.offset
focus.radius
```

---

## 15. Button

### Varianti

- primary;
- secondary;
- tertiary;
- danger;
- link;
- icon;
- split button, solo se necessario.

### Dimensioni

- small;
- medium;
- large.

### Stati

- default;
- hover;
- active;
- focus;
- disabled;
- loading.

### Regole

- un'azione primaria per area;
- testo specifico;
- non usare pulsanti per navigazione se un link è più corretto;
- icon button con accessible name;
- loading senza cambiare larghezza.

---

## 16. Input

### Componenti

- text input;
- textarea;
- number input;
- select;
- autocomplete;
- date picker;
- checkbox;
- radio;
- toggle;
- segmented control;
- file upload.

### Stati

- default;
- hover;
- focus;
- filled;
- error;
- warning;
- success;
- disabled;
- read-only.

### Struttura

- label;
- campo;
- helper text;
- errore;
- eventuale contatore;
- stato obbligatorio.

Il placeholder non sostituisce la label.

---

## 17. Form layout

Definire componenti per:

- field;
- field group;
- form section;
- form actions;
- inline form;
- sticky footer;
- validation summary.

### Regole

- errori vicino al campo;
- riepilogo per errori multipli;
- ordine logico;
- supporto tastiera;
- gestione modifiche non salvate.

---

## 18. Table

### Componenti

- table;
- header;
- row;
- cell;
- sortable header;
- selectable row;
- pagination;
- bulk action bar;
- empty state;
- loading state;
- column manager.

### Densità

- compact;
- standard;
- comfortable.

### Regole

- numeri a destra;
- testo a sinistra;
- azioni coerenti;
- header sticky;
- overflow gestito;
- mobile alternativo.

---

## 19. Navigation

Componenti:

- app shell;
- sidebar;
- top bar;
- breadcrumb;
- tabs;
- mobile navigation;
- command palette;
- contextual navigation.

### Stati

- active;
- hover;
- focus;
- disabled;
- expanded;
- collapsed.

---

## 20. Feedback

Componenti:

- toast;
- banner;
- inline alert;
- progress;
- skeleton;
- spinner;
- empty state;
- error state;
- success state.

### Regole

- messaggi specifici;
- priorità coerente;
- timeout adeguato;
- errori importanti persistenti;
- toast non unico canale per informazioni critiche.

---

## 21. Overlay

Componenti:

- dialog;
- drawer;
- popover;
- tooltip;
- dropdown;
- context menu;
- bottom sheet.

### Requisiti

- focus trap;
- escape;
- ritorno del focus;
- scroll lock;
- label accessibile;
- gestione mobile;
- niente overlay annidati quando evitabile.

---

## 22. Badge e status

Varianti:

- neutral;
- info;
- success;
- warning;
- danger;
- in-progress;
- paused;
- completed.

Ogni stato deve avere:

- testo;
- colore;
- eventuale icona;
- contrasto;
- semantica coerente.

---

## 23. Icone

Definire:

- famiglia;
- dimensioni;
- spessore;
- allineamento;
- uso filled/outline;
- colore;
- comportamento nei pulsanti.

Non mescolare librerie senza necessità.

---

## 24. Component API

Ogni componente dovrebbe avere:

- nome coerente;
- props tipizzate;
- varianti limitate;
- stati controllati;
- supporto accessibilità;
- composizione;
- documentazione;
- test.

Evitare props che duplicano CSS arbitrario.

---

## 25. Temi

Prevedere:

- light;
- dark;
- high contrast, se richiesto;
- brand variations, se esistono.

Il tema deve cambiare tramite token, non tramite override sparsi.

---

## 26. Documentazione componenti

Ogni componente deve documentare:

- scopo;
- quando usarlo;
- quando non usarlo;
- varianti;
- stati;
- accessibilità;
- responsive;
- esempi;
- contenuto;
- dipendenze;
- test.

---

## 27. Governance

Definire:

- owner del design system;
- processo di proposta;
- review;
- deprecazione;
- versionamento;
- changelog;
- criteri di accettazione;
- migrazione.

### Regola

Non aggiungere una variante per risolvere un solo caso isolato senza verificare se il problema è di composizione.

---

## 28. Testing

Minimo richiesto:

- unit test;
- interaction test;
- visual regression;
- accessibility test;
- responsive test;
- keyboard test;
- cross-browser test per componenti critici.

---

## 29. Checklist componente

Prima di introdurre un nuovo componente:

- Esiste già?
- Può essere composto?
- Ha una responsabilità chiara?
- Le varianti sono necessarie?
- È accessibile?
- Funziona da tastiera?
- Funziona su mobile?
- Usa token?
- Ha tutti gli stati?
- È documentato?
- È testato?
- Mantiene coerenza visuale?
