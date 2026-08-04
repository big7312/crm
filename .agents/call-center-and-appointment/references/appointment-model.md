# Appointment Model

Appointment is a business entity, not only a calendar event.

## Mode

Appointment mode must be immediately identifiable:

- physical
- phone
- video
- other

## Duration

Duration may originate from:

1. appointment type default;
2. product/type configuration;
3. operator override when permitted.

Always persist effective start/end values.

## Relationships

Appointment may relate to:

- Lead
- Contact
- Account
- Campaign Member
- Campaign
- Product
- Agent
- Booking Operator

Avoid forcing every optional relationship.

## Physical appointments

May require:

- address
- locality
- postal code
- province/region
- future geocoding status

## Phone/video appointments

May require:

- phone;
- meeting URL;
- connection instructions.
