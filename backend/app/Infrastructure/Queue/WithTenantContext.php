<?php

namespace App\Infrastructure\Queue;

use App\Support\Tenant\TenantContext;
use Closure;

class WithTenantContext
{
    public function __construct(
        private readonly string $tenantId,
    ) {}

    public function handle(object $job, Closure $next): mixed
    {
        $tenantContext = app(TenantContext::class);

        $tenantContext->setTenant($this->tenantId);

        try {
            return $next($job);
        } finally {
            $tenantContext->clear();
        }
    }
}
