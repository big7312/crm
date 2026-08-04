# Business Event Ledger

The CRM maintains durable, tenant-scoped business events for meaningful lifecycle changes.

Minimum event envelope:

- event_id
- tenant_id
- event_type
- entity_type
- entity_id
- occurred_at
- actor_id nullable
- correlation_id
- causation_id nullable
- metadata snapshot as needed

Use events for:

- reliable funnel reconstruction;
- cross-domain integration;
- historical KPI evidence;
- workflow triggers where appropriate;
- diagnostic causality.

Do not implement full event sourcing unless explicitly required.
Operational tables remain the source for current domain state.

Event names are registered in `.agents/governance/business-events-registry.md`.
