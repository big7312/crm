# Campaign and Lead Management

## Purpose

This skill governs the acquisition, qualification, attribution, campaign participation,
deduplication, quality management and lifecycle of Leads and Contacts in the CRM.

It is a specialist skill and MUST remain compatible with:

- `crm-solution-architect`
- `crm-configuration-engine`

This skill does not own call-center execution, appointment scheduling, opportunity management,
territory management or generic workflow implementation. It defines the contracts those domains use.

---

## Core responsibilities

Use this skill when implementing or modifying:

- Lead acquisition
- Lead sources and providers
- Campaigns
- Campaign Members
- Inbound and outbound campaign logic
- Campaign priorities
- Campaign cost tracking
- Lead quality
- Deduplication
- Blacklists and exclusions
- Consent and channel preferences
- Lead scoring
- Lead assignment readiness
- Lead lifecycle
- Lead conversion
- Campaign attribution
- Campaign analytics foundations
- Imports and external lead ingestion

---

## Mandatory principles

### 1. Lead is not a Contact

A Lead represents a signal of interest, prospecting target, inbound request or commercial indication
that has not yet been fully normalized into the customer/contact domain.

A Contact represents a known person.

A Lead MUST NOT be used as a generic container for all people.

---

### 2. Original source is immutable

The original acquisition source MUST be stored separately from campaign participation.

Example:

- Original Source: Meta Lead Ads
- Provider: Lead Supplier A
- Original Campaign: Spring Campaign
- Later Campaign Memberships:
  - Recall July
  - Cross-sell September

The original source MUST NOT be overwritten by later campaign assignments.

---

### 3. Campaign is not Lead Source

A Campaign is a commercial/marketing initiative.

A Lead Source identifies where the lead originated.

A Provider identifies who supplied the lead, when applicable.

These concepts MUST remain independent.

---

### 4. Campaign membership is a first-class entity

A Lead or Contact can belong to multiple campaigns simultaneously or over time.

Never model campaign membership as a single `campaign_id` field on Lead or Contact.

Use a dedicated Campaign Member entity.

---

### 5. Campaign Member owns campaign-specific state

Campaign-specific status, priority, attempts, qualification, exclusion and campaign outcome
belong to Campaign Member, not to the global Lead or Contact.

---

### 6. Deduplication is configurable

Deduplication rules are tenant-configurable.

Hard-coded duplicate rules are forbidden except for technical invariants.

The engine MUST support exact, normalized and potentially fuzzy matching strategies,
depending on the configured rule.

---

### 7. Duplicate detection is not automatic destruction

Detecting a duplicate MUST NOT automatically delete or merge records.

The system MUST distinguish at least:

- duplicate
- possible duplicate
- not duplicate
- ignored duplicate
- merged

---

### 8. Campaign priority is independent from record ownership

Campaign priority determines which work should be attempted first.

Ownership determines who is responsible for a record.

Do not mix the two concepts.

---

### 9. Blacklist and consent rules are authoritative

Opt-out, blacklist and channel restrictions MUST block incompatible outbound activity.

A workflow or manual action MUST NOT bypass these rules silently.

---

### 10. Lead conversion does not destroy history

Conversion MUST preserve:

- original source
- provider
- campaign memberships
- assignment history
- activity history
- scoring history
- quality status
- business events

---

## Domain boundaries

This skill owns:

- Lead
- Lead Source
- Lead Source Provider
- Campaign
- Campaign Member
- Campaign Cost
- Lead Quality Status
- Deduplication Rule
- Duplicate Candidate / Merge Decision
- Blacklist Entry
- Consent / Communication Preference
- Lead Score / Score Rule

This skill references but does not own:

- Contact
- Account
- Opportunity
- Call Attempt
- Appointment
- Territory
- User
- Team
- Workflow

---

## Required references

Before making architectural changes, read the relevant documents in `references/`.

Minimum required:

- `domain-model.md`
- `lead-lifecycle.md`
- `campaign-model.md`
- `sources-and-attribution.md`
- `deduplication.md`
- `blacklist-consent.md`
- `scoring-and-quality.md`
- `imports-and-ingestion.md`
- `analytics-contracts.md`
- `forbidden-patterns.md`

---

## Handoff contracts

### To call-center skill

Campaign Member can be made eligible for a call queue.

The call-center domain may consume:

- campaign member
- priority
- contactability status
- next eligible attempt time
- maximum attempt policy
- blacklist status
- consent status
- assignment hints

The call-center domain MUST NOT redefine Lead Source or Campaign membership.

### To sales domain

A Lead or Contact may produce one or more Opportunities.

Opportunity creation MUST NOT alter original source or remove campaign history.

Attribution can reference one or more campaign memberships according to configured rules.

### To territory-and-scheduling

Lead or Contact address data can be consumed for territory assignment.

Territory assignment failure MUST NOT corrupt lead data.
Unresolvable addresses should be surfaced as anomalies.

---

## Implementation approach

When implementing a feature:

1. Identify whether the state belongs to Lead, Contact or Campaign Member.
2. Preserve original acquisition data.
3. Apply tenant-specific deduplication.
4. Apply blacklist and consent checks.
5. Record relevant business events.
6. Keep campaign-specific metrics on Campaign Member.
7. Avoid irreversible mutation of source and attribution data.
8. Expose configuration through the configuration engine.
9. Ensure analytics can reconstruct the funnel from events and durable records.

---

## Expected product behavior

The CRM must support both:

- classic marketing campaigns
- operational campaigns used as work lists

A campaign may exist without a call center.

A call-center queue may consume Campaign Members but is not itself a Campaign.

The CRM must support both B2B and B2C acquisition flows.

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
