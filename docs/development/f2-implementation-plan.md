# F2 Implementation Plan

F2 creates the Configuration Engine foundation that future CRM modules depend on.

F2 must not implement CRM business domains such as Leads, Contacts, Accounts, Campaigns, Appointments, Opportunities, Quotes, Contracts or their operational workflows.

The architecture baseline for this phase is documented in [F2 Architecture Baseline](f2-architecture-baseline.md). Implementation tasks must follow that baseline unless a later F2 task explicitly updates it with a documented architectural decision.

## Phase Goal

Allow an authorized CRM Administrator to safely define, validate and publish tenant-scoped configuration metadata without code changes.

F2 is the foundation for:

- custom fields;
- layouts;
- list views;
- validation rules;
- dependency analysis;
- runtime metadata snapshots;
- safe publish and rollback readiness;
- admin configuration UI.

## Relevant Skills

- `crm-configuration-engine`: metadata model, lifecycle, validation, dependency graph, publishing, runtime snapshots.
- `crm-solution-architect`: tenant isolation, schema boundaries, audit, events, API and security invariants.
- `modern-ui-ux`: admin builder UX, preview, validation, impact analysis, responsive states and accessibility.

## Ownership

- Configuration lifecycle and metadata mechanics: `crm-configuration-engine`.
- Tenant isolation and global architecture invariants: `crm-solution-architect`.
- Configuration builder interaction model: `modern-ui-ux`.
- Future CRM domain semantics: future domain-owner skills, not F2.

F2 may define configurable targets for future core modules, but it must not implement the runtime behavior of those domains.

## Non-Negotiable Rules

- Configuration is data, not arbitrary code.
- No raw SQL, PHP, JavaScript or unsandboxed expressions from tenant configuration.
- Published configuration versions are immutable.
- Runtime reads published snapshots, not incomplete drafts.
- `tenant_id` from client payload is never trusted.
- All configuration reads, writes, cache keys, audit records and events are tenant-scoped.
- Backend validation and publishing are authoritative.
- UI validation improves UX but cannot be the only enforcement layer.
- Dependency and impact analysis is required before destructive changes.
- Do not use a universal CRM records table.
- Do not implement CRM business domains in F2.

## Proposed F2 Scope

- F2 architecture baseline.
- Configuration permission vocabulary.
- Configuration definition and version model.
- Configuration type registry.
- Module target registry for configurable core/custom targets.
- Custom field metadata foundation.
- Controlled field type system and compatibility matrix.
- Expression tree foundation for validation rules and filters.
- Dependency graph foundation.
- Draft, validate, impact analysis and publish flow.
- Runtime metadata snapshot foundation.
- Runtime metadata API.
- Admin configuration REST API.
- Admin Configuration workspace shell.
- Custom Fields builder UI foundation.
- Layout and List View metadata foundation.
- Audit and Business Event Ledger integration for configuration changes.
- Documentation and acceptance report.

## Out of Scope

- Operational Lead, Contact, Account or other CRM domain tables.
- Full workflow builder runtime.
- Pipeline runtime semantics.
- Dashboard widget execution.
- Report/query builder.
- Import/export of configuration packages.
- Marketplace/templates for configuration bundles.
- Field-level permission runtime enforcement on real CRM records.
- GraphQL metadata API.
- Cross-tenant platform admin console.
- Live external integrations.

## Data Model Direction

F2 should use explicit, typed relational tables for stable configuration concepts.

Candidate foundation tables:

```text
configuration_definitions
configuration_versions
configuration_runtime_snapshots
configuration_dependencies
configurable_modules
custom_field_definitions
custom_field_options
layout_definitions
layout_sections
layout_fields
list_view_definitions
validation_rule_definitions
configuration_publish_runs
```

Notes:

- `configuration_definitions` represents stable identity.
- `configuration_versions` represents draft/published/deprecated/archive history.
- `configuration_runtime_snapshots` stores resolved published metadata for runtime reads.
- Typed tables are preferred where queryability and constraints matter.
- JSON is allowed for controlled payload fragments such as expression AST or UI options.
- Do not use JSON as a substitute for key relational constraints.

## Configuration Lifecycle

F2 implements the safe configuration flow:

```text
Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish
-> Observe
```

Minimum persisted statuses:

- draft;
- published;
- deprecated;
- archived.

Validation may be persisted as a status or returned as a validation result, depending on the specific configuration type.

## API Direction

REST remains the primary API for F2.

Suggested admin routes:

