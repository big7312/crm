# UI/UX Contract

The Configuration Engine owns configuration semantics, dependencies, validation and publishing.
`modern-ui-ux` owns how administrators interact with them.

Mandatory UX flow for risky configuration changes:

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish
-> Observe
-> Rollback when supported

The backend must expose enough structured information for UX to show:

- affected modules/fields/workflows/views;
- blockers vs warnings;
- before/after preview;
- version;
- publication status;
- migration progress;
- rollback availability.

Never force the frontend to infer dependency impact from raw database state.
