# Forbidden Patterns

Never:

- create universal tables containing unrelated domain entities;
- use text fields to simulate relationships;
- use names as foreign keys;
- hard-code tenant-specific business configuration;
- duplicate business logic in frontend and backend;
- bypass state-transition rules;
- rely on current status for historical analytics;
- permanently delete auditable business history without policy;
- allow recursive/unbounded automations;
- run bulk operations without audit and error reporting;
- enforce permissions only in UI;
- query tenant data without tenant scope;
- mix pipeline, workflow, state machine and outcome;
- couple domain logic directly to an external provider;
- let each domain invent its own configuration engine;
- let each feature invent its own interaction pattern when a global UX pattern exists.
