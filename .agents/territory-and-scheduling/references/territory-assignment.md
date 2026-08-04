# Territory Assignment

## Matching flow

1. Resolve normalized geography.
2. Find matching active territories.
3. Find active Agent Territory Assignments.
4. Filter by validity period.
5. Filter by weekday.
6. Filter optional appointment/product constraints.
7. Sort by explicit priority.
8. Return one or more suggestions.

## Priority

Priority must be explicit.

Possible dimensions:

- assignment priority
- territory priority
- team preference
- manual override
- future capacity/performance

Do not use database row order as tie breaker.

## Manual override

Permitted users may override suggested assignment.

Store:

- original suggestion
- final agent
- override reason
- actor
- timestamp

## Unmatched address

If geography cannot resolve:

- no auto-assignment;
- create anomaly;
- leave subject assignable manually.

## Existing ownership

Do not overwrite existing owner automatically unless the configured rule explicitly permits it.
