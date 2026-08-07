import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useEffect, useId, useMemo, useState, type FormEvent } from 'react';

import { toPresentableApiError } from '../../shared/api/apiErrors';
import {
  archiveAdminPermissionSet,
  archiveAdminRole,
  createAdminPermissionSet,
  createAdminRole,
  fetchAdminPermissionSets,
  fetchAdminPermissions,
  fetchAdminRoles,
  updateAdminPermissionSet,
  updateAdminRole,
  type AdminPermissionSetSummary,
  type AdminPermissionSummary,
  type AdminRoleSummary,
  type SaveAdminPermissionSetInput,
  type SaveAdminRoleInput,
} from '../../shared/admin/adminApi';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { TextField } from '../../shared/ui/Field';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

const ROLES_QUERY_KEY = ['admin', 'roles'];
const PERMISSION_SETS_QUERY_KEY = ['admin', 'permission-sets'];
const PERMISSIONS_QUERY_KEY = ['admin', 'permissions'];

type RoleForm = {
  description: string;
  key: string;
  name: string;
  permissionSetIds: string[];
};

type PermissionSetForm = {
  description: string;
  key: string;
  name: string;
  permissionKeys: string[];
};

const emptyRoleForm: RoleForm = {
  description: '',
  key: '',
  name: '',
  permissionSetIds: [],
};

const emptyPermissionSetForm: PermissionSetForm = {
  description: '',
  key: '',
  name: '',
  permissionKeys: [],
};

