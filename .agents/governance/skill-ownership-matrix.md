# Skill Ownership Matrix

| Concept | Absolute owner | Consumers |
|---|---|---|
| Global architecture invariants | crm-solution-architect | all |
| Tenant isolation | crm-solution-architect | all |
| Canonical language | crm-solution-architect + governance | all |
| Metadata/config lifecycle | crm-configuration-engine | all domains |
| Workflow/rule engine mechanics | crm-configuration-engine | all domains |
| Permission configuration mechanics | crm-configuration-engine | all domains |
| Lead / Lead Source / Provider | campaign-and-lead-management | call, sales, integrations |
| Campaign / CampaignMember | campaign-and-lead-management | call, sales, analytics |
| Consent / blacklist / lead quality | campaign-and-lead-management | call, integrations |
| CallAttempt / CallOutcome / Callback | call-center-and-appointment | campaigns, analytics |
| Call queue / eligibility | call-center-and-appointment | operator workspace |
| Appointment lifecycle | call-center-and-appointment | territory, sales |
| Base availability / capacity | call-center-and-appointment | territory |
| Geographic hierarchy / Territory | territory-and-scheduling | call, sales |
| Geographic assignment | territory-and-scheduling | campaigns, call |
| Travel metrics / route plans | territory-and-scheduling | appointment UX |
| Opportunity | sales-domain | campaigns, appointments, integrations |
| Sales pipeline semantics | sales-domain | configuration, UI |
| Product commercial lines | sales-domain | integrations |
| Quote / QuoteVersion | sales-domain | integrations |
| Contract / Order / Renewal / Commission | sales-domain | integrations |
| Provider adapter / connector | crm-integration-platform | domains |
| External IDs / mappings / sync | crm-integration-platform | domains |
| Public integration API conventions | crm-integration-platform | domains |
| Information architecture | modern-ui-ux | all user-facing features |
| Role-based workspaces | modern-ui-ux | all |
| Tables/split-view/Kanban/timeline/maps UX | modern-ui-ux | all |
| Configuration builder UX | modern-ui-ux | crm-configuration-engine |
| Dashboard visualization UX | modern-ui-ux | all analytics |
| Mobile CRM interaction | modern-ui-ux | all relevant domains |

## Rule

A concept has one semantic owner.
Consumer skills may define handoff contracts, never duplicate business truth.
