# Forbidden Patterns

Do not:

- equate Territory with record ownership;
- assume one agent per territory;
- assume one territory per agent;
- assume territory relationships are permanent;
- store geography only as free text;
- use display names as unique geographic keys;
- auto-assign unresolved addresses;
- invent coordinates when geocoding fails;
- tightly couple domain models to Google response formats;
- treat straight-line distance as travel time;
- store UI marker colors as business truth;
- implement route optimization as simple alphabetical/geographic sorting and call it optimized;
- silently move confirmed appointments during route optimization;
- duplicate base appointment availability logic inside this skill;
- overwrite record owners without configurable policy;
- hide assignment override reasons;
- ignore territory overlaps;
- make polygon territories mandatory in Phase 1;
- require live agent geolocation for normal territory assignment;
- leak precise addresses/coordinates across permission boundaries;
- calculate territory analytics only from current assignment when historical attribution matters.
