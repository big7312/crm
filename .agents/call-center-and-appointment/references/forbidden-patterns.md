# Forbidden Patterns

Do not:

- use Campaign as the call queue;
- store only aggregate call counters without Call Attempts;
- mix technical call status with operator business outcome;
- trust telephony webhook tenant IDs without safe resolution;
- process provider webhook events non-idempotently;
- put provider-specific 3CX states throughout the domain;
- hard-code call outcomes;
- hard-code appointment status labels as business logic;
- implement retry rules only in the frontend;
- allow two operators to work the same public queue item concurrently;
- represent callbacks as free-text notes;
- model appointment only as a generic calendar event;
- assume every empty calendar slot is bookable;
- duplicate availability logic in web/mobile/API clients;
- overwrite appointment date without retaining reschedule history;
- automatically create Opportunity from every completed appointment;
- bypass blacklist/consent because a call was launched manually;
- let workflows bypass the central eligibility service;
- calculate KPIs only from current statuses;
- place advanced territory routing logic inside this skill;
- tightly couple core domain objects to 3CX;
- require Phase 2/3 AI or recording features for Phase 1 call execution.
