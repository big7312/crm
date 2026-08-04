# Business Event Ledger Foundation

F0.8 adds the durable Business Event Ledger foundation.

The ledger records meaningful tenant-scoped business facts for future reporting, workflow triggers and cross-domain handoff.

It is not full Event Sourcing. Operational tables remain authoritative for current state.

## Table

The `business_event_ledger` table stores:

- `event_id`
- `tenant_id`
- `event_type`
- `entity_type`
- `entity_id`
- `occurred_at`
- `actor_id`
- `correlation_id`
- `causation_id`
- `metadata`
- `dispatched_at`

## Rules

- Every event is tenant-scoped.
- Event reads require tenant context.
- Event names must be registered in `.agents/governance/business-events-registry.md` when they represent real CRM business facts.
- Domains own their business event vocabulary.
- Application services record events after enforcing domain invariants and authorization.
- Controllers and frontend components must not contain event semantics.
- `metadata` may hold a controlled snapshot, but must not replace explicit domain tables.
- Sensitive data must not be stored in event metadata.

## Dispatch

The recorder persists the event first, dispatches a Laravel application event, then marks `dispatched_at`.

Future queue-backed dispatch may be added when F0.10 introduces queue foundations.

## Idempotency

`event_id` is the idempotency key for a recorded event.

Retrying the same `event_id` must not overwrite the originally recorded fact.

## Out Of Scope

- CRM domain events.
- Workflow triggers.
- Projection builders.
- Outbox workers.
- Cross-service integration publishing.
- Full Event Sourcing.
