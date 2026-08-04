---
name: crm-configuration-engine
description: Progetta e implementa il motore di configurazione metadata-driven di un CRM SaaS multi-tenant. Governa custom modules, fields, layouts, views, pipelines, stages, statuses, validation rules, workflows, roles, permission sets, dashboards, templates, configurable lists e lifecycle delle configurazioni, mantenendo integrità, versionamento, compatibilità e sicurezza.
---

# CRM Configuration Engine

Questa skill governa il **motore di configurazione amministrativa** del CRM.

Deve essere usata ogni volta che si introduce o modifica una funzione che consente a un tenant di configurare il comportamento, la struttura o la presentazione del CRM senza modificare codice applicativo.

Questa skill è subordinata a `crm-solution-architect`: non può violare i principi architetturali del core CRM.

## Missione

Consentire a un amministratore autorizzato di configurare il CRM da UI in modo potente ma sicuro, evitando due estremi:

1. un prodotto rigido pieno di logica hardcoded;
2. un sistema universale basato su metadata indistinti che perde integrità, performance e comprensibilità.

Il principio è:

```text
CORE DOMAIN STABILE
+
CONFIGURATION METADATA GOVERNATA
+
PUBLISHING / VERSIONING / VALIDATION
```

## Ambito della skill

Il configuration engine governa almeno:

- custom modules;
- custom fields;
- field groups e sections;
- layouts;
- list views;
- record views;
- pipeline;
- stages;
- status e outcome configurabili;
- loss reasons;
- call outcomes;
- appointment types;
- validation rules;
- required fields per stato/transizione;
- workflow definitions;
- blueprint/state-machine definitions;
- SLA definitions;
- escalation rules;
- roles;
- permission sets;
- team visibility policies configurabili;
- configurable lists / picklists;
- templates;
- dashboards e widgets configurabili;
- scoring rules;
- deduplication rules;
- business settings del tenant;
- feature flags/configuration flags tenant-level quando appropriato.

Non governa direttamente la business logic specifica di campagne, call center, vendite, territori o integrazioni: ne governa solo gli elementi **configurabili**.

## Principio fondamentale: configurazione ≠ codice

Una configurazione deve essere rappresentata da metadata strutturati, validabili e versionabili.

Non usare codice arbitrario inserito dall'utente per simulare configurabilità.

Evitare:

- PHP/JavaScript/SQL libero salvato nel database ed eseguito;
- espressioni non sandboxate;
- condizioni non tipizzate;
- riferimenti a label visuali come chiavi tecniche;
- dipendenze implicite non tracciabili.

Preferire DSL, operatori e azioni dichiarative supportate dalla piattaforma.

## Processo obbligatorio prima di aggiungere una nuova configurazione

Per ogni nuova capability configurabile:

1. identificare cosa deve essere configurabile e perché;
2. decidere se appartiene al core o ai metadata;
3. definire il modello metadata;
4. definire identificatori tecnici stabili;
5. definire tenant scope;
6. definire dependency graph;
7. definire validation rules della configurazione;
8. definire lifecycle e versionamento;
9. definire comportamento di publish;
10. definire impatto sui record esistenti;
11. definire migrazione e rollback;
12. definire autorizzazioni necessarie;
13. definire audit della modifica;
14. definire cache/invalidation;
15. definire API di lettura/scrittura della configurazione;
16. definire test di compatibilità;
17. solo dopo implementare.

## Lifecycle obbligatorio

Le configurazioni che possono impattare dati o processi devono supportare un lifecycle esplicito.

Lifecycle consigliato:

```text
DRAFT
  ↓
VALIDATED
  ↓
PUBLISHED
  ↓
DEPRECATED
  ↓
ARCHIVED
```

Non tutte le configurazioni richiedono ogni stato, ma le modifiche ad alto impatto non devono diventare operative al semplice salvataggio di una form.

## Draft e Published

Separare quando necessario:

- configurazione in modifica;
- configurazione effettivamente utilizzata dal runtime.

Il runtime deve leggere la versione pubblicata, non una bozza incompleta.

Il publish deve essere atomico per l'unità configurativa interessata.

## Versioning

Le configurazioni pubblicate che influenzano dati, workflow, autorizzazioni o rendering devono essere versionabili.

Ogni versione significativa deve poter indicare:

- config id stabile;
- version number;
- tenant;
- stato;
- autore;
- timestamp;
- change set;
- dipendenze;
- note di pubblicazione opzionali;
- versione precedente.

Non cambiare il significato storico di una configurazione pubblicata senza traccia.

