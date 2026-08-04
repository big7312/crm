# AGENTS.md

## Purpose

This file defines how Codex must work inside this CRM project.

The project contains specialist skills under:

`.agents/`

and governance documents under:

`.agents/governance/`

Codex MUST use them.

---

# 1. Before Every Task

Before writing code:

1. read the user/task request;
2. identify the relevant domain;
3. read `.agents/governance/skill-routing-guide.md`;
4. read `.agents/governance/skill-ownership-matrix.md`;
5. read `.agents/governance/canonical-domain-language.md`;
6. identify the minimum required skills;
7. read the relevant `SKILL.md` files;
8. read only the relevant reference files;
9. inspect the existing codebase;
10. produce a short implementation plan before making significant architectural changes.

Do not load or apply unrelated skills mechanically.

---

# 2. Skill Routing

## Architecture

Use:

`crm-solution-architect`

when the task affects:

- architecture;
- database design;
- multi-tenancy;
- security;
- domain boundaries;
- audit;
- business events;
- cross-domain contracts.

---

## Configuration

Use:

`crm-configuration-engine`

for:

- custom modules;
- custom fields;
- layouts;
- views;
- pipelines configuration;
- statuses;
- workflow builder;
- validation rules;
- permissions configuration;
- dashboard configuration;
- templates;
- safe configuration publishing.

---

## Leads and Campaigns

Use:

`campaign-and-lead-management`

for:

- Leads;
- Lead Sources;
- Lead Providers;
- Campaigns;
- Campaign Members;
- deduplication;
- scoring;
- lead quality;
- blacklist;
- consent;
- campaign attribution.

---

## Calls and Appointments

Use:

`call-center-and-appointment`

for:

- call queue;
- CallAttempt;
- CallOutcome;
- Callback;
- click-to-call;
- operator workflow;
- appointment lifecycle;
- appointment type;
- working hours;
- capacity;
- base availability.

---

## Territory and Scheduling

Use:

`territory-and-scheduling`

for:

- geography;
- territory;
- postal codes;
- agent territory assignments;
- map;
- geocoding;
- travel time;
- route optimization;
- geographic assignment.

---

## Sales

Use:

`sales-domain`

for:

- Opportunity;
- Pipeline runtime semantics;
- Stage transitions;
- products;
- Opportunity Lines;
- Quote;
- Quote Version;
- discount approval;
- Orders;
- Contracts;
- renewals;
- commissions;
- forecast.

---

## Integrations

Use:

`crm-integration-platform`

for:

- provider adapters;
- external APIs;
- webhooks;
- external IDs;
- sync;
- mappings;
- OAuth;
- integration credentials;
- retries;
- reconciliation.

---

## UI / UX

Use:

`modern-ui-ux`

for EVERY user-facing feature.

This skill is mandatory whenever the task creates or modifies:

- screens;
- forms;
- tables;
- lists;
- navigation;
- dashboards;
- Kanban;
- timeline;
- maps;
- calendar;
- admin builders;
- mobile UI;
- interaction patterns.

UI/UX is not a final polishing step.

It must be considered while designing the feature.

---

# 3. Ownership Rule

A concept has one semantic owner.

Before adding a new entity, status, field or process, check:

`.agents/governance/skill-ownership-matrix.md`

Do not redefine a concept owned by another skill.

Example:

Bad:

`territory-and-scheduling` creates its own Appointment lifecycle.

Correct:

`territory-and-scheduling` consumes Appointment from `call-center-and-appointment`.

---

# 4. Canonical Language

Use the canonical internal names defined in:

`.agents/governance/canonical-domain-language.md`

Do not introduce synonyms casually.

Examples:

Use:

`Opportunity`

not a mixture of:

- Deal
- Affare
- SalesDeal

Use:

`Account`

internally.

The UI may display:

`Azienda`

for the Italian locale.

---

# 5. Multi-Tenant Rule

Every business-domain operation must be tenant-safe.

Never:

- query business records without tenant scope;
- trust `tenant_id` from client payload;
- share tenant configuration;
- share tenant integration credentials;
- create cache keys without tenant context;
- process background jobs without restoring tenant context.

When uncertain, use `crm-solution-architect`.

---

# 6. Configuration Rule

Do not hard-code tenant-specific configuration.

If something should be configurable by an administrator, use the Configuration Engine.

Examples:

