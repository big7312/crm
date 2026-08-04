# Domain Model

## Lead

Represents a commercial interest signal, inbound request, prospect or acquisition target.

Recommended fields:

- id
- tenant_id
- status
- original_source_id
- source_provider_id
- source_external_id
- owner_id
- created_at
- qualified_at
- converted_at
- quality_status_id
- score
- score_updated_at
- primary_contact_data
- company_data when available
- address data
- do_not_contact derived flag
- created_by
- updated_by

Lead may be B2B or B2C.

Do not force creation of Account before enough company information exists.

---

## Lead Source

Describes acquisition origin.

Examples:

- Manual
- CSV Import
- API
- Web Form
- Meta Lead Ads
- Google Ads
- Referral
- Inbound Call
- Partner Portal

Source taxonomy is tenant-configurable.

---

## Lead Source Provider

Optional entity representing a supplier or intermediary that delivered the lead.

Examples:

- external lead vendor
- agency
- affiliate
- partner

Provider is independent from Lead Source.

---

## Campaign

Represents a marketing/commercial initiative.

Required minimum:

- id
- tenant_id
- name
- direction: inbound | outbound | mixed
- status
- start_date
- end_date
- priority
- budget
- actual_cost
- currency
- owner/team
- created_at

Campaign may be used only for analytics or as an operational work source.

---

## Campaign Member

First-class association between Campaign and Lead/Contact.

Recommended fields:

- id
- tenant_id
- campaign_id
- subject_type
- subject_id
- member_status
- priority_override
- added_at
- first_contact_at
- last_contact_at
- qualified_at
- converted_at
- excluded_at
- exclusion_reason
- appointment_id nullable
- opportunity_id nullable
- source_snapshot
- cost_allocation nullable

A Campaign Member must not duplicate global Lead state.

---

## Lead Quality Status

Configurable taxonomy.

Examples:

- valid
- duplicate
- out_of_target
- invalid_phone
- unreachable
- incomplete
- suspicious
- rejected

Quality classification may be manual, rule-based or AI-assisted.

---

## Duplicate Candidate

Represents a possible duplicate relationship.

Fields:

- source_record
- candidate_record
- matching_rule
- confidence
- status
- reviewed_by
- reviewed_at
- merge_decision

---

## Consent

Consent must be modeled separately from a generic boolean.

Suggested attributes:

- subject
- channel
- legal_basis
- status
- source
- captured_at
- expires_at
- revoked_at
- evidence_reference
