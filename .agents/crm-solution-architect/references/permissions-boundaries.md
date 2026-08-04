# Permissions Boundaries

The architecture supports:

- roles;
- permission sets;
- hierarchy;
- teams;
- business units;
- record ownership;
- sharing/public visibility;
- territory-based conditions;
- action permissions;
- future field-level permissions.

`crm-configuration-engine` owns permission configuration mechanics.
Each specialist domain owns its permission vocabulary.
`modern-ui-ux` owns permission-aware presentation but never security enforcement.
