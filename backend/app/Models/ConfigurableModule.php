<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class ConfigurableModule extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'tenant_id',
        'key',
        'singular_label',
        'plural_label',
        'description',
        'status',
        'is_core',
        'is_system_defined',
        'is_operational',
        'supports_custom_fields',
        'supports_layouts',
        'supports_list_views',
        'searchable',
        'primary_display_field_key',
        'ownership_policy',
        'audit_policy',
        'soft_delete_policy',
        'source_phase',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $module): void {
            if (! $module->getOriginal('is_system_defined')) {
                return;
            }

            $protectedFields = [
                'key',
                'is_core',
                'is_system_defined',
                'is_operational',
                'supports_custom_fields',
                'supports_layouts',
                'supports_list_views',
                'primary_display_field_key',
                'ownership_policy',
                'audit_policy',
                'soft_delete_policy',
                'source_phase',
            ];

            if ($module->isDirty($protectedFields)) {
                throw new LogicException('System-defined configurable module target boundaries cannot be changed by tenant configuration.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_core' => 'boolean',
            'is_system_defined' => 'boolean',
            'is_operational' => 'boolean',
            'supports_custom_fields' => 'boolean',
            'supports_layouts' => 'boolean',
            'supports_list_views' => 'boolean',
            'searchable' => 'boolean',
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
     * @return HasMany<CustomFieldDefinition, $this>
     */
    public function customFields(): HasMany
    {
        return $this->hasMany(CustomFieldDefinition::class);
    }
}
