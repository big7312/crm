# Custom Modules and Fields

## Custom modules

Un custom module deve avere:

- id tecnico;
- api name;
- label singolare/plurale;
- primary display field;
- ownership policy;
- audit policy;
- soft delete policy;
- searchable flag;
- available relationships;
- permissions.

Non usare custom modules per duplicare moduli core solo per rinominarli.

## Custom fields

Supportare tipi espliciti, ad esempio:

- text;
- long text;
- integer;
- decimal;
- currency;
- percentage;
- boolean;
- date;
- datetime;
- email;
- phone;
- URL;
- picklist;
- multi-select;
- lookup;
- user lookup;
- formula/calculated field se supportato in modo sicuro.

## Proprietà field

Distinguere:

- data type;
- label;
- api name;
- nullable;
- default;
- unique/dedup usage;
- searchable;
- filterable;
- sortable;
- index strategy;
- validation;
- visibility;
- editability;
- sensitivity classification.

## Cambio tipo

Un cambio field type deve avere compatibility matrix.

Esempio:

```text
integer -> decimal : generalmente sicuro
text -> integer : richiede validazione/migrazione
picklist -> text : possibile ma impatta regole
lookup -> text : non consentito come modifica distruttiva diretta
```

## Storage

Non imporre una singola strategia per tutti i custom field.
Valutare un modello ibrido in base a volume, query e indicizzazione.

Evitare EAV puro per tutto il CRM.
