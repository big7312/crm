# Observability and Health

Integration operations must be observable.

## Metrics

Useful metrics:

- successful jobs
- failed jobs
- retries
- queue backlog
- average sync latency
- webhook processing latency
- rate-limit events
- authentication failures
- last successful sync

## Connection health

Suggested states:

- healthy
- degraded
- auth_required
- rate_limited
- provider_outage
- configuration_error
- disabled

## Admin UI

Expose:

- connection status
- last sync
- last error
- recent runs
- failed records
- reprocess action
- mapping/configuration issues

Avoid forcing administrators to inspect raw server logs.
