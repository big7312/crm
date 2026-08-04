# Integration Domain Model

## Integration Provider

Represents a connector type.

Examples:

- 3CX
- WordPress
- Shopify
- FattureInCloud
- Generic REST API
- Google Calendar
- Microsoft 365
- ERP X

Suggested fields:

- id / provider_key
- name
- category
- auth_types
- capabilities
- adapter_version
- active
- documentation metadata

Provider is global/platform-level configuration.

---

## Integration Connection

Represents one tenant's configured connection to one provider.

Suggested fields:

- id
- tenant_id
- provider_key
- name
- status
- auth_type
- credential_reference
- provider_account_reference
- configuration
- health_status
- last_success_at
- last_error_at
- created_by
- created_at
- updated_at

---

## External Record Link

Maps a CRM record to an external record.

Recommended fields:

- tenant_id
- connection_id
- crm_entity_type
- crm_entity_id
- external_object_type
- external_id
- external_parent_id nullable
- external_version nullable
- last_synced_at
- metadata

Unique constraints must consider connection and object type.

---

## Object Mapping

Maps external object semantics to CRM module/domain semantics.

Example:

Shopify Customer -> Contact
ERP Customer -> Account
Website Form Submission -> Lead

---

## Field Mapping

Suggested fields:

- object_mapping_id
- external_field
- crm_field
- direction
- transform
- required
- default_value
- conflict_policy
- active

---

## Value Mapping

Maps enumerations.

Example:

External:
"ACTIVE"

CRM:
"Customer Active"

---

## Sync Job

One unit of asynchronous integration work.

Suggested fields:

- tenant_id
- connection_id
- operation
- entity reference
- external reference
- payload reference
- status
- attempts
- next_attempt_at
- created_at
- completed_at

---

## Sync Run

Represents a bulk or scheduled sync execution.

Tracks:

- started
- completed
- created
- updated
- skipped
- failed
- cursor
- error summary

---

## Integration Error

Structured failure record.

Fields:

- connection
- job/run
- error category
- provider code
- sanitized message
- retryable
- attempts
- resolved
- timestamps

---

## Reconciliation Issue

Represents a detected inconsistency between CRM and external system.

Examples:

- missing external record
- missing CRM link
- divergent state
- stale synchronization
- orphaned external ID
