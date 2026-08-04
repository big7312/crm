# Sync Engine

## Sync modes

Support conceptual modes:

- webhook-driven
- scheduled polling
- manual sync
- bulk import
- outbound event-driven
- full reconciliation

## Incremental sync

Prefer cursors, timestamps or provider change tokens.

Store cursor per:

- tenant
- connection
- object/sync flow

## Direction

Inbound and outbound are separate flows.

Do not implement "bidirectional" as an uncontrolled loop.

## Outbound flow

Recommended:

Business Event
-> Integration Rule
-> Sync Job
-> Mapping
-> Adapter
-> Provider
-> External Record Link update

## Inbound flow

Provider Event/API
-> Adapter normalization
-> Idempotency check
-> Mapping
-> Domain/Application Service
-> External Record Link
-> Business Event/Audit

## Bulk sync

Use pagination.

Do not load an entire remote dataset into memory.

## Deletion

Deletion policies must be explicit:

- ignore
- archive local
- delete local where legally/business appropriate
- create reconciliation issue

Never mirror external delete blindly.
