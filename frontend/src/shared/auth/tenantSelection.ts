const TENANT_STORAGE_KEY = 'crm.selectedTenantId';

export function getSelectedTenantId(): string | null {
  if (!hasLocalStorage()) {
    return null;
  }

  return window.localStorage.getItem(TENANT_STORAGE_KEY);
}

export function setSelectedTenantId(tenantId: string | null): void {
  if (!hasLocalStorage()) {
    return;
  }

  if (tenantId === null) {
    window.localStorage.removeItem(TENANT_STORAGE_KEY);

    return;
  }

  window.localStorage.setItem(TENANT_STORAGE_KEY, tenantId);
}

function hasLocalStorage(): boolean {
  return typeof window !== 'undefined' && 'localStorage' in window;
}
