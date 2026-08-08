<?php

namespace App\Interfaces\Http\Controllers\Runtime;

use App\Application\Configuration\RuntimeMetadataService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RuntimeMetadataController
{
    public function show(string $moduleKey, RuntimeMetadataService $runtimeMetadataService): JsonResponse
    {
        $metadata = $runtimeMetadataService->metadataForModule($moduleKey);

        if ($metadata === null) {
            return response()->json([
                'error' => [
                    'code' => 'runtime_metadata_not_found',
                    'message' => 'No published runtime metadata snapshot exists for this module.',
                ],
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => $metadata,
        ]);
    }
}
