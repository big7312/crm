import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useCallback, useMemo, useState, type ReactNode } from 'react';

import type { ApiErrorPayload } from '../api/types';
import { fetchAuthenticatedUser, login, logout, type LoginInput } from './authApi';
import { AuthContext, type AuthContextValue } from './authContext';
import { getSelectedTenantId, setSelectedTenantId } from './tenantSelection';

const AUTH_QUERY_KEY = ['auth', 'me'];

type AuthProviderProps = {
  children: ReactNode;
};

export function AuthProvider({ children }: AuthProviderProps) {
  const queryClient = useQueryClient();
  const [selectedTenantId, setSelectedTenantIdState] = useState(() => getSelectedTenantId());

  const me = useQuery({
    queryKey: AUTH_QUERY_KEY,
    queryFn: fetchAuthenticatedUser,
    retry: false,
  });

  const loginMutation = useMutation({
    mutationFn: login,
    onSuccess: (data) => {
      queryClient.setQueryData(AUTH_QUERY_KEY, data);
    },
  });
  const loginPending = loginMutation.isPending;
  const loginMutateAsync = loginMutation.mutateAsync;

  const selectTenant = useCallback((tenantId: string | null): void => {
    setSelectedTenantId(tenantId);
    setSelectedTenantIdState(tenantId);
    void queryClient.invalidateQueries({ queryKey: AUTH_QUERY_KEY });
  }, [queryClient]);

  const logoutMutation = useMutation({
    mutationFn: logout,
    onSuccess: () => {
      queryClient.setQueryData(AUTH_QUERY_KEY, null);
      selectTenant(null);
    },
  });
  const logoutPending = logoutMutation.isPending;
  const logoutMutateAsync = logoutMutation.mutateAsync;

  const loginUser = useCallback(
    async (input: LoginInput): Promise<void> => {
      await loginMutateAsync(input);
    },
    [loginMutateAsync],
  );

  const logoutUser = useCallback(async (): Promise<void> => {
    await logoutMutateAsync();
  }, [logoutMutateAsync]);

  const value = useMemo<AuthContextValue>(() => {
    const isAnonymous = me.isError && isAuthBoundaryError(me.error);
    const user = me.data?.user ?? null;

    return {
      isLoading: me.isPending || loginPending || logoutPending,
      login: loginUser,
      logout: logoutUser,
      selectedTenantId,
      selectTenant,
      status: user !== null ? 'authenticated' : isAnonymous || me.isError ? 'anonymous' : 'unknown',
      user,
    };
  }, [
    me.data?.user,
    loginPending,
    loginUser,
    logoutPending,
    logoutUser,
    me.error,
    me.isError,
    me.isPending,
    selectTenant,
    selectedTenantId,
  ]);

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

function isAuthBoundaryError(error: unknown): boolean {
  if (typeof error !== 'object' || error === null || !('error' in error)) {
    return false;
  }

  const apiError = error as ApiErrorPayload;

  return apiError.error.code === 'AUTHENTICATION_REQUIRED' || apiError.error.code === 'AUTHORIZATION_DENIED';
}
