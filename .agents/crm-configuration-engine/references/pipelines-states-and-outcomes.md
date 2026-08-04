# Pipelines, States and Outcomes

## Distinzioni obbligatorie

- Pipeline = percorso commerciale/processuale ordinato.
- Stage = posizione nella pipeline.
- State machine / Blueprint = transizioni consentite.
- Outcome = risultato di un'attività/processo.
- Reason = motivazione collegata a uno stato/esito.
- Workflow = automazione reagente a eventi/condizioni.

Non fonderli in un solo concetto.

## Pipeline definition

Una pipeline deve poter definire:

- modulo target;
- business context opzionale;
- stage ordinati;
- stage iniziale;
- stage terminali;
- probability default;
- required fields;
- allowed transitions se gestite dal blueprint;
- active/deprecated.

## Required fields per stage

La configurazione deve essere server-enforced.

Non rendere obbligatorio globalmente un campo solo perché è richiesto in una fase.

## Outcome configuration

Outcome come call outcomes, appointment outcomes e loss reasons devono usare ID stabili.

Le label possono cambiare; lo storico deve continuare a riferirsi all'ID originario.
