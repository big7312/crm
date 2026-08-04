# Domain Model

## Call Attempt

Represents one concrete dialing attempt.

Recommended fields:

- id
- tenant_id
- campaign_member_id nullable
- subject_type
- subject_id
- operator_id
- assigned_agent_id nullable
- provider
- external_call_id
- started_at
- ringing_at
- answered_at
- ended_at
- technical_status
- duration_seconds
- business_outcome_id nullable
- notes nullable
- callback_id nullable
- appointment_id nullable
- created_at

Technical status and business outcome must remain separate.

---

## Call Outcome

Tenant-configurable definition.

Suggested semantic categories:

- reached
- not_reached
- callback
- appointment
- not_interested
- wrong_number
- invalid
- completed
- excluded

Each configured outcome may define behavioral flags.

---

## Callback

Recommended fields:

- id
- tenant_id
- subject_type
- subject_id
- campaign_member_id nullable
- operator_id
- originating_call_attempt_id
- scheduled_at
- window_start nullable
- window_end nullable
- status
- completed_call_attempt_id nullable
- notes
- created_at

---

## Appointment

Recommended fields:

- id
- tenant_id
- subject_type
- subject_id
- account_id nullable
- campaign_member_id nullable
- appointment_type_id
- status_id
- outcome_id nullable
- assigned_agent_id
- booked_by_user_id
- start_at
- end_at
- duration_minutes
- timezone
- address fields nullable
- latitude/longitude nullable future-ready
- meeting_url nullable
- phone nullable
- product_id nullable
- campaign_id nullable
- notes
- original_start_at
- cancellation_reason nullable
- reschedule_count
- created_at
- updated_at

---

## Appointment Type

Configurable definition.

May include:

- name
- semantic mode: physical | phone | video | other
- default duration
- allowed durations
- required fields
- buffer_before
- buffer_after
- travel_sensitive
- active

---

## Appointment Status

Configurable labels mapped to stable semantic categories.

Baseline semantics:

- pending_confirmation
- confirmed
- cancelled
- no_show
- completed
- rescheduled

---

## Appointment Outcome

Separate from appointment status.

Examples:

- qualified
- not interested
- follow-up required
- opportunity candidate
- technical visit required

Do not overload status with business outcome.
