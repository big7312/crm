# Webhooks

## Inbound webhooks

Webhook endpoint must:

1. identify provider/connection safely;
2. verify signature/authentication;
3. persist receipt/event identity if useful;
4. acknowledge promptly;
5. enqueue processing;
6. process asynchronously where appropriate.

## Idempotency

Use provider event IDs when available.

Fallback fingerprints must be carefully designed.

## Ordering

Events may arrive out of order.

Do not assume:

created
then updated
then deleted

always arrives in sequence.

Use provider versions/timestamps where supported.

## Replay

Webhook replay should be safe.

Administrators may need to retry/reprocess failed receipts.

## Outbound webhooks

The CRM may expose tenant-configurable webhooks.

Outbound webhook delivery should support:

- signing;
- retries;
- event selection;
- endpoint disablement;
- delivery logs.

Do not expose secrets or unrestricted CRM payloads by default.
