# Migrations and Safe Changes

## Classificazione delle modifiche

Classificare le modifiche come:

- non-breaking;
- potentially breaking;
- data migration required;
- destructive;
- forbidden direct change.

## Esempi

Non-breaking:
- label change;
- aggiunta field nullable;
- nuova view.

Potentially breaking:
- nuovo required field;
- modifica default;
- stage ordering con workflow collegati.

Migration required:
- field type conversion;
- split/merge picklist values;
- relazione modificata.

Destructive:
- remove field con dati;
- remove stage usato;
- delete outcome storico.

## Strategia

Per una modifica con dati esistenti definire:

1. pre-check;
2. affected record count;
3. migration mapping;
4. background job se necessario;
5. failure handling;
6. audit;
7. rollback o forward-fix.

## Rename

Distinguere sempre:

- rename label: semplice;
- rename API name: operazione eccezionale e ad alto impatto.
