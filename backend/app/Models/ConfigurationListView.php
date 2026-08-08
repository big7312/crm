<?php

namespace App\Models;

use App\Support\Configuration\ConfigurationType;
use App\Support\Configuration\ExpressionValidator;
use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;
use LogicException;

class ConfigurationListView extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    public const SCOPE_TENANT = 'tenant';

    public const SCOPE_TEAM = 'team';

    public const SCOPE_PERSONAL = 'personal';

    protected $fillable = [
        'tenant_id',
        'configurable_module_id',
        'configuration_definition_id',
        'key',
        'label',
        'description',
        'status',
        'visibility_scope',
        'is_system_defined',
        'is_default',
        'filter_expression',
        'sorts',
        'ui_options',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $view): void {
            $view->validateKey();
            $view->validateModuleSupport();
            $view->validateDefinition();
            $view->validateFilterExpression();
        });

        static::updating(function (self $view): void {
            if ($view->isDirty(['configurable_module_id', 'configuration_definition_id', 'key', 'is_system_defined'])) {
                throw new LogicException('List view technical boundaries cannot be changed directly.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_system_defined' => 'boolean',
            'is_default' => 'boolean',
            'filter_expression' => 'array',
            'sorts' => 'array',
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
     * @return HasMany<ConfigurationListViewColumn, $this>
     */
    public function columns(): HasMany
    {
        return $this->hasMany(ConfigurationListViewColumn::class, 'list_view_id');
    }

    private function validateKey(): void
    {
        if (! is_string($this->key) || preg_match('/^[a-z][a-z0-9_]*$/', $this->key) !== 1) {
            throw new InvalidArgumentException('List view key must be lower snake case and start with a letter.');
        }
    }

    private function validateModuleSupport(): void
    {
        $module = ConfigurableModule::query()->findOrFail($this->configurable_module_id);

        if (! $module->supports_list_views) {
            throw new LogicException('The selected module target does not support list views.');
        }
    }

    private function validateDefinition(): void
    {
        $definition = ConfigurationDefinition::query()->findOrFail($this->configuration_definition_id);

        if ($definition->config_type !== ConfigurationType::LIST_VIEW) {
            throw new LogicException('List view metadata must reference a list_view configuration definition.');
        }
    }

    private function validateFilterExpression(): void
    {
        if ($this->filter_expression === null) {
            return;
        }

        $result = app(ExpressionValidator::class)->validateForModule(
            ConfigurableModule::query()->findOrFail($this->configurable_module_id),
            $this->filter_expression,
        );

        if (! $result->valid) {
            throw new InvalidArgumentException($result->errors[0] ?? 'List view filter expression is invalid.');
        }
    }
}
