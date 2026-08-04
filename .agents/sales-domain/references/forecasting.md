# Forecasting

## Pipeline values

Maintain distinct concepts:

- raw open pipeline
- weighted pipeline
- committed forecast
- best case
- closed actual

## Weighted pipeline

Typically uses Opportunity expected value and effective probability.

Do not hard-code a global formula if tenant configuration later supports forecast categories.

## Expected close date

Required for meaningful period forecast when configured.

## Forecast snapshots

Historical forecast accuracy requires snapshots/events.

Suggested snapshot dimensions:

- tenant
- user/team
- period
- Opportunity
- value
- probability
- forecast category
- expected close date
- snapshot timestamp

## Metrics

Support:

- forecast month/quarter
- target vs actual
- pipeline coverage
- forecast accuracy
- weighted pipeline
- value by stage
- value by agent

Current Opportunity state alone is insufficient for historical forecast accuracy.
