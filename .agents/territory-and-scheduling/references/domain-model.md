# Domain Model

## Geographic hierarchy

Core entities:

- Region
- Province
- Municipality
- PostalCode

These entities should support official codes where available.

---

## Territory

Represents a business-defined geographic area.

Fields may include:

- id
- tenant_id
- name
- territory_type
- active
- valid_from
- valid_to
- business_unit_id nullable
- notes

Territory membership may be defined through rules.

---

## Territory Rule

Examples:

- postal code IN (...)
- municipality IN (...)
- province IN (...)
- region = X

Future:

- polygon containment
- radius
- custom geographic rule

---

## Agent Territory Assignment

Recommended fields:

- id
- tenant_id
- territory_id
- agent_id
- priority
- valid_from
- valid_to
- weekday constraints
- appointment_type constraints nullable
- product constraints nullable
- active
- override metadata

---

## Geographic Anomaly

Represents unresolved or suspicious geographic data.

Fields:

- id
- tenant_id
- subject_type
- subject_id
- anomaly_type
- raw_address
- normalized_attempt
- provider_response_reference
- status
- assigned_to
- resolution
- created_at
- resolved_at

---

## Geocoding Result

Fields:

- provider
- latitude
- longitude
- precision
- normalized_address
- provider_place_id
- confidence
- geocoded_at

Do not treat low-confidence results as certain.

---

## Travel Metric

Represents provider-derived travel information.

- origin
- destination
- mode
- distance_meters
- duration_seconds
- traffic_duration_seconds nullable
- provider
- calculated_at
- expires_at

---

## Route Plan

Represents an optimized or manually ordered daily route.

- agent
- date
- start_location
- end_location
- route_status
- provider
- total_distance
- total_duration
- calculated_at

Route Stop links appointments in order.
