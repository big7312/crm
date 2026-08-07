<?php

namespace App\Support\Tenant;

use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use Illuminate\Http\Request;

class TenantResolver
{
    public function resolve(Request $request): ?Tenant
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return null;
        }

        $requestedTenantId = $request->headers->get('X-Tenant-ID');

        if (is_string($requestedTenantId) && $requestedTenantId !== '') {
            return $user->activeTenants()->whereKey($requestedTenantId)->first();
        }

        if ($user->relationLoaded('tenants')) {
            return $user->tenants
                ->first(fn (Tenant $tenant): bool => $tenant->pivot instanceof TenantMembership
                    && $tenant->pivot->isActive());
        }

        return $user->activeTenants()->first();
    }
}
