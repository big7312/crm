<?php

namespace Tests\Feature;

use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationDependency;
use App\Models\ConfigurationPublishRun;
use App\Models\ConfigurationRuntimeSnapshot;
use App\Models\ConfigurationVersion;
use App\Models\Tenant;
use App\Support\Tenant\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class ConfigurationDataModelFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_f2_configuration_foundation_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('configuration_definitions'));
        $this->assertTrue(Schema::hasTable('configuration_versions'));
        $this->assertTrue(Schema::hasTable('configuration_runtime_snapshots'));
        $this->assertTrue(Schema::hasTable('configuration_dependencies'));
        $this->assertTrue(Schema::hasTable('configuration_publish_runs'));
    }

    public function test_configuration_models_use_uuid_keys(): void
    {
        $tenant = $this->createTenant('configuration-uuid');
        app(TenantContext::class)->setTenant($tenant);

        [$definition, $version] = $this->createDefinitionAndVersion();

        $snapshot = ConfigurationRuntimeSnapshot::create([
            'definition_id' => $definition->id,
            'source_version_id' => $version->id,
            'config_type' => $definition->config_type,
            'module_key' => 'lead',
            'snapshot_version' => 1,
            'cache_key' => 'configuration:'.$tenant->id.':lead:1',
            'payload' => ['fields' => []],
            'generated_at' => now(),
        ]);

        $dependency = ConfigurationDependency::create([
            'source_definition_id' => $definition->id,
            'source_version_id' => $version->id,
            'source_type' => 'custom_field',
            'target_type' => 'module',
            'dependency_type' => 'targets',
            'impact_level' => ConfigurationDependency::IMPACT_INFORMATIONAL,
            'metadata' => ['module_key' => 'lead'],
        ]);

        $publishRun = ConfigurationPublishRun::create([
            'definition_id' => $definition->id,
            'version_id' => $version->id,
            'status' => ConfigurationPublishRun::STATUS_SUCCEEDED,
            'result' => ['published' => true],
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        foreach ([$definition, $version, $snapshot, $dependency, $publishRun] as $model) {
            $this->assertIsString($model->id);
            $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $model->id);
        }
    }

    public function test_configuration_definitions_are_tenant_scoped_and_unique_per_type_and_key(): void
    {
        $tenantA = $this->createTenant('configuration-tenant-a');
        $tenantB = $this->createTenant('configuration-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        ConfigurationDefinition::create([
            'config_type' => 'custom_field',
            'key' => 'lead.priority',
            'label' => 'Priority',
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        ConfigurationDefinition::create([
            'config_type' => 'custom_field',
            'key' => 'lead.priority',
            'label' => 'Priority',
        ]);

        $this->assertSame(1, ConfigurationDefinition::query()->where('key', 'lead.priority')->count());

        $this->expectException(QueryException::class);

        ConfigurationDefinition::create([
            'config_type' => 'custom_field',
            'key' => 'lead.priority',
            'label' => 'Duplicate Priority',
        ]);
    }

    public function test_configuration_versions_separate_identity_from_versions_and_keep_published_versions_immutable(): void
    {
        $tenant = $this->createTenant('configuration-versioning');
        app(TenantContext::class)->setTenant($tenant);

        $definition = ConfigurationDefinition::create([
            'config_type' => 'custom_field',
            'key' => 'lead.priority',
            'label' => 'Priority',
        ]);

        $draft = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'revision' => 1,
            'status' => ConfigurationVersion::STATUS_DRAFT,
            'payload' => ['label' => 'Priority'],
        ]);

        $published = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 2,
            'revision' => 1,
            'status' => ConfigurationVersion::STATUS_PUBLISHED,
            'payload' => ['label' => 'Priority', 'published' => true],
            'published_at' => now(),
        ]);

        $draft->forceFill([
            'revision' => 2,
            'payload' => ['label' => 'Priority Updated'],
        ])->save();

        $this->assertSame(2, $definition->versions()->count());
        $this->assertSame(2, $draft->refresh()->revision);

        $published->payload = ['label' => 'Mutated'];

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Published configuration versions are immutable.');

        $published->save();
    }

    public function test_runtime_snapshots_are_tenant_scoped_and_cast_payloads(): void
    {
        $tenantA = $this->createTenant('snapshot-a');
        $tenantB = $this->createTenant('snapshot-b');

        app(TenantContext::class)->setTenant($tenantA);
        [$definitionA, $versionA] = $this->createDefinitionAndVersion('lead.priority');

        ConfigurationRuntimeSnapshot::create([
            'definition_id' => $definitionA->id,
            'source_version_id' => $versionA->id,
            'config_type' => 'custom_field',
            'module_key' => 'lead',
            'snapshot_version' => 1,
            'cache_key' => 'configuration:'.$tenantA->id.':lead:1',
            'payload' => ['fields' => ['priority']],
            'generated_at' => now(),
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        [$definitionB, $versionB] = $this->createDefinitionAndVersion('lead.priority');

        ConfigurationRuntimeSnapshot::create([
            'definition_id' => $definitionB->id,
            'source_version_id' => $versionB->id,
            'config_type' => 'custom_field',
            'module_key' => 'lead',
            'snapshot_version' => 1,
            'cache_key' => 'configuration:'.$tenantB->id.':lead:1',
            'payload' => ['fields' => ['priority_b']],
            'generated_at' => now(),
        ]);

        $this->assertSame(['fields' => ['priority_b']], ConfigurationRuntimeSnapshot::query()->sole()->payload);

        app(TenantContext::class)->setTenant($tenantA);

        $this->assertSame(['fields' => ['priority']], ConfigurationRuntimeSnapshot::query()->sole()->payload);
    }

    public function test_configuration_dependencies_cannot_cross_tenant_boundaries(): void
    {
        $tenantA = $this->createTenant('dependency-a');
        $tenantB = $this->createTenant('dependency-b');

        app(TenantContext::class)->setTenant($tenantA);
        [$sourceDefinition, $sourceVersion] = $this->createDefinitionAndVersion('lead.priority');

        app(TenantContext::class)->setTenant($tenantB);
        [$targetDefinition] = $this->createDefinitionAndVersion('lead.source');

        $this->expectException(QueryException::class);

        DB::table('configuration_dependencies')->insert([
            'id' => (string) str()->uuid(),
            'tenant_id' => $tenantA->id,
            'source_definition_id' => $sourceDefinition->id,
            'source_version_id' => $sourceVersion->id,
            'target_definition_id' => $targetDefinition->id,
            'source_type' => 'layout',
            'target_type' => 'custom_field',
            'dependency_type' => 'references',
            'impact_level' => ConfigurationDependency::IMPACT_BLOCKER,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_publish_runs_store_structured_impact_payloads(): void
    {
        $tenant = $this->createTenant('publish-run');
        app(TenantContext::class)->setTenant($tenant);

        [$definition, $version] = $this->createDefinitionAndVersion();

        $publishRun = ConfigurationPublishRun::create([
            'definition_id' => $definition->id,
            'version_id' => $version->id,
            'status' => ConfigurationPublishRun::STATUS_BLOCKED,
            'blockers' => [['code' => 'missing_dependency']],
            'warnings' => [['code' => 'field_not_searchable']],
            'informational_impacts' => [['code' => 'runtime_cache_will_refresh']],
            'started_at' => now(),
        ]);

        $this->assertSame([['code' => 'missing_dependency']], $publishRun->blockers);
        $this->assertSame([['code' => 'field_not_searchable']], $publishRun->warnings);
        $this->assertSame([['code' => 'runtime_cache_will_refresh']], $publishRun->informational_impacts);
    }

    private function createTenant(string $slug): Tenant
    {
        return Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);
    }

    /**
     * @return array{ConfigurationDefinition, ConfigurationVersion}
     */
    private function createDefinitionAndVersion(string $key = 'lead.priority'): array
    {
        $definition = ConfigurationDefinition::create([
            'config_type' => 'custom_field',
            'key' => $key,
            'label' => str($key)->after('.')->headline()->toString(),
        ]);

        $version = ConfigurationVersion::create([
            'definition_id' => $definition->id,
            'version' => 1,
            'status' => ConfigurationVersion::STATUS_PUBLISHED,
            'payload' => ['key' => $key],
            'published_at' => now(),
        ]);

        return [$definition, $version];
    }
}
