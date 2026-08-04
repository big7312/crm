<?php

namespace App\Http\Middleware;

use App\Support\Tenant\TenantContext;
use App\Support\Tenant\TenantResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantContext
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly TenantResolver $tenantResolver,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $this->tenantContext->clear();

        $tenant = $this->tenantResolver->resolve($request);

        if ($tenant !== null) {
            $this->tenantContext->setTenant($tenant);
        }

        try {
            return $next($request);
        } finally {
            $this->tenantContext->clear();
        }
    }
}
