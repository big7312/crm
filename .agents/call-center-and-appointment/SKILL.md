# Call Center and Appointment

## Purpose

This skill governs operational calling workflows and appointment booking in the CRM.

It supports both:

- structured call-center teams;
- inside-sales users who make calls without operating in a traditional call center.

It is a specialist skill and MUST remain compatible with:

- `crm-solution-architect`
- `crm-configuration-engine`
- `campaign-and-lead-management`

It does not own campaign attribution, territory modeling, opportunity pipelines,
quote management or generic CRM workflow infrastructure.

---

## Core responsibilities

Use this skill when implementing or modifying:

- operator workspace;
- automatic work queues;
- click-to-call;
- telephony provider integration;
- 3CX integration contracts;
- call events;
- call attempts;
- call outcomes;
- callback scheduling;
- retry policies;
- maximum call attempts;
- minimum retry intervals;
- operator performance facts;
- appointment creation;
- appointment types;
- appointment statuses;
- appointment duration;
- agent calendars;
- availability;
- working hours;
- absence and time-off;
- daily capacity;
- appointment buffers;
- appointment reminders;
- cancellation and rescheduling;
- no-show and visit outcome;
- re-entry into call queue after cancellation;
- handoff toward territory and sales domains.

---

## Mandatory principles

### 1. Call execution is not Campaign

Campaign determines why a subject is being worked.

The call-center domain determines how and when the subject is contacted.

A Campaign MUST NOT be used as the queue implementation.

---

### 2. Call Attempt is a first-class entity

Every actual dialing attempt must be represented by a durable Call Attempt.

Do not store only:

- last call date;
- attempt count;
- final outcome.

Those may be cached projections, but the individual attempt history must remain available.

---

### 3. Technical status and business outcome are different

Examples of technical status:

- initiated
- ringing
- answered
- busy
- failed
- no_answer
- disconnected

Examples of business outcome:

- interested
- not interested
- callback
- appointment booked
- wrong number
- unreachable

Never mix provider call status with operator-selected business outcome.

---

### 4. Telephony provider events are authoritative for technical facts

Duration, answered time and provider call IDs should come from provider events when available.

The operator should not manually enter technical facts that the telephony platform can provide.

---

### 5. Business outcomes remain operator-controlled

In the initial product phase, call outcomes are manually classified by the operator.

AI may suggest classifications in future phases but must not silently overwrite them.

---

### 6. Outcomes are tenant-configurable

Tenants must be able to configure:

- outcome labels;
- semantic category;
- whether callback is required;
- whether callback time is mandatory;
- whether appointment booking is allowed/required;
- whether subject becomes temporarily or permanently ineligible;
- whether the campaign member is completed.

UI labels may vary, but internal semantic categories must remain stable enough for automation and reporting.

---

### 7. Retry eligibility is computed

A subject is callable only when all relevant rules permit it.

Eligibility may depend on:

- campaign state;
- campaign priority;
- blacklist;
- consent;
- max attempts;
- minimum retry interval;
- callback schedule;
- existing active appointment;
- current assignment;
- operator access;
- configured working time;
- temporary suspension.

Do not duplicate this logic in UI and backend.

---

### 8. Callback is not just a note

A callback is a structured scheduling object or structured call-attempt follow-up state.

It must contain at least:

- subject/campaign member;
- assigned operator;
- due date/time or permitted window;
- originating outcome;
- status.

---

### 9. Appointment is a first-class entity

Appointments must not be represented as generic calendar text events.

Appointment has its own lifecycle, ownership, type, status, duration and business relationships.

---

### 10. Appointment type is independent from channel

An appointment may be:

- physical;
- phone;
- video;
- other configurable type/channel.

The UI must make the mode immediately visible.

---

### 11. Appointment booking must use a single availability service

Operator UI, APIs, workflows and future integrations MUST use the same availability calculation.

Never implement separate slot logic in different clients.

---

### 12. Availability is not only calendar vacancy

A slot may depend on:

- administrator-defined working hours;
- user time-off;
- existing appointments;
- daily capacity;
- appointment duration;
- appointment-type rules;
- before/after buffers;
- territory/day availability;
- future travel constraints.

A blank calendar slot is not automatically a valid appointment slot.

---

