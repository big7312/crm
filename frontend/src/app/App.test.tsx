import { render, screen } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { App } from './App';

afterEach(() => {
  vi.unstubAllGlobals();
});

describe('App', () => {
  it('renders the frontend foundation page', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn((input: RequestInfo | URL) => {
        const url = String(input);

        if (url.endsWith('/auth/me')) {
          return Promise.resolve({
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
          });
        }

        return Promise.resolve({
          ok: true,
          json: () =>
            Promise.resolve({
              status: 'ok',
              service: 'crm-backend',
              check: 'ready',
              dependencies: {
                cache: 'ok',
                database: 'ok',
              },
            }),
          headers: new Headers({ 'X-Request-ID': 'test-request' }),
        });
      }),
    );

    render(<App />);

    expect(screen.getByRole('heading', { name: 'Workspace foundation' })).toBeInTheDocument();
    expect(screen.getByRole('heading', { name: 'Observability and error handling' })).toBeInTheDocument();
    expect(await screen.findByText('crm-backend')).toBeInTheDocument();
    expect(await screen.findByText('DB ok / Cache ok')).toBeInTheDocument();
    expect(await screen.findAllByText('Sessione ospite')).toHaveLength(2);
  });

  it('shows an accessible API error state', async () => {
    vi.stubGlobal('fetch', vi.fn().mockRejectedValue(new Error('Network error')));

    render(<App />);

    expect(await screen.findByRole('alert', {}, { timeout: 4_000 })).toHaveTextContent(
      'Servizio non raggiungibile',
    );
    expect(screen.getByRole('button', { name: 'Riprova' })).toBeInTheDocument();
  });
});
