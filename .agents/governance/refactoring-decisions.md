# Refactoring Decisions

1. One semantic owner per concept.
2. Configuration mechanics are separated from domain semantics.
3. UI/UX is mandatory and cross-cutting, not decorative.
4. Specialist skills expose contracts instead of copying rules.
5. `crm-solution-architect` is intentionally smaller than domain skills.
6. Canonical internal names remain English even if UI labels are localized.
7. Business events have a named owner.
8. Scheduling is split into base availability and geographic feasibility.
9. Provider transport is isolated from business domains.
10. Configuration uses Draft -> Preview -> Validate -> Impact -> Publish.
11. Operational CRM uses role-specific workspaces.
12. Existing global UI patterns should be reused before creating new ones.
