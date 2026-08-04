# Discount Approvals

Discount approval is policy-driven.

## Possible rule inputs

- absolute discount
- percentage discount
- margin
- quote amount
- product
- product category
- owner role
- business unit
- customer type

## Approval behavior

Possible outcomes:

- no approval required
- manager approval
- multi-level approval
- reject automatically
- require justification

## Rules

Approval configuration belongs to `crm-configuration-engine`.

## Audit

Store:

- request
- requesting user
- calculated commercial effect
- matched rule
- approver
- decision
- timestamp
- notes

Do not simply store `discount_approved = true`.
