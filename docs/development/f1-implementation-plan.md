# F1 Implementation Plan

F1 creates the organizational security foundation: Tenants, Users, Teams and Permissions.

F1 must not implement CRM business domains such as Leads, Contacts, Accounts, Campaigns, Appointments, Opportunities, Quotes or Contracts.

The architecture baseline for this phase is documented in [F1 Architecture Baseline](f1-architecture-baseline.md). Implementation tasks must follow that baseline unless a later F1 task explicitly updates it with a documented architectural decision.

## Phase Goal

Create the foundation that allows two tenants to exist with complete data isolation, tenant-aware user administration and server-side permission enforcement.

## Relevant Skills

- `crm-solution-architect`: tenant isolation, security, authorization, audit and architecture invariants.
- `crm-configuration-engine`: permission configuration mechanics and protected permission boundaries.
- `modern-ui-ux`: Admin workspace, Users, Teams and Roles UX.

## Ownership

- Tenant isolation: `crm-solution-architect`.
- User, Team and organizational security foundation: `crm-solution-architect`.
- Permission configuration mechanics: `crm-configuration-engine`.
- Permission-aware presentation and admin UX: `modern-ui-ux`.
- CRM business-domain permission vocabularies: future domain-owner skills, not F1.

## Non-Negotiable Rules

- Tenant context is resolved server-side.
- `tenant_id` from client payload is never trusted.
- Authorization is enforced server-side.
- UI may explain permissions but must not be the enforcement layer.
- Permission configuration cannot bypass platform restrictions.
- Audit important membership, role, team and invitation changes.
- Do not implement CRM business domains in F1.
- Do not build the full F2 Configuration Engine in F1.

## Proposed F1 Scope

- Tenant administration API foundation.
- User administration API foundation.
- Team model and membership.
- Role and Permission foundation.
- Permission-set assignment foundation.
- Effective permission resolver foundation.
- Invitation flow foundation.
- Admin workspace foundation.
- Users, Teams and Roles UI foundation.
- Audit and Business Event Ledger integration for organizational changes.
- Tenant isolation tests.
- Documentation updates.

## Out of Scope

- CRM domain permissions for Leads, Contacts, Accounts, Campaigns, Appointments and Opportunities.
- Full configurable metadata engine.
- Custom modules and custom fields.
- Field-level permissions runtime.
- SSO, MFA and OAuth provider login.
- Billing/subscription tenant management.
- Public self-registration.
- Cross-tenant platform admin console.

## Data Model Direction

F1 should extend the current foundation with explicit relational models.

Recommended tables:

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

Notes:

- `tenants`, `users` and `tenant_user` already exist from F0.
- F1 may evolve `tenant_user` to include status and membership metadata.
- All tenant-owned organizational records must include `tenant_id`.
- Permissions should use stable technical keys, not labels.
- Platform-protected permissions must not be tenant-editable.

## Permission Model Direction

Effective permissions combine:

```text
Platform restrictions
AND tenant membership
AND role assignments
AND permission set permissions
AND future record/team scope
AND future field policy
```

F1 should implement only the foundation needed for:

- admin access;
- tenant user administration;
- team administration;
- role assignment;
- permission-set assignment;
- safe extension by future CRM domains.

## UX Direction

Initial Admin workspace should be focused and operational, not a generic dashboard.

Primary admin areas:

- Users;
- Teams;
- Roles;
- Invitations;
- Tenant settings summary.

Required UX states:

- loading;
- empty;
- error with recovery;
- unauthorized/forbidden;
- invite pending;
- disabled unavailable future settings;
- destructive confirmation for remove/deactivate actions.

F1 UI must not expose raw permission internals as a developer console.

## API Direction

REST remains the primary API.

Suggested route group:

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
- tenant membership middleware;
- server-side ability checks;
- structured API errors;
- request/correlation headers.

GraphQL remains out of scope for F1.

## Business Events

