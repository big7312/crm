# Forbidden Patterns

Do not:

- call provider APIs directly from unrelated domain entities/controllers;
- embed 3CX/Shopify/FattureInCloud-specific fields into core CRM domain models;
- store provider credentials in plaintext;
- log access tokens, API keys or webhook secrets;
- trust tenant ID supplied by webhook payload without secure resolution;
- use external IDs as internal primary keys;
- assume webhook delivery exactly once;
- assume webhook delivery order;
- process webhooks without idempotency;
- write integration payloads directly to database tables while bypassing domain services;
- hard-code tenant field mappings in connector code;
- allow arbitrary tenant code/scripts as mapping transforms;
- implement uncontrolled bidirectional synchronization;
- resolve sync conflicts implicitly;
- retry permanent errors forever;
- discard failed sync jobs silently;
- keep critical integration errors only in log files;
- perform large syncs without pagination;
- mirror external deletes blindly;
- retain complete sensitive provider payloads indefinitely;
- duplicate OAuth/token refresh implementations across connectors;
- create one separate integration architecture per provider;
- build a marketplace before stable connector contracts exist;
- give future plugins unrestricted database/runtime access;
- bypass GDPR, consent, permissions or audit because data came from an integration.
