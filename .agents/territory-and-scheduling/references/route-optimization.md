# Route Optimization

Route optimization is more than sorting by distance.

## Inputs

- agent
- work date
- appointments
- locked appointment times
- flexible appointment windows
- duration
- buffers
- start location
- end location
- travel metrics

## Phase approach

Phase 1:
- define service contract;
- allow opening in Google Maps;
- simple ordered route visualization if useful.

Phase 2:
- provider-assisted daily optimization;
- travel time validation.

Phase 3:
- advanced optimization;
- configurable objectives;
- multi-stop optimization;
- territory constraints.

## Safety

Never silently move confirmed appointment times during optimization.

Optimization should return proposals unless explicit automated rescheduling is enabled.
