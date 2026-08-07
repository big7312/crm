<?php

namespace App\Models;

use App\Support\Auth\PermissionCatalog;
use App\Support\Auth\ProtectedPermissionException;
use App\Support\Auth\UnknownPermissionException;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasUuids;

    protected static function booted(): void
    {
        static::saving(function (Permission $permission): void {
            if (! PermissionCatalog::has($permission->key)) {
                throw UnknownPermissionException::forKey($permission->key);
            }

            $definition = PermissionCatalog::get($permission->key);

            if ($permission->isDirty('is_platform_protected')
                && $permission->is_platform_protected !== $definition->isPlatformProtected) {
                throw ProtectedPermissionException::notTenantAssignable($permission->key);
            }

            if ($permission->isDirty('is_tenant_assignable')
                && $permission->is_tenant_assignable !== $definition->isTenantAssignable) {
                throw ProtectedPermissionException::notTenantAssignable($permission->key);
            }
        });
    }

    protected $fillable = [
        'key',
        'name',
        'description',
        'category',
        'is_platform_protected',
        'is_tenant_assignable',
    ];

    protected function casts(): array
    {
        return [
            'is_platform_protected' => 'boolean',
            'is_tenant_assignable' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<PermissionSet, $this>
     */
    public function permissionSets(): BelongsToMany
    {
        return $this->belongsToMany(PermissionSet::class, 'permission_set_permissions')
            ->withTimestamps();
    }
}
