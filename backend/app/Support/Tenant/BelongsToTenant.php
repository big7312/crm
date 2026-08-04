<?php

namespace App\Support\Tenant;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $context = app(TenantContext::class);

            $builder->where($builder->getModel()->getTable().'.tenant_id', $context->tenantId());
        });

        static::creating(function ($model): void {
            $context = app(TenantContext::class);
            $tenantId = $context->tenantId();

            if ($model->tenant_id !== null && $model->tenant_id !== $tenantId) {
                throw new TenantScopeViolationException('Client-provided tenant_id does not match the active tenant context.');
            }

            $model->tenant_id = $tenantId;
        });
    }
}
