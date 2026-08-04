# UI/UX Contract

The Operator Workspace is process-first.

Primary interaction loop:

Next work item
-> Call
-> Outcome
-> Callback or Appointment
-> Next item

Avoid navigating through generic record pages for the core loop.

Appointment booking should present:

- agent calendar;
- recommended slots;
- type/mode;
- duration;
- conflicts/reasons;
- quick confirmation.

The domain owns availability rules; `modern-ui-ux` owns workspace, split view, keyboard flow and interaction density.
