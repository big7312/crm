# Integration Security

## Tenant isolation

Every Integration Connection, mapping, job, external link and error must be tenant-scoped.

## Webhook trust

Never trust tenant identity supplied only in webhook payload.

Resolve connection through secure endpoint routing/signature/context.

## SSRF

User-configurable endpoints require protection against SSRF.

Apply:

- scheme restrictions;
- network allow/deny rules;
- DNS/IP validation;
- redirect validation;
- timeout/size limits.

## Logging

Redact:

- Authorization headers
- cookies
- API keys
- tokens
- passwords
- private keys
- webhook secrets

## Least privilege

OAuth scopes and API permissions should be minimal for required capabilities.

## Export/data movement

Respect:

- record visibility
- GDPR
- consent
- tenant export permissions
- field-level restrictions where required

## Provider payload retention

Do not retain complete provider payloads indefinitely without need.

Use retention policies and sanitized diagnostic storage.
