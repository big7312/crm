<?php

namespace App\Models;

use App\Support\Tenant\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BusinessEvent extends Model
{
    use BelongsToTenant;
    use HasUuids;

    protected $table = 'business_event_ledger';

    protected $primaryKey = 'event_id';

    protected $fillable = [
        'event_id',
        'tenant_id',
        'event_type',
        'entity_type',
        'entity_id',
        'occurred_at',
        'actor_id',
        'correlation_id',
        'causation_id',
        'metadata',
        'dispatched_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'occurred_at' => 'immutable_datetime',
            'dispatched_at' => 'immutable_datetime',
        ];
    }

    public function uniqueIds(): array
    {
        return ['event_id'];
    }
}
