<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\Tenant\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantMembership
{
    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $this->tenantContext->hasTenant()) {
            abort(Response::HTTP_FORBIDDEN, 'Tenant access is required.');
        }

        if (! $user->belongsToTenant($this->tenantContext->tenantId())) {
            abort(Response::HTTP_FORBIDDEN, 'Tenant access is denied.');
        }

        return $next($request);
    }
}
