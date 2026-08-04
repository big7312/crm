# Conflicts Found and Resolved

## 1. crm-solution-architect duplicated specialist concerns

Finding:
The uploaded architecture skill contained extensive generic documentation for data modeling,
workflow, APIs, permissions, integrations, reporting and domain modeling.

Risk:
It could become a competing source of truth against specialist skills.

Resolution:
Refactored into a lean constitutional skill.
It now defines only cross-cutting invariants and boundaries.

## 2. Configuration vs domain semantics

Finding:
Pipeline, outcomes, permissions and workflows appear both in Configuration Engine
and in domain skills.

Resolution:
Configuration Engine owns definition/version/publish mechanics.
Domain skill owns semantic meaning and runtime business constraints.

## 3. Appointment availability vs territory scheduling

Finding:
Both Call/Appointment and Territory/Scheduling discuss scheduling.

Resolution:
Call/Appointment owns base availability:
working hours, time off, existing appointments, capacity, buffers.

Territory owns geographic extension:
territory/day eligibility, travel feasibility, route ranking.

## 4. Telephony integration duplication

Finding:
Call skill defines telephony integration while Integration Platform defines provider adapters.

Resolution:
Integration Platform owns connectivity, authentication, provider adapter and webhook transport.
Call skill owns CallAttempt technical/business state and call workflow.

## 5. API duplication

Finding:
Several domain skills define API contracts while Integration Platform defines public API conventions.

Resolution:
Domain skills may define resource semantics.
Integration Platform owns common external API conventions.

## 6. Permissions duplication

Finding:
Permissions are referenced in architecture, configuration and domains.

Resolution:
Architecture defines security invariants.
Configuration Engine owns permission-definition mechanics.
Domain skills define action vocabulary.
UI is permission-aware but never security-authoritative.

## 7. Analytics duplication

Finding:
Every domain correctly defines KPIs, but global reporting principles were duplicated.

Resolution:
Domain skills own KPI facts.
Architecture defines evidence principles.
Modern UI/UX owns dashboard presentation.

## 8. UI/UX underweight

Finding:
The uploaded Modern UI/UX skill had solid generic design guidance but insufficient CRM-specific governance.

Resolution:
Expanded it to absolute owner of CRM interaction architecture with dedicated references
for workspaces, dense data, configuration builder, Kanban, timeline, maps, dashboards and mobile.

## 9. Canonical vocabulary risk

Finding:
Terms such as agent/commercial, status/stage/state/outcome and provider/source can drift.

Resolution:
Added canonical language registry and reserved semantic meanings.
