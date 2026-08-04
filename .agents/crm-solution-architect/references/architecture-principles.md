# Architecture Principles

- Design domain first, UI flow second, code third.
- Prefer explicit domain entities over generic key/value abstractions.
- Prefer immutable history for commercially relevant facts.
- Separate command models, domain facts and read projections when useful.
- Use asynchronous jobs for slow or retryable external work.
- Keep business logic outside controllers, UI components and provider adapters.
- Every domain object is tenant-scoped unless explicitly global reference data.
- Every important automatic decision should be explainable.
- Every irreversible operation requires explicit policy and audit.
