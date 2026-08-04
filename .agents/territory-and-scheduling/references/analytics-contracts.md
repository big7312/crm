# Analytics Contracts

Geographic data must support analysis by:

- region
- province
- municipality
- postal code
- territory
- agent
- business unit

## KPIs

Support downstream calculation of:

- leads by territory
- appointments by territory
- completed appointments by territory
- conversion by territory
- revenue by territory
- travel time per agent
- route distance per agent
- appointments/day by zone
- geographic coverage gaps
- unassigned geographic anomalies

## Historical accuracy

If territory assignments change over time,
analytics must be able to distinguish current territory from territory-at-event when required.

Use business-event snapshots or effective dating.
