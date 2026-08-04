# Configuration Data Model

## Modello comune

Ogni definizione configurabile dovrebbe condividere almeno:

```text
id
 tenant_id
 type
 api_name / key
 label
 status
 version
 created_at
 created_by
 updated_at
 updated_by
 published_at
 published_by
```

Aggiungere metadata specifici per tipo.

## Separare identity e version

Preferire un'identità logica stabile con versioni distinte.

Esempio:

```text
ConfigurationDefinition
- id
- tenant_id
- config_type
- api_name

ConfigurationVersion
- id
- definition_id
- version
- status
- payload
- created_by
- published_at
```

Non è obbligatorio usare un unico payload JSON per tutto. Per configurazioni centrali o interrogate frequentemente, preferire tabelle tipizzate.

## JSON

JSON può essere usato per:

- opzioni di rendering;
- metadata poco strutturati;
- expression AST;
- configurazioni di widget;
- parametri azione.

Non usare JSON come sostituto indiscriminato di relazioni, vincoli o campi interrogati frequentemente.

## Definition registry

Prevedere un registry dei tipi configurativi per conoscere:

- schema;
- validator;
- resolver;
- dependencies;
- publish handler;
- cache namespace;
- permissions richieste.
