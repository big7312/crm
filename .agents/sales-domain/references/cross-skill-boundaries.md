# Cross-Skill Boundaries

## Absolute ownership

This skill owns **commercial sales lifecycle**.

Canonical owned concepts:

- Opportunity
- OpportunityLine
- PipelineStageSemantics
- ProductCommercialUse
- Quote
- QuoteVersion
- QuoteLine
- DiscountApproval
- SalesOrder
- Contract
- Renewal
- CommissionEntry

## Explicitly not owned

- lead acquisition
- call/appointment lifecycle
- territory matching
- provider transport
- UX patterns

## Governance rule

If implementation requires a concept owned by another skill:

1. consume its published contract/event;
2. do not create a local duplicate model;
3. do not redefine its semantic states;
4. do not copy its configuration engine;
5. use `modern-ui-ux` for interaction patterns;
6. use `crm-solution-architect` only for cross-cutting invariants.

See `.agents/governance/cross-skill-contracts.md`.
