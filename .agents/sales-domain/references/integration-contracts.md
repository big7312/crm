# Integration Contracts

The sales domain exposes stable integration objects.

## ERP

Potential sync:

- products
- price lists
- customers
- orders
- contracts
- inventory references

## Billing / FattureInCloud

Potential outgoing data:

- customer billing identity
- accepted Quote / Order
- line items
- amounts
- commercial references

Actual invoice lifecycle and SDI submission remain external.

## Electronic signature

Phase 3:

- send contract/quote document
- receive signature status
- preserve external envelope/document ID
- emit signature events

Do not couple Contract entity directly to one signature provider.

## External IDs

Use provider-scoped external identifiers.

Never use external IDs as internal primary keys.
