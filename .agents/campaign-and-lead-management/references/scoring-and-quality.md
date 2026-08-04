# Lead Scoring and Quality

## Scoring

Support:

- manual score
- rules-based score
- AI score in later phases

Keep score source identifiable.

Recommended model:

- score_value
- score_type
- score_version
- calculated_at
- explanation / factors
- actor or engine

Do not overwrite previous score history when analytical comparison is required.

## Rule examples

- source
- campaign
- geography
- company size
- declared interest
- engagement
- contactability
- previous outcomes
- recency

## Quality

Quality is distinct from score.

Examples:

- valid
- invalid number
- duplicate
- out of target
- unreachable
- incomplete

A high-score lead can still be technically invalid.

## Provider quality

Analytics should support:

- valid lead rate
- duplicate rate
- contact rate
- appointment rate
- conversion rate
- revenue
- CAC
- quality by provider
