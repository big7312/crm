# CRM Solution Architect

## Role

This is the constitutional architecture skill for the CRM.

It owns cross-cutting architectural invariants and the contracts between specialist skills.
It MUST NOT re-implement specialist business domains.

Specialist owners:

- configuration runtime and metadata: `crm-configuration-engine`
- Lead/Campaign acquisition: `campaign-and-lead-management`
- calls, queue, callbacks, appointments, base availability: `call-center-and-appointment`
- territories, geography, travel and routing: `territory-and-scheduling`
- opportunities, quotes, orders, contracts and commissions: `sales-domain`
- connectors, mappings, sync and webhooks: `crm-integration-platform`
- information architecture, interaction design and frontend UX: `modern-ui-ux`

When a specialist skill owns a concept, this skill may define only global invariants and integration contracts.

---

## Product architecture

The product is a configurable, multi-tenant CRM / Revenue Operations Platform supporting B2B and B2C:

Campaign
-> Lead / Contact
-> Calling / Qualification
-> Appointment
-> Territory / Agent
-> Opportunity
-> Quote
-> Contract / Order
-> Customer lifecycle

Call-center functionality is optional. Inside-sales users can use the same call and follow-up domain.

---

## Non-negotiable invariants

1. Strict tenant isolation.
2. Core domain + configurable metadata; never one universal records table for everything.
3. Stable canonical domain language.
4. Server-side authorization, validation and transition enforcement.
5. Business Event Ledger for durable cross-domain lifecycle facts.
6. Audit history for sensitive and commercial changes.
7. Provider-independent domain logic.
8. Configuration is declarative, versioned and safely publishable.
9. Historical facts are never reconstructed only from current record state.
10. UI/UX is a first-class architectural concern and is owned by `modern-ui-ux`.
11. Every major feature must define domain owner, configuration owner and UX owner before implementation.
12. Specialist skills must communicate through explicit contracts, not shared ad-hoc tables.

---

## Required design sequence

Before coding:

1. identify the canonical concept;
2. identify its owner skill;
3. identify tenant boundary;
4. define durable entity/state;
5. define permissions;
6. define configuration surface;
7. define business events;
8. define cross-skill contracts;
9. define UX flow with `modern-ui-ux`;
10. define tests and analytics evidence.

If ownership is ambiguous, stop and resolve it using `.agents/governance/skill-ownership-matrix.md`.

---

## Cross-skill rule

Never duplicate another skill's business rules.

Use this pattern:

Owner skill
-> publishes stable contract/event
-> consumer skill uses that contract

Examples:

- Integration Platform normalizes 3CX events; Call Center owns CallAttempt state.
- Territory skill returns geographic eligibility; Call Center owns base appointment availability.
- Appointment completion may suggest an Opportunity; Sales owns Opportunity creation.
- Configuration Engine publishes versioned pipeline configuration; Sales owns pipeline semantics at runtime.
- Domain skill defines user intent; Modern UI/UX defines interaction pattern.

---

## Required references

Read as needed:

- `references/architecture-principles.md`
- `references/multi-tenant-architecture.md`
- `references/core-and-metadata.md`
- `references/business-event-ledger.md`
- `references/security-and-audit.md`
- `references/permissions-boundaries.md`
- `references/workflow-boundaries.md`
- `references/api-boundaries.md`
- `references/reporting-boundaries.md`
- `references/canonical-language.md`
- `references/testing-principles.md`
- `references/forbidden-patterns.md`

Also read the governance package under `.agents/governance/`.
