# F0 Implementation Plan

F0 creates the technical foundation without implementing CRM business domains.

## Progress

| Step | Title | Status |
|---|---|---|
| F0.1 | Repository Bootstrap | Done |
| F0.2 | Backend Laravel Bootstrap | Done |
| F0.3 | PostgreSQL Local Foundation | Done |
| F0.4 | Database/Migration Foundation | Done |
| F0.4 | Tenant Context Foundation | Done |
| F0.5 | Authentication Foundation | Done |
| F0.6 | Authorization Skeleton | Done |
| F0.7 | API Foundation | Done |
| F0.8 | Business Event Ledger Foundation | Done |
| F0.9 | Audit Foundation | Done |
| F0.10 | Queue Foundation | Done |
| F0.11 | Frontend React Foundation | Done |
| F0.12 | Design System Foundation | Done |
| F0.13 | Application Shell Foundation | Done |
| F0.14 | API Client/Auth Integration | Done |
| F0.15 | Observability/Error Handling | Done |
| F0.16 | Documentation-as-Code | Done |
| F0.17 | CI and Quality Gates | Done |

## F0.5 - Authentication Foundation

Objective:

- Add Laravel Sanctum as the authentication foundation.
- Support SPA cookie/session authentication for the web frontend.
- Keep the architecture compatible with future API tokens for Flutter, integrations and external clients.

Scope:

- Sanctum installation and configuration.
- Personal access token table.
- REST endpoints for login, logout and current authenticated user.
- Authentication tests.
- Documentation update.

Out of scope:

- Full RBAC.
- Teams and role management.
- Invitation flow.
- MFA, SSO and OAuth server.
- Frontend authentication UI.

## F0.6 - Authorization Skeleton

Objective:

- Add the minimum server-side authorization foundation.
- Enforce tenant membership on protected tenant-aware routes.
- Define canonical system abilities for current foundation endpoints.
- Prepare a reusable tenant-aware policy base for future domain models.

Scope:

- Ability constants.
- Gate definitions.
- Tenant membership middleware.
- Trusted tenant context selection based on authenticated membership.
- Authorization tests.
- Documentation update.

Out of scope:

- Full RBAC.
- Teams and hierarchy.
- Permission configuration UI.
- Field-level permissions.
- CRM-domain permission vocabularies.

## F0.7 - API Foundation

Objective:

- Define the REST API foundation for versioned routes.
- Add request correlation headers.
- Add structured API error responses.
- Add a named API rate limiter.
- Document future REST/GraphQL boundaries without installing GraphQL.

Scope:

- API request id middleware.
- API error codes and JSON error formatter.
- Exception rendering for API validation, auth, authorization, not found and server errors.
- Rate limiter configuration.
- Contract tests.
- Documentation update.

Out of scope:

- CRM resource endpoints.
- Public integration API conventions.
- Idempotency-key support.
- GraphQL implementation.
- Pagination/filtering implementation without real resources.

## F0.8 - Business Event Ledger Foundation

Objective:

- Add durable, tenant-scoped business event storage.
- Provide a recorder contract for future application services.
- Dispatch a Laravel application event after persistence.
- Preserve the distinction between Business Event Ledger and full Event Sourcing.

Scope:

- `business_event_ledger` migration.
- `BusinessEvent` model.
- Event envelope object.
- Recorder interface and database implementation.
- Laravel event emitted after persistence.
- Tenant isolation and idempotency tests.
- Documentation update.

Out of scope:

- CRM domain event definitions.
- Workflow execution.
- Projection builders.
- Queue-backed outbox workers.
- External integration publishing.
- Full Event Sourcing.

## F0.9 - Audit Foundation

Objective:

- Add tenant-scoped audit storage.
- Provide a recorder contract for future application services.
- Redact sensitive data before audit persistence.
- Keep audit distinct from the Business Event Ledger.

Scope:

- `audit_log_entries` migration.
- `AuditLogEntry` model.
- Audit action constants.
- Audit entry data object.
- Recorder interface and database implementation.
- Sensitive data redactor.
- Optional model snapshot trait for future auditable models.
- Tenant isolation and redaction tests.
- Documentation update.

Out of scope:

- Audit viewer UI.
- Retention configuration.
- Domain-specific audit rules.
- Automatic auditing of every model mutation.
- Export approval workflows.

## F0.10 - Queue Foundation

Objective:

- Define the queue/job foundation.
- Restore tenant context inside tenant-aware jobs.
- Provide a tenant-aware idempotency lock.
- Keep Redis optional in F0 while preserving Redis readiness.

Scope:

- Tenant-aware job trait.
- Queue middleware for tenant context restore/cleanup.
- Tenant-aware job lock.
- Queue foundation tests.
- Documentation update.

Out of scope:

- CRM domain jobs.
- External integration workers.
- Workflow execution engine.
- Queue dashboard UI.
- Redis as a mandatory local dependency.

## F0.11 - Frontend React Foundation

