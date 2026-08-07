<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\AccessConfigurationService;
use App\Application\Admin\OrganizationAdminReadService;
use App\Interfaces\Http\Requests\Admin\AdminIndexRequest;
use App\Interfaces\Http\Requests\Admin\StoreRoleRequest;
use App\Models\PermissionSet;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminRolesController
{
    public function index(AdminIndexRequest $request, OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json($adminReadService->roles($request->perPage()));
    }

    public function store(StoreRoleRequest $request, AccessConfigurationService $accessConfigurationService): JsonResponse
    {
        return response()->json([
            'data' => $this->rolePayload($accessConfigurationService->createRole($request->roleAttributes(), $request->user())),
        ], 201);
    }

    public function update(
        string $roleId,
        StoreRoleRequest $request,
        AccessConfigurationService $accessConfigurationService,
    ): JsonResponse {
        return response()->json([
            'data' => $this->rolePayload($accessConfigurationService->updateRole($roleId, $request->roleAttributes(), $request->user())),
        ]);
    }

    public function destroy(string $roleId, Request $request, AccessConfigurationService $accessConfigurationService): JsonResponse
    {
        $role = $accessConfigurationService->archiveRole($roleId, $request->user());

        return response()->json([
            'data' => [
                ...$this->rolePayload($role),
                'archived' => true,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function rolePayload(Role $role): array
    {
        return [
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
        ];
    }
}
