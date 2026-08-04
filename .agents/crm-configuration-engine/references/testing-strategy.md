# Testing Strategy

## Test obbligatori

### Unit
- schema validator;
- expression engine;
- dependency resolver;
- permission resolution;
- field type compatibility;
- migration planners.

### Integration
- draft -> publish;
- publish -> runtime cache;
- rollback;
- workflow config execution;
- permission propagation;
- custom field persistence;
- API metadata resolution.

### Multi-tenant
- nessuna configurazione visibile cross-tenant;
- cache isolation;
- publish isolation;
- API isolation.

### Regression
Una nuova versione del configuration engine deve essere testata su configurazioni esistenti realistiche.

## Property / fuzz testing

Utile per:

- expression tree;
- complex dependency graph;
- metadata validation;
- import/export configurazioni.

## Migration tests

Ogni migration configurativa deve testare:

- success path;
- dati incompatibili;
- partial failure;
- retry;
- rollback/forward fix.
