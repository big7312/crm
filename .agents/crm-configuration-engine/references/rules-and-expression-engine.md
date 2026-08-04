# Rules and Expression Engine

## Obiettivo

Fornire un linguaggio dichiarativo comune per condizioni configurabili.

## Expression model

Preferire AST strutturato:

```text
AND
├── field opportunity.amount > 50000
└── OR
    ├── field account.country = IT
    └── field opportunity.segment IN [Enterprise, Strategic]
```

## Operatori

Definire operatori per tipo:

- equality / inequality;
- comparison;
- contains / startsWith;
- in / notIn;
- null / notNull;
- date relative;
- changed / changedFrom / changedTo quando esiste event context.

Non permettere operatori incompatibili col datatype.

## Context

Una regola deve dichiarare quali oggetti può leggere:

- current record;
- previous record;
- user context;
- tenant settings;
- related record entro limiti espliciti;
- event context.

## Safety

- no eval;
- no raw SQL;
- no arbitrary code;
- limite profondità espressione;
- limite numero condizioni;
- timeout/complexity guard;
- validazione riferimenti prima del publish.
