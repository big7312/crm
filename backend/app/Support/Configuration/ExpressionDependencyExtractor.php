<?php

namespace App\Support\Configuration;

use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;

class ExpressionDependencyExtractor
{
    /**
     * @param  array<string, mixed>  $expression
     */
    public function syncFieldDependencies(
        ConfigurationDefinition $sourceDefinition,
        ?ConfigurationVersion $sourceVersion,
        string $sourceType,
        string $moduleKey,
        array $expression,
        string $impactLevel = ConfigurationImpactLevel::BLOCKER,
    ): void {
        $fieldKeys = $this->extractFieldKeys($expression);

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
     * @param  array<string, mixed>  $expression
     * @return list<string>
     */
    public function extractFieldKeys(array $expression): array
    {
        $fieldKeys = [];
        $this->walk($expression, $fieldKeys);

        return array_values(array_unique($fieldKeys));
    }

    /**
     * @param  list<string>  $fieldKeys
     */
    private function walk(mixed $node, array &$fieldKeys): void
    {
        if (! is_array($node)) {
            return;
        }

        if (($node['type'] ?? null) === 'condition' && is_string($node['field'] ?? null)) {
            $fieldKeys[] = $node['field'];
        }

        foreach (($node['children'] ?? []) as $child) {
            $this->walk($child, $fieldKeys);
        }
    }
}
