<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class ConfigurationLayoutSection extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'layout_id',
        'key',
        'label',
        'description',
        'display_order',
        'column_count',
        'visibility_rule',
        'ui_options',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $section): void {
            if (! is_string($section->key) || preg_match('/^[a-z][a-z0-9_]*$/', $section->key) !== 1) {
                throw new InvalidArgumentException('Layout section key must be lower snake case and start with a letter.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'column_count' => 'integer',
            'visibility_rule' => 'array',
            'ui_options' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ConfigurationLayout, $this>
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(ConfigurationLayout::class, 'layout_id');
    }

    /**
     * @return HasMany<ConfigurationLayoutField, $this>
     */
    public function fields(): HasMany
    {
        return $this->hasMany(ConfigurationLayoutField::class, 'layout_section_id');
    }
}
