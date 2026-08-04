# Forbidden Patterns

Non utilizzare:

- una tabella universale per tutte le configurazioni senza tipi o contratti;
- EAV puro per tutti i dati CRM;
- label come chiavi tecniche;
- raw SQL configurabile dal tenant;
- eval o codice arbitrario nelle regole;
- workflow salvati come script libero;
- delete diretto di metadata utilizzati storicamente;
- modifica in-place di una versione pubblicata ad alto impatto;
- publish senza validation;
- cambio tipo field senza compatibility check;
- required field imposto solo lato UI;
- permessi configurabili solo lato frontend;
- cache metadata senza tenant scope;
- dependency reference tramite nome visuale;
- workflow che possono ricorrere senza guardrail;
- configurazioni del tenant che possono modificare policy di piattaforma protette;
- custom module usato per duplicare arbitrariamente un core module;
- dashboard tenant con SQL arbitrario;
- impostazioni critiche rappresentate come stringhe non tipizzate;
- configurazioni non auditabili;
- import di configurazioni senza validation e conflict detection.
