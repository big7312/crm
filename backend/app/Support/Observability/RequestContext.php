<?php

namespace App\Support\Observability;

use Illuminate\Http\Request;

final class RequestContext
{
    public const REQUEST_ID_ATTRIBUTE = 'request_id';

    public const CORRELATION_ID_ATTRIBUTE = 'correlation_id';

    /**
     * @return array{request_id: string, correlation_id: string, api_version: string}
     */
    public static function fromRequest(Request $request): array
    {
        return [
            'request_id' => self::requestId($request),
            'correlation_id' => self::correlationId($request),
            'api_version' => 'v1',
        ];
    }

    public static function requestId(Request $request): string
    {
        $requestId = $request->attributes->get(self::REQUEST_ID_ATTRIBUTE);

        if (is_string($requestId) && $requestId !== '') {
            return $requestId;
        }

        return 'unavailable';
    }

    public static function correlationId(Request $request): string
    {
        $correlationId = $request->attributes->get(self::CORRELATION_ID_ATTRIBUTE);

        if (is_string($correlationId) && $correlationId !== '') {
            return $correlationId;
        }

        return self::requestId($request);
    }
}
