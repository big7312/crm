# Workflow Boundaries

Distinguish:

- Stage: commercial/process position.
- State: lifecycle state.
- Outcome: result of an activity/process.
- State Machine / Blueprint: allowed transitions.
- Workflow: trigger + conditions + actions.
- SLA: timing commitment and escalation policy.

`crm-configuration-engine` owns the generic workflow/rule engine.
Specialist domains define valid triggers, actions and semantic transitions.

No domain may create a second workflow engine.
