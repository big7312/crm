# Documentation-as-Code

F0.16 establishes documentation as a governed project artifact.

The goal is to keep documentation close to implementation without inventing manuals for unavailable CRM features.

## Scope

- Documentation policy.
- User guide structure.
- Product guide structure.
- Image and screenshot conventions.
- Documentation Definition of Done.
- Automated documentation checks.

## Structure

```text
docs/
+-- user-guide/
+-- product-guide/
+-- development/
`-- images/
    +-- user-guide/
    `-- product-guide/
```

## Required Check

Run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-docs.ps1
```

The check validates:

- required documentation files;
- non-empty Markdown files;
- documentation image locations;
- referenced image existence;
- supported documentation image extensions;
- image names that do not suggest fake product screenshots.

## Documentation Definition of Done

For every completed user-facing feature:

1. Check whether `docs/user-guide/` must change.
2. Check whether `docs/product-guide/` must change.
3. Update the relevant documents in the same change set.
4. Add or update screenshots only when the UI is stable.
5. Remove obsolete screenshots.
6. Do not document future features as already available.

## Screenshot Governance

Screenshots must come from the real implemented application.

Do not add screenshots for:

- unavailable CRM features;
- speculative mockups;
- generated images presented as real product UI;
- unstable screens.

## Out of Scope

- Complete user manuals for unavailable features.
- Sales/demo decks.
- Fake screenshots.
- Product screenshots for unstable UI.
- External documentation publishing.
