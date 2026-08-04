# Templates, Dashboards and Tenant Settings

## Templates

Template configurabili possono includere:

- email;
- document/PDF;
- notification;
- quote;
- contract;
- message.

Usare placeholder referenziati tramite API name/field id, non label.

Validare i placeholder prima del publish.

## Dashboards

Una dashboard configurabile deve distinguere:

- layout;
- widget definition;
- metric/query definition;
- filter definition;
- visibility;
- refresh/caching policy.

Non permettere query SQL arbitrarie nella configurazione tenant standard.

## Tenant settings

Le impostazioni generali devono avere:

- key stabile;
- datatype;
- default;
- validation;
- scope;
- sensitivity;
- audit policy.

Esempi:

- timezone;
- locale;
- currency;
- working week;
- default appointment duration;
- feature toggles esposti.
