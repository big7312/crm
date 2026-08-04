<?php

namespace Tests\Feature;

use App\Infrastructure\Queue\TenantAwareJob;
use App\Infrastructure\Queue\TenantAwareJobLock;
use App\Models\Tenant;
use App\Support\Tenant\TenantContext;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QueueFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_queue_tables_exist(): void
    {
        $this->assertTrue(Schema::hasTable('jobs'));
        $this->assertTrue(Schema::hasTable('job_batches'));
        $this->assertTrue(Schema::hasTable('failed_jobs'));
    }

    public function test_tenant_aware_job_restores_tenant_context(): void
    {
        $tenant = Tenant::create([
            'name' => 'Queue Tenant',
            'slug' => 'queue-tenant',
        ]);

        $job = new TenantAwareProbeJob($tenant->id);

        $job->middleware()[0]->handle($job, function (TenantAwareProbeJob $job): void {
            $job->handledTenantId = app(TenantContext::class)->tenantId();
        });

        $this->assertSame($tenant->id, $job->handledTenantId);
    }

    public function test_tenant_aware_job_clears_context_after_handling(): void
    {
        $tenant = Tenant::create([
            'name' => 'Queue Cleanup Tenant',
            'slug' => 'queue-cleanup-tenant',
        ]);

        $job = new TenantAwareProbeJob($tenant->id);

        $job->middleware()[0]->handle($job, fn (): null => null);

        $this->assertFalse(app(TenantContext::class)->hasTenant());
    }

    public function test_tenant_aware_lock_keys_include_tenant(): void
    {
        $tenant = Tenant::create([
            'name' => 'Queue Lock Tenant',
            'slug' => 'queue-lock-tenant',
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $key = app(TenantAwareJobLock::class)->key('foundation', 'abc-123');

        $this->assertSame('tenant:'.$tenant->id.':job:foundation:abc-123', $key);
    }
}

class TenantAwareProbeJob implements ShouldQueue
{
    use Queueable;
    use TenantAwareJob;

    public ?string $handledTenantId = null;

    public function __construct(string $tenantId)
    {
        $this->initializeTenantContext($tenantId);
    }
}
