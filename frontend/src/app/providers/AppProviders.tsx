import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import type { ReactNode } from 'react';
import { useState } from 'react';

import { AppErrorBoundary } from '../errors/AppErrorBoundary';
import { apiClient } from '../../shared/api/apiClient';
import { AuthProvider } from '../../shared/auth/AuthProvider';
import { getSelectedTenantId } from '../../shared/auth/tenantSelection';

type AppProvidersProps = {
  children: ReactNode;
};

apiClient.setTenantIdProvider(getSelectedTenantId);

export function AppProviders({ children }: AppProvidersProps) {
  const [queryClient] = useState(
    () =>
      new QueryClient({
        defaultOptions: {
          queries: {
            retry: 1,
            refetchOnWindowFocus: false,
            staleTime: 30_000,
          },
        },
      }),
  );

  return (
    <AppErrorBoundary>
      <QueryClientProvider client={queryClient}>
        <AuthProvider>{children}</AuthProvider>
      </QueryClientProvider>
    </AppErrorBoundary>
  );
}
