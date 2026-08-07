<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TenantMembership extends Pivot
{
    public const STATUS_INVITED = 'invited';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_REMOVED = 'removed';

    protected $table = 'tenant_user';

    public $incrementing = false;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'status',
        'invited_at',
        'activated_at',
        'suspended_at',
        'removed_at',
        'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'invited_at' => 'datetime',
            'activated_at' => 'datetime',
            'suspended_at' => 'datetime',
            'removed_at' => 'datetime',
            'last_accessed_at' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->removed_at === null
            && $this->suspended_at === null;
    }
}
