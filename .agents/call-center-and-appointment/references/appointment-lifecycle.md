# Appointment Lifecycle

Baseline semantic states:

- pending_confirmation
- confirmed
- cancelled
- no_show
- completed
- rescheduled

Tenant labels are configurable.

## Transitions

Transitions should be governed through state-machine rules.

Examples:

pending_confirmation -> confirmed
pending_confirmation -> cancelled
confirmed -> completed
confirmed -> no_show
confirmed -> cancelled
confirmed -> rescheduled

Do not update status directly when transition rules exist.

## Reschedule

Prefer preserving history.

Possible implementation:

- maintain same appointment with transition history and reschedule records;
or
- create replacement appointment linked to original.

Whichever model is selected must support:

- original booking;
- previous time;
- new time;
- actor;
- reason;
- reschedule count.

## Cancellation

Cancellation should capture:

- actor;
- reason;
- timestamp;
- whether callback/requeue is required.

After cancellation, invoke queue eligibility recalculation where configured.

## Completion

Appointment completion may produce an Appointment Outcome.

Do not automatically create Opportunity unless an administrator configured that automation.
