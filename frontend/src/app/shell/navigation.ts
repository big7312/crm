export type ShellNavItem = {
  id: string;
  label: string;
  href: string;
  active?: boolean;
  disabled?: boolean;
};

export const primaryNavigation: ShellNavItem[] = [
  { id: 'foundation', label: 'Foundation', href: '/', active: true },
  { id: 'today', label: 'Today', href: '/today', disabled: true },
  { id: 'work', label: 'Work', href: '/work', disabled: true },
  { id: 'customers', label: 'Customers', href: '/customers', disabled: true },
  { id: 'sales', label: 'Sales', href: '/sales', disabled: true },
  { id: 'campaigns', label: 'Campaigns', href: '/campaigns', disabled: true },
  { id: 'calendar', label: 'Calendar', href: '/calendar', disabled: true },
  { id: 'map', label: 'Map', href: '/map', disabled: true },
  { id: 'analytics', label: 'Analytics', href: '/analytics', disabled: true },
  { id: 'admin', label: 'Admin', href: '/admin', disabled: true },
];

export const mobileNavigation = primaryNavigation.slice(0, 5);
