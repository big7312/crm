# F2 Custom Field Metadata Foundation

F2.6 introduces tenant-scoped custom field metadata.

This foundation lets future configuration services define custom fields for known module targets without implementing CRM record storage or runtime forms.

## Scope

Implemented:

- `custom_field_definitions` table;
- `custom_field_options` table for picklist-like fields;
- tenant-scoped Eloquent models;
- F2 custom field type registry;
- module target validation;
- stable `api_name` separate from label;
- protected technical boundaries;
- option validation for option-based field types;
- tenant isolation through model scope and composite foreign keys.

Out of scope:

- storing custom field values on CRM records;
- Account, Contact or Lead runtime tables;
- lookup fields and related-record expressions;
- field type migration planning;
- publishing workflow;
- runtime metadata API;
- admin configuration UI.

## Supported F2 Field Types

F2.6 supports:

- `text`;
- `long_text`;
- `integer`;
- `decimal`;
- `currency`;
- `percentage`;
- `boolean`;
- `date`;
- `datetime`;
- `email`;
- `phone`;
- `url`;
- `picklist`;
- `multi_select`.

Lookup-style fields are deferred because they require runtime relationship contracts that belong to later domain phases.

## Custom Field Definition

Each custom field definition includes:

- tenant;
- configurable module target;
- optional configuration definition identity;
- stable `api_name`;
- label and description;
- field type;
- lifecycle status;
- system-defined flag;
- required/search/filter/sort/unique flags;
- sensitivity classification;
- default value payload;
- validation rules payload;
- UI options payload;
- display order.

JSON is limited to controlled metadata fragments. It is not used as generic record storage.

## Technical Boundaries

Direct updates cannot change:

- target module;
- configuration definition identity;
- API name;
- field type;
- system-defined flag.

Label, description, UX flags and sensitivity metadata can evolve without changing the technical identity.

Unsafe field type change handling is intentionally deferred to F2.7, where the compatibility matrix and migration planning will define allowed transitions.

## Options

`custom_field_options` can be attached only to field types that support options:

- `picklist`;
- `multi_select`.

Option values use stable lower snake case identifiers and labels remain editable.

## Tenant Isolation

The model uses the standard tenant scope.

The database also enforces tenant-safe relationships:

- custom fields can reference only module targets from the same tenant;
- custom fields can reference only configuration definitions from the same tenant;
- options can reference only custom fields from the same tenant;
- API names are unique per tenant and module target.

## Verification

Automated coverage verifies:

- schema existence;
- supported type registry;
- unknown type rejection;
- UUID usage;
- tenant scoping;
- duplicate API name rejection per tenant/module;
- API name format validation;
- module target support validation;
- configuration definition type validation;
- cross-tenant FK rejection;
- protected technical boundaries;
- option support and duplicate option rejection.
