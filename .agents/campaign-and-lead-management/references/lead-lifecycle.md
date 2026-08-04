# Lead Lifecycle

A Lead is a commercial interest signal, not necessarily a permanent customer record.

Suggested baseline states:

- New
- Open
- In Progress
- Qualified
- Disqualified
- Converted
- Archived

Tenant administrators may configure labels and transitions,
but the internal semantic meaning must remain stable enough for reporting.

## Qualification

Qualification may capture:

- interest
- budget
- need
- timing
- target fit
- contactability
- business fit

Qualification should not automatically create an Opportunity unless explicitly configured.

## Conversion

Conversion may create or link:

- Contact
- Account
- Opportunity

Possible flows:

### B2C

Lead -> Contact -> optional Opportunity

### B2B

Lead -> Contact + Account -> optional Opportunity

Existing customers may create a new Opportunity without requiring a new Contact.

## Re-entry

A Contact or Account may become a member of a new Campaign without recreating the original Lead.

If a new external acquisition creates a genuinely new commercial interest,
the tenant may choose to create a new Lead even when the person already exists,
as long as deduplication and linkage rules preserve identity and history.

## Assignment history

Every ownership change should be auditable.

Never store only the current owner if historical reporting depends on assignment changes.
