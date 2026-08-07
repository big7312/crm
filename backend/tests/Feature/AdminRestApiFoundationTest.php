<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Api\ApiErrorCode;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminRestApiFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SystemPermissionSynchronizer::class)->sync();
    }

    public function test_admin_api_requires_authentication(): void
    {
        $this->getJson('/api/v1/admin/users')
            ->assertUnauthorized()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHENTICATION_REQUIRED);
    }

    public function test_admin_api_requires_server_side_permission(): void
    {
        [$tenant, $user] = $this->createTenantUser('no-admin-permission');

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/users')
            ->assertForbidden()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHORIZATION_DENIED);
    }

    public function test_admin_users_endpoint_returns_only_current_tenant_users(): void
    {
        [$tenantA, $admin] = $this->createTenantUser('tenant-a-admin');
        [, $otherTenantUser] = $this->createTenantUser('tenant-b-user');

        app(TenantContext::class)->setTenant($tenantA);

        $visibleUser = User::create([
            'name' => 'Visible User',
            'email' => 'visible@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenantA->users()->attach($visibleUser, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        $team = Team::create([
            'key' => 'inside-sales',
            'name' => 'Inside Sales',
        ]);

        $role = Role::create([
            'key' => 'tenant-admin',
            'name' => 'Tenant Admin',
        ]);

        DB::table('team_user')->insert([
            'tenant_id' => $tenantA->id,
            'team_id' => $team->id,
            'user_id' => $visibleUser->id,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tenant_user_roles')->insert([
            'tenant_id' => $tenantA->id,
            'user_id' => $visibleUser->id,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->grantPermission($tenantA, $admin, SystemAbility::VIEW_USERS);

        Sanctum::actingAs($admin);

        $response = $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->getJson('/api/v1/admin/users?per_page=10');

        $response
            ->assertOk()
            ->assertJsonPath('meta.pagination.per_page', 10)
            ->assertJsonFragment(['email' => 'visible@example.test'])
            ->assertJsonFragment(['key' => 'inside-sales'])
            ->assertJsonFragment(['key' => 'tenant-admin'])
            ->assertJsonMissing(['email' => $otherTenantUser->email])
            ->assertJsonMissingPath('data.0.password');
    }

    public function test_admin_api_query_validation_uses_structured_error_contract(): void
    {
        [$tenant, $admin] = $this->createTenantUser('validation-admin');

        $this->grantPermission($tenant, $admin, SystemAbility::VIEW_USERS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/users?per_page=200')
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonStructure([
                'error' => [
                    'details' => [
                        'fields' => [
                            'per_page',
                        ],
                    ],
                ],
            ]);
    }

    public function test_admin_tenant_endpoint_returns_current_tenant_summary(): void
    {
        [$tenant, $admin] = $this->createTenantUser('tenant-summary-admin');

        $this->grantPermission($tenant, $admin, SystemAbility::VIEW_TENANT_ADMIN);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/tenant')
            ->assertOk()
            ->assertJsonPath('data.id', $tenant->id)
            ->assertJsonPath('data.slug', $tenant->slug);
    }

    public function test_admin_foundation_list_endpoints_are_permission_gated_and_tenant_scoped(): void
    {
        [$tenant, $admin] = $this->createTenantUser('admin-list-foundation');

        app(TenantContext::class)->setTenant($tenant);

        Team::create([
            'key' => 'sales',
            'name' => 'Sales',
        ]);

        $role = Role::create([
            'key' => 'admin',
            'name' => 'Admin',
        ]);

        $permissionSet = PermissionSet::create([
            'key' => 'admin-read',
            'name' => 'Admin Read',
        ]);

        $permission = Permission::query()
            ->where('key', SystemAbility::VIEW_USERS)
            ->sole();

        $permissionSet->permissions()->attach($permission);

        Invitation::create([
            'email' => 'pending@example.test',
            'token_hash' => hash('sha256', 'pending-token'),
            'status' => 'pending',
            'expires_at' => now()->addDay(),
        ]);

        foreach ([
            SystemAbility::VIEW_TEAMS,
            SystemAbility::VIEW_ROLES,
            SystemAbility::VIEW_PERMISSION_SETS,
            SystemAbility::VIEW_INVITATIONS,
        ] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/teams')
            ->assertOk()
            ->assertJsonFragment(['key' => 'sales']);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/roles')
            ->assertOk()
            ->assertJsonFragment(['key' => $role->key]);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/permission-sets')
            ->assertOk()
            ->assertJsonFragment(['key' => $permissionSet->key])
            ->assertJsonFragment(['key' => SystemAbility::VIEW_USERS]);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/invitations')
            ->assertOk()
            ->assertJsonFragment(['email' => 'pending@example.test']);
    }

    public function test_admin_teams_can_be_created_updated_and_archived_with_manage_permission(): void
    {
        [$tenant, $admin] = $this->createTenantUser('team-manager');

        $this->grantPermission($tenant, $admin, SystemAbility::VIEW_TEAMS);
        $this->grantPermission($tenant, $admin, SystemAbility::MANAGE_TEAMS);

        Sanctum::actingAs($admin);

        $created = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/teams', [
                'key' => 'field-sales',
                'name' => 'Field Sales',
                'description' => 'External sales team',
            ])
            ->assertCreated()
            ->assertJsonPath('data.key', 'field-sales')
            ->assertJsonPath('data.status', 'active')
            ->json('data');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->patchJson('/api/v1/admin/teams/'.$created['id'], [
                'key' => 'field-sales-north',
                'name' => 'Field Sales North',
                'description' => null,
            ])
            ->assertOk()
            ->assertJsonPath('data.key', 'field-sales-north')
            ->assertJsonPath('data.description', null);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->deleteJson('/api/v1/admin/teams/'.$created['id'])
            ->assertOk()
            ->assertJsonPath('data.archived', true)
            ->assertJsonPath('data.status', 'archived');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/teams')
            ->assertOk()
            ->assertJsonMissing(['key' => 'field-sales-north']);
    }

    public function test_admin_teams_manage_endpoints_require_server_side_permission(): void
    {
        [$tenant, $admin] = $this->createTenantUser('team-read-only');

        $this->grantPermission($tenant, $admin, SystemAbility::VIEW_TEAMS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/teams', [
                'key' => 'support',
                'name' => 'Support',
            ])
            ->assertForbidden()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHORIZATION_DENIED);
    }

    public function test_admin_team_parent_must_belong_to_current_tenant(): void
    {
        [$tenantA, $admin] = $this->createTenantUser('team-parent-a');
        [$tenantB] = $this->createTenantUser('team-parent-b');

        app(TenantContext::class)->setTenant($tenantB);

        $otherTenantTeam = Team::create([
            'key' => 'other-tenant-team',
            'name' => 'Other Tenant Team',
        ]);

        $this->grantPermission($tenantA, $admin, SystemAbility::MANAGE_TEAMS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->postJson('/api/v1/admin/teams', [
                'key' => 'invalid-parent',
                'name' => 'Invalid Parent',
                'parent_team_id' => $otherTenantTeam->id,
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonPath('error.details.fields.parent_team_id.0', 'The parent team must belong to the current tenant.');
    }

    public function test_admin_permission_sets_and_roles_can_be_managed_with_platform_boundaries(): void
    {
        [$tenant, $admin] = $this->createTenantUser('access-manager');

        foreach ([
            SystemAbility::VIEW_PERMISSION_SETS,
            SystemAbility::MANAGE_PERMISSION_SETS,
            SystemAbility::VIEW_ROLES,
            SystemAbility::MANAGE_ROLES,
        ] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        Sanctum::actingAs($admin);

        $permissionSet = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/permission-sets', [
                'key' => 'operators',
                'name' => 'Operators',
                'permission_keys' => [
                    SystemAbility::VIEW_USERS,
                    SystemAbility::VIEW_TEAMS,
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('data.key', 'operators')
            ->assertJsonFragment(['key' => SystemAbility::VIEW_USERS])
            ->json('data');

        $role = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/roles', [
                'key' => 'inside-sales',
                'name' => 'Inside Sales',
                'permission_set_ids' => [$permissionSet['id']],
            ])
            ->assertCreated()
            ->assertJsonPath('data.key', 'inside-sales')
            ->assertJsonFragment(['key' => 'operators'])
            ->json('data');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->patchJson('/api/v1/admin/permission-sets/'.$permissionSet['id'], [
                'key' => 'operators-basic',
                'name' => 'Operators Basic',
                'permission_keys' => [
                    SystemAbility::VIEW_USERS,
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.key', 'operators-basic')
            ->assertJsonMissing(['key' => SystemAbility::VIEW_TEAMS]);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->patchJson('/api/v1/admin/roles/'.$role['id'], [
                'key' => 'inside-sales-basic',
                'name' => 'Inside Sales Basic',
                'permission_set_ids' => [$permissionSet['id']],
            ])
            ->assertOk()
            ->assertJsonPath('data.key', 'inside-sales-basic');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->deleteJson('/api/v1/admin/roles/'.$role['id'])
            ->assertOk()
            ->assertJsonPath('data.archived', true);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->deleteJson('/api/v1/admin/permission-sets/'.$permissionSet['id'])
            ->assertOk()
            ->assertJsonPath('data.archived', true);
    }

    public function test_admin_permission_set_cannot_assign_internal_platform_permission(): void
    {
        [$tenant, $admin] = $this->createTenantUser('permission-boundary');

        $this->grantPermission($tenant, $admin, SystemAbility::MANAGE_PERMISSION_SETS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/permission-sets', [
                'key' => 'internal-access',
                'name' => 'Internal Access',
                'permission_keys' => [
                    SystemAbility::ACCESS_TENANT,
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonPath('error.details.fields.permission_keys.0', 'All permissions must be tenant assignable platform permissions.');
    }

    public function test_admin_role_cannot_assign_permission_set_from_another_tenant(): void
    {
        [$tenantA, $admin] = $this->createTenantUser('role-tenant-a');
        [$tenantB] = $this->createTenantUser('role-tenant-b');

        app(TenantContext::class)->setTenant($tenantB);

        $otherTenantPermissionSet = PermissionSet::create([
            'key' => 'other-tenant-set',
            'name' => 'Other Tenant Set',
        ]);

        $this->grantPermission($tenantA, $admin, SystemAbility::MANAGE_ROLES);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->postJson('/api/v1/admin/roles', [
                'key' => 'invalid-role',
                'name' => 'Invalid Role',
                'permission_set_ids' => [$otherTenantPermissionSet->id],
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonPath('error.details.fields.permission_set_ids.0', 'All permission sets must be active permission sets in the current tenant.');
    }

    /**
     * @return array{Tenant, User}
     */
    private function createTenantUser(string $slug): array
    {
        $tenant = Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);

        $user = User::create([
            'name' => str($slug)->headline()->toString(),
            'email' => $slug.'@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        return [$tenant, $user];
    }

    private function grantPermission(Tenant $tenant, User $user, string $ability): void
    {
        app(TenantContext::class)->setTenant($tenant);

        $role = Role::create([
            'key' => 'role-'.str($ability)->replace('.', '-')->toString(),
            'name' => 'Role '.$ability,
        ]);

        $permissionSet = PermissionSet::create([
            'key' => 'set-'.str($ability)->replace('.', '-')->toString(),
            'name' => 'Permission Set '.$ability,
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
    }
}
