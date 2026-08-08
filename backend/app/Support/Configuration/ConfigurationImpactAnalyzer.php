<?php

namespace App\Support\Configuration;

use App\Models\ConfigurationDependency;
use App\Models\CustomFieldDefinition;

class ConfigurationImpactAnalyzer
{
    public function analyzeFieldArchive(CustomFieldDefinition $field): ImpactAnalysisResult
    {
        $dependencies = $this->dependenciesForField($field);

        $blockers = [];
        $warnings = [];
        $informational = [];

        foreach ($dependencies as $dependency) {
            $impact = $this->dependencyPayload(
                $dependency,
                'field_archive_dependency',
                'This field is referenced by configuration metadata.',
            );

            match ($dependency->impact_level) {
                ConfigurationImpactLevel::BLOCKER => $blockers[] = $impact,
                ConfigurationImpactLevel::WARNING => $warnings[] = $impact,
                default => $informational[] = $impact,
            };
        }

        if ($dependencies->isEmpty()) {
            $informational[] = [
                'code' => 'field_has_no_metadata_dependencies',
                'message' => 'No configuration metadata dependencies reference this field.',
                'field_api_name' => $field->api_name,
            ];
        }

        return new ImpactAnalysisResult($blockers, $warnings, $informational);
    }

    public function analyzeFieldTypeChange(CustomFieldDefinition $field, string $toType): ImpactAnalysisResult
    {
        $typePlan = FieldTypeCompatibilityMatrix::plan($field->field_type, $toType);
        $dependencyImpact = $this->analyzeFieldArchive($field);

        $blockers = $dependencyImpact->blockers;
        $warnings = $dependencyImpact->warnings;
        $informational = $dependencyImpact->informationalImpacts;

        $planPayload = [
            'code' => 'field_type_change_plan',
            'message' => 'Field type change requires compatibility planning.',
            'field_api_name' => $field->api_name,
            'migration_plan' => $typePlan->toArray(),
        ];

        if (! $typePlan->canApplyDirectly || $typePlan->blockers !== []) {
            $blockers[] = $planPayload;
        } elseif ($typePlan->warnings !== []) {
            $warnings[] = $planPayload;
        } else {
            $informational[] = $planPayload;
        }

        return new ImpactAnalysisResult($blockers, $warnings, $informational);
    }

    private function dependenciesForField(CustomFieldDefinition $field)
    {
        return ConfigurationDependency::query()
            ->where(function ($query) use ($field): void {
                $query->where('target_definition_id', $field->configuration_definition_id)
                    ->orWhere('metadata->field_id', $field->id);
            })
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function dependencyPayload(ConfigurationDependency $dependency, string $code, string $message): array
    {
        return [
            'code' => $code,
            'message' => $message,
            'dependency_id' => $dependency->id,
            'source_definition_id' => $dependency->source_definition_id,
            'source_type' => $dependency->source_type,
            'target_type' => $dependency->target_type,
            'dependency_type' => $dependency->dependency_type,
            'impact_level' => $dependency->impact_level,
            'metadata' => $dependency->metadata ?? [],
        ];
    }
}
