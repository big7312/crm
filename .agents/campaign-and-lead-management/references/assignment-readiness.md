# Assignment Readiness

This skill does not own the full assignment engine,
but it defines when a Lead or Campaign Member is eligible to be assigned.

Possible eligibility checks:

- active campaign
- campaign date validity
- not blacklisted
- consent compatible with planned channel
- valid contact data
- not excluded
- below max attempt policy
- not waiting for minimum retry interval
- tenant-specific quality rules
- optional territory readiness

Assignment may later use:

- round robin
- territory
- capacity
- skills
- performance

These algorithms belong to downstream specialist skills.
