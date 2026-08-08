<?php

namespace Tests\Feature;

use App\Application\Configuration\ConfigurationLifecycleService;
use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\CustomFieldDefinition;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Api\ApiErrorCode;
use App\Support\Auth\SystemAbility;
use App\Support\Auth\SystemPermissionSynchronizer;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminConfigurationRestApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SystemPermissionSynchronizer::class)->sync();
    }

    public function test_admin_configuration_api_requires_authentication(): void
    {
        $this->getJson('/api/v1/admin/configuration/summary')
            ->assertUnauthorized()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHENTICATION_REQUIRED);
    }

    public function test_admin_configuration_api_requires_server_side_permission(): void
    {
        [$tenant, $user] = $this->createTenantUser('config-no-permission');

        Sanctum::actingAs($user);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/configuration/summary')
            ->assertForbidden()
            ->assertJsonPath('error.code', ApiErrorCode::AUTHORIZATION_DENIED);
    }

    public function test_admin_configuration_modules_and_fields_are_tenant_scoped(): void
    {
        [$tenantA, $admin] = $this->createTenantUser('config-tenant-a');
        [$tenantB] = $this->createTenantUser('config-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenantA);
        $moduleA = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();
        $this->createCustomField($moduleA, 'priority_score', CustomFieldType::INTEGER);

        app(TenantContext::class)->setTenant($tenantB);
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenantB);
        $moduleB = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();
        $this->createCustomField($moduleB, 'external_segment', CustomFieldType::TEXT);

        $this->grantPermission($tenantA, $admin, SystemAbility::VIEW_CONFIGURATION);
        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->getJson('/api/v1/admin/configuration/modules')
            ->assertOk()
            ->assertJsonFragment(['key' => ConfigurableModuleCatalog::LEAD]);

        $this->withHeader('X-Tenant-ID', $tenantA->id)
            ->getJson('/api/v1/admin/configuration/fields?module=lead')
            ->assertOk()
            ->assertJsonFragment(['api_name' => 'priority_score'])
            ->assertJsonMissing(['api_name' => 'external_segment']);
    }

    public function test_admin_configuration_field_types_are_available_to_builder(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-field-types');
        $this->grantPermission($tenant, $admin, SystemAbility::VIEW_CONFIGURATION);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/configuration/field-types')
            ->assertOk()
            ->assertJsonFragment([
                'type' => CustomFieldType::PICKLIST,
                'supports_options' => true,
            ])
            ->assertJsonFragment([
                'type' => CustomFieldType::EMAIL,
                'supports_options' => false,
            ]);
    }

    public function test_custom_field_builder_creates_tenant_scoped_draft_field(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-field-builder');
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);
        $module = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();

        $this->grantPermission($tenant, $admin, SystemAbility::EDIT_CONFIGURATION_DRAFTS);
        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/fields/drafts', [
                'module_id' => $module->id,
                'api_name' => 'priority_level',
                'label' => 'Priority Level',
                'field_type' => CustomFieldType::PICKLIST,
                'filterable' => true,
                'sortable' => true,
                'options' => [
                    ['value' => 'high', 'label' => 'High'],
                    ['value' => 'low', 'label' => 'Low'],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('data.field.api_name', 'priority_level')
            ->assertJsonPath('data.field.module_key', ConfigurableModuleCatalog::LEAD)
            ->assertJsonPath('data.draft.status', 'draft')
            ->assertJsonPath('data.draft.payload.operation', 'field_create');

        $this->assertDatabaseHas('custom_field_definitions', [
            'tenant_id' => $tenant->id,
            'configurable_module_id' => $module->id,
            'api_name' => 'priority_level',
            'field_type' => CustomFieldType::PICKLIST,
        ]);
    }

    public function test_custom_field_builder_rejects_duplicate_api_name(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-field-duplicate');
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);
        $module = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();
        $this->createCustomField($module, 'priority_level', CustomFieldType::TEXT);

        $this->grantPermission($tenant, $admin, SystemAbility::EDIT_CONFIGURATION_DRAFTS);
        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/fields/drafts', [
                'module_id' => $module->id,
                'api_name' => 'priority_level',
                'label' => 'Priority Level',
                'field_type' => CustomFieldType::TEXT,
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonStructure(['error' => ['details' => ['fields' => ['api_name']]]]);
    }

    public function test_draft_creation_validates_request_payload(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-draft-validation');
        $this->grantPermission($tenant, $admin, SystemAbility::EDIT_CONFIGURATION_DRAFTS);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts', [
                'definition_id' => 'not-a-uuid',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error.code', ApiErrorCode::VALIDATION_FAILED)
            ->assertJsonStructure(['error' => ['details' => ['fields' => ['definition_id', 'payload']]]]);
    }

    public function test_draft_can_be_created_updated_validated_impacted_and_published_over_api(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-flow');
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);
        $module = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();
        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        foreach ([
            SystemAbility::EDIT_CONFIGURATION_DRAFTS,
            SystemAbility::VALIDATE_CONFIGURATION,
            SystemAbility::ANALYZE_CONFIGURATION_IMPACT,
            SystemAbility::PUBLISH_CONFIGURATION,
            SystemAbility::VIEW_CONFIGURATION_HISTORY,
        ] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        Sanctum::actingAs($admin);

        $draft = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts', [
                'definition_id' => $field->configuration_definition_id,
                'payload' => [
                    'module_key' => ConfigurableModuleCatalog::LEAD,
                    'api_name' => 'priority_score',
                    'label' => 'Priority Score',
                ],
                'change_summary' => 'Prepare priority score metadata.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.revision', 1)
            ->json('data');

        $updated = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->patchJson('/api/v1/admin/configuration/drafts/'.$draft['id'], [
                'expected_revision' => 1,
                'payload' => [
                    'module_key' => ConfigurableModuleCatalog::LEAD,
                    'api_name' => 'priority_score',
                    'label' => 'Priority Score Updated',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.revision', 2)
            ->json('data');

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts/'.$updated['id'].'/validate')
            ->assertOk()
            ->assertJsonPath('data.validation_result.valid', true);

        $afterValidation = $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts/'.$updated['id'].'/impact')
            ->assertOk()
            ->assertJsonPath('data.impact.blocked', false)
            ->json('data.version_id');

        $this->assertSame($updated['id'], $afterValidation);

        $revision = 3;

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts/'.$updated['id'].'/publish', [
                'expected_revision' => $revision,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'succeeded')
            ->assertJsonPath('data.result.published', true)
            ->assertJsonPath('data.result.runtime_snapshot_version', 1);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->getJson('/api/v1/admin/configuration/publish-runs')
            ->assertOk()
            ->assertJsonPath('data.0.status', 'succeeded');
    }

    public function test_publish_returns_conflict_for_stale_revision(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-stale');
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);
        $module = ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail();
        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        foreach ([SystemAbility::EDIT_CONFIGURATION_DRAFTS, SystemAbility::PUBLISH_CONFIGURATION] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        $draft = app(ConfigurationLifecycleService::class)->createDraft($field->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
        ]);

        app(ConfigurationLifecycleService::class)->updateDraft($draft, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Updated',
        ], 1);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts/'.$draft->id.'/publish', [
                'expected_revision' => 1,
            ])
            ->assertConflict()
            ->assertJsonPath('error.code', ApiErrorCode::CONFIGURATION_CONFLICT);
    }

    public function test_publish_returns_conflict_when_configuration_is_blocked(): void
    {
        [$tenant, $admin] = $this->createTenantUser('config-blocked');
        app(ConfigurableModuleSynchronizer::class)->syncForTenant($tenant);
        app(TenantContext::class)->setTenant($tenant);
        $definition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::VALIDATION_RULE,
            'key' => 'lead.invalid_rule',
            'label' => 'Invalid Rule',
        ]);

        foreach ([SystemAbility::EDIT_CONFIGURATION_DRAFTS, SystemAbility::PUBLISH_CONFIGURATION] as $ability) {
            $this->grantPermission($tenant, $admin, $ability);
        }

        $draft = app(ConfigurationLifecycleService::class)->createDraft($definition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'expression' => [
                'type' => 'condition',
                'field' => 'missing_field',
                'operator' => 'equals',
                'value' => 'x',
            ],
        ]);

        Sanctum::actingAs($admin);

        $this->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/v1/admin/configuration/drafts/'.$draft->id.'/publish', [
                'expected_revision' => 1,
            ])
            ->assertConflict()
            ->assertJsonPath('data.status', 'blocked')
            ->assertJsonPath('data.blockers.0.code', 'invalid_expression');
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
     * @return array{Tenant, User}
     */
    private function createTenantUser(string $slug): array
    {
        $tenant = Tenant::create([
            'name' => str($slug)->headline()->toString(),
            'slug' => $slug,
        ]);

        $user = User::create([
            'name' => str($slug)->headline()->toString(),
            'email' => $slug.'@example.test',
            'password' => Hash::make('Password123!'),
        ]);

        $tenant->users()->attach($user, [
            'status' => TenantMembership::STATUS_ACTIVE,
            'activated_at' => now(),
        ]);

        return [$tenant, $user];
    }

    private function grantPermission(Tenant $tenant, User $user, string $ability): void
    {
        app(TenantContext::class)->setTenant($tenant);

        $role = Role::create([
            'key' => 'role-'.str($ability)->replace('.', '-')->toString(),
            'name' => 'Role '.$ability,
        ]);

        $permissionSet = PermissionSet::create([
            'key' => 'set-'.str($ability)->replace('.', '-')->toString(),
            'name' => 'Permission Set '.$ability,
        ]);

        $permission = Permission::query()
            ->where('key', $ability)
            ->sole();

        DB::table('permission_set_permissions')->insert([
            'permission_set_id' => $permissionSet->id,
            'permission_id' => $permission->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('role_permission_set')->insert([
            'tenant_id' => $tenant->id,
            'role_id' => $role->id,
            'permission_set_id' => $permissionSet->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tenant_user_roles')->insert([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role_id' => $role->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
