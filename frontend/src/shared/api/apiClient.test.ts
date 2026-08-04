import { afterEach, describe, expect, it, vi } from 'vitest';

import { apiClient } from './apiClient';

afterEach(() => {
  apiClient.setTenantIdProvider(() => null);
  vi.unstubAllGlobals();
});

describe('apiClient', () => {
  it('throws the backend error contract when the API rejects a request', async () => {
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
            meta: {
              request_id: 'request-1',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'request-1' }),
      }),
    );

    await expect(apiClient.get('/auth/me')).rejects.toMatchObject({
      error: {
        code: 'AUTHENTICATION_REQUIRED',
      },
      meta: {
        request_id: 'request-1',
      },
    });
  });

  it('adds request and tenant headers from the configured tenant provider', async () => {
    const fetchMock = vi.fn().mockResolvedValue({
      ok: true,
      json: () => Promise.resolve({ status: 'ok' }),
      headers: new Headers({ 'X-Request-ID': 'request-2' }),
    });

    vi.stubGlobal('fetch', fetchMock);
    apiClient.setTenantIdProvider(() => 'tenant-1');

    await apiClient.get('/health');

    const headers = fetchMock.mock.calls[0]?.[1]?.headers as Headers;

    expect(headers.get('Accept')).toBe('application/json');
    expect(headers.get('X-Correlation-ID')).toBeTruthy();
    expect(headers.get('X-Request-ID')).toBeTruthy();
    expect(headers.get('X-Tenant-ID')).toBe('tenant-1');
  });

  it('can skip the tenant header for tenant-neutral requests', async () => {
    const fetchMock = vi.fn().mockResolvedValue({
      ok: true,
      json: () => Promise.resolve({ user: null }),
      headers: new Headers({ 'X-Request-ID': 'request-3' }),
    });

    vi.stubGlobal('fetch', fetchMock);
    apiClient.setTenantIdProvider(() => 'tenant-1');

    await apiClient.post('/auth/login', { email: 'user@example.test' }, { skipTenantHeader: true });

    const headers = fetchMock.mock.calls[0]?.[1]?.headers as Headers;

    expect(headers.get('X-Tenant-ID')).toBeNull();
  });
});
