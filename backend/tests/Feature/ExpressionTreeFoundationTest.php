<?php

namespace Tests\Feature;

use App\Models\ConfigurableModule;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\ExpressionOperator;
use App\Support\Configuration\ExpressionValidator;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpressionTreeFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_expression_tree_can_reference_tenant_scoped_fields(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-valid');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);
        $this->createField($module, 'segment', CustomFieldType::PICKLIST);
        $this->createField($module, 'external_note', CustomFieldType::TEXT);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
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
                    'type' => 'group',
                    'operator' => 'or',
                    'children' => [
                        [
                            'type' => 'condition',
                            'field' => 'segment',
                            'operator' => ExpressionOperator::IN,
                            'value' => ['enterprise', 'strategic'],
                        ],
                        [
                            'type' => 'condition',
                            'field' => 'external_note',
                            'operator' => ExpressionOperator::CONTAINS,
                            'value' => 'urgent',
                        ],
                    ],
                ],
            ],
        ]);

        $this->assertTrue($result->valid);
        $this->assertSame(3, $result->conditionCount);
        $this->assertSame(['priority_score', 'segment', 'external_note'], $result->referencedFields);
    }

    public function test_operator_must_be_compatible_with_field_type(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-operator');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::CONTAINS,
            'value' => '5',
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Operator [contains] is not compatible with field [priority_score] of type [integer].', $result->errors);
    }

    public function test_value_shape_must_match_operator_and_field_type(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-value');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::GREATER_THAN,
            'value' => 'high',
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Operator [greater_than] requires numeric values for field [priority_score].', $result->errors);
    }

    public function test_unknown_field_is_rejected_for_current_module_target(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-unknown-field');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'score_from_other_module',
            'operator' => ExpressionOperator::EQUALS,
            'value' => 1,
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Unknown field [score_from_other_module] for this module target.', $result->errors);
    }

    public function test_expression_fields_are_tenant_scoped(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('expression-tenant-a');
        [$tenantB, $moduleB] = $this->createTenantAndLeadModule('expression-tenant-b');

        app(TenantContext::class)->setTenant($tenantA);
        $this->createField($moduleA, 'priority_score', CustomFieldType::INTEGER);

        app(TenantContext::class)->setTenant($tenantB);
        $result = app(ExpressionValidator::class)->validateForModule($moduleB, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::EQUALS,
            'value' => 1,
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Unknown field [priority_score] for this module target.', $result->errors);
    }

    public function test_expression_rejects_raw_sql_or_script_like_payload_keys(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-unsafe');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::EQUALS,
            'value' => 1,
            'sql' => 'drop table tenants',
            'script' => 'return true;',
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Expression node contains unsupported key [sql].', $result->errors);
        $this->assertContains('Expression node contains unsupported key [script].', $result->errors);
    }

    public function test_expression_depth_is_limited(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-depth');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $node = [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::EQUALS,
            'value' => 1,
        ];

        for ($i = 0; $i < ExpressionValidator::MAX_DEPTH; $i++) {
            $node = [
                'type' => 'group',
                'operator' => 'and',
                'children' => [$node],
            ];
        }

        $result = app(ExpressionValidator::class)->validateForModule($module, $node);

        $this->assertFalse($result->valid);
        $this->assertContains('Expression exceeds the maximum depth of '.ExpressionValidator::MAX_DEPTH.'.', $result->errors);
    }

    public function test_expression_condition_count_is_limited(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-count');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $children = [];
        for ($i = 0; $i <= ExpressionValidator::MAX_CONDITIONS; $i++) {
            $children[] = [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::EQUALS,
                'value' => $i,
            ];
        }

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'group',
            'operator' => 'or',
            'children' => $children,
        ]);

        $this->assertFalse($result->valid);
        $this->assertSame(ExpressionValidator::MAX_CONDITIONS + 1, $result->conditionCount);
        $this->assertContains('Expression exceeds the maximum condition count of '.ExpressionValidator::MAX_CONDITIONS.'.', $result->errors);
    }

    public function test_null_operators_must_not_include_values(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-null');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $result = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::IS_NULL,
            'value' => 1,
        ]);

        $this->assertFalse($result->valid);
        $this->assertContains('Operator [is_null] must not include a value.', $result->errors);
    }

    public function test_validation_result_is_serializable_for_future_configuration_api(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('expression-serialize');
        app(TenantContext::class)->setTenant($tenant);

        $this->createField($module, 'priority_score', CustomFieldType::INTEGER);

        $payload = app(ExpressionValidator::class)->validateForModule($module, [
            'type' => 'condition',
            'field' => 'priority_score',
            'operator' => ExpressionOperator::GREATER_THAN_OR_EQUAL,
            'value' => 10,
        ])->toArray();

        $this->assertTrue($payload['valid']);
        $this->assertSame(['priority_score'], $payload['referenced_fields']);
        $this->assertSame(1, $payload['condition_count']);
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

    private function createField(ConfigurableModule $module, string $apiName, string $fieldType): CustomFieldDefinition
    {
        return CustomFieldDefinition::create([
            'configurable_module_id' => $module->id,
            'api_name' => $apiName,
            'label' => str($apiName)->replace('_', ' ')->headline()->toString(),
            'field_type' => $fieldType,
        ]);
    }
}
