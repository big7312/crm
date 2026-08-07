<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrganizationalDataModelFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_f1_organizational_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('teams'));
        $this->assertTrue(Schema::hasTable('team_user'));
        $this->assertTrue(Schema::hasTable('roles'));
        $this->assertTrue(Schema::hasTable('permissions'));
        $this->assertTrue(Schema::hasTable('permission_sets'));
        $this->assertTrue(Schema::hasTable('permission_set_permissions'));
        $this->assertTrue(Schema::hasTable('role_permission_set'));
        $this->assertTrue(Schema::hasTable('tenant_user_roles'));
        $this->assertTrue(Schema::hasTable('invitations'));
    }

    public function test_f1_organizational_models_use_uuid_keys(): void
    {
        $tenant = Tenant::create([
            'name' => 'Acme',
            'slug' => 'acme',
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $team = Team::create([
            'key' => 'sales',
            'name' => 'Sales',
        ]);

        $role = Role::create([
            'key' => 'tenant-admin',
            'name' => 'Tenant Admin',
        ]);

        $permissionSet = PermissionSet::create([
            'key' => 'admin-access',
            'name' => 'Admin Access',
        ]);

        $permission = Permission::create([
            'key' => 'admin.users.view',
            'name' => 'View users',
        ]);

        $invitation = Invitation::create([
            'email' => 'new-user@example.test',
            'token_hash' => hash('sha256', 'opaque-token'),
            'expires_at' => now()->addDay(),
        ]);

        foreach ([$team, $role, $permissionSet, $permission, $invitation] as $model) {
            $this->assertIsString($model->id);
            $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $model->id);
        }
    }

    public function test_tenant_owned_organizational_keys_are_unique_per_tenant(): void
    {
        $tenantA = Tenant::create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
        ]);

        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
        ]);

        app(TenantContext::class)->setTenant($tenantA);
        Team::create([
            'key' => 'sales',
            'name' => 'Sales A',
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        Team::create([
            'key' => 'sales',
            'name' => 'Sales B',
        ]);

        $this->assertSame(1, Team::query()->where('key', 'sales')->count());

        $this->expectException(QueryException::class);

        Team::create([
            'key' => 'sales',
            'name' => 'Duplicate Sales B',
        ]);
    }

    public function test_tenant_scoped_organizational_models_do_not_leak_records(): void
    {
        $tenantA = Tenant::create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
        ]);

        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
        ]);

        app(TenantContext::class)->setTenant($tenantA);
        Team::create([
            'key' => 'ops',
            'name' => 'Operations A',
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        Team::create([
            'key' => 'ops',
            'name' => 'Operations B',
        ]);

        $this->assertSame('Operations B', Team::query()->sole()->name);

        app(TenantContext::class)->setTenant($tenantA);

        $this->assertSame('Operations A', Team::query()->sole()->name);
    }

    public function test_role_permission_set_assignment_cannot_cross_tenants(): void
    {
        [$tenantA, $tenantB] = $this->createTwoTenantsWithUsers();

        app(TenantContext::class)->setTenant($tenantA);
        $role = Role::create([
            'key' => 'admin',
            'name' => 'Admin',
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        $permissionSet = PermissionSet::create([
            'key' => 'admin-access',
            'name' => 'Admin Access',
        ]);

        $this->expectException(QueryException::class);

        DB::table('role_permission_set')->insert([
            'tenant_id' => $tenantA->id,
            'role_id' => $role->id,
            'permission_set_id' => $permissionSet->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_team_membership_requires_user_membership_in_same_tenant(): void
    {
        [$tenantA, $tenantB, $userA, $userB] = $this->createTwoTenantsWithUsers();

        app(TenantContext::class)->setTenant($tenantA);
        $team = Team::create([
            'key' => 'field-sales',
            'name' => 'Field Sales',
        ]);

        $this->expectException(QueryException::class);

        DB::table('team_user')->insert([
            'tenant_id' => $tenantA->id,
            'team_id' => $team->id,
            'user_id' => $userB->id,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_role_assignment_requires_user_membership_in_same_tenant(): void
    {
        [$tenantA, $tenantB, $userA, $userB] = $this->createTwoTenantsWithUsers();

        app(TenantContext::class)->setTenant($tenantA);
        $role = Role::create([
            'key' => 'admin',
            'name' => 'Admin',
        ]);

        $this->expectException(QueryException::class);

        DB::table('tenant_user_roles')->insert([
            'tenant_id' => $tenantA->id,
            'user_id' => $userB->id,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return array{Tenant, Tenant, User, User}
     */
    private function createTwoTenantsWithUsers(): array
    {
        $tenantA = Tenant::create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
        ]);

        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
        ]);

        $userA = User::create([
            'name' => 'User A',
            'email' => 'user-a@example.test',
            'password' => 'password',
        ]);

        $userB = User::create([
            'name' => 'User B',
            'email' => 'user-b@example.test',
            'password' => 'password',
        ]);

        $tenantA->users()->attach($userA);
        $tenantB->users()->attach($userB);

        return [$tenantA, $tenantB, $userA, $userB];
    }
}
