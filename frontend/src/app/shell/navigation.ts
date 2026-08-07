export type ShellNavItem = {
  id: string;
  label: string;
  href: string;
  disabled?: boolean;
};

export const primaryNavigation: ShellNavItem[] = [
  { id: 'foundation', label: 'Foundation', href: '/' },
  { id: 'today', label: 'Today', href: '/today', disabled: true },
  { id: 'work', label: 'Work', href: '/work', disabled: true },
  { id: 'customers', label: 'Customers', href: '/customers', disabled: true },
  { id: 'sales', label: 'Sales', href: '/sales', disabled: true },
  { id: 'campaigns', label: 'Campaigns', href: '/campaigns', disabled: true },
  { id: 'calendar', label: 'Calendar', href: '/calendar', disabled: true },
  { id: 'map', label: 'Map', href: '/map', disabled: true },
  { id: 'analytics', label: 'Analytics', href: '/analytics', disabled: true },
  { id: 'admin', label: 'Admin', href: '/admin' },
];

export const mobileNavigation = [
  primaryNavigation[0],
  primaryNavigation[9],
  primaryNavigation[1],
  primaryNavigation[2],
  primaryNavigation[3],
];
