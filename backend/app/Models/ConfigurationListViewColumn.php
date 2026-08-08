<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class ConfigurationListViewColumn extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'list_view_id',
        'custom_field_definition_id',
        'display_order',
        'is_sortable',
        'width',
        'ui_options',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $column): void {
            $column->validateFieldBelongsToListViewModule();
        });
    }

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_sortable' => 'boolean',
            'ui_options' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationListView, $this>
     */
    public function listView(): BelongsTo
    {
        return $this->belongsTo(ConfigurationListView::class, 'list_view_id');
    }

    /**
     * @return BelongsTo<CustomFieldDefinition, $this>
     */
    public function customFieldDefinition(): BelongsTo
    {
        return $this->belongsTo(CustomFieldDefinition::class);
    }

    private function validateFieldBelongsToListViewModule(): void
    {
        $view = ConfigurationListView::query()->findOrFail($this->list_view_id);
        $field = CustomFieldDefinition::query()->findOrFail($this->custom_field_definition_id);

        if ($field->configurable_module_id !== $view->configurable_module_id) {
            throw new LogicException('List view column must reference a custom field from the same module target.');
        }
    }
}
