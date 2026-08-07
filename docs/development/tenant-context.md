# Tenant Context Foundation

F0 establishes the server-side tenant context primitives that future domains must use.

## Core Classes

- `App\Support\Tenant\TenantContext`
- `App\Support\Tenant\TenantResolver`
- `App\Http\Middleware\ResolveTenantContext`
- `App\Support\Tenant\BelongsToTenant`
- `App\Support\Tenant\TenantContextMissingException`
- `App\Support\Tenant\TenantScopeViolationException`

## Rules

- Tenant context is server-side.
- Future business-domain queries must be tenant-scoped.
- Client-provided `tenant_id` is not trusted.
- Tenant-scoped models must fail when no tenant context exists.
- Tenant-scoped creates must use the active context and reject mismatched `tenant_id` payloads.

## Current Resolution Strategy

`TenantResolver` resolves the requested `X-Tenant-ID` only when the authenticated user has an active membership for that tenant.

When no tenant header is provided, it resolves the first active tenant for the user. Suspended, removed and invitation-only memberships do not grant tenant access.

## Tenant-Scoped Models

Future tenant-owned models should use `BelongsToTenant` or an equivalent repository-level guard.

The trait:

- adds a global query scope for `tenant_id`;
- requires active tenant context;
- sets `tenant_id` on create;
- rejects mismatched `tenant_id` values.

## Testing

Current tests verify:

- tenant context requires an active tenant;
- context can be set and cleared;
- tenant-scoped queries fail without context;
- tenant-scoped queries return only active tenant records;
- payload `tenant_id` cannot override context.
- inactive tenant memberships do not resolve tenant context or pass tenant access checks.

## Out of Scope

Do not implement full tenant administration in F0.

The following belong to later F1 tasks:

- user invitation flow;
- team hierarchy;
- roles;
- permission sets;
- tenant admin UI.
