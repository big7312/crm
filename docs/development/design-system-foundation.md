# Design System Foundation

F0.12 defines the first frontend design system foundation.

The goal is to provide reusable primitives and token conventions without implementing CRM workspaces or domain screens.

## Ownership

The design system is owned by `modern-ui-ux`.

Domain skills define valid business actions and constraints. The design system defines presentation, accessibility, responsive behavior and reusable interaction primitives.

## Token Layers

Tokens live in `frontend/src/styles/tokens.css`.

Current token categories:

- brand colors;
- surface colors;
- text colors;
- border colors;
- action colors;
- semantic status colors;
- typography;
- spacing;
- control dimensions;
- radius;
- borders;
- shadows;
- z-index;
- focus;
- motion;
- breakpoints;
- opacity.

Components must use semantic tokens rather than hard-coded colors or arbitrary spacing.

## Primitive Components

Current primitives:

- `Button`;
- `Badge`;
- `Alert`;
- `TextField`;
- `Stack`;
- `Cluster`;
- `Surface`;
- `SkipLink`;
- loading, empty and error states.

These primitives are intentionally small. They establish API shape, accessibility and token usage before richer product patterns are introduced.

## Rules

- Do not create variants for one isolated use case.
- Do not use color as the only state indicator.
- Keep labels visible; placeholders are not labels.
- Avoid nested cards and generic dashboard cardification.
- Keep controls at stable dimensions.
- Use visible focus and keyboard-reachable actions.
- Respect reduced motion.
- Do not document or preview unimplemented CRM features as available.

## Out Of Scope

- Full application shell.
- Role-based workspaces.
- Command Palette.
- Global Search.
- Quick Create/Edit.
- Tables and split view.
- Kanban, Timeline, Map and Calendar.
- Dashboard components.
- Modal, drawer and toast managers.

These will be introduced only when the corresponding F0/F1 steps require them.
