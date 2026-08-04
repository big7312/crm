# Backend

Laravel backend for the CRM.

## Current Scope

This application is in `F0 - Project Foundation`.

The backend is API-first and must not implement CRM business domains yet.

## Architecture

Application code is organized around these top-level boundaries:

```text
app/
+-- Domain/
+-- Application/
+-- Infrastructure/
+-- Interfaces/
`-- Support/
```

- `Domain/`: domain concepts and invariants owned by the relevant project skills.
- `Application/`: use cases and application services.
- `Infrastructure/`: persistence, queue, cache, storage, logging and external infrastructure.
- `Interfaces/`: HTTP/API entry points and future interface adapters.
- `Support/`: cross-cutting foundation such as tenant context, audit, event ledger, auth support and exceptions.

## F0 Decisions

- REST is the only API style installed in F0.
- GraphQL is intentionally not installed yet.
- Laravel Sanctum will be used for SPA cookie/session authentication in the auth foundation step.
- PostgreSQL is the target database.
- Redis is not required in F0; queue/cache/rate-limit usage must remain Redis-ready.
- Docker is not required for local development in F0.
- Storage uses Laravel Storage abstraction.

## Local Environment Notes

Verified during bootstrap:

- PHP CLI is available through `C:\xampp\php\php.exe`.
- Composer is available through `C:\xampp\php\composer.phar`.
- Laravel boots successfully.
- The `pdo_pgsql` / `pgsql` PHP extensions are enabled.
- PostgreSQL is reachable on `127.0.0.1:5432`.
- PostgreSQL-backed migrations require local credentials for the `crm` database and `crm_app` user.

## Foundation Documentation

- `docs/development/database-foundation.md`
- `docs/development/local-postgresql.md`
- `docs/development/tenant-context.md`

## Health Check

The initial API health endpoint is:

```text
GET /api/v1/health
```

## Out of Scope

Do not add CRM domains such as Leads, Contacts, Accounts, Campaigns, Appointments, Opportunities, Quotes, Contracts, custom modules, workflows or integrations during F0.
