# Campaign Model

## Campaign types

A campaign may be:

- inbound
- outbound
- mixed

Campaign classification may be extended by the tenant.

## Campaign priority

Priority influences operational ordering.

Priority must support:

- campaign default priority
- optional campaign member override
- deterministic tie-breaking
- temporary suspension
- date validity

Priority must not implicitly change record ownership.

## Campaign membership

Lead and Contact are both valid Campaign Member subjects.

Account membership may be added later if required,
but do not infer it automatically from Contact membership.

## Membership statuses

Statuses are tenant-configurable.

Suggested semantic baseline:

- Added
- Ready
- In Progress
- Reached
- Qualified
- Appointment
- Converted
- Excluded
- Completed

The system should preserve internal semantic categories even when labels are customized.

## Costs

Campaign should support:

- planned budget
- actual cost
- optional cost breakdown
- optional lead provider costs
- cost per acquired member when available

Avoid storing only derived KPIs.

Derived metrics must be computed from durable facts.
