<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfigurationPublishRun extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_PENDING = 'pending';

    public const STATUS_SUCCEEDED = 'succeeded';

    public const STATUS_FAILED = 'failed';

    public const STATUS_BLOCKED = 'blocked';

    protected $fillable = [
        'tenant_id',
        'definition_id',
        'version_id',
        'status',
        'started_by_user_id',
        'completed_by_user_id',
        'result',
        'blockers',
        'warnings',
        'informational_impacts',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'result' => 'array',
            'blockers' => 'array',
            'warnings' => 'array',
            'informational_impacts' => 'array',
            'started_at' => 'immutable_datetime',
            'completed_at' => 'immutable_datetime',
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
    public function version(): BelongsTo
    {
        return $this->belongsTo(ConfigurationVersion::class, 'version_id');
    }
}
