# Authorization Foundation

F0.6 defines the server-side authorization skeleton without implementing the full F1 RBAC model.

## Scope

- Canonical system abilities in `App\Support\Auth\SystemAbility`.
- Tenant membership enforcement middleware.
- Gate definitions for current tenant access.
- A tenant-aware policy base class for future tenant-scoped models.
- Tests for tenant membership and untrusted client-supplied tenant identifiers.

## Current Abilities

| Ability | Meaning |
|---|---|
| `tenant.access` | The authenticated user can access the resolved tenant context. |
| `auth.me.view` | The authenticated user can view their own authenticated session payload in the current tenant context. |

## Tenant Authorization Rule

The client may send `X-Tenant-ID` only as a tenant selection preference.

The backend must verify that:

- the user is authenticated;
- the tenant exists in the authenticated user's tenant memberships;
- the tenant context is set server-side;
- protected routes pass through tenant membership middleware.

The client-provided tenant identifier is never treated as authority.

## Out of Scope

- Role management.
- Permission tables.
- Permission set configuration.
- Teams and hierarchy.
- Field-level permissions.
- User management UI.

These belong to F1 and later configuration phases.
