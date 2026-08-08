# F2 Custom Fields Builder UI

F2.14 introduces the first guided custom field builder for CRM administrators.

The builder creates tenant-scoped custom field metadata as a draft configuration. It does not expose raw metadata JSON and does not create CRM business records.

## Scope

Implemented:

- guided custom field draft form inside `/admin/configuration`;
- module target selection from active targets that support custom fields;
- field API name, label, description, field type and sensitivity inputs;
- runtime flags for required, searchable, filterable, sortable and unique value;
- governed options textarea for picklist and multi-select fields;
- preview panel before creating the draft;
- server-backed custom field draft creation;
- validate, impact and publish actions through the existing configuration lifecycle endpoints;
- validation, impact and error outcomes rendered in the workspace;
- protected/system field visibility in the custom fields table.

Out of scope:

- editing an existing custom field;
- field type migration wizard;
- layout/list view placement;
- rich option manager with reorder/color controls;
- screenshots.

## Backend Contract

F2.14 adds:

- `GET /api/v1/admin/configuration/field-types`;
- `POST /api/v1/admin/configuration/fields/drafts`.

The draft creation endpoint:

- requires `admin.configuration.drafts.edit`;
- resolves tenant from middleware;
- does not accept `tenant_id`;
- creates `ConfigurationDefinition`, `CustomFieldDefinition` and a draft `ConfigurationVersion`;
- rejects duplicate API names per tenant and module;
- rejects options for field types that do not support options.

## UX Contract

The UI follows:

```text
Draft -> Validate -> Impact -> Publish -> Observe
```

The administrator sees preview and structured results before publishing. Server-side validation and permissions remain authoritative.

## Verification

Automated coverage verifies:

- field type catalog availability;
- tenant-scoped custom field draft creation;
- duplicate API name validation;
- builder rendering;
- guided draft creation from the UI;
- validation and impact actions from the UI.
