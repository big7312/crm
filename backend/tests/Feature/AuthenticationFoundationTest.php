<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthenticationFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = $this->createUserWithTenant();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonMissingPath('user.password');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $user = $this->createUserWithTenant();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnprocessable();

        $this->assertGuest();
    }

    public function test_authenticated_user_can_be_returned(): void
    {
        $user = $this->createUserWithTenant();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/auth/me');

        $response
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->createUserWithTenant();

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertOk();

        $response = $this->postJson('/api/v1/auth/logout');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
            ]);
    }

    private function createUserWithTenant(): User
    {
        $tenant = Tenant::create([
            'name' => 'Auth Tenant',
            'slug' => 'auth-tenant',
        ]);

        $user = User::create([
            'name' => 'Auth User',
            'email' => 'auth@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user);

        return $user;
    }
}
