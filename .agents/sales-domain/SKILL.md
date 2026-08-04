# Sales Domain

## Purpose

This skill governs the commercial sales domain of the CRM:

Opportunity
-> Pipeline
-> Products
-> Quote
-> Approval
-> Contract / Order
-> Renewal
-> Commission

It is designed for a configurable, multi-tenant CRM supporting both B2B and B2C sales processes.

It is a specialist skill and MUST remain compatible with:

- `crm-solution-architect`
- `crm-configuration-engine`
- `campaign-and-lead-management`
- `call-center-and-appointment`
- `territory-and-scheduling`

It does not own lead acquisition, call queues, appointment availability, territory matching,
generic workflow infrastructure, accounting, electronic invoicing, or external ERP logic.

---

## Core responsibilities

Use this skill when implementing or modifying:

- Opportunities;
- multiple opportunities per Lead, Contact or Account;
- pipeline definitions and stage behavior;
- grid and Kanban pipeline projections;
- mandatory fields by stage;
- sales stage transitions;
- probability;
- weighted pipeline;
- forecast;
- expected, quoted and closed value;
- products and opportunity product lines;
- price lists;
- discounts;
- custom prices;
- competitors;
- loss reasons;
- quotes;
- quote versions;
- quote lines;
- discount approvals;
- configurable PDF templates;
- quote acceptance;
- orders;
- contracts;
- recurring contracts;
- renewals;
- commissions;
- sales targets and forecast contracts;
- handoff to billing/invoicing integrations;
- sales analytics and business events.

---

## Mandatory principles

### 1. Opportunity is a first-class business initiative

An Opportunity represents one concrete commercial initiative.

A customer may have multiple Opportunities simultaneously.

Never use Account or Contact status as a substitute for Opportunity.

---

### 2. Opportunity creation is explicit

In the current product scope, Opportunity creation is manual.

Appointments, qualification or other events may suggest or enable Opportunity creation,
but MUST NOT automatically create one unless explicitly configured by an administrator.

---

### 3. A new commercial initiative creates a new Opportunity

Do not reuse an old won/lost Opportunity to represent a new sale.

Cross-sell, upsell, renewal or a new request should create a new Opportunity or a dedicated Renewal Opportunity according to configured policy.

---

### 4. Pipeline, stage and workflow are different concepts

Pipeline defines the ordered commercial stages.

Stage represents the current commercial position.

State machine / Blueprint controls permitted transitions.

Workflow reacts to events and conditions.

Do not merge these concepts.

---

### 5. Stage semantics must be stable

Tenant labels may be configurable, but stable semantic categories are required for reporting.

Examples:

- open
- proposal
- negotiation
- won
- lost
- on_hold

Do not calculate global analytics exclusively from arbitrary labels.

---

### 6. Mandatory fields by stage are configuration

Stage entry/exit requirements must be declarative and configurable.

They must be enforced server-side.

UI hints are not sufficient.

---

### 7. Expected, quoted and closed values are distinct

The CRM must distinguish at least:

- expected value;
- quoted value;
- closed value.

Never overwrite one with another.

---

### 8. Products in Opportunity use line items

Products/services related to an Opportunity must be represented by Opportunity Lines.

Do not create boolean product fields or comma-separated product lists.

---

### 9. Quote and Quote Version are different

A Quote is the commercial document identity.

A Quote Version represents a specific immutable commercial revision.

Never overwrite an issued quote version to create a new revision.

---

### 10. Issued commercial documents are immutable

After issuance, commercially relevant values must not be silently changed.

Corrections create a new version or an explicit controlled amendment.

---

### 11. Quote acceptance must identify the accepted version

When a Quote is accepted, the exact version and its lines must remain identifiable.

Do not infer acceptance from the latest mutable version.

---

### 12. Discount approval is rule-driven

Discount approval may depend on:

- discount percentage;
- discount amount;
- margin;
- product;
- user role;
- business unit;
- total quote value.

Approval policy belongs to configuration.

---

### 13. Lost Opportunities require structured reason

For a lost Opportunity, Loss Reason is mandatory when configured as required.

Loss reasons are tenant-configurable structured values.

Free-text detail may supplement but not replace the structured reason.

---

### 14. Competitor is optional and structured

Competitor information is optional.

When present, prefer a structured competitor reference or controlled value plus notes.

---

### 15. Forecast must be reproducible

Forecast calculations must be based on durable fields and dated snapshots/events where necessary.

Never calculate historical forecast accuracy using only today's current Opportunity values.

