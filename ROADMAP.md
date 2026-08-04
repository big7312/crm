# ROADMAP.md

## Development Strategy

The CRM must be built incrementally.

Do not attempt to implement the entire platform at once.

Each phase must produce a usable, tested foundation for the next phase.

The roadmap prioritizes:

1. architecture;
2. multi-tenancy;
3. configuration;
4. core CRM data;
5. operational workflows;
6. sales;
7. analytics;
8. integrations;
9. mobile;
10. AI.

---

# Phase F0 - Project Foundation

## Goal

Create the technical foundation without implementing CRM business domains.

## Architecture Decisions

- Use a monorepo with logically separated `backend/` and `frontend/` directories.
- Keep the backend API-first and the frontend as a separate React application.
- Do not use Inertia.
- Use Laravel Sanctum for web SPA cookie/session authentication.
- Keep authentication compatible with future API tokens for Flutter, integrations and external clients.
- Use UUIDs for tenants, users, configuration records, future CRM entities and API-facing entities.
- Use REST only in F0.
- Do not install GraphQL in F0; document only the future architectural boundary.
- Do not make Docker mandatory for local development in F0.
- Use the existing local PostgreSQL installation.
- Verify PostGIS availability, but do not use geographic application logic before the Territory phase.
- Do not make Redis mandatory in F0; start with simple Laravel drivers where appropriate and keep the architecture Redis-ready.
- Do not introduce local S3/MinIO in F0; use Laravel Storage abstraction with local storage for development and S3-compatible readiness for production.

## Scope

- Laravel backend;
- React + TypeScript frontend;
- PostgreSQL;
- local PostgreSQL setup documentation;
- PostGIS availability check without premature geographic usage;
- project structure;
- environment configuration;
- local development without Docker;
- optional future Docker boundary;
- REST base structure;
- GraphQL boundary documentation only;
- authentication foundation;
- tenant context foundation;
- audit foundation;
- business event foundation;
- queue foundation using simple Laravel drivers first;
- Redis-ready cache/queue/rate-limit abstractions without requiring Redis in F0;
- Laravel Storage abstraction with tenant-aware paths;
- test framework;
- CI-ready structure;
- linting / formatting;
- error handling;
- logging;
- health check.

## Explicitly Out of Scope

Do not implement yet:

- Leads;
- Contacts;
- Accounts;
- Campaigns;
- Opportunities;
- Appointments;
- custom modules;
- workflows;
- integrations.

## Exit Criteria

- project boots successfully;
- tests run;
- database migrations work;
- frontend and backend communicate;
- tenant context architecture is defined;
- basic authentication works;
- audit/event infrastructure exists;
- Redis is not required to boot or test F0;
- Docker is not required to boot or test F0;
- GraphQL has not been installed prematurely;
- no CRM domain has been prematurely implemented.

---

# Phase F1 - Tenants, Users, Teams and Permissions

## Goal

Create the organizational security foundation.

## Scope

- Tenant;
- User;
- Role;
- Permission;
- Team;
- hierarchy;
- user-team membership;
- ownership model foundation;
- tenant-aware authorization;
- admin user management;
- invitation flow;
- audit.

## UX

Create initial:

- Admin workspace;
- Users;
- Teams;
- Roles.

## Exit Criteria

Two tenants can exist with complete data isolation.

---

# Phase F2 - Configuration Engine

## Goal

Build the configuration layer that future CRM modules depend on.

## Scope

- configuration lifecycle;
- draft/published versions;
- custom fields;
- layouts;
- views;
- validation rules;
- configuration dependency graph;
- impact analysis;
- publish flow;
- rollback foundation;
- configurable statuses/lists;
- admin configuration UI.

## UX Pattern

Draft
-> Preview
-> Validate
-> Impact Analysis
-> Publish

## Exit Criteria

An administrator can safely add/configure fields without code changes.

---

# Phase F3 - Accounts, Contacts and Leads

## Goal

Create the first core CRM domain.

## Scope

### Account

- B2B company/entity;
- multiple Contacts.

### Contact

- person;
- Account optional;
- B2B/B2C compatible.

### Lead

- interest signal;
- original source;
- provider;
- lifecycle;
- assignment history;
- quality status;
- scoring foundation.

### Deduplication

- configurable keys;
- duplicate candidates;
- manual resolution;
- merge foundation.

## UX

- modern list;
- split view;
- quick create;
- global search;
- record detail;
- timeline foundation.

## Exit Criteria

CRM can manage B2B and B2C identities safely.

---

# Phase F4 - Campaign Management

## Goal

Implement marketing and operational campaigns.

## Scope

- Campaign;
- CampaignMember;
- inbound/outbound;
- start/end;
- priority;
- cost;
- multiple campaigns per Lead/Contact;
- campaign membership status;
- exclusions;
- campaign analytics facts;
- source attribution preservation.

## KPI Foundation

- members;
- contacted;
- reached;
- appointments;
- opportunities;
- sales;
- revenue;
- CPL;
- CAC;
- ROI/ROAS.

---

# Phase F5 - Activities and Timeline

## Goal

Create a unified CRM activity layer.

## Scope

- Task;
- Call reference;
- Meeting;
- Note;
- attachments;
- activity timeline;
- planned vs completed activity;
- workflow-generated activity foundation.

