import { apiClient } from '../api/apiClient';

export type AdminTenantSummary = {
  id: string;
  name: string;
  slug: string;
  status: string;
  created_at: string | null;
  updated_at: string | null;
};

export type AdminTenantResponse = {
  data: AdminTenantSummary;
};

export type PaginationMeta = {
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
};

export type PaginatedResponse<TData> = {
  data: TData[];
  meta: {
    pagination: PaginationMeta;
  };
};

export type AdminUserRoleSummary = {
  id: string;
  key: string;
  name: string;
  status: string;
  is_system_managed: boolean;
};

export type AdminUserTeamSummary = {
  id: string;
  key: string;
  name: string;
  status: string;
  membership_status: string;
};

export type AdminUserSummary = {
  id: string;
  name: string;
  email: string;
  roles: AdminUserRoleSummary[];
  teams: AdminUserTeamSummary[];
  membership: {
    status: string;
    invited_at: string | null;
    activated_at: string | null;
    suspended_at: string | null;
    removed_at: string | null;
    last_accessed_at: string | null;
    created_at: string | null;
    updated_at: string | null;
  };
};

export type AdminInvitationSummary = {
  id: string;
  email: string;
  status: string;
  invited_by_user_id: string | null;
  accepted_by_user_id: string | null;
  expires_at: string | null;
  accepted_at: string | null;
  cancelled_at: string | null;
  created_at: string | null;
  updated_at: string | null;
};

export type AdminTeamSummary = {
  id: string;
  key: string;
  name: string;
  description: string | null;
  status: string;
  parent_team_id: string | null;
  created_at: string | null;
  updated_at: string | null;
};

export type AdminTeamResponse = {
  data: AdminTeamSummary;
};

export type CreateAdminTeamInput = {
  key: string;
  name: string;
  description?: string | null;
  parent_team_id?: string | null;
};

export type AdminPermissionSummary = {
  id: string;
  key: string;
  name: string;
  description: string | null;
  category: string;
  is_platform_protected: boolean;
  is_tenant_assignable: boolean;
  created_at: string | null;
  updated_at: string | null;
};

export type AdminPermissionSetSummary = {
  id: string;
  key: string;
  name: string;
  description: string | null;
  status: string;
  is_system_managed: boolean;
  permissions: Omit<AdminPermissionSummary, 'created_at' | 'description' | 'id' | 'updated_at'>[];
  created_at: string | null;
  updated_at: string | null;
};

export type AdminRoleSummary = {
  id: string;
  key: string;
  name: string;
  description: string | null;
  status: string;
  is_system_managed: boolean;
  permission_sets: Pick<AdminPermissionSetSummary, 'id' | 'is_system_managed' | 'key' | 'name' | 'status'>[];
  created_at: string | null;
  updated_at: string | null;
};

export type AdminPermissionSetResponse = {
  data: AdminPermissionSetSummary;
};

export type AdminRoleResponse = {
  data: AdminRoleSummary;
};

export type SaveAdminPermissionSetInput = {
  key: string;
  name: string;
  description?: string | null;
  permission_keys?: string[];
};

export type SaveAdminRoleInput = {
  key: string;
  name: string;
  description?: string | null;
  permission_set_ids?: string[];
};

export type CreateAdminInvitationInput = {
  email: string;
  expires_in_days?: number;
  role_ids?: string[];
};

export type CreateAdminInvitationResponse = {
  data: AdminInvitationSummary;
  meta: {
    accept_token: string | null;
  };
};

export async function fetchAdminTenant(): Promise<AdminTenantResponse> {
  return apiClient.get<AdminTenantResponse>('/admin/tenant');
}

export async function fetchAdminUsers(perPage = 25): Promise<PaginatedResponse<AdminUserSummary>> {
  return apiClient.get<PaginatedResponse<AdminUserSummary>>(`/admin/users?per_page=${perPage}`);
}

export async function fetchAdminTeams(perPage = 25): Promise<PaginatedResponse<AdminTeamSummary>> {
  return apiClient.get<PaginatedResponse<AdminTeamSummary>>(`/admin/teams?per_page=${perPage}`);
}

export async function createAdminTeam(input: CreateAdminTeamInput): Promise<AdminTeamResponse> {
  return apiClient.post<AdminTeamResponse, CreateAdminTeamInput>('/admin/teams', input);
}

export async function updateAdminTeam(id: string, input: CreateAdminTeamInput): Promise<AdminTeamResponse> {
  return apiClient.patch<AdminTeamResponse, CreateAdminTeamInput>(`/admin/teams/${id}`, input);
}

export async function archiveAdminTeam(id: string): Promise<AdminTeamResponse & { data: { archived: boolean } }> {
  return apiClient.delete<AdminTeamResponse & { data: { archived: boolean } }>(`/admin/teams/${id}`);
}

export async function fetchAdminPermissions(perPage = 100): Promise<PaginatedResponse<AdminPermissionSummary>> {
  return apiClient.get<PaginatedResponse<AdminPermissionSummary>>(`/admin/permissions?per_page=${perPage}`);
}

export async function fetchAdminPermissionSets(
  perPage = 100,
): Promise<PaginatedResponse<AdminPermissionSetSummary>> {
  return apiClient.get<PaginatedResponse<AdminPermissionSetSummary>>(`/admin/permission-sets?per_page=${perPage}`);
}

export async function createAdminPermissionSet(
  input: SaveAdminPermissionSetInput,
): Promise<AdminPermissionSetResponse> {
  return apiClient.post<AdminPermissionSetResponse, SaveAdminPermissionSetInput>('/admin/permission-sets', input);
}

export async function updateAdminPermissionSet(
  id: string,
  input: SaveAdminPermissionSetInput,
): Promise<AdminPermissionSetResponse> {
  return apiClient.patch<AdminPermissionSetResponse, SaveAdminPermissionSetInput>(`/admin/permission-sets/${id}`, input);
}

export async function archiveAdminPermissionSet(
  id: string,
): Promise<AdminPermissionSetResponse & { data: { archived: boolean } }> {
  return apiClient.delete<AdminPermissionSetResponse & { data: { archived: boolean } }>(`/admin/permission-sets/${id}`);
}

export async function fetchAdminRoles(perPage = 100): Promise<PaginatedResponse<AdminRoleSummary>> {
  return apiClient.get<PaginatedResponse<AdminRoleSummary>>(`/admin/roles?per_page=${perPage}`);
}

export async function createAdminRole(input: SaveAdminRoleInput): Promise<AdminRoleResponse> {
  return apiClient.post<AdminRoleResponse, SaveAdminRoleInput>('/admin/roles', input);
}

export async function updateAdminRole(id: string, input: SaveAdminRoleInput): Promise<AdminRoleResponse> {
  return apiClient.patch<AdminRoleResponse, SaveAdminRoleInput>(`/admin/roles/${id}`, input);
}

export async function archiveAdminRole(id: string): Promise<AdminRoleResponse & { data: { archived: boolean } }> {
  return apiClient.delete<AdminRoleResponse & { data: { archived: boolean } }>(`/admin/roles/${id}`);
}

export async function createAdminInvitation(
  input: CreateAdminInvitationInput,
): Promise<CreateAdminInvitationResponse> {
  return apiClient.post<CreateAdminInvitationResponse, CreateAdminInvitationInput>('/admin/invitations', input);
}