## Dependency Graph

Ogni elemento configurabile deve poter dichiarare le proprie dipendenze.

Esempio:

```text
Field: opportunity.discount_percentage
  ├── Layout: enterprise_opportunity
  ├── ValidationRule: max_discount
  ├── Workflow: discount_approval
  ├── DashboardWidget: avg_discount
  └── QuoteTemplate: standard_quote
```

Prima di eliminare, rinominare tecnicamente, cambiare tipo o disattivare una configurazione, controllare le dipendenze.

## Identificatori

Ogni configurazione deve avere:

- ID tecnico immutabile;
- key/API name stabile quando necessario;
- label traducibile/modificabile separata.

Esempio corretto:

```text
id: fld_01H...
api_name: annual_revenue
label: Fatturato annuo
```

Cambiare `label` non deve rompere API, workflow o report.

## Configurazioni protette

Il sistema deve poter distinguere:

- core system configuration;
- tenant configuration;
- tenant override;
- protected configuration.

Alcune entità o proprietà core possono essere:

- non eliminabili;
- non rinominabili tecnicamente;
- modificabili solo in alcune proprietà;
- clonabili ma non sostituibili.

## Modello core + custom

Non usare custom metadata per sostituire entità core come Lead, Contact, Account, Opportunity, Campaign, Appointment, Quote o Product.

Supportare invece:

- campi custom su moduli core;
- layout custom;
- viste custom;
- pipeline custom;
- relazioni custom consentite;
- moduli custom per esigenze non coperte dal core.

## Runtime contract

Il configuration engine deve produrre configurazioni risolte e affidabili per il runtime.

Il runtime non deve ricostruire ad ogni richiesta tutte le regole grezze dal database.

Prevedere:

```text
Metadata DB
   ↓
Validation / Resolution
   ↓
Published Configuration Snapshot
   ↓
Cache
   ↓
Runtime
```

## Sicurezza

Ogni modifica configurativa deve essere:

- tenant-scoped;
- permission-checked lato server;
- auditata;
- validata semanticamente;
- protetta da race condition di publish;
- indipendente dalla sola UI.

## Output richiesto

Quando si progetta una nuova configurazione, produrre almeno:

- obiettivo;
- tipo di metadata;
- schema dati;
- identificatori;
- lifecycle;
- dipendenze;
- validazioni;
- permission model;
- impatto runtime;
- strategia di cache;
- migrazione dati;
- rollback;
- audit;
- API;
- casi limite;
- test.

## Ordine di lettura delle reference

1. `references/configuration-principles.md`
2. `references/configuration-data-model.md`
3. `references/lifecycle-versioning-publishing.md`
4. `references/dependency-management.md`
5. `references/custom-modules-and-fields.md`
6. `references/layouts-and-views.md`
7. `references/pipelines-states-and-outcomes.md`
8. `references/rules-and-expression-engine.md`
9. `references/workflow-configuration.md`
10. `references/permissions-configuration.md`
11. `references/deduplication-and-scoring.md`
12. `references/templates-dashboards-and-settings.md`
13. `references/runtime-cache-and-api.md`
14. `references/migrations-and-safe-changes.md`
15. `references/testing-strategy.md`
16. `references/forbidden-patterns.md`

## Governance and absolute ownership

This skill has absolute ownership only over its declared specialist domain.

Before adding any concept, check:

- `.agents/governance/skill-ownership-matrix.md`
- `.agents/governance/canonical-domain-language.md`
- `.agents/governance/cross-skill-contracts.md`
- `references/cross-skill-boundaries.md`

UI/UX behavior is governed by `modern-ui-ux`.
Generic configuration mechanics are governed by `crm-configuration-engine`.
External transport/sync is governed by `crm-integration-platform`.

## UI/UX ownership

Business intent and backend facts belong to this skill.
Interaction design, responsive behavior, visual hierarchy and reusable frontend patterns belong to `modern-ui-ux`.

Before implementing user-facing screens, read the relevant `modern-ui-ux` references.

## Configurability UX contract

For every administrator-configurable feature, expose enough backend structure for:

Draft -> Preview -> Validate -> Impact Analysis -> Publish.

Read `references/admin-builder-contract.md` and
`modern-ui-ux/references/configuration-builder-ux.md`.

## Refactoring status

This skill participates in the cross-skill governance model.

When documentation in this skill conflicts with `.agents/governance/`,
resolve the conflict by:
1. absolute ownership matrix;
2. canonical language;
3. owner skill semantic contract;
4. architecture invariants.
