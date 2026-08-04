# Forbidden Patterns

Do not:

- store only one campaign directly on Lead or Contact
- overwrite original source when a new campaign is assigned
- confuse Campaign with Lead Source
- confuse Provider with Campaign
- auto-delete detected duplicates
- auto-merge duplicates without explicit policy
- deduplicate across tenants
- use one global consent boolean for all channels
- allow workflows to bypass blacklist/consent enforcement
- encode campaign-specific status directly in the global Lead status
- infer historical funnel steps only from current status
- destroy campaign history during Lead conversion
- create duplicate Lead records merely to represent a new campaign membership
- hard-code tenant-specific lead quality values
- hard-code campaign priorities in application code
- use external source IDs as internal primary keys
- mutate attribution data without audit history
- place call-center execution rules inside Campaign itself
- treat a campaign as a call queue
- create one giant generic "marketing data" JSON object instead of normalized domain structures
