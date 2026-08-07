<?php

namespace App\Application\Admin;

use App\Models\Invitation;
use App\Models\Permission;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrganizationAdminReadService
{
    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function tenantSummary(): array
    {
        $tenant = Tenant::query()->findOrFail($this->tenantContext->tenantId());

        return [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'slug' => $tenant->slug,
            'status' => $tenant->status,
            'created_at' => $tenant->created_at?->toJSON(),
            'updated_at' => $tenant->updated_at?->toJSON(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function users(int $perPage): array
    {
        $tenantId = $this->tenantContext->tenantId();
        $paginator = User::query()
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'tenant_user.status as membership_status',
                'tenant_user.invited_at',
                'tenant_user.activated_at',
                'tenant_user.suspended_at',
                'tenant_user.removed_at',
                'tenant_user.last_accessed_at',
                'tenant_user.created_at as membership_created_at',
                'tenant_user.updated_at as membership_updated_at',
            ])
            ->join('tenant_user', 'tenant_user.user_id', '=', 'users.id')
            ->where('tenant_user.tenant_id', $tenantId)
            ->orderBy('users.name')
            ->paginate($perPage);

        $userIds = $paginator->getCollection()->pluck('id')->all();
        $rolesByUser = $this->rolesByUser($tenantId, $userIds);
        $teamsByUser = $this->teamsByUser($tenantId, $userIds);

        return $this->paginated($paginator, fn (User $user): array => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $rolesByUser->get($user->id, collect())->values()->all(),
            'teams' => $teamsByUser->get($user->id, collect())->values()->all(),
            'membership' => [
                'status' => $user->membership_status,
                'invited_at' => $this->jsonDate($user->invited_at),
                'activated_at' => $this->jsonDate($user->activated_at),
                'suspended_at' => $this->jsonDate($user->suspended_at),
                'removed_at' => $this->jsonDate($user->removed_at),
                'last_accessed_at' => $this->jsonDate($user->last_accessed_at),
                'created_at' => $this->jsonDate($user->membership_created_at),
                'updated_at' => $this->jsonDate($user->membership_updated_at),
            ],
        ]);
    }

    /**
     * @param  list<string>  $userIds
     * @return Collection<string, Collection<int, array<string, mixed>>>
     */
    private function rolesByUser(string $tenantId, array $userIds): Collection
    {
        if ($userIds === []) {
            return collect();
        }

        return DB::table('tenant_user_roles')
            ->join('roles', function ($join): void {
                $join->on('roles.id', '=', 'tenant_user_roles.role_id')
                    ->on('roles.tenant_id', '=', 'tenant_user_roles.tenant_id');
            })
            ->where('tenant_user_roles.tenant_id', $tenantId)
            ->whereIn('tenant_user_roles.user_id', $userIds)
            ->whereNull('roles.deleted_at')
            ->orderBy('roles.name')
            ->get([
                'tenant_user_roles.user_id',
                'roles.id',
                'roles.key',
                'roles.name',
                'roles.status',
                'roles.is_system_managed',
            ])
            ->groupBy('user_id')
            ->map(fn (Collection $roles): Collection => $roles->map(fn (object $role): array => [
                'id' => $role->id,
                'key' => $role->key,
                'name' => $role->name,
                'status' => $role->status,
                'is_system_managed' => (bool) $role->is_system_managed,
            ]));
    }

    /**
     * @param  list<string>  $userIds
     * @return Collection<string, Collection<int, array<string, mixed>>>
     */
    private function teamsByUser(string $tenantId, array $userIds): Collection
    {
        if ($userIds === []) {
            return collect();
        }

        return DB::table('team_user')
            ->join('teams', function ($join): void {
                $join->on('teams.id', '=', 'team_user.team_id')
                    ->on('teams.tenant_id', '=', 'team_user.tenant_id');
            })
            ->where('team_user.tenant_id', $tenantId)
            ->whereIn('team_user.user_id', $userIds)
            ->whereNull('teams.deleted_at')
            ->orderBy('teams.name')
            ->get([
                'team_user.user_id',
                'team_user.status as membership_status',
                'teams.id',
                'teams.key',
                'teams.name',
                'teams.status',
            ])
            ->groupBy('user_id')
            ->map(fn (Collection $teams): Collection => $teams->map(fn (object $team): array => [
                'id' => $team->id,
                'key' => $team->key,
                'name' => $team->name,
                'status' => $team->status,
                'membership_status' => $team->membership_status,
            ]));
    }

    /**
     * @return array<string, mixed>
     */
    public function teams(int $perPage): array
    {
        return $this->paginated(
            Team::query()->orderBy('name')->paginate($perPage),
            fn (Team $team): array => [
                'id' => $team->id,
                'key' => $team->key,
                'name' => $team->name,
                'description' => $team->description,
                'status' => $team->status,
                'parent_team_id' => $team->parent_team_id,
                'created_at' => $team->created_at?->toJSON(),
                'updated_at' => $team->updated_at?->toJSON(),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function roles(int $perPage): array
    {
        return $this->paginated(
            Role::query()
                ->with(['permissionSets' => fn ($query) => $query->orderBy('name')])
                ->orderBy('name')
                ->paginate($perPage),
            fn (Role $role): array => [
                'id' => $role->id,
                'key' => $role->key,
                'name' => $role->name,
                'description' => $role->description,
                'status' => $role->status,
                'is_system_managed' => $role->is_system_managed,
                'permission_sets' => $role->permissionSets->map(fn (PermissionSet $permissionSet): array => [
                    'id' => $permissionSet->id,
                    'key' => $permissionSet->key,
                    'name' => $permissionSet->name,
                    'status' => $permissionSet->status,
                    'is_system_managed' => $permissionSet->is_system_managed,
                ])->values()->all(),
                'created_at' => $role->created_at?->toJSON(),
                'updated_at' => $role->updated_at?->toJSON(),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function permissionSets(int $perPage): array
    {
        return $this->paginated(
            PermissionSet::query()
                ->with(['permissions' => fn ($query) => $query->orderBy('key')])
                ->orderBy('name')
                ->paginate($perPage),
            fn (PermissionSet $permissionSet): array => [
                'id' => $permissionSet->id,
                'key' => $permissionSet->key,
                'name' => $permissionSet->name,
                'description' => $permissionSet->description,
                'status' => $permissionSet->status,
                'is_system_managed' => $permissionSet->is_system_managed,
                'permissions' => $permissionSet->permissions->map(fn ($permission): array => [
                    'key' => $permission->key,
                    'name' => $permission->name,
                    'category' => $permission->category,
                    'is_platform_protected' => $permission->is_platform_protected,
                    'is_tenant_assignable' => $permission->is_tenant_assignable,
                ])->values()->all(),
                'created_at' => $permissionSet->created_at?->toJSON(),
                'updated_at' => $permissionSet->updated_at?->toJSON(),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function permissions(int $perPage): array
    {
        return $this->paginated(
            Permission::query()->orderBy('category')->orderBy('key')->paginate($perPage),
            fn (Permission $permission): array => [
                'id' => $permission->id,
                'key' => $permission->key,
                'name' => $permission->name,
                'description' => $permission->description,
                'category' => $permission->category,
                'is_platform_protected' => $permission->is_platform_protected,
                'is_tenant_assignable' => $permission->is_tenant_assignable,
                'created_at' => $permission->created_at?->toJSON(),
                'updated_at' => $permission->updated_at?->toJSON(),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function invitations(int $perPage): array
    {
        return $this->paginated(
            Invitation::query()->orderByDesc('created_at')->paginate($perPage),
            fn (Invitation $invitation): array => [
                'id' => $invitation->id,
                'email' => $invitation->email,
                'status' => $invitation->status,
                'invited_by_user_id' => $invitation->invited_by_user_id,
                'accepted_by_user_id' => $invitation->accepted_by_user_id,
                'expires_at' => $invitation->expires_at?->toJSON(),
                'accepted_at' => $invitation->accepted_at?->toJSON(),
                'cancelled_at' => $invitation->cancelled_at?->toJSON(),
                'created_at' => $invitation->created_at?->toJSON(),
                'updated_at' => $invitation->updated_at?->toJSON(),
            ],
        );
    }

    /**
     * @template T
     *
     * @param  LengthAwarePaginator<int, T>  $paginator
     * @param  callable(T): array<string, mixed>  $mapper
     * @return array<string, mixed>
     */
    private function paginated(LengthAwarePaginator $paginator, callable $mapper): array
    {
        return [
            'data' => $paginator->getCollection()->map($mapper)->values()->all(),
            'meta' => [
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ],
        ];
    }

    private function jsonDate(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return Carbon::parse($value)->toJSON();
    }
}
