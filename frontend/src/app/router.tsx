import { AdminRolesPage } from './routes/AdminRolesPage';
import { AdminConfigurationPage } from './routes/AdminConfigurationPage';
import { AdminTeamsPage } from './routes/AdminTeamsPage';
import { AdminUsersPage } from './routes/AdminUsersPage';
import { AdminWorkspacePage } from './routes/AdminWorkspacePage';
import { FoundationPage } from './routes/FoundationPage';
import { AppShell } from './shell/AppShell';

export function AppRouter() {
  const path = window.location.pathname;

  return (
    <AppShell>
      {path.startsWith('/admin/users') ? (
        <AdminUsersPage />
      ) : path.startsWith('/admin/configuration') ? (
        <AdminConfigurationPage />
      ) : path.startsWith('/admin/teams') ? (
        <AdminTeamsPage />
      ) : path.startsWith('/admin/roles') ? (
        <AdminRolesPage />
      ) : path.startsWith('/admin') ? (
        <AdminWorkspacePage />
      ) : (
        <FoundationPage />
      )}
    </AppShell>
  );
}
