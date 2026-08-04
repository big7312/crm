<?php

namespace App\Support\Audit;

use Illuminate\Support\Carbon;

class AuditEntryData
{
    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $action,
        public readonly string $entityType,
        public readonly ?string $entityId = null,
        public readonly ?array $before = null,
        public readonly ?array $after = null,
        public readonly array $metadata = [],
        public readonly ?string $actorId = null,
        public readonly ?string $correlationId = null,
        public readonly ?Carbon $occurredAt = null,
    ) {}
}
