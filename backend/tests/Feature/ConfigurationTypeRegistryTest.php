<?php

namespace Tests\Feature;

use App\Models\ConfigurationDefinition;
use App\Models\Tenant;
use App\Support\Auth\SystemAbility;
use App\Support\Configuration\ConfigurationOperation;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\ConfigurationTypeRegistry;
use App\Support\Configuration\UnknownConfigurationTypeException;
use App\Support\Configuration\UnsupportedConfigurationOperationException;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfigurationTypeRegistryTest extends TestCase
{
    use RefreshDatabase;

    public function test_registry_contains_only_supported_f2_configuration_types(): void
    {
        $this->assertSame([
            ConfigurationType::CONFIGURABLE_MODULE,
            ConfigurationType::CUSTOM_FIELD,
            ConfigurationType::LAYOUT,
            ConfigurationType::LIST_VIEW,
            ConfigurationType::VALIDATION_RULE,
        ], ConfigurationTypeRegistry::keys());
    }

    public function test_registry_contracts_are_deterministic(): void
    {
        $customField = ConfigurationTypeRegistry::get(ConfigurationType::CUSTOM_FIELD);

        $this->assertSame('Custom field', $customField->label);
        $this->assertSame('structural', $customField->classification);
        $this->assertSame('configuration.schema.custom_field', $customField->schemaValidator);
        $this->assertSame('configuration.dependencies.custom_field', $customField->dependencyExtractor);
        $this->assertSame('configuration.publish.custom_field', $customField->publishHandler);
        $this->assertSame('configuration:fields', $customField->cacheNamespace);
        $this->assertTrue($customField->supportsRuntimeSnapshot);
        $this->assertSame([
            ConfigurationOperation::VIEW,
            ConfigurationOperation::EDIT_DRAFT,
            ConfigurationOperation::VALIDATE,
            ConfigurationOperation::ANALYZE_IMPACT,
            ConfigurationOperation::PUBLISH,
            ConfigurationOperation::ARCHIVE,
            ConfigurationOperation::VIEW_HISTORY,
        ], $customField->supportedOperations());
    }

    public function test_operation_permissions_are_mapped_to_f2_system_abilities(): void
    {
        $this->assertSame(
            SystemAbility::VIEW_CONFIGURATION,
            ConfigurationTypeRegistry::permissionFor(ConfigurationType::LAYOUT, ConfigurationOperation::VIEW),
        );

        $this->assertSame(
            SystemAbility::PUBLISH_CONFIGURATION,
            ConfigurationTypeRegistry::permissionFor(ConfigurationType::LAYOUT, ConfigurationOperation::PUBLISH),
        );
    }

    public function test_unknown_configuration_types_are_rejected(): void
    {
        $this->expectException(UnknownConfigurationTypeException::class);

        ConfigurationTypeRegistry::get('unsafe_script');
    }

    public function test_unsupported_operations_are_denied(): void
    {
        $this->expectException(UnsupportedConfigurationOperationException::class);

        ConfigurationTypeRegistry::permissionFor(ConfigurationType::VALIDATION_RULE, 'execute_workflow');
    }

    public function test_configuration_definition_model_rejects_unregistered_config_type(): void
    {
        $tenant = Tenant::create([
            'name' => 'Registry Tenant',
            'slug' => 'registry-tenant',
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $this->expectException(UnknownConfigurationTypeException::class);

        ConfigurationDefinition::create([
            'config_type' => 'unsafe_script',
            'key' => 'tenant.custom.script',
            'label' => 'Unsafe Script',
        ]);
    }

    public function test_configuration_definition_model_accepts_registered_config_type(): void
    {
        $tenant = Tenant::create([
            'name' => 'Registered Registry Tenant',
            'slug' => 'registered-registry-tenant',
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::CUSTOM_FIELD,
            'key' => 'lead.priority',
            'label' => 'Priority',
        ]);

        $this->assertSame(ConfigurationType::CUSTOM_FIELD, $definition->config_type);
    }
}
