<?php

namespace App\Support\Auth;

use DomainException;

class ProtectedPermissionException extends DomainException
{
    public static function notTenantAssignable(string $key): self
    {
        return new self("Permission [{$key}] is protected and cannot be assigned by tenant configuration.");
    }
}
