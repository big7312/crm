# Testing Principles

Every feature must test:

- tenant isolation;
- authorization;
- domain invariants;
- configuration version compatibility;
- idempotency for retryable operations;
- historical/audit facts;
- events;
- failure/recovery paths;
- accessibility/interaction behavior for critical UX flows.

Provider integrations use mocks/fakes in normal automated tests.
