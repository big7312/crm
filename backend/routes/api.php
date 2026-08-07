<?php

use App\Interfaces\Http\Controllers\Admin\AdminInvitationsController;
use App\Interfaces\Http\Controllers\Admin\AdminPermissionsController;
use App\Interfaces\Http\Controllers\Admin\AdminPermissionSetsController;
use App\Interfaces\Http\Controllers\Admin\AdminRolesController;
use App\Interfaces\Http\Controllers\Admin\AdminTeamsController;
use App\Interfaces\Http\Controllers\Admin\AdminUsersController;
use App\Interfaces\Http\Controllers\Admin\TenantAdminController;
use App\Interfaces\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Interfaces\Http\Controllers\Auth\InvitationAcceptanceController;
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

    Route::post('/invitations/accept', [InvitationAcceptanceController::class, 'store'])
        ->middleware('web')
        ->name('api.v1.invitations.accept');

    Route::prefix('admin')
        ->middleware([
            'auth:sanctum',
            'tenant.context',
            'tenant.member',
        ])
        ->group(function (): void {
            Route::get('/tenant', [TenantAdminController::class, 'show'])
                ->middleware('can:'.SystemAbility::VIEW_TENANT_ADMIN)
                ->name('api.v1.admin.tenant.show');

            Route::get('/users', [AdminUsersController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_USERS)
                ->name('api.v1.admin.users.index');

            Route::get('/teams', [AdminTeamsController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_TEAMS)
                ->name('api.v1.admin.teams.index');

            Route::post('/teams', [AdminTeamsController::class, 'store'])
                ->middleware('can:'.SystemAbility::MANAGE_TEAMS)
                ->name('api.v1.admin.teams.store');

            Route::patch('/teams/{teamId}', [AdminTeamsController::class, 'update'])
                ->middleware('can:'.SystemAbility::MANAGE_TEAMS)
                ->name('api.v1.admin.teams.update');

            Route::delete('/teams/{teamId}', [AdminTeamsController::class, 'destroy'])
                ->middleware('can:'.SystemAbility::MANAGE_TEAMS)
                ->name('api.v1.admin.teams.destroy');

            Route::get('/roles', [AdminRolesController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_ROLES)
                ->name('api.v1.admin.roles.index');

            Route::post('/roles', [AdminRolesController::class, 'store'])
                ->middleware('can:'.SystemAbility::MANAGE_ROLES)
                ->name('api.v1.admin.roles.store');

            Route::patch('/roles/{roleId}', [AdminRolesController::class, 'update'])
                ->middleware('can:'.SystemAbility::MANAGE_ROLES)
                ->name('api.v1.admin.roles.update');

            Route::delete('/roles/{roleId}', [AdminRolesController::class, 'destroy'])
                ->middleware('can:'.SystemAbility::MANAGE_ROLES)
                ->name('api.v1.admin.roles.destroy');

            Route::get('/permission-sets', [AdminPermissionSetsController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_PERMISSION_SETS)
                ->name('api.v1.admin.permission-sets.index');

            Route::post('/permission-sets', [AdminPermissionSetsController::class, 'store'])
                ->middleware('can:'.SystemAbility::MANAGE_PERMISSION_SETS)
                ->name('api.v1.admin.permission-sets.store');

            Route::patch('/permission-sets/{permissionSetId}', [AdminPermissionSetsController::class, 'update'])
                ->middleware('can:'.SystemAbility::MANAGE_PERMISSION_SETS)
                ->name('api.v1.admin.permission-sets.update');

            Route::delete('/permission-sets/{permissionSetId}', [AdminPermissionSetsController::class, 'destroy'])
                ->middleware('can:'.SystemAbility::MANAGE_PERMISSION_SETS)
                ->name('api.v1.admin.permission-sets.destroy');

            Route::get('/permissions', [AdminPermissionsController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_PERMISSION_SETS)
                ->name('api.v1.admin.permissions.index');

            Route::get('/invitations', [AdminInvitationsController::class, 'index'])
                ->middleware('can:'.SystemAbility::VIEW_INVITATIONS)
                ->name('api.v1.admin.invitations.index');

            Route::post('/invitations', [AdminInvitationsController::class, 'store'])
                ->middleware('can:'.SystemAbility::INVITE_USERS)
                ->name('api.v1.admin.invitations.store');

            Route::delete('/invitations/{invitationId}', [AdminInvitationsController::class, 'destroy'])
                ->middleware('can:'.SystemAbility::MANAGE_INVITATIONS)
                ->name('api.v1.admin.invitations.destroy');
        });
});
