# Configuration Contracts

Configuration exposed through `crm-configuration-engine` should include:

- call outcomes;
- semantic outcome mappings;
- retry policies;
- max attempts;
- minimum retry interval;
- campaign queue priority parameters;
- callback defaults;
- appointment types;
- appointment status labels;
- appointment outcomes;
- default duration;
- allowed duration overrides;
- buffers;
- daily capacity;
- working-hour templates;
- reminder timing;
- cancellation reasons;
- no-show reasons if used;
- required fields by outcome/type/status.

Do not create a second configuration subsystem inside this skill.

Configuration publication must respect dependency checks and versioning.
