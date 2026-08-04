# Layouts and Views

## Layout

Un layout descrive presentazione e organizzazione, non la validità del dato.

Può configurare:

- sections;
- field order;
- tabs;
- visibility presentation-level;
- contextual help;
- quick actions;
- role/profile applicability.

Una field validation critica non deve esistere solo nel layout.

## Views

Una list view può definire:

- module;
- columns;
- filters;
- sort;
- grouping;
- ownership scope consentito;
- visibility/shared scope.

I filtri devono essere rappresentati come expression tree tipizzato, non SQL libero.

## Saved views

Distinguere:

- system views;
- tenant-admin views;
- shared team views;
- personal views.

Le personal views non devono poter ampliare la visibilità oltre i permessi dell'utente.