---

### 16. Commission is not a simple percentage field on Opportunity

Commission may depend on:

- salesperson;
- team;
- product;
- margin;
- revenue;
- thresholds;
- payment/contract state;
- split participants.

Use Commission Plan and Commission Entry structures.

---

### 17. Billing and SDI remain external domains

Sales produces commercial documents and billing-ready data.

Electronic invoicing, SDI transmission and accounting remain integration/external-system concerns.

The CRM may integrate with providers such as FattureInCloud through `crm-integration-platform`.

---

### 18. Auditability is mandatory

Commercial changes such as:

- stage;
- amount;
- probability;
- expected close date;
- quote issuance;
- discount approval;
- win/loss;
- contract creation;

must remain auditable.

---

## Domain boundaries

This skill owns:

- Opportunity
- Opportunity Line
- Pipeline
- Pipeline Stage semantics
- Competitor
- Loss Reason
- Product commercial usage
- Price List commercial usage
- Quote
- Quote Version
- Quote Line
- Discount Approval
- Sales Order
- Contract
- Contract Line
- Renewal
- Commission Plan
- Commission Rule
- Commission Entry
- Forecast sales facts

This skill references but does not own:

- Lead
- Contact
- Account
- Campaign
- Campaign Member
- Appointment
- Territory
- User
- Team
- generic workflow engine
- accounting invoice
- external ERP
- payment gateway

---

## Product phases

### Phase 1

Required:

- manual Opportunity creation;
- multiple Opportunities per Lead/Contact/Account;
- configurable pipelines;
- grid and Kanban views;
- configurable stage required fields;
- transition controls;
- probability;
- expected value;
- quoted value;
- closed value;
- forecast;
- optional competitor;
- required configurable loss reason;
- multiple products per Opportunity;
- Quote module;
- Quote versions;
- Quote lines;
- discount approval;
- PDF generation from configurable templates;
- Quote -> Order/Contract conversion;
- renewals/recurrence foundations;
- commission calculation foundations;
- sales analytics.

### Phase 2

Add:

- quantities;
- price lists;
- custom prices;
- advanced discounts;
- margins at line level;
- advanced approval matrices;
- richer contract recurrence;
- ERP/product synchronization.

### Phase 3

Add:

- electronic signature;
- advanced renewal automation;
- advanced commissions;
- contract document workflows;
- billing/SDI integrations through connectors.

---

## Required references

Before implementing this domain, read the relevant files in `references/`.

Minimum required:

- `domain-model.md`
- `opportunity-lifecycle.md`
- `pipeline-and-stages.md`
- `products-and-lines.md`
- `quotes-and-versioning.md`
- `discount-approvals.md`
- `orders-contracts-renewals.md`
- `commissions.md`
- `forecasting.md`
- `analytics-contracts.md`
- `business-events.md`
- `configuration-contracts.md`
- `security-and-permissions.md`
- `testing-strategy.md`
- `forbidden-patterns.md`

---

## Handoff contracts

### From campaign-and-lead-management

Opportunity may reference acquisition context:

- Lead;
- Contact;
- Account;
- originating Campaign Member;
- original source attribution references.

Creating an Opportunity MUST NOT rewrite Lead source or campaign history.

### From call-center-and-appointment

A completed Appointment may:

- suggest Opportunity creation;
- provide appointment outcome;
- provide assigned agent;
- preserve campaign/subject references.

Opportunity creation remains explicit unless automation is configured.

### From territory-and-scheduling

Opportunity may consume territory/business-zone information for:

- ownership rules;
- analytics;
- sales segmentation.

Territory does not become Opportunity ownership automatically unless configured.

### To crm-integration-platform

Sales may publish:

- accepted quote;
- order;
- contract;
- billing-ready customer data;
- product lines;
- amounts;
- tax-ready references where configured.

External ERP/invoicing connectors own synchronization details.

---

## Implementation workflow

When implementing a sales feature:

1. Identify the commercial entity and tenant.
2. Preserve explicit relationships to Contact/Account/Lead.
3. Apply pipeline configuration through the configuration engine.
4. Validate stage transition server-side.
5. Apply mandatory fields for the target stage.
6. Keep financial values semantically separate.
7. Use line entities for products/services.
8. Version issued Quotes rather than overwriting them.
9. Run approval rules before controlled discounts/actions.
10. Preserve accepted Quote Version.
11. Emit business events.
12. Maintain audit trail.
13. Keep reporting facts reproducible.
14. Do not bypass permissions or tenant scope.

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