Use the Business Event Ledger for durable organizational facts, for example:

- `TenantUpdated`;
- `UserInvited`;
- `TenantUserActivated`;
- `TenantUserSuspended`;
- `TeamCreated`;
- `TeamMembershipChanged`;
- `RoleCreated`;
- `RoleAssigned`;
- `PermissionSetAssigned`.

Exact event registry updates should happen when each event is implemented.

## Audit

Audit at minimum:

- tenant setting changes;
- invitation create/cancel/accept;
- tenant membership activate/suspend/remove;
- team create/update/delete;
- team membership changes;
- role create/update/archive;
- role assignments;
- permission-set changes and assignments.

Sensitive data must be redacted.

## F1 Task Breakdown

### F1.1 - F1 Planning and Architecture Baseline

Objective:

- Establish the detailed F1 plan and acceptance criteria.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`;
- `modern-ui-ux`.

Files/areas:

- `docs/development/f1-implementation-plan.md`;
- roadmap/development documentation.

Dependencies:

- F0 accepted.

Implementation:

- Finalize scope, task order, architecture decisions and DoD.

Tests:

- Documentation check.

Documentation:

- Add F1 plan and link it from development docs.

Completion:

- F1 plan exists, is linked and passes documentation checks.

### F1.2 - Organizational Data Model Foundation

Objective:

- Add explicit relational tables for teams, roles, permissions, permission sets and invitations.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`.

Files/areas:

- `backend/database/migrations`;
- backend models.

Dependencies:

- F1.1.

Implementation:

- Add migrations and models.
- Preserve UUIDs for API-facing entities.
- Keep tenant-owned tables scoped by `tenant_id`.
- Add unique constraints per tenant for technical keys.

Tests:

- Migration tests;
- UUID tests;
- tenant foreign key tests.

Documentation:

- Add organizational data model documentation.

Completion:

- Migrations run and schema supports F1 scope without CRM domain tables.

### F1.3 - Tenant Membership Model

Objective:

- Promote tenant membership from a simple pivot to a controlled membership concept.

Skill involvement:

- `crm-solution-architect`.

Files/areas:

- tenant/user models;
- migrations;
- membership service.

Dependencies:

- F1.2.

Implementation:

- Add membership status metadata.
- Define active/suspended/invited states.
- Ensure tenant context ignores inactive membership.

Tests:

- active membership grants tenant access;
- suspended membership denies access;
- cross-tenant membership remains isolated.

Documentation:

- Update authorization foundation docs.

Completion:

- Tenant access depends on active trusted membership.

### F1.4 - Permission Vocabulary and Protected Platform Abilities

Objective:

- Define system/admin permission keys and protected permission boundaries.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`.

Files/areas:

- `SystemAbility`;
- permission seed/factory foundation;
- permission resolver.

Dependencies:

- F1.2.

Implementation:

- Add stable permission keys for F1 admin operations.
- Mark platform-protected permissions.
- Do not add CRM-domain permission vocabularies yet.

Tests:

- permission keys are stable;
- protected permissions cannot be tenant-overridden;
- unknown permissions are denied.

Documentation:

- Document F1 permission vocabulary.

Completion:

- Backend has canonical F1 permission keys and protected boundaries.

### F1.5 - Effective Permission Resolver

Objective:

- Resolve effective permissions from membership, roles and permission sets.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`.

Files/areas:

- backend support/application services;
- authorization gates.

Dependencies:

- F1.3;
- F1.4.

Implementation:

- Add resolver service.
- Add cache-ready boundary without requiring Redis.
- Integrate with Laravel Gate.

Tests:

- direct tenant membership alone is not enough for admin actions;
- role permission grants access;
- revoked permission denies access;
- permissions do not leak across tenants.

Documentation:

- Document effective permission rules.

Completion:

- Server-side authorization works through effective permissions.

### F1.6 - Admin REST API Foundation

Objective:

