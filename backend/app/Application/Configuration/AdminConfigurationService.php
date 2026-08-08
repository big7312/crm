<?php

namespace App\Application\Configuration;

use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationLayout;
use App\Models\ConfigurationListView;
use App\Models\ConfigurationPublishRun;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;
use App\Models\CustomFieldOption;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldTypeRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminConfigurationService
{
    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        return [
            'data' => [
                'modules' => ConfigurableModule::query()->count(),
                'custom_fields' => CustomFieldDefinition::query()->count(),
                'draft_versions' => ConfigurationVersion::query()
                    ->where('status', ConfigurationVersion::STATUS_DRAFT)
                    ->count(),
                'published_versions' => ConfigurationVersion::query()
                    ->where('status', ConfigurationVersion::STATUS_PUBLISHED)
                    ->count(),
                'publish_runs' => ConfigurationPublishRun::query()->count(),
                'layouts' => ConfigurationLayout::query()->count(),
                'list_views' => ConfigurationListView::query()->count(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function modules(): array
    {
        return [
            'data' => ConfigurableModule::query()
                ->orderBy('key')
                ->get()
                ->map(fn (ConfigurableModule $module): array => [
                    'id' => $module->id,
                    'key' => $module->key,
                    'singular_label' => $module->singular_label,
                    'plural_label' => $module->plural_label,
                    'status' => $module->status,
                    'is_core' => $module->is_core,
                    'is_system_defined' => $module->is_system_defined,
                    'is_operational' => $module->is_operational,
                    'supports_custom_fields' => $module->supports_custom_fields,
                    'supports_layouts' => $module->supports_layouts,
                    'supports_list_views' => $module->supports_list_views,
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function fields(?string $moduleKey = null): array
    {
        $query = CustomFieldDefinition::query()
            ->with(['configurableModule', 'configurationDefinition'])
            ->orderBy('api_name');

        if ($moduleKey !== null) {
            $query->whereHas('configurableModule', fn ($builder) => $builder->where('key', $moduleKey));
        }

        return [
            'data' => $query->get()
                ->map(fn (CustomFieldDefinition $field): array => [
                    'id' => $field->id,
                    'module_key' => $field->configurableModule?->key,
                    'configuration_definition_id' => $field->configuration_definition_id,
                    'configuration_key' => $field->configurationDefinition?->key,
                    'api_name' => $field->api_name,
                    'label' => $field->label,
                    'field_type' => $field->field_type,
                    'status' => $field->status,
                    'is_system_defined' => $field->is_system_defined,
                    'is_required' => $field->is_required,
                    'searchable' => $field->searchable,
                    'filterable' => $field->filterable,
                    'sortable' => $field->sortable,
                    'sensitivity_classification' => $field->sensitivity_classification,
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function layouts(?string $moduleKey = null): array
    {
        $query = ConfigurationLayout::query()
            ->with(['configurableModule', 'sections.fields.customFieldDefinition'])
            ->orderBy('key');

        if ($moduleKey !== null) {
            $query->whereHas('configurableModule', fn ($builder) => $builder->where('key', $moduleKey));
        }

        return [
            'data' => $query->get()
                ->map(fn (ConfigurationLayout $layout): array => [
                    'id' => $layout->id,
                    'module_key' => $layout->configurableModule?->key,
                    'configuration_definition_id' => $layout->configuration_definition_id,
                    'key' => $layout->key,
                    'label' => $layout->label,
                    'status' => $layout->status,
                    'is_system_defined' => $layout->is_system_defined,
                    'is_default' => $layout->is_default,
                    'sections' => $layout->sections
                        ->sortBy('display_order')
                        ->map(fn ($section): array => [
                            'key' => $section->key,
                            'label' => $section->label,
                            'display_order' => $section->display_order,
                            'column_count' => $section->column_count,
                            'fields' => $section->fields
                                ->sortBy('display_order')
                                ->map(fn ($placement): array => [
                                    'field_api_name' => $placement->customFieldDefinition?->api_name,
                                    'display_order' => $placement->display_order,
                                    'is_readonly' => $placement->is_readonly,
                                    'is_hidden' => $placement->is_hidden,
                                ])
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function listViews(?string $moduleKey = null): array
    {
        $query = ConfigurationListView::query()
            ->with(['configurableModule', 'columns.customFieldDefinition'])
            ->orderBy('key');

        if ($moduleKey !== null) {
            $query->whereHas('configurableModule', fn ($builder) => $builder->where('key', $moduleKey));
        }

        return [
            'data' => $query->get()
                ->map(fn (ConfigurationListView $view): array => [
                    'id' => $view->id,
                    'module_key' => $view->configurableModule?->key,
                    'configuration_definition_id' => $view->configuration_definition_id,
                    'key' => $view->key,
                    'label' => $view->label,
                    'status' => $view->status,
                    'visibility_scope' => $view->visibility_scope,
                    'is_system_defined' => $view->is_system_defined,
                    'is_default' => $view->is_default,
                    'filter_expression' => $view->filter_expression,
                    'sorts' => $view->sorts,
                    'columns' => $view->columns
                        ->sortBy('display_order')
                        ->map(fn ($column): array => [
                            'field_api_name' => $column->customFieldDefinition?->api_name,
                            'display_order' => $column->display_order,
                            'is_sortable' => $column->is_sortable,
                            'width' => $column->width,
                        ])
                        ->values()
                        ->all(),
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function fieldTypes(): array
    {
        return [
            'data' => collect(CustomFieldTypeRegistry::definitions())
                ->map(fn ($definition): array => [
                    'type' => $definition->type,
                    'label' => $definition->label,
                    'supports_options' => $definition->supportsOptions,
                    'supports_default_value' => $definition->supportsDefaultValue,
                    'searchable_by_default' => $definition->searchableByDefault,
                    'filterable_by_default' => $definition->filterableByDefault,
                    'sortable_by_default' => $definition->sortableByDefault,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function publishRuns(): array
    {
        return [
            'data' => ConfigurationPublishRun::query()
                ->with(['definition', 'version'])
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn (ConfigurationPublishRun $run): array => $this->publishRunPayload($run))
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function versionPayload(ConfigurationVersion $version): array
    {
        $definition = $version->definition()->firstOrFail();

        return [
            'data' => [
                'id' => $version->id,
                'definition_id' => $version->definition_id,
                'definition_key' => $definition->key,
                'config_type' => $definition->config_type,
                'version' => $version->version,
                'revision' => $version->revision,
                'status' => $version->status,
                'payload' => $version->payload,
                'validation_result' => $version->validation_result,
                'change_summary' => $version->change_summary,
                'published_at' => $version->published_at?->toJSON(),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function createCustomFieldDraft(array $input, ConfigurationLifecycleService $lifecycleService): array
    {
        $module = ConfigurableModule::query()
            ->whereKey($input['module_id'])
            ->where('supports_custom_fields', true)
            ->firstOrFail();

        $apiName = $input['api_name'];
        $key = $module->key.'.'.$apiName;

        if (ConfigurationDefinition::query()->where('config_type', ConfigurationType::CUSTOM_FIELD)->where('key', $key)->exists()
            || CustomFieldDefinition::query()->where('configurable_module_id', $module->id)->where('api_name', $apiName)->exists()) {
            throw ValidationException::withMessages([
                'api_name' => ['A custom field with this API name already exists for the selected module.'],
            ]);
        }

        return DB::transaction(function () use ($input, $lifecycleService, $module, $apiName, $key): array {
            $typeDefinition = CustomFieldTypeRegistry::get($input['field_type']);
            $options = $this->normalizeOptions($input['options'] ?? []);

            if ($options !== [] && ! $typeDefinition->supportsOptions) {
                throw ValidationException::withMessages([
                    'options' => ['Options are available only for picklist and multi-select fields.'],
                ]);
            }

            $definition = ConfigurationDefinition::create([
                'config_type' => ConfigurationType::CUSTOM_FIELD,
                'key' => $key,
                'label' => $input['label'],
                'description' => $input['description'] ?? null,
            ]);

            $field = CustomFieldDefinition::create([
                'configurable_module_id' => $module->id,
                'configuration_definition_id' => $definition->id,
                'api_name' => $apiName,
                'label' => $input['label'],
                'description' => $input['description'] ?? null,
                'field_type' => $input['field_type'],
                'status' => CustomFieldDefinition::STATUS_DRAFT,
                'is_required' => (bool) ($input['is_required'] ?? false),
                'searchable' => (bool) ($input['searchable'] ?? $typeDefinition->searchableByDefault),
                'filterable' => (bool) ($input['filterable'] ?? $typeDefinition->filterableByDefault),
                'sortable' => (bool) ($input['sortable'] ?? $typeDefinition->sortableByDefault),
                'unique_value' => (bool) ($input['unique_value'] ?? false),
                'sensitivity_classification' => $input['sensitivity_classification'] ?? 'standard',
                'default_value' => $input['default_value'] ?? null,
            ]);

            foreach ($options as $index => $option) {
                CustomFieldOption::create([
                    'custom_field_definition_id' => $field->id,
                    'value' => $option['value'],
                    'label' => $option['label'],
                    'color' => $option['color'] ?? null,
                    'display_order' => ($index + 1) * 10,
                ]);
            }

            $payload = [
                'operation' => 'field_create',
                'module_key' => $module->key,
                'field_id' => $field->id,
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
                'options' => $options,
            ];

            $draft = $lifecycleService->createDraft(
                $definition,
                $payload,
                $input['change_summary'] ?? 'Create custom field '.$field->label.'.',
            );

            return [
                'data' => [
                    'field' => $this->customFieldPayload($field),
                    'draft' => $this->versionPayload($draft)['data'],
                ],
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function validationPayload(ConfigurationVersion $version): array
    {
        return [
            'data' => [
                'version' => $this->versionPayload($version->refresh())['data'],
                'validation_result' => $version->validation_result,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function impactPayload(ConfigurationVersion $version, array $impact): array
    {
        return [
            'data' => [
                'version_id' => $version->id,
                'impact' => $impact,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function publishRunPayload(ConfigurationPublishRun $run): array
    {
        return [
            'id' => $run->id,
            'definition_id' => $run->definition_id,
            'definition_key' => $run->definition?->key,
            'version_id' => $run->version_id,
            'status' => $run->status,
            'result' => $run->result,
            'blockers' => $run->blockers ?? [],
            'warnings' => $run->warnings ?? [],
            'informational_impacts' => $run->informational_impacts ?? [],
            'started_at' => $run->started_at?->toJSON(),
            'completed_at' => $run->completed_at?->toJSON(),
        ];
    }

    /**
     * @param  mixed  $options
     * @return list<array{value: string, label: string, color?: string|null}>
     */
    private function normalizeOptions(mixed $options): array
    {
        if (! is_array($options)) {
            return [];
        }

        return collect($options)
            ->map(fn (array $option): array => [
                'value' => $option['value'],
                'label' => $option['label'],
                'color' => $option['color'] ?? null,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function customFieldPayload(CustomFieldDefinition $field): array
    {
        return [
            'id' => $field->id,
            'module_key' => $field->configurableModule?->key,
            'configuration_definition_id' => $field->configuration_definition_id,
            'configuration_key' => $field->configurationDefinition?->key,
            'api_name' => $field->api_name,
            'label' => $field->label,
            'field_type' => $field->field_type,
            'status' => $field->status,
            'is_system_defined' => $field->is_system_defined,
            'is_required' => $field->is_required,
            'searchable' => $field->searchable,
            'filterable' => $field->filterable,
            'sortable' => $field->sortable,
            'sensitivity_classification' => $field->sensitivity_classification,
        ];
    }
}
