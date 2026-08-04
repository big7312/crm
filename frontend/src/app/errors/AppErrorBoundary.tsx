import { Component, type ErrorInfo, type ReactNode } from 'react';

import { ErrorState } from '../../shared/ui/FeedbackStates';

type AppErrorBoundaryProps = {
  children: ReactNode;
};

type AppErrorBoundaryState = {
  hasError: boolean;
};

export class AppErrorBoundary extends Component<AppErrorBoundaryProps, AppErrorBoundaryState> {
  state: AppErrorBoundaryState = {
    hasError: false,
  };

  static getDerivedStateFromError(): AppErrorBoundaryState {
    return { hasError: true };
  }

  componentDidCatch(error: Error, errorInfo: ErrorInfo): void {
    console.error('Unhandled frontend error', { error, errorInfo });
  }

  render() {
    if (this.state.hasError) {
      return (
        <ErrorState
          title="Interfaccia non disponibile"
          message="Ricarica la pagina. Se il problema continua, conserva il request id dell'API più recente."
        />
      );
    }

    return this.props.children;
  }
}
