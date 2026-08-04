# Skill Routing Guide

Use the smallest set of skills that fully covers the task.

## Always consider

- `crm-solution-architect` for architecture/schema/security changes.
- `modern-ui-ux` for every user-facing feature.

## Examples

### Add operator call queue

Use:
- campaign-and-lead-management
- call-center-and-appointment
- modern-ui-ux
- crm-solution-architect if schema/architecture changes

### Build Opportunity Kanban

Use:
- sales-domain
- modern-ui-ux
- crm-configuration-engine if stage configuration changes

### Add custom field builder

Use:
- crm-configuration-engine
- modern-ui-ux
- crm-solution-architect

### Add Google travel-time validation

Use:
- territory-and-scheduling
- crm-integration-platform
- call-center-and-appointment
- modern-ui-ux

### Add FattureInCloud connector

Use:
- crm-integration-platform
- sales-domain
- crm-configuration-engine for mapping setup
- modern-ui-ux for admin setup

### Build marketing campaign dashboard

Use:
- campaign-and-lead-management
- modern-ui-ux
- crm-solution-architect only if analytics architecture changes
