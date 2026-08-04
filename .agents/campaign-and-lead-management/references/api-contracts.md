# API Contracts

The lead/campaign APIs should expose stable resources.

Suggested REST resources:

- /leads
- /lead-sources
- /lead-providers
- /campaigns
- /campaign-members
- /lead-scores
- /duplicate-candidates
- /blacklist
- /consents
- /imports

GraphQL may expose equivalent query capabilities.

REST and GraphQL must use the same business services.

## Bulk operations

Bulk endpoints must:

- be tenant-scoped
- be auditable
- support dry-run where destructive
- enforce deduplication
- enforce consent/blacklist rules
- return structured errors
