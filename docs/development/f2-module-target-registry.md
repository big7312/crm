# F2 Module Target Registry

F2.5 introduces tenant-scoped configurable module target descriptors.

The registry exists so configuration metadata can target stable module keys before the operational CRM domains exist.

It does not implement Lead, Contact, Account or custom module runtime behavior.

## Scope

Implemented foundation:

- `configurable_modules` tenant-scoped table;
- `ConfigurableModule` model with tenant scoping;
- system-defined descriptors for future F3 core targets:
  - `account`;
  - `contact`;
  - `lead`;
- stable technical keys separate from tenant-visible labels;
- protected system-defined boundaries;
- tenant-specific label and description customization;
- tenant isolation tests.

Out of scope:

- operational CRM records;
- custom field values;
- real Account, Contact or Lead tables;
- custom module runtime;
- record-level UI;
- GraphQL metadata reads.

## Registry Semantics

Each module target descriptor has:

- `key`: stable API name used by configuration metadata;
- `singular_label` and `plural_label`: tenant-visible labels;
- `is_core`: marks platform-owned core module targets;
- `is_system_defined`: marks targets whose technical boundaries cannot be changed by tenant configuration;
- `is_operational`: false until the owning domain phase implements the runtime module;
- support flags for custom fields, layouts, list views and search;
- policy hints for ownership, audit and soft delete.

F2 descriptors are metadata targets only.

## Protected Boundaries

For system-defined targets, tenant configuration may update:

- labels;
- description;
- searchable flag;
- status.

Tenant configuration cannot update:

- technical key;
- core/system-defined flags;
- operational status;
- supported configuration capabilities;
- primary display field key;
- ownership/audit/soft-delete policies;
- source phase.

This prevents a tenant from redefining core platform semantics while still allowing localized or tenant-specific naming.

## Tenant Isolation

All module descriptors are scoped by `tenant_id`.

The synchronizer temporarily restores tenant context for the target tenant and restores the previous context afterwards.

The database enforces unique module keys per tenant with `tenant_id + key`.

## Relationship to Future Phases

F2.6 can safely attach custom field metadata to these module targets.

F3 is expected to make selected core descriptors operational when the corresponding domain tables and services are implemented by the owning domain skills.

F2 must continue to avoid universal CRM record tables.

## Verification

Automated coverage:

- registry contains only the intended F3 core target descriptors;
- synchronizer creates non-operational system-defined targets;
- synchronizer restores previous tenant context;
- tenant-scoped queries do not leak labels across tenants;
- labels can change without changing technical keys;
- protected boundaries cannot be changed;
- duplicate module keys are rejected per tenant.
