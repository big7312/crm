# Reminders

Phase 1 requires reminders for:

- customer;
- agent.

Channels initially depend on available integrations.

The reminder domain should support future:

- email;
- SMS;
- WhatsApp;
- push.

## Reminder definition

Recommended fields:

- appointment
- recipient
- channel
- scheduled_at
- template
- status
- attempts
- last_error

## Scheduling

Reminder timing should be configurable.

Examples:

- 24 hours before;
- 2 hours before.

Use asynchronous jobs where appropriate.

Reminder sending must be idempotent.

Cancellation/rescheduling must update pending reminders.
