# Geographic Hierarchy

Initial supported levels:

Region
-> Province
-> Municipality
-> Postal Code

## Rules

Use normalized identifiers where possible.

Do not use display name as the only key.

Store external/official codes when available.

Postal Codes may map ambiguously to multiple municipalities in some datasets.
Do not assume global one-to-one mappings.

## Tenant customization

Tenants may group normalized geography into Territories.

Do not let tenants redefine the canonical geographic hierarchy itself unless explicitly required.
