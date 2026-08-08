<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Configuration\AdminConfigurationService;
use App\Application\Configuration\ConfigurationLifecycleService;
use App\Interfaces\Http\Requests\Admin\ConfigurationDraftRequest;
use App\Interfaces\Http\Requests\Admin\ConfigurationRevisionRequest;
use App\Interfaces\Http\Requests\Admin\ConfigurationUpdateDraftRequest;
use App\Interfaces\Http\Requests\Admin\CustomFieldDraftRequest;
use App\Models\ConfigurationDefinition;
use App\Models\ConfigurationVersion;
use Illuminate\Http\JsonResponse;

class AdminConfigurationController
{
    public function summary(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->summary());
    }

    public function modules(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->modules());
    }

    public function fields(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->fields(request()->string('module')->toString() ?: null));
    }

    public function layouts(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->layouts(request()->string('module')->toString() ?: null));
    }

    public function listViews(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->listViews(request()->string('module')->toString() ?: null));
    }

    public function fieldTypes(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->fieldTypes());
    }

    public function storeCustomFieldDraft(
        CustomFieldDraftRequest $request,
        AdminConfigurationService $configurationService,
        ConfigurationLifecycleService $lifecycleService,
    ): JsonResponse {
        return response()->json(
            $configurationService->createCustomFieldDraft($request->validated(), $lifecycleService),
            201,
        );
    }

    public function publishRuns(AdminConfigurationService $configurationService): JsonResponse
    {
        return response()->json($configurationService->publishRuns());
    }

    public function storeDraft(
        ConfigurationDraftRequest $request,
        ConfigurationLifecycleService $lifecycleService,
        AdminConfigurationService $configurationService,
    ): JsonResponse {
        $definition = ConfigurationDefinition::query()->findOrFail($request->string('definition_id')->toString());

        $draft = $lifecycleService->createDraft(
            $definition,
            $request->array('payload'),
            $request->string('change_summary')->toString() ?: null,
        );

        return response()->json($configurationService->versionPayload($draft), 201);
    }

    public function updateDraft(
        ConfigurationUpdateDraftRequest $request,
        string $versionId,
        ConfigurationLifecycleService $lifecycleService,
        AdminConfigurationService $configurationService,
    ): JsonResponse {
        $version = ConfigurationVersion::query()->findOrFail($versionId);

        $draft = $lifecycleService->updateDraft(
            $version,
            $request->array('payload'),
            (int) $request->integer('expected_revision'),
        );

        return response()->json($configurationService->versionPayload($draft));
    }

    public function validateDraft(
        string $versionId,
        ConfigurationLifecycleService $lifecycleService,
        AdminConfigurationService $configurationService,
    ): JsonResponse {
        $version = ConfigurationVersion::query()->findOrFail($versionId);

        $lifecycleService->validate($version);

        return response()->json($configurationService->validationPayload($version->refresh()));
    }

    public function impact(
        string $versionId,
        ConfigurationLifecycleService $lifecycleService,
        AdminConfigurationService $configurationService,
    ): JsonResponse {
        $version = ConfigurationVersion::query()->findOrFail($versionId);

        return response()->json($configurationService->impactPayload(
            $version,
            $lifecycleService->analyzeImpact($version)->toArray(),
        ));
    }

    public function publish(
        ConfigurationRevisionRequest $request,
        string $versionId,
        ConfigurationLifecycleService $lifecycleService,
        AdminConfigurationService $configurationService,
    ): JsonResponse {
        $version = ConfigurationVersion::query()->findOrFail($versionId);
        $run = $lifecycleService->publish($version, (int) $request->integer('expected_revision'));

        return response()->json([
            'data' => $configurationService->publishRunPayload($run),
        ], $run->status === 'succeeded' ? 200 : 409);
    }
}
