<?php

namespace App\Support\Auth;

final class PermissionCatalog
{
    /**
     * @return array<string, PermissionDefinition>
     */
    public static function definitions(): array
    {
        $definitions = [
            new PermissionDefinition(
                SystemAbility::ACCESS_TENANT,
                'Access tenant',
                'Internal platform ability required to access the resolved tenant context.',
                'system',
                true,
                false,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_AUTHENTICATED_USER,
                'View authenticated user',
                'Internal platform ability required to read the current authenticated session payload.',
                'system',
                true,
                false,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_TENANT_ADMIN,
                'View tenant administration',
                'Allows access to the tenant administration workspace and tenant summary.',
                'administration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_TENANT_SETTINGS,
                'Manage tenant settings',
                'Allows editing tenant-level administrative settings exposed by F1.',
                'administration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_USERS,
                'View users',
                'Allows viewing tenant user administration data.',
                'users',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_USERS,
                'Manage users',
                'Allows updating tenant user administration data.',
                'users',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::INVITE_USERS,
                'Invite users',
                'Allows creating tenant user invitations.',
                'users',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::SUSPEND_USERS,
                'Suspend users',
                'Allows suspending tenant user memberships.',
                'users',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_TEAMS,
                'View teams',
                'Allows viewing tenant teams.',
                'teams',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_TEAMS,
                'Manage teams',
                'Allows creating and updating tenant teams and team memberships.',
                'teams',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_ROLES,
                'View roles',
                'Allows viewing tenant roles.',
                'roles',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_ROLES,
                'Manage roles',
                'Allows creating and updating tenant roles.',
                'roles',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_PERMISSION_SETS,
                'View permission sets',
                'Allows viewing tenant permission sets.',
                'permission_sets',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_PERMISSION_SETS,
                'Manage permission sets',
                'Allows managing tenant permission sets within platform-protected boundaries.',
                'permission_sets',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_INVITATIONS,
                'View invitations',
                'Allows viewing tenant invitations.',
                'invitations',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::MANAGE_INVITATIONS,
                'Manage invitations',
                'Allows cancelling and managing tenant invitations.',
                'invitations',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_CONFIGURATION,
                'View configuration',
                'Allows viewing the tenant configuration workspace and configuration metadata summaries.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::EDIT_CONFIGURATION_DRAFTS,
                'Edit configuration drafts',
                'Allows creating and updating tenant configuration draft versions.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VALIDATE_CONFIGURATION,
                'Validate configuration',
                'Allows running server-side validation for tenant configuration drafts.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::ANALYZE_CONFIGURATION_IMPACT,
                'Analyze configuration impact',
                'Allows running dependency and impact analysis for tenant configuration changes.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::PUBLISH_CONFIGURATION,
                'Publish configuration',
                'Allows publishing validated tenant configuration versions to runtime metadata.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::ARCHIVE_CONFIGURATION,
                'Archive configuration',
                'Allows archiving or deprecating tenant configuration metadata within platform safeguards.',
                'configuration',
                true,
                true,
            ),
            new PermissionDefinition(
                SystemAbility::VIEW_CONFIGURATION_HISTORY,
                'View configuration history',
                'Allows viewing tenant configuration publish history and change evidence.',
                'configuration',
                true,
                true,
            ),
        ];

        return collect($definitions)
            ->mapWithKeys(fn (PermissionDefinition $definition): array => [$definition->key => $definition])
            ->all();
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, self::definitions());
    }

    public static function get(string $key): PermissionDefinition
    {
        return self::definitions()[$key] ?? throw UnknownPermissionException::forKey($key);
    }

    public static function isTenantAssignable(string $key): bool
    {
        return self::get($key)->isTenantAssignable;
    }

    public static function assertTenantAssignable(string $key): void
    {
        if (! self::isTenantAssignable($key)) {
            throw ProtectedPermissionException::notTenantAssignable($key);
        }
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::definitions());
    }
}
