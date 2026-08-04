import type { ApiErrorPayload } from './types';

export type PresentableApiError = {
  title: string;
  message: string;
  requestId: string | null;
  correlationId: string | null;
};

export function toPresentableApiError(error: unknown): PresentableApiError {
  if (!isApiErrorPayload(error)) {
    return {
      title: 'Servizio non raggiungibile',
      message: 'Verifica la connessione o riprova tra poco.',
      correlationId: null,
      requestId: null,
    };
  }

  return {
    ...messageForCode(error.error.code),
    correlationId: error.meta.correlation_id ?? null,
    requestId: error.meta.request_id,
  };
}

function isApiErrorPayload(error: unknown): error is ApiErrorPayload {
  return typeof error === 'object'
    && error !== null
    && 'error' in error
    && 'meta' in error;
}

function messageForCode(code: string): Pick<PresentableApiError, 'message' | 'title'> {
  switch (code) {
    case 'AUTHENTICATION_REQUIRED':
      return {
        title: 'Sessione richiesta',
        message: 'Accedi per continuare.',
      };
    case 'AUTHORIZATION_DENIED':
      return {
        title: 'Accesso non consentito',
        message: 'Il tuo utente non ha accesso a questa area o tenant.',
      };
    case 'VALIDATION_FAILED':
      return {
        title: 'Dati non validi',
        message: 'Controlla i campi evidenziati e riprova.',
      };
    case 'NOT_FOUND':
      return {
        title: 'Risorsa non trovata',
        message: 'La risorsa richiesta non esiste o non e disponibile.',
      };
    default:
      return {
        title: 'Errore imprevisto',
        message: 'Riprova tra poco. Se il problema continua, usa il request id per assistenza.',
      };
  }
}
