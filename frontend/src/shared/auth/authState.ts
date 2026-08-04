export type AuthStatus = 'unknown' | 'authenticated' | 'anonymous';

export type AuthenticatedUser = {
  id: string;
  name: string;
  email: string;
};

export type AuthState = {
  status: AuthStatus;
  selectedTenantId: string | null;
  user: AuthenticatedUser | null;
};

export const initialAuthState: AuthState = {
  selectedTenantId: null,
  status: 'unknown',
  user: null,
};
