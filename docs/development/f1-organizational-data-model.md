# F1 Organizational Data Model

F1.2 adds the explicit relational foundation for tenant organizational security.

This model supports teams, roles, permissions, permission sets and invitations without implementing CRM business domains.

## Tables

F1.2 adds:

```text
teams
permissions
permission_sets
permission_set_permissions
roles
role_permission_set
team_user
tenant_user_roles
invitations
```

Existing F0 tables remain:

```text
tenants
users
tenant_user
```

F1.3 extends `tenant_user` with membership lifecycle fields. See [F1 Tenant Membership Model](f1-tenant-membership-model.md).

## Tenant Scope

Tenant-owned tables:

- `teams`
- `permission_sets`
- `roles`
- `team_user`
- `tenant_user_roles`
- `invitations`

Global platform vocabulary:

- `permissions`

`permissions` is global because permission keys represent protected platform capabilities. Tenant admins may assign allowed permissions through permission sets in later F1 tasks, but they must not redefine platform authorization semantics.

## Identifier Policy

All F1 organizational entities use UUID primary keys:

- `teams.id`
- `permissions.id`
- `permission_sets.id`
- `roles.id`
- `invitations.id`

Technical keys such as `roles.key`, `teams.key`, `permission_sets.key` and `permissions.key` are stable identifiers. Labels such as `name` are presentation metadata.

## Tenant Isolation Constraints

Tenant-owned technical keys are unique per tenant:

```text
teams: tenant_id + key
permission_sets: tenant_id + key
roles: tenant_id + key
```

Assignment tables include `tenant_id` so database constraints can reject cross-tenant associations:

- `role_permission_set` requires role and permission set to belong to the same tenant.
- `team_user` requires the user to be a member of the same tenant through `tenant_user`.
- `tenant_user_roles` requires the role and user membership to belong to the same tenant.

This does not replace application authorization. It gives the database a second line of defense against accidental tenant leaks.

## Lifecycle Fields

F1.2 introduces status fields as structural readiness:

- `teams.status`
- `permission_sets.status`
- `roles.status`
- `team_user.status`
- `invitations.status`

F1.3 and later tasks will define membership and invitation behavior. F1.2 only creates the data foundation.

Soft deletes are enabled for:

- `teams`
- `permission_sets`
- `roles`
- `invitations`

This preserves auditability for administrative records.

`teams.parent_team_id` is present as hierarchy readiness. F1.2 indexes it with `tenant_id`, but does not yet enforce or implement hierarchy behavior. Tenant-safe hierarchy validation belongs to the later team hierarchy implementation.

## Model Layer

F1.2 adds Eloquent models:

- `Team`
- `Permission`
- `PermissionSet`
- `Role`
- `Invitation`

Tenant-owned models use the `BelongsToTenant` trait so reads and creates require the active tenant context.

## Out of Scope

F1.2 does not implement:

- effective permission resolution;
- admin REST endpoints;
- invitation accept/cancel behavior;
- role assignment services;
- permission seed vocabulary;
- Admin workspace UI;
- CRM-domain permissions.

These are handled by later F1 tasks.

## Tests

`OrganizationalDataModelFoundationTest` verifies:

- required tables exist;
- organizational entities use UUID keys;
- tenant-owned keys are unique per tenant;
- tenant-scoped models do not leak records;
- role and permission set assignment cannot cross tenants;
- team membership requires tenant membership;
- role assignment requires tenant membership.
