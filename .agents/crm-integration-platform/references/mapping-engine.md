# Mapping Engine

Mapping bridges provider schemas and CRM configuration.

## Mapping types

Support:

- object mapping;
- field mapping;
- value mapping;
- default values;
- transformations.

## Direction

Each mapping must declare:

- inbound
- outbound
- bidirectional

## Transformations

Allowed transformations should be safe/declarative.

Examples:

- trim
- lowercase
- phone normalization
- date conversion
- concatenation
- lookup value map
- numeric conversion

Do not allow arbitrary tenant code execution.

## Custom fields

Mapping engine must work with configurable CRM fields through `crm-configuration-engine`.

## Validation

Configuration publication should detect:

- missing required target field;
- incompatible types;
- invalid enumeration mapping;
- deleted CRM field;
- unsupported provider field;
- circular sync risks where detectable.
