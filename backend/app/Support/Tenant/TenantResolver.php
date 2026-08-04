<?php

namespace App\Support\Tenant;

use App\Models\Tenant;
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
            return $user->tenants()->whereKey($requestedTenantId)->first();
        }

        if ($user->relationLoaded('tenants')) {
            return $user->tenants->first();
        }

        return $user->tenants()->first();
    }
}
