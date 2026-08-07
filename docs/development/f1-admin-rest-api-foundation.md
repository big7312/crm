# F1 Admin REST API Foundation

F1.6 adds the first tenant-admin REST API surface.

This is a backend foundation step. It does not implement the full admin CRUD workflows, invitation lifecycle or frontend Admin workspace.

## Route Group

All F1.6 routes live under:

```text
/api/v1/admin
```

All routes use:

- `auth:sanctum`;
- `tenant.context`;
- `tenant.member`;
- endpoint-specific `can:*` authorization;
- structured API errors;
- request and correlation headers from the F0 API foundation.

## Endpoints

```text
GET /api/v1/admin/tenant
GET /api/v1/admin/users
GET /api/v1/admin/teams
GET /api/v1/admin/roles
GET /api/v1/admin/permission-sets
GET /api/v1/admin/invitations
```

List endpoints accept:

```text
per_page
```

with `1 <= per_page <= 100`.

## Permissions

Endpoint access is controlled server-side:

| Endpoint | Ability |
|---|---|
| `GET /api/v1/admin/tenant` | `admin.tenant.view` |
| `GET /api/v1/admin/users` | `admin.users.view` |
| `GET /api/v1/admin/teams` | `admin.teams.view` |
| `GET /api/v1/admin/roles` | `admin.roles.view` |
| `GET /api/v1/admin/permission-sets` | `admin.permission_sets.view` |
| `GET /api/v1/admin/invitations` | `admin.invitations.view` |

These abilities are resolved through `EffectivePermissionResolver`.

## Application Boundary

Controllers are intentionally thin.

They call `OrganizationAdminReadService`, which returns controlled response arrays. Persistence models are not exposed directly as public API contracts.

## Tenant Isolation

The API reads only records for the active tenant context.

Important rules:

- client-provided tenant IDs remain selection hints only;
- inactive tenant membership cannot access admin routes;
- membership alone does not grant admin permissions;
- permissions assigned in one tenant do not grant admin access in another tenant.

## Current Scope

F1.6 originally exposed read endpoints only. F1.7 extends invitations with create and cancel endpoints.

Mutations are intentionally deferred:

- Admin workspace belongs to F1.8;
- Users UI belongs to F1.9;
- Teams UI and behavior belongs to F1.10;
- Roles and Permission Sets UI/behavior belongs to F1.11;
- audit/events for organization changes belong to F1.12.

## Tests

`AdminRestApiFoundationTest` verifies:

- authentication is required;
- server-side permission is required;
- user listing is tenant-scoped;
- validation errors use the structured API error contract;
- tenant summary returns the current tenant only;
- foundation list endpoints are available and permission-gated.
