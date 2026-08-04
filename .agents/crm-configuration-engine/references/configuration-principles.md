# Configuration Principles

## Obiettivo

Il configuration engine deve consentire personalizzazione profonda del CRM mantenendo un comportamento prevedibile.

## Principi

- Configuration is data, not arbitrary code.
- Ogni metadata è tenant-scoped salvo esplicita configurazione di piattaforma.
- Le key tecniche sono separate dalle label.
- Il runtime usa solo configurazioni valide e pubblicate.
- Le modifiche distruttive richiedono dependency analysis.
- Le configurazioni ad alto impatto devono essere versionate.
- Le regole del core prevalgono sulle configurazioni tenant.
- Una configurazione non può violare invarianti di dominio o sicurezza.
- La UI amministrativa non è una fonte autorevole: il backend valida tutto.
- I default di sistema devono essere espliciti e documentati.
- Preferire composizione a eccezioni hardcoded per singolo tenant.

## Classificazione

Classificare ogni metadata come:

- structural: moduli, campi, relazioni;
- process: pipeline, stage, blueprint, workflow;
- policy: validation, permissions, SLA, deduplica;
- presentation: layout, views, dashboard, template;
- reference data: outcome, reasons, appointment types, picklist;
- tenant settings: impostazioni operative.

La classificazione guida versionamento, cache e impatto del publish.
