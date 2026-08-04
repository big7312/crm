# External Identifiers

External IDs are essential for reliable synchronization.

## Scope

An external identifier is only unique in context such as:

tenant
+ connection
+ external object type
+ external ID

## Rules

Never:

- make external ID the CRM primary key;
- assume same provider account shares IDs with another account;
- assume external IDs are always numeric.

## Idempotent upsert

Inbound records should use:

1. External Record Link if present;
2. configured domain deduplication when creating new CRM records;
3. create/update according to sync rule.

## Provider migrations

If external accounts/connections change,
do not automatically reuse old links without explicit migration.
