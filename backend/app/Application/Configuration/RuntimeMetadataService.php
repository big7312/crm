<?php

namespace App\Application\Configuration;

use App\Models\ConfigurableModule;
use App\Models\ConfigurationLayout;
use App\Models\ConfigurationListView;
use App\Models\ConfigurationRuntimeSnapshot;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;
use App\Support\Configuration\ConfigurationType;
use App\Support\Tenant\TenantContext;
use Illuminate\Support\Facades\Cache;

class RuntimeMetadataService
{
    public const SNAPSHOT_CONFIG_TYPE = 'runtime_metadata';

    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    public function generateForPublishedVersion(ConfigurationVersion $version): ?ConfigurationRuntimeSnapshot
    {
        if ($version->status !== ConfigurationVersion::STATUS_PUBLISHED) {
            return null;
        }

        $moduleKey = $this->moduleKeyForVersion($version);

        if ($moduleKey === null) {
            return null;
        }

        ConfigurableModule::query()->where('key', $moduleKey)->firstOrFail();

        $snapshotVersion = ((int) ConfigurationRuntimeSnapshot::query()
            ->where('module_key', $moduleKey)
            ->where('config_type', self::SNAPSHOT_CONFIG_TYPE)
            ->max('snapshot_version')) + 1;

        $cacheKey = $this->cacheKey($moduleKey, $snapshotVersion);
        $payload = $this->resolvedPayloadForModule($moduleKey, $snapshotVersion, $cacheKey);

        Cache::forget($cacheKey);

        return ConfigurationRuntimeSnapshot::create([
            'definition_id' => $version->definition_id,
            'source_version_id' => $version->id,
            'config_type' => self::SNAPSHOT_CONFIG_TYPE,
            'module_key' => $moduleKey,
            'snapshot_version' => $snapshotVersion,
            'cache_key' => $cacheKey,
            'payload' => $payload,
            'generated_at' => now(),
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function metadataForModule(string $moduleKey): ?array
    {
        $snapshot = ConfigurationRuntimeSnapshot::query()
            ->where('module_key', $moduleKey)
            ->where('config_type', self::SNAPSHOT_CONFIG_TYPE)
            ->orderByDesc('snapshot_version')
            ->first();

        if (! $snapshot instanceof ConfigurationRuntimeSnapshot) {
            return null;
        }

        return Cache::remember($snapshot->cache_key, now()->addMinutes(10), fn (): array => [
            'snapshot' => [
                'id' => $snapshot->id,
                'version' => $snapshot->snapshot_version,
                'cache_key' => $snapshot->cache_key,
                'generated_at' => $snapshot->generated_at?->toJSON(),
                'source_version_id' => $snapshot->source_version_id,
            ],
            'metadata' => $snapshot->payload,
        ]);
    }

    private function moduleKeyForVersion(ConfigurationVersion $version): ?string
    {
        $payload = $version->payload ?? [];

        if (is_string($payload['module_key'] ?? null)) {
            return $payload['module_key'];
        }

        $definition = $version->definition()->firstOrFail();

        if (str_contains($definition->key, '.')) {
            return str($definition->key)->before('.')->toString();
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function resolvedPayloadForModule(string $moduleKey, int $snapshotVersion, string $cacheKey): array
    {
        $module = ConfigurableModule::query()->where('key', $moduleKey)->firstOrFail();
        $publishedVersions = ConfigurationVersion::query()
            ->where('status', ConfigurationVersion::STATUS_PUBLISHED)
            ->with('definition')
            ->get()
            ->filter(fn (ConfigurationVersion $version): bool => $this->moduleKeyForVersion($version) === $moduleKey)
            ->values();

        return [
            'module' => [
                'key' => $module->key,
                'singular_label' => $module->singular_label,
                'plural_label' => $module->plural_label,
                'is_core' => $module->is_core,
                'is_operational' => $module->is_operational,
            ],
            'snapshot_version' => $snapshotVersion,
            'cache_key' => $cacheKey,
            'configuration_versions' => $publishedVersions
                ->map(fn (ConfigurationVersion $version): array => $this->versionPayload($version))
                ->all(),
            'custom_fields' => $publishedVersions
                ->filter(fn (ConfigurationVersion $version): bool => $version->definition?->config_type === ConfigurationType::CUSTOM_FIELD)
                ->map(fn (ConfigurationVersion $version): ?array => $this->customFieldPayload($version))
                ->filter()
                ->values()
                ->all(),
            'layouts' => $publishedVersions
                ->filter(fn (ConfigurationVersion $version): bool => $version->definition?->config_type === ConfigurationType::LAYOUT)
                ->map(fn (ConfigurationVersion $version): ?array => $this->layoutPayload($version))
                ->filter()
                ->values()
                ->all(),
            'list_views' => $publishedVersions
                ->filter(fn (ConfigurationVersion $version): bool => $version->definition?->config_type === ConfigurationType::LIST_VIEW)
                ->map(fn (ConfigurationVersion $version): ?array => $this->listViewPayload($version))
                ->filter()
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function versionPayload(ConfigurationVersion $version): array
    {
        return [
            'definition_id' => $version->definition_id,
            'definition_key' => $version->definition?->key,
            'config_type' => $version->definition?->config_type,
            'version_id' => $version->id,
            'version' => $version->version,
            'revision' => $version->revision,
            'published_at' => $version->published_at?->toJSON(),
            'payload' => $version->payload,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function customFieldPayload(ConfigurationVersion $version): ?array
    {
        $field = CustomFieldDefinition::query()
            ->where('configuration_definition_id', $version->definition_id)
            ->first();

        if (! $field instanceof CustomFieldDefinition) {
            return null;
        }

        return [
            'id' => $field->id,
            'api_name' => $field->api_name,
            'label' => $field->label,
            'description' => $field->description,
            'field_type' => $field->field_type,
            'is_required' => $field->is_required,
            'searchable' => $field->searchable,
            'filterable' => $field->filterable,
            'sortable' => $field->sortable,
            'unique_value' => $field->unique_value,
            'sensitivity_classification' => $field->sensitivity_classification,
            'default_value' => $field->default_value,
            'validation_rules' => $field->validation_rules,
            'ui_options' => $field->ui_options,
            'display_order' => $field->display_order,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function layoutPayload(ConfigurationVersion $version): ?array
    {
        $layout = ConfigurationLayout::query()
            ->with(['sections.fields.customFieldDefinition'])
            ->where('configuration_definition_id', $version->definition_id)
            ->first();

        if (! $layout instanceof ConfigurationLayout) {
            return null;
        }

        return [
            'id' => $layout->id,
            'key' => $layout->key,
            'label' => $layout->label,
            'description' => $layout->description,
            'status' => $layout->status,
            'is_default' => $layout->is_default,
            'applies_to_roles' => $layout->applies_to_roles,
            'ui_options' => $layout->ui_options,
            'sections' => $layout->sections
                ->sortBy('display_order')
                ->map(fn ($section): array => [
                    'id' => $section->id,
                    'key' => $section->key,
                    'label' => $section->label,
                    'description' => $section->description,
                    'display_order' => $section->display_order,
                    'column_count' => $section->column_count,
                    'visibility_rule' => $section->visibility_rule,
                    'fields' => $section->fields
                        ->sortBy('display_order')
                        ->map(fn ($placement): array => [
                            'id' => $placement->id,
                            'field_api_name' => $placement->customFieldDefinition?->api_name,
                            'display_order' => $placement->display_order,
                            'is_readonly' => $placement->is_readonly,
                            'is_hidden' => $placement->is_hidden,
                            'presentation_width' => $placement->presentation_width,
                            'help_text' => $placement->help_text,
                            'ui_options' => $placement->ui_options,
                        ])
                        ->values()
                        ->all(),
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function listViewPayload(ConfigurationVersion $version): ?array
    {
        $view = ConfigurationListView::query()
            ->with(['columns.customFieldDefinition'])
            ->where('configuration_definition_id', $version->definition_id)
            ->first();

        if (! $view instanceof ConfigurationListView) {
            return null;
        }

        return [
            'id' => $view->id,
            'key' => $view->key,
            'label' => $view->label,
            'description' => $view->description,
            'status' => $view->status,
            'visibility_scope' => $view->visibility_scope,
            'is_default' => $view->is_default,
            'filter_expression' => $view->filter_expression,
            'sorts' => $view->sorts,
            'ui_options' => $view->ui_options,
            'columns' => $view->columns
                ->sortBy('display_order')
                ->map(fn ($column): array => [
                    'id' => $column->id,
                    'field_api_name' => $column->customFieldDefinition?->api_name,
                    'display_order' => $column->display_order,
                    'is_sortable' => $column->is_sortable,
                    'width' => $column->width,
                    'ui_options' => $column->ui_options,
                ])
                ->values()
                ->all(),
        ];
    }

    private function cacheKey(string $moduleKey, int $snapshotVersion): string
    {
        return 'configuration:runtime:tenant:'.$this->tenantContext->tenantId().':module:'.$moduleKey.':snapshot:'.$snapshotVersion;
    }
}
