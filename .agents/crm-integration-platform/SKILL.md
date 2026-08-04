# CRM Integration Platform

## Purpose

This skill governs the architecture and implementation of external integrations for the CRM.

It provides a common platform for:

- telephony providers;
- ERP systems;
- billing/invoicing systems;
- CMS and websites;
- e-commerce platforms;
- calendar providers;
- marketing platforms;
- automation platforms;
- signature providers;
- custom APIs;
- inbound and outbound webhooks.

It is a specialist skill and MUST remain compatible with:

- `crm-solution-architect`
- `crm-configuration-engine`
- `campaign-and-lead-management`
- `call-center-and-appointment`
- `territory-and-scheduling`
- `sales-domain`

This skill does not own the business semantics of Leads, Calls, Appointments, Territories,
Opportunities, Quotes, Contracts or Campaigns.

It defines how external systems connect to those domains safely and consistently.

---

## Core responsibilities

Use this skill when implementing or modifying:

- integration provider registry;
- integration connections;
- tenant-scoped credentials;
- OAuth;
- API keys;
- webhook secrets;
- provider adapters;
- connector capabilities;
- inbound synchronization;
- outbound synchronization;
- field mapping;
- object mapping;
- value mapping;
- external IDs;
- idempotency;
- retries;
- rate limiting;
- backoff;
- sync jobs;
- async jobs;
- webhook ingestion;
- webhook subscriptions;
- polling;
- incremental sync;
- reconciliation;
- import/export;
- integration logs;
- integration errors;
- dead-letter handling;
- observability;
- connector health;
- API versioning;
- connector configuration UI contracts;
- integration testing;
- future internal connector SDK.

---

## Mandatory principles

### 1. Business domains must not depend directly on providers

Core domain services MUST NOT contain provider-specific logic such as:

- 3CX status names;
- Shopify object structures;
- FattureInCloud payload formats;
- Microsoft Graph-specific identifiers;
- Google Calendar response shapes.

Use provider adapters.

---

### 2. Integration Connection is a first-class entity

Each tenant/provider connection must be represented explicitly.

An Integration Connection should include:

- provider;
- tenant;
- connection status;
- authentication type;
- credentials reference;
- configuration;
- capabilities;
- health state;
- created/updated timestamps.

Do not scatter provider credentials across environment variables or arbitrary tenant settings.

---

### 3. Credentials are secrets

Secrets must:

- never be logged;
- never be returned to normal API clients after storage;
- be encrypted at rest;
- be access-controlled;
- support rotation;
- support revocation.

Store references or encrypted secret material, never plaintext in logs/audit snapshots.

---

### 4. External IDs are scoped

External identifiers must be scoped by:

- tenant;
- provider;
- connection;
- entity/object type.

Never use an external ID as the CRM primary key.

---

### 5. Synchronization must be idempotent

The same external event or sync page may be processed more than once.

Processing must not create uncontrolled duplicates.

Use:

- event IDs;
- idempotency keys;
- external IDs;
- version/cursor information;
- deduplication keys.

---

### 6. Webhook delivery is at-least-once by default

Assume duplicate delivery, delayed delivery and out-of-order delivery.

Webhook handlers must be:

- idempotent;
- retry-safe;
- authenticated;
- observable.

---

### 7. Inbound data must pass through domain services

External integrations MUST NOT write arbitrary database rows directly.

Inbound payloads must be normalized and passed to the appropriate domain/application service.

This ensures:

- validation;
- tenant scope;
- permissions/policies;
- deduplication;
- consent;
- workflows;
- business events;
- audit.

---

### 8. Outbound sync must use stable integration events or jobs

Do not scatter provider API calls inside unrelated request handlers.

Prefer:

business event
-> integration rule
-> sync job
-> provider adapter

or explicit user-requested integration actions.

---

### 9. Mapping is configuration

Field, object and value mappings should be configurable where appropriate.

Do not hard-code tenant-specific mappings in adapter code.

Provider adapters define capabilities and canonical provider fields.
Tenant mappings define how those map to CRM configuration.

---

### 10. Canonical CRM models remain authoritative

Provider payloads are not the domain model.

Normalize external data into CRM concepts.

Never make the internal schema mirror a specific provider.

---

### 11. Sync direction must be explicit

Each mapping/integration flow must declare direction:

- inbound;
- outbound;
- bidirectional.

Avoid accidental feedback loops.

---

### 12. Conflict policy must be explicit

Bidirectional synchronization must define what happens when both sides change.

Possible strategies:

- CRM wins;
- external wins;
- most recent wins;
- field-specific ownership;
- manual resolution.

Never resolve conflicts implicitly.

---

### 13. Integration failures must not silently disappear

Persist enough structured information to diagnose:

- provider;
- connection;
- operation;
- entity;
- external ID;
- request correlation;
- error category;
- retry state;
- last error;
- timestamps.

Do not expose secrets in error payloads.

---

### 14. Retry policy depends on error category

Differentiate:

- validation error;
- authentication error;
- authorization error;
- rate limit;
- transient provider error;
- network error;
- permanent not found;
- conflict.

Do not retry permanent errors forever.

---

### 15. Rate limits are provider capabilities

Adapters must expose provider limitations where relevant.

Use throttling, queueing and backoff.

Do not let bulk sync overwhelm provider or CRM.

---

### 16. Reconciliation is required for important integrations

For critical bidirectional or financial integrations, support reconciliation.

Examples:

- CRM Order exists but ERP sync failed;
- external invoice exists but local link missing;
- calendar event deleted externally;
- webhook missed.

Do not assume webhooks guarantee perfect consistency.

---

### 17. Integration health is visible

