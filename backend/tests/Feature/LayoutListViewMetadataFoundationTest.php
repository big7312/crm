<?php

namespace Tests\Feature;

use App\Application\Configuration\ConfigurationLifecycleService;
use App\Application\Configuration\RuntimeMetadataService;
use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationLayout;
use App\Models\ConfigurationLayoutField;
use App\Models\ConfigurationLayoutSection;
use App\Models\ConfigurationListView;
use App\Models\ConfigurationListViewColumn;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\ExpressionOperator;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use LogicException;
use Tests\TestCase;

class LayoutListViewMetadataFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_and_list_view_metadata_tables_exist(): void
    {
        foreach ([
            'configuration_layouts',
            'configuration_layout_sections',
            'configuration_layout_fields',
            'configuration_list_views',
            'configuration_list_view_columns',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table [{$table}].");
        }
    }

    public function test_layout_references_existing_fields_from_same_module(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('layout-fields');
        app(TenantContext::class)->setTenant($tenant);

        $priority = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $layout = $this->createLayout($module, 'lead_main_layout');
        $section = ConfigurationLayoutSection::create([
            'layout_id' => $layout->id,
            'key' => 'qualification',
            'label' => 'Qualification',
        ]);

        $placement = ConfigurationLayoutField::create([
            'layout_section_id' => $section->id,
            'custom_field_definition_id' => $priority->id,
            'display_order' => 10,
        ]);

        $this->assertSame('priority_score', $placement->customFieldDefinition()->firstOrFail()->api_name);

        $otherModule = ConfigurableModule::create([
            'key' => 'support_case',
            'singular_label' => 'Support Case',
            'plural_label' => 'Support Cases',
            'supports_custom_fields' => true,
            'supports_layouts' => true,
            'supports_list_views' => true,
        ]);
        $otherField = $this->createCustomField($otherModule, 'external_segment', CustomFieldType::TEXT);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Layout field must reference a custom field from the same module target.');

        ConfigurationLayoutField::create([
            'layout_section_id' => $section->id,
            'custom_field_definition_id' => $otherField->id,
        ]);
    }

    public function test_list_view_filters_validate_operator_compatibility(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('list-view-filter');
        app(TenantContext::class)->setTenant($tenant);
        $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        $view = $this->createListView($module, 'high_priority', [
            'filter_expression' => [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::GREATER_THAN,
                'value' => 50,
            ],
        ]);

        $this->assertSame('high_priority', $view->key);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Operator [contains] is not compatible with field [priority_score] of type [integer].');

        $this->createListView($module, 'invalid_priority', [
            'filter_expression' => [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::CONTAINS,
                'value' => '5',
            ],
        ]);
    }

    public function test_dependency_graph_includes_layout_and_list_view_field_references(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('presentation-dependencies');
        app(TenantContext::class)->setTenant($tenant);

        $priority = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $segment = $this->createCustomField($module, 'segment', CustomFieldType::PICKLIST);
        $layout = $this->createLayout($module, 'lead_main_layout');
        $listView = $this->createListView($module, 'high_priority');

        $layoutDraft = app(ConfigurationLifecycleService::class)->createDraft(
            $layout->configurationDefinition()->firstOrFail(),
            [
                'module_key' => ConfigurableModuleCatalog::LEAD,
                'sections' => [
                    [
                        'key' => 'qualification',
                        'fields' => ['priority_score', 'segment'],
                    ],
                ],
            ],
        );
        app(ConfigurationLifecycleService::class)->publish($layoutDraft, 1);

        $viewDraft = app(ConfigurationLifecycleService::class)->createDraft(
            $listView->configurationDefinition()->firstOrFail(),
            [
                'module_key' => ConfigurableModuleCatalog::LEAD,
                'columns' => ['priority_score'],
                'expression' => [
                    'type' => 'condition',
                    'field' => 'segment',
                    'operator' => ExpressionOperator::EQUALS,
                    'value' => 'enterprise',
                ],
            ],
        );
        app(ConfigurationLifecycleService::class)->publish($viewDraft, 1);

        $dependencies = ConfigurationDependency::query()
            ->orderBy('source_type')
            ->orderBy('metadata->field_api_name')
            ->get();

        $this->assertCount(4, $dependencies);
        $this->assertSame($priority->configuration_definition_id, $dependencies->firstWhere('metadata.field_api_name', 'priority_score')?->target_definition_id);
        $this->assertSame($segment->configuration_definition_id, $dependencies->firstWhere('metadata.field_api_name', 'segment')?->target_definition_id);
    }

    public function test_runtime_snapshot_includes_published_layout_and_list_view_metadata(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('presentation-runtime');
        app(TenantContext::class)->setTenant($tenant);

        $priority = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $layout = $this->createLayout($module, 'lead_main_layout');
        $section = ConfigurationLayoutSection::create([
            'layout_id' => $layout->id,
            'key' => 'qualification',
            'label' => 'Qualification',
        ]);
        ConfigurationLayoutField::create([
            'layout_section_id' => $section->id,
            'custom_field_definition_id' => $priority->id,
            'display_order' => 10,
        ]);

        $listView = $this->createListView($module, 'high_priority');
        ConfigurationListViewColumn::create([
            'list_view_id' => $listView->id,
            'custom_field_definition_id' => $priority->id,
            'display_order' => 10,
        ]);

        foreach ([$layout, $listView] as $metadata) {
            $draft = app(ConfigurationLifecycleService::class)->createDraft(
                $metadata->configurationDefinition()->firstOrFail(),
                [
                    'module_key' => ConfigurableModuleCatalog::LEAD,
                    'field_keys' => ['priority_score'],
                    'columns' => ['priority_score'],
                    'expression' => [
                        'type' => 'condition',
                        'field' => 'priority_score',
                        'operator' => ExpressionOperator::GREATER_THAN,
                        'value' => 10,
                    ],
                ],
            );

            app(ConfigurationLifecycleService::class)->publish($draft, 1);
        }

        $metadata = app(RuntimeMetadataService::class)->metadataForModule(ConfigurableModuleCatalog::LEAD);

        $this->assertSame('lead_main_layout', $metadata['metadata']['layouts'][0]['key']);
        $this->assertSame('priority_score', $metadata['metadata']['layouts'][0]['sections'][0]['fields'][0]['field_api_name']);
        $this->assertSame('high_priority', $metadata['metadata']['list_views'][0]['key']);
        $this->assertSame('priority_score', $metadata['metadata']['list_views'][0]['columns'][0]['field_api_name']);
    }

    /**
     * @return array{Tenant, ConfigurableModule}
     */
    private function createTenantAndLeadModule(string $slug): array
    {
        $tenant = Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        return [
            $tenant,
            ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail(),
        ];
    }

    private function createCustomField(ConfigurableModule $module, string $apiName, string $fieldType): CustomFieldDefinition
    {
        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::CUSTOM_FIELD,
            'key' => $module->key.'.'.$apiName,
            'label' => str($apiName)->replace('_', ' ')->headline()->toString(),
        ]);

        return CustomFieldDefinition::create([
            'configurable_module_id' => $module->id,
            'configuration_definition_id' => $definition->id,
            'api_name' => $apiName,
            'label' => $definition->label,
            'field_type' => $fieldType,
        ]);
    }

    private function createLayout(ConfigurableModule $module, string $key): ConfigurationLayout
    {
        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::LAYOUT,
            'key' => $module->key.'.'.$key,
            'label' => str($key)->replace('_', ' ')->headline()->toString(),
        ]);

        return ConfigurationLayout::create([
            'configurable_module_id' => $module->id,
            'configuration_definition_id' => $definition->id,
            'key' => $key,
            'label' => $definition->label,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createListView(ConfigurableModule $module, string $key, array $overrides = []): ConfigurationListView
    {
        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::LIST_VIEW,
            'key' => $module->key.'.'.$key,
            'label' => str($key)->replace('_', ' ')->headline()->toString(),
        ]);

        return ConfigurationListView::create(array_merge([
            'configurable_module_id' => $module->id,
            'configuration_definition_id' => $definition->id,
            'key' => $key,
            'label' => $definition->label,
        ], $overrides));
    }
}
