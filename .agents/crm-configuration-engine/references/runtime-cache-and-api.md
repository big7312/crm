# Runtime, Cache and API

## Runtime snapshot

Il runtime dovrebbe consumare configurazioni risolte e pubblicate.

Evitare di interpretare continuamente configurazioni grezze con join complessi ad ogni record read.

## Cache

Le cache devono essere:

- tenant-scoped;
- version-aware;
- invalidabili al publish;
- protette da leakage cross-tenant.

Una cache key deve includere almeno tenant + configuration namespace/version.

## API

Separare API amministrative da API runtime quando utile.

Esempio:

```text
/admin/configuration/modules
/admin/configuration/fields
/admin/configuration/workflows

/runtime/metadata/{module}
```

## REST e GraphQL

Entrambi devono usare lo stesso configuration service e permission model.

GraphQL non deve esporre automaticamente campi non autorizzati solo perché esistono nei metadata.

## ETag/version

Per editing amministrativo usare version/etag per rilevare update concorrenti.
