# Availability and Capacity

Use one central Availability Service.

## Inputs

Availability should evaluate:

- user/agent working hours;
- time zone;
- time off;
- existing appointments;
- appointment duration;
- before buffer;
- after buffer;
- daily capacity;
- appointment-type constraints;
- territory/day constraints;
- future travel-time constraints.

## Working hours

Administrators configure working schedules.

Support:

- weekly schedule;
- date-specific override;
- inactive days.

## Time off

Users may register:

- vacation;
- leave;
- illness;
- personal unavailability;
- other configured reason.

## Daily capacity

Support configurable limits such as:

- maximum appointments/day;
- optional max by appointment type.

Capacity is distinct from free calendar time.

## Buffers

Appointment type or agent may define:

- buffer before;
- buffer after.

Define precedence centrally.

## Best slot suggestions

Suggested slots should be ranked, not merely returned unsorted.

Phase 1 ranking may use:

- earliest valid;
- schedule compactness;
- agent preference;
- territory/day match.

Travel-time optimization belongs to future territory/scheduling logic.
