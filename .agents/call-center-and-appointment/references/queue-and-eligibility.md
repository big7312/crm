# Queue and Eligibility

The operator queue is a server-side prioritised work projection.

It is not a Campaign.

## Candidate inputs

Queue candidates may originate from:

- Campaign Members
- directly assigned Leads
- Contacts assigned for follow-up
- callbacks

## Eligibility service

A central eligibility service must evaluate:

- tenant
- user/operator permission
- subject active state
- campaign active state
- campaign date validity
- campaign priority
- assignment
- consent
- blacklist
- valid phone
- max attempts
- minimum retry interval
- pending callback
- active appointment
- exclusion
- temporary suspension

## Priority

Priority may combine:

- explicit callback due time
- campaign member priority override
- campaign priority
- aging
- SLA
- optional future scoring

The formula must be configurable or centrally defined, never duplicated client-side.

## Concurrency

When multiple operators consume the same public queue,
the system must prevent simultaneous acquisition of the same work item.

Use lease/claim semantics.

Suggested states:

- available
- claimed
- in_progress
- released
- completed
- temporarily_ineligible

Claims need expiration/recovery.
