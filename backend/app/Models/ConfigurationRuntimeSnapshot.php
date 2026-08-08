<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfigurationRuntimeSnapshot extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'definition_id',
        'source_version_id',
        'config_type',
        'module_key',
        'snapshot_version',
        'cache_key',
        'payload',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'generated_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationDefinition, $this>
     */
    public function definition(): BelongsTo
    {
        return $this->belongsTo(ConfigurationDefinition::class, 'definition_id');
    }

    /**
     * @return BelongsTo<ConfigurationVersion, $this>
     */
    public function sourceVersion(): BelongsTo
    {
        return $this->belongsTo(ConfigurationVersion::class, 'source_version_id');
    }
}
