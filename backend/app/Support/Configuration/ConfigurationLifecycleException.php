<?php

namespace App\Support\Configuration;

use LogicException;

class ConfigurationLifecycleException extends LogicException
{
    public static function staleDraft(int $expectedRevision, int $actualRevision): self
    {
        return new self("Stale configuration draft revision. Expected [{$expectedRevision}], actual [{$actualRevision}].");
    }

    public static function draftRequired(): self
    {
        return new self('Configuration operation requires a draft version.');
    }
}
