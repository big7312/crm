<?php

namespace App\Models;

use App\Support\Configuration\ConfigurationTypeRegistry;
use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConfigurationDefinition extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'tenant_id',
        'config_type',
        'key',
        'label',
        'description',
        'status',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $definition): void {
            ConfigurationTypeRegistry::get($definition->config_type);
        });
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @return HasMany<ConfigurationVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(ConfigurationVersion::class, 'definition_id');
    }

    /**
     * @return HasMany<ConfigurationRuntimeSnapshot, $this>
     */
    public function runtimeSnapshots(): HasMany
    {
        return $this->hasMany(ConfigurationRuntimeSnapshot::class, 'definition_id');
    }

    /**
     * @return HasMany<CustomFieldDefinition, $this>
     */
    public function customFields(): HasMany
    {
        return $this->hasMany(CustomFieldDefinition::class);
    }
}
