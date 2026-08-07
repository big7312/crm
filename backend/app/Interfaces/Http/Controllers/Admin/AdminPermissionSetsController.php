<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\AccessConfigurationService;
use App\Application\Admin\OrganizationAdminReadService;
use App\Interfaces\Http\Requests\Admin\AdminIndexRequest;
use App\Interfaces\Http\Requests\Admin\StorePermissionSetRequest;
use App\Models\PermissionSet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPermissionSetsController
{
    public function index(AdminIndexRequest $request, OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json($adminReadService->permissionSets($request->perPage()));
    }

    public function store(
        StorePermissionSetRequest $request,
        AccessConfigurationService $accessConfigurationService,
    ): JsonResponse {
        return response()->json([
            'data' => $this->permissionSetPayload(
                $accessConfigurationService->createPermissionSet($request->permissionSetAttributes(), $request->user()),
            ),
        ], 201);
    }

    public function update(
        string $permissionSetId,
        StorePermissionSetRequest $request,
        AccessConfigurationService $accessConfigurationService,
    ): JsonResponse {
        return response()->json([
            'data' => $this->permissionSetPayload(
                $accessConfigurationService->updatePermissionSet($permissionSetId, $request->permissionSetAttributes(), $request->user()),
            ),
        ]);
    }

    public function destroy(
        string $permissionSetId,
        Request $request,
        AccessConfigurationService $accessConfigurationService,
    ): JsonResponse {
        $permissionSet = $accessConfigurationService->archivePermissionSet($permissionSetId, $request->user());

        return response()->json([
            'data' => [
                ...$this->permissionSetPayload($permissionSet),
                'archived' => true,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function permissionSetPayload(PermissionSet $permissionSet): array
    {
        return [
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
        ];
    }
}
