# Connector SDK Principles

The marketplace is not Phase 1,
but connectors should be structured so an internal SDK can emerge later.

## Connector package concept

A future connector may declare:

- provider metadata
- authentication schema
- capabilities
- object schemas
- mapping metadata
- webhook handlers
- adapter implementation
- health checks
- configuration UI metadata
- version

## Versioning

Connector updates must consider:

- migration of connection configuration
- mapping compatibility
- API version changes
- rollback

## Isolation

Future third-party connectors should not receive unrestricted runtime/database access.

Prefer controlled extension contracts.

Do not design Phase 1 as arbitrary plugin code execution.
