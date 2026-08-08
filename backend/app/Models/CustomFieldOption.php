<?php

namespace App\Models;

use App\Support\Configuration\CustomFieldTypeRegistry;
use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;
use LogicException;

class CustomFieldOption extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'custom_field_definition_id',
        'value',
        'label',
        'display_order',
        'color',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $option): void {
            if (! is_string($option->value) || preg_match('/^[a-z][a-z0-9_]*$/', $option->value) !== 1) {
                throw new InvalidArgumentException('Custom field option value must be lower snake case and start with a letter.');
            }

            $field = CustomFieldDefinition::query()->findOrFail($option->custom_field_definition_id);

            if (! CustomFieldTypeRegistry::supportsOptions($field->field_type)) {
                throw new LogicException('Options can only be attached to option-based custom field types.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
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
     * @return BelongsTo<CustomFieldDefinition, $this>
     */
    public function customFieldDefinition(): BelongsTo
    {
        return $this->belongsTo(CustomFieldDefinition::class);
    }
}
