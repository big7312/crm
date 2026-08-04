# Permissions Configuration

## Principio

Configurabilità dei permessi non significa libertà di bypassare policy core o tenant isolation.

## Configurabile

Un amministratore tenant può configurare, entro i limiti consentiti:

- roles;
- permission sets;
- module CRUD;
- actions;
- export/import;
- field visibility/editability;
- record scope;
- team/manager visibility;
- workflow/admin permissions.

## Non configurabile dal tenant

Il tenant non può:

- leggere altri tenant;
- disattivare audit obbligatorio di piattaforma;
- concedere privilegi non esposti dalla piattaforma;
- modificare policy di sistema protette.

## Effective permissions

Calcolare permessi effettivi combinando:

```text
Platform restrictions
∩ Tenant policy
∩ Role / permission set
∩ Record scope / ownership
∩ Business unit / team / hierarchy
∩ Field policy
```

La UI può spiegare il risultato, ma il backend è autorevole.
