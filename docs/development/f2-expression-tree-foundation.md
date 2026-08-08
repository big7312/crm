# F2 Expression Tree Foundation

F2.8 introduces a safe expression AST validator for future validation rules and list filters.

The expression model is declarative. It does not execute SQL, PHP, JavaScript or tenant-provided code.

## Scope

Implemented:

- AST node validation;
- group operators:
  - `and`;
  - `or`;
  - `not`;
- field condition nodes;
- typed operator compatibility;
- typed value validation;
- unknown field rejection;
- unsupported payload key rejection;
- maximum expression depth;
- maximum condition count;
- serializable validation result payload.

Out of scope:

- expression execution against CRM records;
- SQL/query generation;
- related-record traversal;
- previous-record or event context;
- user context conditions;
- tenant settings expressions;
- validation rule persistence;
- list view persistence.

## AST Shape

Group node:

```json
{
  "type": "group",
  "operator": "and",
  "children": []
}
```

Condition node:

```json
{
  "type": "condition",
  "field": "priority_score",
  "operator": "greater_than",
  "value": 50
}
```

Only the documented keys are accepted.

Unsupported keys such as `sql`, `script`, `callback` or arbitrary payload fragments are rejected.

## Operator Policy

Supported operator families:

- equality:
  - `equals`;
  - `not_equals`;
- comparison:
  - `greater_than`;
  - `greater_than_or_equal`;
  - `less_than`;
  - `less_than_or_equal`;
- text:
  - `contains`;
  - `starts_with`;
- collection:
  - `in`;
  - `not_in`;
- null checks:
  - `is_null`;
  - `is_not_null`;
- date/datetime:
  - `before`;
  - `after`;
  - `on_or_before`;
  - `on_or_after`.

Operators are accepted only when compatible with the target custom field type.

## Safety Limits

Current limits:

- maximum depth: `5`;
- maximum conditions: `25`.

The validator returns structured errors instead of attempting partial execution.

## Field Resolution

Fields are resolved from `CustomFieldDefinition` records for the current tenant and module target.

The validator never trusts labels and never resolves fields across tenants.

## Validation Result

The result includes:

- validity;
- errors;
- warnings;
- referenced field API names;
- condition count;
- maximum depth reached.

This shape is intended for future admin validation and impact-analysis APIs.

## Future Extensions

Later phases may add:

- related-record context with explicit traversal limits;
- event context operators such as changed/changedFrom/changedTo;
- user context predicates;
- tenant setting references;
- compiled runtime evaluators;
- dependency extraction into `configuration_dependencies`.

These additions must preserve the same safety model: no arbitrary code, no raw SQL, bounded complexity and tenant-scoped reference validation.

## Verification

Automated coverage verifies:

- valid nested expressions;
- incompatible operator/type rejection;
- invalid value shape rejection;
- unknown field rejection;
- tenant-scoped field resolution;
- unsupported payload key rejection;
- depth limit;
- condition count limit;
- null operator value rules;
- serializable validation results.
