# Configuration Contracts

The following elements should be configurable through `crm-configuration-engine`:

- lead statuses
- lead quality statuses
- lead sources
- lead providers
- campaign types
- campaign member statuses
- campaign priorities
- exclusion reasons
- deduplication rules
- scoring rules
- blacklist reasons
- consent categories
- field layouts
- custom fields
- validation rules
- loss/qualification reasons where relevant

Configuration changes must follow the lifecycle and dependency rules
defined by `crm-configuration-engine`.

Avoid duplicating a separate configuration mechanism in this skill.
