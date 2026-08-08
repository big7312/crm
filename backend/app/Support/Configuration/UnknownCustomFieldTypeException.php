<?php

namespace App\Support\Configuration;

use InvalidArgumentException;

class UnknownCustomFieldTypeException extends InvalidArgumentException
{
    public static function forType(string $type): self
    {
        return new self("Unknown custom field type [{$type}].");
    }
}
