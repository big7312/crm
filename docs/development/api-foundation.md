# API Foundation

F0.7 defines the REST API foundation without implementing CRM domain resources.

## Versioning

All F0 REST routes live under:

```text
/api/v1
```

GraphQL is not installed in F0. Future GraphQL read models must reuse the same application/domain services used by REST.

## Request Correlation

Every API response includes:

- `X-Request-ID`
- `X-API-Version`

Clients may send `X-Request-ID` for correlation. The server accepts only simple bounded identifiers and generates a UUID otherwise.

## Error Contract

API errors use this shape:

```json
{
  "error": {
    "code": "VALIDATION_FAILED",
    "message": "The submitted data is invalid.",
    "details": {}
  },
  "meta": {
    "request_id": "..."
  }
}
```

Current foundation codes:

| Code | HTTP status |
|---|---|
| `AUTHENTICATION_REQUIRED` | 401 |
| `AUTHORIZATION_DENIED` | 403 |
| `NOT_FOUND` | 404 |
| `VALIDATION_FAILED` | 422 |
| `SERVER_ERROR` | 5xx |

## Rate Limiting

The named limiter `api` allows 120 requests per minute per authenticated user, or per IP for anonymous requests.

Redis is not required in F0. The limiter remains compatible with Redis-backed cache later.

## REST Conventions For Future Resources

- Use plural resource names.
- Use REST for commands and resource operations.
- Keep controllers thin.
- Put business logic in application/domain services.
- Never expose persistence models directly as API contracts.
- Use server-side authorization on every protected route.
- Derive tenant context from authenticated server-side state.
- Never trust `tenant_id` from request bodies.

## Out Of Scope

- CRM resource endpoints.
- Public integration API conventions.
- Idempotency-key handling for external clients.
- GraphQL schema.
- Cursor pagination implementation.

These will be added when the corresponding roadmap phases introduce real use cases.
