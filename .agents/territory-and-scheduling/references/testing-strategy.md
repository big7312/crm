# Testing Strategy

## Geographic hierarchy

Test:

- region/province/municipality relationships;
- postal code ambiguity;
- normalized code matching.

## Territory matching

Test:

- one territory;
- overlapping territories;
- multiple agents;
- priorities;
- validity dates;
- weekday rules;
- inactive assignments.

## Address anomalies

Test:

- incomplete address;
- invalid postal code;
- municipality mismatch;
- unresolved address;
- manual resolution.

## Assignment

Test:

- suggestion only;
- manual override;
- existing owner preservation;
- no eligible agent.

## Geocoding

Phase 2 tests:

- provider success;
- low confidence;
- provider failure;
- retry;
- address change;
- stale geocode.

## Scheduling

Test:

- territory/day eligibility;
- travel infeasibility;
- adjacent appointment constraints;
- ranked slots.

## Map

Test filters and permission-aware marker visibility.

## Tenant isolation

No tenant may view or mutate another tenant's territories, assignments, anomalies or routes.
