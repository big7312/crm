<?php

namespace Tests\Feature;

use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationDependencyType;
use App\Support\Configuration\ConfigurationImpactAnalyzer;
use App\Support\Configuration\ConfigurationImpactLevel;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\ExpressionDependencyExtractor;
use App\Support\Configuration\ExpressionOperator;
use App\Support\Configuration\FieldTypeChangeClassification;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DependencyGraphImpactAnalysisTest extends TestCase
{
    use RefreshDatabase;

    public function test_expression_dependency_extractor_collects_unique_field_keys(): void
    {
        $keys = app(ExpressionDependencyExtractor::class)->extractFieldKeys([
            'type' => 'group',
            'operator' => 'and',
            'children' => [
                [
                    'type' => 'condition',
                    'field' => 'priority_score',
                    'operator' => ExpressionOperator::GREATER_THAN,
                    'value' => 50,
                ],
                [
                    'type' => 'condition',
                    'field' => 'priority_score',
                    'operator' => ExpressionOperator::LESS_THAN,
                    'value' => 90,
                ],
                [
                    'type' => 'condition',
                    'field' => 'segment',
                    'operator' => ExpressionOperator::EQUALS,
                    'value' => 'enterprise',
                ],
            ],
        ]);

        $this->assertSame(['priority_score', 'segment'], $keys);
    }

    public function test_expression_dependencies_are_persisted_with_technical_ids(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('dependency-persist');
        app(TenantContext::class)->setTenant($tenant);

        $priority = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $segment = $this->createCustomField($module, 'segment', CustomFieldType::PICKLIST);
        [$sourceDefinition, $sourceVersion] = $this->createSourceDefinitionAndVersion('lead.high_priority_rule');

        app(ExpressionDependencyExtractor::class)->syncFieldDependencies(
            $sourceDefinition,
            $sourceVersion,
            ConfigurationType::VALIDATION_RULE,
            ConfigurableModuleCatalog::LEAD,
            [
                'type' => 'group',
                'operator' => 'and',
                'children' => [
                    [
                        'type' => 'condition',
                        'field' => 'priority_score',
                        'operator' => ExpressionOperator::GREATER_THAN,
                        'value' => 50,
                    ],
                    [
                        'type' => 'condition',
                        'field' => 'segment',
                        'operator' => ExpressionOperator::EQUALS,
                        'value' => 'enterprise',
                    ],
                ],
            ],
        );

        $dependencies = ConfigurationDependency::query()->orderBy('metadata->field_api_name')->get();

        $this->assertCount(2, $dependencies);
        $this->assertSame($priority->configuration_definition_id, $dependencies[0]->target_definition_id);
        $this->assertSame($segment->configuration_definition_id, $dependencies[1]->target_definition_id);
        $this->assertSame(ConfigurationDependencyType::REFERENCES_FIELD, $dependencies[0]->dependency_type);
        $this->assertSame(ConfigurableModuleCatalog::LEAD, $dependencies[0]->metadata['module_key']);
    }

    public function test_dependency_extraction_refreshes_previous_dependencies_for_the_same_source(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('dependency-refresh');
        app(TenantContext::class)->setTenant($tenant);

        $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $this->createCustomField($module, 'segment', CustomFieldType::PICKLIST);
        [$sourceDefinition, $sourceVersion] = $this->createSourceDefinitionAndVersion('lead.dynamic_rule');

        $extractor = app(ExpressionDependencyExtractor::class);

        $extractor->syncFieldDependencies($sourceDefinition, $sourceVersion, ConfigurationType::VALIDATION_RULE, ConfigurableModuleCatalog::LEAD, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::GREATER_THAN,
            'value' => 50,
        ]);

        $extractor->syncFieldDependencies($sourceDefinition, $sourceVersion, ConfigurationType::VALIDATION_RULE, ConfigurableModuleCatalog::LEAD, [
            'type' => 'condition',
            'field' => 'segment',
            'operator' => ExpressionOperator::EQUALS,
            'value' => 'enterprise',
        ]);

        $this->assertSame(['segment'], ConfigurationDependency::query()
            ->get()
            ->map(fn (ConfigurationDependency $dependency): string => $dependency->metadata['field_api_name'])
            ->all());
    }

    public function test_impact_analysis_blocks_archive_when_field_has_blocking_dependencies(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('impact-archive');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        [$sourceDefinition, $sourceVersion] = $this->createSourceDefinitionAndVersion('lead.priority_rule');

        app(ExpressionDependencyExtractor::class)->syncFieldDependencies(
            $sourceDefinition,
            $sourceVersion,
            ConfigurationType::VALIDATION_RULE,
            ConfigurableModuleCatalog::LEAD,
            [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::GREATER_THAN,
                'value' => 50,
            ],
            ConfigurationImpactLevel::BLOCKER,
        );

        $result = app(ConfigurationImpactAnalyzer::class)->analyzeFieldArchive($field);

        $this->assertTrue($result->isBlocked());
        $this->assertSame('field_archive_dependency', $result->blockers[0]['code']);
        $this->assertSame('priority_score', $result->blockers[0]['metadata']['field_api_name']);
    }

    public function test_impact_analysis_returns_informational_payload_when_field_has_no_dependencies(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('impact-clean');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ConfigurationImpactAnalyzer::class)->analyzeFieldArchive($field);

        $this->assertFalse($result->isBlocked());
        $this->assertSame('field_has_no_metadata_dependencies', $result->informationalImpacts[0]['code']);
    }

    public function test_field_type_change_impact_includes_migration_plan(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('impact-type-change');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::TEXT);

        $result = app(ConfigurationImpactAnalyzer::class)->analyzeFieldTypeChange($field, CustomFieldType::INTEGER);
        $payload = $result->toArray();

        $this->assertTrue($payload['blocked']);
        $this->assertSame('field_type_change_plan', $payload['blockers'][0]['code']);
        $this->assertSame(FieldTypeChangeClassification::DATA_MIGRATION_REQUIRED, $payload['blockers'][0]['migration_plan']['classification']);
    }

    public function test_dependencies_are_tenant_scoped_in_impact_analysis(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('impact-tenant-a');
        [$tenantB, $moduleB] = $this->createTenantAndLeadModule('impact-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        $this->createCustomField($moduleA, 'priority_score', CustomFieldType::INTEGER);

        app(TenantContext::class)->setTenant($tenantB);
        $fieldB = $this->createCustomField($moduleB, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ConfigurationImpactAnalyzer::class)->analyzeFieldArchive($fieldB);

        $this->assertFalse($result->isBlocked());
        $this->assertSame('field_has_no_metadata_dependencies', $result->informationalImpacts[0]['code']);
    }

    public function test_impact_payload_is_grouped_for_future_configuration_builder_ui(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('impact-ui-payload');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'segment', CustomFieldType::PICKLIST);
        [$sourceDefinition, $sourceVersion] = $this->createSourceDefinitionAndVersion('lead.segment_filter');

        app(ExpressionDependencyExtractor::class)->syncFieldDependencies(
            $sourceDefinition,
            $sourceVersion,
            ConfigurationType::LIST_VIEW,
            ConfigurableModuleCatalog::LEAD,
            [
                'type' => 'condition',
                'field' => 'segment',
                'operator' => ExpressionOperator::EQUALS,
                'value' => 'enterprise',
            ],
            ConfigurationImpactLevel::WARNING,
        );

        $payload = app(ConfigurationImpactAnalyzer::class)->analyzeFieldArchive($field)->toArray();

        $this->assertFalse($payload['blocked']);
        $this->assertSame([], $payload['blockers']);
        $this->assertSame('field_archive_dependency', $payload['warnings'][0]['code']);
        $this->assertSame([], $payload['informational_impacts']);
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

        $module = ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::LEAD)
            ->firstOrFail();

        return [$tenant, $module];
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

    /**
     * @return array{ConfigurationDefinition, ConfigurationVersion}
     */
    private function createSourceDefinitionAndVersion(string $key): array
    {
        $definition = ConfigurationDefinition::create([
            'config_type' => str($key)->contains('filter') ? ConfigurationType::LIST_VIEW : ConfigurationType::VALIDATION_RULE,
            'key' => $key,
            'label' => str($key)->after('.')->replace('_', ' ')->headline()->toString(),
        ]);

        $version = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_DRAFT,
            'payload' => ['key' => $key],
        ]);

        return [$definition, $version];
    }
}
