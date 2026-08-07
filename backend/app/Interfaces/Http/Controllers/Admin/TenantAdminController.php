<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\OrganizationAdminReadService;
use Illuminate\Http\JsonResponse;

class TenantAdminController
{
    public function show(OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json([
            'data' => $adminReadService->tenantSummary(),
        ]);
    }
}
