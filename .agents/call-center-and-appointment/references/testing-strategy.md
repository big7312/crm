# Testing Strategy

## Call attempts

Test:

- creation before dial;
- provider correlation;
- duplicate webhook events;
- busy/no-answer;
- answered duration;
- failed calls;
- missing provider event;
- manual outcome after technical end.

## Queue

Test:

- priority;
- max attempts;
- retry interval;
- callback precedence;
- blacklist;
- consent;
- campaign suspension;
- concurrent operators;
- claim expiration;
- release/requeue.

## Call outcomes

Test:

- required notes;
- callback required;
- appointment required;
- exclusion;
- campaign member transition.

## Appointments

Test:

- valid slots;
- conflicting appointments;
- time off;
- daily capacity;
- buffers;
- duration override;
- physical/phone/video;
- cancellation;
- no-show;
- completion;
- reschedule history.

## Requeue

Test cancellation -> queue eligibility for all configured policies.

## Tenant isolation

Telephony events, queue claims, appointments and calendars must never cross tenant boundaries.

## Permissions

Test operator, manager and agent visibility and actions.
