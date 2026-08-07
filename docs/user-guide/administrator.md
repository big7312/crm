# Administrator

Future guidance for CRM Administrator users.

## Current Status

The Admin workspace shell is available at:

```text
/admin
```

It shows the current tenant summary when the signed-in user has admin access.

If access is denied, the page shows a recoverable error with a request ID. This means the backend did not grant the required admin permission for the active tenant.

The Users screen is available at:

```text
/admin/users
```

It shows tenant users with membership status, assigned role summary, team summary and last access.

Administrators with the required backend permission can create a tenant invitation by entering an email address and expiration window. The invitation remains pending until accepted.

The Teams screen is available at:

```text
/admin/teams
```

It shows tenant teams and allows administrators with the required backend permission to create, update and archive teams. Parent team selection is available from the teams currently loaded in the page.

Team membership management is not available yet.

The Roles screen is available at:

```text
/admin/roles
```

It shows tenant roles, permission sets and assignable platform permissions. Administrators with the required backend permissions can create, update and archive tenant-managed roles and permission sets.

System-managed roles and permission sets are visible but cannot be edited from the tenant UI.

The full Invitations management screen is introduced in a later F1 step.

No screenshots are included yet. Documentation images must come from stable implemented UI only.

## Future Content

When implemented, this page will document real administration tasks such as user management, roles, metadata configuration, validation, preview and publishing.

Do not add administrator workflow instructions before the corresponding application behavior exists.
