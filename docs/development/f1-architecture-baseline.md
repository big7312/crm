# F1 Architecture Baseline

F1 creates the organizational security foundation for tenants, users, teams, roles, permission sets and invitations.

This baseline is the technical contract for F1 implementation. It must be reviewed before starting F1.2 and updated only when an F1 task changes an architectural decision.

## Scope

F1 includes:

- tenant administration foundation;
- tenant user membership lifecycle;
- teams and team membership;
- roles;
- permissions;
- permission sets;
- role and membership assignments;
- invitation lifecycle;
- tenant-aware admin REST API;
- initial Admin workspace;
- audit and Business Event Ledger integration for organizational changes.

F1 does not include:

- Lead, Contact, Account, Campaign, Appointment, Opportunity, Quote, Contract or any other CRM business domain;
- full F2 Configuration Engine;
- custom modules or custom fields;
- field-level permission runtime;
- SSO, MFA or external identity providers;
- billing or subscription management;
- cross-tenant platform admin console.

## Relevant Skills

- `crm-solution-architect`: tenant isolation, security boundaries, authorization, audit and event invariants.
- `crm-configuration-engine`: permission configuration mechanics, protected permissions and future configuration compatibility.
- `modern-ui-ux`: Admin workspace, user/team/role management UX, permission-aware presentation and accessibility.

## Ownership

- Tenant isolation is owned by `crm-solution-architect`.
- Organizational security entities for F1 are owned by `crm-solution-architect`.
- Permission configuration mechanics are owned by `crm-configuration-engine`.
- Permission-aware presentation is owned by `modern-ui-ux`.
- Future CRM-domain permission vocabularies are owned by their future domain skills.

F1 must not introduce domain-specific permission names for future CRM modules.

## Architecture Decisions

### AD-F1-01: Use a narrow internal permission foundation

F1 will not introduce a generic third-party role/permission package.

Reason:

- permission behavior must preserve tenant isolation;
- protected platform permissions must not be tenant-overridable;
- future configuration lifecycle must remain compatible with the F2 Configuration Engine.

### AD-F1-02: Keep permissions explicit and relational

F1 will use explicit tables for roles, permissions, permission sets and assignments.

Permission keys must be stable technical identifiers. Labels are presentation metadata and may change without changing authorization semantics.

### AD-F1-03: Treat tenant membership as a controlled concept

`tenant_user` evolves from a simple pivot into a tenant membership concept with status and metadata.

Tenant access requires an active trusted membership. Suspended, removed, expired or invitation-only membership must not resolve tenant context as usable access.

### AD-F1-04: Server-side authorization remains authoritative

The frontend can hide, disable or explain actions, but every admin action must be checked server-side.

Controllers must call application services and policies/gates; they must not contain permission business logic.

### AD-F1-05: Invitations use provider-independent delivery

F1 implements the invitation lifecycle using Laravel mail abstractions with local/log delivery for development.

Real mail providers are future integration concerns.

### AD-F1-06: REST only for F1

F1 admin surfaces use REST under `/api/v1/admin`.

GraphQL remains out of scope until complex read models justify it. If introduced later, GraphQL must share the same application services.

## Target Data Model

Recommended F1 tables:

```text
tenants
users
tenant_user
teams
team_user
roles
permissions
permission_sets
permission_set_permissions
role_permission_set
tenant_user_roles
invitations
```

Rules:

- API-facing identifiers use UUIDs.
- Tenant-owned organizational records include `tenant_id`.
- Technical keys are unique inside the correct scope.
- Platform-protected permission records cannot be changed by tenant admins.
- Soft delete or archive semantics are preferred for auditable administrative records.
- Foreign keys must be explicit.

## Tenant Isolation Contract

F1 must preserve the F0 tenant context rules:

- never trust `tenant_id` from client payload;
- resolve tenant context from authenticated, trusted context;
- deny access if tenant membership is not active;
- scope all tenant-owned queries by tenant context;
- tenant-aware cache keys include tenant context;
- jobs that act on tenant-owned records restore tenant context explicitly;
- audit, events and logs include tenant context where applicable.

The critical F1 exit proof is two tenants with isolated users, teams, roles and permissions.

## Permission Contract

Effective permissions are resolved from:

```text
Platform restrictions
AND active tenant membership
AND role assignments
AND permission-set permissions
AND future record/team scope
AND future field policy
```

F1 implements only:

- platform restrictions;
- active tenant membership;
- F1 admin permission vocabulary;
- roles;
- permission sets;
- assignment resolution.

Future record scope, hierarchy policy and field policy must have extension points, but not full implementations.

## API Baseline

F1 admin API routes should live under:

```text
/api/v1/admin/tenant
/api/v1/admin/users
/api/v1/admin/teams
/api/v1/admin/roles
/api/v1/admin/permission-sets
/api/v1/admin/invitations
```

All routes must use:

- `auth:sanctum`;
- trusted tenant context middleware;
- tenant membership validation;
- server-side policies/gates;
- structured API errors;
- request/correlation ID handling;
- validation requests;
- application services instead of controller business logic.

Persistence models must not be exposed directly as public API contracts.

## Audit and Event Baseline

Audit at minimum:

- tenant setting changes;
- invitation create, cancel and accept;
- membership activation, suspension and removal;
- team create, update, archive and membership changes;
- role create, update and archive;
- permission-set changes;
- role and permission-set assignments.

Business Event Ledger records durable organizational facts when implemented.

Candidate event names must be added to `.agents/governance/business-events-registry.md` as the corresponding implementation tasks introduce them.

Sensitive data must be redacted from audit snapshots and logs.

## Admin Workspace UX Baseline

The initial Admin workspace serves CRM Administrators.

Primary job-to-be-done:

- manage access to the tenant safely without exposing raw system internals.

Primary areas:

- Users;
- Teams;
- Roles;
- Invitations;
- Tenant settings summary.

UX rules:

- do not present permissions as a developer console;
- explain protected permissions as non-editable platform rules;
- include loading, empty, error, forbidden and recovery states;
- use destructive confirmation for remove, suspend, archive or revoke actions;
- keep future CRM modules unavailable, not half-documented or visually active;
- desktop prioritizes dense management surfaces;
- mobile supports review and simple actions, while complex configuration can remain desktop-optimized in F1;
- keyboard navigation and accessible form/table semantics are required.

## Testing Baseline

F1 tests must prioritize:

- tenant isolation;
- active vs suspended membership;
- server-side authorization;
- protected permission boundaries;
- unknown permissions denied by default;
- role and permission-set assignment resolution;
- invitation token validity, expiry and cancellation;
- audit/event tenant scope;
- API structured errors;
- Admin workspace loading, empty, error and forbidden states;
- accessibility basics for user-facing admin surfaces.

No normal automated test may require live external providers.

## Documentation Baseline

Each F1 implementation task must update development docs when architecture changes.

User-facing documentation is updated only for implemented behavior. Do not document future admin capabilities as available before the UI/API exists.

Screenshots are allowed only from stable implemented UI. No invented screenshots or mockups may appear as product evidence.

## F1.1 Completion Criteria

F1.1 is complete when:

- this architecture baseline exists;
- `docs/development/README.md` links to it;
- `docs/development/f1-implementation-plan.md` references it;
- F1 scope, exclusions, architecture decisions and acceptance criteria are explicit;
- documentation checks pass.
