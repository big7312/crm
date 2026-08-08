# F2 Dependency Graph and Impact Analysis

F2.9 introduces the first dependency graph and impact analysis foundation for configuration metadata.

The graph records references between configuration objects using technical IDs and tenant-scoped metadata.

## Scope

Implemented:

- expression dependency extraction from safe AST payloads;
- dependency persistence in `configuration_dependencies`;
- dependency refresh for updated source configuration;
- impact analysis grouped as:
  - blockers;
  - warnings;
  - informational impacts;
- field archive impact analysis;
- field type change impact analysis with compatibility/migration plan;
- structured payload for future admin configuration UI.

Out of scope:

- full publish workflow;
- runtime record affected counts;
- automatic migration execution;
- admin REST API endpoints;
- frontend impact analysis screen;
- layout/list view persisted metadata models.

## Dependency Extraction

Expression dependencies are extracted from condition nodes:

```json
{
  "type": "condition",
  "field": "priority_score",
  "operator": "greater_than",
  "value": 50
}
```

The extractor stores dependencies from a source `ConfigurationDefinition` to referenced custom field metadata.

Stored metadata includes:

- module key;
- field ID;
- field API name;
- field label.

Technical IDs remain the durable link. Labels are contextual display metadata only.

## Impact Levels

Supported impact levels:

- `blocker`;
- `warning`;
- `informational`.

The future UI should present blockers as publish-stopping items, warnings as review-required items, and informational impacts as context.

## Field Archive Impact

Archiving a custom field is blocked when blocking dependencies reference it.

If no dependencies exist, impact analysis returns an informational payload.

Delete remains discouraged; archive/deprecate is preferred for metadata with historical meaning.

## Field Type Change Impact

Field type impact combines:

- dependency analysis;
- F2.7 compatibility/migration plan.

Unsafe or migration-required type changes produce blockers until a future publish service supplies explicit migration details.

## Tenant Isolation

Dependency queries use the standard tenant-scoped model behavior.

The extractor resolves fields within the current tenant and module target.

Cross-tenant metadata references remain blocked by database constraints introduced in F2.3 and F2.6.

## Future Extensions

Later F2 tasks should extend this foundation with:

- layout field references;
- list view column/filter references;
- validation rule references;
- publish-run impact snapshots;
- affected record counts when runtime value storage exists;
- API resources for impact analysis;
- audit and Business Event Ledger facts for impact decisions.

## Verification

Automated coverage verifies:

- unique field key extraction;
- dependency persistence with technical IDs;
- dependency refresh;
- archive blockers;
- clean informational impact payloads;
- type-change migration plan payload;
- tenant isolation;
- UI-ready grouping into blockers, warnings and informational impacts.
