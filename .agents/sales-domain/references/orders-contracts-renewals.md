# Orders, Contracts and Renewals

## Sales Order

An accepted Quote may generate a Sales Order.

Preserve reference to:

- Opportunity
- Quote
- accepted Quote Version
- customer
- lines

Do not copy without lineage.

## Contract

Contract may be created from:

- accepted Quote
- Order
- manual commercial process

A Contract should have its own lifecycle.

Suggested semantics:

- draft
- pending
- active
- suspended
- expired
- terminated
- renewed

## Contract Lines

Use lines for products/services.

Do not flatten multiple contract products into text fields.

## Recurrence

Support foundations for:

- recurring services
- renewal interval
- notice period
- auto-renew indicator
- renewal date

## Renewal

A renewal should normally create:

- Renewal record and/or
- new Opportunity linked to previous Contract

depending on configuration.

Do not mutate the original sale to simulate renewal.

## External billing

Billing and invoice issuance belong to integration/accounting domains.

Sales domain exports a stable billing-ready contract/order representation.
