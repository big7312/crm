import { useQuery } from '@tanstack/react-query';

import { apiClient } from '../../shared/api/apiClient';
import { toPresentableApiError } from '../../shared/api/apiErrors';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { TextField } from '../../shared/ui/Field';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

type HealthResponse = {
  check?: string;
  dependencies?: Record<string, string>;
  status: string;
  service: string;
};

export function FoundationPage() {
  const auth = useAuth();
  const health = useQuery({
    queryKey: ['api-health'],
    queryFn: () => apiClient.get<HealthResponse>('/health/ready'),
  });
  const healthError = toPresentableApiError(health.error);

  return (
    <div className="foundation-page">
      <section className="foundation-hero" aria-labelledby="foundation-title">
        <div>
          <p className="eyebrow">F0.15</p>
          <h2 id="foundation-title">Observability and error handling</h2>
        </div>
        <Badge tone="info">Observable foundation</Badge>
      </section>

      <div className="foundation-main">
        <Surface className="foundation-panel">
          <div>
            <p className="eyebrow">API-first</p>
            <h2 id="foundation-status-title">Backend connection</h2>
          </div>

          {health.isPending ? (
            <LoadingState label="Verifica backend in corso" />
          ) : health.isError ? (
            <ErrorState
              action={{
                label: 'Riprova',
                onClick: () => {
                  void health.refetch();
                },
              }}
              details={healthError.requestId === null ? undefined : `request_id: ${healthError.requestId}`}
              title={healthError.title}
              message={`${healthError.message} Avvia Laravel o verifica VITE_API_BASE_URL.`}
            />
          ) : health.data.status === 'ok' ? (
            <div className="health-result health-result-grid" aria-live="polite">
              <span>
                <span className="health-dot" aria-hidden="true" />
                <strong>{health.data.service}</strong>
              </span>
              <span>{health.data.check ?? 'health'}</span>
              {health.data.dependencies === undefined ? null : (
                <span>
                  DB {health.data.dependencies.database} / Cache {health.data.dependencies.cache}
                </span>
              )}
            </div>
          ) : (
            <EmptyState title="Stato non disponibile" message="Il backend ha risposto senza uno stato utilizzabile." />
          )}
        </Surface>

        <Surface className="foundation-panel">
          <div>
            <p className="eyebrow">Auth bridge</p>
            <h2>Session foundation</h2>
          </div>

          {auth.isLoading ? (
            <LoadingState label="Verifica sessione in corso" />
          ) : auth.status === 'authenticated' && auth.user !== null ? (
            <div className="auth-result" aria-live="polite">
              <span>
                <strong>{auth.user.name}</strong>
                <span>{auth.user.email}</span>
              </span>
              <Badge tone="success">Autenticato</Badge>
            </div>
          ) : (
            <EmptyState
              title="Sessione ospite"
              message="Il bridge auth e pronto. La schermata di login verra introdotta solo quando prevista dal piano."
            />
          )}
        </Surface>

        <section className="foundation-grid" aria-label="Frontend foundations">
          <article>
            <h2>Correlation</h2>
            <p>Request id e correlation id attraversano API, errori e log foundation.</p>
          </article>
          <article>
            <h2>Health</h2>
            <p>Liveness e readiness separano processo attivo e dipendenze minime.</p>
          </article>
          <article>
            <h2>Resilience</h2>
            <p>Error boundary, stati errore e recovery action sono primitive comuni.</p>
          </article>
        </section>

        <Surface>
          <Stack>
            <div>
              <p className="eyebrow">Design system</p>
              <h2>Foundation primitives</h2>
            </div>
            <Alert
              title="Anteprima tecnica"
              message="Questi elementi validano token, stati, focus e composizione. Non rappresentano funzionalità CRM disponibili."
            />
            <Cluster>
              <Button variant="primary">Azione primaria</Button>
              <Button variant="secondary">Azione secondaria</Button>
              <Button variant="tertiary">Azione leggera</Button>
            </Cluster>
            <Cluster>
              <Badge tone="neutral">Neutral</Badge>
              <Badge tone="success">Success</Badge>
              <Badge tone="warning">Warning</Badge>
              <Badge tone="danger">Danger</Badge>
            </Cluster>
            <TextField
              helperText="Label persistente, helper text e stati accessibili sono parte della foundation."
              label="Campo foundation"
              readOnly
              value="Solo anteprima"
            />
          </Stack>
        </Surface>
      </div>
    </div>
  );
}