```text
/api/v1/admin/configuration/summary
/api/v1/admin/configuration/modules
/api/v1/admin/configuration/fields
/api/v1/admin/configuration/layouts
/api/v1/admin/configuration/views
/api/v1/admin/configuration/validation-rules
/api/v1/admin/configuration/dependencies
/api/v1/admin/configuration/publish-runs
```

Suggested runtime route:

```text
/api/v1/runtime/metadata/{module}
```

All admin routes must use:

- `auth:sanctum`;
- tenant context;
- active tenant membership;
- server-side F2 abilities;
- structured API errors;
- request/correlation IDs;
- application services.

GraphQL remains out of scope for F2.

## UX Direction

F2 Admin Configuration UX serves CRM Administrators.

Primary job-to-be-done:

- configure the CRM safely without turning administration into database editing.

Primary F2 surfaces:

- Configuration overview;
- Modules/targets;
- Custom Fields;
- Layouts;
- List Views;
- Validation Rules;
- Dependency/Impact Analysis;
- Publish History.

Required UX states:

- loading;
- empty;
- validation success;
- validation blockers;
- warnings;
- informational impacts;
- forbidden;
- stale draft conflict;
- publish in progress;
- publish success;
- publish failure with recovery.

The UI must follow the guided builder pattern:

```text
Edit
-> Preview
-> Validate
-> Impact
-> Publish
```

F2 UI must not expose raw metadata JSON as the primary editing experience.

## Business Events

Candidate F2 events, to be added to the registry when implemented:

- ConfigurationDraftCreated;
- ConfigurationDraftUpdated;
- ConfigurationValidated;
- ConfigurationPublished;
- ConfigurationPublishFailed;
- ConfigurationDeprecated;
- ConfigurationArchived;
- ConfigurationRollbackRequested;
- CustomFieldCreated;
- CustomFieldUpdated;
- CustomFieldArchived;
- LayoutPublished;
- ListViewPublished;
- ValidationRulePublished.

Exact event names must be registered when the corresponding implementation task emits them.

## Audit

Audit at minimum:

- draft creation and update;
- validation result when it blocks publish;
- publish;
- archive/deprecate;
- rollback attempt;
- field type change;
- API name change attempt;
- dependency-impact decision;
- permission/configuration boundary failure where relevant.

Sensitive values must be redacted.

## F2 Task Breakdown

### F2.1 - F2 Architecture Baseline

Objective:

