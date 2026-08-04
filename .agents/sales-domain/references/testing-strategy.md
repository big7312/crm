# Testing Strategy

## Opportunity

Test:

- B2B Opportunity
- B2C Opportunity
- multiple Opportunities per Contact/Account
- manual creation
- permissions
- owner history

## Pipeline

Test:

- correct pipeline
- valid transitions
- invalid transition blocked
- required fields
- stage probability
- stage aging
- won/lost terminal states

## Financial values

Test separation of:

- expected value
- quoted value
- closed value

## Products

Test:

- multiple lines
- snapshot behavior
- later price changes not altering historical documents

## Quotes

Test:

- draft editing
- issuance immutability
- new version creation
- accepted version
- expired/rejected/superseded versions
- PDF/template reproducibility

## Approvals

Test:

- threshold rules
- permission
- approved/rejected state
- audit
- stale approval after commercial changes

## Contracts / Orders

Test lineage from accepted Quote Version.

## Forecast

Test snapshots and forecast accuracy calculations.

## Commissions

Test:

- rules
- splits
- reversals
- paid-entry immutability

## Tenant isolation

No cross-tenant Opportunity, Quote, Contract, Commission or configuration leakage.
