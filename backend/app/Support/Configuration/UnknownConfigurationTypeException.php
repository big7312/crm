<?php

namespace App\Support\Configuration;

use InvalidArgumentException;

class UnknownConfigurationTypeException extends InvalidArgumentException
{
    public static function forType(string $type): self
    {
        return new self("Unknown configuration type [{$type}].");
    }
}
