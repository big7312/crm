# API Boundaries

REST and GraphQL must use shared application/domain services.

`crm-integration-platform` owns public integration conventions:
authentication, idempotency, pagination, webhooks, connector patterns and external IDs.

Specialist domains may define domain resource contracts but must not bypass platform conventions.

Never expose persistence models directly as public API contracts.
