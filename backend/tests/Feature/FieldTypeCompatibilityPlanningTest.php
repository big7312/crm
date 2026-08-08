<?php

namespace Tests\Feature;

use App\Models\ConfigurableModule;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\CustomFieldTypeChangePlanner;
use App\Support\Configuration\FieldTypeChangeClassification;
use App\Support\Configuration\FieldTypeCompatibilityMatrix;
use App\Support\Configuration\UnknownCustomFieldTypeException;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class FieldTypeCompatibilityPlanningTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_type_change_is_a_noop(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::TEXT, CustomFieldType::TEXT);

        $this->assertSame(FieldTypeChangeClassification::NO_CHANGE, $plan->classification);
        $this->assertTrue($plan->canApplyDirectly);
        $this->assertFalse($plan->requiresImpactAnalysis);
        $this->assertFalse($plan->requiresDataMigration);
    }

    public function test_safe_widening_change_can_apply_directly(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::INTEGER, CustomFieldType::DECIMAL);

        $this->assertSame(FieldTypeChangeClassification::NON_BREAKING, $plan->classification);
        $this->assertTrue($plan->canApplyDirectly);
        $this->assertFalse($plan->requiresDataMigration);
        $this->assertNotEmpty($plan->warnings);
    }

    public function test_potentially_breaking_change_requires_impact_analysis(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::PICKLIST, CustomFieldType::TEXT);

        $this->assertSame(FieldTypeChangeClassification::POTENTIALLY_BREAKING, $plan->classification);
        $this->assertFalse($plan->canApplyDirectly);
        $this->assertTrue($plan->requiresImpactAnalysis);
        $this->assertFalse($plan->requiresDataMigration);
        $this->assertContains('Run dependency impact analysis before publish.', $plan->preChecks);
    }

    public function test_narrowing_change_requires_data_migration(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::TEXT, CustomFieldType::INTEGER);

        $this->assertSame(FieldTypeChangeClassification::DATA_MIGRATION_REQUIRED, $plan->classification);
        $this->assertFalse($plan->canApplyDirectly);
        $this->assertTrue($plan->requiresDataMigration);
        $this->assertContains('Direct field type change is blocked until a migration plan is attached.', $plan->blockers);
        $this->assertContains('Validate all existing values against the target field type.', $plan->preChecks);
    }

    public function test_destructive_change_is_blocked_with_explicit_data_loss_warning(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::MULTI_SELECT, CustomFieldType::PICKLIST);

        $this->assertSame(FieldTypeChangeClassification::DESTRUCTIVE, $plan->classification);
        $this->assertFalse($plan->canApplyDirectly);
        $this->assertTrue($plan->requiresDataMigration);
        $this->assertTrue($plan->isDestructive);
        $this->assertContains('Destructive field type change cannot be published without explicit migration and stakeholder approval.', $plan->blockers);
    }

    public function test_unsupported_direct_change_returns_forbidden_plan(): void
    {
        $plan = FieldTypeCompatibilityMatrix::plan(CustomFieldType::BOOLEAN, CustomFieldType::DATE);

        $this->assertSame(FieldTypeChangeClassification::FORBIDDEN_DIRECT_CHANGE, $plan->classification);
        $this->assertFalse($plan->canApplyDirectly);
        $this->assertTrue($plan->requiresImpactAnalysis);
        $this->assertTrue($plan->isDestructive);
        $this->assertContains('Use a replacement field and deprecate the original field when no safe conversion exists.', $plan->rollbackRequirements);
    }

    public function test_unknown_types_are_rejected_before_planning(): void
    {
        $this->expectException(UnknownCustomFieldTypeException::class);

        FieldTypeCompatibilityMatrix::plan(CustomFieldType::TEXT, 'script');
    }

    public function test_plan_can_be_serialized_for_future_impact_api(): void
    {
        $payload = FieldTypeCompatibilityMatrix::plan(CustomFieldType::TEXT, CustomFieldType::INTEGER)->toArray();

        $this->assertSame(CustomFieldType::TEXT, $payload['from_type']);
        $this->assertSame(CustomFieldType::INTEGER, $payload['to_type']);
        $this->assertSame(FieldTypeChangeClassification::DATA_MIGRATION_REQUIRED, $payload['classification']);
        $this->assertIsArray($payload['migration_requirements']);
    }

    public function test_planner_uses_the_current_tenant_scoped_field_type(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('compatibility-planner');

        app(TenantContext::class)->setTenant($tenant);

        $field = CustomFieldDefinition::create([
            'configurable_module_id' => $module->id,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
            'field_type' => CustomFieldType::INTEGER,
        ]);

        $plan = app(CustomFieldTypeChangePlanner::class)->planForField($field, CustomFieldType::DECIMAL);

        $this->assertSame(CustomFieldType::INTEGER, $plan->fromType);
        $this->assertSame(CustomFieldType::DECIMAL, $plan->toType);
        $this->assertSame(FieldTypeChangeClassification::NON_BREAKING, $plan->classification);
    }

    public function test_custom_field_model_still_blocks_direct_field_type_updates(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('compatibility-direct-block');

        app(TenantContext::class)->setTenant($tenant);

        $field = CustomFieldDefinition::create([
            'configurable_module_id' => $module->id,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
            'field_type' => CustomFieldType::INTEGER,
        ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Custom field technical boundaries cannot be changed directly.');

        $field->update([
            'field_type' => CustomFieldType::DECIMAL,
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
}
