<?php

namespace Tests\Unit;

use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantContextMissingException;
use PHPUnit\Framework\TestCase;

class TenantContextTest extends TestCase
{
    public function test_tenant_id_requires_context(): void
    {
        $context = new TenantContext;

        $this->expectException(TenantContextMissingException::class);

        $context->tenantId();
    }

    public function test_tenant_context_can_be_set_and_cleared(): void
    {
        $context = new TenantContext;

        $context->setTenant('tenant-1');

        $this->assertTrue($context->hasTenant());
        $this->assertSame('tenant-1', $context->tenantId());

        $context->clear();

        $this->assertFalse($context->hasTenant());
    }
}
