<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Api\ApiErrorCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_responses_include_request_id_and_version_headers(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('X-API-Version', 'v1');

        $this->assertNotEmpty($response->headers->get('X-Request-ID'));
    }

    public function test_api_preserves_valid_client_request_id(): void
    {
        $response = $this->withHeader('X-Request-ID', 'client-request-123')
            ->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('X-Request-ID', 'client-request-123');
    }

    public function test_api_preserves_valid_correlation_id(): void
    {
        $response = $this->withHeaders([
            'X-Correlation-ID' => 'correlation-123',
            'X-Request-ID' => 'request-123',
        ])->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('X-Correlation-ID', 'correlation-123')
            ->assertHeader('X-Request-ID', 'request-123');
    }

    public function test_api_uses_request_id_as_correlation_id_when_missing(): void
    {
        $response = $this->withHeader('X-Request-ID', 'request-456')
            ->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('X-Correlation-ID', 'request-456');
    }

    public function test_api_cors_allows_credentialed_frontend_origin(): void
    {
        $response = $this->withHeader('Origin', 'http://127.0.0.1:5173')
            ->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5173')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }

    public function test_unknown_api_route_uses_structured_not_found_error(): void
    {
        $response = $this->getJson('/api/v1/does-not-exist');

        $response
            ->assertNotFound()
            ->assertJsonPath('error.code', ApiErrorCode::NOT_FOUND)
            ->assertJsonPath('meta.correlation_id', $response->headers->get('X-Correlation-ID'))
            ->assertJsonPath('meta.request_id', $response->headers->get('X-Request-ID'));
    }

    public function test_validation_errors_use_structured_error_contract(): void
    {
        $response = $this->postJson('/api/v1/auth/login', []);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonStructure([
                'error' => [
                    'code',
                    'message',
                    'details' => [
                        'fields' => [
                            'email',
                            'password',
                        ],
                    ],
                ],
                'meta' => [
                    'correlation_id',
                    'request_id',
                ],
            ]);
    }

    public function test_authentication_errors_use_structured_error_contract(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response
            ->assertUnauthorized()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHENTICATION_REQUIRED);
    }

    public function test_authorization_errors_use_structured_error_contract(): void
    {
        $user = User::create([
            'name' => 'No Tenant User',
            'email' => 'api-no-tenant@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/auth/me');

        $response
            ->assertForbidden()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHORIZATION_DENIED);
    }
}
