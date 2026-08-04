# Territory Model

Territory is a tenant-defined business construct.

Examples:

- Milano Nord
- Lombardia Enterprise
- Area Tecnica Toscana
- Zona Commerciale 12

## Territory type

Support configurable types.

Initial semantic distinction may include:

- commercial
- operational/technical

Operational/technical distinction is Phase 2,
but territory_type should exist early enough to avoid redesign.

## Territory rules

A territory can include multiple geographic rules.

Example:

Milano Nord:
- Municipality = Milano
- PostalCode IN [20121, 20122, ...]
- Municipality = Sesto San Giovanni

Avoid duplicating geographic rows simply to define territories.

## Overlap

Territories may overlap.

Overlap is valid and must be handled by assignment priority/rules.
