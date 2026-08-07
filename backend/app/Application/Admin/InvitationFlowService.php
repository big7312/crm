<?php

namespace App\Application\Admin;

use App\Mail\TenantInvitationMail;
use App\Models\Invitation;
use App\Models\Role;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvitationFlowService
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly OrganizationChangeRecorder $organizationChangeRecorder,
    ) {}

    /**
     * @param  list<string>  $roleIds
     * @return array{invitation: Invitation, token: string}
     */
    public function createInvitation(User $actor, string $email, array $roleIds = [], ?int $expiresInDays = null): array
    {
        $tenantId = $this->tenantContext->tenantId();
        $email = Str::lower(trim($email));
        $roleIds = $this->validatedRoleIds($roleIds);
        $token = Str::random(64);

        $invitation = DB::transaction(function () use ($actor, $email, $expiresInDays, $roleIds, $tenantId, $token): Invitation {
            $invitation = Invitation::create([
                'email' => $email,
                'invited_by_user_id' => $actor->id,
                'token_hash' => hash('sha256', $token),
                'status' => Invitation::STATUS_PENDING,
                'expires_at' => now()->addDays($expiresInDays ?? 7),
            ]);

            foreach ($roleIds as $roleId) {
                DB::table('invitation_role')->insert([
                    'tenant_id' => $tenantId,
                    'invitation_id' => $invitation->id,
                    'role_id' => $roleId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $invitation;
        });

        $invitation = $invitation->refresh();

        $this->organizationChangeRecorder->created(
            'UserInvited',
            'Invitation',
            $invitation->id,
            $this->invitationSnapshot($invitation),
            [
                'email' => $invitation->email,
                'role_ids' => $roleIds,
            ],
            $actor,
        );

        $this->sendInvitationEmail($invitation, $token);

        return [
            'invitation' => $invitation->refresh(),
            'token' => $token,
        ];
    }

    public function cancelInvitation(Invitation $invitation, ?User $actor = null): Invitation
    {
        if ($invitation->status !== Invitation::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'invitation' => ['Only pending invitations can be cancelled.'],
            ]);
        }

        $before = $this->invitationSnapshot($invitation);

        $invitation->forceFill([
            'status' => Invitation::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ])->save();

        $invitation = $invitation->refresh();

        $this->organizationChangeRecorder->updated(
            'InvitationCancelled',
            'Invitation',
            $invitation->id,
            $before,
            $this->invitationSnapshot($invitation),
            [
                'email' => $invitation->email,
                'role_ids' => $this->invitationRoleIds($invitation),
            ],
            $actor,
        );

        return $invitation;
    }

    public function cancelInvitationById(string $invitationId, ?User $actor = null): Invitation
    {
        return $this->cancelInvitation(Invitation::query()->findOrFail($invitationId), $actor);
    }

    /**
     * @param  array{name?: string, password?: string}  $attributes
     */
    public function acceptInvitation(string $token, array $attributes): User
    {
        $invitation = Invitation::withoutGlobalScope('tenant')
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (! $invitation instanceof Invitation) {
            throw ValidationException::withMessages([
                'token' => ['The invitation token is invalid.'],
            ]);
        }

        if ($invitation->status !== Invitation::STATUS_PENDING || $invitation->cancelled_at !== null) {
            throw ValidationException::withMessages([
                'token' => ['The invitation is no longer pending.'],
            ]);
        }

        if ($invitation->expires_at->isPast()) {
            $invitation->forceFill([
                'status' => Invitation::STATUS_EXPIRED,
            ])->save();

            throw ValidationException::withMessages([
                'token' => ['The invitation has expired.'],
            ]);
        }

        $user = User::query()->where('email', $invitation->email)->first();

        if (! $user instanceof User && (! isset($attributes['name']) || ! isset($attributes['password']))) {
            throw ValidationException::withMessages([
                'name' => ['The name field is required for new users.'],
                'password' => ['The password field is required for new users.'],
            ]);
        }

        $user = DB::transaction(function () use ($attributes, $invitation, $user): User {
            if (! $user instanceof User) {
                $user = User::create([
                    'name' => $attributes['name'],
                    'email' => $invitation->email,
                    'password' => Hash::make($attributes['password']),
                ]);
            }

            $membership = DB::table('tenant_user')
                ->where('tenant_id', $invitation->tenant_id)
                ->where('user_id', $user->id)
                ->first();

            if ($membership === null) {
                DB::table('tenant_user')->insert([
                    'tenant_id' => $invitation->tenant_id,
                    'user_id' => $user->id,
                    'status' => TenantMembership::STATUS_ACTIVE,
                    'invited_at' => $invitation->created_at,
                    'activated_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('tenant_user')
                    ->where('tenant_id', $invitation->tenant_id)
                    ->where('user_id', $user->id)
                    ->update([
                        'status' => TenantMembership::STATUS_ACTIVE,
                        'activated_at' => now(),
                        'suspended_at' => null,
                        'removed_at' => null,
                        'updated_at' => now(),
                    ]);
            }

            $roleIds = DB::table('invitation_role')
                ->where('invitation_id', $invitation->id)
                ->pluck('role_id');

            foreach ($roleIds as $roleId) {
                DB::table('tenant_user_roles')->updateOrInsert(
                    [
                        'tenant_id' => $invitation->tenant_id,
                        'user_id' => $user->id,
                        'role_id' => $roleId,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                );
            }

            $invitation->forceFill([
                'accepted_by_user_id' => $user->id,
                'status' => Invitation::STATUS_ACCEPTED,
                'accepted_at' => now(),
            ])->save();

            return $user->refresh();
        });

        $this->recordAcceptedInvitation($invitation->refresh(), $user);

        return $user;
    }

    /**
     * @param  list<string>  $roleIds
     * @return list<string>
     */
    private function validatedRoleIds(array $roleIds): array
    {
        $roleIds = array_values(array_unique($roleIds));

        if ($roleIds === []) {
            return [];
        }

        $activeRoleCount = Role::query()
            ->whereIn('id', $roleIds)
            ->where('status', 'active')
            ->count();

        if ($activeRoleCount !== count($roleIds)) {
            throw ValidationException::withMessages([
                'role_ids' => ['All invitation roles must be active roles in the current tenant.'],
            ]);
        }

        return $roleIds;
    }

    private function sendInvitationEmail(Invitation $invitation, string $token): void
    {
        Mail::to($invitation->email)->send(new TenantInvitationMail($invitation, $token));
    }

    /**
     * @return array<string, mixed>
     */
    private function invitationSnapshot(Invitation $invitation): array
    {
        return [
            'id' => $invitation->id,
            'email' => $invitation->email,
            'invited_by_user_id' => $invitation->invited_by_user_id,
            'accepted_by_user_id' => $invitation->accepted_by_user_id,
            'status' => $invitation->status,
            'expires_at' => $invitation->expires_at?->toJSON(),
            'accepted_at' => $invitation->accepted_at?->toJSON(),
            'cancelled_at' => $invitation->cancelled_at?->toJSON(),
        ];
    }

    /**
     * @return list<string>
     */
    private function invitationRoleIds(Invitation $invitation): array
    {
        return DB::table('invitation_role')
            ->where('tenant_id', $invitation->tenant_id)
            ->where('invitation_id', $invitation->id)
            ->pluck('role_id')
            ->values()
            ->all();
    }

    private function recordAcceptedInvitation(Invitation $invitation, User $user): void
    {
        $hadTenant = $this->tenantContext->hasTenant();
        $previousTenantId = $hadTenant ? $this->tenantContext->tenantId() : null;

        $this->tenantContext->setTenant($invitation->tenant_id);

        try {
            $roleIds = $this->invitationRoleIds($invitation);

            $this->organizationChangeRecorder->updated(
                'InvitationAccepted',
                'Invitation',
                $invitation->id,
                [
                    ...$this->invitationSnapshot($invitation),
                    'status' => Invitation::STATUS_PENDING,
                    'accepted_by_user_id' => null,
                    'accepted_at' => null,
                ],
                $this->invitationSnapshot($invitation),
                [
                    'email' => $invitation->email,
                    'role_ids' => $roleIds,
                ],
                $user,
            );

            $this->organizationChangeRecorder->updated(
                'TenantUserActivated',
                'TenantMembership',
                $invitation->tenant_id.':'.$user->id,
                [
                    'tenant_id' => $invitation->tenant_id,
                    'user_id' => $user->id,
                    'status' => 'invited',
                ],
                [
                    'tenant_id' => $invitation->tenant_id,
                    'user_id' => $user->id,
                    'status' => TenantMembership::STATUS_ACTIVE,
                    'activated_at' => now()->toJSON(),
                    'role_ids' => $roleIds,
                ],
                [
                    'invitation_id' => $invitation->id,
                    'role_ids' => $roleIds,
                ],
                $user,
            );
        } finally {
            if ($previousTenantId !== null) {
                $this->tenantContext->setTenant($previousTenantId);
            } else {
                $this->tenantContext->clear();
            }
        }
    }
}
