<?php

namespace App\Support\Configuration;

use App\Models\ConfigurableModule;
use App\Models\Tenant;
use App\Support\Tenant\TenantContext;

class ConfigurableModuleSynchronizer
{
    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    public function syncForTenant(Tenant|string $tenant): void
    {
        $hadTenant = $this->tenantContext->hasTenant();
        $previousTenantId = $hadTenant ? $this->tenantContext->tenantId() : null;

        $this->tenantContext->setTenant($tenant);

        try {
            foreach (ConfigurableModuleCatalog::definitions() as $definition) {
                ConfigurableModule::query()->updateOrCreate(
                    ['key' => $definition->key],
                    $definition->toAttributes(),
                );
            }
        } finally {
            if ($previousTenantId !== null) {
                $this->tenantContext->setTenant($previousTenantId);
            } else {
                $this->tenantContext->clear();
            }
        }
    }
}
