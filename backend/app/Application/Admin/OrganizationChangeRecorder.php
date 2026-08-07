<?php

namespace App\Application\Admin;

use App\Models\User;
use App\Support\Audit\AuditAction;
use App\Support\Audit\AuditEntryData;
use App\Support\Audit\AuditRecorder;
use App\Support\EventLedger\BusinessEventEnvelope;
use App\Support\EventLedger\BusinessEventRecorder;
use App\Support\Observability\RequestContext;

class OrganizationChangeRecorder
{
    public function __construct(
        private readonly AuditRecorder $auditRecorder,
        private readonly BusinessEventRecorder $businessEventRecorder,
    ) {}

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        string $eventType,
        string $entityType,
        string $entityId,
        string $auditAction,
        ?array $before = null,
        ?array $after = null,
        array $metadata = [],
        ?User $actor = null,
    ): void {
        $correlationId = RequestContext::correlationId(request());
        $actorId = $actor?->id;

        $this->auditRecorder->record(new AuditEntryData(
            action: $auditAction,
            entityType: $entityType,
            entityId: $entityId,
            before: $before,
            after: $after,
            metadata: $metadata + ['business_event_type' => $eventType],
            actorId: $actorId,
            correlationId: $correlationId,
        ));

        $this->businessEventRecorder->record(new BusinessEventEnvelope(
            eventType: $eventType,
            entityType: $entityType,
            entityId: $entityId,
            metadata: $metadata,
            actorId: $actorId,
            correlationId: $correlationId,
        ));
    }

    /**
     * @param  array<string, mixed>  $after
     * @param  array<string, mixed>  $metadata
     */
    public function created(
        string $eventType,
        string $entityType,
        string $entityId,
        array $after,
        array $metadata = [],
        ?User $actor = null,
    ): void {
        $this->record($eventType, $entityType, $entityId, AuditAction::CREATED, null, $after, $metadata, $actor);
    }

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @param  array<string, mixed>  $metadata
     */
    public function updated(
        string $eventType,
        string $entityType,
        string $entityId,
        array $before,
        array $after,
        array $metadata = [],
        ?User $actor = null,
    ): void {
        $this->record($eventType, $entityType, $entityId, AuditAction::UPDATED, $before, $after, $metadata, $actor);
    }

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @param  array<string, mixed>  $metadata
     */
    public function archived(
        string $eventType,
        string $entityType,
        string $entityId,
        array $before,
        array $after,
        array $metadata = [],
        ?User $actor = null,
    ): void {
        $this->record($eventType, $entityType, $entityId, AuditAction::ARCHIVED, $before, $after, $metadata, $actor);
    }
}
