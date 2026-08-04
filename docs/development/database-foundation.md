# Database and Migration Foundation

F0 establishes database conventions without implementing CRM business domains.

## Current Foundation Tables

- `tenants`
- `users`
- `tenant_user`
- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`

These tables support platform bootstrap, authentication readiness, database-backed session/cache/queue drivers and tenant context foundation.

## UUID Policy

Primary IDs for platform and future API-facing entities use UUIDs.

Current UUID-backed tables:

- `tenants.id`
- `users.id`
- `tenant_user.tenant_id`
- `tenant_user.user_id`

The Laravel application currently generates UUIDs through Eloquent. PostgreSQL `pgcrypto` is enabled early so future migrations can safely use database-side UUID helpers when needed.

## Timestamp Policy

Use timezone-aware timestamps for persistent platform tables:

- `timestampsTz()`
- `timestampTz()`
- `softDeletesTz()` where recovery/audit history matters

Store timestamps in UTC and localize them in presentation layers.

## PostgreSQL Extensions

F0 migration `0000_00_00_000000_enable_pgcrypto_extension.php` enables:

```sql
create extension if not exists pgcrypto;
```

This is guarded so tests can still run on SQLite in memory.

PostGIS is not used in F0. It must be installed before the Territory/Maps phase introduces spatial migrations or queries.

## Queue and Cache

F0 uses simple Laravel database-backed infrastructure:

- `QUEUE_CONNECTION=database`
- `CACHE_STORE=database`

Redis remains a future runtime option, not an F0 requirement.

## PostgreSQL Credentials

Do not commit real database passwords.

Set the local password only in `backend/.env`:

```env
DB_PASSWORD=your-local-password
```

After credentials are set:

```powershell
Set-Location C:\xampp\htdocs\crm\backend
& 'C:\xampp\php\php.exe' artisan migrate:status
& 'C:\xampp\php\php.exe' artisan migrate
```

## Out of Scope

Do not add CRM domain tables during F0.

Examples intentionally not present yet:

- Leads
- Contacts
- Accounts
- Campaigns
- Appointments
- Opportunities
- Quotes
- Contracts
