# F0 Acceptance Report

Date: 2026-08-04

Status: Accepted

## Summary

Phase F0 - Project Foundation is accepted.

The repository now has the technical foundation required by `ROADMAP.md` without implementing CRM business domains.

## Acceptance Evidence

Local quality gate:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-quality.ps1 -Php C:\xampp\php\php.exe
```

Result:

- documentation checks passed;
- backend Pint passed;
- backend tests passed: 44 tests, 129 assertions;
- frontend typecheck passed;
- frontend lint passed;
- frontend tests passed: 14 tests;
- frontend production build passed.

## Completed F0 Scope

- Monorepo structure with separated `backend/` and `frontend/`.
- Laravel backend foundation.
- React + TypeScript frontend foundation.
- PostgreSQL database foundation.
- Tenant context and tenant isolation foundation.
- Authentication foundation with Sanctum.
- Authorization skeleton.
- REST API foundation.
- Business Event Ledger foundation.
- Audit foundation.
- Queue foundation.
- Design system foundation.
- Application shell foundation.
- API client and auth integration foundation.
- Observability and error handling foundation.
- Documentation-as-code foundation.
- CI and local quality gates.

## Roadmap Compliance

F0 required a technical foundation only.

Verified:

- REST is used in F0.
- GraphQL is not installed.
- Docker is not mandatory.
- Redis is not mandatory.
- CRM business domains are not implemented.
- Future navigation areas are disabled and marked as unavailable.
- Documentation placeholders do not present future features as available.

## CRM Domain Scope Check

No F0 migration or application model was found for:

- Lead;
- Contact;
- Account;
- Campaign;
- CampaignMember;
- CallAttempt;
- Callback;
- Appointment;
- Territory;
- Opportunity;
- Product;
- Quote;
- Contract;
- CommissionEntry.

Mentions of future CRM domains are limited to roadmap, governance and out-of-scope documentation.

## Architecture Acceptance

Accepted foundations:

- tenant context is server-side and not trusted from request payloads;
- tenant-aware model/query patterns are covered by tests;
- queue jobs can restore and clear tenant context;
- cache/job lock helpers are tenant-aware;
- API errors use structured contracts;
- request and correlation ids are present;
- audit and business event storage are tenant-scoped;
- frontend uses shared API/auth providers rather than duplicating backend business logic;
- UI shell and feedback primitives follow `modern-ui-ux` foundation rules.

## Documentation Acceptance

Accepted:

- `docs/user-guide/` exists with role-oriented placeholders;
- `docs/product-guide/` exists with stakeholder-oriented placeholders;
- `docs/images/` exists with screenshot rules;
- `docs/documentation-policy.md` defines the documentation Definition of Done;
- `scripts/check-docs.ps1` verifies documentation structure and image conventions.

No fake screenshots were added.

## Quality Gate Acceptance

Accepted:

- `.github/workflows/ci.yml` defines documentation, backend, frontend and dependency-audit jobs;
- `scripts/check-quality.ps1` runs local quality gates;
- `backend` exposes `composer quality`;
- `frontend` exposes `npm run quality`.

## Non-Blocking Notes

- Local `composer validate --strict` was not executed because `composer` is not available on the local PATH. The CI workflow includes this check in an environment where Composer is installed.
- Dependency audits are enabled in CI and opt-in locally because they may contact external package registries.

## Decision

F0 is accepted.

The project may proceed to F1 - Tenants, Users, Teams and Permissions after product/technical owner confirmation.
