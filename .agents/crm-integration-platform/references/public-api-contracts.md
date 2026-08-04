# Public CRM API Contracts

The CRM exposes public APIs independently of provider adapters.

## API style

Support:

- REST for commands/resources/integrations;
- GraphQL for rich querying where appropriate.

Both must use shared application/domain services.

## Requirements

Public APIs should support:

- tenant authentication/context;
- scopes/permissions;
- pagination;
- filtering;
- stable identifiers;
- idempotency keys for create operations where appropriate;
- rate limits;
- versioning;
- structured errors;
- webhook subscriptions where exposed.

## API clients

Treat external API consumers as integrations.

Do not allow APIs to bypass validation, consent, deduplication or workflows.
