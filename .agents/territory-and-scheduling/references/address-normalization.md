# Address Normalization

Addresses should be stored in structured form when possible:

- street
- street_number
- postal_code
- municipality
- province
- region
- country
- additional_info

## Normalization pipeline

1. clean whitespace;
2. normalize common abbreviations carefully;
3. validate postal code format;
4. resolve municipality/province/region;
5. compare conflicting fields;
6. produce normalized result or anomaly.

Do not silently discard original address text.

Store original/raw address when imported.

## Anomaly examples

- invalid postal code
- postal code not matching municipality
- unknown municipality
- incomplete address
- ambiguous address
- geocoding low confidence
- conflicting province/region
