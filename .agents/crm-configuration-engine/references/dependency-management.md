# Dependency Management

## Dependency graph

Ogni reference tra configurazioni deve essere tracciabile tramite ID tecnico.

Esempi:

- workflow -> field;
- validation rule -> field;
- layout -> field;
- stage -> required field;
- dashboard -> report/dimension;
- template -> field;
- pipeline -> stage;
- role -> permission set;
- dedup rule -> fields.

## Operazioni ad alto rischio

Prima di:

- delete;
- archive;
- change field type;
- change API name;
- remove stage;
- remove outcome;
- change relationship cardinality;

produrre impact analysis.

## Dependency response

La UI/API dovrebbe restituire:

- dipendenze bloccanti;
- dipendenze aggiornabili automaticamente;
- dipendenze informative;
- record interessati;
- eventuale migration plan.

## Eliminazione

Preferire archive/deprecate a delete se l'elemento è stato utilizzato da record, audit, report o workflow storici.
