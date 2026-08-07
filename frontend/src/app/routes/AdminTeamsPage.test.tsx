import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthContext, type AuthContextValue } from '../../shared/auth/authContext';
import { AdminTeamsPage } from './AdminTeamsPage';

const authenticatedAuth: AuthContextValue = {
  isLoading: false,
  login: async () => undefined,
  logout: async () => undefined,
  selectTenant: () => undefined,
  selectedTenantId: 'tenant-1',
  status: 'authenticated',
  user: {
    id: 'user-1',
    name: 'Admin User',
    email: 'admin@example.test',
  },
};

afterEach(() => {
  vi.unstubAllGlobals();
});

describe('AdminTeamsPage', () => {
  it('renders tenant teams in an accessible table', async () => {
    vi.stubGlobal('fetch', vi.fn().mockResolvedValue(okResponse(teamsPayload())));

    renderWithProviders(<AdminTeamsPage />);

    const table = await screen.findByRole('table', { name: 'Tenant teams' });

    expect(within(table).getByText('Inside Sales')).toBeInTheDocument();
    expect(within(table).getByText('inside-sales')).toBeInTheDocument();
    expect(within(table).getByText('Root')).toBeInTheDocument();
    expect(within(table).getByText('active')).toBeInTheDocument();
  });

  it('shows an empty state when no teams exist', async () => {
    vi.stubGlobal('fetch', vi.fn().mockResolvedValue(okResponse(teamsPayload([]))));

    renderWithProviders(<AdminTeamsPage />);

    expect(await screen.findByText('Nessun team')).toBeInTheDocument();
    expect(screen.getByText('Crea il primo team per organizzare gli utenti del tenant.')).toBeInTheDocument();
  });

  it('shows a recoverable forbidden state from backend authorization', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({
        ok: false,
        json: () =>
          Promise.resolve({
            error: {
              code: 'AUTHORIZATION_DENIED',
              message: 'This action is not authorized.',
              details: {},
            },
            meta: {
              request_id: 'teams-forbidden',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'teams-forbidden' }),
      }),
    );

    renderWithProviders(<AdminTeamsPage />);

    expect(await screen.findByRole('alert')).toHaveTextContent('Accesso non consentito');
    expect(screen.getByRole('button', { name: 'Riprova' })).toBeInTheDocument();
    expect(screen.getByText('request_id: teams-forbidden')).toBeInTheDocument();
  });

  it('creates a team from the editor panel', async () => {
    const fetchMock = vi.fn()
      .mockResolvedValueOnce(okResponse(teamsPayload([])))
      .mockResolvedValueOnce(okResponse(teamResponse(createdTeam({
        description: 'External sales team',
        key: 'field-sales',
        name: 'Field Sales',
      })), 201))
      .mockResolvedValueOnce(okResponse(teamsPayload([createdTeam({
        description: 'External sales team',
        key: 'field-sales',
        name: 'Field Sales',
      })])));

    vi.stubGlobal('fetch', fetchMock);

    renderWithProviders(<AdminTeamsPage />);

    await screen.findByText('Nessun team');
    await userEvent.type(screen.getByLabelText('Name'), 'Field Sales');
    await userEvent.type(screen.getByLabelText('Key'), 'field-sales');
    await userEvent.type(screen.getByLabelText('Description'), 'External sales team');
    await userEvent.click(screen.getByRole('button', { name: 'Create team' }));

    expect(await screen.findByText('Team created.')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/teams',
      expect.objectContaining({
        body: JSON.stringify({
          description: 'External sales team',
          key: 'field-sales',
          name: 'Field Sales',
          parent_team_id: null,
        }),
        method: 'POST',
      }),
    );
  });

  it('updates and archives a selected team', async () => {
    const existingTeam = createdTeam({
      key: 'field-sales',
      name: 'Field Sales',
    });
    const updatedTeam = {
      ...existingTeam,
      key: 'field-sales-north',
      name: 'Field Sales North',
      updated_at: '2026-08-07T00:00:00.000000Z',
    };
    const fetchMock = vi.fn()
      .mockResolvedValueOnce(okResponse(teamsPayload([existingTeam])))
      .mockResolvedValueOnce(okResponse(teamResponse(updatedTeam)))
      .mockResolvedValueOnce(okResponse(teamsPayload([updatedTeam])))
      .mockResolvedValueOnce(okResponse({ data: { ...updatedTeam, archived: true, status: 'archived' } }))
      .mockResolvedValueOnce(okResponse(teamsPayload([])));

    vi.stubGlobal('fetch', fetchMock);

    renderWithProviders(<AdminTeamsPage />);

    const table = await screen.findByRole('table', { name: 'Tenant teams' });

    expect(within(table).getByText('Field Sales')).toBeInTheDocument();
    await userEvent.click(within(table).getByRole('button', { name: 'Select' }));
    await userEvent.clear(screen.getByLabelText('Name'));
    await userEvent.type(screen.getByLabelText('Name'), 'Field Sales North');
    await userEvent.clear(screen.getByLabelText('Key'));
    await userEvent.type(screen.getByLabelText('Key'), 'field-sales-north');
    await userEvent.click(screen.getByRole('button', { name: 'Save changes' }));

    expect(await screen.findByText('Team updated.')).toBeInTheDocument();
    await userEvent.click(screen.getByRole('button', { name: 'Archive' }));

    expect(await screen.findByText('Team archived.')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/teams/team-1',
      expect.objectContaining({ method: 'PATCH' }),
    );
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/teams/team-1',
      expect.objectContaining({ method: 'DELETE' }),
    );
  });
});

function renderWithProviders(children: ReactNode, auth: AuthContextValue = authenticatedAuth) {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
      },
    },
  });

  return render(
    <QueryClientProvider client={queryClient}>
      <AuthContext.Provider value={auth}>{children}</AuthContext.Provider>
    </QueryClientProvider>,
  );
}

function okResponse(payload: unknown, status = 200) {
  return {
    ok: true,
    status,
    json: () => Promise.resolve(payload),
    headers: new Headers({ 'X-Request-ID': 'teams-request' }),
  };
}

function teamResponse(team: ReturnType<typeof createdTeam>) {
  return {
    data: team,
  };
}

function teamsPayload(teams = [createdTeam()]) {
  return {
    data: teams,
    meta: {
      pagination: {
        current_page: 1,
        per_page: 25,
        total: teams.length,
        last_page: 1,
      },
    },
  };
}

function createdTeam(overrides: Partial<{
  description: string;
  key: string;
  name: string;
}> = {}) {
  return {
    id: 'team-1',
    key: overrides.key ?? 'inside-sales',
    name: overrides.name ?? 'Inside Sales',
    description: overrides.description ?? 'Inside sales team',
    status: 'active',
    parent_team_id: null,
    created_at: '2026-08-06T00:00:00.000000Z',
    updated_at: '2026-08-06T00:00:00.000000Z',
  };
}
