# Frontend React Foundation

F0.11 adds the React + TypeScript frontend foundation.

## Stack

- Vite
- React
- TypeScript
- TanStack Query
- Vitest
- Testing Library
- ESLint

React Router is intentionally not installed in F0.11 because current npm advisories flag the available React Router ranges. The app exposes a small internal routing boundary that can be replaced later when a safe router dependency is selected.

## Foundation Areas

- Application bootstrap.
- Provider composition.
- Basic routing boundary.
- API client with request correlation.
- Server state foundation.
- Authentication state types.
- Error boundary.
- Loading, empty and error states.
- Design token CSS foundation.
- Accessibility baseline with skip link and visible focus.

## API Boundary

The frontend API client:

- targets `/api/v1`;
- sends `X-Request-ID`;
- includes credentials for Sanctum cookie/session auth;
- preserves backend error contracts.

Frontend code must not duplicate backend business rules.

## Out Of Scope

- CRM workspaces.
- Full application shell.
- Login form.
- Role-based navigation.
- Global Search.
- Command Palette.
- Quick Create/Edit.
- Domain pages.

These are introduced in later F0/F1 steps.
