<?php

namespace App\Interfaces\Http\Controllers\Admin;

use App\Application\Admin\InvitationFlowService;
use App\Application\Admin\OrganizationAdminReadService;
use App\Interfaces\Http\Requests\Admin\AdminIndexRequest;
use App\Interfaces\Http\Requests\Admin\StoreInvitationRequest;
use App\Models\Invitation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminInvitationsController
{
    public function index(AdminIndexRequest $request, OrganizationAdminReadService $adminReadService): JsonResponse
    {
        return response()->json($adminReadService->invitations($request->perPage()));
    }

    public function store(StoreInvitationRequest $request, InvitationFlowService $invitationFlowService): JsonResponse
    {
        $result = $invitationFlowService->createInvitation(
            $request->user(),
            $request->string('email')->toString(),
            $request->roleIds(),
            $request->expiresInDays(),
        );

        return response()->json([
            'data' => $this->invitationPayload($result['invitation']),
            'meta' => [
                'accept_token' => app()->isProduction() ? null : $result['token'],
            ],
        ], 201);
    }

    public function destroy(string $invitationId, Request $request, InvitationFlowService $invitationFlowService): JsonResponse
    {
        $invitation = $invitationFlowService->cancelInvitationById($invitationId, $request->user());

        return response()->json([
            'data' => $this->invitationPayload($invitation),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function invitationPayload(Invitation $invitation): array
    {
        return [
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
        ];
    }
}
