<?php

namespace Tests\Feature;

use App\Mail\TenantInvitationMail;
use App\Models\AuditLogEntry;
use App\Models\BusinessEvent;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Audit\AuditAction;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrganizationAuditAndEventsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SystemPermissionSynchronizer::class)->sync();
        Mail::fake();
    }

    public function test_team_changes_record_tenant_scoped_audit_and_business_events(): void
    {
        [$tenantA, $admin] = $this->createTenantUser('audit-team-a');
        [$tenantB] = $this->createTenantUser('audit-team-b');

        $this->grantPermission($tenantA, $admin, SystemAbility::MANAGE_TEAMS);

        Sanctum::actingAs($admin);

        $teamId = $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->postJson('/api/v1/admin/teams', [
                'key' => 'field-sales',
                'name' => 'Field Sales',
            ])
            ->assertCreated()
            ->json('data.id');

        app(TenantContext::class)->setTenant($tenantA);

        $this->assertSame(1, AuditLogEntry::query()
            ->where('entity_type', 'Team')
            ->where('entity_id', $teamId)
            ->where('action', AuditAction::CREATED)
            ->where('actor_id', $admin->id)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'TeamCreated')
            ->where('entity_type', 'Team')
            ->where('entity_id', $teamId)
            ->where('actor_id', $admin->id)
            ->count());

        app(TenantContext::class)->setTenant($tenantB);

        $this->assertSame(0, AuditLogEntry::query()->where('entity_id', $teamId)->count());
        $this->assertSame(0, BusinessEvent::query()->where('entity_id', $teamId)->count());
    }

    public function test_invitation_flow_records_events_without_leaking_sensitive_token_data(): void
    {
        [$tenant, $admin] = $this->createTenantUser('audit-invite');
        $role = $this->createTenantRole($tenant, 'inside-sales');

        $this->grantPermission($tenant, $admin, SystemAbility::INVITE_USERS);
        $this->grantPermission($tenant, $admin, SystemAbility::MANAGE_INVITATIONS);

        Sanctum::actingAs($admin);

        $createResponse = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/invitations', [
                'email' => 'new-audit-user@example.test',
                'role_ids' => [$role->id],
            ])
            ->assertCreated();

        $token = $createResponse->json('meta.accept_token');
        $invitationId = $createResponse->json('data.id');

        $this->postJson('/api/v1/invitations/accept', [
            'token' => $token,
            'name' => 'New Audit User',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertOk();

        app(TenantContext::class)->setTenant($tenant);

        $invitationAudit = AuditLogEntry::query()
            ->where('entity_type', 'Invitation')
            ->where('entity_id', $invitationId)
            ->where('action', AuditAction::CREATED)
            ->sole();

        $auditJson = json_encode([
            'after' => $invitationAudit->after,
            'metadata' => $invitationAudit->metadata,
        ], JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString($token, $auditJson);
        $this->assertStringNotContainsString('token_hash', $auditJson);

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'UserInvited')
            ->where('entity_type', 'Invitation')
            ->where('entity_id', $invitationId)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'InvitationAccepted')
            ->where('entity_type', 'Invitation')
            ->where('entity_id', $invitationId)
            ->count());

        $acceptedUser = User::query()->where('email', 'new-audit-user@example.test')->sole();

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'TenantUserActivated')
            ->where('entity_type', 'TenantMembership')
            ->where('entity_id', $tenant->id.':'.$acceptedUser->id)
            ->where('actor_id', $acceptedUser->id)
            ->count());

        Mail::assertSent(TenantInvitationMail::class);
    }

    public function test_role_and_permission_set_changes_record_configuration_audit_and_events(): void
    {
        [$tenant, $admin] = $this->createTenantUser('audit-access');

        foreach ([
            SystemAbility::MANAGE_PERMISSION_SETS,
            SystemAbility::MANAGE_ROLES,
        ] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        Sanctum::actingAs($admin);

        $permissionSetId = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/permission-sets', [
                'key' => 'operators',
                'name' => 'Operators',
                'permission_keys' => [SystemAbility::VIEW_USERS],
            ])
            ->assertCreated()
            ->json('data.id');

        $roleId = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/roles', [
                'key' => 'inside-sales',
                'name' => 'Inside Sales',
                'permission_set_ids' => [$permissionSetId],
            ])
            ->assertCreated()
            ->json('data.id');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->patchJson('/api/v1/admin/permission-sets/'.$permissionSetId, [
                'key' => 'operators-basic',
                'name' => 'Operators Basic',
                'permission_keys' => [SystemAbility::VIEW_TEAMS],
            ])
            ->assertOk();

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->deleteJson('/api/v1/admin/roles/'.$roleId)
            ->assertOk();

        app(TenantContext::class)->setTenant($tenant);

        $permissionSetAudit = AuditLogEntry::query()
            ->where('entity_type', 'PermissionSet')
            ->where('entity_id', $permissionSetId)
            ->where('action', AuditAction::UPDATED)
            ->sole();

        $this->assertSame(['key' => 'operators'], [
            'key' => $permissionSetAudit->before['key'],
        ]);
        $this->assertSame(['key' => 'operators-basic'], [
            'key' => $permissionSetAudit->after['key'],
        ]);

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'PermissionSetUpdated')
            ->where('entity_id', $permissionSetId)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'RoleCreated')
            ->where('entity_id', $roleId)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'RoleArchived')
            ->where('entity_id', $roleId)
            ->count());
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
