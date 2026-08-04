# Business Events

Emit durable business events for meaningful lifecycle changes.

Examples:

- LeadCreated
- LeadImported
- LeadAssigned
- LeadQualified
- LeadDisqualified
- LeadConverted
- LeadQualityChanged
- LeadScoreChanged
- CampaignCreated
- CampaignMemberAdded
- CampaignMemberExcluded
- CampaignMemberQualified
- CampaignMemberConverted
- DuplicateDetected
- DuplicateResolved
- ConsentGranted
- ConsentRevoked
- BlacklistAdded
- BlacklistRemoved

Events must include tenant context.

Use the CRM Business Event Ledger defined by `crm-solution-architect`.

Do not replace operational tables with event sourcing.
