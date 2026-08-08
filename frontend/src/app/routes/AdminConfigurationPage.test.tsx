import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { render, screen, within } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { AuthContext, type AuthContextValue } from '../../shared/auth/authContext';
import { AdminConfigurationPage } from './AdminConfigurationPage';

const authenticatedAuth: AuthContextValue = {
  isLoading: false,
  login: async () => undefined,
  logout: async () => undefined,
  selectTenant: () => undefined,
  selectedTenantId: 'tenant-1',
  status: 'authenticated',
  user: {
    id: 'user-1',
    name: 'Admin User',
    email: 'admin@example.test',
  },
};

afterEach(() => {
  vi.unstubAllGlobals();
});

describe('AdminConfigurationPage', () => {
  it('renders configuration workspace data from admin APIs', async () => {
    stubConfigurationFetches();

    renderWithProviders(<AdminConfigurationPage />);

    expect(screen.getByRole('heading', { name: 'Configuration workspace' })).toBeInTheDocument();
    expect(await screen.findByText('Priority Score')).toBeInTheDocument();
    expect(screen.getByText('lead.rule')).toBeInTheDocument();

    const status = screen.getByRole('region', { name: 'Configuration status' });
    expect(within(status).getByText('Modules')).toBeInTheDocument();
    expect(within(status).getByText('3')).toBeInTheDocument();

    expect(screen.getByRole('table', { name: 'Configurable module targets' })).toBeInTheDocument();
    expect(screen.getByRole('table', { name: 'Custom field metadata' })).toBeInTheDocument();
    expect(screen.getByText('Main Lead Layout')).toBeInTheDocument();
    expect(screen.getByText('High Priority Leads')).toBeInTheDocument();
    expect(screen.getByRole('button', { name: 'New field' })).toBeEnabled();
    expect(screen.getByRole('button', { name: 'Publish' })).toBeDisabled();
    expect(screen.getByRole('button', { name: 'Create draft field' })).toBeInTheDocument();
  });

  it('shows empty states while preserving the lifecycle shell', async () => {
    stubConfigurationFetches({
      fields: [],
      publishRuns: [],
      summary: {
        modules: 3,
        custom_fields: 0,
        draft_versions: 0,
        layouts: 0,
        list_views: 0,
        published_versions: 0,
        publish_runs: 0,
      },
    });

    renderWithProviders(<AdminConfigurationPage />);

    expect(await screen.findByText('No custom fields')).toBeInTheDocument();
    expect(screen.getByText('No publish runs')).toBeInTheDocument();
    const lifecycle = screen.getByLabelText('Configuration lifecycle');
    expect(within(lifecycle).getByText('Draft')).toBeInTheDocument();
    expect(within(lifecycle).getByText('Impact')).toBeInTheDocument();
  });

  it('creates a guided custom field draft and enables validation flow', async () => {
    const fetchMock = stubConfigurationFetches();
    const user = userEvent.setup();

    renderWithProviders(<AdminConfigurationPage />);

    await screen.findByRole('button', { name: 'Create draft field' });

    await user.selectOptions(screen.getByLabelText('Module target'), 'module-lead');
    await user.clear(screen.getByLabelText('API name'));
    await user.type(screen.getByLabelText('API name'), 'priority_level');
    await user.type(screen.getByLabelText('Label'), 'Priority Level');
    await user.selectOptions(screen.getByLabelText('Field type'), 'picklist');
    await user.type(screen.getByLabelText('Options'), 'high=High\nlow=Low');
    await user.click(screen.getByRole('button', { name: 'Create draft field' }));

    expect(await screen.findByText('Custom field draft created.')).toBeInTheDocument();
    expect(fetchMock).toHaveBeenCalledWith(expect.stringContaining('/admin/configuration/fields/drafts'), expect.objectContaining({
      method: 'POST',
    }));
    expect(screen.getByRole('button', { name: 'Validate' })).toBeEnabled();

    await user.click(screen.getByRole('button', { name: 'Validate' }));
    expect(await screen.findByText('Validation passed.')).toBeInTheDocument();

    await user.click(screen.getByRole('button', { name: 'Impact' }));
    expect(await screen.findByText('Impact analysis completed.')).toBeInTheDocument();
  });

  it('shows a recoverable forbidden state for denied configuration access', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValue({
        ok: false,
        json: () =>
          Promise.resolve({
            error: {
              code: 'AUTHORIZATION_DENIED',
              message: 'This action is not authorized.',
              details: {},
            },
            meta: {
              request_id: 'configuration-forbidden',
            },
          }),
        headers: new Headers({ 'X-Request-ID': 'configuration-forbidden' }),
      }),
    );

    renderWithProviders(<AdminConfigurationPage />);

    expect(await screen.findByRole('alert')).toHaveTextContent('Accesso non consentito');
    expect(screen.getByText('request_id: configuration-forbidden')).toBeInTheDocument();
    expect(screen.getByRole('button', { name: 'Riprova' })).toBeInTheDocument();
  });
});

