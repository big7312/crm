<?php

namespace App\Support\Tenant;

use App\Models\Tenant;

class TenantContext
{
    private ?string $tenantId = null;

    public function setTenant(Tenant|string $tenant): void
    {
        $this->tenantId = $tenant instanceof Tenant ? $tenant->getKey() : $tenant;
    }

    public function clear(): void
    {
        $this->tenantId = null;
    }

    public function hasTenant(): bool
    {
        return $this->tenantId !== null;
    }

    public function tenantId(): string
    {
        if ($this->tenantId === null) {
            throw new TenantContextMissingException('Tenant context is required for tenant-scoped operations.');
        }

        return $this->tenantId;
    }
}
