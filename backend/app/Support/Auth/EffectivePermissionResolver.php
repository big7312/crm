<?php

namespace App\Support\Auth;

use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Support\Facades\DB;

class EffectivePermissionResolver
{
    /**
     * @var array<string, bool>
     */
    private array $memoizedResults = [];

    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    public function userCan(User $user, string $ability): bool
    {
        if (! $this->tenantContext->hasTenant()) {
            return false;
        }

        if (! PermissionCatalog::has($ability) || ! PermissionCatalog::isTenantAssignable($ability)) {
            return false;
        }

        $tenantId = $this->tenantContext->tenantId();
        $cacheKey = $this->memoKey($tenantId, $user->getKey(), $ability);

        if (array_key_exists($cacheKey, $this->memoizedResults)) {
            return $this->memoizedResults[$cacheKey];
        }

        if (! $user->belongsToTenant($tenantId)) {
            return $this->memoizedResults[$cacheKey] = false;
        }

        return $this->memoizedResults[$cacheKey] = DB::table('tenant_user_roles')
            ->join('roles', function ($join): void {
                $join->on('roles.id', '=', 'tenant_user_roles.role_id')
                    ->on('roles.tenant_id', '=', 'tenant_user_roles.tenant_id');
            })
            ->join('role_permission_set', function ($join): void {
                $join->on('role_permission_set.role_id', '=', 'roles.id')
                    ->on('role_permission_set.tenant_id', '=', 'roles.tenant_id');
            })
            ->join('permission_sets', function ($join): void {
                $join->on('permission_sets.id', '=', 'role_permission_set.permission_set_id')
                    ->on('permission_sets.tenant_id', '=', 'role_permission_set.tenant_id');
            })
            ->join('permission_set_permissions', 'permission_set_permissions.permission_set_id', '=', 'permission_sets.id')
            ->join('permissions', 'permissions.id', '=', 'permission_set_permissions.permission_id')
            ->join('tenant_user', function ($join): void {
                $join->on('tenant_user.tenant_id', '=', 'tenant_user_roles.tenant_id')
                    ->on('tenant_user.user_id', '=', 'tenant_user_roles.user_id');
            })
            ->where('tenant_user_roles.tenant_id', $tenantId)
            ->where('tenant_user_roles.user_id', $user->getKey())
            ->where('tenant_user.status', TenantMembership::STATUS_ACTIVE)
            ->whereNull('tenant_user.suspended_at')
            ->whereNull('tenant_user.removed_at')
            ->where('roles.status', 'active')
            ->whereNull('roles.deleted_at')
            ->where('permission_sets.status', 'active')
            ->whereNull('permission_sets.deleted_at')
            ->where('permissions.key', $ability)
            ->where('permissions.is_tenant_assignable', true)
            ->exists();
    }

    public function forget(): void
    {
        $this->memoizedResults = [];
    }

    private function memoKey(string $tenantId, string $userId, string $ability): string
    {
        return implode('|', [$tenantId, $userId, $ability]);
    }
}
