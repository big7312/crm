# F2 Field Type Compatibility and Migration Planning

F2.7 introduces the custom field type compatibility planner.

The planner classifies field type changes before they can become publishable configuration changes.

It does not execute data migrations and does not enable direct mutation of a custom field technical type.

## Scope

Implemented:

- field type change classification constants;
- compatibility matrix;
- structured change plan payload;
- planner for tenant-scoped `CustomFieldDefinition` metadata;
- tests for safe, risky, migration-required, destructive and unsupported transitions.

Out of scope:

- runtime custom field value storage;
- affected record counting;
- background migration jobs;
- publish-time migration execution;
- UI impact presentation;
- rollback execution.

## Classifications

Supported classifications:

- `no_change`;
- `non_breaking`;
- `potentially_breaking`;
- `data_migration_required`;
- `destructive`;
- `forbidden_direct_change`.

Each plan returns:

- source and target type;
- direct-apply eligibility;
- impact analysis requirement;
- data migration requirement;
- destructive flag;
- blockers;
- warnings;
- pre-checks;
- migration requirements;
- rollback requirements.

## Direct Updates Remain Blocked

`CustomFieldDefinition` still blocks direct updates to `field_type`.

Future publish services must use the planner result and must not mutate high-impact metadata directly from a request payload.

## Initial Matrix Policy

Examples of non-breaking widening:

- `integer -> decimal`;
- `integer -> currency`;
- `date -> datetime`;
- `text -> long_text`;
- `email -> text`.

Examples requiring impact analysis:

- `picklist -> text`;
- `multi_select -> long_text`;
- `boolean -> text`;
- `date -> text`.

Examples requiring data migration:

- `text -> integer`;
- `text -> decimal`;
- `text -> date`;
- `decimal -> integer`;
- `datetime -> date`.

Examples treated as destructive:

- `multi_select -> picklist`;
- `long_text -> boolean`;
- `text -> boolean`;
- `picklist -> boolean`.

Unsupported direct changes return `forbidden_direct_change`.

## Future Runtime Requirements

Once runtime field values exist, publish-time impact analysis must add:

- affected record count;
- value compatibility sample or full scan result;
- migration mapping;
- tenant-aware background job plan when needed;
- retry/failure handling;
- audit entry;
- Business Event Ledger fact;
- rollback or forward-fix strategy.

## Verification

Automated coverage verifies:

- no-op planning;
- safe widening;
- potentially breaking changes;
- migration-required changes;
- destructive changes;
- forbidden changes;
- unknown type rejection;
- serializable plan payloads;
- tenant-scoped field planning;
- direct model mutation remains blocked.
