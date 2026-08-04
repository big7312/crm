# Workflow Configuration

## Componenti

Un workflow configurabile deve avere:

- trigger;
- filters/conditions;
- actions;
- ordering/priority;
- active version;
- execution policy;
- error policy;
- audit/logging.

## Trigger supportabili

Esempi:

- record created;
- record updated;
- field changed;
- stage changed;
- scheduled time;
- SLA threshold;
- business event;
- inbound webhook/event.

## Actions

Azioni dichiarative tipiche:

- update field;
- assign owner/team;
- create task/activity;
- create related record;
- send notification;
- invoke integration/webhook;
- start approval;
- schedule callback;
- emit business event.

## Guardrail

- recursion detection;
- execution depth limit;
- idempotency where possible;
- rate limits;
- retry policy per side effect;
- dead-letter/error visibility;
- loop prevention.

## Draft testing

Prima del publish prevedere simulazione con record sample o dry-run quando possibile.