export function AdminRolesPage() {
  const auth = useAuth();
  const queryClient = useQueryClient();
  const [selectedRole, setSelectedRole] = useState<AdminRoleSummary | null>(null);
  const [selectedPermissionSet, setSelectedPermissionSet] = useState<AdminPermissionSetSummary | null>(null);
  const [roleForm, setRoleForm] = useState<RoleForm>(emptyRoleForm);
  const [permissionSetForm, setPermissionSetForm] = useState<PermissionSetForm>(emptyPermissionSetForm);
  const [formError, setFormError] = useState<string | null>(null);
  const [successMessage, setSuccessMessage] = useState<string | null>(null);
  const statusId = useId();

  const roles = useQuery({
    enabled: auth.status === 'authenticated',
    queryKey: ROLES_QUERY_KEY,
    queryFn: () => fetchAdminRoles(),
    retry: false,
  });
  const permissionSets = useQuery({
    enabled: auth.status === 'authenticated',
    queryKey: PERMISSION_SETS_QUERY_KEY,
    queryFn: () => fetchAdminPermissionSets(),
    retry: false,
  });
  const permissions = useQuery({
    enabled: auth.status === 'authenticated',
    queryKey: PERMISSIONS_QUERY_KEY,
    queryFn: () => fetchAdminPermissions(),
    retry: false,
  });

  useEffect(() => {
    if (selectedRole === null) {
      setRoleForm(emptyRoleForm);

      return;
    }

    setRoleForm({
      description: selectedRole.description ?? '',
      key: selectedRole.key,
      name: selectedRole.name,
      permissionSetIds: selectedRole.permission_sets.map((permissionSet) => permissionSet.id),
    });
  }, [selectedRole]);

  useEffect(() => {
    if (selectedPermissionSet === null) {
      setPermissionSetForm(emptyPermissionSetForm);

      return;
    }

    setPermissionSetForm({
      description: selectedPermissionSet.description ?? '',
      key: selectedPermissionSet.key,
      name: selectedPermissionSet.name,
      permissionKeys: selectedPermissionSet.permissions.map((permission) => permission.key),
    });
  }, [selectedPermissionSet]);

  const saveRole = useMutation({
    mutationFn: (input: SaveAdminRoleInput) => (
      selectedRole === null ? createAdminRole(input) : updateAdminRole(selectedRole.id, input)
    ),
    onSuccess: async (result) => {
      setSelectedRole(result.data);
      setFormError(null);
      setSuccessMessage(selectedRole === null ? 'Role created.' : 'Role updated.');
      await queryClient.invalidateQueries({ queryKey: ROLES_QUERY_KEY });
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const savePermissionSet = useMutation({
    mutationFn: (input: SaveAdminPermissionSetInput) => (
      selectedPermissionSet === null
        ? createAdminPermissionSet(input)
        : updateAdminPermissionSet(selectedPermissionSet.id, input)
    ),
    onSuccess: async (result) => {
      setSelectedPermissionSet(result.data);
      setFormError(null);
      setSuccessMessage(selectedPermissionSet === null ? 'Permission set created.' : 'Permission set updated.');
      await Promise.all([
        queryClient.invalidateQueries({ queryKey: PERMISSION_SETS_QUERY_KEY }),
        queryClient.invalidateQueries({ queryKey: ROLES_QUERY_KEY }),
      ]);
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const archiveRole = useMutation({
    mutationFn: archiveAdminRole,
    onSuccess: async () => {
      setSelectedRole(null);
      setSuccessMessage('Role archived.');
      await queryClient.invalidateQueries({ queryKey: ROLES_QUERY_KEY });
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const archivePermissionSet = useMutation({
    mutationFn: archiveAdminPermissionSet,
    onSuccess: async () => {
      setSelectedPermissionSet(null);
      setSuccessMessage('Permission set archived.');
      await Promise.all([
        queryClient.invalidateQueries({ queryKey: PERMISSION_SETS_QUERY_KEY }),
        queryClient.invalidateQueries({ queryKey: ROLES_QUERY_KEY }),
      ]);
    },
    onError: (error) => {
      setSuccessMessage(null);
      setFormError(toPresentableApiError(error).message);
    },
  });

  const isLoading = auth.isLoading || roles.isPending || permissionSets.isPending || permissions.isPending;
  const firstError = roles.error ?? permissionSets.error ?? permissions.error;
  const pageError = toPresentableApiError(firstError);
  const assignablePermissions = useMemo(
    () => permissions.data?.data.filter((permission) => permission.is_tenant_assignable) ?? [],
    [permissions.data?.data],
  );

  function submitRole(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const input = toRoleInput(roleForm);

    if (input.key === '' || input.name === '') {
      setFormError('Role name and key are required.');

      return;
    }

    saveRole.mutate(input);
  }

  function submitPermissionSet(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const input = toPermissionSetInput(permissionSetForm);

    if (input.key === '' || input.name === '') {
      setFormError('Permission set name and key are required.');

      return;
    }

    savePermissionSet.mutate(input);
  }

  return (
    <div className="admin-rbac-page">
      <section className="admin-rbac-header" aria-labelledby="admin-rbac-title">
        <div>
          <p className="eyebrow">Administration</p>
          <h2 id="admin-rbac-title">Roles</h2>
        </div>
        <Cluster>
          <Badge tone="info">F1.11</Badge>
          <a className="admin-back-link" href="/admin">
            Back to Admin
          </a>
        </Cluster>
      </section>

      {auth.status !== 'authenticated' && !auth.isLoading ? (
        <EmptyState title="Sessione richiesta" message="Accedi con un utente autorizzato per configurare i ruoli." />
      ) : firstError !== null ? (
        <ErrorState
          action={{
            label: 'Riprova',
            onClick: () => {
              void roles.refetch();
              void permissionSets.refetch();
              void permissions.refetch();
            },
          }}
          details={pageError.requestId === null ? undefined : `request_id: ${pageError.requestId}`}
          title={pageError.title}
          message={pageError.message}
        />
      ) : isLoading ? (
        <LoadingState label="Caricamento configurazione accessi" />
      ) : (
        <div className="admin-rbac-layout">
          <Surface className="admin-rbac-list">
            <Stack>
              <div className="admin-rbac-panel-heading">
                <div>
                  <p className="eyebrow">Roles</p>
                  <h3>Tenant role profiles</h3>
                </div>
                <Badge tone="neutral">{roles.data?.meta.pagination.total ?? 0} total</Badge>
              </div>
              {roles.data?.data.length === 0 ? (
                <EmptyState title="No roles" message="Create a role profile to group permission sets." />
              ) : (
                <AccessList
                  items={roles.data?.data ?? []}
                  selectedId={selectedRole?.id ?? null}
                  onSelect={setSelectedRole}
                  secondary={(role) => summarize(role.permission_sets.map((permissionSet) => permissionSet.name))}
                />
              )}
            </Stack>
          </Surface>

          <Surface className="admin-rbac-list">
            <Stack>
              <div className="admin-rbac-panel-heading">
                <div>
                  <p className="eyebrow">Permission sets</p>
                  <h3>Reusable access bundles</h3>
                </div>
                <Badge tone="neutral">{permissionSets.data?.meta.pagination.total ?? 0} total</Badge>
              </div>
              {permissionSets.data?.data.length === 0 ? (
                <EmptyState title="No permission sets" message="Create a permission set from assignable permissions." />
              ) : (
                <AccessList
                  items={permissionSets.data?.data ?? []}
                  selectedId={selectedPermissionSet?.id ?? null}
                  onSelect={setSelectedPermissionSet}
                  secondary={(permissionSet) => summarize(permissionSet.permissions.map((permission) => permission.name))}
                />
              )}
            </Stack>
          </Surface>

          <Surface className="admin-rbac-editor">
            <form aria-describedby={statusId} onSubmit={submitRole}>
              <Stack>
                <EditorHeading
                  eyebrow={selectedRole === null ? 'Create role' : 'Edit role'}
                  title={selectedRole?.name ?? 'New role'}
                  isProtected={selectedRole?.is_system_managed ?? false}
                  onArchive={selectedRole === null || selectedRole.is_system_managed ? undefined : () => {
                    archiveRole.mutate(selectedRole.id);
                  }}
                />
                <TextField
                  disabled={selectedRole?.is_system_managed ?? false}
                  label="Role name"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setRoleForm((current) => ({ ...current, name: value }));
                  }}
                  value={roleForm.name}
                />
                <TextField
                  disabled={selectedRole?.is_system_managed ?? false}
                  helperText="Lowercase letters, numbers and hyphens."
                  label="Role key"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setRoleForm((current) => ({ ...current, key: value }));
                  }}
                  value={roleForm.key}
                />
                <TextField
                  disabled={selectedRole?.is_system_managed ?? false}
                  label="Description"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setRoleForm((current) => ({ ...current, description: value }));
                  }}
                  value={roleForm.description}
                />
                <CheckboxGroup
                  disabled={selectedRole?.is_system_managed ?? false}
                  items={permissionSets.data?.data.filter((permissionSet) => permissionSet.status === 'active') ?? []}
                  selected={roleForm.permissionSetIds}
                  title="Permission sets"
                  onToggle={(id) => {
                    setRoleForm((current) => ({ ...current, permissionSetIds: toggled(current.permissionSetIds, id) }));
                  }}
                />
                <Cluster>
                  <Button disabled={saveRole.isPending || (selectedRole?.is_system_managed ?? false)} type="submit" variant="primary">
                    {selectedRole === null ? 'Create role' : 'Save role'}
                  </Button>
                  <Button
                    onClick={() => {
                      setSelectedRole(null);
                      setFormError(null);
                    }}
                    type="button"
                  >
                    New role
                  </Button>
                </Cluster>
              </Stack>
            </form>
          </Surface>

          <Surface className="admin-rbac-editor">
            <form aria-describedby={statusId} onSubmit={submitPermissionSet}>
              <Stack>
                <EditorHeading
                  eyebrow={selectedPermissionSet === null ? 'Create set' : 'Edit set'}
                  title={selectedPermissionSet?.name ?? 'New permission set'}
                  isProtected={selectedPermissionSet?.is_system_managed ?? false}
                  onArchive={
                    selectedPermissionSet === null || selectedPermissionSet.is_system_managed ? undefined : () => {
                      archivePermissionSet.mutate(selectedPermissionSet.id);
                    }
                  }
                />
                <TextField
                  disabled={selectedPermissionSet?.is_system_managed ?? false}
                  label="Set name"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setPermissionSetForm((current) => ({ ...current, name: value }));
                  }}
                  value={permissionSetForm.name}
                />
                <TextField
                  disabled={selectedPermissionSet?.is_system_managed ?? false}
                  helperText="Lowercase letters, numbers and hyphens."
                  label="Set key"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setPermissionSetForm((current) => ({ ...current, key: value }));
                  }}
                  value={permissionSetForm.key}
                />
                <TextField
                  disabled={selectedPermissionSet?.is_system_managed ?? false}
                  label="Description"
                  onChange={(event) => {
                    const value = event.currentTarget.value;
                    setPermissionSetForm((current) => ({ ...current, description: value }));
                  }}
                  value={permissionSetForm.description}
                />
                <PermissionCheckboxGroup
                  disabled={selectedPermissionSet?.is_system_managed ?? false}
                  permissions={assignablePermissions}
                  selected={permissionSetForm.permissionKeys}
                  onToggle={(key) => {
                    setPermissionSetForm((current) => ({ ...current, permissionKeys: toggled(current.permissionKeys, key) }));
                  }}
                />
                <Cluster>
                  <Button
                    disabled={savePermissionSet.isPending || (selectedPermissionSet?.is_system_managed ?? false)}
                    type="submit"
                    variant="primary"
                  >
                    {selectedPermissionSet === null ? 'Create set' : 'Save set'}
                  </Button>
                  <Button
                    onClick={() => {
                      setSelectedPermissionSet(null);
                      setFormError(null);
                    }}
                    type="button"
                  >
                    New set
                  </Button>
                </Cluster>
              </Stack>
            </form>
          </Surface>

          <div className="admin-rbac-status" id={statusId} role="status" aria-live="polite">
            {formError === null ? null : <ErrorState title="Configuration not saved" message={formError} />}
            {successMessage === null ? null : <Alert title={successMessage} message="Access configuration updated." />}
          </div>
        </div>
      )}
    </div>
  );
}

