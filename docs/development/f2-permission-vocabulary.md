# F2 Permission Vocabulary

F2.2 extends the platform-owned permission vocabulary with Configuration Engine administration abilities.

The source of truth remains:

- `App\Support\Auth\SystemAbility`;
- `App\Support\Auth\PermissionCatalog`;
- `App\Support\Auth\SystemPermissionSynchronizer`.

## Configuration Permission Keys

```text
admin.configuration.view
admin.configuration.drafts.edit
admin.configuration.validate
admin.configuration.impact.analyze
admin.configuration.publish
admin.configuration.archive
admin.configuration.history.view
```

## Semantics

| Ability | Purpose |
|---|---|
| `admin.configuration.view` | View the tenant configuration workspace and metadata summaries. |
| `admin.configuration.drafts.edit` | Create and update tenant configuration draft versions. |
| `admin.configuration.validate` | Run server-side validation for configuration drafts. |
| `admin.configuration.impact.analyze` | Run dependency and impact analysis before risky changes. |
| `admin.configuration.publish` | Publish validated configuration versions to runtime metadata. |
| `admin.configuration.archive` | Archive or deprecate configuration metadata within platform safeguards. |
| `admin.configuration.history.view` | View publish history and configuration change evidence. |

## Protected Boundary

All F2 configuration permissions are platform-protected.

Tenant administrators may assign these permissions through roles and permission sets, but they may not:

- redefine the meaning of a configuration permission;
- create arbitrary permission keys;
- mark internal platform permissions as tenant-assignable;
- bypass tenant isolation;
- publish unsupported configuration types;
- disable required audit or validation behavior.

## Server-Side Enforcement

The effective permission resolver already supports these keys because they are part of the system catalog.

F2 admin APIs must use these abilities when their routes are implemented:

- read endpoints require `admin.configuration.view`;
- draft writes require `admin.configuration.drafts.edit`;
- validation endpoints require `admin.configuration.validate`;
- impact endpoints require `admin.configuration.impact.analyze`;
- publish endpoints require `admin.configuration.publish`;
- archive/deprecate endpoints require `admin.configuration.archive`;
- publish history endpoints require `admin.configuration.history.view`.

The frontend may hide or disable actions, but the backend remains authoritative.

## Out Of Scope

F2.2 does not implement:

- Admin Configuration REST endpoints;
- Admin Configuration workspace UI;
- custom field metadata storage;
- field-level runtime permissions;
- CRM-domain permissions for Leads, Contacts, Accounts, Campaigns or Opportunities.

Those belong to later F2 tasks and future domain phases.

## Tests

`PermissionVocabularyFoundationTest` verifies:

- configuration permission keys are part of the canonical catalog;
- the keys synchronize to the database;
- F2 configuration permissions are platform-protected and tenant-assignable;
- unknown permission keys remain denied.

`EffectivePermissionResolverTest` verifies:

- assigned configuration permissions resolve through the existing server-side resolver and Laravel Gate.
