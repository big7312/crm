<?php

namespace App\Support\Configuration;

use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;

class PresentationMetadataDependencyExtractor
{
    /**
     * @param  list<string>  $fieldKeys
     */
    public function syncFieldReferences(
        ConfigurationDefinition $sourceDefinition,
        ?ConfigurationVersion $sourceVersion,
        string $sourceType,
        string $moduleKey,
        array $fieldKeys,
        string $impactLevel = ConfigurationImpactLevel::WARNING,
    ): void {
        $fieldKeys = array_values(array_unique(array_filter($fieldKeys)));

        ConfigurationDependency::query()
            ->where('source_definition_id', $sourceDefinition->id)
            ->where('source_type', $sourceType)
            ->where('dependency_type', ConfigurationDependencyType::REFERENCES_FIELD)
            ->where('metadata->module_key', $moduleKey)
            ->delete();

        foreach ($fieldKeys as $fieldKey) {
            $field = CustomFieldDefinition::query()
                ->whereHas('configurableModule', fn ($query) => $query->where('key', $moduleKey))
                ->where('api_name', $fieldKey)
                ->firstOrFail();

            ConfigurationDependency::create([
                'source_definition_id' => $sourceDefinition->id,
                'source_version_id' => $sourceVersion?->id,
                'target_definition_id' => $field->configuration_definition_id,
                'source_type' => $sourceType,
                'target_type' => ConfigurationType::CUSTOM_FIELD,
                'dependency_type' => ConfigurationDependencyType::REFERENCES_FIELD,
                'impact_level' => $impactLevel,
                'metadata' => [
                    'module_key' => $moduleKey,
                    'field_id' => $field->id,
                    'field_api_name' => $field->api_name,
                    'field_label' => $field->label,
                ],
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    public function layoutFieldKeys(array $payload): array
    {
        $keys = [];

        foreach (($payload['sections'] ?? []) as $section) {
            if (! is_array($section)) {
                continue;
            }

            foreach (($section['fields'] ?? []) as $field) {
                if (is_string($field)) {
                    $keys[] = $field;
                } elseif (is_array($field) && is_string($field['field'] ?? null)) {
                    $keys[] = $field['field'];
                }
            }
        }

        foreach (($payload['field_keys'] ?? []) as $fieldKey) {
            if (is_string($fieldKey)) {
                $keys[] = $fieldKey;
            }
        }

        return array_values(array_unique($keys));
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    public function listViewColumnKeys(array $payload): array
    {
        $keys = [];

        foreach (($payload['columns'] ?? []) as $column) {
            if (is_string($column)) {
                $keys[] = $column;
            } elseif (is_array($column) && is_string($column['field'] ?? null)) {
                $keys[] = $column['field'];
            }
        }

        return array_values(array_unique($keys));
    }
}
