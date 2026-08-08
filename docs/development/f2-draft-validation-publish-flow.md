# F2 Draft, Validation and Publish Flow

F2.10 introduces the first configuration lifecycle application service.

The flow keeps draft edits separate from published metadata and blocks unsafe publish attempts.

## Scope

Implemented:

- draft creation;
- draft update with optimistic revision checks;
- structured validation result persistence;
- expression payload validation for validation rules and list views;
- impact analysis before publish;
- blocked publish run recording;
- successful publish run recording;
- deprecation of previously published versions;
- dependency synchronization after publish;
- published version immutability outside the lifecycle service.

Out of scope:

- runtime metadata snapshot generation;
- cache invalidation;
- admin REST API;
- permission middleware integration;
- audit and Business Event Ledger facts;
- rollback execution;
- background data migration execution.

## Lifecycle

Supported statuses:

- `draft`;
- `published`;
- `deprecated`;
- `archived`.

Published versions remain immutable. The lifecycle service may deprecate an old published version when a new version is published, but it does not mutate the historical payload.

## Optimistic Locking

Draft updates and publish calls require an expected revision.

If the caller sends an old revision, the service throws a stale draft exception and does not change the draft.

## Validation

Validation checks:

- registered configuration type;
- non-empty payload;
- expression payload shape for validation rules and list views;
- expression field references and operator compatibility.

The validation result is stored on the draft version as structured metadata.

## Impact Analysis

Before publish, the service runs F2.9 impact analysis for high-impact operations such as:

- `field_archive`;
- `field_type_change`.

Blockers keep the version in draft state and produce a blocked publish run.

## Publish

Successful publish:

- validates the draft;
- runs impact analysis;
- deprecates previous published versions for the same definition;
- marks the draft as published;
- records a succeeded publish run;
- synchronizes expression field dependencies.

Runtime snapshots are intentionally deferred to F2.11.

## Tenant Isolation

The service uses tenant-scoped models and inherits tenant context requirements from the foundation.

The caller must establish tenant context before invoking lifecycle operations.

## Verification

Automated coverage verifies:

- draft version/revision assignment;
- stale revision rejection;
- structured validation result persistence;
- invalid draft publish blocking;
- impact blocker publish blocking;
- previous published version deprecation;
- dependency sync after publish;
- published version immutability;
- tenant-scoped lifecycle queries.

F2.16 extends this lifecycle with audit entries and Business Event Ledger facts for draft create/update/validate, blocked publish and successful publish.
