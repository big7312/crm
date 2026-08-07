# F1 Admin Workspace Shell

F1.8 adds the first frontend Admin workspace shell.

This is a user-facing foundation step. It does not implement full Users, Teams, Roles or Permission Sets management screens yet.

## Scope

F1.8 implements:

- `/admin` route selection in the frontend router;
- enabled Admin navigation in desktop and mobile shell;
- Admin workspace landing page;
- tenant summary read from `GET /api/v1/admin/tenant`;
- loading state;
- forbidden/error state with retry;
- empty/auth-required state;
- entry points for Users, Teams, Roles and Invitations;
- tests for authorized and forbidden states.

## UX Contract

Persona:

- CRM Administrator.

Main job-to-be-done:

- reach the administration area and understand whether the current user can administer the tenant.

Primary action:

- enter the relevant administration area.

Secondary actions:

- retry after an authorization or network failure.

Required context:

- current authenticated user;
- active tenant context;
- backend authorization result;
- tenant name, slug and status when authorized.

Failure/recovery states:

- unauthenticated: show session-required state;
- forbidden: show accessible error with retry and request ID;
- loading: show status feedback;
- future routes: entry points exist, but full screens arrive in later F1 tasks.

## Security Boundary

The frontend is permission-aware but not security-authoritative.

The Admin workspace reads `/api/v1/admin/tenant`. If the backend denies access, the UI shows a forbidden state. No frontend condition is treated as permission enforcement.

## Navigation

Admin is now enabled in:

- desktop workspace navigation;
- mobile workspace navigation.

Future CRM areas remain disabled until their roadmap phases implement them.

## Out of Scope

F1.8 does not implement:

- Users list UI;
- Teams UI;
- Roles UI;
- Permission Sets UI;
- invitation create/cancel UI;
- configuration builder;
- screenshots for documentation.

## Tests

Frontend tests verify:

- Admin workspace renders authorized tenant summary;
- forbidden backend response is presented accessibly;
- Admin navigation is available;
- future navigation remains disabled.
