# F2 Architecture Baseline

F2 creates the Configuration Engine foundation for tenant-scoped, safely publishable CRM metadata.

This baseline is the technical contract for F2 implementation. It must be reviewed before starting F2.2 and updated only when an F2 task changes an architectural decision.

## Scope

F2 includes:

- configuration lifecycle;
- draft and published versions;
- configuration type registry;
- module target descriptors;
- custom field metadata;
- field type compatibility;
- expression tree foundation;
- dependency graph and impact analysis;
- layout and list view metadata foundation;
- validation rule metadata foundation;
- runtime metadata snapshots;
- admin configuration REST API;
- Admin Configuration workspace;
- audit and Business Event Ledger integration for configuration changes.

F2 does not include:

- operational Lead, Contact, Account, Campaign, Appointment, Opportunity, Quote or Contract records;
- full workflow execution;
- pipeline runtime semantics;
- dashboard query execution;
- reporting/query builder;
- import/export of configuration packages;
- real CRM record field-value storage unless a later F2 decision explicitly narrows it to a safe fixture or adapter contract;
- GraphQL;
- cross-tenant platform admin configuration console.

## Relevant Skills

- `crm-configuration-engine`: owns metadata lifecycle, validation, dependency graph, publishing, runtime snapshots and configuration mechanics.
- `crm-solution-architect`: owns tenant isolation, global architecture invariants, security, audit, Business Event Ledger and API boundaries.
- `modern-ui-ux`: owns the Admin Configuration workspace and Draft, Preview, Validate, Impact and Publish interaction model.

## Ownership

- Configuration mechanics belong to `crm-configuration-engine`.
- Tenant isolation belongs to `crm-solution-architect`.
- Configuration builder UX belongs to `modern-ui-ux`.
- Future domain semantics belong to their owning skills.

F2 may publish metadata definitions that future domains will consume. F2 must not decide future domain behavior such as Lead lifecycle, Opportunity stage semantics, Appointment availability or Campaign attribution.

## Architecture Decisions

### AD-F2-01: Separate configuration identity from versions

F2 uses a stable configuration identity with separate version records.

Reason:

- published versions must remain immutable;
- drafts must not overwrite published runtime behavior;
- history, rollback readiness and audit require durable version facts.

### AD-F2-02: Prefer typed tables for first-class metadata

F2 may use controlled JSON for expression AST, rendering options and low-frequency payload fragments.

It must use explicit columns and relations for frequently queried or constrained concepts such as definitions, versions, module targets, custom fields, dependencies and publish runs.

Reason:

- tenant isolation, constraints and dependency analysis must be reliable;
- F2 must not become an untyped universal metadata blob.

### AD-F2-03: Runtime uses published snapshots only

Future runtime modules consume resolved published snapshots, not mutable drafts or raw admin editing payloads.

Reason:

- runtime behavior must be stable;
- draft edits must be safe;
- cache invalidation can be tied to publish.

### AD-F2-04: Publishing is explicit and atomic

Publishing a configuration version must:

1. validate schema;
2. validate semantic rules;
3. validate dependencies;
4. enforce authorization;
5. check compatibility and migration requirements;
6. produce or update the runtime snapshot;
7. invalidate tenant/version-aware cache;
8. record audit and event facts.

Reason:

- F2 configuration affects future CRM behavior and must not change runtime state through ordinary draft saves.

### AD-F2-05: Use optimistic locking for draft editing

Draft updates must include a revision, version or ETag-style concurrency marker.

Reason:

- two administrators must not silently overwrite each other's configuration changes.

### AD-F2-06: F2 supports metadata first, value storage later

F2 defines custom field metadata and a future value storage contract. It does not introduce a generic CRM record table.

Reason:

- custom fields must augment explicit domain records, not replace core domain modeling.

### AD-F2-07: Core module targets are descriptors, not domain runtime

F2 may introduce system-owned descriptors for future core module targets when needed by metadata builders.

These descriptors are not operational domain implementations.

Reason:

- F2 needs stable configuration targets without prematurely implementing F3 or later domains.

### AD-F2-08: Expression rules are declarative and bounded

F2 uses a typed expression tree for validation rules and list filters.

It forbids raw SQL, arbitrary code, `eval`, unbounded nesting and unsupported operators.

Reason:

- tenant configuration must remain safe, testable and inspectable.

### AD-F2-09: REST only for F2

F2 uses REST for admin and runtime metadata APIs.

GraphQL remains out of scope until complex read projections justify it.

Reason:

- REST is sufficient for command/resource and metadata retrieval in F2.

### AD-F2-10: Admin Builder UX is guided, not raw metadata editing

The primary UI must follow:

```text
Edit
-> Preview
-> Validate
-> Impact
-> Publish
```

Raw JSON or technical payloads may exist only as secondary diagnostics for authorized users if a later task explicitly needs them.

Reason:

- CRM administrators need safe product configuration, not database administration.

## Target Data Model

F2 should add the following foundation model areas:

```text
configuration_definitions
configuration_versions
configuration_runtime_snapshots
configuration_dependencies
configuration_publish_runs
configurable_modules
custom_field_definitions
custom_field_options
layout_definitions
layout_sections
layout_fields
list_view_definitions
validation_rule_definitions
```

