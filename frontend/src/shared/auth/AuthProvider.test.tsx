import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen } from '@testing-library/react';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthProvider } from './AuthProvider';
import { useAuth } from './authContext';

afterEach(() => {
  vi.unstubAllGlobals();
  window.localStorage.clear();
});

describe('AuthProvider', () => {
  it('exposes anonymous state when the backend requires authentication', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({
        ok: false,
        json: () =>
          Promise.resolve({
            error: {
              code: 'AUTHENTICATION_REQUIRED',
              message: 'Authentication is required.',
              details: {},
            },
            meta: { request_id: 'auth-request' },
          }),
        headers: new Headers({ 'X-Request-ID': 'auth-request' }),
      }),
    );

    renderWithAuth(<AuthProbe />);

    expect(await screen.findByText('anonymous')).toBeInTheDocument();
    expect(screen.getByText('none')).toBeInTheDocument();
  });

  it('exposes the authenticated user returned by the API', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({
        ok: true,
        json: () =>
          Promise.resolve({
            user: {
              id: 'user-1',
              name: 'Ada Lovelace',
              email: 'ada@example.test',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'auth-request' }),
      }),
    );

    renderWithAuth(<AuthProbe />);

    expect(await screen.findByText('authenticated')).toBeInTheDocument();
    expect(screen.getByText('Ada Lovelace')).toBeInTheDocument();
  });
});

function renderWithAuth(children: ReactNode) {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
      },
    },
  });

  return render(
    <QueryClientProvider client={queryClient}>
      <AuthProvider>{children}</AuthProvider>
    </QueryClientProvider>,
  );
}

function AuthProbe() {
  const auth = useAuth();

  return (
    <div>
      <span>{auth.status}</span>
      <span>{auth.user?.name ?? 'none'}</span>
    </div>
  );
}
