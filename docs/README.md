# Documentation

Documentation is part of the product and evolves with implementation.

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

## Areas

- `user-guide/`: operational guidance for real user workflows.
- `product-guide/`: process, value and stakeholder-facing product documentation.
- `development/`: technical foundation and contributor documentation.
- `images/`: documentation screenshots and approved visual assets.

## Rules

- Do not document a feature as available before it exists.
- Do not create invented screenshots or mockups that look like real CRM screens.
- Add screenshots only when the corresponding UI exists and is stable.
- Keep user-facing feature work aligned with the documentation Definition of Done.
- Use placeholders only when clearly identified as placeholders.

See [Documentation Policy](documentation-policy.md) for the full process.

## Definition of Done

For every completed user-facing feature:

1. Check whether `docs/user-guide/` must change.
2. Check whether `docs/product-guide/` must change.
3. Update the relevant documents in the same change set.
4. Add or update screenshots only when the UI is stable.
5. Remove obsolete screenshots.
6. Do not document future features as already available.

## Check

Run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check-docs.ps1
```
