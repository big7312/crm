# F2 Configuration Type Registry

F2.4 introduces the supported configuration type registry.

The registry is the backend contract that tells Configuration Engine services how each supported metadata type is validated, analyzed, published, cached and authorized.

## Supported F2 Types

```text
configurable_module
custom_field
layout
list_view
validation_rule
```

These are the only F2 configuration types accepted by the foundation registry.

## Registry Contract

Each type definition exposes:

- technical type key;
- label;
- classification;
- schema validator identifier;
- dependency extractor identifier;
- publish handler identifier;
- cache namespace;
- operation-to-permission mapping;
- runtime snapshot support flag.

The identifiers are stable service contract names. F2.4 does not yet implement the concrete validators, dependency extractors or publish handlers; later F2 tasks will bind implementations to these contracts.

## Operation Permissions

All supported F2 types use the F2 configuration permission vocabulary:

| Operation | Permission |
|---|---|
| `view` | `admin.configuration.view` |
| `edit_draft` | `admin.configuration.drafts.edit` |
| `validate` | `admin.configuration.validate` |
| `analyze_impact` | `admin.configuration.impact.analyze` |
| `publish` | `admin.configuration.publish` |
| `archive` | `admin.configuration.archive` |
| `view_history` | `admin.configuration.history.view` |

## Model Enforcement

`ConfigurationDefinition` validates `config_type` against the registry before saving.

This prevents tenant configuration from introducing arbitrary configuration types such as scripts, raw SQL metadata or unsupported workflow definitions.

## Out Of Scope

F2.4 does not implement:

- concrete schema validators;
- concrete dependency extractors;
- concrete publish handlers;
- admin configuration API endpoints;
- runtime metadata API;
- Admin Configuration UI.

Those belong to later F2 tasks.

## Tests

`ConfigurationTypeRegistryTest` verifies:

- supported F2 type keys are deterministic;
- registry contracts are stable;
- operations resolve to F2 system permissions;
- unknown types are rejected;
- unsupported operations are denied;
- `ConfigurationDefinition` accepts only registered types.
