<?php

namespace App\Infrastructure\Queue;

use App\Models\Tenant;
use App\Support\Tenant\TenantContext;

trait TenantAwareJob
{
    public string $tenantId;

    public function initializeTenantContext(Tenant|string|null $tenant = null): void
    {
        if ($tenant instanceof Tenant) {
            $this->tenantId = $tenant->id;

            return;
        }

        if (is_string($tenant) && $tenant !== '') {
            $this->tenantId = $tenant;

            return;
        }

        $this->tenantId = app(TenantContext::class)->tenantId();
    }

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [
            new WithTenantContext($this->tenantId),
        ];
    }
}
