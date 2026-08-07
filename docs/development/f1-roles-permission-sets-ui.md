# F1 Roles and Permission Sets UI

F1.11 adds the first tenant access configuration workspace.

## Scope

- `/admin/roles` lists tenant roles and permission sets.
- Tenant administrators can create, update and archive tenant-managed roles.
- Tenant administrators can create, update and archive tenant-managed permission sets.
- Roles can be assigned active permission sets from the current tenant.
- Permission sets can include only tenant-assignable platform permissions.
- System-managed roles and permission sets are visible but protected from tenant editing.

## Security Boundary

The frontend is not authoritative for permissions.

Backend controls:

- `admin.roles.view` for role listing;
- `admin.roles.manage` for role create/update/archive;
- `admin.permission_sets.view` for permission set and permission catalog listing;
- `admin.permission_sets.manage` for permission set create/update/archive;
- active tenant membership;
- tenant-scoped queries and joins.

The API rejects:

- `tenant_id` and `is_system_managed` from client payloads;
- non tenant-assignable permissions;
- permission sets from another tenant;
- tenant edits to system-managed access configuration.

## UX Notes

The page uses compact lists plus guided editors. Permission checkboxes show only tenant-assignable permissions. Protected records remain readable so administrators can understand current access, but their forms are disabled.

The full Draft -> Preview -> Validate -> Impact Analysis -> Publish lifecycle remains out of scope for F1 and belongs to the later configuration-engine phase.

No screenshots are included until the UI is stable.
