# Provider Adapter Contract

Every connector must implement or conform to a common conceptual adapter.

Possible capabilities:

- testConnection()
- refreshAuthentication()
- listObjects()
- fetchRecord()
- createRecord()
- updateRecord()
- delete/archive where supported
- listChanges()
- normalizeInbound()
- serializeOutbound()
- verifyWebhook()
- parseWebhook()
- registerWebhook()
- unregisterWebhook()
- healthCheck()

Not every provider supports every capability.

## Capability declaration

Provider must declare supported capabilities.

Example:

3CX:
- click_to_call
- receive_call_events

Shopify:
- customers
- products
- orders
- webhooks

## Adapter isolation

Provider-specific SDKs and DTOs remain in adapter/infrastructure layer.

Do not expose them to business domains.