### 13. Operator may book for one assigned agent in current scope

In the current product scope, an operator can book appointments for the agent they are allowed/assigned to manage.

The model must not assume this restriction is permanent.
Future permission models may allow multiple agents.

---

### 14. Cancellation can return work to queue

When configured, cancellation must re-evaluate the related Lead/Contact/Campaign Member
for call-queue eligibility.

Do not simply set appointment status to cancelled and stop processing.

---

### 15. Appointment history is immutable

Rescheduling should preserve the original appointment history.

Avoid destructive date overwrite when historical metrics require:

- number of reschedules;
- original booked date;
- cancellation reason;
- show rate;
- booking-to-visit time.

---

## Domain boundaries

This skill owns:

- Call Attempt
- Call Session / provider call reference
- Call Outcome
- Callback
- Call Queue eligibility/projection
- Appointment
- Appointment Type
- Appointment Status
- Appointment Outcome
- Agent Working Hours
- Availability
- Time Off / Unavailability
- Daily Capacity
- Appointment Buffer
- Reminder scheduling contracts

This skill references but does not own:

- Lead
- Contact
- Account
- Campaign
- Campaign Member
- Territory
- Opportunity
- Product
- User
- Team
- generic workflow engine

---

## Initial product scope

### Phase 1

Required:

- operator workspace;
- automatic queue;
- click-to-call;
- 3CX provider abstraction;
- call start/answer/end/no-answer/busy events;
- manual outcomes;
- configurable outcomes;
- callback;
- max attempts;
- minimum retry interval;
- appointment booking;
- physical/phone/video distinction;
- configurable duration;
- slot suggestion;
- agent calendar visibility;
- appointment reminders;
- configurable appointment statuses;
- cancellation re-entry;
- administrator working hours;
- user time-off;
- daily appointment limit;
- appointment buffers;
- appointment map handoff;
- KPI-ready event history.

### Later phases

Reserved:

- call recording;
- AI transcription;
- AI summarization;
- recurring appointments;
- travel-time validation;
- geographic distance constraints;
- route optimization;
- advanced calendar sync;
- WhatsApp/SMS confirmation;
- AI call outcome suggestion.

Do not prematurely build later-phase complexity into the Phase 1 UI,
but keep extension points in the domain model.

---

## Required references

Before implementing this domain, read:

- `domain-model.md`
- `call-attempt-model.md`
- `queue-and-eligibility.md`
- `outcomes-and-callbacks.md`
- `telephony-integration.md`
- `operator-workspace.md`
- `appointment-model.md`
- `availability-and-capacity.md`
- `appointment-lifecycle.md`
- `reminders.md`
- `analytics-contracts.md`
- `business-events.md`
- `configuration-contracts.md`
- `testing-strategy.md`
- `forbidden-patterns.md`

---

## Handoff contracts

### From campaign-and-lead-management

The call domain consumes:

- Lead/Contact identity;
- Campaign Member;
- campaign priority;
- source/contactability data;
- consent and blacklist result;
- eligibility hints;
- assignment context.

It MUST NOT redefine original source, provider or campaign attribution.

### To territory-and-scheduling

This domain exposes:

- appointment address;
- appointment duration;
- assigned agent;
- appointment date/time;
- appointment type;
- travel-sensitive flag;
- geographic anomaly state.

Territory and routing logic remains external.

### To sales-domain

This domain exposes:

- appointment performed;
- appointment outcome;
- related Lead/Contact/Account;
- assigned agent;
- campaign attribution references.

Opportunity creation remains explicit/manual unless configured otherwise.

---

## Implementation workflow

When implementing a calling/appointment feature:

1. Determine the operational subject: Lead, Contact or Campaign Member.
2. Check contactability and queue eligibility server-side.
3. Create a Call Attempt before or at provider dial initiation.
4. Correlate telephony events using external provider identifiers.
5. Keep technical call state separate from business outcome.
6. Apply configured outcome behavior.
7. Create structured callback when required.
8. When booking an appointment, query the central availability service.
9. Persist appointment lifecycle transitions as history/events.
10. Re-evaluate queue eligibility after cancellation/reschedule/outcome.
11. Emit business events for analytics.
12. Enforce tenant, role, team and assignment permissions.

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
