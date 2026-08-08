# F2 Audit and Business Events for Configuration Changes

F2.16 records durable audit entries and Business Event Ledger facts for configuration lifecycle changes.

The implementation is in the application service layer, not in controllers, so REST and future GraphQL/API surfaces share the same behavior.

## Scope

Implemented lifecycle facts:

- `ConfigurationDraftCreated`;
- `ConfigurationDraftUpdated`;
- `ConfigurationDraftValidated`;
- `ConfigurationPublishBlocked`;
- `ConfigurationPublished`.

Implemented audit coverage:

- draft creation;
- draft update;
- validation result persistence;
- blocked publish runs;
- successful publish runs and runtime snapshot evidence.

Out of scope:

- configuration audit viewer UI;
- rollback events;
- archive events beyond future archive operations;
- notification workflow for configuration changes.

## Tenant Isolation

Audit entries and business events use the active tenant context.

The lifecycle service never accepts `tenant_id` from the client as authority. Tests verify that configuration audit and business events do not leak across tenants.

## Event Metadata

Configuration events include:

- `definition_id`;
- `definition_key`;
- `config_type`;
- `version`;
- `revision`;
- `status`;
- `publish_run_id` when applicable;
- runtime snapshot evidence when publish succeeds.

Sensitive audit values are redacted by the shared audit recorder.

## Verification

Automated coverage verifies:

- draft lifecycle audit and events;
- blocked publish audit and events;
- successful publish audit and events;
- tenant-scoped query behavior;
- sensitive payload redaction.
