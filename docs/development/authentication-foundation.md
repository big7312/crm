# Authentication Foundation

F0 uses Laravel Sanctum as the authentication foundation.

## Scope

- SPA cookie/session authentication for the future React frontend.
- REST endpoints for login, logout and current user.
- Personal access token table for future API token compatibility.
- Server-side authentication tests.

## Endpoints

```text
POST /api/v1/auth/login
GET  /api/v1/auth/me
POST /api/v1/auth/logout
```

For SPA CSRF initialization, Sanctum exposes:

```text
GET /sanctum/csrf-cookie
```

## Session Strategy

The web frontend will use first-party cookie/session authentication.

Current local stateful domains are configured through:

```env
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:5173,127.0.0.1,127.0.0.1:5173,127.0.0.1:8000
```

## Future Token Compatibility

Sanctum's `personal_access_tokens` table is present for future token-based clients such as:

- Flutter mobile app;
- integration clients;
- external API consumers.

Token issuance policy is not implemented in F0. It must be designed later with explicit permissions, audit and expiration rules.

## Out of Scope

- Full RBAC.
- User invitation flow.
- Team hierarchy.
- MFA.
- SSO.
- OAuth server.
- Frontend login UI.
