# Idempotency and Retries

## Idempotency keys

Possible sources:

- provider event ID
- external record ID + version
- explicit idempotency key
- operation correlation ID

## Retry categories

### Retryable

Examples:

- network timeout
- HTTP 429
- HTTP 502/503
- provider temporary unavailable

Use exponential backoff with limits/jitter.

### Authentication

Attempt controlled token refresh when appropriate.

Do not retry endlessly.

### Permanent

Examples:

- invalid required data
- object rejected permanently
- mapping invalid
- forbidden operation

Move to actionable error/reconciliation state.

## Dead letter

After max attempts, job becomes failed/dead-lettered.

It must remain visible and reprocessable after correction.
