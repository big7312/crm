import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthContext, type AuthContextValue } from '../../shared/auth/authContext';
import { AdminRolesPage } from './AdminRolesPage';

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

describe('AdminRolesPage', () => {
  it('renders roles, permission sets and assignable permissions', async () => {
    vi.stubGlobal('fetch', vi.fn().mockImplementation(fetchByPath()));

    renderWithProviders(<AdminRolesPage />);

    expect(await screen.findByRole('heading', { name: 'Roles' })).toBeInTheDocument();
    expect(await screen.findByRole('button', { name: /Inside Sales/i })).toBeInTheDocument();
    expect(screen.getAllByRole('button', { name: /User Reading/i }).length).toBeGreaterThan(0);
    expect(screen.getByRole('checkbox', { name: /View users/i })).toBeInTheDocument();
  });

  it('disables editing for system managed access configuration', async () => {
    vi.stubGlobal('fetch', vi.fn().mockImplementation(fetchByPath({
      roles: [rolePayload({ is_system_managed: true })],
    })));

    renderWithProviders(<AdminRolesPage />);

    await userEvent.click(await screen.findByRole('button', { name: /Inside Sales/i }));

    expect(screen.getByLabelText('Role name')).toBeDisabled();
    expect(screen.getByRole('button', { name: 'Save role' })).toBeDisabled();
  });

  it('creates a permission set from assignable permissions', async () => {
    const fetchMock = vi.fn().mockImplementation(fetchByPath());

    vi.stubGlobal('fetch', fetchMock);

    renderWithProviders(<AdminRolesPage />);

    await screen.findByRole('checkbox', { name: /View users/i });
    await userEvent.type(screen.getByLabelText('Set name'), 'Team View');
    await userEvent.type(screen.getByLabelText('Set key'), 'team-view');
    await userEvent.click(screen.getByRole('checkbox', { name: /View teams/i }));
    await userEvent.click(screen.getByRole('button', { name: 'Create set' }));

    expect(await screen.findByText('Permission set created.')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/permission-sets',
      expect.objectContaining({
        body: JSON.stringify({
          description: null,
          key: 'team-view',
          name: 'Team View',
          permission_keys: ['admin.teams.view'],
        }),
        method: 'POST',
      }),
    );
  });

  it('creates a role with selected permission sets', async () => {
    const fetchMock = vi.fn().mockImplementation(fetchByPath());

    vi.stubGlobal('fetch', fetchMock);

    renderWithProviders(<AdminRolesPage />);

    expect(await screen.findByRole('checkbox', { name: 'User Reading' })).toBeInTheDocument();
    await userEvent.type(screen.getByLabelText('Role name'), 'Operators');
    await userEvent.type(screen.getByLabelText('Role key'), 'operators');
    await userEvent.click(screen.getByRole('checkbox', { name: 'User Reading' }));
    await userEvent.click(screen.getByRole('button', { name: 'Create role' }));

    expect(await screen.findByText('Role created.')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(
      'http://127.0.0.1:8000/api/v1/admin/roles',
      expect.objectContaining({
        body: JSON.stringify({
          description: null,
          key: 'operators',
          name: 'Operators',
          permission_set_ids: ['set-1'],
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

function fetchByPath(overrides: { roles?: unknown[] } = {}) {
  return (url: string, init?: RequestInit) => {
    const path = new URL(url).pathname;

    if (init?.method === 'POST' && path.endsWith('/permission-sets')) {
      return Promise.resolve(okResponse({ data: permissionSetPayload({ key: 'team-view', name: 'Team View' }) }, 201));
    }

    if (init?.method === 'POST' && path.endsWith('/roles')) {
      return Promise.resolve(okResponse({ data: rolePayload({ key: 'operators', name: 'Operators' }) }, 201));
    }

    if (path.endsWith('/roles')) {
      return Promise.resolve(okResponse(paginated(overrides.roles ?? [rolePayload()])));
    }

    if (path.endsWith('/permission-sets')) {
      return Promise.resolve(okResponse(paginated([permissionSetPayload()])));
    }

    if (path.endsWith('/permissions')) {
      return Promise.resolve(okResponse(paginated([
        permissionPayload('admin.users.view', 'View users', 'users'),
        permissionPayload('admin.teams.view', 'View teams', 'teams'),
      ])));
    }

    return Promise.resolve(okResponse(paginated([])));
  };
}

function okResponse(payload: unknown, status = 200) {
  return {
    ok: true,
    status,
    json: () => Promise.resolve(payload),
    headers: new Headers({ 'X-Request-ID': 'roles-request' }),
  };
}

function paginated(data: unknown[]) {
  return {
    data,
    meta: {
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 100,
        total: data.length,
      },
    },
  };
}

function rolePayload(overrides: Partial<{ is_system_managed: boolean; key: string; name: string }> = {}) {
  return {
    id: 'role-1',
    key: overrides.key ?? 'inside-sales',
    name: overrides.name ?? 'Inside Sales',
    description: null,
    status: 'active',
    is_system_managed: overrides.is_system_managed ?? false,
    permission_sets: [
      {
        id: 'set-1',
        key: 'user-reading',
        name: 'User Reading',
        status: 'active',
        is_system_managed: false,
      },
    ],
    created_at: '2026-08-06T00:00:00.000000Z',
    updated_at: '2026-08-06T00:00:00.000000Z',
  };
}

function permissionSetPayload(overrides: Partial<{ key: string; name: string }> = {}) {
  return {
    id: 'set-1',
    key: overrides.key ?? 'user-reading',
    name: overrides.name ?? 'User Reading',
    description: null,
    status: 'active',
    is_system_managed: false,
    permissions: [
      {
        key: 'admin.users.view',
        name: 'View users',
        category: 'users',
        is_platform_protected: true,
        is_tenant_assignable: true,
      },
    ],
    created_at: '2026-08-06T00:00:00.000000Z',
    updated_at: '2026-08-06T00:00:00.000000Z',
  };
}

function permissionPayload(key: string, name: string, category: string) {
  return {
    id: key,
    key,
    name,
    description: null,
    category,
    is_platform_protected: true,
    is_tenant_assignable: true,
    created_at: '2026-08-06T00:00:00.000000Z',
    updated_at: '2026-08-06T00:00:00.000000Z',
  };
}
