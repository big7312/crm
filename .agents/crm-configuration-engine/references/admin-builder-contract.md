# Admin Builder Contract

Every configurable object should expose structured capabilities to the frontend:

- identity
- draft version
- published version
- validation result
- dependency graph
- impact analysis
- preview representation where possible
- publish action
- archive/deprecate action
- rollback target when supported

## Publishing response

Return separately:

- blockers
- warnings
- informational impacts
- migration requirements
- affected references

This contract allows `modern-ui-ux` to implement a consistent safe configuration experience.
