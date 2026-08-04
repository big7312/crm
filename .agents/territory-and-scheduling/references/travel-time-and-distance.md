# Travel Time and Distance

Phase 2.

## Concepts

Keep separate:

- straight-line distance;
- route distance;
- route duration;
- traffic-aware duration.

## Provider abstraction

Travel provider should support:

- distance matrix;
- route duration;
- route distance;
- optional traffic estimates.

Google APIs may be first provider.

## Scheduling validation

A candidate appointment may be invalid when:

previous appointment
+ travel time
+ buffer
> candidate start

Likewise consider travel to next locked appointment.

## Caching

Travel metrics may be cached with expiration.

Cache keys must include:

- tenant context where needed;
- origin;
- destination;
- travel mode;
- relevant provider options.

Do not cache traffic-sensitive values indefinitely.
