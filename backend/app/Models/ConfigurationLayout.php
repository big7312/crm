<?php

namespace App\Models;

use App\Support\Configuration\ConfigurationType;
use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;
use LogicException;

class ConfigurationLayout extends Model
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
        'key',
        'label',
        'description',
        'status',
        'is_system_defined',
        'is_default',
        'applies_to_roles',
        'ui_options',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $layout): void {
            $layout->validateKey();
            $layout->validateModuleSupport();
            $layout->validateDefinition();
        });

        static::updating(function (self $layout): void {
            if ($layout->isDirty(['configurable_module_id', 'configuration_definition_id', 'key', 'is_system_defined'])) {
                throw new LogicException('Layout technical boundaries cannot be changed directly.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_system_defined' => 'boolean',
            'is_default' => 'boolean',
            'applies_to_roles' => 'array',
            'ui_options' => 'array',
        ];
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
     * @return HasMany<ConfigurationLayoutSection, $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(ConfigurationLayoutSection::class, 'layout_id');
    }

    private function validateKey(): void
    {
        if (! is_string($this->key) || preg_match('/^[a-z][a-z0-9_]*$/', $this->key) !== 1) {
            throw new InvalidArgumentException('Layout key must be lower snake case and start with a letter.');
        }
    }

    private function validateModuleSupport(): void
    {
        $module = ConfigurableModule::query()->findOrFail($this->configurable_module_id);

        if (! $module->supports_layouts) {
            throw new LogicException('The selected module target does not support layouts.');
        }
    }

    private function validateDefinition(): void
    {
        $definition = ConfigurationDefinition::query()->findOrFail($this->configuration_definition_id);

        if ($definition->config_type !== ConfigurationType::LAYOUT) {
            throw new LogicException('Layout metadata must reference a layout configuration definition.');
        }
    }
}
