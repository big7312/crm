# Errors and Reconciliation

## Error categories

Normalize provider failures into internal categories:

- authentication
- authorization
- rate_limit
- validation
- conflict
- not_found
- network
- provider_unavailable
- configuration
- unknown

## Reconciliation

Critical connectors need a way to compare CRM vs provider.

Examples:

- Orders expected externally but missing
- Products out of date
- Calendar event missing
- invoice link missing
- external record has no CRM mapping

## Resolution

Support actions such as:

- retry
- remap
- relink
- ignore with reason
- recreate externally
- refresh from provider
- manual review

Preserve resolution audit.
