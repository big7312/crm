# PROJECT.md

## Project Name

Configurable Multi-Tenant CRM / Revenue Operations Platform

---

## Product Vision

Build a modern, configurable, multi-tenant CRM that supports both B2B and B2C sales processes.

The platform must support:

- Lead and Contact management;
- Accounts / Companies;
- Campaign management;
- call-center and inside-sales workflows;
- appointment booking;
- territory and geographic assignment;
- sales pipelines;
- opportunities;
- products;
- quotes;
- orders;
- contracts;
- commissions;
- integrations;
- analytics and dashboards;
- mobile sales workflows;
- future AI capabilities.

The call-center module is optional.

The same platform must work for:

- traditional sales teams;
- inside-sales teams;
- outbound call-center teams;
- appointment-setting teams;
- field sales agents;
- marketing teams;
- backoffice;
- management.

---

## Core Business Flow

The canonical business flow is:

Campaign
-> Lead / Contact
-> Contact Attempts
-> Qualification
-> Appointment
-> Assignment
-> Visit Outcome
-> Opportunity
-> Quote
-> Contract / Order
-> Customer Lifecycle

Not every tenant must use every step.

The CRM must remain configurable enough to support simpler processes.

---

## Product Principles

### 1. Multi-Tenant by Design

The application is a SaaS multi-tenant platform.

Every tenant must have isolated:

- data;
- users;
- teams;
- configuration;
- workflows;
- pipelines;
- integrations;
- files;
- audit history;
- dashboards.

No domain query may accidentally cross tenant boundaries.

---

### 2. Core Domain + Metadata Configuration

The CRM must use a hybrid architecture.

Core entities remain explicit domain entities:

- Lead
- Contact
- Account
- Campaign
- CampaignMember
- CallAttempt
- Appointment
- Territory
- Opportunity
- Product
- Quote
- QuoteVersion
- SalesOrder
- Contract
- User
- Team

Tenant administrators may configure:

- custom modules;
- custom fields;
- layouts;
- views;
- pipelines;
- stages;
- statuses;
- workflows;
- validation rules;
- roles;
- permission sets;
- dashboards;
- templates;
- call outcomes;
- appointment types;
- scoring rules;
- deduplication rules.

Do not implement the CRM as one generic universal record table.

---

### 3. Process-First UX

The CRM must not feel like a traditional module-only CRM.

The application should expose role-oriented workspaces.

Examples:

#### Call Center Operator / Inside Sales

Next Contact
-> Call
-> Outcome
-> Callback / Appointment
-> Next Contact

#### Sales Agent

Today
-> Agenda
-> Map
-> Appointment
-> Customer
-> Outcome / Follow-up

#### Sales Manager

Pipeline
-> Forecast
-> Team
-> Stalled Opportunities
-> Intervention

#### Marketing

Campaigns
-> Funnel
-> Lead Quality
-> CAC
-> ROI

#### CRM Administrator

Configuration
-> Preview
-> Validation
-> Impact Analysis
-> Publish

UI/UX quality is a first-class project requirement.

Every user-facing feature must use the `modern-ui-ux` skill.

---

## Canonical Domain Language

Internal domain names use English canonical terminology.

Use:

- Lead
- Contact
- Account
- Campaign
- CampaignMember
- CallAttempt
- Callback
- Appointment
- Territory
- Opportunity
- OpportunityLine
- Product
- Quote
- QuoteVersion
- QuoteLine
- SalesOrder
- Contract
- CommissionEntry
- IntegrationProvider
- IntegrationConnection

Reserved meanings:

- status = lifecycle classification;
- stage = position in a pipeline;
- state = state-machine state;
- outcome = result of an activity;
- type = structural subtype;
- category = grouping/classification;
- owner = responsible user;
- assignee = user responsible for executing an activity;
- source = acquisition origin;
- provider = external supplier/system.

UI labels may be localized.

Internal code must remain canonical.

---

## Initial Technology Stack

### Backend

PHP with Laravel.

Responsibilities:

- domain logic;
- application services;
- REST API;
- GraphQL API;
- authentication;
- authorization;
- workflows;
- queue jobs;
- integrations;
- audit;
- events.

---

### Frontend

React + TypeScript.

Use a component-based architecture.

Frontend must not duplicate backend business rules.

The frontend is responsible for:

- presentation;
- interaction;
- local UI state;
- accessibility;
- optimistic UI only where safe.