Objective:

- Add the React + TypeScript frontend foundation.
- Provide frontend quality tooling.
- Prepare API-first integration without duplicating backend business logic.
- Add basic accessibility and feedback primitives.

Scope:

- Vite React TypeScript scaffold.
- Provider composition.
- Minimal routing boundary.
- TanStack Query setup.
- API client with request correlation.
- Authentication state types.
- Error boundary.
- Loading, empty and error state primitives.
- CSS design token foundation.
- Frontend tests.
- Documentation update.

Out of scope:

- Full CRM application shell.
- Login UI.
- Role-based workspaces.
- Domain routes/pages.
- Global Search.
- Command Palette.
- Quick Create/Edit.

## F0.12 - Design System Foundation

Objective:

- Add semantic design tokens.
- Add accessible primitive UI components.
- Separate reusable component styling from page-specific styling.
- Document design system rules and ownership.

Scope:

- Expanded token CSS.
- Component CSS layer.
- Button, Badge, Alert, TextField and layout primitives.
- Design system primitive tests.
- Documentation update.

Out of scope:

- Full application shell.
- Role-based workspaces.
- Tables, split view, Kanban, Timeline, Map and Calendar.
- Command Palette and Global Search.
- Modal, drawer and toast managers.

## F0.13 - Application Shell Foundation

Objective:

- Add the frontend application shell.
- Establish desktop and mobile navigation foundations.
- Prepare global action slots without implementing future features.
- Preserve clear distinction between available F0 functionality and future CRM areas.

Scope:

- App shell component.
- Process-oriented navigation configuration.
- Desktop rail.
- Sticky header.
- Mobile bottom navigation.
- Disabled global action slots.
- Shell styling.
- Shell tests.
- Documentation update.

Out of scope:

- Authenticated user menu.
- Role-based workspaces.
- Global Search.
- Command Palette.
- Quick Create.
- Domain pages.

## F0.14 - API Client/Auth Integration

Objective:

- Connect the frontend foundation to backend API and auth endpoints.
- Centralize request headers, credentials, CSRF bootstrap and tenant preference handling.
- Add shared auth state without implementing a complete login workflow.

Scope:

- API client `GET` and `POST` helpers.
- Request correlation with `X-Request-ID`.
- Optional tenant preference header with `X-Tenant-ID`.
- CSRF cookie helper for Sanctum auth mutations.
- Auth API functions for `me`, `login` and `logout`.
- Auth provider and `useAuth` hook.
- Shell session indicator.
- Foundation page auth state preview.
- Frontend tests for headers and auth state.
- Documentation update.

Out of scope:

- Login screen.
- Registration, invitations, password reset, MFA and SSO.
- Tenant switcher UI.
- Role or permission management UI.
- Domain-specific protected routes.
- Mobile token authentication.

## F0.15 - Observability/Error Handling

Objective:

- Add a local observability and error handling foundation.
- Preserve request and correlation identifiers across API responses, errors and logs.
- Split liveness and readiness checks.
- Improve frontend error presentation and recovery states.

Scope:

- Backend request/correlation context.
- `X-Correlation-ID` response header.
- Structured API error metadata with request and correlation ids.
- Structured log channel option for JSON stderr.
- Liveness and readiness endpoints.
- Frontend correlation header.
- User-safe API error mapper.
- Error state details and retry action.
- Foundation page readiness preview.
- Backend and frontend tests.
- Documentation update.

Out of scope:

- External observability providers.
- OpenTelemetry tracing.
- Metrics dashboards.
- Log aggregation deployment.
- Audit viewer UI.
- Tenant retention configuration.

## F0.16 - Documentation-as-Code

Objective:

- Make documentation a governed project artifact from F0.
- Preserve the required user guide, product guide and image structure.
- Add documentation rules and automated checks without documenting unavailable CRM features.

Scope:

- Documentation policy.
- User guide index and role placeholders.
- Product guide index and process placeholders.
- Image directory README files.
- Screenshot and image naming rules.
- Documentation Definition of Done.
- Documentation check script.
- README and development documentation updates.

Out of scope:

- Complete user manuals for unavailable features.
- Fake or generated product screenshots.
- Documentation publishing pipeline.
- External documentation hosting.
- Product demo collateral.

## F0.17 - CI and Quality Gates

Objective:

- Add the first CI and local quality gate foundation.
- Protect backend, frontend and documentation contracts.
- Keep dependency audits available without requiring local external registry calls by default.

Scope:

- GitHub Actions CI workflow.
- Documentation gate.
- Backend formatting and test gates.
- Frontend typecheck, lint, test and build gates.
- Dependency audit job in CI.
- Local `scripts/check-quality.ps1`.
- Backend `composer quality` script.
- Frontend `npm run quality` script.
- Documentation update.

Out of scope:

- Deployment pipeline.
- Docker image build.
- Preview environments.
- Coverage thresholds.
- Visual regression testing.
- Browser matrix testing.
