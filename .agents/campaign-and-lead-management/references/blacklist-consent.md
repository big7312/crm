# Blacklist and Consent

## Blacklist

Blacklist may apply to:

- phone
- email
- person/contact
- lead
- company/account
- domain
- external identifier

Blacklist entries should include:

- reason
- scope
- channel
- created_at
- created_by
- expiration if applicable
- source

## Consent

Communication preferences are channel-specific.

Examples:

- email allowed
- phone allowed
- SMS allowed
- WhatsApp allowed

A single global marketing-consent boolean is insufficient.

## Enforcement

Before outbound activity, the CRM must evaluate:

1. tenant blacklist
2. subject-level restrictions
3. channel consent
4. legal basis rules
5. campaign exclusions

If blocked, the system must provide a clear reason.

Manual users, workflows and integrations must use the same enforcement service.
