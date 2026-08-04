# Canonical Language

Use canonical internal names consistently:

- Lead
- Contact
- Account
- Campaign
- CampaignMember
- CallAttempt
- Callback
- Appointment
- Territory
- Opportunity
- OpportunityLine
- Product
- Quote
- QuoteVersion
- QuoteLine
- SalesOrder
- Contract
- CommissionEntry
- IntegrationProvider
- IntegrationConnection

Reserved distinctions:

- status = lifecycle classification
- stage = position inside a pipeline
- state = machine/process state
- outcome = result of an activity
- type = structural subtype
- category = grouping/classification
- owner = responsible user
- assignee = user assigned to perform a concrete task/appointment
- source = acquisition origin
- provider = external supplier/system

UI labels may be localized/customized, but code/domain names stay canonical.
