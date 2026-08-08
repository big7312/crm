<?php

namespace App\Models;

use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\CustomFieldTypeRegistry;
use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;
use LogicException;

class CustomFieldDefinition extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'tenant_id',
        'configurable_module_id',
        'configuration_definition_id',
        'api_name',
        'label',
        'description',
        'field_type',
        'status',
        'is_system_defined',
        'is_required',
        'searchable',
        'filterable',
        'sortable',
        'unique_value',
        'sensitivity_classification',
        'default_value',
        'validation_rules',
        'ui_options',
        'display_order',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $field): void {
            $field->validateApiName();
            CustomFieldTypeRegistry::get($field->field_type);
            $field->validateModuleSupport();
            $field->validateConfigurationDefinition();
        });

        static::updating(function (self $field): void {
            $protectedFields = [
                'configurable_module_id',
                'configuration_definition_id',
                'api_name',
                'field_type',
                'is_system_defined',
            ];

            if ($field->isDirty($protectedFields)) {
                throw new LogicException('Custom field technical boundaries cannot be changed directly.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_system_defined' => 'boolean',
            'is_required' => 'boolean',
            'searchable' => 'boolean',
            'filterable' => 'boolean',
            'sortable' => 'boolean',
            'unique_value' => 'boolean',
            'default_value' => 'array',
            'validation_rules' => 'array',
            'ui_options' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @return BelongsTo<ConfigurableModule, $this>
     */
    public function configurableModule(): BelongsTo
    {
        return $this->belongsTo(ConfigurableModule::class);
    }

    /**
     * @return BelongsTo<ConfigurationDefinition, $this>
     */
    public function configurationDefinition(): BelongsTo
    {
        return $this->belongsTo(ConfigurationDefinition::class);
    }

    /**
     * @return HasMany<CustomFieldOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(CustomFieldOption::class);
    }

    private function validateApiName(): void
    {
        if (! is_string($this->api_name) || preg_match('/^[a-z][a-z0-9_]*$/', $this->api_name) !== 1) {
            throw new InvalidArgumentException('Custom field api_name must be lower snake case and start with a letter.');
        }
    }

    private function validateModuleSupport(): void
    {
        $module = ConfigurableModule::query()->findOrFail($this->configurable_module_id);

        if (! $module->supports_custom_fields) {
            throw new LogicException('The selected module target does not support custom fields.');
        }
    }

    private function validateConfigurationDefinition(): void
    {
        if ($this->configuration_definition_id === null) {
            return;
        }

        $definition = ConfigurationDefinition::query()->findOrFail($this->configuration_definition_id);

        if ($definition->config_type !== ConfigurationType::CUSTOM_FIELD) {
            throw new LogicException('Custom field metadata must reference a custom_field configuration definition.');
        }
    }
}
