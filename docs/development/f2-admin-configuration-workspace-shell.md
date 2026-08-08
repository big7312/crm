# F2 Admin Configuration Workspace Shell

F2.13 introduces the first Admin Configuration workspace in the React application.

The workspace is intentionally read-only. It exposes configuration readiness and recent publish evidence without implementing the full builder experience planned for later F2 steps.

## Scope

Implemented:

- route `/admin/configuration`;
- Admin workspace entry for Configuration;
- configuration summary metrics;
- safe configuration lifecycle strip: Draft, Validate, Impact, Publish, Observe;
- module target overview from the F2 module target registry API;
- custom field metadata overview from the F2 admin configuration API;
- recent publish runs overview;
- loading, empty, forbidden and recoverable error states;
- disabled future actions for draft creation, validation, impact analysis and publish.

Out of scope:

- custom field creation or editing;
- layout/list view builders;
- metadata JSON editing;
- publish execution from the UI;
- screenshots in documentation.

## UX Contract

The shell follows the configuration builder contract:

- risky configuration changes must move through draft, validation, impact analysis and publish;
- the UI must show blockers, warnings and affected objects before future publish actions;
- future editing should be guided and process-first;
- administrator actions remain disabled until the dedicated builder screens are implemented.

## API Integration

The page reads:

- `GET /api/v1/admin/configuration/summary`;
- `GET /api/v1/admin/configuration/modules`;
- `GET /api/v1/admin/configuration/fields`;
- `GET /api/v1/admin/configuration/publish-runs`.

The frontend uses the shared API client and React Query. Server-side permissions remain authoritative.

## Verification

Automated coverage verifies:

- authorized rendering with summary, target, field and publish data;
- empty states while preserving the lifecycle shell;
- forbidden state with request ID and retry action.
