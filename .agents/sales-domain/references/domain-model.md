# Domain Model

## Opportunity

Represents one concrete sales initiative.

Recommended fields:

- id
- tenant_id
- name
- pipeline_id
- stage_id
- owner_id
- team_id nullable
- business_unit_id nullable
- lead_id nullable
- contact_id nullable
- account_id nullable
- originating_campaign_member_id nullable
- territory_id nullable
- expected_value
- quoted_value
- closed_value
- currency
- probability
- expected_close_date
- actual_close_date nullable
- competitor_id nullable
- loss_reason_id nullable
- loss_notes nullable
- status_semantic
- created_at
- updated_at

Do not require both Contact and Account for every Opportunity.
B2C Opportunities may have Contact without Account.

---

## Opportunity Line

Represents a product/service included in the Opportunity.

Suggested fields:

- opportunity_id
- product_id
- quantity
- unit_price
- list_price
- discount_type
- discount_value
- net_amount
- estimated_cost
- estimated_margin
- currency
- configuration/options
- notes

Some fields become Phase 2 functionality but should not require redesign.

---

## Pipeline

Tenant-configurable sales process.

Fields:

- name
- active
- entity_scope
- business_unit restrictions
- product restrictions
- customer type restrictions
- default probability model
- display order

---

## Pipeline Stage

Suggested fields:

- pipeline_id
- name
- semantic_category
- order
- probability_default
- is_terminal
- is_won
- is_lost
- active

Stage labels are configurable.
Semantic categories remain stable.

---

## Competitor

Optional tenant-scoped reference.

May support:

- name
- notes
- website/domain
- active

---

## Loss Reason

Tenant-configurable structured reason.

Examples:

- price
- competitor
- no budget
- no decision
- timing
- lost contact
- project cancelled

---

## Quote

Commercial document identity.

Fields:

- quote_number
- opportunity_id
- contact/account references
- status
- accepted_version_id nullable
- currency
- created_at

---

## Quote Version

Immutable commercial revision after issuance.

Fields:

- quote_id
- version_number
- status
- issue_date
- validity_date
- subtotal
- discount_total
- tax_total where applicable
- grand_total
- margin
- template_version
- PDF/document reference
- created_by
- created_at

---

## Quote Line

Belongs to Quote Version, not only Quote.

Preserves exact commercial content of that revision.

---

## Discount Approval

Tracks controlled approval.

Fields:

- object_type
- object_id
- requested_by
- requested_at
- rule_id
- approver
- status
- decided_at
- decision_notes
- requested_discount
- approved_discount

---

## Sales Order

Represents an accepted commercial order.

Should reference the accepted Quote Version when created from a Quote.

---

## Contract

Represents the contractual relationship for a sale/service.

May include:

- start/end
- renewal rules
- value
- contract lines
- source order/quote
- status

---

## Commission Plan

Defines how commissions are calculated.

Commission Entry stores calculated/earned amounts for concrete transactions.
