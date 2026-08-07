import type { ApiErrorPayload, RequestOptions } from './types';

const DEFAULT_API_BASE_URL = 'http://127.0.0.1:8000/api/v1';
const API_PREFIX = '/api/v1';

type TenantIdProvider = () => string | null;

class ApiClient {
  private tenantIdProvider: TenantIdProvider = () => null;

  constructor(private readonly baseUrl = import.meta.env.VITE_API_BASE_URL ?? DEFAULT_API_BASE_URL) {}

  setTenantIdProvider(provider: TenantIdProvider): void {
    this.tenantIdProvider = provider;
  }

  get<TResponse>(path: string, options: RequestOptions = {}): Promise<TResponse> {
    return this.request<TResponse>(path, {
      ...options,
      method: 'GET',
    });
  }

  post<TResponse, TBody = unknown>(
    path: string,
    body?: TBody,
    options: RequestOptions = {},
  ): Promise<TResponse> {
    return this.request<TResponse>(path, {
      ...options,
      body: body === undefined ? undefined : JSON.stringify(body),
      method: 'POST',
    });
  }

  patch<TResponse, TBody = unknown>(
    path: string,
    body?: TBody,
    options: RequestOptions = {},
  ): Promise<TResponse> {
    return this.request<TResponse>(path, {
      ...options,
      body: body === undefined ? undefined : JSON.stringify(body),
      method: 'PATCH',
    });
  }

  delete<TResponse>(path: string, options: RequestOptions = {}): Promise<TResponse> {
    return this.request<TResponse>(path, {
      ...options,
      method: 'DELETE',
    });
  }

  async request<TResponse>(path: string, options: RequestOptions = {}): Promise<TResponse> {
    const { skipTenantHeader = false, ...requestOptions } = options;
    const tenantId = this.tenantIdProvider();
    const headers = new Headers(requestOptions.headers);
    const requestId = this.requestId();

    headers.set('Accept', 'application/json');
    headers.set('Content-Type', 'application/json');
    headers.set('X-Request-ID', requestId);
    headers.set('X-Correlation-ID', headers.get('X-Correlation-ID') ?? requestId);

    if (!skipTenantHeader && tenantId !== null) {
      headers.set('X-Tenant-ID', tenantId);
    }

    const response = await fetch(this.url(path), {
      ...requestOptions,
      headers,
      credentials: 'include',
    });

    if (!response.ok) {
      throw await this.toApiError(response);
    }

    return response.json() as Promise<TResponse>;
  }

  async ensureCsrfCookie(): Promise<void> {
    const requestId = this.requestId();

    const response = await fetch(this.csrfUrl(), {
      credentials: 'include',
      headers: {
        Accept: 'application/json',
        'X-Correlation-ID': requestId,
        'X-Request-ID': requestId,
      },
    });

    if (!response.ok) {
      throw await this.toApiError(response);
    }
  }

  private url(path: string): string {
    const normalizedPath = path.startsWith('/') ? path : `/${path}`;

    return `${this.baseUrl}${normalizedPath}`;
  }

  private csrfUrl(): string {
    const apiPrefixIndex = this.baseUrl.lastIndexOf(API_PREFIX);
    const appBaseUrl = apiPrefixIndex === -1 ? this.baseUrl : this.baseUrl.slice(0, apiPrefixIndex);

    return `${appBaseUrl}/sanctum/csrf-cookie`;
  }

  private requestId(): string {
    if ('randomUUID' in crypto) {
      return crypto.randomUUID();
    }

    return `frontend-${Date.now()}`;
  }

  private async toApiError(response: Response): Promise<ApiErrorPayload> {
    try {
      return (await response.json()) as ApiErrorPayload;
    } catch {
      return {
        error: {
          code: 'UNEXPECTED_RESPONSE',
          message: 'The API returned an unexpected response.',
          details: {},
        },
        meta: {
          correlation_id: response.headers.get('X-Correlation-ID') ?? response.headers.get('X-Request-ID') ?? 'unavailable',
          request_id: response.headers.get('X-Request-ID') ?? 'unavailable',
        },
      };
    }
  }
}

export const apiClient = new ApiClient();
