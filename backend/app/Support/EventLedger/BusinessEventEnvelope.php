<?php

namespace App\Support\EventLedger;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BusinessEventEnvelope
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $eventType,
        public readonly string $entityType,
        public readonly string $entityId,
        public readonly array $metadata = [],
        public readonly ?string $actorId = null,
        public readonly ?string $eventId = null,
        public readonly ?string $correlationId = null,
        public readonly ?string $causationId = null,
        public readonly ?Carbon $occurredAt = null,
    ) {}

    /**
     * @return array{
     *     event_id: string,
     *     event_type: string,
     *     entity_type: string,
     *     entity_id: string,
     *     occurred_at: Carbon,
     *     actor_id: string|null,
     *     correlation_id: string,
     *     causation_id: string|null,
     *     metadata: array<string, mixed>
     * }
     */
    public function toLedgerAttributes(): array
    {
        return [
            'event_id' => $this->eventId ?? (string) Str::uuid(),
            'event_type' => $this->eventType,
            'entity_type' => $this->entityType,
            'entity_id' => $this->entityId,
            'occurred_at' => $this->occurredAt ?? now(),
            'actor_id' => $this->actorId,
            'correlation_id' => $this->correlationId ?? (string) Str::uuid(),
            'causation_id' => $this->causationId,
            'metadata' => $this->metadata,
        ];
    }
}
