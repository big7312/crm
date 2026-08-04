<?php

namespace App\Http\Middleware;

use App\Support\Observability\RequestContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiRequestId
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('api/*')) {
            return $next($request);
        }

        $requestId = $this->resolveRequestId($request);
        $correlationId = $this->resolveCorrelationId($request, $requestId);

        $request->attributes->set(RequestContext::REQUEST_ID_ATTRIBUTE, $requestId);
        $request->attributes->set(RequestContext::CORRELATION_ID_ATTRIBUTE, $correlationId);

        Log::withContext(RequestContext::fromRequest($request));

        $response = $next($request);

        $response->headers->set('X-Request-ID', $requestId);
        $response->headers->set('X-Correlation-ID', $correlationId);
        $response->headers->set('X-API-Version', 'v1');

        return $response;
    }

    private function resolveRequestId(Request $request): string
    {
        $requestId = $request->headers->get('X-Request-ID');

        if ($this->isValidIdentifier($requestId)) {
            return $requestId;
        }

        return (string) Str::uuid();
    }

    private function resolveCorrelationId(Request $request, string $requestId): string
    {
        $correlationId = $request->headers->get('X-Correlation-ID');

        if ($this->isValidIdentifier($correlationId)) {
            return $correlationId;
        }

        return $requestId;
    }

    private function isValidIdentifier(mixed $identifier): bool
    {
        return is_string($identifier)
            && $identifier !== ''
            && strlen($identifier) <= 128
            && preg_match('/^[A-Za-z0-9._:-]+$/', $identifier) === 1;
    }
}
