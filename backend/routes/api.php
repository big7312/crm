<?php

use App\Interfaces\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Support\Auth\SystemAbility;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function (): void {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'service' => 'crm-backend',
        ]);
    })->name('api.v1.health');

    Route::get('/health/live', function () {
        return response()->json([
            'status' => 'ok',
            'service' => 'crm-backend',
            'check' => 'live',
        ]);
    })->name('api.v1.health.live');

    Route::get('/health/ready', function () {
        DB::select('select 1');
        Cache::get('observability-readiness-check');

        return response()->json([
            'status' => 'ok',
            'service' => 'crm-backend',
            'check' => 'ready',
            'dependencies' => [
                'cache' => 'ok',
                'database' => 'ok',
            ],
        ]);
    })->name('api.v1.health.ready');

    Route::prefix('auth')->middleware('web')->group(function (): void {
        Route::post('/login', [AuthenticatedSessionController::class, 'login'])
            ->middleware('guest')
            ->name('api.v1.auth.login');

        Route::middleware([
            'auth:sanctum',
            'tenant.context',
            'tenant.member',
        ])->group(function (): void {
            Route::get('/me', [AuthenticatedSessionController::class, 'me'])
                ->middleware('can:'.SystemAbility::VIEW_AUTHENTICATED_USER)
                ->name('api.v1.auth.me');

            Route::post('/logout', [AuthenticatedSessionController::class, 'logout'])
                ->name('api.v1.auth.logout');
        });
    });
});
