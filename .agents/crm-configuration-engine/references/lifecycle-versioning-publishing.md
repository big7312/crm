# Lifecycle, Versioning and Publishing

## Stati

Per configurazioni ad alto impatto usare almeno:

- Draft
- Published
- Deprecated
- Archived

`Validated` può essere stato persistente o risultato di validazione.

## Publish

Il publish deve:

1. verificare schema;
2. verificare semantica;
3. verificare dipendenze;
4. verificare autorizzazioni;
5. verificare compatibilità con dati esistenti;
6. produrre snapshot/runtime config;
7. aggiornare la versione attiva atomicamente;
8. invalidare cache;
9. registrare audit/evento.

## Concorrenza

Usare optimistic locking o equivalente per evitare che due amministratori pubblichino sopra modifiche concorrenti senza accorgersene.

## Rollback

Il rollback deve essere possibile quando non richiede una migrazione dati irreversibile.

Se non è sicuro, bloccare il rollback automatico e richiedere una migration strategy.

## History

Non sovrascrivere una versione pubblicata. Creare una nuova versione.
