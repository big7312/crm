# API Client and Auth Integration

F0.14 connects the frontend foundation to the backend API and authentication endpoints.

The step introduces the client-side integration layer only. It does not add CRM-domain screens, a full login experience, RBAC management or tenant administration.

## Scope

- Central API client methods for `GET` and `POST`.
- Credentialed browser requests for Laravel Sanctum session authentication.
- CSRF cookie bootstrap helper for auth mutations.
- Request correlation through `X-Request-ID`.
- Tenant preference header support through `X-Tenant-ID`.
- Auth API functions for `me`, `login` and `logout`.
- React auth provider backed by TanStack Query.
- Application shell session indicator.
- Foundation page session state preview.
- Frontend tests for API headers, auth state and shell rendering.

## Tenant Handling

The frontend may send `X-Tenant-ID` as a user preference for the current tenant context.

This header is never authoritative. The backend still resolves the tenant from the authenticated user membership and rejects inaccessible tenants.

Login intentionally skips the tenant header because tenant context is selected only after authentication.

## Auth State

The frontend exposes these states:

- `unknown`: the auth query is still resolving;
- `anonymous`: the API requires authentication or denies the current session;
- `authenticated`: `/auth/me` returned a user.

The shell displays a concise session indicator. It does not implement a user menu, profile page, role switcher or logout control in F0.14.

## Out Of Scope

- Login page and form UX.
- Password reset, registration, invitation, MFA or SSO.
- Role and permission management UI.
- Tenant switcher UI.
- Domain-specific protected routes.
- Mobile token authentication.
- GraphQL authentication integration.

## Testing

F0.14 requires frontend checks for:

- API error contract handling;
- request id and tenant header injection;
- tenant header skip for tenant-neutral requests;
- anonymous auth state;
- authenticated user state;
- shell session indicator.

Backend authentication and tenant membership enforcement remain covered by the existing Laravel tests.
