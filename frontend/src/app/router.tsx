import { FoundationPage } from './routes/FoundationPage';
import { AppShell } from './shell/AppShell';

export function AppRouter() {
  return (
    <AppShell>
      <FoundationPage />
    </AppShell>
  );
}
