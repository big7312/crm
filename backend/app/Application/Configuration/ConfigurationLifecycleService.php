<?php

namespace App\Application\Configuration;

use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationPublishRun;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;
use App\Support\Configuration\ConfigurationImpactAnalyzer;
use App\Support\Configuration\ConfigurationLifecycleException;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\ConfigurationTypeRegistry;
use App\Support\Configuration\ConfigurationValidationResult;
use App\Support\Configuration\ExpressionDependencyExtractor;
use App\Support\Configuration\ExpressionValidator;
use App\Support\Configuration\ImpactAnalysisResult;
use Illuminate\Support\Facades\DB;

class ConfigurationLifecycleService
{
    public function __construct(
        private readonly ConfigurationImpactAnalyzer $impactAnalyzer,
        private readonly ExpressionDependencyExtractor $dependencyExtractor,
        private readonly ExpressionValidator $expressionValidator,
        private readonly \App\Support\Configuration\PresentationMetadataDependencyExtractor $presentationDependencyExtractor,
        private readonly RuntimeMetadataService $runtimeMetadataService,
        private readonly ConfigurationChangeRecorder $changeRecorder,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createDraft(ConfigurationDefinition $definition, array $payload, ?string $changeSummary = null): ConfigurationVersion
    {
        ConfigurationTypeRegistry::get($definition->config_type);

        $nextVersion = ((int) $definition->versions()->max('version')) + 1;

        $draft = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => $nextVersion,
            'revision' => 1,
            'status' => ConfigurationVersion::STATUS_DRAFT,
            'payload' => $payload,
            'change_summary' => $changeSummary,
        ]);

        $this->changeRecorder->draftCreated($draft);

        return $draft;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateDraft(ConfigurationVersion $version, array $payload, int $expectedRevision): ConfigurationVersion
    {
        $this->ensureDraft($version);

        if ($version->revision !== $expectedRevision) {
            throw ConfigurationLifecycleException::staleDraft($expectedRevision, $version->revision);
        }

        $before = [
            'revision' => $version->revision,
            'payload' => $version->payload,
            'validation_result' => $version->validation_result,
        ];

        $version->forceFill([
            'payload' => $payload,
            'revision' => $version->revision + 1,
            'validation_result' => null,
        ])->save();

        $updated = $version->refresh();
        $this->changeRecorder->draftUpdated($updated, $before);

        return $updated;
    }

    public function validate(ConfigurationVersion $version): ConfigurationValidationResult
    {
        $this->ensureDraft($version);

        $definition = $version->definition()->firstOrFail();
        ConfigurationTypeRegistry::get($definition->config_type);

        $blockers = [];
        $warnings = [];
        $informational = [];
        $payload = $version->payload ?? [];

        if ($payload === []) {
            $blockers[] = [
                'code' => 'empty_payload',
                'message' => 'Configuration draft payload cannot be empty.',
            ];
        }

        if (in_array($definition->config_type, [ConfigurationType::VALIDATION_RULE, ConfigurationType::LIST_VIEW], true)) {
            $this->validateExpressionPayload($payload, $blockers, $warnings, $informational);
        }

        $result = new ConfigurationValidationResult($blockers === [], $blockers, $warnings, $informational);

        $version->forceFill([
            'validation_result' => $result->toArray(),
            'revision' => $version->revision + 1,
        ])->save();

        $this->changeRecorder->draftValidated($version->refresh());

        return $result;
    }

    public function analyzeImpact(ConfigurationVersion $version): ImpactAnalysisResult
    {
        $payload = $version->payload ?? [];
        $operation = $payload['operation'] ?? null;
        $fieldId = $payload['field_id'] ?? null;

        if (! is_string($operation) || ! is_string($fieldId)) {
            return new ImpactAnalysisResult([], [], [[
                'code' => 'no_high_impact_operation_detected',
                'message' => 'No high-impact configuration operation was detected for this draft.',
            ]]);
        }

        $field = CustomFieldDefinition::query()->findOrFail($fieldId);

        if ($operation === 'field_archive') {
            return $this->impactAnalyzer->analyzeFieldArchive($field);
        }

        if ($operation === 'field_type_change' && is_string($payload['to_type'] ?? null)) {
            return $this->impactAnalyzer->analyzeFieldTypeChange($field, $payload['to_type']);
        }

        return new ImpactAnalysisResult([[
            'code' => 'unsupported_impact_operation',
            'message' => "Unsupported impact operation [{$operation}].",
        ]], [], []);
    }

    public function publish(ConfigurationVersion $version, int $expectedRevision): ConfigurationPublishRun
    {
        $this->ensureDraft($version);

        if ($version->revision !== $expectedRevision) {
            throw ConfigurationLifecycleException::staleDraft($expectedRevision, $version->revision);
        }

        return DB::transaction(function () use ($version): ConfigurationPublishRun {
            $version->refresh();
            $definition = $version->definition()->firstOrFail();

            $publishRun = ConfigurationPublishRun::create([
                'definition_id' => $definition->id,
                'version_id' => $version->id,
                'status' => ConfigurationPublishRun::STATUS_PENDING,
                'started_at' => now(),
            ]);

            $validation = $this->validate($version->refresh());
            if (! $validation->valid) {
                return $this->blockRun($publishRun, $validation->blockers, $validation->warnings, $validation->informational);
            }

            $impact = $this->analyzeImpact($version->refresh());
            if ($impact->isBlocked()) {
                return $this->blockRun($publishRun, $impact->blockers, $impact->warnings, $impact->informationalImpacts);
            }

            $this->deprecatePreviousPublishedVersions($definition, $version);

            $version->forceFill([
                'status' => ConfigurationVersion::STATUS_PUBLISHED,
                'published_at' => now(),
            ])->save();

            $this->syncDependenciesAfterPublish($definition, $version->refresh());
            $snapshot = $this->runtimeMetadataService->generateForPublishedVersion($version->refresh());

            $publishRun->forceFill([
                'status' => ConfigurationPublishRun::STATUS_SUCCEEDED,
                'result' => [
                    'published' => true,
                    'definition_id' => $definition->id,
                    'version_id' => $version->id,
                    'runtime_snapshot_id' => $snapshot?->id,
                    'runtime_snapshot_version' => $snapshot?->snapshot_version,
                ],
                'warnings' => $impact->warnings,
                'informational_impacts' => $impact->informationalImpacts,
                'completed_at' => now(),
            ])->save();

            $publishRun = $publishRun->refresh();
            $this->changeRecorder->published($version->refresh(), $publishRun);

            return $publishRun;
        });
    }

