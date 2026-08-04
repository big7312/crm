# Testing Strategy

## Provider adapters

Use mocked provider APIs in automated tests.

Do not make live external calls in normal CI tests.

Test:

- normalization;
- serialization;
- pagination;
- provider errors;
- rate limits;
- authentication expiration.

## Idempotency

Test duplicate:

- webhook;
- sync page;
- create request;
- outbound event.

Result must not duplicate CRM/external records.

## Webhooks

Test:

- valid signature;
- invalid signature;
- duplicate event;
- out-of-order event;
- delayed event;
- unknown connection.

## Mappings

Test:

- custom fields;
- type conversion;
- missing required fields;
- enumeration mapping;
- invalid published config.

## Retries

Test:

- retryable failure;
- max attempts;
- backoff state;
- permanent error;
- reprocessing after correction.

## External IDs

Test multiple:

- tenants;
- provider accounts;
- object types;
- connections.

No collisions.

## Security

Test:

- secret redaction;
- tenant isolation;
- SSRF protections;
- permission enforcement.

## Reconciliation

Test missing/divergent records and resolution actions.
