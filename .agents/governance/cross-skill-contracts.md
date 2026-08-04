# Cross-Skill Contracts

## Campaign -> Call Center

Campaign skill provides:
CampaignMember, priority, contactability, consent/blacklist result, source context.

Call skill owns:
queue claim, CallAttempt, retry eligibility, callback, call outcome.

## Call Center -> Appointment -> Sales

Call skill owns Appointment.

Completed Appointment may emit:
AppointmentCompleted / AppointmentOutcomeRecorded.

Sales may offer/create Opportunity.
Appointment does not become Opportunity automatically unless configured.

## Appointment -> Territory

Call skill owns:
base slot availability and Appointment lifecycle.

Territory skill adds:
territory/day eligibility, travel feasibility, route ranking.

Territory skill must not modify Appointment state directly.

## Configuration -> Domains

Configuration Engine publishes versioned definitions.

Domain skill interprets domain semantics.

Example:
Configuration owns StageDefinition mechanics.
Sales owns what stage transitions mean for Opportunity.

## Integration -> Domain

Integration Platform owns:
transport, auth, normalization, mapping, retry, webhooks.

Domain owns:
validation, lifecycle, semantic state.

Provider adapters never write domain tables directly.

## Domain -> UI/UX

Domain skill provides:
facts, actions, constraints, error semantics.

Modern UI/UX provides:
workspace, navigation, layout, interaction, responsive behavior and feedback.

UI never becomes the only enforcement layer.
