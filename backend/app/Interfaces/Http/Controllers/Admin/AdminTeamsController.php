<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\OrganizationAdminReadService;
use App\Application\Admin\TeamAdministrationService;
use App\Interfaces\Http\Requests\Admin\AdminIndexRequest;
use App\Interfaces\Http\Requests\Admin\StoreTeamRequest;
use App\Models\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminTeamsController
{
    public function index(AdminIndexRequest $request, OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json($adminReadService->teams($request->perPage()));
    }

    public function store(StoreTeamRequest $request, TeamAdministrationService $teamAdministrationService): JsonResponse
    {
        return response()->json([
            'data' => $this->teamPayload($teamAdministrationService->createTeam($request->teamAttributes(), $request->user())),
        ], 201);
    }

    public function update(
        string $teamId,
        StoreTeamRequest $request,
        TeamAdministrationService $teamAdministrationService,
    ): JsonResponse {
        return response()->json([
            'data' => $this->teamPayload($teamAdministrationService->updateTeam($teamId, $request->teamAttributes(), $request->user())),
        ]);
    }

    public function destroy(string $teamId, Request $request, TeamAdministrationService $teamAdministrationService): JsonResponse
    {
        $team = $teamAdministrationService->archiveTeam($teamId, $request->user());

        return response()->json([
            'data' => [
                ...$this->teamPayload($team),
                'archived' => true,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function teamPayload(Team $team): array
    {
        return [
            'id' => $team->id,
            'key' => $team->key,
            'name' => $team->name,
            'description' => $team->description,
            'status' => $team->status,
            'parent_team_id' => $team->parent_team_id,
            'created_at' => $team->created_at?->toJSON(),
            'updated_at' => $team->updated_at?->toJSON(),
        ];
    }
}