- pipeline stages;
- loss reasons;
- call outcomes;
- appointment types;
- deduplication rules;
- scoring rules;
- workflow conditions;
- required fields.

Do not create a second configuration system inside a domain module.

---

# 7. UI / UX Rule

Every user-facing task must explicitly identify:

- persona;
- main job-to-be-done;
- primary action;
- secondary actions;
- required context;
- failure/recovery states;
- desktop behavior;
- mobile behavior where relevant.

Prefer existing global patterns.

Canonical patterns include:

- Global Search;
- Command Palette;
- Quick Create;
- Quick Edit;
- Split View;
- Context Drawer;
- Kanban;
- Timeline;
- Map View;
- Calendar View;
- Saved Views;
- Bulk Actions;
- Inline Actions;
- Approval Inbox;
- Anomaly Queue;
- Guided Wizard.

Do not invent a new interaction pattern unless existing ones are inadequate.

---

# 8. CRM Configuration UX

For risky administrator configuration, use:

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish

Do not immediately apply destructive configuration changes.

Show:

- blockers;
- warnings;
- dependencies;
- affected objects;
- migration implications.

---

# 9. Domain Logic Rule

Business rules belong in backend domain/application services.

Do not duplicate them in:

- React components;
- controllers;
- provider adapters.

Frontend validation may improve UX but backend validation remains authoritative.

---

# 10. Business Events

Use the registry:

`.agents/governance/business-events-registry.md`

Do not invent duplicate event names for the same business fact.

If a new event is needed:

1. identify the owner skill;
2. define the event semantics;
3. add it to the registry.

---

# 11. Database Rule

Prefer explicit relational models.

Do not create:

- universal record tables for unrelated core entities;
- string-based relationships;
- comma-separated IDs;
- JSON blobs as replacement for normalized domain structure.

JSON may be used for:

- metadata;
- provider payload fragments;
- flexible configuration;
- controlled custom data.

---

# 12. API Rule

REST and GraphQL must share the same domain/application services.

Do not place unique business logic inside API resolvers/controllers.

REST is preferred for:

- commands;
- CRUD/resource actions;
- integrations.

GraphQL is appropriate for:

- complex read projections;
- dashboards;
- rich related-data queries.

---

# 13. Integration Rule

External provider code must live behind adapters.

Never put provider-specific structures inside core domain models.

Examples:

3CX event
-> Integration Adapter
-> normalized call event
-> Call Center domain.

Google Maps
-> Integration Adapter
-> travel/geocode result
-> Territory domain.

---

# 14. Testing Rule

Every implementation must include appropriate tests.

Priority:

1. tenant isolation;
2. authorization;
3. domain invariants;
4. state transitions;
5. idempotency;
6. failure paths;
7. integration retry;
8. critical UI behavior.

Do not make live external API calls in normal CI tests.

---

# 15. Work Incrementally

Do not implement future roadmap phases unless explicitly required.

Follow:

`ROADMAP.md`

If a future feature affects architecture now, create only the required extension point.

Do not build speculative complexity.

---

# 16. Before Coding a New Feature

Codex should briefly state:

## Relevant Skills

Example:

- crm-solution-architect
- sales-domain
- modern-ui-ux

## Ownership

Example:

Opportunity:
sales-domain

Pipeline configuration:
crm-configuration-engine

Kanban interaction:
modern-ui-ux

## Planned Changes

- database;
- backend;
- frontend;
- tests;
- documentation.

Then proceed.

For trivial changes, this can be concise.

---

# 17. Definition of Done

A task is complete only when:

- domain ownership is respected;
- tenant isolation is preserved;
- permissions are enforced server-side;
- relevant tests pass;
- UI follows modern-ui-ux patterns;
- errors are handled;
- audit/events are added when required;
- configuration is not unnecessarily hard-coded;
- documentation is updated when architecture changes;
- no unrelated roadmap scope is implemented.

---

# 18. When Requirements Are Ambiguous

Do not silently invent major business rules.

Prefer:

1. inspect existing configuration and skills;
2. use the safest architecture;
3. document the assumption;
4. ask for clarification only when the decision materially affects product behavior.

---

# 19. First Project Phase

The current starting phase is:

`F0 — Project Foundation`

from `ROADMAP.md`.

Do not begin building CRM business modules until F0 foundations have been reviewed and accepted.
