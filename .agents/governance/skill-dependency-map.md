# Skill Dependency Map

```text
                  crm-solution-architect
                           |
         +-----------------+------------------+
         |                                    |
crm-configuration-engine                 modern-ui-ux
         |                                    |
         +---------- shared services ----------+
         |
 +-------+----------------+----------------+----------------+
 |                        |                |                |
campaign-and-lead   call-center-and   territory-and    sales-domain
-management         appointment        scheduling
 |                        |                |                |
 +------------------------+----------------+----------------+
                          |
                crm-integration-platform
```

Interpretation:

- `crm-solution-architect` is constitutional, not a runtime super-domain.
- `crm-configuration-engine` supplies versioned configuration mechanics.
- `modern-ui-ux` applies to every user-facing feature.
- business domain skills collaborate horizontally through contracts/events.
- `crm-integration-platform` connects external systems without owning business semantics.

Avoid circular semantic ownership even when runtime calls are bidirectional.
