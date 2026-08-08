<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Auth\EffectivePermissionResolver;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EffectivePermissionResolverTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SystemPermissionSynchronizer::class)->sync();
    }

    public function test_active_tenant_membership_alone_does_not_grant_admin_permissions(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        app(TenantContext::class)->setTenant($tenant);

        $this->assertFalse(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::VIEW_USERS));
        $this->assertFalse(Gate::forUser($user)->allows(SystemAbility::VIEW_USERS));
    }

    public function test_role_permission_set_assignment_grants_effective_permission(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        app(TenantContext::class)->setTenant($tenant);

        $this->assignPermissionToUser($tenant, $user, SystemAbility::VIEW_USERS);

        $this->assertTrue(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::VIEW_USERS));
        $this->assertTrue(Gate::forUser($user)->allows(SystemAbility::VIEW_USERS));
    }

    public function test_configuration_permission_assignment_grants_effective_permission(): void
    {
        [$tenant, $user] = $this->createTenantUser('configuration-permission-tenant');

        app(TenantContext::class)->setTenant($tenant);

        $this->assignPermissionToUser($tenant, $user, SystemAbility::PUBLISH_CONFIGURATION);

        $this->assertTrue(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::PUBLISH_CONFIGURATION));
        $this->assertTrue(Gate::forUser($user)->allows(SystemAbility::PUBLISH_CONFIGURATION));
    }

    public function test_revoked_permission_denies_effective_permission(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        app(TenantContext::class)->setTenant($tenant);

        $permissionSet = $this->assignPermissionToUser($tenant, $user, SystemAbility::VIEW_USERS);

        $resolver = app(EffectivePermissionResolver::class);

        $this->assertTrue($resolver->userCan($user, SystemAbility::VIEW_USERS));

        DB::table('permission_set_permissions')
            ->where('permission_set_id', $permissionSet->id)
            ->delete();

        $resolver->forget();

        $this->assertFalse($resolver->userCan($user, SystemAbility::VIEW_USERS));
    }

    public function test_permissions_do_not_leak_across_tenants(): void
    {
        [$tenantA, $user] = $this->createTenantUser('tenant-a');
        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
        ]);

        $tenantB->users()->attach($user, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        $this->assignPermissionToUser($tenantB, $user, SystemAbility::VIEW_USERS);

        app(TenantContext::class)->setTenant($tenantA);

        $this->assertFalse(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::VIEW_USERS));

        app(TenantContext::class)->setTenant($tenantB);

        $this->assertTrue(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::VIEW_USERS));
    }

    public function test_suspended_membership_denies_assigned_permissions(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        app(TenantContext::class)->setTenant($tenant);
        $this->assignPermissionToUser($tenant, $user, SystemAbility::VIEW_USERS);

        DB::table('tenant_user')
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->update([
                'status' => TenantMembership::STATUS_SUSPENDED,
                'suspended_at' => now(),
            ]);

        app(EffectivePermissionResolver::class)->forget();

        $this->assertFalse(app(EffectivePermissionResolver::class)->userCan($user, SystemAbility::VIEW_USERS));
    }

    public function test_unknown_and_internal_permissions_are_denied_by_resolver(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        app(TenantContext::class)->setTenant($tenant);

        $resolver = app(EffectivePermissionResolver::class);

        $this->assertFalse($resolver->userCan($user, 'leads.view'));
        $this->assertFalse($resolver->userCan($user, SystemAbility::ACCESS_TENANT));
    }

    /**
     * @return array{Tenant, User}
     */
    private function createTenantUser(string $slug = 'permission-tenant'): array
    {
        $tenant = Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);

        $user = User::create([
            'name' => 'Permission User',
            'email' => $slug.'@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        return [$tenant, $user];
    }

    private function assignPermissionToUser(Tenant $tenant, User $user, string $ability): PermissionSet
    {
        $role = Role::create([
            'key' => 'admin',
            'name' => 'Admin',
        ]);

        $permissionSet = PermissionSet::create([
            'key' => 'user-admin',
            'name' => 'User Admin',
        ]);

        $permission = Permission::query()
            ->where('key', $ability)
            ->sole();

        DB::table('permission_set_permissions')->insert([
            'permission_set_id' => $permissionSet->id,
            'permission_id' => $permission->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('role_permission_set')->insert([
            'tenant_id' => $tenant->id,
            'role_id' => $role->id,
            'permission_set_id' => $permissionSet->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tenant_user_roles')->insert([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $permissionSet;
    }
}
