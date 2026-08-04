<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Support\Auth\SystemAbility;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthorizationFoundationTest extends TestCase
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
        ])->get('/authorization-foundation/current-tenant', function (TenantContext $tenantContext) {
            return response()->json([
                'tenant_id' => $tenantContext->tenantId(),
            ]);
        });
    }

    public function test_authenticated_user_requires_tenant_membership(): void
    {
        $user = User::create([
            'name' => 'No Tenant User',
            'email' => 'no-tenant@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/auth/me')->assertForbidden();
    }

    public function test_current_tenant_access_ability_requires_context_and_membership(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        $this->assertFalse(Gate::forUser($user)->allows(SystemAbility::ACCESS_TENANT));

        app(TenantContext::class)->setTenant($tenant);

        $this->assertTrue(Gate::forUser($user)->allows(SystemAbility::ACCESS_TENANT));
    }

    public function test_authenticated_user_can_select_only_an_accessible_tenant(): void
    {
        [$tenant, $user] = $this->createTenantUser();

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/authorization-foundation/current-tenant')
            ->assertOk()
            ->assertJsonPath('tenant_id', $tenant->id);
    }

    public function test_client_supplied_tenant_id_is_not_trusted(): void
    {
        [, $user] = $this->createTenantUser();
        $otherTenant = Tenant::create([
            'name' => 'Other Tenant',
            'slug' => 'other-tenant',
        ]);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $otherTenant->id)
            ->getJson('/authorization-foundation/current-tenant')
            ->assertForbidden();
    }

    /**
     * @return array{Tenant, User}
     */
    private function createTenantUser(): array
    {
        $tenant = Tenant::create([
            'name' => 'Authorization Tenant',
            'slug' => 'authorization-tenant',
        ]);

        $user = User::create([
            'name' => 'Authorization User',
            'email' => 'authorization@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user);

        return [$tenant, $user];
    }
}
