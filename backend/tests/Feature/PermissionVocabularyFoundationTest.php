<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Support\Auth\PermissionCatalog;
use App\Support\Auth\ProtectedPermissionException;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Auth\UnknownPermissionException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionVocabularyFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_permission_catalog_contains_only_known_foundation_keys(): void
    {
        $this->assertSame([
            SystemAbility::ACCESS_TENANT,
            SystemAbility::VIEW_AUTHENTICATED_USER,
            SystemAbility::VIEW_TENANT_ADMIN,
            SystemAbility::MANAGE_TENANT_SETTINGS,
            SystemAbility::VIEW_USERS,
            SystemAbility::MANAGE_USERS,
            SystemAbility::INVITE_USERS,
            SystemAbility::SUSPEND_USERS,
            SystemAbility::VIEW_TEAMS,
            SystemAbility::MANAGE_TEAMS,
            SystemAbility::VIEW_ROLES,
            SystemAbility::MANAGE_ROLES,
            SystemAbility::VIEW_PERMISSION_SETS,
            SystemAbility::MANAGE_PERMISSION_SETS,
            SystemAbility::VIEW_INVITATIONS,
            SystemAbility::MANAGE_INVITATIONS,
            SystemAbility::VIEW_CONFIGURATION,
            SystemAbility::EDIT_CONFIGURATION_DRAFTS,
            SystemAbility::VALIDATE_CONFIGURATION,
            SystemAbility::ANALYZE_CONFIGURATION_IMPACT,
            SystemAbility::PUBLISH_CONFIGURATION,
            SystemAbility::ARCHIVE_CONFIGURATION,
            SystemAbility::VIEW_CONFIGURATION_HISTORY,
        ], PermissionCatalog::keys());
    }

    public function test_system_permissions_can_be_synchronized_to_database(): void
    {
        app(SystemPermissionSynchronizer::class)->sync();

        $this->assertSame(count(PermissionCatalog::keys()), Permission::query()->count());

        $permission = Permission::query()
            ->where('key', SystemAbility::VIEW_USERS)
            ->sole();

        $this->assertTrue($permission->is_platform_protected);
        $this->assertTrue($permission->is_tenant_assignable);
        $this->assertSame('users', $permission->category);
    }

    public function test_f2_configuration_permissions_are_platform_protected_and_tenant_assignable(): void
    {
        app(SystemPermissionSynchronizer::class)->sync();

        $permission = Permission::query()
            ->where('key', SystemAbility::PUBLISH_CONFIGURATION)
            ->sole();

        $this->assertTrue($permission->is_platform_protected);
        $this->assertTrue($permission->is_tenant_assignable);
        $this->assertSame('configuration', $permission->category);
    }

    public function test_internal_platform_abilities_are_not_tenant_assignable(): void
    {
        $this->assertFalse(PermissionCatalog::isTenantAssignable(SystemAbility::ACCESS_TENANT));
        $this->assertFalse(PermissionCatalog::isTenantAssignable(SystemAbility::VIEW_AUTHENTICATED_USER));

        $this->expectException(ProtectedPermissionException::class);

        PermissionCatalog::assertTenantAssignable(SystemAbility::ACCESS_TENANT);
    }

    public function test_unknown_permission_keys_are_denied_by_default(): void
    {
        $this->expectException(UnknownPermissionException::class);

        PermissionCatalog::get('leads.view');
    }

    public function test_unknown_permission_records_cannot_be_created(): void
    {
        $this->expectException(UnknownPermissionException::class);

        Permission::create([
            'key' => 'unknown.permission',
            'name' => 'Unknown Permission',
            'description' => 'This should not exist.',
            'category' => 'unknown',
        ]);
    }

    public function test_protected_permission_boundaries_cannot_be_overridden(): void
    {
        app(SystemPermissionSynchronizer::class)->sync();

        $permission = Permission::query()
            ->where('key', SystemAbility::ACCESS_TENANT)
            ->sole();

        $permission->is_tenant_assignable = true;

        $this->expectException(ProtectedPermissionException::class);

        $permission->save();
    }
}
