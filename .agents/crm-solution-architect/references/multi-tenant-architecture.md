# Multi-Tenant Architecture

Tenant isolation is mandatory.

Tenant-owned resources include business records, configuration, users/teams,
integration connections, files, jobs, caches, events and audit records.

Rules:

- never trust tenant_id from an untrusted request payload;
- derive tenant context from authenticated context / secure routing;
- every repository/query must be tenant-scoped;
- cache keys, queues and object storage must include tenant context;
- scheduled jobs must restore tenant context explicitly;
- external webhook resolution must identify tenant through a secure connection mapping;
- cross-tenant queries are platform-admin operations only and require separate authorization.

Canonical geographic reference data may be shared globally, while tenant territory definitions remain isolated.
