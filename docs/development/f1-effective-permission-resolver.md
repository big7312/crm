# F1 Effective Permission Resolver

F1.5 adds the backend resolver for tenant admin permissions.

The resolver is server-side and default-deny. The frontend may later explain or hide actions, but it is not the enforcement layer.

## Resolution Rule

Effective permission is granted only when all conditions are true:

```text
known platform permission
AND tenant-assignable permission
AND active tenant context
AND active tenant membership
AND active role assignment in the same tenant
AND active permission set assigned to that role in the same tenant
AND permission set contains the requested permission
```

Internal platform abilities such as `tenant.access` and `auth.me.view` remain separate Gate definitions and are not tenant-assignable.

## Runtime Component

`App\Support\Auth\EffectivePermissionResolver` resolves permissions for:

- the current tenant context;
- the authenticated user;
- one requested ability key.

The resolver memoizes results per request using:

```text
tenant_id | user_id | ability
```

This is intentionally cache-ready without requiring Redis in F1. Future cache invalidation can be added when role and permission assignment services exist.

## Gate Integration

F1.5 registers Laravel Gate definitions for tenant-assignable permissions from `PermissionCatalog`.

This means application code can use:

```php
Gate::allows(SystemAbility::VIEW_USERS)
```

or route middleware:

```text
can:admin.users.view
```

F1.5 does not yet add admin routes. That belongs to F1.6.

## Tenant Isolation

The resolver joins through tenant-scoped assignment tables and verifies:

- `tenant_user_roles.tenant_id`;
- active `tenant_user`;
- active `roles`;
- active `permission_sets`;
- matching tenant IDs between role and permission set assignments.

Permissions assigned in one tenant do not grant access in another tenant.

## Out of Scope

F1.5 does not implement:

- admin REST endpoints;
- role or permission set CRUD services;
- UI;
- audit/events for assignment changes;
- record ownership scopes;
- field-level permissions;
- hierarchy/team visibility conditions.

These are later F1 or future phase concerns.

## Tests

`EffectivePermissionResolverTest` verifies:

- membership alone does not grant admin permissions;
- role and permission set assignment grants permission;
- revoked permission denies access;
- permissions do not leak across tenants;
- suspended membership denies assigned permissions;
- unknown/internal permissions are denied by the resolver.
