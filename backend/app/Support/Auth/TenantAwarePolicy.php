<?php

namespace App\Support\Auth;

use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Database\Eloquent\Model;

abstract class TenantAwarePolicy
{
    public function __construct(
        protected readonly TenantContext $tenantContext,
    ) {}

    protected function userBelongsToCurrentTenant(User $user): bool
    {
        if (! $this->tenantContext->hasTenant()) {
            return false;
        }

        return $user->belongsToTenant($this->tenantContext->tenantId());
    }

    protected function modelBelongsToCurrentTenant(Model $model): bool
    {
        if (! $this->tenantContext->hasTenant()) {
            return false;
        }

        return $model->getAttribute('tenant_id') === $this->tenantContext->tenantId();
    }

    protected function userCanAccessTenantModel(User $user, Model $model): bool
    {
        return $this->userBelongsToCurrentTenant($user)
            && $this->modelBelongsToCurrentTenant($model);
    }
}
