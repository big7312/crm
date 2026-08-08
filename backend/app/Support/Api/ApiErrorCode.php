<?php

namespace App\Support\Api;

final class ApiErrorCode
{
    public const AUTHENTICATION_REQUIRED = 'AUTHENTICATION_REQUIRED';

    public const AUTHORIZATION_DENIED = 'AUTHORIZATION_DENIED';

    public const NOT_FOUND = 'NOT_FOUND';

    public const SERVER_ERROR = 'SERVER_ERROR';

    public const VALIDATION_FAILED = 'VALIDATION_FAILED';

    public const CONFIGURATION_CONFLICT = 'CONFIGURATION_CONFLICT';
}
