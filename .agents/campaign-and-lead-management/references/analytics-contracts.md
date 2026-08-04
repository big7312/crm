# Analytics Contracts

The lead and campaign domain must preserve enough durable facts
to calculate reliable KPIs.

## Campaign KPIs

- members loaded
- leads contacted
- leads reached
- appointments
- opportunities
- sales
- revenue
- CPL
- cost per appointment
- CAC
- ROI
- ROAS
- valid lead rate
- duplicate rate

## Funnel

The domain must support the funnel:

Lead
-> Contact
-> Appointment
-> Appointment Completed
-> Opportunity
-> Quote
-> Sale

Do not infer historical conversion only from current record status.

Use business events and timestamps.

## Attribution dimensions

KPIs should be segmentable by:

- campaign
- source
- provider
- operator
- agent
- territory
- product
- business unit
- date cohort

## Time metrics

Preserve event timestamps for:

- lead received
- first contact
- first reached
- qualification
- appointment creation
- appointment completion
- opportunity creation
- quote
- sale