## UX

Unified timeline.

---

# Phase F6 - Call Center / Inside Sales

## Goal

Create the operator workflow.

## Scope

- CallAttempt;
- CallOutcome;
- configurable outcomes;
- operator queue;
- queue claim/locking;
- max attempts;
- minimum retry interval;
- callback;
- click-to-call abstraction;
- 3CX adapter foundation;
- call events;
- operator KPIs.

## UX

Dedicated Operator Workspace.

Flow:

Next Contact
-> Call
-> Outcome
-> Callback / Appointment
-> Next Contact

## Out of Scope

- call recordings;
- AI transcription;
- predictive dialer.

---

# Phase F7 - Appointment Management

## Goal

Implement appointment booking and base scheduling.

## Scope

- Appointment;
- AppointmentType;
- appointment statuses;
- duration;
- physical / phone / video mode;
- agent calendar;
- working hours;
- time off;
- capacity;
- buffers;
- recommended slots;
- cancellation;
- rescheduling;
- no-show;
- reminders foundation.

## UX

- calendar;
- quick booking;
- recommended slots;
- clear status visibility.

---

# Phase F8 - Territory and Maps

## Goal

Add geographic assignment and map experience.

## Scope - Phase 1

- Region;
- Province;
- Municipality;
- Postal Code;
- Territory;
- multiple territories per agent;
- multiple agents per territory;
- priority;
- weekday rules;
- assignment suggestion;
- manual override;
- geographic anomalies;
- appointment map;
- filters;
- Google Maps navigation link.

## Later

- geocoding;
- travel time;
- distance constraints;
- routes;
- polygons;
- heatmaps.

---

# Phase F9 - Sales Opportunities

## Goal

Build the sales pipeline.

## Scope

- Opportunity;
- multiple Opportunities per customer;
- configurable Pipeline;
- Stage;
- required fields by stage;
- Blueprint/state transitions;
- probability;
- expected value;
- quoted value;
- closed value;
- competitor;
- loss reason;
- forecast foundation;
- Kanban;
- grid.

## UX

Sales Manager Workspace:

Pipeline
-> Forecast
-> Team
-> Stalled Opportunities

---

# Phase F10 - Products and Quotes

## Goal

Implement structured commercial offers.

## Scope

- Product;
- OpportunityLine;
- Quote;
- QuoteVersion;
- QuoteLine;
- multiple Quote versions;
- configurable PDF template;
- discount approval;
- accepted Quote version.

## Later

- advanced price lists;
- quantities;
- advanced discounts;
- margins.

---

# Phase F11 - Orders, Contracts and Commissions

## Goal

Complete the core sales lifecycle.

## Scope

- SalesOrder;
- Contract;
- ContractLine;
- renewals;
- recurrence foundation;
- CommissionPlan;
- CommissionEntry;
- sales-to-billing handoff.

---

# Phase F12 - Reporting and Dashboards

## Goal

Build role-specific analytics.

## Workspaces

### Call Center

- calls;
- contacts reached;
- contact rate;
- calls/hour;
- appointments;
- show rate;
- operator conversion.

### Sales Manager

- revenue;
- pipeline;
- weighted pipeline;
- win rate;
- forecast;
- sales cycle;
- agent performance.

### Marketing

- Leads;
- qualified Leads;
- CPL;
- CAC;
- campaign ROI;
- attributed revenue;
- quality by source/provider.

### Executive

- revenue;
- margin;
- forecast;
- pipeline;
- CAC;
- campaign ROI;
- appointment performance;
- territory performance.

## UX

Dashboard pattern:

Summary
-> Trend
-> Breakdown
-> Drill-down records

---

# Phase F13 - Integration Platform

## Goal

Activate production-grade connectors using the shared integration framework.

## Initial Integrations

- 3CX;
- generic REST/webhook;
- ERP integration foundation;
- billing connector foundation.

## Phase 2

- WordPress;
- Shopify.

## Phase 3

- Google Calendar;
- Microsoft 365;
- Make;
- Zapier;
- n8n;
- FattureInCloud;
- electronic signature.

## Phase 4

- Meta Ads;
- Google Ads.

---

# Phase F14 - Mobile Application

## Goal

Create the field-sales mobile experience.

## Stack

Flutter.

## Scope

- login;
- Today;
- agenda;
- map;
- customer;
- appointment;
- notes;
- voice dictation.

## Later

- check-in;
- location;
- signature;
- camera;
- offline mode;
- push notifications.

---

# Phase F15 - AI Capabilities

## Goal

Add AI only after reliable CRM data and workflows exist.

## Candidate Features

- call summary;
- call transcription;
- needs extraction;
- budget extraction;
- objection extraction;
- next best action;
- AI Lead scoring;
- customer summary;
- natural-language CRM search;
- conversational analytics;
- appointment preparation;
- anomaly suggestions.

## AI Principle

AI-generated information must remain distinguishable from:

- user-entered data;
- system-calculated data;
- imported data.

AI must not silently overwrite authoritative CRM facts.

---

# Development Rule

Each roadmap item must be divided into small implementation tasks.

Codex must not skip phases or implement later-phase requirements unless:

- needed as a safe extension point; or
- explicitly requested.

Future-ready does not mean build everything now.
