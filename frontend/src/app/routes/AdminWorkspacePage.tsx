import { useQuery } from '@tanstack/react-query';

import { toPresentableApiError } from '../../shared/api/apiErrors';
import { fetchAdminTenant } from '../../shared/admin/adminApi';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

const adminAreas = [
  {
    href: '/admin/configuration',
    label: 'Configuration',
    readiness: 'F2.13',
    summary: 'Inspect configuration readiness, module targets, custom fields and publish activity.',
  },
  {
    href: '/admin/users',
    label: 'Users',
    readiness: 'F1.9',
    summary: 'Inspect tenant users and prepare invitation-driven onboarding.',
  },
  {
    href: '/admin/teams',
    label: 'Teams',
    readiness: 'F1.10',
    summary: 'Prepare team structure without exposing hierarchy tools yet.',
  },
  {
    href: '/admin/roles',
    label: 'Roles',
    readiness: 'F1.11',
    summary: 'Review the future role and permission-set administration entry point.',
  },
  {
    href: '/admin/invitations',
    label: 'Invitations',
    readiness: 'F1.7',
    summary: 'Invitation APIs exist; the full operator-facing UI arrives later.',
  },
];

export function AdminWorkspacePage() {
  const auth = useAuth();
  const tenant = useQuery({
    queryKey: ['admin', 'tenant'],
    queryFn: fetchAdminTenant,
    retry: false,
  });
  const tenantError = toPresentableApiError(tenant.error);

  return (
    <div className="admin-workspace">
      <section className="admin-workspace-hero" aria-labelledby="admin-workspace-title">
        <div>
          <p className="eyebrow">Administration</p>
          <h2 id="admin-workspace-title">Admin workspace</h2>
          <p>
            Secure tenant administration starts here: access, people, teams and permission surfaces stay behind
            server-side checks.
          </p>
        </div>
        <Badge tone="info">F1.8 shell</Badge>
      </section>

      <div className="admin-workspace-main">
        <Surface className="admin-workspace-panel">
          <Stack>
            <div>
              <p className="eyebrow">Tenant context</p>
              <h3>Access snapshot</h3>
            </div>

            {auth.isLoading || tenant.isPending ? (
              <LoadingState label="Verifica permessi admin in corso" />
            ) : auth.status !== 'authenticated' ? (
              <EmptyState title="Sessione richiesta" message="Accedi con un utente autorizzato per aprire Admin." />
            ) : tenant.isError ? (
              <ErrorState
                action={{
                  label: 'Riprova',
                  onClick: () => {
                    void tenant.refetch();
                  },
                }}
                details={tenantError.requestId === null ? undefined : `request_id: ${tenantError.requestId}`}
                title={tenantError.title}
                message={tenantError.message}
              />
            ) : (
              <div className="admin-tenant-summary" aria-live="polite">
                <span>
                  <strong>{tenant.data.data.name}</strong>
                  <span>{tenant.data.data.slug}</span>
                </span>
                <Badge tone={tenant.data.data.status === 'active' ? 'success' : 'warning'}>
                  {tenant.data.data.status}
                </Badge>
              </div>
            )}
          </Stack>
        </Surface>

        <section className="admin-area-list" aria-label="Admin workspace areas">
          {adminAreas.map((area) => (
            <a className="admin-area-row" href={area.href} key={area.href}>
              <span>
                <strong>{area.label}</strong>
                <span>{area.summary}</span>
              </span>
              <Cluster>
                <Badge tone={area.readiness === 'F1.7' ? 'success' : 'neutral'}>{area.readiness}</Badge>
                <span className="admin-area-arrow" aria-hidden="true">
                  -&gt;
                </span>
              </Cluster>
            </a>
          ))}
        </section>

        <Alert
          title="Security boundary"
          message="The workspace can guide and hide actions, but backend authorization remains authoritative for every admin endpoint."
        />
      </div>
    </div>
  );
}
