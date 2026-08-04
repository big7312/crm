# Deduplication and Scoring

## Deduplication rules

La deduplica deve essere configurabile per modulo usando regole tipizzate.

Esempio:

```text
Contact duplicate if:
email_normalized EXACT
OR phone_normalized EXACT
OR fiscal_code EXACT
```

Supportare dove utile:

- AND/OR groups;
- exact match;
- normalized match;
- fuzzy match controllato;
- threshold;
- blocking vs warning rule.

## Normalizzazione

La normalizzazione deve essere centralizzata e deterministica.

Esempi:

- email lowercase/trim;
- telefono E.164 quando possibile;
- VAT/fiscal code normalization;
- company domain normalization.

## Scoring

Separare:

- manual score;
- rules-based score;
- AI score.

Non sovrascrivere una fonte con l'altra.

Una scoring rule deve essere versionata e deve poter indicare quale versione ha prodotto uno score storico.
