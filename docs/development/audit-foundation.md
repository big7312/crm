# Audit Foundation

F0.9 adds the tenant-scoped audit foundation.

Audit records are historical evidence of important changes and administrative actions.

They are not a replacement for domain tables, the Business Event Ledger, or application authorization.

## Table

The `audit_log_entries` table stores:

- `id`
- `tenant_id`
- `actor_id`
- `action`
- `entity_type`
- `entity_id`
- `before`
- `after`
- `metadata`
- `correlation_id`
- `occurred_at`

## Rules

- Audit entries are tenant-scoped.
- Audit reads require tenant context.
- Application services record audit entries after server-side authorization and validation.
- Sensitive values must be redacted before persistence.
- Controllers and frontend components must not own audit semantics.
- Domain modules decide which domain actions require audit, following the global audit rules.

## Sensitive Data

The foundation redacts keys containing terms such as:

- `password`
- `token`
- `secret`
- `api_key`
- `authorization`
- `cookie`

Future domain implementations may add stricter redaction policies for specific payloads.

## Out Of Scope

- Audit viewer UI.
- Retention configuration.
- Export approval workflows.
- Domain-specific audit rules.
- Automatic auditing of every model mutation.

These belong to later roadmap phases when the corresponding domains and administration surfaces exist.
