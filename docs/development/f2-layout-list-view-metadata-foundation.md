# F2 Layout and List View Metadata Foundation

F2.15 adds typed presentation metadata for future record pages and list workspaces.

This is a foundation step. It does not implement operational CRM record screens and does not add a visual layout/list view builder yet.

## Scope

Implemented:

- `configuration_layouts`;
- `configuration_layout_sections`;
- `configuration_layout_fields`;
- `configuration_list_views`;
- `configuration_list_view_columns`;
- tenant-scoped Eloquent models for each table;
- layout field placement validation against the current module target;
- list view column validation against the current module target;
- list view filter validation through the existing expression tree validator;
- dependency extraction for layout/list view references to custom fields;
- runtime metadata snapshots containing published layouts and list views;
- admin read endpoints for layouts and list views;
- read-only presentation metadata preview in the Admin Configuration workspace.

Out of scope:

- visual layout builder;
- saved personal/team view UI;
- operational CRM list screens;
- core field placement beyond custom field metadata;
- layout migration wizard;
- screenshots.

## Backend Contract

Admin read endpoints:

- `GET /api/v1/admin/configuration/layouts`;
- `GET /api/v1/admin/configuration/list-views`.

Both endpoints:

- require `admin.configuration.view`;
- use tenant context from middleware;
- support optional `module` query filtering;
- return typed presentation metadata without exposing persistence models directly.

## Runtime Contract

Published runtime metadata for a module now includes:

- `layouts`;
- `list_views`;
- existing `custom_fields`;
- configuration version evidence.

Runtime still reads only published snapshots, not draft metadata.

## Dependency Contract

Layout and list view references to custom fields are stored in `configuration_dependencies`.

List view filters use the existing expression tree DSL. SQL or script-like filters remain unsupported.

## Verification

Automated coverage verifies:

- metadata tables exist;
- layout placements reference fields from the same module;
- list view filters validate operator compatibility;
- dependency graph includes layout/list view field references;
- runtime snapshot includes published layout and list view metadata.
