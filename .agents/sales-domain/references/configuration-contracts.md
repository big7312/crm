# Configuration Contracts

Expose through `crm-configuration-engine`:

- pipelines
- pipeline availability rules
- stage labels
- stage semantic categories
- stage order
- allowed stage transitions
- required fields by transition/stage
- probability defaults
- forecast categories
- loss reasons
- competitor lists/settings
- product catalogs
- product categories
- price lists
- discount rules
- approval matrices
- quote statuses
- quote templates
- contract statuses
- renewal rules
- commission plans
- commission rules
- sales dashboard widgets

Do not create a second configuration framework inside `sales-domain`.

Published configuration changes must respect dependency analysis and versioning.
