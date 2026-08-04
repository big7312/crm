<?php

namespace App\Support\Audit;

use App\Models\AuditLogEntry;

class DatabaseAuditRecorder implements AuditRecorder
{
    public function __construct(
        private readonly SensitiveDataRedactor $redactor,
    ) {}

    public function record(AuditEntryData $entry): AuditLogEntry
    {
        return AuditLogEntry::query()->create([
            'actor_id' => $entry->actorId,
            'action' => $entry->action,
            'entity_type' => $entry->entityType,
            'entity_id' => $entry->entityId,
            'before' => $this->redactor->redact($entry->before),
            'after' => $this->redactor->redact($entry->after),
            'metadata' => $this->redactor->redact($entry->metadata) ?? [],
            'correlation_id' => $entry->correlationId,
            'occurred_at' => $entry->occurredAt ?? now(),
        ]);
    }
}