---

### Database

PostgreSQL.

Use PostGIS for geographic capabilities.

Reasons:

- relational integrity;
- advanced JSON support;
- spatial queries;
- geographic indexing;
- future routing/geospatial requirements;
- strong reporting capabilities.

---

### Cache / Queue

Redis.

Use for:

- cache;
- queue jobs;
- temporary locks;
- queue item claims;
- rate limiting;
- distributed coordination where needed.

---

### API

REST is the primary command/resource API.

GraphQL may be used for:

- rich read queries;
- complex UI projections;
- dashboards;
- deeply related views.

REST and GraphQL must use the same application/domain services.

---

### Mobile

Flutter.

Mobile development is not part of the first foundation phase.

The architecture must remain API-first to allow later mobile development.

---

### Object Storage

Use S3-compatible object storage.

Use for:

- attachments;
- generated PDFs;
- documents;
- future recordings;
- imported files;
- exports.

Storage paths must be tenant-aware.

---

### Realtime

Use WebSocket or Server-Sent Events only when required.

Possible use cases:

- operator queue updates;
- appointment availability;
- notifications;
- job status;
- live dashboards.

Do not introduce realtime complexity before a real requirement exists.

---

## Architectural Rules

### Tenant Scope

Every business-domain table must be tenant-aware unless it is explicitly global reference data.

Tenant identity must come from trusted authentication/application context.

Never trust a client-provided tenant ID.

---

### Domain Logic

Business logic must live in domain/application services.

Do not place business logic primarily in:

- controllers;
- frontend components;
- provider adapters;
- database triggers.

---

### Business Events

Use a Business Event Ledger for meaningful lifecycle events.

Examples:

- LeadCreated
- CampaignMemberAdded
- CallEnded
- AppointmentCompleted
- OpportunityCreated
- QuoteAccepted
- ContractActivated

Do not implement full event sourcing.

Operational tables remain authoritative for current state.

---

### Audit

Audit important changes:

- ownership;
- configuration;
- permissions;
- exports;
- stage changes;
- commercial values;
- quote issuance;
- contracts;
- integration configuration.

---

### Soft Delete

Use soft delete where historical recovery or auditability requires it.

Hard deletion must be explicit and justified.

---

### Configuration

Configuration must be:

- tenant-scoped;
- versioned where relevant;
- dependency-aware;
- safely publishable.

Risky configuration should follow:

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish

---

### Integrations

External providers must be isolated behind adapters.

Business domains must not depend directly on:

- 3CX;
- Google APIs;
- Microsoft APIs;
- Shopify;
- WordPress;
- FattureInCloud;
- ERP-specific schemas.

---

## Security

Security is mandatory from the beginning.

Required principles:

- tenant isolation;
- server-side authorization;
- RBAC;
- team hierarchy;
- audit;
- encrypted integration secrets;
- secure webhook validation;
- input validation;
- rate limiting;
- CSRF/XSS/SQL injection protections;
- secure file handling.

Later phases:

- MFA;
- SSO;
- field-level permissions.

---

## GDPR

The project must support GDPR requirements.

Minimum requirements:

- consent management;
- opt-out;
- blacklist;
- retention policy;
- anonymization;
- export control;
- audit;
- configurable data retention.

Consent and blacklist rules must be enforced by business services.

---

## Testing

Use automated tests from the beginning.

Backend:

- Pest or PHPUnit.

Frontend:

- unit/component tests;
- interaction tests.

Testing priorities:

1. tenant isolation;
2. domain invariants;
3. authorization;
4. state transitions;
5. idempotency;
6. workflows;
7. API contracts;
8. integration failures;
9. critical UX flows.

External providers must be mocked in normal automated test runs.

---

## Development Philosophy

Prefer small, reviewable increments.

Each task should:

1. identify the relevant skills;
2. define domain ownership;
3. implement the minimum complete slice;
4. add tests;
5. update documentation;
6. avoid speculative future complexity.

Do not build future phases unless required by the current roadmap item.

---

## Skill System

Project skills are located under:

`.agents/`

Available skills:

- crm-solution-architect
- crm-configuration-engine
- campaign-and-lead-management
- call-center-and-appointment
- territory-and-scheduling
- sales-domain
- crm-integration-platform
- modern-ui-ux

Governance is under:

`.agents/governance/`

Always consult the governance files before making architectural changes.
