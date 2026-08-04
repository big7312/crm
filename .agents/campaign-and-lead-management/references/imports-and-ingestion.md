# Imports and Ingestion

Supported ingestion paths may include:

- CSV
- Excel
- REST API
- Web Forms
- inbound telephony events
- external portals
- future ad connectors

## Import process

Recommended stages:

1. upload / receive
2. schema mapping
3. validation
4. normalization
5. deduplication preview
6. blacklist/consent checks
7. dry-run summary
8. commit
9. post-import report

## Import Batch

Every bulk import should create an Import Batch.

Track:

- tenant
- source
- provider
- campaign
- file/integration reference
- started_at
- completed_at
- totals
- created
- updated
- skipped
- duplicates
- rejected
- errors

## Idempotency

External ingestion must support idempotency where possible.

Use external IDs and/or idempotency keys.

## Error handling

Never partially fail silently.

Provide row-level or record-level diagnostics.