    private function ensureDraft(ConfigurationVersion $version): void
    {
        if ($version->status !== ConfigurationVersion::STATUS_DRAFT) {
            throw ConfigurationLifecycleException::draftRequired();
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<array<string, mixed>>  $blockers
     * @param  list<array<string, mixed>>  $warnings
     * @param  list<array<string, mixed>>  $informational
     */
    private function validateExpressionPayload(array $payload, array &$blockers, array &$warnings, array &$informational): void
    {
        if (! is_string($payload['module_key'] ?? null) || ! is_array($payload['expression'] ?? null)) {
            $blockers[] = [
                'code' => 'invalid_expression_payload',
                'message' => 'Expression configuration requires module_key and expression payload.',
            ];

            return;
        }

        $expressionResult = $this->expressionValidator->validateForModule($payload['module_key'], $payload['expression']);

        foreach ($expressionResult->errors as $error) {
            $blockers[] = [
                'code' => 'invalid_expression',
                'message' => $error,
            ];
        }

        foreach ($expressionResult->warnings as $warning) {
            $warnings[] = [
                'code' => 'expression_warning',
                'message' => $warning,
            ];
        }

        $informational[] = [
            'code' => 'expression_references',
            'message' => 'Expression references were validated.',
            'referenced_fields' => $expressionResult->referencedFields,
            'condition_count' => $expressionResult->conditionCount,
            'max_depth' => $expressionResult->maxDepth,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $blockers
     * @param  list<array<string, mixed>>  $warnings
     * @param  list<array<string, mixed>>  $informational
     */
    private function blockRun(ConfigurationPublishRun $publishRun, array $blockers, array $warnings, array $informational): ConfigurationPublishRun
    {
        $publishRun->forceFill([
            'status' => ConfigurationPublishRun::STATUS_BLOCKED,
            'blockers' => $blockers,
            'warnings' => $warnings,
            'informational_impacts' => $informational,
            'completed_at' => now(),
        ])->save();

        $publishRun = $publishRun->refresh();
        $this->changeRecorder->publishBlocked($publishRun);

        return $publishRun;
    }

    private function deprecatePreviousPublishedVersions(ConfigurationDefinition $definition, ConfigurationVersion $currentVersion): void
    {
        ConfigurationVersion::withoutEvents(function () use ($definition, $currentVersion): void {
            ConfigurationVersion::query()
                ->where('definition_id', $definition->id)
                ->whereKeyNot($currentVersion->id)
                ->where('status', ConfigurationVersion::STATUS_PUBLISHED)
                ->update([
                    'status' => ConfigurationVersion::STATUS_DEPRECATED,
                    'deprecated_at' => now(),
                    'updated_at' => now(),
                ]);
        });
    }

    private function syncDependenciesAfterPublish(ConfigurationDefinition $definition, ConfigurationVersion $version): void
    {
        $payload = $version->payload ?? [];

        if (! in_array($definition->config_type, [ConfigurationType::VALIDATION_RULE, ConfigurationType::LIST_VIEW], true)) {
            if ($definition->config_type === ConfigurationType::LAYOUT && is_string($payload['module_key'] ?? null)) {
                $this->presentationDependencyExtractor->syncFieldReferences(
                    $definition,
                    $version,
                    ConfigurationType::LAYOUT,
                    $payload['module_key'],
                    $this->presentationDependencyExtractor->layoutFieldKeys($payload),
                );
            }

            return;
        }

        if (! is_string($payload['module_key'] ?? null) || ! is_array($payload['expression'] ?? null)) {
            if ($definition->config_type === ConfigurationType::LIST_VIEW && is_string($payload['module_key'] ?? null)) {
                $this->presentationDependencyExtractor->syncFieldReferences(
                    $definition,
                    $version,
                    ConfigurationType::LIST_VIEW,
                    $payload['module_key'],
                    $this->presentationDependencyExtractor->listViewColumnKeys($payload),
                );
            }

            return;
        }

        if ($definition->config_type === ConfigurationType::LIST_VIEW) {
            $fieldKeys = array_values(array_unique(array_merge(
                $this->presentationDependencyExtractor->listViewColumnKeys($payload),
                $this->dependencyExtractor->extractFieldKeys($payload['expression']),
            )));

            $this->presentationDependencyExtractor->syncFieldReferences(
                $definition,
                $version,
                ConfigurationType::LIST_VIEW,
                $payload['module_key'],
                $fieldKeys,
            );

            return;
        }

        $this->dependencyExtractor->syncFieldDependencies(
            $definition,
            $version,
            $definition->config_type,
            $payload['module_key'],
            $payload['expression'],
        );
    }
}
