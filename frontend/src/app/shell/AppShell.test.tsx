import { render, screen, within } from '@testing-library/react';
import { describe, expect, it } from 'vitest';

import { AppShell } from './AppShell';

describe('AppShell', () => {
  it('renders semantic shell landmarks and active foundation navigation', () => {
    render(
      <AppShell>
        <p>Shell content</p>
      </AppShell>,
    );

    const desktopNav = screen.getByRole('navigation', { name: 'Workspace areas' });

    expect(desktopNav).toBeInTheDocument();
    expect(screen.getByRole('main')).toHaveTextContent('Shell content');
    expect(within(desktopNav).getByRole('link', { name: /Foundation/i })).toHaveAttribute('aria-current', 'page');
    expect(within(desktopNav).getByRole('link', { name: /Admin/i })).toHaveAttribute('href', '/admin');
  });

  it('keeps future navigation and global actions disabled', () => {
    render(
      <AppShell>
        <p>Shell content</p>
      </AppShell>,
    );

    const desktopNav = screen.getByRole('navigation', { name: 'Workspace areas' });

    expect(within(desktopNav).getByText('Customers').closest('[aria-disabled="true"]')).toBeInTheDocument();
    expect(screen.getByRole('button', { name: 'Search' })).toBeDisabled();
    expect(screen.getByRole('button', { name: 'Command' })).toBeDisabled();
    expect(screen.getByRole('button', { name: 'New' })).toBeDisabled();
  });
});
