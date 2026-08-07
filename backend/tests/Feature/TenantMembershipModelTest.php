<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Auth\SystemAbility;
use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TenantMembershipModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware([
            'auth:sanctum',
            'tenant.context',
            'tenant.member',
            'can:'.SystemAbility::ACCESS_TENANT,
        ])->get('/tenant-membership/current-tenant', function (TenantContext $tenantContext) {
            return response()->json([
                'tenant_id' => $tenantContext->tenantId(),
            ]);
        });
    }

    public function test_active_membership_allows_tenant_access(): void
    {
        [$tenant, $user] = $this->createTenantUser(TenantMembership::STATUS_ACTIVE);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/tenant-membership/current-tenant')
            ->assertOk()
            ->assertJsonPath('tenant_id', $tenant->id);
    }

    public function test_suspended_membership_denies_tenant_access(): void
    {
        [$tenant, $user] = $this->createTenantUser(TenantMembership::STATUS_SUSPENDED, [
            'suspended_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/tenant-membership/current-tenant')
            ->assertForbidden();
    }

    public function test_invited_membership_does_not_resolve_as_accessible_tenant(): void
    {
        [$tenant, $user] = $this->createTenantUser(TenantMembership::STATUS_INVITED, [
            'invited_at' => now(),
        ]);

        $request = Request::create('/tenant-membership/current-tenant', 'GET');
        $request->headers->set('X-Tenant-ID', $tenant->id);
        $request->setUserResolver(fn (): User => $user);

        $this->assertNull(app(TenantResolver::class)->resolve($request));
    }

    public function test_removed_membership_does_not_grant_access_ability(): void
    {
        [$tenant, $user] = $this->createTenantUser(TenantMembership::STATUS_REMOVED, [
            'removed_at' => now(),
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $this->assertFalse(Gate::forUser($user)->allows(SystemAbility::ACCESS_TENANT));
        $this->assertFalse($user->belongsToTenant($tenant));
    }

    public function test_auth_me_requires_active_membership(): void
    {
        [, $user] = $this->createTenantUser(TenantMembership::STATUS_SUSPENDED, [
            'suspended_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/auth/me')->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $membershipAttributes
     * @return array{Tenant, User}
     */
    private function createTenantUser(string $status, array $membershipAttributes = []): array
    {
        $tenant = Tenant::create([
            'name' => 'Membership Tenant '.$status,
            'slug' => 'membership-tenant-'.$status,
        ]);

        $user = User::create([
            'name' => 'Membership User '.$status,
            'email' => 'membership-'.$status.'@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user, array_merge([
            'status' => $status,
            'activated_at' => $status === TenantMembership::STATUS_ACTIVE ? now() : null,
        ], $membershipAttributes));

        return [$tenant, $user];
    }
}
