<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\OrganizationAdminReadService;
use App\Interfaces\Http\Requests\Admin\AdminIndexRequest;
use Illuminate\Http\JsonResponse;

class AdminUsersController
{
    public function index(AdminIndexRequest $request, OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json($adminReadService->users($request->perPage()));
    }
}
