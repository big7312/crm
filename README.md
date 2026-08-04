# CRM

Configurable multi-tenant CRM / Revenue Operations Platform.

This repository is organized as a monorepo with a Laravel backend and a React + TypeScript frontend kept logically separate.

```text
crm/
+-- backend/
+-- frontend/
+-- docs/
+-- .agents/
+-- AGENTS.md
+-- PROJECT.md
`-- ROADMAP.md
```

## Current Phase

`F0 - Project Foundation` has been accepted.

The next prepared phase is `F1 - Tenants, Users, Teams and Permissions`.

F1 creates the organizational security foundation. CRM business domains such as Leads, Contacts, Accounts, Campaigns, Appointments, Opportunities, Quotes and Contracts must still not be implemented yet.

## Architecture Decisions

- Backend: Laravel, API-first.
- Frontend: React + TypeScript as a separate application.
- API: REST only in F0.
- GraphQL: not installed in F0; future boundary only.
- Authentication: Laravel Sanctum for SPA cookie/session auth, with future API token compatibility.
- Database: local PostgreSQL.
- PostGIS: availability may be verified, but geographic logic starts later.
- Redis: not required in F0; keep queue/cache/rate-limit abstractions Redis-ready.
- Docker: not required for local development in F0.
- Storage: Laravel Storage abstraction, local in development and S3-compatible in the future.

## Local Development

The foundation currently includes:

- Laravel backend bootstrap;
- React + TypeScript frontend bootstrap;
- PostgreSQL-oriented database foundation;
- tenant context foundation;
- Sanctum authentication foundation;
- authorization skeleton;
- API/error foundation;
- Business Event Ledger foundation;
- audit foundation;
- queue foundation;
- application shell foundation;
- observability/error handling foundation;
- documentation-as-code foundation.
- CI and quality gate foundation.

See [F0 Implementation Plan](docs/development/f0-implementation-plan.md) for current progress.

See [F1 Implementation Plan](docs/development/f1-implementation-plan.md) for the next phase plan.

## Documentation Check

Run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-docs.ps1
```

## Quality Check

Run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-quality.ps1
```
