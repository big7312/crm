# Security and Audit

Security is server-side and default-deny for sensitive actions.

Audit at minimum:

- create/update/delete/archive;
- ownership changes;
- permission/configuration changes;
- exports;
- important commercial transitions;
- integration credential/connection state changes;
- administrative overrides.

Sensitive secrets must never appear in audit snapshots.

Use soft delete where business/audit recovery requires it.
Retention and anonymization policies must be tenant-configurable within legal/platform constraints.
