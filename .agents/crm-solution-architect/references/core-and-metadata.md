# Core Domain and Metadata

Use a hybrid model.

Core entities remain explicit:
Lead, Contact, Account, Campaign, Appointment, Opportunity, Quote, Contract, Product, User, Team.

Configurable metadata may define:
custom modules, custom fields, layouts, views, pipelines, statuses, validation rules,
workflows, templates, dashboards, outcomes and tenant settings.

Do not replace the whole CRM with:
records + field_values + generic_relations.

The Configuration Engine owns metadata lifecycle.
Specialist domains own semantic runtime behavior.
