# F2 Admin Configuration REST API

F2.12 introduces the first admin REST API for tenant configuration.

The API delegates to application services and does not expose persistence models directly as public contracts.

## Scope

Implemented endpoints:

- `GET /api/v1/admin/configuration/summary`;
- `GET /api/v1/admin/configuration/modules`;
- `GET /api/v1/admin/configuration/fields`;
- `GET /api/v1/admin/configuration/layouts`;
- `GET /api/v1/admin/configuration/list-views`;
- `GET /api/v1/admin/configuration/field-types`;
- `POST /api/v1/admin/configuration/fields/drafts`;
- `GET /api/v1/admin/configuration/publish-runs`;
- `POST /api/v1/admin/configuration/drafts`;
- `PATCH /api/v1/admin/configuration/drafts/{versionId}`;
- `POST /api/v1/admin/configuration/drafts/{versionId}/validate`;
- `POST /api/v1/admin/configuration/drafts/{versionId}/impact`;
- `POST /api/v1/admin/configuration/drafts/{versionId}/publish`.

Out of scope:

- full custom fields builder UI;
- layout/list view typed metadata endpoints;
- rollback endpoint;
- audit/event emission for configuration changes;
- bulk configuration package import/export;
- GraphQL configuration API.

## Middleware and Permissions

All endpoints use:

- `auth:sanctum`;
- tenant context;
- active tenant membership.

Endpoint permissions:

- read summary/modules/fields: `admin.configuration.view`;
- read layouts/list views: `admin.configuration.view`;
- read publish runs: `admin.configuration.history.view`;
- create custom field drafts: `admin.configuration.drafts.edit`;
- create/update drafts: `admin.configuration.drafts.edit`;
- validate draft: `admin.configuration.validate`;
- analyze impact: `admin.configuration.impact.analyze`;
- publish draft: `admin.configuration.publish`.

Security is enforced server-side. UI state is never the authority.

## Draft Contract

Create draft:

```http
POST /api/v1/admin/configuration/drafts
```

Required body:

```json
{
  "definition_id": "uuid",
  "payload": {},
  "change_summary": "optional"
}
```

Update draft:

```http
PATCH /api/v1/admin/configuration/drafts/{versionId}
```

Required body:

```json
{
  "expected_revision": 1,
  "payload": {}
}
```

Draft updates and publish calls use optimistic revision checks.

## Validation, Impact and Publish

Validation returns structured blockers, warnings and informational entries.

Impact analysis returns:

- blockers;
- warnings;
- informational impacts.

Publish returns:

- `200` when publish succeeds;
- `409` when publish is blocked by validation or impact analysis;
- `409` with `CONFIGURATION_CONFLICT` when the draft revision is stale.

## Tenant Isolation

All reads and writes use tenant-scoped models.

The API never accepts `tenant_id` in payloads as authority. Tenant context is resolved by the platform middleware.

## Verification

Automated coverage verifies:

- authentication required;
- server-side permissions required;
- tenant-scoped modules and fields;
- request validation errors;
- draft create/update/validate/impact/publish flow;
- stale revision conflict response;
- blocked publish response;
- publish run read response.
