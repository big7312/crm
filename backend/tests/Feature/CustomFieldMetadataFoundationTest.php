<?php

namespace Tests\Feature;

use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\CustomFieldDefinition;
use App\Models\CustomFieldOption;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\CustomFieldTypeRegistry;
use App\Support\Configuration\UnknownCustomFieldTypeException;
use App\Support\Tenant\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use LogicException;
use Tests\TestCase;

class CustomFieldMetadataFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_field_foundation_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('custom_field_definitions'));
        $this->assertTrue(Schema::hasTable('custom_field_options'));

        foreach ([
            'id',
            'tenant_id',
            'configurable_module_id',
            'configuration_definition_id',
            'api_name',
            'label',
            'field_type',
            'status',
            'is_required',
            'searchable',
            'filterable',
            'sortable',
            'unique_value',
            'sensitivity_classification',
        ] as $column) {
            $this->assertTrue(Schema::hasColumn('custom_field_definitions', $column), "Missing column [{$column}].");
        }
    }

    public function test_field_type_registry_contains_the_f2_supported_types(): void
    {
        $this->assertSame([
            CustomFieldType::TEXT,
            CustomFieldType::LONG_TEXT,
            CustomFieldType::INTEGER,
            CustomFieldType::DECIMAL,
            CustomFieldType::CURRENCY,
            CustomFieldType::PERCENTAGE,
            CustomFieldType::BOOLEAN,
            CustomFieldType::DATE,
            CustomFieldType::DATETIME,
            CustomFieldType::EMAIL,
            CustomFieldType::PHONE,
            CustomFieldType::URL,
            CustomFieldType::PICKLIST,
            CustomFieldType::MULTI_SELECT,
        ], CustomFieldTypeRegistry::keys());

        $this->assertTrue(CustomFieldTypeRegistry::supportsOptions(CustomFieldType::PICKLIST));
        $this->assertFalse(CustomFieldTypeRegistry::supportsOptions(CustomFieldType::EMAIL));
    }

    public function test_unknown_field_type_is_rejected(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('unknown-field-type');

        app(TenantContext::class)->setTenant($tenant);

        $this->expectException(UnknownCustomFieldTypeException::class);

        CustomFieldDefinition::create([
            'configurable_module_id' => $module->id,
            'api_name' => 'unsafe_script',
            'label' => 'Unsafe Script',
            'field_type' => 'script',
        ]);
    }

    public function test_custom_field_definition_uses_uuid_and_is_tenant_scoped(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('field-tenant-a');
        [$tenantB, $moduleB] = $this->createTenantAndLeadModule('field-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        $fieldA = $this->createField($moduleA, 'priority');

        app(TenantContext::class)->setTenant($tenantB);
        $fieldB = $this->createField($moduleB, 'priority');

        $this->assertIsString($fieldA->id);
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', $fieldA->id);
        $this->assertSame($fieldB->id, CustomFieldDefinition::query()->where('api_name', 'priority')->sole()->id);

        app(TenantContext::class)->setTenant($tenantA);
        $this->assertSame($fieldA->id, CustomFieldDefinition::query()->where('api_name', 'priority')->sole()->id);
    }

    public function test_field_api_name_is_unique_per_tenant_and_module(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('unique-field-api-name');

        app(TenantContext::class)->setTenant($tenant);
        $this->createField($module, 'priority');

        $this->expectException(QueryException::class);

        $this->createField($module, 'priority');
    }

    public function test_field_api_name_must_be_stable_lower_snake_case(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('api-name-format');

        app(TenantContext::class)->setTenant($tenant);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Custom field api_name must be lower snake case and start with a letter.');

        $this->createField($module, 'Lead Priority');
    }

    public function test_custom_field_must_target_a_module_that_supports_custom_fields(): void
    {
        $tenant = Tenant::create([
            'name' => 'Unsupported Module Tenant',
            'slug' => 'unsupported-module-tenant',
        ]);

        app(TenantContext::class)->setTenant($tenant);

        $module = ConfigurableModule::create([
            'key' => 'locked_module',
            'singular_label' => 'Locked Module',
            'plural_label' => 'Locked Modules',
            'supports_custom_fields' => false,
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The selected module target does not support custom fields.');

        $this->createField($module, 'priority');
    }

    public function test_custom_field_must_reference_a_custom_field_configuration_definition(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('definition-type');

        app(TenantContext::class)->setTenant($tenant);

        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::LAYOUT,
            'key' => 'lead.main_layout',
            'label' => 'Lead Main Layout',
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Custom field metadata must reference a custom_field configuration definition.');

        $this->createField($module, 'priority', [
            'configuration_definition_id' => $definition->id,
        ]);
    }

    public function test_custom_field_cannot_cross_tenant_module_boundaries(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('cross-module-a');
        [$tenantB] = $this->createTenantAndLeadModule('cross-module-b');

        $this->expectException(QueryException::class);

        DB::table('custom_field_definitions')->insert([
            'id' => (string) str()->uuid(),
            'tenant_id' => $tenantB->id,
            'configurable_module_id' => $moduleA->id,
            'api_name' => 'priority',
            'label' => 'Priority',
            'field_type' => CustomFieldType::TEXT,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_labels_and_ux_flags_can_change_without_changing_technical_boundaries(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('field-label-update');

        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createField($module, 'priority');
        $field->update([
            'label' => 'Priorita',
            'description' => 'Priorita commerciale del Lead.',
            'searchable' => true,
            'filterable' => true,
        ]);

        $this->assertSame('priority', $field->refresh()->api_name);
        $this->assertSame('Priorita', $field->label);
        $this->assertTrue($field->searchable);
        $this->assertTrue($field->filterable);
    }

    public function test_technical_boundaries_cannot_be_changed_directly(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('field-boundary');

        app(TenantContext::class)->setTenant($tenant);

        $field = $this->createField($module, 'priority');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Custom field technical boundaries cannot be changed directly.');

        $field->update([
            'field_type' => CustomFieldType::INTEGER,
        ]);
    }

    public function test_picklist_options_are_allowed_only_for_option_based_field_types(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('field-options');

        app(TenantContext::class)->setTenant($tenant);

        $picklist = $this->createField($module, 'priority', [
            'field_type' => CustomFieldType::PICKLIST,
        ]);

        $option = CustomFieldOption::create([
            'custom_field_definition_id' => $picklist->id,
            'value' => 'high',
            'label' => 'High',
            'display_order' => 10,
        ]);

        $this->assertTrue($option->refresh()->is_active);

        $textField = $this->createField($module, 'external_note', [
            'field_type' => CustomFieldType::TEXT,
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Options can only be attached to option-based custom field types.');

        CustomFieldOption::create([
            'custom_field_definition_id' => $textField->id,
            'value' => 'x',
            'label' => 'X',
        ]);
    }

    public function test_option_values_are_unique_per_field_and_tenant(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('option-unique');

        app(TenantContext::class)->setTenant($tenant);

        $picklist = $this->createField($module, 'priority', [
            'field_type' => CustomFieldType::PICKLIST,
        ]);

        CustomFieldOption::create([
            'custom_field_definition_id' => $picklist->id,
            'value' => 'high',
            'label' => 'High',
        ]);

        $this->expectException(QueryException::class);

        CustomFieldOption::create([
            'custom_field_definition_id' => $picklist->id,
            'value' => 'high',
            'label' => 'High Duplicate',
        ]);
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

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createField(ConfigurableModule $module, string $apiName, array $overrides = []): CustomFieldDefinition
    {
        return CustomFieldDefinition::create(array_merge([
            'configurable_module_id' => $module->id,
            'api_name' => $apiName,
            'label' => str($apiName)->replace('_', ' ')->headline()->toString(),
            'field_type' => CustomFieldType::TEXT,
        ], $overrides));
    }
}
