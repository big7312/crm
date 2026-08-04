import { apiClient } from '../api/apiClient';
import type { AuthenticatedUser } from './authState';

export type LoginInput = {
  email: string;
  password: string;
};

export type AuthUserResponse = {
  user: AuthenticatedUser;
};

export type LogoutResponse = {
  status: 'ok';
};

export async function fetchAuthenticatedUser(): Promise<AuthUserResponse> {
  return apiClient.get<AuthUserResponse>('/auth/me');
}

export async function login(input: LoginInput): Promise<AuthUserResponse> {
  await apiClient.ensureCsrfCookie();

  return apiClient.post<AuthUserResponse, LoginInput>('/auth/login', input, {
    skipTenantHeader: true,
  });
}

export async function logout(): Promise<LogoutResponse> {
  await apiClient.ensureCsrfCookie();

  return apiClient.post<LogoutResponse>('/auth/logout');
}
