<?php

namespace App\Support\Configuration;

use InvalidArgumentException;

class UnsupportedConfigurationOperationException extends InvalidArgumentException
{
    public static function forOperation(string $type, string $operation): self
    {
        return new self("Configuration type [{$type}] does not support operation [{$operation}].");
    }
}
