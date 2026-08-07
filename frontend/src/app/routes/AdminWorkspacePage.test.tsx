import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen, within } from '@testing-library/react';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthContext, type AuthContextValue } from '../../shared/auth/authContext';
import { AdminWorkspacePage } from './AdminWorkspacePage';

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

describe('AdminWorkspacePage', () => {
  it('renders the authorized admin workspace shell', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({
        ok: true,
        json: () =>
          Promise.resolve({
            data: {
              id: 'tenant-1',
              name: 'Tenant One',
              slug: 'tenant-one',
              status: 'active',
              created_at: null,
              updated_at: null,
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'admin-request' }),
      }),
    );

    renderWithProviders(<AdminWorkspacePage />);

    expect(screen.getByRole('heading', { name: 'Admin workspace' })).toBeInTheDocument();
    expect(await screen.findByText('Tenant One')).toBeInTheDocument();
    expect(screen.getByText('tenant-one')).toBeInTheDocument();

    const areas = screen.getByRole('region', { name: 'Admin workspace areas' });

    expect(within(areas).getByRole('link', { name: /Users/i })).toHaveAttribute('href', '/admin/users');
    expect(within(areas).getByRole('link', { name: /Teams/i })).toHaveAttribute('href', '/admin/teams');
    expect(within(areas).getByRole('link', { name: /Roles/i })).toHaveAttribute('href', '/admin/roles');
    expect(within(areas).getByRole('link', { name: /Invitations/i })).toHaveAttribute(
      'href',
      '/admin/invitations',
    );
  });

  it('shows a recoverable forbidden state when backend authorization denies access', async () => {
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
              request_id: 'forbidden-request',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'forbidden-request' }),
      }),
    );

    renderWithProviders(<AdminWorkspacePage />);

    expect(await screen.findByRole('alert')).toHaveTextContent('Accesso non consentito');
    expect(screen.getByRole('button', { name: 'Riprova' })).toBeInTheDocument();
    expect(screen.getByText('request_id: forbidden-request')).toBeInTheDocument();
  });
});

function renderWithProviders(children: ReactNode) {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
      },
    },
  });

  return render(
    <QueryClientProvider client={queryClient}>
      <AuthContext.Provider value={authenticatedAuth}>{children}</AuthContext.Provider>
    </QueryClientProvider>,
  );
}
