# F1 Permission Vocabulary

F1.4 defines the first platform-owned permission vocabulary.

The effective permission resolver is documented in [F1 Effective Permission Resolver](f1-effective-permission-resolver.md).

## Source of Truth

`App\Support\Auth\SystemAbility` contains the canonical ability keys.

`App\Support\Auth\PermissionCatalog` contains the metadata for each key:

- technical key;
- name;
- description;
- category;
- whether it is platform-protected;
- whether it is tenant-assignable.

`App\Support\Auth\SystemPermissionSynchronizer` syncs the catalog into the `permissions` table.

## Protected Platform Boundary

All F1 permission definitions are platform-protected.

This means tenant admins may not:

- invent permission keys;
- redefine permission semantics;
- mark internal platform abilities as tenant-assignable;
- disable protected platform restrictions.

Some platform-protected permissions are tenant-assignable. For example, a tenant admin may later assign `admin.users.view` through a role or permission set, but cannot change what that permission means.

Internal abilities are not tenant-assignable:

```text
tenant.access
auth.me.view
```

## F1 Admin Permission Keys

```text
admin.tenant.view
admin.tenant.manage
admin.users.view
admin.users.manage
admin.users.invite
admin.users.suspend
admin.teams.view
admin.teams.manage
admin.roles.view
admin.roles.manage
admin.permission_sets.view
admin.permission_sets.manage
admin.invitations.view
admin.invitations.manage
```

These keys are intentionally limited to F1 organizational administration.

F1.4 does not add permission keys for Leads, Contacts, Accounts, Campaigns, Appointments, Opportunities or other future CRM domains.

## Default-Deny Rule

Unknown permission keys are denied by default.

`PermissionCatalog::get()` throws for unknown keys, and `Permission` records cannot be created with keys outside the catalog.

## Out of Scope

F1.4 does not implement:

- effective permission resolution;
- permission assignment UI;
- admin REST permission endpoints;
- CRM-domain permission vocabularies;
- field-level permissions;
- record ownership or hierarchy scopes.

Those belong to later F1 and future domain phases.

## Tests

`PermissionVocabularyFoundationTest` verifies:

- catalog keys are stable and limited to F1;
- permissions sync into the database;
- internal abilities are not tenant-assignable;
- unknown permission keys are denied;
- protected permission flags cannot be overridden.
