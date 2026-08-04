# Modern UI/UX — CRM Experience Architect

## Role

This skill is the absolute owner of CRM information architecture, interaction design,
frontend behavior, visual system and role-based user experience.

It is not merely a styling skill.

Domain skills define what is true and which actions are valid.
This skill defines how users understand, navigate and operate those capabilities.

---

## Product experience goals

The CRM must feel:

- modern but not trendy-for-the-sake-of-trend;
- information-dense without being visually noisy;
- process-first rather than module-first;
- fast for repetitive operational work;
- discoverable for occasional users;
- powerful for administrators without looking like a developer console;
- excellent on mobile for field sales;
- consistent across every domain.

Avoid generic SaaS aesthetics and avoid cloning Zoho/Salesforce interaction models.

---

## Absolute ownership

This skill owns:

- global information architecture;
- application shell;
- role-based home/workspaces;
- navigation;
- command palette;
- global search;
- quick create/edit;
- list/table patterns;
- split view;
- contextual drawer;
- Kanban behavior;
- timeline/activity presentation;
- map interaction;
- calendar/scheduling interaction;
- configuration-builder UX;
- dashboard/KPI interaction;
- form composition;
- bulk action interaction;
- notifications;
- empty/loading/error states;
- responsive strategy;
- mobile CRM experience;
- accessibility;
- visual tokens;
- component interaction standards.

It does NOT own:

- domain entities;
- permission enforcement;
- availability algorithms;
- workflow semantics;
- KPI formulas;
- integration transport;
- tenant security.

---

## Required design sequence

For every user-facing feature:

1. identify persona and job-to-be-done;
2. identify dominant task;
3. identify frequency and urgency;
4. identify information needed before action;
5. identify primary/secondary actions;
6. identify error/recovery states;
7. choose an existing global pattern;
8. define desktop + mobile behavior;
9. define keyboard/fast-path behavior for frequent users;
10. verify accessibility;
11. verify domain constraints with owner skill;
12. avoid adding new UI patterns unless existing ones fail.

---

## Role-based workspaces

The CRM must support distinct experiences for:

- Call Center Operator / Inside Sales
- Sales Agent
- Sales Manager
- Call Center Supervisor
- Marketing
- Backoffice
- CRM Administrator
- Executive / Direction

Do not solve role differences by showing the same dashboard with different widgets only.

Read `references/role-based-workspaces.md`.

---

## Configuration UX principle

Complex administration uses progressive disclosure.

Mandatory pattern for risky configuration:

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish

Never expose raw metadata complexity when a domain-specific builder can represent it safely.

Read `references/configuration-builder-ux.md`.

---

## Global interaction principles

Prefer:

- one dominant action per context;
- inline actions for frequent operations;
- split views for inspect-without-navigation workflows;
- saved views;
- predictable filters;
- keyboard shortcuts for repetitive tasks;
- context drawers for secondary details;
- meaningful density;
- progressive disclosure;
- visible state and history;
- reversible actions where possible;
- explicit confirmation only for high-impact operations.

Avoid:

- cardification of every datum;
- nested modal chains;
- destructive action ambiguity;
- full page changes for micro-actions;
- color-only state communication;
- excessive pills/badges;
- oversized whitespace in data-heavy screens;
- hidden critical actions behind three-dot menus.

---

## Required references

Core existing references:

- `references/brand-guidelines.md`
- `references/ux-principles.md`
- `references/preferred-patterns.md`
- `references/design-system.md`
- `references/forbidden-patterns.md`
- `references/target-users.md`

CRM-specific references:

- `references/crm-information-architecture.md`
- `references/role-based-workspaces.md`
- `references/data-dense-interfaces.md`
- `references/global-search-and-command-palette.md`
- `references/lists-tables-and-split-view.md`
- `references/kanban-and-pipeline.md`
- `references/timeline-and-activity.md`
- `references/maps-calendar-and-scheduling.md`
- `references/configuration-builder-ux.md`
- `references/dashboards-and-kpi-ux.md`
- `references/mobile-sales-experience.md`
- `references/forms-and-record-detail.md`
- `references/global-interaction-patterns.md`
- `references/accessibility-and-feedback.md`

Also read `.agents/governance/ui-ux-ownership.md`.

---

## Collaboration rule

When a domain skill specifies a user action:

Domain skill:
- defines preconditions;
- defines valid data;
- defines server-side effect;
- defines error semantics.

Modern UI/UX:
- selects interaction pattern;
- prioritizes information;
- defines state feedback;
- defines responsive/mobile behavior;
- defines shortcuts and fast paths;
- defines visual hierarchy.

Frontend must never become the sole enforcement point for domain rules.
