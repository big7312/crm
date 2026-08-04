# Scheduling Contracts

This skill extends but does not replace the Availability Service
defined by `call-center-and-appointment`.

## Inputs added by geography

- appointment location;
- agent territory/day eligibility;
- previous appointment location;
- next appointment location;
- travel-sensitive appointment flag;
- geographic constraints.

## Availability flow

Base availability:
- working hours
- time off
- appointments
- buffers
- capacity

Then geographic layer:
- territory eligibility
- day/territory rule
- travel feasibility
- optional distance limits

## Slot ranking

Possible geographic ranking factors:

- same territory as adjacent appointments
- lower travel time
- route compactness
- agent territory priority

Ranking must remain explainable.
