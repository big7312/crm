<?php

use App\Http\Middleware\EnsureApiRequestId;
use App\Http\Middleware\EnsureTenantMembership;
use App\Http\Middleware\ResolveTenantContext;
use App\Support\Api\ApiErrorCode;
use App\Support\Api\ApiErrorResponse;
use App\Support\Configuration\ConfigurationLifecycleException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->append(EnsureApiRequestId::class);
        $middleware->alias([
            'api.request-id' => EnsureApiRequestId::class,
            'tenant.context' => ResolveTenantContext::class,
            'tenant.member' => EnsureTenantMembership::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                422,
                ApiErrorCode::VALIDATION_FAILED,
                'The submitted data is invalid.',
                ['fields' => $exception->errors()],
            );
        });

        $exceptions->render(function (AuthenticationException $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                401,
                ApiErrorCode::AUTHENTICATION_REQUIRED,
                'Authentication is required.',
            );
        });

        $exceptions->render(function (AuthorizationException $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                403,
                ApiErrorCode::AUTHORIZATION_DENIED,
                'This action is not authorized.',
            );
        });

        $exceptions->render(function (ConfigurationLifecycleException $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                409,
                ApiErrorCode::CONFIGURATION_CONFLICT,
                $exception->getMessage(),
            );
        });

        $exceptions->render(function (NotFoundHttpException $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                404,
                ApiErrorCode::NOT_FOUND,
                'The requested API resource was not found.',
            );
        });

        $exceptions->render(function (HttpExceptionInterface $exception, $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $status = $exception->getStatusCode();

            if ($status === 403) {
                return ApiErrorResponse::make(
                    $request,
                    403,
                    ApiErrorCode::AUTHORIZATION_DENIED,
                    'This action is not authorized.',
                );
            }

            if ($status < 500) {
                return null;
            }

            return ApiErrorResponse::make(
                $request,
                $status,
                ApiErrorCode::SERVER_ERROR,
                'An unexpected server error occurred.',
            );
        });
    })->create();