Common rules:

- API-facing records use UUIDs.
- Tenant-owned records include `tenant_id`.
- Technical names are stable and separate from labels.
- Published versions are immutable.
- Draft updates use optimistic locking.
- Archive/deprecate is preferred over hard delete.
- Foreign keys are explicit where relationships are stable.
- JSON columns may store controlled AST/options, not uncontrolled executable behavior.

## Configuration Classification

F2 configuration types are classified as:

- structural: module targets, custom fields and relationships;
- presentation: layouts and list views;
- policy: validation rules and future permission/visibility policies;
- reference data: configurable option lists where implemented;
- runtime snapshot: resolved metadata consumed by applications.

Classification controls:

- validation strategy;
- dependency extraction;
- publish requirements;
- cache namespace;
- audit/event metadata.

## Lifecycle Contract

Minimum lifecycle states:

- draft;
- published;
- deprecated;
- archived.

Rules:

- draft can be edited by authorized users;
- validation can be requested without publish;
- publish creates immutable published history;
- runtime snapshots are produced from published versions only;
- deprecated means no longer preferred for new runtime usage but retained for history;
- archived hides configuration from normal editing and selection while preserving history.

## Dependency and Impact Contract

Every reference between configuration objects must be traceable by technical ID.

Impact analysis must return:

- blockers;
- warnings;
- informational impacts;
- migration requirements;
- affected references.

High-risk operations requiring impact analysis:

- archive/deprecate;
- change API name;
- change field type;
- remove option values;
- remove layout field references;
- change expression references;
- publish validation rules;
- rollback to an older version.

## Runtime Snapshot Contract

Runtime snapshots are:

- tenant-scoped;
- module-scoped when applicable;
- version-aware;
- generated on publish;
- cacheable with tenant and snapshot version in the cache key;
- safe to expose through runtime metadata API according to server-side permissions.

Draft versions must never affect runtime snapshots.

## API Baseline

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

All routes must use:

- `auth:sanctum` where the route is user-specific;
- tenant context;
- active tenant membership;
- server-side F2 abilities;
- structured validation and conflict errors;
- request/correlation IDs;
- application services instead of controller business logic.

Persistence models must not be exposed directly as public API contracts.

## Permission Baseline

F2 should introduce server-side abilities for:

- viewing configuration;
- editing drafts;
- validating configuration;
- running impact analysis;
- publishing configuration;
- archiving/deprecating configuration;
- viewing publish history.

Tenant admins must not be able to:

- bypass tenant isolation;
- disable platform audit;
- grant permissions outside platform-exposed abilities;
- override protected system configuration;
- publish unsupported or unsafe metadata.

## Audit and Event Baseline

Audit at minimum:

- draft creation and update;
- validation blockers;
- impact analysis decisions;
- publish success;
- publish failure;
- archive/deprecate;
- rollback attempt;
- unsafe change blocked by compatibility policy.

Candidate events:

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

Event names must be added to `.agents/governance/business-events-registry.md` when implemented.

## Admin Configuration UX Baseline

Primary persona:

- CRM Administrator.

Primary job-to-be-done:

- safely configure CRM structure and presentation without code changes.

Primary areas:

- Configuration overview;
- Modules/targets;
- Custom Fields;
- Layouts;
- List Views;
- Validation Rules;
- Dependency/Impact Analysis;
- Publish History.

UX rules:

- use guided builder flows;
- show blockers, warnings and informational impacts separately;
- show preview before publish where feasible;
- prevent publish when validation fails;
- surface stale draft conflicts clearly;
- make protected system metadata visible but non-editable;
- avoid raw metadata JSON as the primary UI;
- keep future CRM modules clearly unavailable until implemented;
- desktop prioritizes dense configuration workflows;
- mobile supports review and lightweight actions, while complex publishing remains desktop-optimized in F2;
- all forms and tables must have accessible labels, keyboard paths and recoverable errors.

## Testing Baseline

F2 tests must prioritize:

- tenant isolation;
- server-side authorization;
- draft and published separation;
- published immutability;
- optimistic locking;
- dependency extraction;
- impact analysis blockers and warnings;
- field type compatibility;
- expression AST validation and complexity limits;
- runtime snapshot tenant/version isolation;
- cache key tenant/version isolation;
- audit and event evidence;
- UI builder loading, empty, error, forbidden, validation and publish states;
- accessibility basics for configuration forms.

No normal automated test may require live external providers.

## Documentation Baseline

Each F2 task must update development documentation when architecture changes.

User-facing documentation may describe only implemented administrator behavior. Do not document future configuration capabilities as available before the UI/API exists.

Screenshots are allowed only from stable implemented UI. No invented screenshots or mockups may appear as product evidence.

## F2.1 Completion Criteria

F2.1 is complete when:

- this architecture baseline exists;
- `docs/development/README.md` links to it;
- `docs/development/f2-implementation-plan.md` references it;
- F2 scope, exclusions, architecture decisions and acceptance criteria are explicit;
- documentation checks pass.
