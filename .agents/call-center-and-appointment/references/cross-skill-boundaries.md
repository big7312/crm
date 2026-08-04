# Cross-Skill Boundaries

## Absolute ownership

This skill owns **calling operations and appointment lifecycle/base availability**.

Canonical owned concepts:

- CallAttempt
- CallOutcome
- Callback
- QueueEligibility
- Appointment
- AppointmentType
- AppointmentStatus
- AppointmentOutcome
- WorkingHours
- TimeOff
- BaseAvailability

## Explicitly not owned

- campaign/source attribution
- territory geography and routing
- opportunity pipeline
- provider transport
- UX patterns

## Governance rule

If implementation requires a concept owned by another skill:

1. consume its published contract/event;
2. do not create a local duplicate model;
3. do not redefine its semantic states;
4. do not copy its configuration engine;
5. use `modern-ui-ux` for interaction patterns;
6. use `crm-solution-architect` only for cross-cutting invariants.

See `.agents/governance/cross-skill-contracts.md`.
