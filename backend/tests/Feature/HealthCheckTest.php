<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_api_health_check_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'crm-backend',
            ]);
    }

    public function test_api_liveness_check_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health/live');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'crm-backend',
                'check' => 'live',
            ]);
    }

    public function test_api_readiness_check_returns_dependency_status(): void
    {
        $response = $this->getJson('/api/v1/health/ready');

        $response
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('check', 'ready')
            ->assertJsonPath('dependencies.database', 'ok')
            ->assertJsonPath('dependencies.cache', 'ok');
    }

    public function test_root_returns_api_first_status(): void
    {
        $response = $this->getJson('/');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'crm-backend',
                'mode' => 'api-first',
            ]);
    }
}