- Establish F2 architecture decisions, scope, exclusions and acceptance criteria.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`;
- `modern-ui-ux`.

Files/areas:

- `docs/development/f2-architecture-baseline.md`;
- `docs/development/f2-implementation-plan.md`.

Dependencies:

- F1 accepted.

Implementation:

- Document metadata model direction, lifecycle, runtime snapshot contract, permission model and UX contract.

Tests:

- Documentation check.

Documentation:

- Add baseline and link it from development docs.

Completion:

- F2 baseline exists and is linked.

Status:

- Completed as [F2 Architecture Baseline](f2-architecture-baseline.md).

### F2.2 - Configuration Permission Vocabulary

Objective:

- Add stable F2 permissions for configuration administration.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend permission catalog;
- admin API authorization;
- documentation.

Dependencies:

- F2.1;
- F1 permission foundation.

Implementation:

- Add abilities for viewing configuration, editing drafts, validating, impact analysis, publishing and archiving.
- Keep protected platform policy non-overridable.

Tests:

- unknown permissions denied;
- tenant admin without publish permission cannot publish;
- UI-hidden actions remain server-side denied.

Documentation:

- Update F2 permission vocabulary docs.

Completion:

- F2 configuration permissions exist and are enforced server-side.

Status:

- Completed as [F2 Permission Vocabulary](f2-permission-vocabulary.md).

### F2.3 - Configuration Data Model Foundation

Objective:

- Add explicit relational tables for definitions, versions, snapshots, dependencies and publish runs.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend migrations;
- backend models;
- tenant scoped model tests.

Dependencies:

- F2.2.

Implementation:

- Add stable configuration identity separated from versions.
- Add statuses for draft, published, deprecated and archived.
- Add optimistic locking/version marker for draft editing.
- Add tenant-scoped runtime snapshot table.

Tests:

- migrations run;
- tenant scoping;
- UUID keys;
- published versions are immutable.

Documentation:

- Add configuration data model documentation.

Completion:

- Schema supports F2 configuration lifecycle without CRM domain tables.

Status:

- Completed as [F2 Configuration Data Model](f2-configuration-data-model.md).

### F2.4 - Configuration Type Registry

Objective:

- Introduce a registry of supported configuration types and their validators/resolvers.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend support/application services.

Dependencies:

- F2.3.

Implementation:

- Define configuration type identifiers.
- Map each type to schema validation, dependency extraction, publish handler and cache namespace.
- Include only F2 types needed by the phase.

Tests:

- unknown types rejected;
- unsupported type operations denied;
- registry contracts are deterministic.

Documentation:

- Document supported F2 configuration types.

Completion:

- F2 services can route metadata operations by supported type.

Status:

- Completed as [F2 Configuration Type Registry](f2-configuration-type-registry.md).

### F2.5 - Module Target Registry Foundation

Objective:

- Define configurable module targets without implementing CRM domain runtime.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend module target models/services;
- documentation.

Dependencies:

- F2.4.

Implementation:

- Add system-owned target descriptors for future core modules where needed.
- Add custom module boundary documentation, but avoid full custom module runtime unless explicitly scoped.
- Enforce technical API names separate from labels.

Tests:

- module target keys are stable;
- tenant cannot redefine protected core targets;
- labels can change without changing API names.

Documentation:

- Document module target registry and out-of-scope runtime behavior.

Completion:

- Custom field and layout metadata can target known module descriptors.

Status:

- Completed as [F2 Module Target Registry](f2-module-target-registry.md).

### F2.6 - Custom Field Metadata Foundation

Objective:

- Allow admins to create and update custom field definitions safely.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend migrations/models/services;
- admin requests/resources;
- tests.

Dependencies:

- F2.5.

Implementation:

- Add field definition records with API name, label, data type, nullability, default, search/filter flags and sensitivity classification.
- Add option support for picklist fields.
- Enforce allowed data types.
- Do not implement operational CRM record forms yet.

Tests:

- duplicate API name rejected per module/tenant;
- invalid data type rejected;
- tenant isolation;
- protected fields cannot be overwritten.

Documentation:

- Add custom field metadata docs.

Completion:

- Administrator can define custom field metadata for a target module.

Status:

- Completed as [F2 Custom Field Metadata Foundation](f2-custom-field-metadata-foundation.md).

### F2.7 - Field Type Compatibility and Migration Planning

Objective:

- Prevent unsafe field changes by default.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend compatibility service;
- tests.

Dependencies:

- F2.6.

Implementation:

- Add compatibility matrix for field type changes.
- Return migration requirements for risky changes.
- Block unsafe direct changes.

Tests:

- safe changes allowed;
- unsafe changes blocked;
- migration requirements returned for risky transitions.

Documentation:

- Document field type compatibility policy.

Completion:

- Field type changes cannot silently corrupt future data.

Status:

- Completed as [F2 Field Type Compatibility](f2-field-type-compatibility.md).

### F2.8 - Expression Tree Foundation

Objective:

- Add a safe expression AST for validation rules and list filters.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend expression validator;
- tests.

Dependencies:

- F2.6.

Implementation:

- Define typed operators.
- Enforce max depth and max condition count.
- Validate field references and operator compatibility.
- Do not execute raw SQL or arbitrary code.

Tests:

- valid expression accepted;
- incompatible operator rejected;
- unknown field rejected;
- max complexity enforced.

Documentation:

- Add expression tree foundation docs.

Completion:

- Validation rules and list filters can share a safe condition model.

Status:

- Completed as [F2 Expression Tree Foundation](f2-expression-tree-foundation.md).

### F2.9 - Dependency Graph and Impact Analysis

Objective:

- Track references between configuration objects and report impact before risky changes.

Skill involvement:

- `crm-configuration-engine`;
- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- backend dependency services;
- admin API;
- frontend impact presentation.

Dependencies:

- F2.4;
- F2.6;
- F2.8.

Implementation:

- Extract dependencies from fields, layouts, views and validation rules.
- Return blockers, warnings and informational impacts.
- Prefer archive/deprecate over delete for referenced metadata.

Tests:

- dependency extraction;
- blocking dependency prevents archive;
- impact response shape.

Documentation:

- Document dependency graph and impact analysis contract.

Completion:

- Risky configuration changes produce structured impact analysis.

Status:

- Completed as [F2 Dependency Graph and Impact Analysis](f2-dependency-graph-impact-analysis.md).

### F2.10 - Draft, Validation and Publish Flow

Objective:

- Implement the safe lifecycle from draft to published runtime metadata.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend application services;
- publish run records;
- audit/events.

Dependencies:

- F2.3;
- F2.4;
- F2.9.

Implementation:

- Create draft versions.
- Validate schema, semantics, dependencies and authorization.
- Publish atomically.
- Keep published versions immutable.
- Record publish run results.

Tests:

- draft can be validated;
- invalid draft cannot publish;
- published version immutable;
- concurrent stale draft rejected;
- tenant isolation.

Documentation:

- Add lifecycle and publishing docs.

Completion:

- A supported configuration type can be safely published.

Status:

- Completed as [F2 Draft, Validation and Publish Flow](f2-draft-validation-publish-flow.md).

### F2.11 - Runtime Metadata Snapshot and API

Objective:

- Expose resolved published metadata to future runtime modules.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend runtime snapshot service;
- REST runtime API;
- cache service.

Dependencies:

- F2.10.

Implementation:

- Generate tenant-scoped runtime snapshots at publish time.
- Add version-aware cache keys.
- Add runtime metadata endpoint for module metadata.

Tests:

- runtime uses published snapshot;
- draft changes do not affect runtime;
- cache keys include tenant and version;
- cross-tenant runtime metadata isolation.

Documentation:

- Add runtime metadata API documentation.

Completion:

- Future domain modules can consume published metadata through a stable service/API.

Status:

- Completed as [F2 Runtime Metadata Snapshot and API](f2-runtime-metadata-snapshot-api.md).

### F2.12 - Admin Configuration REST API

Objective:

- Add REST endpoints for configuration administration.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend routes/controllers/requests/resources.

Dependencies:

- F2.10;
- F2.11.

Implementation:

- Add endpoints for modules, fields, layouts, views, validation, impact and publish runs.
- Keep business logic in application services.
- Use structured API errors.

Tests:

- authentication required;
- authorization required;
- tenant isolation;
- validation errors;
- stale draft conflict errors.

Documentation:

- Add admin configuration API docs.

Completion:

- Admin configuration REST API supports F2 builder needs.

Status:

- Completed as [F2 Admin Configuration REST API](f2-admin-configuration-rest-api.md).

### F2.13 - Admin Configuration Workspace Shell

Objective:

- Add the Admin Configuration workspace without exposing future CRM modules as active functionality.

Skill involvement:

- `modern-ui-ux`;
- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- frontend routes;
- shell navigation;
- admin configuration components.

Dependencies:

- F2.12.

Implementation:

- Add configuration overview.
- Show supported F2 areas only.
- Include forbidden, loading, empty and error states.

Tests:

- route renders for authorized admin;
- forbidden state accessible;
- unsupported future areas disabled or absent.

Documentation:

- Update administrator guide for implemented configuration workspace.

Completion:

- CRM Administrator can access the configuration workspace foundation.

Status:

- Completed as [F2 Admin Configuration Workspace Shell](f2-admin-configuration-workspace-shell.md).

### F2.14 - Custom Fields Builder UI

Objective:

- Add guided UI for creating and editing custom field metadata.

Skill involvement:

- `modern-ui-ux`;
- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- frontend configuration routes/components;
- API client;
- tests.

Dependencies:

- F2.12;
- F2.13.

Implementation:

- Build a field builder with technical API name, label, type, options and validation summary.
- Show preview and blockers before publish.
- Avoid raw metadata JSON editing.

Tests:

- create draft field;
- validation blockers are visible;
- protected fields cannot be edited;
- keyboard/accessibility basics.

Documentation:

- Update administrator guide for implemented field builder behavior.

Completion:

- Admin can define a custom field through a guided UI.

Status:

- Completed as [F2 Custom Fields Builder UI](f2-custom-fields-builder-ui.md).

### F2.15 - Layout and List View Metadata Foundation

Objective:

- Add foundational layout and list view metadata needed by future modules.

Skill involvement:

- `crm-configuration-engine`;
- `modern-ui-ux`;
- `crm-solution-architect`.

Files/areas:

- backend models/services;
- frontend preview components.

Dependencies:

- F2.6;
- F2.8;
- F2.12.

Implementation:

- Add layout sections and field placement metadata.
- Add list view columns, filters and sort metadata.
- Use expression AST for filters.
- Provide preview, not operational CRM record screens.

Tests:

- layout references existing fields;
- list view filters validate operator compatibility;
- dependency graph includes layout/view references.

Documentation:

- Add layout and list view foundation docs.

Completion:

- Future record pages can consume layout and list view metadata.

Status:

- Completed as [F2 Layout and List View Metadata Foundation](f2-layout-list-view-metadata-foundation.md).

### F2.16 - Audit and Business Events for Configuration Changes

Objective:

- Record audit and Business Event Ledger facts for F2 configuration lifecycle changes.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`.

