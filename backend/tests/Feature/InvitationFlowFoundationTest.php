<?php

namespace Tests\Feature;

use App\Mail\TenantInvitationMail;
use App\Models\Invitation;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InvitationFlowFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SystemPermissionSynchronizer::class)->sync();
        Mail::fake();
    }

    public function test_tenant_admin_can_create_invitation_with_tenant_role(): void
    {
        [$tenant, $admin] = $this->createTenantUser('invite-admin');
        $role = $this->createTenantRole($tenant, 'sales');

        $this->grantPermission($tenant, $admin, SystemAbility::INVITE_USERS);

        Sanctum::actingAs($admin);

        $response = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/invitations', [
                'email' => 'new-user@example.test',
                'role_ids' => [$role->id],
                'expires_in_days' => 5,
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.email', 'new-user@example.test')
            ->assertJsonPath('data.status', Invitation::STATUS_PENDING)
            ->assertJsonMissingPath('data.token_hash')
            ->assertJsonStructure([
                'meta' => [
                    'accept_token',
                ],
            ]);

        $this->assertDatabaseHas('invitations', [
            'tenant_id' => $tenant->id,
            'email' => 'new-user@example.test',
            'status' => Invitation::STATUS_PENDING,
        ]);

        $invitationId = $response->json('data.id');

        $this->assertDatabaseHas('invitation_role', [
            'tenant_id' => $tenant->id,
            'invitation_id' => $invitationId,
            'role_id' => $role->id,
        ]);

        Mail::assertSent(TenantInvitationMail::class);
    }

    public function test_invitation_cannot_assign_role_from_another_tenant(): void
    {
        [$tenant, $admin] = $this->createTenantUser('invite-admin-a');
        $otherTenant = Tenant::create([
            'name' => 'Other Tenant',
            'slug' => 'other-invite-tenant',
        ]);
        $otherRole = $this->createTenantRole($otherTenant, 'other-role');

        $this->grantPermission($tenant, $admin, SystemAbility::INVITE_USERS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/invitations', [
                'email' => 'blocked@example.test',
                'role_ids' => [$otherRole->id],
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.details.fields.role_ids.0', 'All invitation roles must be active roles in the current tenant.');
    }

    public function test_accept_invitation_creates_user_membership_and_assigns_roles(): void
    {
        [$tenant, $admin] = $this->createTenantUser('accept-admin');
        $role = $this->createTenantRole($tenant, 'sales');

        $this->grantPermission($tenant, $admin, SystemAbility::INVITE_USERS);

        Sanctum::actingAs($admin);

        $createResponse = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/invitations', [
                'email' => 'accepted@example.test',
                'role_ids' => [$role->id],
            ])
            ->assertCreated();

        $token = $createResponse->json('meta.accept_token');

        $this->postJson('/api/v1/invitations/accept', [
            'token' => $token,
            'name' => 'Accepted User',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
            ->assertOk()
            ->assertJsonPath('data.user.email', 'accepted@example.test')
            ->assertJsonMissingPath('data.user.password');

        $user = User::query()->where('email', 'accepted@example.test')->sole();

        $this->assertDatabaseHas('tenant_user', [
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'status' => TenantMembership::STATUS_ACTIVE,
        ]);

        $this->assertDatabaseHas('tenant_user_roles', [
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);

        $this->assertDatabaseHas('invitations', [
            'email' => 'accepted@example.test',
            'status' => Invitation::STATUS_ACCEPTED,
            'accepted_by_user_id' => $user->id,
        ]);
    }

    public function test_cancelled_invitation_cannot_be_accepted(): void
    {
        [$tenant, $admin] = $this->createTenantUser('cancel-admin');

        $this->grantPermission($tenant, $admin, SystemAbility::INVITE_USERS);
        $this->grantPermission($tenant, $admin, SystemAbility::MANAGE_INVITATIONS);

        Sanctum::actingAs($admin);

        $createResponse = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/invitations', [
                'email' => 'cancelled@example.test',
            ])
            ->assertCreated();

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->deleteJson('/api/v1/admin/invitations/'.$createResponse->json('data.id'))
            ->assertOk()
            ->assertJsonPath('data.status', Invitation::STATUS_CANCELLED);

        $this->postJson('/api/v1/invitations/accept', [
            'token' => $createResponse->json('meta.accept_token'),
            'name' => 'Cancelled User',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('error.details.fields.token.0', 'The invitation is no longer pending.');
    }

    public function test_expired_invitation_cannot_be_accepted(): void
    {
        [$tenant, $admin] = $this->createTenantUser('expired-admin');

        app(TenantContext::class)->setTenant($tenant);

        $token = str()->random(64);

        Invitation::create([
            'email' => 'expired@example.test',
            'invited_by_user_id' => $admin->id,
            'token_hash' => hash('sha256', $token),
            'status' => Invitation::STATUS_PENDING,
            'expires_at' => now()->subMinute(),
        ]);

        $this->postJson('/api/v1/invitations/accept', [
            'token' => $token,
            'name' => 'Expired User',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('error.details.fields.token.0', 'The invitation has expired.');

        $this->assertDatabaseHas('invitations', [
            'email' => 'expired@example.test',
            'status' => Invitation::STATUS_EXPIRED,
        ]);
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

    private function createTenantRole(Tenant $tenant, string $key): Role
    {
        app(TenantContext::class)->setTenant($tenant);

        return Role::create([
            'key' => $key,
            'name' => str($key)->headline()->toString(),
        ]);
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
