# Canonical Domain Language

Internal code, database/domain names and events use English canonical names.

| Canonical term | Meaning |
|---|---|
| Lead | unnormalized/early commercial interest signal |
| Contact | known person |
| Account | company/organization/customer organization |
| Campaign | marketing/commercial initiative |
| CampaignMember | Lead/Contact participation in a Campaign |
| LeadSource | acquisition origin |
| LeadSourceProvider | supplier/intermediary of the lead |
| CallAttempt | one concrete dialing attempt |
| CallOutcome | business result classified after a call |
| Callback | structured future call commitment |
| Appointment | business appointment entity |
| Territory | tenant-defined geographic business area |
| Opportunity | one concrete sales initiative |
| OpportunityLine | product/service line in an Opportunity |
| Quote | commercial quote identity |
| QuoteVersion | immutable issued revision |
| QuoteLine | line belonging to a QuoteVersion |
| SalesOrder | accepted commercial order |
| Contract | contractual commercial relationship |
| CommissionEntry | calculated commission fact |
| IntegrationProvider | connector/provider type |
| IntegrationConnection | one tenant connection to provider |

## Reserved semantic words

- `status`: lifecycle classification
- `stage`: ordered position in a pipeline
- `state`: state-machine state
- `outcome`: result of an activity
- `type`: structural subtype
- `category`: grouping/classification
- `owner`: person responsible for a record
- `assignee`: person assigned to execute an activity
- `source`: acquisition origin
- `provider`: supplying/external system

UI translations may use Italian labels such as Azienda or Affare,
but internal semantics remain canonical.
