type LoadingStateProps = {
  label: string;
};

type EmptyStateProps = {
  title: string;
  message: string;
};

type ErrorStateProps = {
  action?: {
    label: string;
    onClick: () => void;
  };
  details?: string;
  title: string;
  message: string;
};

export function LoadingState({ label }: LoadingStateProps) {
  return (
    <div className="feedback-state" role="status" aria-live="polite">
      <span className="skeleton-line" aria-hidden="true" />
      <span>{label}</span>
    </div>
  );
}

export function EmptyState({ title, message }: EmptyStateProps) {
  return (
    <div className="feedback-state">
      <strong>{title}</strong>
      <span>{message}</span>
    </div>
  );
}

export function ErrorState({ action, details, title, message }: ErrorStateProps) {
  return (
    <div className="feedback-state feedback-state-error" role="alert">
      <strong>{title}</strong>
      <span>{message}</span>
      {details === undefined ? null : <code>{details}</code>}
      {action === undefined ? null : (
        <button className="feedback-state-action" onClick={action.onClick} type="button">
          {action.label}
        </button>
      )}
    </div>
  );
}
