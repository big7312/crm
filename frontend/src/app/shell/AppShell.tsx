import type { ReactNode } from 'react';

import { useAuth } from '../../shared/auth/authContext';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { SkipLink } from '../../shared/ui/SkipLink';
import { mobileNavigation, primaryNavigation, type ShellNavItem } from './navigation';

type AppShellProps = {
  children: ReactNode;
};

export function AppShell({ children }: AppShellProps) {
  const auth = useAuth();
  const currentPath = window.location.pathname;
  const authLabel = auth.status === 'authenticated' ? auth.user?.name : 'Sessione ospite';
  const authBadge = auth.isLoading ? 'Verifica' : auth.status === 'authenticated' ? 'Autenticato' : 'Non autenticato';
  const heading = currentPath.startsWith('/admin') ? 'Admin workspace' : 'Workspace foundation';
  const eyebrow = currentPath.startsWith('/admin') ? 'Administration shell' : 'Application shell';

  return (
    <div className="app-shell">
      <SkipLink targetId="main-content" />
      <aside className="app-shell-rail" aria-label="Primary navigation">
        <div className="app-shell-brand" aria-label="CRM">
          <span className="app-shell-brand-mark" aria-hidden="true">
            C
          </span>
          <span className="app-shell-brand-name">CRM</span>
        </div>
        <nav className="app-shell-nav" aria-label="Workspace areas">
          {primaryNavigation.map((item) => (
            <ShellNavLink currentPath={currentPath} item={item} key={item.id} />
          ))}
        </nav>
      </aside>

      <div className="app-shell-body">
        <header className="app-shell-header">
          <div>
            <p className="eyebrow">{eyebrow}</p>
            <h1>{heading}</h1>
          </div>
          <div className="app-shell-header-tools">
            <div className="app-shell-session" aria-live="polite">
              <span className="app-shell-session-label">{authLabel}</span>
              <Badge tone={auth.status === 'authenticated' ? 'success' : 'neutral'}>{authBadge}</Badge>
            </div>
            <div className="app-shell-actions" aria-label="Global actions">
              <Button disabled size="sm" variant="tertiary">
                Search
              </Button>
              <Button disabled size="sm" variant="tertiary">
                Command
              </Button>
              <Button disabled size="sm" variant="primary">
                New
              </Button>
            </div>
          </div>
        </header>

        <main className="app-shell-main" id="main-content" tabIndex={-1}>
          {children}
        </main>
      </div>
      <nav className="app-shell-mobile-nav" aria-label="Mobile workspace areas">
        {mobileNavigation.map((item) => (
          <ShellNavLink compact currentPath={currentPath} item={item} key={item.id} />
        ))}
      </nav>
    </div>
  );
}

function ShellNavLink({
  compact = false,
  currentPath = window.location.pathname,
  item,
}: {
  compact?: boolean;
  currentPath?: string;
  item: ShellNavItem;
}) {
  const isActive = item.href === '/' ? currentPath === '/' : currentPath.startsWith(item.href);
  const content = (
    <>
      <span className="app-shell-nav-token" aria-hidden="true">
        {item.label.charAt(0)}
      </span>
      <span className="app-shell-nav-label">{item.label}</span>
      {item.disabled && !compact ? <Badge tone="neutral">Later</Badge> : null}
    </>
  );

  if (item.disabled) {
    return (
      <span aria-disabled="true" className="app-shell-nav-item app-shell-nav-item-disabled">
        {content}
      </span>
    );
  }

  return (
    <a aria-current={isActive ? 'page' : undefined} className="app-shell-nav-item" href={item.href}>
      {content}
    </a>
  );
}
