# Local PostgreSQL Setup

This project uses local PostgreSQL for F0.

Docker is not required for local development in F0.

## Verified On This Machine

- PostgreSQL client: `psql (PostgreSQL) 18.4`
- PostgreSQL service: `postgresql-x64-18`
- Service status: running
- Host/port readiness: `127.0.0.1:5432` accepts connections
- PHP CLI: `C:\xampp\php\php.exe`
- PHP config: `C:\xampp\php\php.ini`
- PHP extensions: `pdo_pgsql` and `pgsql` are enabled
- `pgcrypto.control` is present under the PostgreSQL extension directory
- `postgis.control` was not found under the PostgreSQL extension directory

The database server requires password authentication. No non-interactive CRM database credentials were available during F0.3 verification, so catalog checks must be completed after creating the local CRM database/user.

## Recommended Local Database

Use a dedicated local database user instead of the `postgres` superuser.

Example, run as a PostgreSQL administrator:

```sql
create role crm_app with login password 'change-this-local-password';
create database crm owner crm_app encoding 'UTF8';
```

Then set:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=crm
DB_USERNAME=crm_app
DB_PASSWORD=change-this-local-password
```

## Required F0 Extension

`pgcrypto` should be available before UUID-backed migrations are introduced.

On this machine the extension control file is present, so it should be installable in the CRM database after login credentials are configured.

Verify availability:

```sql
select name, default_version, installed_version
from pg_available_extensions
where name = 'pgcrypto';
```

Enable it in the CRM database:

```sql
create extension if not exists pgcrypto;
```

## PostGIS

PostGIS may be verified in F0 but must not be used by application code before the Territory phase.

On this machine the PostGIS control file was not found in the PostgreSQL 18 extension directory. This does not block F0 because no geographic application logic is allowed yet. PostGIS must be installed before the Territory/Maps phase requires spatial migrations or queries.

Verify availability:

```sql
select name, default_version, installed_version
from pg_available_extensions
where name = 'postgis';
```

If available, it can be enabled later when the roadmap reaches geographic capabilities:

```sql
create extension if not exists postgis;
```

Do not add geographic application logic during F0.

## Verification Commands

Check server readiness:

```powershell
& 'C:\Program Files\PostgreSQL\18\bin\pg_isready.exe' -h 127.0.0.1 -p 5432
```

Check PHP extensions:

```powershell
& 'C:\xampp\php\php.exe' -m | Select-String -Pattern 'pdo_pgsql|pgsql'
```

Check Laravel database configuration:

```powershell
Set-Location C:\xampp\htdocs\crm\backend
& 'C:\xampp\php\php.exe' artisan config:show database.default
```

After credentials are configured, verify Laravel can reach PostgreSQL:

```powershell
Set-Location C:\xampp\htdocs\crm\backend
& 'C:\xampp\php\php.exe' artisan migrate:status
```
