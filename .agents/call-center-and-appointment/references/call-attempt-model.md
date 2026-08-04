# Call Attempt Model

Every dialing attempt is durable.

## Lifecycle

Suggested technical lifecycle:

created
-> initiated
-> ringing
-> answered
-> ended

Alternate terminal states:

- no_answer
- busy
- failed
- rejected
- cancelled

Provider-specific states must map into canonical internal states.

## Correlation

Use:

- tenant_id
- provider
- external_call_id

to correlate asynchronous telephony events.

Provider callbacks must be idempotent.

## Metrics

A Call Attempt must support calculation of:

- calls made
- calls/hour
- answered calls
- contact rate
- duration
- attempts/contact
- busy/no-answer/invalid
- calls -> appointment
- contact -> appointment

Never depend only on aggregated counters.
