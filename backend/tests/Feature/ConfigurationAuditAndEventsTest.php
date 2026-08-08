<?php

namespace Tests\Feature;

use App\Application\Configuration\ConfigurationLifecycleService;
use App\Models\AuditLogEntry;
use App\Models\ConfigurableModule;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationVersion;
use App\Models\BusinessEvent;
use App\Models\CustomFieldDefinition;
use App\Models\Tenant;
use App\Support\Audit\AuditAction;
use App\Support\Configuration\ConfigurableModuleCatalog;
use App\Support\Configuration\ConfigurableModuleSynchronizer;
use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldType;
use App\Support\Configuration\ExpressionOperator;
use App\Support\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfigurationAuditAndEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_configuration_draft_lifecycle_records_audit_and_business_events(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('configuration-audit-draft');
        app(TenantContext::class)->setTenant($tenant);
        $field = $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        $draft = app(ConfigurationLifecycleService::class)->createDraft(
            $field->configurationDefinition()->firstOrFail(),
            [
                'module_key' => ConfigurableModuleCatalog::LEAD,
                'api_name' => 'priority_score',
                'password' => 'not-for-audit',
            ],
            'Create priority score.',
        );

        $updated = app(ConfigurationLifecycleService::class)->updateDraft($draft, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
            'label' => 'Priority Score',
        ], 1);

        app(ConfigurationLifecycleService::class)->validate($updated);

        $this->assertSame(3, AuditLogEntry::query()
            ->where('entity_type', 'ConfigurationVersion')
            ->where('entity_id', $draft->id)
            ->count());

        $createdAudit = AuditLogEntry::query()
            ->where('entity_id', $draft->id)
            ->where('action', AuditAction::CREATED)
            ->sole();

        $this->assertSame('ConfigurationDraftCreated', $createdAudit->metadata['business_event_type']);
        $this->assertSame('[redacted]', $createdAudit->after['payload']['password']);

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'ConfigurationDraftCreated')
            ->where('entity_type', 'ConfigurationVersion')
            ->where('entity_id', $draft->id)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'ConfigurationDraftUpdated')
            ->where('entity_id', $draft->id)
            ->where('metadata->config_type', ConfigurationType::CUSTOM_FIELD)
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'ConfigurationDraftValidated')
            ->where('entity_id', $draft->id)
            ->count());
    }

    public function test_blocked_and_successful_publish_record_audit_and_events(): void
    {
        [$tenant, $module] = $this->createTenantAndLeadModule('configuration-audit-publish');
        app(TenantContext::class)->setTenant($tenant);
        $this->createCustomField($module, 'priority_score', CustomFieldType::INTEGER);

        $invalidDefinition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::VALIDATION_RULE,
            'key' => 'lead.invalid_priority_rule',
            'label' => 'Invalid Priority Rule',
        ]);

        $invalidDraft = app(ConfigurationLifecycleService::class)->createDraft($invalidDefinition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'expression' => [
                'type' => 'condition',
                'field' => 'missing_field',
                'operator' => ExpressionOperator::EQUALS,
                'value' => 'x',
            ],
        ]);

        $blockedRun = app(ConfigurationLifecycleService::class)->publish($invalidDraft, 1);

        $validDefinition = ConfigurationDefinition::create([
            'config_type' => ConfigurationType::VALIDATION_RULE,
            'key' => 'lead.valid_priority_rule',
            'label' => 'Valid Priority Rule',
        ]);

        $validDraft = app(ConfigurationLifecycleService::class)->createDraft($validDefinition, [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'expression' => [
                'type' => 'condition',
                'field' => 'priority_score',
                'operator' => ExpressionOperator::GREATER_THAN,
                'value' => 50,
            ],
        ]);

        $succeededRun = app(ConfigurationLifecycleService::class)->publish($validDraft, 1);

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'ConfigurationPublishBlocked')
            ->where('entity_type', 'ConfigurationPublishRun')
            ->where('entity_id', $blockedRun->id)
            ->where('metadata->definition_key', 'lead.invalid_priority_rule')
            ->count());

        $this->assertSame(1, BusinessEvent::query()
            ->where('event_type', 'ConfigurationPublished')
            ->where('entity_type', 'ConfigurationVersion')
            ->where('entity_id', $validDraft->id)
            ->where('metadata->publish_run_id', $succeededRun->id)
            ->count());

        $publishAudit = AuditLogEntry::query()
            ->where('entity_type', 'ConfigurationVersion')
            ->where('entity_id', $validDraft->id)
            ->where('metadata->business_event_type', 'ConfigurationPublished')
            ->sole();

        $this->assertSame(ConfigurationVersion::STATUS_PUBLISHED, $publishAudit->after['status']);
    }

    public function test_configuration_audit_and_events_are_tenant_scoped(): void
    {
        [$tenantA, $moduleA] = $this->createTenantAndLeadModule('configuration-audit-a');
        [$tenantB, $moduleB] = $this->createTenantAndLeadModule('configuration-audit-b');

        app(TenantContext::class)->setTenant($tenantA);
        $fieldA = $this->createCustomField($moduleA, 'priority_score', CustomFieldType::INTEGER);
        app(ConfigurationLifecycleService::class)->createDraft($fieldA->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
        ]);

        app(TenantContext::class)->setTenant($tenantB);
        $fieldB = $this->createCustomField($moduleB, 'priority_score', CustomFieldType::INTEGER);
        app(ConfigurationLifecycleService::class)->createDraft($fieldB->configurationDefinition()->firstOrFail(), [
            'module_key' => ConfigurableModuleCatalog::LEAD,
            'api_name' => 'priority_score',
        ]);

        $this->assertSame(1, AuditLogEntry::query()->where('metadata->definition_id', $fieldB->configuration_definition_id)->count());
        $this->assertSame(1, BusinessEvent::query()->where('metadata->definition_id', $fieldB->configuration_definition_id)->count());

        app(TenantContext::class)->setTenant($tenantA);

        $this->assertSame(1, AuditLogEntry::query()->where('metadata->definition_id', $fieldA->configuration_definition_id)->count());
        $this->assertSame(1, BusinessEvent::query()->where('metadata->definition_id', $fieldA->configuration_definition_id)->count());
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

        return [
            $tenant,
            ConfigurableModule::query()->where('key', ConfigurableModuleCatalog::LEAD)->firstOrFail(),
        ];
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
}
