# Connections and Secrets

## Authentication types

Support concepts such as:

- API key
- bearer token
- Basic Auth where unavoidable
- OAuth 2
- signed webhook secret
- certificate/custom auth when necessary

## Credential storage

Secrets must be encrypted.

Never log:

- access token
- refresh token
- API secret
- password
- private key
- webhook secret

## OAuth

Store:

- provider account reference
- scopes
- token expiration
- refresh status

Refresh must be concurrency-safe.

## Connection state

Suggested semantics:

- draft
- connecting
- connected
- degraded
- authentication_required
- disabled
- error

## Rotation

Credential replacement must not require recreating all mappings.