- Add tenant-admin REST endpoints for Users, Teams, Roles and Permission Sets.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`.

Files/areas:

- backend routes/controllers/requests/resources.

Dependencies:

- F1.5.

Implementation:

- Add versioned REST endpoints.
- Keep business logic out of controllers.
- Use structured errors and server-side policies.

Tests:

- authentication required;
- authorization required;
- tenant isolation;
- validation errors;
- pagination/list response shape where needed.

Documentation:

- API/admin foundation docs.

Completion:

- Admin API supports the minimum F1 management surfaces.

Status:

- Completed as read-only REST foundation in [F1 Admin REST API Foundation](f1-admin-rest-api-foundation.md).

### F1.7 - Invitation Flow Foundation

Objective:

- Allow tenant admins to invite users safely.

Skill involvement:

- `crm-solution-architect`;
- `modern-ui-ux`.

Files/areas:

- backend invitations;
- mail/log driver;
- frontend placeholder if needed.

Dependencies:

- F1.6.

Implementation:

- Create invitation records.
- Use signed/opaque tokens.
- Support cancel/accept foundation.
- Use local/log mail in development.

Tests:

- invite creates only tenant-scoped invitation;
- invite cannot grant inaccessible roles;
- accept creates/links user to tenant;
- expired/cancelled invite fails.

Documentation:

- User/admin guide updates only for implemented flow.

Completion:

- Invitation lifecycle works with tenant isolation; audit and Business Event Ledger integration are completed in F1.12.

Status:

- Completed as backend invitation lifecycle foundation in [F1 Invitation Flow Foundation](f1-invitation-flow-foundation.md).

### F1.8 - Admin Workspace Shell

Objective:

- Enable an initial Admin workspace without exposing future CRM features.

Skill involvement:

- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- frontend app routes;
- shell navigation;
- admin workspace components.

Dependencies:

- F1.6.

Implementation:

- Enable Admin navigation for authorized users.
- Add Admin landing page with Users, Teams and Roles entry points.
- Include forbidden/loading/error states.

Tests:

- admin route requires auth state;
- forbidden state is accessible;
- navigation does not expose unavailable CRM features as active.

Documentation:

- Update user/admin guide with only implemented admin workspace behavior.

Completion:

- Admin workspace foundation is visible and permission-aware.

Status:

- Completed as frontend shell foundation in [F1 Admin Workspace Shell](f1-admin-workspace-shell.md).

### F1.9 - Users UI

Objective:

- Add user administration UI for tenant admins.

Skill involvement:

- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- frontend admin users route/components;
- API client admin methods.

Dependencies:

- F1.6;
- F1.8.

Implementation:

- List tenant users.
- Show status, roles and team summary.
- Add invite entry point if F1.7 is complete.

Tests:

- loading/empty/error states;
- accessible table/list semantics;
- API error presentation;
- unauthorized/forbidden state.

Documentation:

- `docs/user-guide/administrator.md`.

Completion:

- Admin can inspect tenant users and initiate implemented user actions.

Status:

- Completed as tenant user list and invitation entry point in [F1 Users UI](f1-users-ui.md).

### F1.10 - Teams UI

Objective:

- Add team administration UI.

Skill involvement:

- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- frontend admin teams route/components;
- API client admin methods.

Dependencies:

- F1.6;
- F1.8.

Implementation:

- List/create/update/archive teams.
- Manage membership if backend support is complete.

Tests:

- tenant-scoped data only;
- validation/error states;
- accessible actions and confirmations.

Documentation:

- `docs/user-guide/administrator.md`.

Completion:

- Admin can manage basic tenant teams.

Status:

- Completed as tenant team list, create, update and archive UI in [F1 Teams UI](f1-teams-ui.md).

### F1.11 - Roles and Permission Sets UI

Objective:

- Add role and permission-set assignment UI.

Skill involvement:

- `crm-configuration-engine`;
- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- frontend admin roles route/components;
- permission summary components.

Dependencies:

- F1.5;
- F1.6;
- F1.8.

Implementation:

- List roles.
- Create/update/archive roles.
- Assign permission sets from allowed F1 vocabulary.
- Show protected permissions as non-editable.

Tests:

- protected permissions cannot be edited in UI;
- backend remains authoritative;
- accessible permission summaries.

Documentation:

- `docs/user-guide/administrator.md`;
- product guide role/workspace notes.

Completion:

- Admin can manage F1 roles within protected permission boundaries.

Status:

- Completed as tenant roles and permission sets UI in [F1 Roles and Permission Sets UI](f1-roles-permission-sets-ui.md).

### F1.12 - Audit and Business Events for Organization Changes

Objective:

- Record durable audit and event facts for F1 organizational changes.

Skill involvement:

- `crm-solution-architect`.

Files/areas:

- backend application services;
- event registry/docs;
- tests.

Dependencies:

- F1.6;
- F1.7;
- F1.10;
- F1.11.

Implementation:

- Emit business events for key organization changes.
- Record audit snapshots with sensitive redaction.

Tests:

- audit entries are tenant-scoped;
- business events are tenant-scoped;
- sensitive data is redacted.

Documentation:

- audit/event docs.

Completion:

- F1 changes produce audit and ledger facts.

Status:

- Completed as organization audit and Business Event Ledger integration in [F1 Audit and Business Events for Organization Changes](f1-audit-business-events-organization-changes.md).

### F1.13 - F1 Acceptance Gate

Objective:

- Verify F1 exit criteria.

Skill involvement:

- `crm-solution-architect`;
- `crm-configuration-engine`;
- `modern-ui-ux`.

Files/areas:

- acceptance report;
- quality gates.

Dependencies:

- F1.1-F1.12.

Implementation:

- Run full quality gate.
- Verify two tenants can exist with complete isolation.
- Verify admin UI and API enforce permissions server-side.

Tests:

- full backend suite;
- full frontend suite;
- documentation check;
- CI config remains valid.

Documentation:

- Add F1 acceptance report.

Completion:

- F1 accepted or returned with blocking findings.

Status:

- Completed and accepted in [F1 Acceptance Report](f1-acceptance-report.md).

## F1 Acceptance Criteria

F1 is complete when:

- two tenants can exist with isolated users, teams, roles and permissions;
- tenant membership status controls tenant access;
- admin actions require server-side permissions;
- roles and permission sets do not bypass platform restrictions;
- admin UI is permission-aware but not security-authoritative;
- invitation lifecycle works if included in accepted F1 scope;
- organization changes are audited;
- relevant business events are recorded;
- docs are updated without fake screenshots;
- full quality gate passes.

## Risks to Watch

- Making permissions too configurable before F2.
- Letting tenant admins override protected platform policy.
- Treating UI-hidden actions as authorization.
- Adding CRM-domain permission names before the domain owner skill defines them.
- Building a generic permission UI that becomes a developer console.
- Failing to distinguish active, suspended and invited membership.

## Decision Needed Before Implementation

### D1 - Permission Package Strategy

Problem:

- Laravel has popular packages for roles/permissions, but F1 has strict tenant isolation and future configuration-engine requirements.

Options:

- Use a package.
- Build a narrow internal F1 permission foundation.

Recommendation:

- Build a narrow internal foundation for F1.

Reason:

- Permission configuration mechanics must align with the CRM configuration model, tenant isolation and protected platform restrictions. A package can be reconsidered only if it cleanly supports those boundaries without leaking abstractions.

### D2 - Invitation Email Delivery in F1

Problem:

- F1 needs invitation flow, but production mail provider is not part of F1.

Options:

- Use Laravel mail with log/local driver.
- Integrate real provider now.

Recommendation:

- Use Laravel mail with log/local driver in F1.

Reason:

- Provider integrations belong to later integration phases. F1 should implement the application flow and keep transport provider-independent.
