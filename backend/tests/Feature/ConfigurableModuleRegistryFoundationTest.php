<?php

namespace Tests\Feature;

use App\Models\ConfigurableModule;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Tenant\TenantContext;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class ConfigurableModuleRegistryFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_configurable_modules_table_has_the_foundation_columns(): void
    {
        $this->assertTrue(Schema::hasTable('configurable_modules'));

        foreach ([
            'id',
            'tenant_id',
            'key',
            'singular_label',
            'plural_label',
            'status',
            'is_core',
            'is_system_defined',
            'is_operational',
            'supports_custom_fields',
            'supports_layouts',
            'supports_list_views',
            'primary_display_field_key',
            'source_phase',
        ] as $column) {
            $this->assertTrue(Schema::hasColumn('configurable_modules', $column), "Missing column [{$column}].");
        }
    }

    public function test_catalog_contains_only_f3_core_module_targets(): void
    {
        $this->assertSame([
            ConfigurableModuleCatalog::ACCOUNT,
            ConfigurableModuleCatalog::CONTACT,
            ConfigurableModuleCatalog::LEAD,
        ], ConfigurableModuleCatalog::keys());
    }

    public function test_synchronizer_creates_system_defined_non_operational_targets_for_a_tenant(): void
    {
        $tenant = Tenant::create([
            'name' => 'Module Registry Tenant',
            'slug' => 'module-registry-tenant',
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        $this->assertSame(3, ConfigurableModule::query()->count());

        $account = ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::ACCOUNT)
            ->firstOrFail();

        $this->assertTrue($account->is_core);
        $this->assertTrue($account->is_system_defined);
        $this->assertFalse($account->is_operational);
        $this->assertTrue($account->supports_custom_fields);
        $this->assertTrue($account->supports_layouts);
        $this->assertTrue($account->supports_list_views);
        $this->assertSame('F3', $account->source_phase);
    }

    public function test_synchronizer_restores_the_previous_tenant_context(): void
    {
        $tenantA = Tenant::create([
            'name' => 'Previous Context Tenant',
            'slug' => 'previous-context-tenant',
        ]);
        $tenantB = Tenant::create([
            'name' => 'Synced Context Tenant',
            'slug' => 'synced-context-tenant',
        ]);

        app(TenantContext::class)->setTenant($tenantA);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenantB);

        $this->assertSame($tenantA->getKey(), app(TenantContext::class)->tenantId());
    }

    public function test_configurable_module_targets_are_tenant_scoped(): void
    {
        $tenantA = Tenant::create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
        ]);
        $tenantB = Tenant::create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenantA);
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenantB);

        app(TenantContext::class)->setTenant($tenantB);
        ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::ACCOUNT)
            ->firstOrFail()
            ->update([
                'singular_label' => 'Azienda',
                'plural_label' => 'Aziende',
            ]);

        app(TenantContext::class)->setTenant($tenantA);
        $this->assertSame('Account', ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::ACCOUNT)
            ->firstOrFail()
            ->singular_label);

        app(TenantContext::class)->setTenant($tenantB);
        $this->assertSame('Azienda', ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::ACCOUNT)
            ->firstOrFail()
            ->singular_label);
    }

    public function test_tenant_can_change_labels_without_changing_technical_key(): void
    {
        $tenant = Tenant::create([
            'name' => 'Label Tenant',
            'slug' => 'label-tenant',
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        $module = ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::ACCOUNT)
            ->firstOrFail();

        $module->update([
            'singular_label' => 'Azienda',
            'plural_label' => 'Aziende',
            'description' => 'Etichetta tenant-specific per Account.',
        ]);

        $this->assertSame(ConfigurableModuleCatalog::ACCOUNT, $module->refresh()->key);
        $this->assertSame('Azienda', $module->singular_label);
    }

    public function test_system_defined_target_boundaries_cannot_be_changed(): void
    {
        $tenant = Tenant::create([
            'name' => 'Protected Boundary Tenant',
            'slug' => 'protected-boundary-tenant',
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        $module = ConfigurableModule::query()
            ->where('key', ConfigurableModuleCatalog::LEAD)
            ->firstOrFail();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('System-defined configurable module target boundaries cannot be changed by tenant configuration.');

        $module->update([
            'key' => 'prospect',
        ]);
    }

    public function test_tenant_owned_module_keys_are_unique(): void
    {
        $tenant = Tenant::create([
            'name' => 'Unique Key Tenant',
            'slug' => 'unique-key-tenant',
        ]);

        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);

        $this->expectException(QueryException::class);

        ConfigurableModule::create([
            'key' => ConfigurableModuleCatalog::LEAD,
            'singular_label' => 'Duplicate Lead',
            'plural_label' => 'Duplicate Leads',
            'is_core' => false,
            'is_system_defined' => false,
            'is_operational' => false,
        ]);
    }
}
