<?php

namespace App\Application\Admin;

use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccessConfigurationService
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly OrganizationChangeRecorder $organizationChangeRecorder,
    ) {}

    /**
     * @param  array{key: string, name: string, description?: string|null, permission_keys?: list<string>}  $attributes
     */
    public function createPermissionSet(array $attributes, ?User $actor = null): PermissionSet
    {
        $this->ensureUniquePermissionSetKey($attributes['key']);

        $permissionSet = DB::transaction(function () use ($attributes): PermissionSet {
            $permissionSet = PermissionSet::create([
                'key' => $attributes['key'],
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
                'status' => 'active',
                'is_system_managed' => false,
            ]);

            $this->syncPermissionSetPermissions($permissionSet, $attributes['permission_keys'] ?? []);

            return $permissionSet->refresh()->load('permissions');
        });

        $this->organizationChangeRecorder->created(
            'PermissionSetCreated',
            'PermissionSet',
            $permissionSet->id,
            $this->permissionSetSnapshot($permissionSet),
            ['permission_keys' => $this->permissionKeys($permissionSet)],
            $actor,
        );

        return $permissionSet;
    }

    /**
     * @param  array{key: string, name: string, description?: string|null, permission_keys?: list<string>}  $attributes
     */
    public function updatePermissionSet(string $permissionSetId, array $attributes, ?User $actor = null): PermissionSet
    {
        $permissionSet = PermissionSet::query()->findOrFail($permissionSetId);
        $this->ensureTenantManaged($permissionSet, 'permission_set');
        $this->ensureUniquePermissionSetKey($attributes['key'], $permissionSet->id);
        $before = $this->permissionSetSnapshot($permissionSet->load('permissions'));

        $permissionSet = DB::transaction(function () use ($attributes, $permissionSet): PermissionSet {
            $permissionSet->forceFill([
                'key' => $attributes['key'],
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
            ])->save();

            $this->syncPermissionSetPermissions($permissionSet, $attributes['permission_keys'] ?? []);

            return $permissionSet->refresh()->load('permissions');
        });

        $this->organizationChangeRecorder->updated(
            'PermissionSetUpdated',
            'PermissionSet',
            $permissionSet->id,
            $before,
            $this->permissionSetSnapshot($permissionSet),
            ['permission_keys' => $this->permissionKeys($permissionSet)],
            $actor,
        );

        return $permissionSet;
    }

    public function archivePermissionSet(string $permissionSetId, ?User $actor = null): PermissionSet
    {
        $permissionSet = PermissionSet::query()->findOrFail($permissionSetId);
        $this->ensureTenantManaged($permissionSet, 'permission_set');
        $before = $this->permissionSetSnapshot($permissionSet->load('permissions'));

        $permissionSet->forceFill(['status' => 'archived'])->save();
        $permissionSet->delete();

        $this->organizationChangeRecorder->archived(
            'PermissionSetArchived',
            'PermissionSet',
            $permissionSet->id,
            $before,
            $this->permissionSetSnapshot($permissionSet),
            ['permission_keys' => $this->permissionKeys($permissionSet)],
            $actor,
        );

        return $permissionSet;
    }

    /**
     * @param  array{key: string, name: string, description?: string|null, permission_set_ids?: list<string>}  $attributes
     */
    public function createRole(array $attributes, ?User $actor = null): Role
    {
        $this->ensureUniqueRoleKey($attributes['key']);

        $role = DB::transaction(function () use ($attributes): Role {
            $role = Role::create([
                'key' => $attributes['key'],
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
                'status' => 'active',
                'is_system_managed' => false,
            ]);

            $this->syncRolePermissionSets($role, $attributes['permission_set_ids'] ?? []);

            return $role->refresh()->load('permissionSets');
        });

        $this->organizationChangeRecorder->created(
            'RoleCreated',
            'Role',
            $role->id,
            $this->roleSnapshot($role),
            ['permission_set_ids' => $this->permissionSetIds($role)],
            $actor,
        );

        return $role;
    }

    /**
     * @param  array{key: string, name: string, description?: string|null, permission_set_ids?: list<string>}  $attributes
     */
    public function updateRole(string $roleId, array $attributes, ?User $actor = null): Role
    {
        $role = Role::query()->findOrFail($roleId);
        $this->ensureTenantManaged($role, 'role');
        $this->ensureUniqueRoleKey($attributes['key'], $role->id);
        $before = $this->roleSnapshot($role->load('permissionSets'));

        $role = DB::transaction(function () use ($attributes, $role): Role {
            $role->forceFill([
                'key' => $attributes['key'],
                'name' => $attributes['name'],
                'description' => $attributes['description'] ?? null,
            ])->save();

            $this->syncRolePermissionSets($role, $attributes['permission_set_ids'] ?? []);

            return $role->refresh()->load('permissionSets');
        });

        $this->organizationChangeRecorder->updated(
            'RoleUpdated',
            'Role',
            $role->id,
            $before,
            $this->roleSnapshot($role),
            ['permission_set_ids' => $this->permissionSetIds($role)],
            $actor,
        );

        return $role;
    }

    public function archiveRole(string $roleId, ?User $actor = null): Role
    {
        $role = Role::query()->findOrFail($roleId);
        $this->ensureTenantManaged($role, 'role');
        $before = $this->roleSnapshot($role->load('permissionSets'));

        $role->forceFill(['status' => 'archived'])->save();
        $role->delete();

        $this->organizationChangeRecorder->archived(
            'RoleArchived',
            'Role',
            $role->id,
            $before,
            $this->roleSnapshot($role),
            ['permission_set_ids' => $this->permissionSetIds($role)],
            $actor,
        );

        return $role;
    }

    /**
     * @param  list<string>  $permissionKeys
     */
    private function syncPermissionSetPermissions(PermissionSet $permissionSet, array $permissionKeys): void
    {
        $permissionKeys = array_values(array_unique($permissionKeys));

        $permissions = Permission::query()
            ->whereIn('key', $permissionKeys)
            ->where('is_tenant_assignable', true)
            ->get();

        if ($permissions->count() !== count($permissionKeys)) {
            throw ValidationException::withMessages([
                'permission_keys' => ['All permissions must be tenant assignable platform permissions.'],
            ]);
        }

        $permissionSet->permissions()->sync($permissions->pluck('id')->all());
    }

    /**
     * @param  list<string>  $permissionSetIds
     */
    private function syncRolePermissionSets(Role $role, array $permissionSetIds): void
    {
        $permissionSetIds = array_values(array_unique($permissionSetIds));

        if ($permissionSetIds === []) {
            $role->permissionSets()->sync([]);

            return;
        }

        $permissionSetCount = PermissionSet::query()
            ->whereIn('id', $permissionSetIds)
            ->where('status', 'active')
            ->count();

        if ($permissionSetCount !== count($permissionSetIds)) {
            throw ValidationException::withMessages([
                'permission_set_ids' => ['All permission sets must be active permission sets in the current tenant.'],
            ]);
        }

        $syncPayload = collect($permissionSetIds)
            ->mapWithKeys(fn (string $permissionSetId): array => [
                $permissionSetId => [
                    'tenant_id' => $this->tenantContext->tenantId(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ])
            ->all();

        $role->permissionSets()->sync($syncPayload);
    }

    private function ensureUniquePermissionSetKey(string $key, ?string $ignoreId = null): void
    {
        $query = PermissionSet::withoutGlobalScopes()
            ->where('tenant_id', $this->tenantContext->tenantId())
            ->where('key', $key);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'key' => ['The permission set key is already used in this tenant.'],
            ]);
        }
    }

    private function ensureUniqueRoleKey(string $key, ?string $ignoreId = null): void
    {
        $query = Role::withoutGlobalScopes()
            ->where('tenant_id', $this->tenantContext->tenantId())
            ->where('key', $key);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'key' => ['The role key is already used in this tenant.'],
            ]);
        }
    }

    private function ensureTenantManaged(Role|PermissionSet $model, string $field): void
    {
        if ($model->is_system_managed) {
            throw ValidationException::withMessages([
                $field => ['System-managed access configuration cannot be modified by tenant administrators.'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function permissionSetSnapshot(PermissionSet $permissionSet): array
    {
        return [
            'id' => $permissionSet->id,
            'key' => $permissionSet->key,
            'name' => $permissionSet->name,
            'description' => $permissionSet->description,
            'status' => $permissionSet->status,
            'is_system_managed' => $permissionSet->is_system_managed,
            'permission_keys' => $this->permissionKeys($permissionSet),
            'deleted_at' => $permissionSet->deleted_at?->toJSON(),
        ];
    }

    /**
     * @return list<string>
     */
    private function permissionKeys(PermissionSet $permissionSet): array
    {
        return $permissionSet->permissions
            ->pluck('key')
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function roleSnapshot(Role $role): array
    {
        return [
            'id' => $role->id,
            'key' => $role->key,
            'name' => $role->name,
            'description' => $role->description,
            'status' => $role->status,
            'is_system_managed' => $role->is_system_managed,
            'permission_set_ids' => $this->permissionSetIds($role),
            'deleted_at' => $role->deleted_at?->toJSON(),
        ];
    }

    /**
     * @return list<string>
     */
    private function permissionSetIds(Role $role): array
    {
        return $role->permissionSets
            ->pluck('id')
            ->values()
            ->all();
    }
}
