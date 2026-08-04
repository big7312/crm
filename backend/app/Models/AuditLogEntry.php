<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AuditLogEntry extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $fillable = [
        'id',
        'tenant_id',
        'actor_id',
        'action',
        'entity_type',
        'entity_id',
        'before',
        'after',
        'metadata',
        'correlation_id',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'metadata' => 'array',
            'occurred_at' => 'immutable_datetime',
        ];
    }
}