function stubConfigurationFetches(overrides: Partial<ConfigurationFixtures> = {}) {
  const fixtures: ConfigurationFixtures = {
    summary: {
      modules: 3,
      custom_fields: 1,
      draft_versions: 1,
      layouts: 1,
      list_views: 1,
      published_versions: 1,
      publish_runs: 1,
    },
    modules: [
      {
        id: 'module-lead',
        key: 'lead',
        singular_label: 'Lead',
        plural_label: 'Leads',
        status: 'active',
        is_core: true,
        is_system_defined: true,
        is_operational: false,
        supports_custom_fields: true,
        supports_layouts: true,
        supports_list_views: true,
      },
    ],
    layouts: [
      {
        id: 'layout-main',
        module_key: 'lead',
        configuration_definition_id: 'definition-layout',
        key: 'main_lead_layout',
        label: 'Main Lead Layout',
        status: 'draft',
        is_system_defined: false,
        is_default: true,
        sections: [
          {
            key: 'qualification',
            label: 'Qualification',
            display_order: 10,
            column_count: 2,
            fields: [
              {
                field_api_name: 'priority_score',
                display_order: 10,
                is_readonly: false,
                is_hidden: false,
              },
            ],
          },
        ],
      },
    ],
    listViews: [
      {
        id: 'view-high-priority',
        module_key: 'lead',
        configuration_definition_id: 'definition-list-view',
        key: 'high_priority',
        label: 'High Priority Leads',
        status: 'draft',
        visibility_scope: 'tenant',
        is_system_defined: false,
        is_default: false,
        filter_expression: null,
        sorts: null,
        columns: [
          {
            field_api_name: 'priority_score',
            display_order: 10,
            is_sortable: true,
            width: null,
          },
        ],
      },
    ],
    fields: [
      {
        id: 'field-priority',
        module_key: 'lead',
        configuration_definition_id: 'definition-field',
        configuration_key: 'lead.priority_score',
        api_name: 'priority_score',
        label: 'Priority Score',
        field_type: 'integer',
        status: 'draft',
        is_system_defined: false,
        is_required: false,
        searchable: false,
        filterable: true,
        sortable: true,
        sensitivity_classification: 'standard',
      },
    ],
    fieldTypes: [
      {
        type: 'text',
        label: 'Text',
        supports_options: false,
        supports_default_value: true,
        searchable_by_default: true,
        filterable_by_default: true,
        sortable_by_default: true,
      },
      {
        type: 'picklist',
        label: 'Picklist',
        supports_options: true,
        supports_default_value: true,
        searchable_by_default: false,
        filterable_by_default: true,
        sortable_by_default: true,
      },
    ],
    publishRuns: [
      {
        id: 'run-1',
        definition_id: 'definition-rule',
        definition_key: 'lead.rule',
        version_id: 'version-1',
        status: 'succeeded',
        result: { published: true },
        blockers: [],
        warnings: [],
        informational_impacts: [],
        started_at: '2026-08-07T08:00:00.000Z',
        completed_at: '2026-08-07T08:01:00.000Z',
      },
    ],
    ...overrides,
  };

  const fetchMock = vi.fn((input: RequestInfo | URL, init?: RequestInit) => {
    const url = input.toString();
    let data: unknown;

    if (init?.method === 'POST' && url.includes('/admin/configuration/fields/drafts')) {
      data = {
        field: {
          id: 'field-created',
          module_key: 'lead',
          configuration_definition_id: 'definition-created',
          configuration_key: 'lead.priority_level',
          api_name: 'priority_level',
          label: 'Priority Level',
          field_type: 'picklist',
          status: 'draft',
          is_system_defined: false,
          is_required: false,
          searchable: false,
          filterable: true,
          sortable: true,
          sensitivity_classification: 'standard',
        },
        draft: {
          id: 'version-created',
          definition_id: 'definition-created',
          definition_key: 'lead.priority_level',
          config_type: 'custom_field',
          version: 1,
          revision: 1,
          status: 'draft',
          payload: {},
          validation_result: null,
          change_summary: 'Create custom field Priority Level.',
          published_at: null,
        },
      };
    } else if (init?.method === 'POST' && url.includes('/admin/configuration/drafts/version-created/validate')) {
      data = {
        version: {
          id: 'version-created',
          definition_id: 'definition-created',
          definition_key: 'lead.priority_level',
          config_type: 'custom_field',
          version: 1,
          revision: 2,
          status: 'draft',
          payload: {},
          validation_result: null,
          change_summary: 'Create custom field Priority Level.',
          published_at: null,
        },
        validation_result: {
          valid: true,
          blockers: [],
          warnings: [],
          informational: [
            {
              code: 'field_payload_checked',
              message: 'Field metadata payload was checked.',
            },
          ],
        },
      };
    } else if (init?.method === 'POST' && url.includes('/admin/configuration/drafts/version-created/impact')) {
      data = {
        version_id: 'version-created',
        impact: {
          blocked: false,
          blockers: [],
          warnings: [],
          informational_impacts: [
            {
              code: 'no_high_impact_operation_detected',
              message: 'No high-impact configuration operation was detected for this draft.',
            },
          ],
        },
      };
    } else if (url.includes('/admin/configuration/summary')) {
      data = fixtures.summary;
    } else if (url.includes('/admin/configuration/modules')) {
      data = fixtures.modules;
    } else if (url.includes('/admin/configuration/layouts')) {
      data = fixtures.layouts;
    } else if (url.includes('/admin/configuration/list-views')) {
      data = fixtures.listViews;
    } else if (url.includes('/admin/configuration/field-types')) {
      data = fixtures.fieldTypes;
    } else if (url.includes('/admin/configuration/fields')) {
      data = fixtures.fields;
    } else if (url.includes('/admin/configuration/publish-runs')) {
      data = fixtures.publishRuns;
    } else {
      data = {};
    }

    return Promise.resolve({
      ok: true,
      json: () => Promise.resolve({ data }),
      headers: new Headers({ 'X-Request-ID': 'configuration-request' }),
    });
  });

  vi.stubGlobal('fetch', fetchMock);

  return fetchMock;
}

type ConfigurationFixtures = {
  fields: unknown[];
  fieldTypes: unknown[];
  layouts: unknown[];
  listViews: unknown[];
  modules: unknown[];
  publishRuns: unknown[];
  summary: {
    custom_fields: number;
    draft_versions: number;
    layouts: number;
    list_views: number;
    modules: number;
    publish_runs: number;
    published_versions: number;
  };
};

function renderWithProviders(children: ReactNode) {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
      },
    },
  });

  return render(
    <QueryClientProvider client={queryClient}>
      <AuthContext.Provider value={authenticatedAuth}>{children}</AuthContext.Provider>
    </QueryClientProvider>,
  );
}
