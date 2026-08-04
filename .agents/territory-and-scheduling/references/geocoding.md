# Geocoding

Geocoding is Phase 2.

## Provider abstraction

Define interface concepts such as:

- geocode(address)
- reverseGeocode(lat, lng)
- normalizeResult()
- confidence()
- providerMetadata()

Do not tie core entities directly to Google-specific response structures.

## Persistence

Store:

- normalized coordinates;
- provider;
- provider reference;
- precision/confidence;
- timestamp.

## Re-geocoding

Allow re-geocoding when:

- address changes;
- provider changes;
- low-confidence result is reviewed;
- coordinates become stale.

## Privacy

Treat location data according to GDPR and tenant policy.

Agent live geolocation is a separate Phase 3 feature and must not be conflated with customer address geocoding.
