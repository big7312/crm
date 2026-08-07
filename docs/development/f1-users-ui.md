# F1 Users UI

F1.9 adds the first tenant-admin user management surface.

## Scope

- `/admin/users` lists tenant users returned by the Admin REST API.
- The page shows membership status, role summary, team summary and last access.
- Tenant admins can create an invitation by email using the F1.7 invitation endpoint.
- Loading, empty, forbidden and generic API error states are rendered with accessible feedback.

## Security Boundary

The frontend is permission-aware only for presentation. It does not enforce access.

Server-side checks remain authoritative through:

- Sanctum authentication;
- tenant context middleware;
- active tenant membership;
- effective permission resolver;
- Admin API ability middleware.

The users read model never trusts `tenant_id` from the request payload. Role and team summaries are derived from tenant-scoped joins for the current tenant context.

## UX Notes

The screen uses a data-dense table as the primary surface because administrators need to scan people, membership state and assignment summaries quickly.

Invitation is the only primary action exposed in this step because the backend invitation lifecycle already exists. Role assignment, team assignment, suspension and removal remain reserved for later F1 steps.

No screenshots are included until the UI is stable enough for documentation images.

## Verification

Required checks:

```text
backend/vendor/bin/pint --test
backend/php artisan test
frontend/npm run quality
scripts/check-docs.ps1
```
