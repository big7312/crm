# F1 Audit and Business Events for Organization Changes

F1.12 records durable evidence for organizational administration changes.

This step uses the F0 Audit Foundation and Business Event Ledger. It does not add a CRM business domain and it does not implement full Event Sourcing.

## Scope

Recorded organization changes:

- invitations created, accepted and cancelled;
- tenant user activation through invitation acceptance;
- teams created, updated and archived;
- roles created, updated and archived;
- permission sets created, updated and archived.

The canonical event names are registered in `.agents/governance/business-events-registry.md` under Organization / Foundation.

## Architecture

Organization administration services call `OrganizationChangeRecorder`.

The recorder writes:

- one tenant-scoped `audit_log_entries` record;
- one tenant-scoped `business_event_ledger` record.

Controllers do not own audit or event semantics. Frontend components do not duplicate them.

## Tenant Isolation

Audit entries and business events use the active server-side tenant context.

The invitation acceptance endpoint is public, so the service restores the invitation tenant context before recording acceptance facts. The client never supplies a trusted `tenant_id`.

## Sensitive Data

Invitation tokens and token hashes are not stored in audit snapshots or event metadata.

The shared audit redactor remains active for keys containing sensitive terms such as `password`, `token`, `secret`, `api_key`, `authorization` and `cookie`.

## Tests

F1.12 adds tests for:

- tenant-scoped team audit and event facts;
- no cross-tenant visibility of historical facts;
- invitation events without leaking token data;
- role and permission-set audit snapshots and events.

## Out Of Scope

- audit viewer UI;
- audit export flows;
- retention configuration;
- workflow triggers from organization events;
- CRM domain events for Leads, Campaigns, Opportunities or other future domains.
