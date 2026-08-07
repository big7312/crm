<?php

namespace App\Application\Admin;

use App\Models\Team;
use App\Models\User;
use App\Support\Tenant\TenantContext;
use Illuminate\Validation\ValidationException;

class TeamAdministrationService
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly OrganizationChangeRecorder $organizationChangeRecorder,
    ) {}

    /**
     * @param  array{key: string, name: string, description?: string|null, parent_team_id?: string|null}  $attributes
     */
    public function createTeam(array $attributes, ?User $actor = null): Team
    {
        $this->ensureUniqueKey($attributes['key']);
        $this->validateParent($attributes['parent_team_id'] ?? null);

        $team = Team::create([
            'key' => $attributes['key'],
            'name' => $attributes['name'],
            'description' => $attributes['description'] ?? null,
            'parent_team_id' => $attributes['parent_team_id'] ?? null,
            'status' => 'active',
        ])->refresh();

        $this->organizationChangeRecorder->created(
            'TeamCreated',
            'Team',
            $team->id,
            $this->teamSnapshot($team),
            actor: $actor,
        );

        return $team;
    }

    /**
     * @param  array{key: string, name: string, description?: string|null, parent_team_id?: string|null}  $attributes
     */
    public function updateTeam(string $teamId, array $attributes, ?User $actor = null): Team
    {
        $team = Team::query()->findOrFail($teamId);
        $before = $this->teamSnapshot($team);

        $this->ensureUniqueKey($attributes['key'], $team->id);
        $this->validateParent($attributes['parent_team_id'] ?? null, $team->id);

        $team->forceFill([
            'key' => $attributes['key'],
            'name' => $attributes['name'],
            'description' => $attributes['description'] ?? null,
            'parent_team_id' => $attributes['parent_team_id'] ?? null,
        ])->save();

        $team = $team->refresh();

        $this->organizationChangeRecorder->updated(
            'TeamUpdated',
            'Team',
            $team->id,
            $before,
            $this->teamSnapshot($team),
            actor: $actor,
        );

        return $team;
    }

    public function archiveTeam(string $teamId, ?User $actor = null): Team
    {
        $team = Team::query()->findOrFail($teamId);
        $before = $this->teamSnapshot($team);

        $team->forceFill([
            'status' => 'archived',
        ])->save();

        $team->delete();

        $this->organizationChangeRecorder->archived(
            'TeamArchived',
            'Team',
            $team->id,
            $before,
            $this->teamSnapshot($team),
            actor: $actor,
        );

        return $team;
    }

    private function ensureUniqueKey(string $key, ?string $ignoreTeamId = null): void
    {
        $query = Team::withoutGlobalScopes()
            ->where('tenant_id', $this->tenantContext->tenantId())
            ->where('key', $key);

        if ($ignoreTeamId !== null) {
            $query->where('id', '!=', $ignoreTeamId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'key' => ['The team key is already used in this tenant.'],
            ]);
        }
    }

    private function validateParent(?string $parentTeamId, ?string $teamId = null): void
    {
        if ($parentTeamId === null) {
            return;
        }

        if ($parentTeamId === $teamId) {
            throw ValidationException::withMessages([
                'parent_team_id' => ['A team cannot be its own parent.'],
            ]);
        }

        if (! Team::query()->whereKey($parentTeamId)->exists()) {
            throw ValidationException::withMessages([
                'parent_team_id' => ['The parent team must belong to the current tenant.'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function teamSnapshot(Team $team): array
    {
        return [
            'id' => $team->id,
            'key' => $team->key,
            'name' => $team->name,
            'description' => $team->description,
            'parent_team_id' => $team->parent_team_id,
            'status' => $team->status,
            'deleted_at' => $team->deleted_at?->toJSON(),
        ];
    }
}
