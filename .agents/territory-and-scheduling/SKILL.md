# Territory and Scheduling

## Purpose

This skill governs geographic territory management, agent territorial eligibility,
address normalization, geocoding readiness, appointment map behavior, slot ranking
with geographic constraints, travel-time integration, and route optimization.

It is a specialist skill and MUST remain compatible with:

- `crm-solution-architect`
- `crm-configuration-engine`
- `campaign-and-lead-management`
- `call-center-and-appointment`

It does not own generic appointment lifecycle, campaign attribution, sales pipelines,
or generic workflow infrastructure.

---

## Core responsibilities

Use this skill when implementing or modifying:

- regions, provinces, municipalities and postal codes;
- territory definitions;
- agent-to-territory assignment;
- priority among agents in the same territory;
- territory validity over time;
- geographic assignment hints;
- address normalization;
- address anomaly handling;
- geocoding integration;
- map visualization;
- appointment markers and filters;
- opening appointments in Google Maps;
- territory/day availability;
- geographic slot ranking;
- travel-time constraints;
- maximum travel distance;
- route optimization;
- future polygon territories;
- future heatmaps;
- future cross-selling customer map layers;
- geographic analytics contracts.

---

## Mandatory principles

### 1. Territory is not ownership

Territory determines geographic eligibility or preference.

Record ownership determines responsibility.

Never use territory assignment as a substitute for record ownership.

---

### 2. Territory is not appointment availability

An agent may cover a territory but still be unavailable because of:

- working hours;
- time off;
- capacity;
- existing appointments;
- buffers;
- travel constraints.

Territory eligibility is only one input to slot availability.

---

### 3. Geographic hierarchy is normalized

Initial geographic hierarchy:

- Region
- Province
- Municipality
- Postal Code

Do not store geography only as free text.

Free-text address fields may exist, but normalized geographic references must be maintained when resolvable.

---

### 4. Multiple agents can cover the same territory

The model must support:

- one agent -> many territories;
- one territory -> many agents;
- priority among agents;
- date validity;
- optional day-of-week constraints.

---

### 5. Territorial assignment is advisory unless configured as strict

Automatic assignment should normally produce:

- suggested agent;
- assignment reason;
- confidence/eligibility result.

Administrators or permitted users may override it.

Do not make geography an irreversible hard lock unless explicitly configured.

---

### 6. Unresolvable address must create an anomaly

If an address cannot be normalized or geocoded:

- do not invent coordinates;
- do not silently assign territory;
- record the anomaly;
- expose it in a dedicated review area.

---

### 7. Geocoding is an external service concern

Core domain must not depend directly on one map provider.

Use provider adapters.

Examples:

- Google Maps Platform;
- other future geocoding providers.

---

### 8. Distance and travel time are different

Straight-line distance and real travel time must remain distinct concepts.

Do not approximate one as the other unless explicitly documented as fallback behavior.

---

### 9. Map visualization is a projection

The map is a UI/read model over durable domain data.

Do not store UI marker state as business truth.

---

### 10. Route optimization is separate from simple mapping

Showing appointments on a map is not route optimization.

Route optimization may consider:

- travel time;
- appointment windows;
- buffers;
- starting point;
- ending point;
- locked appointments;
- priority;
- daily capacity.

Keep route planning as a separate service.

---

### 11. Geographic decisions must be explainable

Automatic territory/agent decisions should provide reasons such as:

- matched postal code;
- matched municipality;
- matched province;
- priority level;
- day rule;
- travel constraint;
- manual override.

---

### 12. Historical validity must be possible

Even if full territory history is Phase 3, the data model must support validity periods.

Avoid designs that assume agent-territory relationships are permanent.

---

## Domain boundaries

This skill owns:

- Region
- Province
- Municipality
- Postal Code
- Territory
- Territory Rule
- Agent Territory Assignment
- Territory Priority
- Address Normalization Result
- Geocoding Result
- Geographic Anomaly
- Travel Metric
- Route Plan
- Route Stop
- Geographic Assignment Suggestion

This skill references but does not own:

- Appointment
- Agent/User
- Lead
- Contact
- Account
- Campaign Member
- Working Hours
- Time Off
- Opportunity
- Product

---

## Product phases

### Phase 1

Required:

- Region/Province/Municipality/Postal Code model;
- multiple territories per agent;
- multiple agents per territory;
- priority among agents;
- territory/day availability;
- automatic assignment suggestion based on address;
- manual override;
- address anomaly area;
- appointment map;
- marker state distinction;
- filters by agent, date, campaign, status and product;
- open appointment in Google Maps;
- route optimization contract / extension point.

### Phase 2

Add:

- automatic geocoding;
- lead map layer;
- zone selection to list leads;
- travel time between appointments;
- distance/time slot validation;
- operational vs commercial territories;
- route optimization using external travel APIs.

### Phase 3

Add:

- territory history UI;
- max distance from office/home;
- polygon territories;
- acquired-customer map layer;
- cross-selling layers;
- heatmaps;
- advanced route planning.

---

## Required references

Before implementing this domain, read:

- `domain-model.md`
- `geographic-hierarchy.md`
- `territory-model.md`
- `territory-assignment.md`
- `address-normalization.md`
- `geocoding.md`
- `map-projections.md`
- `travel-time-and-distance.md`
- `route-optimization.md`
- `scheduling-contracts.md`
- `analytics-contracts.md`
- `business-events.md`
- `configuration-contracts.md`
- `testing-strategy.md`
- `forbidden-patterns.md`

---

## Handoff contracts

### From call-center-and-appointment

Consumes:

- appointment address;
- assigned agent;
- appointment date/time;
- appointment type;
- duration;
- travel-sensitive flag.

Returns:

- geographic eligibility;
- territory match;
- travel constraint result;
- route information;
- ranked geographic slot hints.

It does not own appointment state transitions.

### From campaign-and-lead-management

Consumes:

- Lead/Contact/Account address;
- campaign context if needed;
- assignment eligibility hints.

Returns:

- territory match;
- suggested agent;
- geographic anomaly;
- geographic segmentation dimensions.

### To sales domain

May expose:

- territory;
- assigned commercial zone;
- geographic performance dimensions.

It does not create opportunities or contracts.

---

## Implementation workflow

When implementing a territory/scheduling feature:

1. Normalize the address.
2. Resolve geographic hierarchy.
3. If unresolved, create anomaly and stop automatic assignment.
4. Match valid territories.
5. Resolve eligible agents.
6. Apply priority and day rules.
7. Return suggestions rather than silently overwriting ownership.
8. For appointment slot ranking, combine with the central availability service.
9. When travel constraints apply, use travel metrics through provider abstraction.
10. Emit explainable reasons and business events.
11. Preserve tenant scope.
12. Keep map UI concerns outside domain truth.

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
