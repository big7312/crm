<?php

namespace App\Support\Auth;

use InvalidArgumentException;

class UnknownPermissionException extends InvalidArgumentException
{
    public static function forKey(string $key): self
    {
        return new self("Unknown permission key [{$key}].");
    }
}
