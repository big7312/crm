<?php

namespace Tests\Feature;

use App\Application\Configuration\ConfigurationLifecycleService;
use App\Application\Configuration\RuntimeMetadataService;
use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationRuntimeSnapshot;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RuntimeMetadataSnapshotApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_generates_tenant_scoped_runtime_snapshot(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('runtime-snapshot');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        $draft = app(ConfigurationLifecycleService::class)->createDraft($field->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
        ]);

        $run = app(ConfigurationLifecycleService::class)->publish($draft, 1);
        $snapshot = ConfigurationRuntimeSnapshot::query()->sole();

        $this->assertSame($snapshot->id, $run->result['runtime_snapshot_id']);
        $this->assertSame(RuntimeMetadataService::SNAPSHOT_CONFIG_TYPE, $snapshot->config_type);
        $this->assertSame(ConfigurableModuleCatalog::LEAD, $snapshot->module_key);
        $this->assertSame(1, $snapshot->snapshot_version);
        $this->assertStringContainsString('tenant:'.$tenant->id, $snapshot->cache_key);
        $this->assertStringContainsString('module:lead', $snapshot->cache_key);
        $this->assertSame('priority_score', $snapshot->payload['custom_fields'][0]['api_name']);
    }

    public function test_runtime_metadata_uses_published_snapshot_not_draft_payload(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('runtime-no-draft');
        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $definition = $field->configurationDefinition()->firstOrFail();

        $publishedDraft = app(ConfigurationLifecycleService::class)->createDraft($definition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
        ]);

        app(ConfigurationLifecycleService::class)->publish($publishedDraft, 1);

        app(ConfigurationLifecycleService::class)->createDraft($definition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Unpublished Draft Label',
        ]);

        $metadata = app(RuntimeMetadataService::class)->metadataForModule(ConfigurableModuleCatalog::LEAD);

        $this->assertNotNull($metadata);
        $this->assertSame('Priority Score', $metadata['metadata']['configuration_versions'][0]['payload']['label']);
        $this->assertStringNotContainsString('Unpublished Draft Label', json_encode($metadata, JSON_THROW_ON_ERROR));
    }

    public function test_runtime_metadata_snapshot_versions_increment_per_module(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('runtime-versioning');
        app(TenantContext::class)->setTenant($tenant);

        $fieldA = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $fieldB = $this->createCustomField($module, 'segment', CustomFieldType::PICKLIST);

        $draftA = app(ConfigurationLifecycleService::class)->createDraft($fieldA->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draftA, 1);

        $draftB = app(ConfigurationLifecycleService::class)->createDraft($fieldB->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'segment',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draftB, 1);

        $this->assertSame([1, 2], ConfigurationRuntimeSnapshot::query()->orderBy('snapshot_version')->pluck('snapshot_version')->all());
        $this->assertSame(2, app(RuntimeMetadataService::class)->metadataForModule(ConfigurableModuleCatalog::LEAD)['snapshot']['version']);
    }

    public function test_runtime_metadata_is_tenant_scoped(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('runtime-tenant-a');
        [$tenantB, $moduleB] = $this->createTenantAndLeadModule('runtime-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        $fieldA = $this->createCustomField($moduleA, 'priority_score', CustomFieldType::INTEGER);
        $draftA = app(ConfigurationLifecycleService::class)->createDraft($fieldA->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Tenant A Score',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draftA, 1);

        app(TenantContext::class)->setTenant($tenantB);
        $fieldB = $this->createCustomField($moduleB, 'priority_score', CustomFieldType::INTEGER);
        $draftB = app(ConfigurationLifecycleService::class)->createDraft($fieldB->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Tenant B Score',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draftB, 1);

        $metadataB = app(RuntimeMetadataService::class)->metadataForModule(ConfigurableModuleCatalog::LEAD);

        $this->assertSame('Tenant B Score', $metadataB['metadata']['configuration_versions'][0]['payload']['label']);

        app(TenantContext::class)->setTenant($tenantA);
        $metadataA = app(RuntimeMetadataService::class)->metadataForModule(ConfigurableModuleCatalog::LEAD);

        $this->assertSame('Tenant A Score', $metadataA['metadata']['configuration_versions'][0]['payload']['label']);
    }

    public function test_runtime_metadata_api_requires_authentication(): void
    {
        $this->getJson('/api/v1/runtime/metadata/lead')
            ->assertUnauthorized();
    }

    public function test_runtime_metadata_api_returns_published_snapshot_for_current_tenant(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('runtime-api');
        $user = $this->createTenantUser($tenant, 'runtime-api-user@example.test');

        app(TenantContext::class)->setTenant($tenant);
        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);
        $draft = app(ConfigurationLifecycleService::class)->createDraft($field->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draft, 1);

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/runtime/metadata/lead')
            ->assertOk()
            ->assertJsonPath('data.metadata.module.key', 'lead')
            ->assertJsonPath('data.metadata.custom_fields.0.api_name', 'priority_score')
            ->assertJsonPath('data.snapshot.version', 1);
    }

    public function test_runtime_metadata_api_does_not_return_other_tenant_snapshot(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('runtime-api-a');
        [$tenantB] = $this->createTenantAndLeadModule('runtime-api-b');
        $userB = $this->createTenantUser($tenantB, 'runtime-api-b-user@example.test');

        app(TenantContext::class)->setTenant($tenantA);
        $fieldA = $this->createCustomField($moduleA, 'priority_score', CustomFieldType::INTEGER);
        $draftA = app(ConfigurationLifecycleService::class)->createDraft($fieldA->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
        ]);
        app(ConfigurationLifecycleService::class)->publish($draftA, 1);

        Sanctum::actingAs($userB);

        $this->withHeader('X-Tenant-ID', $tenantB->id)
            ->getJson('/api/v1/runtime/metadata/lead')
            ->assertNotFound()
            ->assertJsonPath('error.code', 'runtime_metadata_not_found');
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

    private function createTenantUser(Tenant $tenant, string $email): User
    {
        $user = User::create([
            'name' => str($email)->before('@')->headline()->toString(),
            'email' => $email,
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        return $user;
    }
}
