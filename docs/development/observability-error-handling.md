# Observability and Error Handling

F0.15 adds the local foundation for request tracing, health checks and user-safe error presentation.

This step does not install external observability providers. The architecture remains provider-ready for future tools such as Sentry, OpenTelemetry or centralized log pipelines.

## Backend Scope

- API responses include `X-Request-ID`, `X-Correlation-ID` and `X-API-Version`.
- `X-Correlation-ID` is preserved when valid.
- When no correlation id is provided, the request id is used as the correlation id.
- Structured API errors include `meta.request_id` and `meta.correlation_id`.
- Request context is added to Laravel logs through `Log::withContext`.
- `json_stderr` log channel is available for structured container logs.
- Health endpoints are split into:
  - `/api/v1/health`;
  - `/api/v1/health/live`;
  - `/api/v1/health/ready`.

## Frontend Scope

- API client sends request and correlation headers.
- API errors are mapped to user-safe messages.
- Error states support technical details and a recovery action.
- Foundation page shows readiness status.
- Backend errors expose a retry action without leaking raw exceptions.

## Error Presentation Rules

- Do not show raw backend exceptions to users.
- Use clear titles, recovery-oriented messages and request ids for support.
- Keep critical errors perceivable through `role="alert"`.
- Use retry actions where retry is safe and side-effect free.

## Provider Readiness

Future observability providers must integrate through the existing context:

- `request_id`;
- `correlation_id`;
- `tenant_id` when available from trusted backend context;
- authenticated user id only when safe and necessary;
- sanitized exception metadata.

No provider-specific SDK should be placed in domain or application services.

## Out Of Scope

- Sentry or external error tracking.
- OpenTelemetry tracing.
- Metrics dashboards.
- Log aggregation deployment.
- Audit viewer UI.
- Tenant-specific retention settings.
