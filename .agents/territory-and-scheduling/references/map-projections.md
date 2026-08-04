# Map Projections

The initial map focuses on appointments.

## Appointment map

Support:

- marker by appointment;
- marker visual distinction by status;
- easy separation of completed vs upcoming;
- filters:
  - agent
  - date
  - campaign
  - appointment status
  - product

## Marker data

Read model may expose:

- appointment ID
- coordinates
- status semantic
- agent
- time
- subject display
- campaign
- product
- address quality

Do not persist marker styling as business data.

## Actions

Allow:

- open appointment details;
- open navigation in Google Maps;
- future route plan view.

## Later map layers

Phase 2:

- Leads

Phase 3:

- customers
- cross-selling candidates
- heatmaps

Keep layers modular.