function AccessList<TItem extends { id: string; is_system_managed: boolean; key: string; name: string; status: string }>({
  items,
  onSelect,
  secondary,
  selectedId,
}: {
  items: TItem[];
  onSelect: (item: TItem) => void;
  secondary: (item: TItem) => string;
  selectedId: string | null;
}) {
  return (
    <div className="admin-rbac-listbox" role="list">
      {items.map((item) => (
        <button
          className={item.id === selectedId ? 'admin-rbac-listitem is-selected' : 'admin-rbac-listitem'}
          key={item.id}
          onClick={() => {
            onSelect(item);
          }}
          type="button"
        >
          <span>
            <strong>{item.name}</strong>
            <span>{secondary(item)}</span>
          </span>
          <Cluster>
            {item.is_system_managed ? <Badge tone="info">system</Badge> : null}
            <Badge tone={item.status === 'active' ? 'success' : 'warning'}>{item.status}</Badge>
          </Cluster>
        </button>
      ))}
    </div>
  );
}

function EditorHeading({
  eyebrow,
  isProtected,
  onArchive,
  title,
}: {
  eyebrow: string;
  isProtected: boolean;
  onArchive?: () => void;
  title: string;
}) {
  return (
    <div className="admin-rbac-editor-heading">
      <div>
        <p className="eyebrow">{eyebrow}</p>
        <h3>{title}</h3>
      </div>
      <Cluster>
        {isProtected ? <Badge tone="info">protected</Badge> : null}
        {onArchive === undefined ? null : (
          <Button onClick={onArchive} size="sm" type="button" variant="danger">
            Archive
          </Button>
        )}
      </Cluster>
    </div>
  );
}

