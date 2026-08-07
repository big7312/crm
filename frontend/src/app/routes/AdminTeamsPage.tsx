import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useEffect, useId, useState, type FormEvent } from 'react';

import { toPresentableApiError } from '../../shared/api/apiErrors';
import {
  archiveAdminTeam,
  createAdminTeam,
  fetchAdminTeams,
  updateAdminTeam,
  type AdminTeamSummary,
  type CreateAdminTeamInput,
} from '../../shared/admin/adminApi';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { TextField } from '../../shared/ui/Field';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

const TEAMS_QUERY_KEY = ['admin', 'teams'];

type TeamFormState = {
  description: string;
  key: string;
  name: string;
  parentTeamId: string;
};

const emptyForm: TeamFormState = {
  description: '',
  key: '',
  name: '',
  parentTeamId: '',
};

export function AdminTeamsPage() {
  const auth = useAuth();
  const queryClient = useQueryClient();
  const [selectedTeam, setSelectedTeam] = useState<AdminTeamSummary | null>(null);
  const [form, setForm] = useState<TeamFormState>(emptyForm);
  const [formError, setFormError] = useState<string | null>(null);
  const [successMessage, setSuccessMessage] = useState<string | null>(null);
  const statusId = useId();

  const teams = useQuery({
    enabled: auth.status === 'authenticated',
    queryKey: TEAMS_QUERY_KEY,
    queryFn: () => fetchAdminTeams(),
    retry: false,
  });

  useEffect(() => {
    if (selectedTeam === null) {
      setForm(emptyForm);

      return;
    }

    setForm({
      description: selectedTeam.description ?? '',
      key: selectedTeam.key,
      name: selectedTeam.name,
      parentTeamId: selectedTeam.parent_team_id ?? '',
    });
  }, [selectedTeam]);

  const saveTeam = useMutation({
    mutationFn: (input: CreateAdminTeamInput) => (
      selectedTeam === null ? createAdminTeam(input) : updateAdminTeam(selectedTeam.id, input)
    ),
    onSuccess: async (result) => {
      setSelectedTeam(result.data);
      setFormError(null);
      setSuccessMessage(selectedTeam === null ? 'Team created.' : 'Team updated.');
      await queryClient.invalidateQueries({ queryKey: TEAMS_QUERY_KEY });
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const archiveTeam = useMutation({
    mutationFn: archiveAdminTeam,
    onSuccess: async () => {
      setSelectedTeam(null);
      setForm(emptyForm);
      setFormError(null);
      setSuccessMessage('Team archived.');
      await queryClient.invalidateQueries({ queryKey: TEAMS_QUERY_KEY });
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const teamsError = toPresentableApiError(teams.error);

  function submitTeam(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const input = toTeamInput(form);

    if (input.name === '' || input.key === '') {
      setFormError('Name and key are required.');

      return;
    }

    setFormError(null);
    saveTeam.mutate(input);
  }

  return (
    <div className="admin-teams-page">
      <section className="admin-teams-header" aria-labelledby="admin-teams-title">
        <div>
          <p className="eyebrow">Administration</p>
          <h2 id="admin-teams-title">Teams</h2>
        </div>
        <Cluster>
          <Badge tone="info">F1.10</Badge>
          <a className="admin-back-link" href="/admin">
            Back to Admin
          </a>
        </Cluster>
      </section>

      <div className="admin-teams-layout">
        <Surface className="admin-teams-primary">
          <Stack>
            <div className="admin-teams-panel-heading">
              <div>
                <p className="eyebrow">Team structure</p>
                <h3>Tenant teams</h3>
              </div>
              {teams.data === undefined ? null : (
                <Badge tone="neutral">{teams.data.meta.pagination.total} total</Badge>
              )}
            </div>

            {auth.isLoading ? (
              <LoadingState label="Verifica sessione in corso" />
            ) : auth.status !== 'authenticated' ? (
              <EmptyState title="Sessione richiesta" message="Accedi con un utente autorizzato per vedere i team." />
            ) : teams.isPending ? (
              <LoadingState label="Caricamento team tenant" />
            ) : teams.isError ? (
              <ErrorState
                action={{
                  label: 'Riprova',
                  onClick: () => {
                    void teams.refetch();
                  },
                }}
                details={teamsError.requestId === null ? undefined : `request_id: ${teamsError.requestId}`}
                title={teamsError.title}
                message={teamsError.message}
              />
            ) : teams.data.data.length === 0 ? (
              <EmptyState title="Nessun team" message="Crea il primo team per organizzare gli utenti del tenant." />
            ) : (
              <AdminTeamsTable
                selectedTeamId={selectedTeam?.id ?? null}
                teams={teams.data.data}
                onSelect={setSelectedTeam}
              />
            )}
          </Stack>
        </Surface>

        <Surface className="admin-teams-editor">
          <form aria-describedby={statusId} onSubmit={submitTeam}>
            <Stack>
              <div className="admin-teams-editor-heading">
                <div>
                  <p className="eyebrow">{selectedTeam === null ? 'Create' : 'Edit'}</p>
                  <h3>{selectedTeam === null ? 'New team' : selectedTeam.name}</h3>
                </div>
                {selectedTeam === null ? null : (
                  <Button
                    disabled={archiveTeam.isPending}
                    onClick={() => {
                      archiveTeam.mutate(selectedTeam.id);
                    }}
                    size="sm"
                    type="button"
                    variant="danger"
                  >
                    Archive
                  </Button>
                )}
              </div>

              <TextField
                error={formError ?? undefined}
                label="Name"
                onChange={(event) => {
                  const value = event.currentTarget.value;

                  setForm((current) => ({ ...current, name: value }));
                }}
                value={form.name}
              />
              <TextField
                helperText="Lowercase letters, numbers and hyphens."
                label="Key"
                onChange={(event) => {
                  const value = event.currentTarget.value;

                  setForm((current) => ({ ...current, key: value }));
                }}
                value={form.key}
              />
              <TextField
                label="Description"
                onChange={(event) => {
                  const value = event.currentTarget.value;

                  setForm((current) => ({ ...current, description: value }));
                }}
                value={form.description}
              />
              <div className="ui-field">
                <label className="ui-field-label" htmlFor="admin-team-parent">
                  Parent team
                </label>
                <select
                  className="ui-input"
                  id="admin-team-parent"
                  onChange={(event) => {
                    const value = event.currentTarget.value;

                    setForm((current) => ({ ...current, parentTeamId: value }));
                  }}
                  value={form.parentTeamId}
                >
                  <option value="">Root team</option>
                  {(teams.data?.data ?? [])
                    .filter((team) => team.id !== selectedTeam?.id)
                    .map((team) => (
                      <option key={team.id} value={team.id}>
                        {team.name}
                      </option>
                    ))}
                </select>
              </div>

              <Cluster>
                <Button disabled={saveTeam.isPending} type="submit" variant="primary">
                  {saveTeam.isPending ? 'Saving...' : selectedTeam === null ? 'Create team' : 'Save changes'}
                </Button>
                <Button
                  onClick={() => {
                    setSelectedTeam(null);
                    setFormError(null);
                    setSuccessMessage(null);
                  }}
                  type="button"
                >
                  New
                </Button>
              </Cluster>

              <div className="admin-teams-editor-status" id={statusId} role="status" aria-live="polite">
                {successMessage === null ? null : <Alert title={successMessage} message="Team structure updated." />}
              </div>
            </Stack>
          </form>
        </Surface>
      </div>
    </div>
  );
}

function AdminTeamsTable({
  onSelect,
  selectedTeamId,
  teams,
}: {
  onSelect: (team: AdminTeamSummary) => void;
  selectedTeamId: string | null;
  teams: AdminTeamSummary[];
}) {
  return (
    <div className="admin-teams-table-wrap">
      <table className="admin-teams-table">
        <caption>Tenant teams</caption>
        <thead>
          <tr>
            <th scope="col">Team</th>
            <th scope="col">Key</th>
            <th scope="col">Parent</th>
            <th scope="col">Status</th>
            <th scope="col">Updated</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          {teams.map((team) => (
            <tr className={team.id === selectedTeamId ? 'is-selected' : undefined} key={team.id}>
              <td>
                <span className="admin-teams-identity">
                  <strong>{team.name}</strong>
                  <span>{team.description ?? 'No description'}</span>
                </span>
              </td>
              <td>
                <code>{team.key}</code>
              </td>
              <td>{parentName(teams, team.parent_team_id)}</td>
              <td>
                <Badge tone={team.status === 'active' ? 'success' : 'warning'}>{team.status}</Badge>
              </td>
              <td>{formatDate(team.updated_at)}</td>
              <td>
                <Button
                  onClick={() => {
                    onSelect(team);
                  }}
                  size="sm"
                  type="button"
                  variant="tertiary"
                >
                  Select
                </Button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function toTeamInput(form: TeamFormState): CreateAdminTeamInput {
  return {
    description: form.description.trim() === '' ? null : form.description.trim(),
    key: form.key.trim(),
    name: form.name.trim(),
    parent_team_id: form.parentTeamId.trim() === '' ? null : form.parentTeamId.trim(),
  };
}

function parentName(teams: AdminTeamSummary[], parentTeamId: string | null): string {
  if (parentTeamId === null) {
    return 'Root';
  }

  return teams.find((team) => team.id === parentTeamId)?.name ?? 'Parent not in page';
}

function formatDate(value: string | null): string {
  if (value === null) {
    return 'Never';
  }

  return new Intl.DateTimeFormat('it-IT', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  }).format(new Date(value));
}
