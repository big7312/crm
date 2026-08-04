# Testing Strategy

Tests should cover at minimum:

## Tenant isolation

- no cross-tenant lead visibility
- no cross-tenant duplicate matching
- no cross-tenant campaign membership
- no cross-tenant import leakage

## Deduplication

- exact matches
- normalized email
- normalized phone
- composite rules
- false-positive review
- merge preservation

## Campaign membership

- same Lead in multiple campaigns
- same Contact in multiple campaigns
- independent statuses
- independent priorities
- exclusions

## Attribution

- original source remains immutable
- campaign memberships do not overwrite source
- provider remains traceable

## Consent / blacklist

- blocked outbound actions
- revoked consent
- channel-specific restrictions
- expired blacklist entries if supported

## Imports

- dry-run
- partial errors
- duplicate handling
- idempotency
- invalid records

## Conversion

- B2B conversion
- B2C conversion
- existing Contact
- existing Account
- multiple opportunities
- campaign history preservation
