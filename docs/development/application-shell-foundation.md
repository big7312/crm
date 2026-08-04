# Application Shell Foundation

F0.13 adds the frontend application shell foundation.

The shell provides stable layout and navigation structure without implementing CRM domains.

## Scope

- Desktop rail navigation.
- Sticky header with global action slots.
- Main content landmark.
- Mobile bottom navigation foundation.
- Disabled placeholders for future process-oriented areas.
- Tests for shell landmarks, active route and disabled future actions.

## Navigation Philosophy

Primary navigation follows the process-oriented IA from `modern-ui-ux`:

- Foundation, available in F0;
- Today, future;
- Work, future;
- Customers, future;
- Sales, future;
- Campaigns, future;
- Calendar, future;
- Map, future;
- Analytics, future;
- Admin, future.

Future areas are visibly disabled and marked as later. They must not be treated as available functionality.

## Global Slots

The header includes disabled slots for:

- Search;
- Command;
- New.

These prepare layout and keyboard focus order for Global Search, Command Palette and Quick Create without implementing those capabilities in F0.13.

## Accessibility

- Shell exposes navigation landmarks.
- Main content has a stable skip-link target.
- Active navigation uses `aria-current="page"`.
- Disabled future navigation uses `aria-disabled="true"`.
- Mobile navigation is limited to five primary destinations.

## Out Of Scope

- Login UI.
- Authenticated user menu.
- Real role-based workspaces.
- Global Search.
- Command Palette.
- Quick Create.
- Context Drawer.
- Tables, Kanban, Timeline, Map and Calendar.
