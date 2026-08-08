<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfigurationDependency extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const IMPACT_BLOCKER = 'blocker';

    public const IMPACT_WARNING = 'warning';

    public const IMPACT_INFORMATIONAL = 'informational';

    protected $fillable = [
        'tenant_id',
        'source_definition_id',
        'source_version_id',
        'target_definition_id',
        'target_version_id',
        'source_type',
        'target_type',
        'dependency_type',
        'impact_level',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationDefinition, $this>
     */
    public function sourceDefinition(): BelongsTo
    {
        return $this->belongsTo(ConfigurationDefinition::class, 'source_definition_id');
    }

    /**
     * @return BelongsTo<ConfigurationDefinition, $this>
     */
    public function targetDefinition(): BelongsTo
    {
        return $this->belongsTo(ConfigurationDefinition::class, 'target_definition_id');
    }
}
