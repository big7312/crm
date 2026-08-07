<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_foundation_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('tenants'));
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('tenant_user'));
        $this->assertTrue(Schema::hasTable('cache'));
        $this->assertTrue(Schema::hasTable('jobs'));
        $this->assertTrue(Schema::hasTable('failed_jobs'));
    }

    public function test_tenant_user_membership_lifecycle_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('tenant_user', [
            'status',
            'invited_at',
            'activated_at',
            'suspended_at',
            'removed_at',
            'last_accessed_at',
        ]));
    }

    public function test_tenant_and_user_use_uuid_keys(): void
    {
        $tenant = Tenant::create([
            'name' => 'Tenant Test',
            'slug' => 'tenant-test',
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.test',
            'password' => 'password',
        ]);

        $tenant->users()->attach($user);

        $this->assertIsString($tenant->id);
        $this->assertIsString($user->id);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $tenant->id);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $user->id);
        $this->assertTrue($tenant->users()->whereKey($user->id)->exists());
    }
}
