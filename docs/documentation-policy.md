# Documentation Policy

Documentation is part of the product foundation.

It must evolve with implementation and must not describe roadmap capabilities as already available.

## Documentation Areas

- `docs/user-guide/`: operational "How do I..." guidance for CRM users.
- `docs/product-guide/`: process, value and stakeholder documentation.
- `docs/development/`: technical implementation and contributor documentation.
- `docs/images/`: documentation images and screenshots.

## Definition of Done

For every completed user-facing feature:

1. Check whether `docs/user-guide/` must change.
2. Check whether `docs/product-guide/` must change.
3. Update the relevant documents in the same change set.
4. Add or update screenshots only when the UI exists and is stable.
5. Remove obsolete screenshots.
6. Never document future functionality as already available.

## Screenshot Rules

Screenshots must come from the real implemented application.

Do not create:

- invented screenshots;
- mockups that look like real CRM screens;
- generated UI images presented as product evidence;
- screenshots for unstable or unavailable features.

When UI is not available, use text, conceptual diagrams or clearly labeled placeholders.

## Image Naming

Use lowercase kebab-case names.

Recommended pattern:

```text
<area>-<feature-or-flow>-<state>-YYYYMMDD.png
```

Examples:

```text
user-guide-login-empty-20260803.png
product-guide-foundation-shell-ready-20260803.png
```

Images for user documentation live in `docs/images/user-guide/`.

Images for product documentation live in `docs/images/product-guide/`.

## Placeholder Rules

Placeholders are allowed only when they are explicit.

A placeholder must say:

- the feature is not available yet;
- which future role or area it belongs to;
- that the page will be expanded only after implementation.

Do not include operational steps for unavailable CRM features.

## Language

Internal technical terms use canonical English names from project governance.

User-facing text may use Italian role and business language where appropriate.

## Automated Check

Run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-docs.ps1
```

The check verifies required documentation paths, empty Markdown files and image reference conventions.