function CheckboxGroup({
  disabled,
  items,
  onToggle,
  selected,
  title,
}: {
  disabled: boolean;
  items: Pick<AdminPermissionSetSummary, 'id' | 'name'>[];
  onToggle: (id: string) => void;
  selected: string[];
  title: string;
}) {
  return (
    <fieldset className="admin-rbac-checks" disabled={disabled}>
      <legend>{title}</legend>
      {items.map((item) => (
        <label key={item.id}>
          <input
            checked={selected.includes(item.id)}
            onChange={() => {
              onToggle(item.id);
            }}
            type="checkbox"
          />
          <span>{item.name}</span>
        </label>
      ))}
    </fieldset>
  );
}

function PermissionCheckboxGroup({
  disabled,
  onToggle,
  permissions,
  selected,
}: {
  disabled: boolean;
  onToggle: (key: string) => void;
  permissions: AdminPermissionSummary[];
  selected: string[];
}) {
  return (
    <fieldset className="admin-rbac-checks" disabled={disabled}>
      <legend>Assignable permissions</legend>
      {permissions.map((permission) => (
        <label key={permission.key}>
          <input
            checked={selected.includes(permission.key)}
            onChange={() => {
              onToggle(permission.key);
            }}
            type="checkbox"
          />
          <span>
            {permission.name}
            <small>{permission.category}</small>
          </span>
        </label>
      ))}
    </fieldset>
  );
}

function toRoleInput(form: RoleForm): SaveAdminRoleInput {
  return {
    description: form.description.trim() === '' ? null : form.description.trim(),
    key: form.key.trim(),
    name: form.name.trim(),
    permission_set_ids: form.permissionSetIds,
  };
}

function toPermissionSetInput(form: PermissionSetForm): SaveAdminPermissionSetInput {
  return {
    description: form.description.trim() === '' ? null : form.description.trim(),
    key: form.key.trim(),
    name: form.name.trim(),
    permission_keys: form.permissionKeys,
  };
}

function toggled(values: string[], value: string): string[] {
  return values.includes(value)
    ? values.filter((current) => current !== value)
    : [...values, value];
}

function summarize(values: string[]): string {
  if (values.length === 0) {
    return 'No assignments';
  }

  if (values.length <= 2) {
    return values.join(', ');
  }

  return `${values.slice(0, 2).join(', ')} +${values.length - 2}`;
}
