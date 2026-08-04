# Deduplication

Deduplication is tenant-configurable.

## Rule dimensions

Rules may use:

- email
- normalized phone
- tax/fiscal code
- VAT number
- company domain
- company name
- first name
- last name
- postal address
- external ID
- combinations of fields

## Match types

Supported strategies may include:

- exact
- normalized exact
- case-insensitive
- phone normalization
- email normalization
- composite match
- fuzzy match in later phases

## Actions

Possible outcomes:

- allow
- warn
- block
- create duplicate candidate
- request review
- suggest merge

Do not auto-merge by default.

## Merge

Merge must:

- preserve history
- preserve source provenance
- preserve campaign memberships
- preserve activities
- preserve audit data
- resolve conflicting fields explicitly
- record merge lineage

## Scope

Deduplication must always be tenant-scoped.

Cross-tenant matching is forbidden.
