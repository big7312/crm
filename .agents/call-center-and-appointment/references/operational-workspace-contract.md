# Operational Workspace Contract

The domain must support a low-latency operator loop without requiring generic record navigation.

Backend/API should provide a work-item projection containing:

- subject identity and essential context;
- CampaignMember context;
- current priority;
- attempt count;
- last relevant activity;
- contactability;
- permitted actions;
- due Callback;
- active Appointment warning;
- optimistic/concurrency claim token.

Actions should support command-style endpoints/services:

- claim work item
- start call
- record outcome
- schedule callback
- request appointment slots
- create appointment
- release/complete work item

This is consumed by the `modern-ui-ux` Operator Workspace.
