<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class ConfigurationLayoutField extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'layout_section_id',
        'custom_field_definition_id',
        'display_order',
        'is_readonly',
        'is_hidden',
        'presentation_width',
        'help_text',
        'ui_options',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $placement): void {
            $placement->validateFieldBelongsToLayoutModule();
        });
    }

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_readonly' => 'boolean',
            'is_hidden' => 'boolean',
            'help_text' => 'array',
            'ui_options' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationLayoutSection, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(ConfigurationLayoutSection::class, 'layout_section_id');
    }

    /**
     * @return BelongsTo<CustomFieldDefinition, $this>
     */
    public function customFieldDefinition(): BelongsTo
    {
        return $this->belongsTo(CustomFieldDefinition::class);
    }

    private function validateFieldBelongsToLayoutModule(): void
    {
        $section = ConfigurationLayoutSection::query()->with('layout')->findOrFail($this->layout_section_id);
        $field = CustomFieldDefinition::query()->findOrFail($this->custom_field_definition_id);

        if ($field->configurable_module_id !== $section->layout?->configurable_module_id) {
            throw new LogicException('Layout field must reference a custom field from the same module target.');
        }
    }
}
