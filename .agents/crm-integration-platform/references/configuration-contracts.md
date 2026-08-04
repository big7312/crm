# Configuration Contracts

Expose via `crm-configuration-engine`:

- enabled providers;
- Integration Connections;
- connection display names;
- provider options;
- object mappings;
- field mappings;
- value mappings;
- sync direction;
- conflict policies;
- sync schedules;
- webhook subscriptions;
- import rules;
- export rules;
- retry policy within safe bounds;
- alerting preferences;
- connector permissions.

Secrets require special secure UI/API handling.

Do not store secrets as ordinary configurable text fields.
