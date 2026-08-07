<?php

namespace App\Providers;

use App\Infrastructure\Queue\TenantAwareJobLock;
use App\Support\Audit\AuditRecorder;
use App\Support\Audit\DatabaseAuditRecorder;
use App\Support\Auth\EffectivePermissionResolver;
use App\Support\Auth\PermissionCatalog;
use App\Support\Auth\SystemAbility;
use App\Support\EventLedger\BusinessEventRecorder;
use App\Support\EventLedger\DatabaseBusinessEventRecorder;
use App\Support\Tenant\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(TenantContext::class);
        $this->app->scoped(EffectivePermissionResolver::class);
        $this->app->scoped(AuditRecorder::class, DatabaseAuditRecorder::class);
        $this->app->scoped(BusinessEventRecorder::class, DatabaseBusinessEventRecorder::class);
        $this->app->scoped(TenantAwareJobLock::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        Gate::define(SystemAbility::ACCESS_TENANT, function ($user): bool {
            $tenantContext = app(TenantContext::class);

            return $tenantContext->hasTenant()
                && method_exists($user, 'belongsToTenant')
                && $user->belongsToTenant($tenantContext->tenantId());
        });

        Gate::define(
            SystemAbility::VIEW_AUTHENTICATED_USER,
            fn ($user): bool => Gate::forUser($user)->allows(SystemAbility::ACCESS_TENANT),
        );

        foreach (PermissionCatalog::definitions() as $definition) {
            if (! $definition->isTenantAssignable) {
                continue;
            }

            Gate::define(
                $definition->key,
                fn ($user): bool => app(EffectivePermissionResolver::class)->userCan($user, $definition->key),
            );
        }
    }
}
