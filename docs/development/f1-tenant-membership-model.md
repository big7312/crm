# F1 Tenant Membership Model

F1.3 promotes `tenant_user` from a simple pivot into the tenant membership foundation.

The goal is to make tenant access depend on an active, trusted membership rather than the mere existence of a row.

## Membership States

F1.3 defines the foundational statuses:

```text
invited
active
suspended
removed
```

Only `active` membership grants tenant access.

`suspended`, `removed` and invitation-only memberships must not:

- resolve tenant context;
- pass tenant membership middleware;
- pass `tenant.access`;
- allow tenant-scoped admin or CRM operations.

## Schema

`tenant_user` now includes:

- `status`;
- `invited_at`;
- `activated_at`;
- `suspended_at`;
- `removed_at`;
- `last_accessed_at`.

The existing composite primary key remains:

```text
tenant_id + user_id
```

This keeps downstream F1.2 foreign keys from `team_user` and `tenant_user_roles` stable.

## Model Contract

`App\Models\TenantMembership` is the pivot model for `tenant_user`.

`User::activeTenants()` is the authoritative relationship for access checks.

`User::belongsToTenant()` now returns true only when the membership is active and not suspended or removed.

## Tenant Resolution

`TenantResolver` resolves:

- the requested `X-Tenant-ID` only if the authenticated user has an active membership;
- otherwise the first active tenant for the user;
- otherwise `null`.

The client still cannot make `tenant_id` trusted by sending it in headers or payloads.

## Authorization

The existing `tenant.member` middleware and `tenant.access` gate automatically inherit the active-membership rule through `User::belongsToTenant()`.

F1.4 and F1.5 will add permission vocabulary and effective permission resolution on top of this membership baseline.

## Out of Scope

F1.3 does not implement:

- invitation accept/cancel behavior;
- role or permission assignment behavior;
- team hierarchy behavior;
- Admin workspace UI;
- audit or Business Event Ledger entries for membership changes.

Those belong to later F1 tasks.

## Tests

F1.3 verifies:

- membership lifecycle columns exist;
- active membership allows tenant access;
- suspended membership denies tenant access;
- invited membership is not resolved as accessible;
- removed membership does not grant `tenant.access`;
- `/api/v1/auth/me` requires active membership.
