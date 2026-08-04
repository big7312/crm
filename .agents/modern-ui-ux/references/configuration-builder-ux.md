# Configuration Builder UX

Administration must feel like guided product configuration, not database administration.

## Universal lifecycle

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish
-> Observe

## Builders

Prefer domain-specific builders for:

- modules/fields;
- pipelines/stages;
- workflows;
- permissions;
- dashboards;
- templates;
- deduplication rules;
- scoring.

## Impact Analysis

Show separately:

Blocking:
- configuration cannot publish.

Warning:
- publish is possible but has consequences.

Information:
- affected views/workflows/records.

Use plain language with optional technical details.

## Workflow Builder

Represent:
When -> If -> Then

Allow nested conditions without turning the default view into a code editor.

## Safe deletion

If an object is referenced:
show references and remediation choices before archive/delete.

## Preview

Allow admins to preview:

- form/layout;
- pipeline;
- workflow effect;
- template;
- permission impact where feasible.

Avoid forcing publish just to see the result.
