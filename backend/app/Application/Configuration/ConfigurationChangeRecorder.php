<?php

namespace App\Application\Configuration;

use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationPublishRun;
use App\Models\ConfigurationVersion;
use App\Support\Audit\AuditAction;
use App\Support\Audit\AuditEntryData;
use App\Support\Audit\AuditRecorder;
use App\Support\EventLedger\BusinessEventEnvelope;
use App\Support\EventLedger\BusinessEventRecorder;
use App\Support\Observability\RequestContext;

class ConfigurationChangeRecorder
{
    public const EVENT_DRAFT_CREATED = 'ConfigurationDraftCreated';

    public const EVENT_DRAFT_UPDATED = 'ConfigurationDraftUpdated';

    public const EVENT_DRAFT_VALIDATED = 'ConfigurationDraftValidated';

    public const EVENT_PUBLISH_BLOCKED = 'ConfigurationPublishBlocked';

    public const EVENT_PUBLISHED = 'ConfigurationPublished';

    public function __construct(
        private readonly AuditRecorder $auditRecorder,
        private readonly BusinessEventRecorder $businessEventRecorder,
    ) {}

    public function draftCreated(ConfigurationVersion $version): void
    {
        $this->recordVersionFact(
            self::EVENT_DRAFT_CREATED,
            AuditAction::CREATED,
            $version,
            before: null,
            after: $this->versionAuditPayload($version),
        );
    }

    /**
     * @param  array<string, mixed>|null  $before
     */
    public function draftUpdated(ConfigurationVersion $version, ?array $before): void
    {
        $this->recordVersionFact(
            self::EVENT_DRAFT_UPDATED,
            AuditAction::UPDATED,
            $version,
            before: $before,
            after: $this->versionAuditPayload($version),
        );
    }

    public function draftValidated(ConfigurationVersion $version): void
    {
        $this->recordVersionFact(
            self::EVENT_DRAFT_VALIDATED,
            AuditAction::CONFIGURED,
            $version,
            before: null,
            after: [
                'revision' => $version->revision,
                'validation_result' => $version->validation_result,
            ],
        );
    }

    public function publishBlocked(ConfigurationPublishRun $publishRun): void
    {
        $definition = $publishRun->definition()->first();

        $this->record(
            self::EVENT_PUBLISH_BLOCKED,
            'ConfigurationPublishRun',
            $publishRun->id,
            AuditAction::CONFIGURED,
            before: null,
            after: [
                'status' => $publishRun->status,
                'blockers' => $publishRun->blockers,
                'warnings' => $publishRun->warnings,
                'informational_impacts' => $publishRun->informational_impacts,
            ],
            metadata: $this->definitionMetadata($definition) + [
                'version_id' => $publishRun->version_id,
                'publish_run_id' => $publishRun->id,
            ],
        );
    }

    public function published(ConfigurationVersion $version, ConfigurationPublishRun $publishRun): void
    {
        $this->recordVersionFact(
            self::EVENT_PUBLISHED,
            AuditAction::CONFIGURED,
            $version,
            before: null,
            after: [
                'status' => $version->status,
                'published_at' => $version->published_at?->toJSON(),
                'publish_run' => [
                    'id' => $publishRun->id,
                    'status' => $publishRun->status,
                    'result' => $publishRun->result,
                ],
            ],
            metadata: [
                'publish_run_id' => $publishRun->id,
                'runtime_snapshot_id' => $publishRun->result['runtime_snapshot_id'] ?? null,
                'runtime_snapshot_version' => $publishRun->result['runtime_snapshot_version'] ?? null,
            ],
        );
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>  $metadata
     */
    private function recordVersionFact(
        string $eventType,
        string $auditAction,
        ConfigurationVersion $version,
        ?array $before,
        ?array $after,
        array $metadata = [],
    ): void {
        $definition = $version->definition()->firstOrFail();

        $this->record(
            $eventType,
            'ConfigurationVersion',
            $version->id,
            $auditAction,
            $before,
            $after,
            $metadata + $this->definitionMetadata($definition) + [
                'version' => $version->version,
                'revision' => $version->revision,
                'status' => $version->status,
            ],
        );
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     * @param  array<string, mixed>  $metadata
     */
    private function record(
        string $eventType,
        string $entityType,
        string $entityId,
        string $auditAction,
        ?array $before,
        ?array $after,
        array $metadata,
    ): void {
        $actorId = auth()->id();
        $correlationId = RequestContext::correlationId(request());

        $this->auditRecorder->record(new AuditEntryData(
            action: $auditAction,
            entityType: $entityType,
            entityId: $entityId,
            before: $before,
            after: $after,
            metadata: $metadata + ['business_event_type' => $eventType],
            actorId: is_string($actorId) ? $actorId : null,
            correlationId: $correlationId,
        ));

        $this->businessEventRecorder->record(new BusinessEventEnvelope(
            eventType: $eventType,
            entityType: $entityType,
            entityId: $entityId,
            metadata: $metadata,
            actorId: is_string($actorId) ? $actorId : null,
            correlationId: $correlationId,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    private function versionAuditPayload(ConfigurationVersion $version): array
    {
        return [
            'id' => $version->id,
            'definition_id' => $version->definition_id,
            'version' => $version->version,
            'revision' => $version->revision,
            'status' => $version->status,
            'payload' => $version->payload,
            'validation_result' => $version->validation_result,
            'change_summary' => $version->change_summary,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function definitionMetadata(?ConfigurationDefinition $definition): array
    {
        if (! $definition instanceof ConfigurationDefinition) {
            return [];
        }

        return [
            'definition_id' => $definition->id,
            'definition_key' => $definition->key,
            'config_type' => $definition->config_type,
        ];
    }
}
