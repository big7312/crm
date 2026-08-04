import { createContext, useContext } from 'react';

import type { LoginInput } from './authApi';
import { initialAuthState, type AuthState } from './authState';

export type AuthContextValue = AuthState & {
  isLoading: boolean;
  login: (input: LoginInput) => Promise<void>;
  logout: () => Promise<void>;
  selectTenant: (tenantId: string | null) => void;
};

export const AuthContext = createContext<AuthContextValue>({
  ...initialAuthState,
  isLoading: false,
  login: async () => undefined,
  logout: async () => undefined,
  selectTenant: () => undefined,
});

export function useAuth(): AuthContextValue {
  return useContext(AuthContext);
}
