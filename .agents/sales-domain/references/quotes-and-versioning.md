# Quotes and Versioning

## Model

Opportunity
-> Quote
   -> Quote Version 1
   -> Quote Version 2
   -> Quote Version 3

Each Quote Version owns its own Quote Lines.

## Draft

A draft version may be editable.

## Issued

Once issued/sent:

- commercial values become immutable;
- PDF/document reference is preserved;
- further changes require a new version.

## Accepted

Acceptance identifies the exact Quote Version.

Store:

- accepted version
- accepted date
- actor/source
- acceptance evidence if available

## Rejected / Expired

Quote Version may have status such as:

- draft
- issued
- sent
- accepted
- rejected
- expired
- superseded

## PDF generation

Use configurable templates.

The generated document should be reproducible from:

- template version;
- Quote Version;
- line snapshots;
- customer snapshots;
- tenant branding.

Do not regenerate historical documents from mutable live Product/Contact fields without snapshots.
