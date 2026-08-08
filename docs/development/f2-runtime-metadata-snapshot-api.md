# F2 Runtime Metadata Snapshot and API

F2.11 introduces published runtime metadata snapshots.

Future runtime modules must read these snapshots instead of interpreting draft configuration directly.

## Scope

Implemented:

- runtime metadata snapshot generation at publish time;
- tenant-scoped, module-scoped snapshot payloads;
- version-aware cache keys;
- read-through cache for snapshot responses;
- runtime metadata service;
- authenticated REST endpoint:
  - `GET /api/v1/runtime/metadata/{module}`;
- tests for draft isolation, tenant isolation and API behavior.

Out of scope:

- GraphQL runtime metadata API;
- field-level permission filtering;
- cache invalidation beyond versioned snapshot keys;
- operational CRM record runtime;
- layout/list-view typed metadata models;
- admin configuration REST API.

## Snapshot Contract

Each generated snapshot includes:

- module descriptor;
- snapshot version;
- cache key;
- published configuration versions for the module;
- resolved custom field metadata when linked to a published custom field definition.

Snapshot cache keys include:

- tenant ID;
- module key;
- snapshot version.

Example key shape:

```text
configuration:runtime:tenant:{tenant_id}:module:{module_key}:snapshot:{version}
```

## Publish Integration

F2.10 publish now generates a runtime snapshot after:

- draft validation;
- impact analysis;
- previous published version deprecation;
- dependency synchronization.

The publish run result records:

- `runtime_snapshot_id`;
- `runtime_snapshot_version`.

## Runtime API

Endpoint:

```text
GET /api/v1/runtime/metadata/{module}
```

Middleware:

- `auth:sanctum`;
- tenant context;
- active tenant membership;
- tenant access gate.

Response shape:

```json
{
  "data": {
    "snapshot": {
      "id": "uuid",
      "version": 1,
      "cache_key": "...",
      "generated_at": "...",
      "source_version_id": "uuid"
    },
    "metadata": {
      "module": {},
      "snapshot_version": 1,
      "cache_key": "...",
      "configuration_versions": [],
      "custom_fields": []
    }
  }
}
```

If no published snapshot exists for the current tenant/module, the API returns `404`.

## Draft Isolation

Draft versions are never included in runtime metadata.

Publishing a new version creates a new snapshot version; runtime reads the latest snapshot for the current tenant and module.

## Verification

Automated coverage verifies:

- publish generates a runtime snapshot;
- runtime metadata uses published snapshots, not draft payloads;
- snapshot versions increment per module;
- cache keys include tenant/module/version;
- metadata is tenant-scoped;
- runtime API requires authentication;
- runtime API returns only the current tenant snapshot;
- another tenant does not receive metadata from a tenant that has published configuration.
