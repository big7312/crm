# CI and Quality Gates

F0.17 establishes the first quality gates for the CRM foundation.

The gates protect backend contracts, frontend behavior, documentation conventions and dependency risk without introducing CRM business domains.

## Local Quality Gate

Run all local checks:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-quality.ps1
```

If PHP is not available on `PATH`, pass the PHP executable:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-quality.ps1 -Php C:\xampp\php\php.exe
```

Optional dependency audit:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-quality.ps1 -IncludeDependencyAudit
```

Dependency audits may contact external package registries. They are opt-in for local runs and enabled in CI.

## Backend Gates

- Composer configuration validation in CI.
- Laravel Pint formatting check.
- Laravel test suite.
- Tenant isolation and API contract tests from existing F0 foundations.

Local backend-only command:

```powershell
cd backend
composer quality
```

## Frontend Gates

- TypeScript typecheck.
- ESLint.
- Vitest test suite.
- Production build.

Local frontend-only command:

```powershell
cd frontend
npm run quality
```

## Documentation Gate

Documentation checks validate:

- required documentation structure;
- non-empty Markdown files;
- image reference conventions;
- screenshot/image location rules.

Local command:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-docs.ps1
```

## CI Workflow

The GitHub Actions workflow is defined in:

```text
.github/workflows/ci.yml
```

Jobs:

- `documentation`;
- `backend`;
- `frontend`;
- `dependency-audit`.

The backend job uses PostgreSQL with PostGIS-ready image to preserve the database foundation direction.

## Current Out of Scope

- Deployment pipeline.
- Docker image build.
- Preview environments.
- Code coverage thresholds.
- Visual regression testing.
- Browser matrix testing.
- External CI provider configuration beyond GitHub Actions.
