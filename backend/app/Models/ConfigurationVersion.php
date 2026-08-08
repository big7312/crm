<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class ConfigurationVersion extends Model
{
    use BelongsToTenant;
    use HasUuids;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_DEPRECATED = 'deprecated';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'tenant_id',
        'definition_id',
        'version',
        'revision',
        'status',
        'payload',
        'validation_result',
        'change_summary',
        'created_by_user_id',
        'updated_by_user_id',
        'published_by_user_id',
        'published_at',
        'deprecated_at',
        'archived_at',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $version): void {
            if ($version->getOriginal('status') === self::STATUS_PUBLISHED && $version->isDirty()) {
                throw new LogicException('Published configuration versions are immutable.');
            }
        });

        static::deleting(function (self $version): void {
            if ($version->status === self::STATUS_PUBLISHED) {
                throw new LogicException('Published configuration versions cannot be deleted.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'validation_result' => 'array',
            'published_at' => 'immutable_datetime',
            'deprecated_at' => 'immutable_datetime',
            'archived_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationDefinition, $this>
     */
    public function definition(): BelongsTo
    {
        return $this->belongsTo(ConfigurationDefinition::class, 'definition_id');
    }
}