Administrators should be able to see:

- connected/disconnected;
- auth expired;
- last successful sync;
- last error;
- queue backlog;
- webhook state;
- rate-limit state;
- objects synced.

---

### 18. Integration configuration is tenant-scoped

Each tenant owns its connections, mappings, credentials and sync rules.

No cross-tenant connector state leakage is allowed.

---

### 19. Integration framework must be extensible

The first connectors must use the same adapter and capability contracts expected for future connectors.

Do not create a one-off architecture for 3CX or FattureInCloud.

---

### 20. Marketplace is not Phase 1

Phase 1 uses an internal Provider Registry.

Later phases may introduce:

- connector SDK;
- plugin packaging;
- marketplace.

Do not build marketplace complexity prematurely.

---

## Domain boundaries

This skill owns:

- Integration Provider
- Integration Connection
- Integration Credential Reference
- Integration Capability
- Object Mapping
- Field Mapping
- Value Mapping
- External Record Link
- Sync Rule
- Sync Cursor
- Sync Job
- Sync Run
- Integration Event Receipt
- Webhook Endpoint
- Webhook Subscription
- Integration Error
- Reconciliation Issue
- Provider Adapter contract
- Provider Registry

This skill references but does not own:

- Lead
- Contact
- Account
- Campaign
- Call Attempt
- Appointment
- Territory
- Opportunity
- Product
- Quote
- Order
- Contract
- Invoice business/accounting domain
- User
- Team

---

## Product phases

### Phase 1

Framework:

- Provider Registry;
- tenant Integration Connections;
- secure credentials;
- adapter interfaces;
- inbound/outbound API integration;
- webhook ingestion;
- object/field mapping;
- external IDs;
- idempotency;
- sync jobs;
- retry/error handling;
- audit/logging;
- connection health;
- public CRM APIs;
- 3CX adapter support;
- ERP integration contract;
- invoicing connector contract.

### Phase 2

Add:

- asynchronous queue platform where not already present;
- WordPress connector;
- Shopify connector;
- advanced mapping UI;
- scheduled polling;
- reconciliation dashboard;
- richer ERP synchronization;
- connector health alerts.

### Phase 3

Add:

- Google Calendar;
- Microsoft 365;
- n8n / Make / Zapier integration contracts;
- signature providers;
- FattureInCloud/SDI production connectors;
- internal Connector SDK;
- connector packaging.

### Phase 4

Add:

- Meta Ads;
- Google Ads;
- SSO-related provider integrations where applicable;
- potential marketplace governance.

---

## Required references

Before implementing integrations, read the relevant files in `references/`.

Minimum required:

- `domain-model.md`
- `provider-adapter-contract.md`
- `connections-and-secrets.md`
- `external-identifiers.md`
- `mapping-engine.md`
- `sync-engine.md`
- `webhooks.md`
- `idempotency-and-retries.md`
- `errors-and-reconciliation.md`
- `observability-and-health.md`
- `public-api-contracts.md`
- `connector-sdk-principles.md`
- `configuration-contracts.md`
- `security.md`
- `testing-strategy.md`
- `forbidden-patterns.md`

---

## Handoff contracts

### With campaign-and-lead-management

Integrations may create/import:

- Leads;
- Campaign Members;
- source/provider metadata.

Inbound acquisition must use lead ingestion/domain services and deduplication.

### With call-center-and-appointment

Telephony adapters supply technical events.

The call-center domain owns:

- Call Attempt;
- technical/business state;
- outcomes;
- appointment booking.

Integration platform owns transport, authentication, normalization and provider connectivity.

### With territory-and-scheduling

Map/geocoding providers supply:

- normalized addresses;
- coordinates;
- distance/travel metrics.

Territory domain owns geographic interpretation.

### With sales-domain

ERP, billing and signature integrations may consume/publish:

- Products;
- Quotes;
- Orders;
- Contracts;
- billing-ready data.

Sales domain owns commercial semantics.

---

## Implementation workflow

When implementing a connector:

1. Register or identify Provider.
2. Declare capabilities.
3. Create tenant-scoped Integration Connection.
4. Configure authentication securely.
5. Define canonical objects/events.
6. Define object/field/value mappings.
7. Define sync direction.
8. Define conflict policy.
9. Define external-ID strategy.
10. Implement Provider Adapter.
11. Implement idempotent inbound/outbound jobs.
12. Configure webhook or polling.
13. Categorize errors and retries.
14. Emit integration metrics/logs.
15. Add reconciliation strategy when critical.
16. Test tenant isolation.
17. Test duplicate/out-of-order events.
18. Never bypass domain/application services.

## Governance and absolute ownership

This skill has absolute ownership only over its declared specialist domain.

Before adding any concept, check:

- `.agents/governance/skill-ownership-matrix.md`
- `.agents/governance/canonical-domain-language.md`
- `.agents/governance/cross-skill-contracts.md`
- `references/cross-skill-boundaries.md`

UI/UX behavior is governed by `modern-ui-ux`.
Generic configuration mechanics are governed by `crm-configuration-engine`.
External transport/sync is governed by `crm-integration-platform`.

## UI/UX ownership

Business intent and backend facts belong to this skill.
Interaction design, responsive behavior, visual hierarchy and reusable frontend patterns belong to `modern-ui-ux`.

Before implementing user-facing screens, read the relevant `modern-ui-ux` references.

## Refactoring status

This skill participates in the cross-skill governance model.

When documentation in this skill conflicts with `.agents/governance/`,
resolve the conflict by:
1. absolute ownership matrix;
2. canonical language;
3. owner skill semantic contract;
4. architecture invariants.
