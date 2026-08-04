# Queue Foundation

F0.10 defines the queue/job foundation without implementing CRM domain workers.

## Drivers

Local development starts with Laravel's database queue tables:

- `jobs`
- `job_batches`
- `failed_jobs`

Redis is not required in F0. The foundation remains Redis-ready because jobs use Laravel queue/cache abstractions.

## Tenant Context

Tenant-aware jobs must:

- capture tenant context when dispatched;
- restore tenant context before handling;
- clear tenant context after handling;
- never trust a tenant id supplied by an untrusted client payload.

Use `App\Infrastructure\Queue\TenantAwareJob` for jobs that operate on tenant-owned data.

## Idempotency

Use `App\Infrastructure\Queue\TenantAwareJobLock` for retryable jobs that must not run concurrently for the same tenant and purpose.

The lock key includes:

```text
tenant:{tenant_id}:job:{purpose}:{idempotency_key}
```

## Failure Handling

Failed jobs are stored using Laravel's `failed_jobs` table.

Future production operation should define:

- retry policy per job type;
- alerting for failed jobs;
- dead-letter review workflow;
- operator/admin remediation UI where needed.

## Out Of Scope

- CRM domain jobs.
- External integration workers.
- Workflow engine execution.
- Queue dashboard UI.
- Redis as a required local dependency.
