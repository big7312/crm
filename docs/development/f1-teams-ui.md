# F1 Teams UI

F1.10 adds tenant team administration.

## Scope

- `/admin/teams` lists tenant teams returned by the Admin REST API.
- Tenant administrators can create a team with key, name, description and optional parent team.
- Tenant administrators can update an existing team.
- Tenant administrators can archive a team.
- Loading, empty, forbidden and generic API error states are rendered with accessible feedback.

## Security Boundary

The frontend is permission-aware only for presentation. Backend authorization remains authoritative.

Team endpoints require:

- Sanctum authentication;
- tenant context middleware;
- active tenant membership;
- effective permission resolver;
- `admin.teams.view` for listing;
- `admin.teams.manage` for create, update and archive.

`tenant_id` is never accepted from the client payload. Parent team validation uses the active tenant context.

## UX Notes

The page uses a compact table for scan and selection, with an editor panel for create/update/archive. Parent selection uses loaded tenant teams instead of requiring administrators to type raw IDs.

Team membership management remains out of scope for F1.10 and should be introduced only with explicit backend contracts.

No screenshots are included until the UI is stable.
