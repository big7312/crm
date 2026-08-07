# Authorization Foundation

F0.6 defines the server-side authorization skeleton without implementing the full F1 RBAC model.

## Scope

- Canonical system abilities in `App\Support\Auth\SystemAbility`.
- Tenant membership enforcement middleware.
- Gate definitions for current tenant access.
- A tenant-aware policy base class for future tenant-scoped models.
- Tests for tenant membership and untrusted client-supplied tenant identifiers.

## Current Ability Foundation

| Ability | Meaning |
|---|---|
| `tenant.access` | The authenticated user can access the resolved tenant context. |
| `auth.me.view` | The authenticated user can view their own authenticated session payload in the current tenant context. |

F1.4 adds the platform-owned admin permission vocabulary in [F1 Permission Vocabulary](f1-permission-vocabulary.md).

Internal platform abilities such as `tenant.access` and `auth.me.view` are protected and not tenant-assignable.

F1.5 adds [F1 Effective Permission Resolver](f1-effective-permission-resolver.md) for tenant-assignable admin permissions.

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
- Permission set assignment behavior.
- Teams and hierarchy.
- Field-level permissions.
- User management UI.

These belong to F1 and later configuration phases.