Files/areas:

- backend application services;
- event registry;
- tests.

Dependencies:

- F2.10;
- F2.12.

Implementation:

- Emit events for draft, validation, publish, archive and rollback attempts.
- Audit before/after snapshots and validation blockers.
- Redact sensitive values.

Tests:

- audit tenant scope;
- event tenant scope;
- sensitive redaction;
- failed publish produces durable evidence.

Documentation:

- Add configuration audit/events docs.

Completion:

- Configuration changes produce historical evidence.

Status:

- Completed as [F2 Audit and Business Events for Configuration Changes](f2-audit-business-events-configuration-changes.md).

### F2.17 - Documentation and Acceptance Gate

Objective:

- Verify F2 exit criteria and documentation completeness.

Skill involvement:

- `crm-configuration-engine`;
- `crm-solution-architect`;
- `modern-ui-ux`.

Files/areas:

- acceptance report;
- quality gates;
- user and product docs.

Dependencies:

- F2.1-F2.16.

Implementation:

- Run full quality gate.
- Verify tenant isolation, safe publish, runtime snapshot and builder UI.
- Add acceptance report.

Tests:

- full backend suite;
- full frontend suite;
- documentation check.

Documentation:

- Add F2 acceptance report.

Completion:

- F2 accepted or returned with blocking findings.

