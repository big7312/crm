<?php

namespace App\Support\Api;

use App\Support\Observability\RequestContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiErrorResponse
{
    /**
     * @param  array<string, mixed>  $details
     */
    public static function make(
        Request $request,
        int $status,
        string $code,
        string $message,
        array $details = [],
    ): JsonResponse {
        return response()->json([
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => (object) $details,
            ],
            'meta' => [
                'correlation_id' => RequestContext::correlationId($request),
                'request_id' => RequestContext::requestId($request),
            ],
        ], $status);
    }
}
