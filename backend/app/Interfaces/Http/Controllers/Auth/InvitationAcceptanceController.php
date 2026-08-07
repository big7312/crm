<?php

namespace App\Interfaces\Http\Controllers\Auth;

use App\Application\Admin\InvitationFlowService;
use App\Interfaces\Http\Requests\Auth\AcceptInvitationRequest;
use Illuminate\Http\JsonResponse;

class InvitationAcceptanceController
{
    public function store(AcceptInvitationRequest $request, InvitationFlowService $invitationFlowService): JsonResponse
    {
        $user = $invitationFlowService->acceptInvitation(
            $request->string('token')->toString(),
            $request->safe()->except('token'),
        );

        return response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ],
        ]);
    }
}
