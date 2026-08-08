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

export type AdminConfigurationSummary = {
  modules: number;
  custom_fields: number;
  draft_versions: number;
  layouts: number;
  list_views: number;
  published_versions: number;
  publish_runs: number;
};

export type AdminConfigurationModule = {
  id: string;
  key: string;
  singular_label: string;
  plural_label: string;
  status: string;
  is_core: boolean;
  is_system_defined: boolean;
  is_operational: boolean;
  supports_custom_fields: boolean;
  supports_layouts: boolean;
  supports_list_views: boolean;
};

export type AdminConfigurationField = {
  id: string;
  module_key: string;
  configuration_definition_id: string | null;
  configuration_key: string | null;
  api_name: string;
  label: string;
  field_type: string;
  status: string;
  is_system_defined: boolean;
  is_required: boolean;
  searchable: boolean;
  filterable: boolean;
  sortable: boolean;
  sensitivity_classification: string;
};

export type AdminConfigurationFieldType = {
  type: string;
  label: string;
  supports_options: boolean;
  supports_default_value: boolean;
  searchable_by_default: boolean;
  filterable_by_default: boolean;
  sortable_by_default: boolean;
};

export type AdminConfigurationLayout = {
  id: string;
  module_key: string;
  configuration_definition_id: string;
  key: string;
  label: string;
  status: string;
  is_system_defined: boolean;
  is_default: boolean;
  sections: Array<{
    key: string;
    label: string;
    display_order: number;
    column_count: number;
    fields: Array<{
      field_api_name: string | null;
      display_order: number;
      is_readonly: boolean;
      is_hidden: boolean;
    }>;
  }>;
};

export type AdminConfigurationListView = {
  id: string;
  module_key: string;
  configuration_definition_id: string;
  key: string;
  label: string;
  status: string;
  visibility_scope: string;
  is_system_defined: boolean;
  is_default: boolean;
  filter_expression: Record<string, unknown> | null;
  sorts: Array<Record<string, unknown>> | null;
  columns: Array<{
    field_api_name: string | null;
    display_order: number;
    is_sortable: boolean;
    width: string | null;
  }>;
};

export type AdminConfigurationVersion = {
  id: string;
  definition_id: string;
  definition_key: string;
  config_type: string;
  version: number;
  revision: number;
  status: string;
  payload: Record<string, unknown>;
  validation_result: ConfigurationValidationResult | null;
  change_summary: string | null;
  published_at: string | null;
};

export type ConfigurationValidationResult = {
  valid: boolean;
  blockers: ConfigurationIssue[];
  warnings: ConfigurationIssue[];
  informational: ConfigurationIssue[];
};

export type ConfigurationImpactResult = {
  blocked: boolean;
  blockers: ConfigurationIssue[];
  warnings: ConfigurationIssue[];
  informational_impacts: ConfigurationIssue[];
};

export type ConfigurationIssue = {
  code?: string;
  message?: string;
  [key: string]: unknown;
};

export type CreateCustomFieldDraftInput = {
  module_id: string;
  api_name: string;
  label: string;
  description?: string | null;
  field_type: string;
  is_required?: boolean;
  searchable?: boolean;
  filterable?: boolean;
  sortable?: boolean;
  unique_value?: boolean;
  sensitivity_classification?: string;
  default_value?: Record<string, unknown> | null;
  options?: Array<{
    value: string;
    label: string;
    color?: string | null;
  }>;
  change_summary?: string | null;
};

export type CreateCustomFieldDraftResponse = {
  data: {
    field: AdminConfigurationField;
    draft: AdminConfigurationVersion;
  };
};

export type ConfigurationValidationResponse = {
  data: {
    version: AdminConfigurationVersion;
    validation_result: ConfigurationValidationResult;
  };
};

export type ConfigurationImpactResponse = {
  data: {
    version_id: string;
    impact: ConfigurationImpactResult;
  };
};

