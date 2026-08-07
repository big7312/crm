import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthContext, type AuthContextValue } from '../../shared/auth/authContext';
import { AdminUsersPage } from './AdminUsersPage';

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

describe('AdminUsersPage', () => {
  it('renders tenant users with membership, roles and teams', async () => {
    vi.stubGlobal('fetch', vi.fn().mockResolvedValue(okResponse(usersPayload())));

    renderWithProviders(<AdminUsersPage />);

    expect(await screen.findByRole('heading', { name: 'Users' })).toBeInTheDocument();

    const table = await screen.findByRole('table', { name: 'Tenant users' });

    expect(within(table).getByText('Ada Lovelace')).toBeInTheDocument();
    expect(within(table).getByText('ada@example.test')).toBeInTheDocument();
    expect(within(table).getByText('active')).toBeInTheDocument();
    expect(within(table).getByText('Tenant Admin')).toBeInTheDocument();
    expect(within(table).getByText('Inside Sales')).toBeInTheDocument();
    expect(within(table).getByText('02/08/2026')).toBeInTheDocument();
  });

  it('shows an empty state when the tenant has no users', async () => {
    vi.stubGlobal('fetch', vi.fn().mockResolvedValue(okResponse(usersPayload([]))));

    renderWithProviders(<AdminUsersPage />);

    expect(await screen.findByText('Nessun utente')).toBeInTheDocument();
    expect(screen.getByText('Invita il primo utente per questo tenant.')).toBeInTheDocument();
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
              request_id: 'users-forbidden',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'users-forbidden' }),
      }),
    );

    renderWithProviders(<AdminUsersPage />);

    expect(await screen.findByRole('alert')).toHaveTextContent('Accesso non consentito');
    expect(screen.getByRole('button', { name: 'Riprova' })).toBeInTheDocument();
    expect(screen.getByText('request_id: users-forbidden')).toBeInTheDocument();
  });

  it('creates an invitation from the users screen', async () => {
    const fetchMock = vi.fn()
      .mockResolvedValueOnce(okResponse(usersPayload()))
      .mockResolvedValueOnce({
        ok: true,
        status: 201,
        json: () =>
          Promise.resolve({
            data: {
              id: 'invitation-1',
              email: 'new-user@example.test',
              status: 'pending',
              invited_by_user_id: 'user-1',
              accepted_by_user_id: null,
              expires_at: '2026-08-13T00:00:00.000000Z',
              accepted_at: null,
              cancelled_at: null,
              created_at: '2026-08-06T00:00:00.000000Z',
              updated_at: '2026-08-06T00:00:00.000000Z',
            },
            meta: {
              accept_token: 'local-token',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'invite-request' }),
      })
      .mockResolvedValueOnce(okResponse(usersPayload()));

    vi.stubGlobal('fetch', fetchMock);

    renderWithProviders(<AdminUsersPage />);

    await screen.findByText('Ada Lovelace');
    await userEvent.type(screen.getByLabelText('Email'), 'new-user@example.test');
    await userEvent.click(screen.getByRole('button', { name: 'Send invite' }));

    expect(await screen.findByText('Invitation created')).toBeInTheDocument();
    expect(screen.getByText('Pending invitation for new-user@example.test.')).toBeInTheDocument();
    expect(screen.getByText('accept_token: local-token')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/invitations',
      expect.objectContaining({
        body: JSON.stringify({
          email: 'new-user@example.test',
          expires_in_days: 7,
        }),
        method: 'POST',
      }),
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

function okResponse(payload: unknown) {
  return {
    ok: true,
    json: () => Promise.resolve(payload),
    headers: new Headers({ 'X-Request-ID': 'users-request' }),
  };
}

function usersPayload(users = [
  {
    id: 'user-2',
    name: 'Ada Lovelace',
    email: 'ada@example.test',
    roles: [
      {
        id: 'role-1',
        key: 'tenant-admin',
        name: 'Tenant Admin',
        status: 'active',
        is_system_managed: false,
      },
    ],
    teams: [
      {
        id: 'team-1',
        key: 'inside-sales',
        name: 'Inside Sales',
        status: 'active',
        membership_status: 'active',
      },
    ],
    membership: {
      status: 'active',
      invited_at: null,
      activated_at: '2026-08-01T00:00:00.000000Z',
      suspended_at: null,
      removed_at: null,
      last_accessed_at: '2026-08-02T10:00:00.000000Z',
      created_at: '2026-08-01T00:00:00.000000Z',
      updated_at: '2026-08-02T10:00:00.000000Z',
    },
  },
]) {
  return {
    data: users,
    meta: {
      pagination: {
        current_page: 1,
        per_page: 25,
        total: users.length,
        last_page: 1,
      },
    },
  };
}