Status:

- Completed by [F2 Acceptance Report](f2-acceptance-report.md).

## F2 Acceptance Criteria

F2 is complete when:

- configuration definitions and versions are tenant-scoped;
- draft changes do not affect runtime metadata;
- published versions are immutable;
- publish validates schema, semantics and dependencies;
- dependency impact analysis reports blockers, warnings and information;
- custom field metadata can be created and published without code changes;
- layouts and list views can reference published field metadata;
- runtime metadata snapshots are tenant-scoped and version-aware;
- admin configuration actions require server-side permissions;
- audit and Business Event Ledger facts are recorded for configuration changes;
- Admin Configuration UI follows Draft, Preview, Validate, Impact and Publish;
- no CRM domain runtime has been implemented prematurely;
- documentation is updated without fake screenshots;
- full quality gate passes.

## Risks to Watch

- Building a universal CRM record table under the name "configuration".
- Allowing raw SQL or arbitrary expressions in tenant configuration.
- Letting drafts leak into runtime behavior.
- Making published versions mutable.
- Losing tenant isolation in cache or runtime snapshots.
- Adding future domain semantics before their owner skills define them.
- Turning the builder UI into a raw metadata console.
- Implementing field value storage in a way that replaces explicit core domain tables.
- Publishing destructive changes without dependency analysis.

## Decisions Needed Before Implementation

### D1 - Custom Field Value Storage Strategy

Problem:

- F2 must support future custom fields, but F3 has not yet implemented Account, Contact or Lead records.

Options:

- Implement only metadata in F2 and defer value storage to each domain.
- Implement a controlled custom field value storage adapter for future explicit domain records.
- Use a generic record/value table for everything.

Recommendation:

- Implement metadata in F2 and define a controlled value storage contract. Add the concrete value persistence adapter only when the first core domain consumes it, unless F2 acceptance explicitly requires persistence tests with fixture entities.

Reason:

- This avoids a universal records table while preserving a clear extension point for F3.

### D2 - Core Module Target Descriptors

Problem:

- F2 precedes the first CRM domain but custom field metadata needs a target module.

Options:

- Add descriptors for future core modules as system-owned configuration targets.
- Wait until each domain creates its own descriptor.
- Let tenants create arbitrary module names now.

Recommendation:

- Add system-owned descriptors only for planned core targets needed by F2, marked as not operational until their domain phase.

Reason:

- This allows F2 to build against stable targets without implementing the future domains.

### D3 - Validation Expression Scope

Problem:

- Expression rules can become unsafe if they are too powerful too early.

Options:

- Support only field-level expressions in F2.
- Support related-record expressions in F2.
- Support arbitrary computed expressions.

Recommendation:

- Support only field-level expressions and simple user/tenant context checks in F2.

Reason:

- Related-record and workflow event context should wait until the relevant domain and workflow phases exist.

### D4 - Rollback Depth

Problem:

- Rollback can require data migration once records exist.

Options:

- Full automatic rollback in F2.
- Metadata-only rollback when no unsafe data migration is required.
- No rollback, only forward publish.

Recommendation:

- Implement rollback readiness and metadata-only rollback where safe. Block unsafe rollback with migration requirements.

Reason:

- It matches the safe publishing model without pretending all future changes are reversible.
