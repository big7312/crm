<?php

namespace Tests\Feature;

use App\Application\Configuration\ConfigurationLifecycleService;
use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationPublishRun;
use App\Models\ConfigurationVersion;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationLifecycleException;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\ExpressionDependencyExtractor;
use App\Support\Configuration\ExpressionOperator;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class ConfigurationLifecyclePublishFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_creation_assigns_next_version_and_revision(): void
    {
        $tenant = $this->createTenant('lifecycle-draft');
        app(TenantContext::class)->setTenant($tenant);

        $definition = $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority');

        ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_PUBLISHED,
            'payload' => ['api_name' => 'priority'],
            'published_at' => now(),
        ]);

        $draft = app(ConfigurationLifecycleService::class)->createDraft($definition, [
            'api_name' => 'priority',
            'label' => 'Priority',
        ]);

        $this->assertSame(2, $draft->version);
        $this->assertSame(1, $draft->revision);
        $this->assertSame(ConfigurationVersion::STATUS_DRAFT, $draft->status);
    }

    public function test_draft_update_uses_optimistic_revision_check(): void
    {
        $tenant = $this->createTenant('lifecycle-stale');
        app(TenantContext::class)->setTenant($tenant);

        $draft = app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority'),
            ['label' => 'Priority'],
        );

        app(ConfigurationLifecycleService::class)->updateDraft($draft, ['label' => 'Priority Updated'], 1);

        $this->expectException(ConfigurationLifecycleException::class);
        $this->expectExceptionMessage('Stale configuration draft revision. Expected [1], actual [2].');

        app(ConfigurationLifecycleService::class)->updateDraft($draft->refresh(), ['label' => 'Priority Again'], 1);
    }

    public function test_validation_records_structured_result_for_expression_payload(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('lifecycle-validation');
        app(TenantContext::class)->setTenant($tenant);

        $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $draft = app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::VALIDATION_RULE, 'lead.priority_rule'),
            [
                'module_key' => ConfigurableModuleCatalog::LEAD,
                'expression' => [
                    'type' => 'condition',
                    'field' => 'priority_score',
                    'operator' => ExpressionOperator::GREATER_THAN,
                    'value' => 50,
                ],
            ],
        );

        $result = app(ConfigurationLifecycleService::class)->validate($draft);

        $this->assertTrue($result->valid);
        $this->assertSame(['priority_score'], $draft->refresh()->validation_result['informational'][0]['referenced_fields']);
        $this->assertSame(2, $draft->revision);
    }

    public function test_publish_blocks_invalid_draft_and_records_publish_run(): void
    {
        [$tenant] = $this->createTenantAndLeadModule('lifecycle-invalid-publish');
        app(TenantContext::class)->setTenant($tenant);

        $draft = app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::VALIDATION_RULE, 'lead.invalid_rule'),
            [
                'module_key' => ConfigurableModuleCatalog::LEAD,
                'expression' => [
                    'type' => 'condition',
                    'field' => 'missing_field',
                    'operator' => ExpressionOperator::EQUALS,
                    'value' => 'x',
                ],
            ],
        );

        $run = app(ConfigurationLifecycleService::class)->publish($draft, 1);

        $this->assertSame(ConfigurationPublishRun::STATUS_BLOCKED, $run->status);
        $this->assertSame(ConfigurationVersion::STATUS_DRAFT, $draft->refresh()->status);
        $this->assertSame('invalid_expression', $run->blockers[0]['code']);
    }

    public function test_publish_blocks_impact_analysis_blockers(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('lifecycle-impact-block');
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
        );

        $draft = app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority_archive'),
            [
                'operation' => 'field_archive',
                'field_id' => $field->id,
            ],
        );

        $run = app(ConfigurationLifecycleService::class)->publish($draft, 1);

        $this->assertSame(ConfigurationPublishRun::STATUS_BLOCKED, $run->status);
        $this->assertSame('field_archive_dependency', $run->blockers[0]['code']);
        $this->assertSame(ConfigurationVersion::STATUS_DRAFT, $draft->refresh()->status);
    }

    public function test_publish_deprecates_previous_published_version_and_syncs_dependencies(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('lifecycle-publish');
        app(TenantContext::class)->setTenant($tenant);

        $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $definition = $this->createDefinition(ConfigurationType::VALIDATION_RULE, 'lead.priority_rule');

        $published = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_PUBLISHED,
            'payload' => ['module_key' => ConfigurableModuleCatalog::LEAD, 'expression' => []],
            'published_at' => now()->subDay(),
        ]);

        $draft = app(ConfigurationLifecycleService::class)->createDraft($definition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'expression' => [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::GREATER_THAN,
                'value' => 50,
            ],
        ]);

        $run = app(ConfigurationLifecycleService::class)->publish($draft, 1);

        $this->assertSame(ConfigurationPublishRun::STATUS_SUCCEEDED, $run->status);
        $this->assertSame(ConfigurationVersion::STATUS_PUBLISHED, $draft->refresh()->status);
        $this->assertSame(ConfigurationVersion::STATUS_DEPRECATED, $published->refresh()->status);
        $this->assertSame(1, ConfigurationDependency::query()->where('source_definition_id', $definition->id)->count());
        $this->assertTrue($run->result['published']);
        $this->assertNotNull($run->result['runtime_snapshot_id']);
        $this->assertSame(1, $run->result['runtime_snapshot_version']);
    }

    public function test_published_versions_remain_immutable_outside_lifecycle_service(): void
    {
        $tenant = $this->createTenant('lifecycle-immutable');
        app(TenantContext::class)->setTenant($tenant);

        $published = ConfigurationVersion::create([
            'definition_id' => $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority')->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_PUBLISHED,
            'payload' => ['label' => 'Priority'],
            'published_at' => now(),
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Published configuration versions are immutable.');

        $published->update(['payload' => ['label' => 'Changed']]);
    }

    public function test_lifecycle_queries_are_tenant_scoped(): void
    {
        $tenantA = $this->createTenant('lifecycle-tenant-a');
        $tenantB = $this->createTenant('lifecycle-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority'),
            ['label' => 'Priority A'],
        );

        app(TenantContext::class)->setTenant($tenantB);
        app(ConfigurationLifecycleService::class)->createDraft(
            $this->createDefinition(ConfigurationType::CUSTOM_FIELD, 'lead.priority'),
            ['label' => 'Priority B'],
        );

        $this->assertSame(['Priority B'], ConfigurationVersion::query()->pluck('payload')->map(fn (array $payload): string => $payload['label'])->all());
    }

    private function createTenant(string $slug): Tenant
    {
        return Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);
    }

    /**
     * @return array{Tenant, ConfigurableModule}
     */
    private function createTenantAndLeadModule(string $slug): array
    {
        $tenant = $this->createTenant($slug);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        $module = ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::LEAD)
            ->firstOrFail();

        return [$tenant, $module];
    }

    private function createDefinition(string $type, string $key): ConfigurationDefinition
    {
        return ConfigurationDefinition::create([
            'config_type' => $type,
            'key' => $key,
            'label' => str($key)->after('.')->replace('_', ' ')->headline()->toString(),
        ]);
    }

    private function createCustomField(ConfigurableModule $module, string $apiName, string $fieldType): CustomFieldDefinition
    {
        $definition = $this->createDefinition(ConfigurationType::CUSTOM_FIELD, $module->key.'.'.$apiName);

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
        $definition = $this->createDefinition(ConfigurationType::VALIDATION_RULE, $key);

        $version = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_DRAFT,
            'payload' => ['key' => $key],
        ]);

        return [$definition, $version];
    }
}
