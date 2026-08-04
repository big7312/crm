# Cross-Skill Boundaries

## Absolute ownership

This skill owns **external connectivity and synchronization**.

Canonical owned concepts:

- IntegrationProvider
- IntegrationConnection
- ExternalRecordLink
- ObjectMapping
- FieldMapping
- ValueMapping
- SyncJob
- SyncRun
- WebhookReceipt
- IntegrationError
- ReconciliationIssue

## Explicitly not owned

- business semantics of connected records
- domain lifecycle state
- visual interaction design

## Governance rule

If implementation requires a concept owned by another skill:

1. consume its published contract/event;
2. do not create a local duplicate model;
3. do not redefine its semantic states;
4. do not copy its configuration engine;
5. use `modern-ui-ux` for interaction patterns;
6. use `crm-solution-architect` only for cross-cutting invariants.

See `.agents/governance/cross-skill-contracts.md`.
