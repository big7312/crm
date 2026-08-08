# F2 Configuration Data Model Foundation

F2.3 adds the shared data model foundation for the Configuration Engine.

This step does not implement custom fields, layouts, list views or CRM domain records yet. It creates the common lifecycle tables those later F2 tasks will use.

## Tables

F2.3 adds:

- `configuration_definitions`;
- `configuration_versions`;
- `configuration_runtime_snapshots`;
- `configuration_dependencies`;
- `configuration_publish_runs`.

## Model Boundaries

`configuration_definitions` stores stable configuration identity:

- tenant;
- configuration type;
- technical key;
- label;
- status.

`configuration_versions` stores version history:

- draft/published/deprecated/archived status;
- revision marker for optimistic locking readiness;
- controlled payload;
- validation result;
- publish metadata.

`configuration_runtime_snapshots` stores resolved published metadata for runtime reads:

- tenant scoped;
- source version scoped;
- cache key scoped;
- payload snapshot.

`configuration_dependencies` stores technical references between configuration objects:

- source definition/version;
- target definition/version when applicable;
- dependency type;
- impact level;
- metadata.

`configuration_publish_runs` stores publish evidence:

- status;
- blockers;
- warnings;
- informational impacts;
- result payload;
- start/completion timestamps.

## Tenant Isolation

All F2.3 tables are tenant-owned and use `tenant_id`.

Eloquent models use the existing tenant scope foundation, and foreign keys preserve tenant boundaries for relationships between definitions, versions, snapshots, dependencies and publish runs.

## Versioning

Configuration identity is separated from configuration versions.

Published versions are immutable at the model boundary. Later publish services must create or transition versions through explicit application logic instead of mutating published history.

## Runtime Contract

Runtime snapshots are generated from published versions only.

Draft versions must not affect runtime metadata.

## Out Of Scope

F2.3 does not add:

- custom field definition tables;
- custom field value storage;
- module target registry;
- layouts or list view tables;
- validation rule execution;
- admin configuration API endpoints;
- Admin Configuration UI.

Those belong to later F2 tasks.

## Tests

`ConfigurationDataModelFoundationTest` verifies:

- foundation tables exist;
- models use UUID keys;
- definitions are tenant-scoped and unique per tenant/type/key;
- identity and versions are separated;
- published versions are immutable;
- runtime snapshots are tenant-scoped and cast structured payloads;
- dependencies cannot cross tenant boundaries;
- publish runs store structured impact payloads.
