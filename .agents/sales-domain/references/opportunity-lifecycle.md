# Opportunity Lifecycle

## Creation

Opportunity creation is manual by default.

It may originate from:

- Lead
- Contact
- Account
- Appointment
- Campaign Member
- manual standalone sales work

The source relationship should be preserved when available.

## Multiple opportunities

Allowed:

- one Lead -> multiple Opportunities
- one Contact -> multiple Opportunities
- one Account -> multiple concurrent Opportunities

Do not use a single `current_opportunity_id` as the commercial model.

## Open / Won / Lost

The current stage determines commercial state through semantic mapping.

Terminal states include:

- won
- lost

Optional non-terminal semantic states may include:

- on_hold

## Won

Winning should capture at least:

- actual close date
- closed value
- accepted commercial basis
- relevant products
- owner

## Lost

Loss should capture:

- actual close date
- required structured loss reason
- optional notes
- competitor when relevant

## Reopening

Reopening a terminal Opportunity should be explicit, permission-controlled and audited.

For genuinely new business, create a new Opportunity instead.