export type AdminConfigurationPublishRun = {
  id: string;
  definition_id: string | null;
  definition_key: string | null;
  version_id: string | null;
  status: string;
  result: Record<string, unknown> | null;
  blockers: Array<Record<string, unknown>>;
  warnings: Array<Record<string, unknown>>;
  informational_impacts: Array<Record<string, unknown>>;
  started_at: string | null;
  completed_at: string | null;
};

export type AdminConfigurationResponse<TData> = {
  data: TData;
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

export async function fetchAdminConfigurationSummary(): Promise<
  AdminConfigurationResponse<AdminConfigurationSummary>
> {
  return apiClient.get<AdminConfigurationResponse<AdminConfigurationSummary>>('/admin/configuration/summary');
}

export async function fetchAdminConfigurationModules(): Promise<
  AdminConfigurationResponse<AdminConfigurationModule[]>
> {
  return apiClient.get<AdminConfigurationResponse<AdminConfigurationModule[]>>('/admin/configuration/modules');
}

export async function fetchAdminConfigurationFields(
  moduleKey?: string,
): Promise<AdminConfigurationResponse<AdminConfigurationField[]>> {
  const query = moduleKey === undefined ? '' : `?module=${encodeURIComponent(moduleKey)}`;

  return apiClient.get<AdminConfigurationResponse<AdminConfigurationField[]>>(
    `/admin/configuration/fields${query}`,
  );
}

export async function fetchAdminConfigurationFieldTypes(): Promise<
  AdminConfigurationResponse<AdminConfigurationFieldType[]>
> {
  return apiClient.get<AdminConfigurationResponse<AdminConfigurationFieldType[]>>(
    '/admin/configuration/field-types',
  );
}

export async function fetchAdminConfigurationLayouts(
  moduleKey?: string,
): Promise<AdminConfigurationResponse<AdminConfigurationLayout[]>> {
  const query = moduleKey === undefined ? '' : `?module=${encodeURIComponent(moduleKey)}`;

  return apiClient.get<AdminConfigurationResponse<AdminConfigurationLayout[]>>(
    `/admin/configuration/layouts${query}`,
  );
}

export async function fetchAdminConfigurationListViews(
  moduleKey?: string,
): Promise<AdminConfigurationResponse<AdminConfigurationListView[]>> {
  const query = moduleKey === undefined ? '' : `?module=${encodeURIComponent(moduleKey)}`;

  return apiClient.get<AdminConfigurationResponse<AdminConfigurationListView[]>>(
    `/admin/configuration/list-views${query}`,
  );
}

export async function createCustomFieldDraft(
  input: CreateCustomFieldDraftInput,
): Promise<CreateCustomFieldDraftResponse> {
  return apiClient.post<CreateCustomFieldDraftResponse, CreateCustomFieldDraftInput>(
    '/admin/configuration/fields/drafts',
    input,
  );
}

export async function validateConfigurationDraft(versionId: string): Promise<ConfigurationValidationResponse> {
  return apiClient.post<ConfigurationValidationResponse>(`/admin/configuration/drafts/${versionId}/validate`);
}

export async function analyzeConfigurationDraftImpact(versionId: string): Promise<ConfigurationImpactResponse> {
  return apiClient.post<ConfigurationImpactResponse>(`/admin/configuration/drafts/${versionId}/impact`);
}

export async function publishConfigurationDraft(
  versionId: string,
  expectedRevision: number,
): Promise<AdminConfigurationResponse<AdminConfigurationPublishRun>> {
  return apiClient.post<AdminConfigurationResponse<AdminConfigurationPublishRun>, { expected_revision: number }>(
    `/admin/configuration/drafts/${versionId}/publish`,
    { expected_revision: expectedRevision },
  );
}

export async function fetchAdminConfigurationPublishRuns(): Promise<
  AdminConfigurationResponse<AdminConfigurationPublishRun[]>
> {
  return apiClient.get<AdminConfigurationResponse<AdminConfigurationPublishRun[]>>(
    '/admin/configuration/publish-runs',
  );
}
