import { describe, expect, it } from 'vitest';

import { toPresentableApiError } from './apiErrors';

describe('toPresentableApiError', () => {
  it('maps API errors to user-safe messages with observability ids', () => {
    expect(
      toPresentableApiError({
        error: {
          code: 'AUTHORIZATION_DENIED',
          message: 'This action is not authorized.',
          details: {},
        },
        meta: {
          correlation_id: 'correlation-1',
          request_id: 'request-1',
        },
      }),
    ).toMatchObject({
      title: 'Accesso non consentito',
      correlationId: 'correlation-1',
      requestId: 'request-1',
    });
  });

  it('uses a recovery-oriented network fallback', () => {
    expect(toPresentableApiError(new Error('Failed to fetch'))).toMatchObject({
      title: 'Servizio non raggiungibile',
      correlationId: null,
      requestId: null,
    });
  });
});
