# Pipeline and Stages

## Pipeline selection

Pipeline may depend on configurable dimensions such as:

- product/product family
- business unit
- customer type
- sales process

Do not hard-code these dependencies in application code.

## Views

Support both:

- tabular/grid view
- Kanban/pipeline view

Both are projections over the same domain model.

## Stage requirements

Administrators may configure:

- required fields to enter stage
- required fields to leave stage
- allowed transitions
- required approvals
- default probability
- automation triggers

## Stage transitions

Use state-machine/Blueprint rules.

Do not update `stage_id` directly from arbitrary UI/API code.

## Probability

May be:

- default from stage;
- manually overridden when permission allows;
- eventually model-derived.

Store effective probability on Opportunity for reproducibility.

## Stage aging

Preserve stage transition history to calculate:

- days in current stage
- average days per stage
- stalled Opportunities

Do not derive all historical stage durations from `updated_at`.
