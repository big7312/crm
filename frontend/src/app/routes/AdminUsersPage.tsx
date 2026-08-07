import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useId, useState, type FormEvent } from 'react';

import { toPresentableApiError } from '../../shared/api/apiErrors';
import {
  createAdminInvitation,
  fetchAdminUsers,
  type AdminUserSummary,
  type CreateAdminInvitationResponse,
} from '../../shared/admin/adminApi';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { TextField } from '../../shared/ui/Field';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

const USERS_QUERY_KEY = ['admin', 'users'];

export function AdminUsersPage() {
  const auth = useAuth();
  const queryClient = useQueryClient();
  const [email, setEmail] = useState('');
  const [expiresInDays, setExpiresInDays] = useState('7');
  const [createdInvitation, setCreatedInvitation] = useState<CreateAdminInvitationResponse | null>(null);
  const [formError, setFormError] = useState<string | null>(null);
  const inviteStatusId = useId();

  const users = useQuery({
    enabled: auth.status === 'authenticated',
    queryKey: USERS_QUERY_KEY,
    queryFn: () => fetchAdminUsers(),
    retry: false,
  });

  const invite = useMutation({
    mutationFn: createAdminInvitation,
    onSuccess: async (result) => {
      setCreatedInvitation(result);
      setEmail('');
      setFormError(null);
      await queryClient.invalidateQueries({ queryKey: USERS_QUERY_KEY });
    },
    onError: (error) => {
      const presentableError = toPresentableApiError(error);

      setCreatedInvitation(null);
      setFormError(presentableError.message);
    },
  });

  const usersError = toPresentableApiError(users.error);

  function submitInvitation(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const trimmedEmail = email.trim();
    const parsedExpiration = Number(expiresInDays);

    if (trimmedEmail === '') {
      setFormError('Inserisci un indirizzo email.');

      return;
    }

    if (!Number.isInteger(parsedExpiration) || parsedExpiration < 1 || parsedExpiration > 30) {
      setFormError('La scadenza deve essere compresa tra 1 e 30 giorni.');

      return;
    }

    setFormError(null);
    invite.mutate({
      email: trimmedEmail,
      expires_in_days: parsedExpiration,
    });
  }

  return (
    <div className="admin-users-page">
      <section className="admin-users-header" aria-labelledby="admin-users-title">
        <div>
          <p className="eyebrow">Administration</p>
          <h2 id="admin-users-title">Users</h2>
        </div>
        <Cluster>
          <Badge tone="info">F1.9</Badge>
          <a className="admin-back-link" href="/admin">
            Back to Admin
          </a>
        </Cluster>
      </section>

      <div className="admin-users-layout">
        <Surface className="admin-users-primary">
          <Stack>
            <div className="admin-users-panel-heading">
              <div>
                <p className="eyebrow">Tenant users</p>
                <h3>People with tenant membership</h3>
              </div>
              {users.data === undefined ? null : (
                <Badge tone="neutral">{users.data.meta.pagination.total} total</Badge>
              )}
            </div>

            {auth.isLoading ? (
              <LoadingState label="Verifica sessione in corso" />
            ) : auth.status !== 'authenticated' ? (
              <EmptyState title="Sessione richiesta" message="Accedi con un utente autorizzato per vedere gli utenti." />
            ) : users.isPending ? (
              <LoadingState label="Caricamento utenti tenant" />
            ) : users.isError ? (
              <ErrorState
                action={{
                  label: 'Riprova',
                  onClick: () => {
                    void users.refetch();
                  },
                }}
                details={usersError.requestId === null ? undefined : `request_id: ${usersError.requestId}`}
                title={usersError.title}
                message={usersError.message}
              />
            ) : users.data.data.length === 0 ? (
              <EmptyState title="Nessun utente" message="Invita il primo utente per questo tenant." />
            ) : (
              <AdminUsersTable users={users.data.data} />
            )}
          </Stack>
        </Surface>

        <Surface className="admin-users-invite">
          <form aria-describedby={inviteStatusId} onSubmit={submitInvitation}>
            <Stack>
              <div>
                <p className="eyebrow">Invite</p>
                <h3>Send tenant invitation</h3>
              </div>
              <TextField
                autoComplete="email"
                error={formError ?? undefined}
                label="Email"
                onChange={(event) => {
                  setEmail(event.currentTarget.value);
                }}
                placeholder="name@example.com"
                type="email"
                value={email}
              />
              <TextField
                inputMode="numeric"
                label="Expires in days"
                max={30}
                min={1}
                onChange={(event) => {
                  setExpiresInDays(event.currentTarget.value);
                }}
                type="number"
                value={expiresInDays}
              />
              <Button disabled={invite.isPending} type="submit" variant="primary">
                {invite.isPending ? 'Sending...' : 'Send invite'}
              </Button>
              <div className="admin-users-invite-status" id={inviteStatusId} role="status" aria-live="polite">
                {createdInvitation === null ? null : (
                  <Alert
                    title="Invitation created"
                    message={`Pending invitation for ${createdInvitation.data.email}.`}
                  />
                )}
                {createdInvitation?.meta.accept_token === undefined || createdInvitation.meta.accept_token === null ? null : (
                  <code>accept_token: {createdInvitation.meta.accept_token}</code>
                )}
              </div>
            </Stack>
          </form>
        </Surface>
      </div>
    </div>
  );
}

function AdminUsersTable({ users }: { users: AdminUserSummary[] }) {
  return (
    <div className="admin-users-table-wrap">
      <table className="admin-users-table">
        <caption>Tenant users</caption>
        <thead>
          <tr>
            <th scope="col">User</th>
            <th scope="col">Membership</th>
            <th scope="col">Roles</th>
            <th scope="col">Teams</th>
            <th scope="col">Last access</th>
          </tr>
        </thead>
        <tbody>
          {users.map((user) => (
            <tr key={user.id}>
              <td>
                <span className="admin-users-identity">
                  <strong>{user.name}</strong>
                  <span>{user.email}</span>
                </span>
              </td>
              <td>
                <Badge tone={toneForStatus(user.membership.status)}>{user.membership.status}</Badge>
              </td>
              <td>{summary(user.roles.map((role) => role.name))}</td>
              <td>{summary(user.teams.map((team) => team.name))}</td>
              <td>{formatDate(user.membership.last_accessed_at)}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function summary(values: string[]): string {
  if (values.length === 0) {
    return 'None';
  }

  if (values.length <= 2) {
    return values.join(', ');
  }

  return `${values.slice(0, 2).join(', ')} +${values.length - 2}`;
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

function toneForStatus(status: string): 'danger' | 'info' | 'neutral' | 'success' | 'warning' {
  switch (status) {
    case 'active':
      return 'success';
    case 'invited':
      return 'info';
    case 'suspended':
      return 'warning';
    case 'removed':
      return 'danger';
    default:
      return 'neutral';
  }
}
