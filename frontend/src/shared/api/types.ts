export type ApiErrorPayload = {
  error: {
    code: string;
    message: string;
    details: Record<string, unknown>;
  };
  meta: {
    correlation_id?: string;
    request_id: string;
  };
};

export type RequestOptions = Omit<RequestInit, 'credentials'> & {
  skipTenantHeader?: boolean;
};
