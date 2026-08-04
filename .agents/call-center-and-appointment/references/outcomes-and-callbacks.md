# Outcomes and Callbacks

## Outcome configuration

Each outcome may define:

- label
- semantic category
- active
- callback_required
- callback_optional
- callback_delay_default
- appointment_allowed
- appointment_required
- campaign_member_transition
- temporary_exclusion
- permanent_exclusion
- notes_required
- reason_required

Configuration belongs to `crm-configuration-engine`.

## Callback

Callback must be structured.

When an operator chooses a callback outcome, allow:

- exact date/time;
- optional time window;
- notes;
- reassignment only when permitted.

A due callback should normally outrank general queue work.

## Closing a call

Closing workflow:

1. technical call state has terminal status;
2. operator selects business outcome;
3. required fields validated;
4. callback or appointment created if required;
5. Campaign Member state updated through domain service;
6. queue eligibility recalculated;
7. business event emitted.
