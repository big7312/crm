import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useMemo, useState, type FormEvent } from 'react';

import {
  analyzeConfigurationDraftImpact,
  createCustomFieldDraft,
  fetchAdminConfigurationFields,
  fetchAdminConfigurationFieldTypes,
  fetchAdminConfigurationLayouts,
  fetchAdminConfigurationListViews,
  fetchAdminConfigurationModules,
  fetchAdminConfigurationPublishRuns,
  fetchAdminConfigurationSummary,
  publishConfigurationDraft,
  validateConfigurationDraft,
  type AdminConfigurationLayout,
  type AdminConfigurationListView,
  type AdminConfigurationFieldType,
  type AdminConfigurationField,
  type AdminConfigurationModule,
  type AdminConfigurationPublishRun,
  type AdminConfigurationVersion,
  type ConfigurationImpactResult,
  type ConfigurationIssue,
  type ConfigurationValidationResult,
  type CreateCustomFieldDraftInput,
} from '../../shared/admin/adminApi';
import { toPresentableApiError } from '../../shared/api/apiErrors';
import { useAuth } from '../../shared/auth/authContext';
import { Alert } from '../../shared/ui/Alert';
import { Badge } from '../../shared/ui/Badge';
import { Button } from '../../shared/ui/Button';
import { TextField } from '../../shared/ui/Field';
import { EmptyState, ErrorState, LoadingState } from '../../shared/ui/FeedbackStates';
import { Cluster, Stack, Surface } from '../../shared/ui/Layout';

const CONFIG_QUERY_KEY = ['admin', 'configuration'];

const lifecycleSteps = ['Draft', 'Validate', 'Impact', 'Publish', 'Observe'];
const optionFieldTypes = new Set(['picklist', 'multi_select']);

type CustomFieldBuilderForm = {
  apiName: string;
  description: string;
  fieldType: string;
  filterable: boolean;
  isRequired: boolean;
  label: string;
  moduleId: string;
  optionText: string;
  searchable: boolean;
  sensitivity: string;
  sortable: boolean;
  uniqueValue: boolean;
};

const emptyBuilderForm: CustomFieldBuilderForm = {
  apiName: '',
  description: '',
  fieldType: 'text',
  filterable: true,
  isRequired: false,
  label: '',
  moduleId: '',
  optionText: '',
  searchable: true,
  sensitivity: 'standard',
  sortable: true,
  uniqueValue: false,
};

export function AdminConfigurationPage() {
  const auth = useAuth();
  const queryClient = useQueryClient();
  const [form, setForm] = useState<CustomFieldBuilderForm>(emptyBuilderForm);
  const [activeDraft, setActiveDraft] = useState<AdminConfigurationVersion | null>(null);
  const [validationResult, setValidationResult] = useState<ConfigurationValidationResult | null>(null);
  const [impactResult, setImpactResult] = useState<ConfigurationImpactResult | null>(null);
  const [builderError, setBuilderError] = useState<string | null>(null);
  const [builderMessage, setBuilderMessage] = useState<string | null>(null);
  const enabled = auth.status === 'authenticated';
  const summary = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'summary'],
    queryFn: fetchAdminConfigurationSummary,
    retry: false,
  });
  const modules = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'modules'],
    queryFn: fetchAdminConfigurationModules,
    retry: false,
  });
  const fieldTypes = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'field-types'],
    queryFn: fetchAdminConfigurationFieldTypes,
    retry: false,
  });
  const layouts = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'layouts'],
    queryFn: () => fetchAdminConfigurationLayouts(),
    retry: false,
  });
  const listViews = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'list-views'],
    queryFn: () => fetchAdminConfigurationListViews(),
    retry: false,
  });
  const fields = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'fields'],
    queryFn: () => fetchAdminConfigurationFields(),
    retry: false,
  });
  const publishRuns = useQuery({
    enabled,
    queryKey: [...CONFIG_QUERY_KEY, 'publish-runs'],
    queryFn: fetchAdminConfigurationPublishRuns,
    retry: false,
  });

  const firstError = summary.error ?? modules.error ?? fieldTypes.error ?? layouts.error ?? listViews.error ?? fields.error ?? publishRuns.error;
  const presentableError = toPresentableApiError(firstError);
  const isPending = summary.isPending || modules.isPending || fieldTypes.isPending || layouts.isPending || listViews.isPending || fields.isPending || publishRuns.isPending;
  const isError = summary.isError || modules.isError || fieldTypes.isError || layouts.isError || listViews.isError || fields.isError || publishRuns.isError;
  const configurableModules = useMemo(
    () => modules.data?.data.filter((module) => module.supports_custom_fields && module.status === 'active') ?? [],
    [modules.data?.data],
  );
  const selectedFieldType = fieldTypes.data?.data.find((fieldType) => fieldType.type === form.fieldType) ?? null;

  const createDraft = useMutation({
    mutationFn: createCustomFieldDraft,
    onSuccess: async (result) => {
      setActiveDraft(result.data.draft);
      setValidationResult(null);
      setImpactResult(null);
      setBuilderError(null);
      setBuilderMessage('Custom field draft created.');
      await Promise.all([
        queryClient.invalidateQueries({ queryKey: [...CONFIG_QUERY_KEY, 'fields'] }),
        queryClient.invalidateQueries({ queryKey: [...CONFIG_QUERY_KEY, 'summary'] }),
      ]);
    },
    onError: (error) => {
      setBuilderMessage(null);
      setBuilderError(toPresentableApiError(error).message);
    },
  });

  const validateDraft = useMutation({
    mutationFn: validateConfigurationDraft,
    onSuccess: (result) => {
      setActiveDraft(result.data.version);
      setValidationResult(result.data.validation_result);
      setBuilderError(null);
      setBuilderMessage(result.data.validation_result.valid ? 'Validation passed.' : 'Validation returned blockers.');
    },
    onError: (error) => {
      setBuilderMessage(null);
      setBuilderError(toPresentableApiError(error).message);
    },
  });

  const analyzeImpact = useMutation({
    mutationFn: analyzeConfigurationDraftImpact,
    onSuccess: (result) => {
      setImpactResult(result.data.impact);
      setBuilderError(null);
      setBuilderMessage(result.data.impact.blocked ? 'Impact analysis returned blockers.' : 'Impact analysis completed.');
    },
    onError: (error) => {
      setBuilderMessage(null);
      setBuilderError(toPresentableApiError(error).message);
    },
  });

  const publishDraft = useMutation({
    mutationFn: ({ revision, versionId }: { revision: number; versionId: string }) => publishConfigurationDraft(versionId, revision),
    onSuccess: async (result) => {
      setBuilderError(null);
      setBuilderMessage(result.data.status === 'succeeded' ? 'Configuration published.' : 'Publish blocked.');
      await Promise.all([
        queryClient.invalidateQueries({ queryKey: CONFIG_QUERY_KEY }),
        queryClient.invalidateQueries({ queryKey: [...CONFIG_QUERY_KEY, 'fields'] }),
        queryClient.invalidateQueries({ queryKey: [...CONFIG_QUERY_KEY, 'publish-runs'] }),
        queryClient.invalidateQueries({ queryKey: [...CONFIG_QUERY_KEY, 'summary'] }),
      ]);
    },
    onError: (error) => {
      setBuilderMessage(null);
      setBuilderError(toPresentableApiError(error).message);
    },
  });

  function refetchAll() {
    void summary.refetch();
    void modules.refetch();
    void fieldTypes.refetch();
    void layouts.refetch();
    void listViews.refetch();
    void fields.refetch();
    void publishRuns.refetch();
  }

  function submitBuilder(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();

    const input = toCustomFieldDraftInput(form);

    if (input.module_id === '' || input.api_name === '' || input.label === '') {
      setBuilderError('Module, label and API name are required.');

      return;
    }

    if (optionFieldTypes.has(input.field_type) && (input.options ?? []).length === 0) {
      setBuilderError('Picklist and multi-select fields require at least one option.');

      return;
    }

    createDraft.mutate(input);
  }

  return (
    <div className="admin-configuration-page">
      <section className="admin-configuration-header" aria-labelledby="admin-configuration-title">
        <div>
          <p className="eyebrow">Administration / Configuration</p>
          <h2 id="admin-configuration-title">Configuration workspace</h2>
          <p>
            Inspect tenant metadata readiness and publish evidence before the full builder arrives.
          </p>
        </div>
        <Cluster>
          <Badge tone="info">F2.14</Badge>
          <a className="admin-back-link" href="/admin">
            Back to Admin
          </a>
        </Cluster>
      </section>

      {auth.isLoading ? (
        <LoadingState label="Verifica sessione in corso" />
      ) : auth.status !== 'authenticated' ? (
        <EmptyState
          title="Sessione richiesta"
          message="Accedi con un utente autorizzato per aprire la configurazione."
        />
      ) : isPending ? (
        <LoadingState label="Caricamento configurazione tenant" />
      ) : isError ? (
        <ErrorState
          action={{
            label: 'Riprova',
            onClick: refetchAll,
          }}
          details={presentableError.requestId === null ? undefined : `request_id: ${presentableError.requestId}`}
          title={presentableError.title}
          message={presentableError.message}
        />
      ) : (
        <div className="admin-configuration-layout">
          <section className="admin-configuration-status" aria-label="Configuration status">
            <Metric label="Modules" value={summary.data.data.modules} />
            <Metric label="Custom fields" value={summary.data.data.custom_fields} />
            <Metric label="Layouts" value={summary.data.data.layouts} />
            <Metric label="List views" value={summary.data.data.list_views} />
            <Metric label="Drafts" value={summary.data.data.draft_versions} />
            <Metric label="Published" value={summary.data.data.published_versions} />
            <Metric label="Publish runs" value={summary.data.data.publish_runs} />
          </section>

          <Surface className="admin-configuration-flow">
            <Stack>
              <div>
                <p className="eyebrow">Safe configuration flow</p>
                <h3>Builder lifecycle</h3>
              </div>
              <div className="admin-configuration-steps" aria-label="Configuration lifecycle">
                {lifecycleSteps.map((step) => (
                  <span className="admin-configuration-step" key={step}>
                    {step}
                  </span>
                ))}
              </div>
              <Alert
                title="Guided configuration"
                message="Create a custom field draft, validate it, inspect impact and publish through the server-side lifecycle."
              />
              <Cluster>
                <Button
                  disabled={createDraft.isPending}
                  onClick={() => {
                    setActiveDraft(null);
                    setValidationResult(null);
                    setImpactResult(null);
                    setBuilderError(null);
                    setBuilderMessage(null);
                    setForm(emptyBuilderForm);
                  }}
                  variant="secondary"
                >
                  New field
                </Button>
                <Button
                  disabled={activeDraft === null || validateDraft.isPending}
                  onClick={() => {
                    if (activeDraft !== null) {
                      validateDraft.mutate(activeDraft.id);
                    }
                  }}
                  variant="tertiary"
                >
                  Validate
                </Button>
                <Button
                  disabled={activeDraft === null || analyzeImpact.isPending}
                  onClick={() => {
                    if (activeDraft !== null) {
                      analyzeImpact.mutate(activeDraft.id);
                    }
                  }}
                  variant="tertiary"
                >
                  Impact
                </Button>
                <Button
                  disabled={activeDraft === null || publishDraft.isPending}
                  onClick={() => {
                    if (activeDraft !== null) {
                      publishDraft.mutate({ revision: activeDraft.revision, versionId: activeDraft.id });
                    }
                  }}
                  variant="primary"
                >
                  Publish
                </Button>
              </Cluster>
            </Stack>
          </Surface>

          <Surface className="admin-configuration-builder">
            <form onSubmit={submitBuilder}>
              <Stack>
                <SectionHeading eyebrow="Builder" title="Custom field draft" badge={activeDraft?.status ?? 'new'} />
                <div className="admin-configuration-builder-grid">
                  <label className="ui-field">
                    <span className="ui-field-label">Module target</span>
                    <select
                      aria-label="Module target"
                      className="ui-input"
                      onChange={(event) => {
                        const value = event.currentTarget.value;
                        setForm((current) => ({ ...current, moduleId: value }));
                      }}
                      value={form.moduleId}
                    >
                      <option value="">Select a module</option>
                      {configurableModules.map((module) => (
                        <option key={module.id} value={module.id}>
                          {module.plural_label}
                        </option>
                      ))}
                    </select>
                    <p className="ui-field-helper">Only active module targets that support custom fields are listed.</p>
                  </label>
                  <TextField
                    helperText="Stable lower snake case. It cannot be renamed casually after creation."
                    label="API name"
                    onChange={(event) => {
                      const value = event.currentTarget.value;
                      setForm((current) => ({ ...current, apiName: value }));
                    }}
                    pattern="[a-z][a-z0-9_]*"
                    value={form.apiName}
                  />
                  <TextField
                    label="Label"
                    onChange={(event) => {
                      const value = event.currentTarget.value;
                      setForm((current) => ({ ...current, label: value }));
                    }}
                    value={form.label}
                  />
                  <label className="ui-field">
                    <span className="ui-field-label">Field type</span>
                    <select
                      aria-label="Field type"
                      className="ui-input"
                      onChange={(event) => {
                        const nextType = event.currentTarget.value;
                        const nextTypeDefinition = fieldTypes.data?.data.find((fieldType) => fieldType.type === nextType);
                        setForm((current) => ({
                          ...current,
                          fieldType: nextType,
                          filterable: nextTypeDefinition?.filterable_by_default ?? current.filterable,
                          searchable: nextTypeDefinition?.searchable_by_default ?? current.searchable,
                          sortable: nextTypeDefinition?.sortable_by_default ?? current.sortable,
                        }));
                      }}
                      value={form.fieldType}
                    >
                      {(fieldTypes.data?.data ?? []).map((fieldType) => (
                        <option key={fieldType.type} value={fieldType.type}>
                          {fieldType.label}
                        </option>
                      ))}
                    </select>
                    <p className="ui-field-helper">
                      {selectedFieldType?.supports_options ? 'This type requires governed options.' : 'This type does not use options.'}
                    </p>
                  </label>
                  <label className="ui-field admin-configuration-span-2">
                    <span className="ui-field-label">Description</span>
                    <textarea
                      className="ui-input"
                      onChange={(event) => {
                        const value = event.currentTarget.value;
                        setForm((current) => ({ ...current, description: value }));
                      }}
                      rows={3}
                      value={form.description}
                    />
                  </label>
                  <label className="ui-field">
                    <span className="ui-field-label">Sensitivity</span>
                    <select
                      aria-label="Sensitivity"
                      className="ui-input"
                      onChange={(event) => {
                        const value = event.currentTarget.value;
                        setForm((current) => ({ ...current, sensitivity: value }));
                      }}
                      value={form.sensitivity}
                    >
                      <option value="standard">Standard</option>
                      <option value="personal">Personal</option>
                      <option value="sensitive">Sensitive</option>
                    </select>
                  </label>
                  <label className="ui-field admin-configuration-span-2">
                    <span className="ui-field-label">Options</span>
                    <textarea
                      aria-label="Options"
                      className="ui-input"
                      disabled={!optionFieldTypes.has(form.fieldType)}
                      onChange={(event) => {
                        const value = event.currentTarget.value;
                        setForm((current) => ({ ...current, optionText: value }));
                      }}
                      placeholder="high=High&#10;low=Low"
                      rows={3}
                      value={form.optionText}
                    />
                    <p className="ui-field-helper">One option per line using value=Label. Values must be lower snake case.</p>
                  </label>
                </div>
                <fieldset className="admin-configuration-checks">
                  <legend>Runtime behavior</legend>
                  <Toggle checked={form.isRequired} label="Required" onChange={(checked) => setForm((current) => ({ ...current, isRequired: checked }))} />
                  <Toggle checked={form.searchable} label="Searchable" onChange={(checked) => setForm((current) => ({ ...current, searchable: checked }))} />
                  <Toggle checked={form.filterable} label="Filterable" onChange={(checked) => setForm((current) => ({ ...current, filterable: checked }))} />
                  <Toggle checked={form.sortable} label="Sortable" onChange={(checked) => setForm((current) => ({ ...current, sortable: checked }))} />
                  <Toggle checked={form.uniqueValue} label="Unique value" onChange={(checked) => setForm((current) => ({ ...current, uniqueValue: checked }))} />
                </fieldset>
                <PreviewPanel form={form} selectedFieldType={selectedFieldType} />
                <Cluster>
                  <Button disabled={createDraft.isPending} type="submit" variant="primary">
                    Create draft field
                  </Button>
                </Cluster>
                <BuilderOutcome
                  error={builderError}
                  impact={impactResult}
                  message={builderMessage}
                  validation={validationResult}
                />
              </Stack>
            </form>
          </Surface>

          <Surface className="admin-configuration-modules">
            <Stack>
              <SectionHeading
                eyebrow="Targets"
                title="Module targets"
                badge={`${modules.data.data.length} targets`}
              />
              {modules.data.data.length === 0 ? (
                <EmptyState title="No module targets" message="Module descriptors have not been synchronized yet." />
              ) : (
                <ModulesTable modules={modules.data.data} />
              )}
            </Stack>
          </Surface>

          <Surface className="admin-configuration-fields">
            <Stack>
              <SectionHeading
                eyebrow="Metadata"
                title="Custom fields"
                badge={`${fields.data.data.length} fields`}
              />
              {fields.data.data.length === 0 ? (
                <EmptyState
                  title="No custom fields"
                  message="Create field metadata through the future guided builder."
                />
              ) : (
                <FieldsTable fields={fields.data.data} />
              )}
            </Stack>
          </Surface>

          <Surface className="admin-configuration-presentation">
            <Stack>
              <SectionHeading
                eyebrow="Presentation"
                title="Layouts and list views"
                badge={`${layouts.data.data.length + listViews.data.data.length} definitions`}
              />
              <PresentationMetadata layouts={layouts.data.data} listViews={listViews.data.data} />
            </Stack>
          </Surface>

          <Surface className="admin-configuration-runs">
            <Stack>
              <SectionHeading
                eyebrow="Observe"
                title="Publish activity"
                badge={`${publishRuns.data.data.length} recent`}
              />
              {publishRuns.data.data.length === 0 ? (
                <EmptyState title="No publish runs" message="Publish evidence will appear after the first F2 publish." />
              ) : (
                <PublishRunsList runs={publishRuns.data.data} />
              )}
            </Stack>
          </Surface>
        </div>
      )}
    </div>
  );
}

function Metric({ label, value }: { label: string; value: number }) {
  return (
    <div className="admin-configuration-metric">
      <span>{label}</span>
      <strong>{value}</strong>
    </div>
  );
}

function SectionHeading({ badge, eyebrow, title }: { badge: string; eyebrow: string; title: string }) {
  return (
    <div className="admin-configuration-section-heading">
      <div>
        <p className="eyebrow">{eyebrow}</p>
        <h3>{title}</h3>
      </div>
      <Badge tone="neutral">{badge}</Badge>
    </div>
  );
}

function ModulesTable({ modules }: { modules: AdminConfigurationModule[] }) {
  return (
    <div className="admin-configuration-table-wrap">
      <table className="admin-configuration-table">
        <caption>Configurable module targets</caption>
        <thead>
          <tr>
            <th scope="col">Target</th>
            <th scope="col">State</th>
            <th scope="col">Capabilities</th>
            <th scope="col">Ownership</th>
          </tr>
        </thead>
        <tbody>
          {modules.map((module) => (
            <tr key={module.id}>
              <td>
                <span className="admin-configuration-identity">
                  <strong>{module.plural_label}</strong>
                  <span>{module.key}</span>
                </span>
              </td>
              <td>
                <Cluster gap="0.35rem">
                  <Badge tone={module.status === 'active' ? 'success' : 'warning'}>{module.status}</Badge>
                  <Badge tone={module.is_operational ? 'success' : 'neutral'}>
                    {module.is_operational ? 'operational' : 'descriptor'}
                  </Badge>
                </Cluster>
              </td>
              <td>{capabilitySummary(module)}</td>
              <td>{module.is_system_defined ? 'System-defined' : 'Tenant-defined'}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function FieldsTable({ fields }: { fields: AdminConfigurationField[] }) {
  return (
    <div className="admin-configuration-table-wrap">
      <table className="admin-configuration-table">
        <caption>Custom field metadata</caption>
        <thead>
          <tr>
            <th scope="col">Field</th>
            <th scope="col">Module</th>
            <th scope="col">Type</th>
                  <th scope="col">Runtime flags</th>
                  <th scope="col">Sensitivity</th>
                  <th scope="col">Protection</th>
                </tr>
        </thead>
        <tbody>
          {fields.map((field) => (
            <tr key={field.id}>
              <td>
                <span className="admin-configuration-identity">
                  <strong>{field.label}</strong>
                  <span>{field.api_name}</span>
                </span>
              </td>
              <td>{field.module_key}</td>
              <td>{field.field_type}</td>
              <td>{fieldFlagSummary(field)}</td>
              <td>{field.sensitivity_classification}</td>
              <td>{field.is_system_defined ? 'Protected' : 'Tenant-managed'}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function PublishRunsList({ runs }: { runs: AdminConfigurationPublishRun[] }) {
  return (
    <ol className="admin-configuration-run-list">
      {runs.map((run) => (
        <li key={run.id}>
          <span>
            <strong>{run.definition_key ?? 'Unknown definition'}</strong>
            <span>{formatDate(run.completed_at ?? run.started_at)}</span>
          </span>
          <Cluster gap="0.35rem">
            <Badge tone={toneForStatus(run.status)}>{run.status}</Badge>
            {run.blockers.length > 0 ? <Badge tone="danger">{run.blockers.length} blockers</Badge> : null}
            {run.warnings.length > 0 ? <Badge tone="warning">{run.warnings.length} warnings</Badge> : null}
          </Cluster>
        </li>
      ))}
    </ol>
  );
}

function PresentationMetadata({
  layouts,
  listViews,
}: {
  layouts: AdminConfigurationLayout[];
  listViews: AdminConfigurationListView[];
}) {
  if (layouts.length === 0 && listViews.length === 0) {
    return (
      <EmptyState
        title="No presentation metadata"
        message="Layout and list view definitions will appear here after they are configured."
      />
    );
  }

  return (
    <div className="admin-configuration-presentation-grid">
      <PresentationList
        emptyMessage="No layouts configured."
        items={layouts.map((layout) => ({
          id: layout.id,
          key: layout.key,
          label: layout.label,
          meta: `${layout.sections.length} sections`,
          moduleKey: layout.module_key,
          status: layout.status,
        }))}
        title="Layouts"
      />
      <PresentationList
        emptyMessage="No list views configured."
        items={listViews.map((view) => ({
          id: view.id,
          key: view.key,
          label: view.label,
          meta: `${view.columns.length} columns`,
          moduleKey: view.module_key,
          status: view.status,
        }))}
        title="List views"
      />
    </div>
  );
}

function PresentationList({
  emptyMessage,
  items,
  title,
}: {
  emptyMessage: string;
  items: Array<{
    id: string;
    key: string;
    label: string;
    meta: string;
    moduleKey: string;
    status: string;
  }>;
  title: string;
}) {
  return (
    <div className="admin-configuration-presentation-list">
      <h4>{title}</h4>
      {items.length === 0 ? (
        <p>{emptyMessage}</p>
      ) : (
        <ul>
          {items.map((item) => (
            <li key={item.id}>
              <span>
                <strong>{item.label}</strong>
                <span>{`${item.moduleKey}.${item.key} - ${item.meta}`}</span>
              </span>
              <Badge tone={toneForStatus(item.status)}>{item.status}</Badge>
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}

function Toggle({
  checked,
  label,
  onChange,
}: {
  checked: boolean;
  label: string;
  onChange: (checked: boolean) => void;
}) {
  return (
    <label>
      <input
        checked={checked}
        onChange={(event) => {
          onChange(event.currentTarget.checked);
        }}
        type="checkbox"
      />
      <span>{label}</span>
    </label>
  );
}

function PreviewPanel({
  form,
  selectedFieldType,
}: {
  form: CustomFieldBuilderForm;
  selectedFieldType: AdminConfigurationFieldType | null;
}) {
  const options = parseOptions(form.optionText);

  return (
    <div className="admin-configuration-preview" aria-label="Custom field preview">
      <div>
        <p className="eyebrow">Preview</p>
        <h4>{form.label.trim() === '' ? 'Untitled field' : form.label}</h4>
        <p>{form.apiName.trim() === '' ? 'api_name_pending' : form.apiName}</p>
      </div>
      <dl>
        <div>
          <dt>Type</dt>
          <dd>{selectedFieldType?.label ?? form.fieldType}</dd>
        </div>
        <div>
          <dt>Required</dt>
          <dd>{form.isRequired ? 'Yes' : 'No'}</dd>
        </div>
        <div>
          <dt>Options</dt>
          <dd>{options.length === 0 ? 'None' : options.map((option) => option.label).join(', ')}</dd>
        </div>
      </dl>
    </div>
  );
}

function BuilderOutcome({
  error,
  impact,
  message,
  validation,
}: {
  error: string | null;
  impact: ConfigurationImpactResult | null;
  message: string | null;
  validation: ConfigurationValidationResult | null;
}) {
  if (error !== null) {
    return <Alert title="Configuration draft not saved" message={error} tone="danger" />;
  }

  return (
    <div className="admin-configuration-outcome" role="status" aria-live="polite">
      {message === null ? null : <Alert title={message} message="Continue through the safe configuration lifecycle." tone="success" />}
      {validation === null ? null : (
        <IssuePanel
          title="Validation result"
          blockers={validation.blockers}
          warnings={validation.warnings}
          informational={validation.informational}
        />
      )}
      {impact === null ? null : (
        <IssuePanel
          title="Impact analysis"
          blockers={impact.blockers}
          warnings={impact.warnings}
          informational={impact.informational_impacts}
        />
      )}
    </div>
  );
}

function IssuePanel({
  blockers,
  informational,
  title,
  warnings,
}: {
  blockers: ConfigurationIssue[];
  informational: ConfigurationIssue[];
  title: string;
  warnings: ConfigurationIssue[];
}) {
  return (
    <div className="admin-configuration-issues">
      <h4>{title}</h4>
      <IssueList items={blockers} label="Blockers" tone="danger" />
      <IssueList items={warnings} label="Warnings" tone="warning" />
      <IssueList items={informational} label="Information" tone="info" />
    </div>
  );
}

function IssueList({
  items,
  label,
  tone,
}: {
  items: ConfigurationIssue[];
  label: string;
  tone: 'danger' | 'info' | 'warning';
}) {
  return (
    <div>
      <Badge tone={tone}>{`${items.length} ${label.toLowerCase()}`}</Badge>
      {items.length === 0 ? null : (
        <ul>
          {items.map((item, index) => (
            <li key={`${item.code ?? label}-${index}`}>{item.message ?? item.code ?? 'Configuration issue'}</li>
          ))}
        </ul>
      )}
    </div>
  );
}

function toCustomFieldDraftInput(form: CustomFieldBuilderForm): CreateCustomFieldDraftInput {
  return {
    api_name: form.apiName.trim(),
    change_summary: `Create custom field ${form.label.trim()}.`,
    description: form.description.trim() === '' ? null : form.description.trim(),
    field_type: form.fieldType,
    filterable: form.filterable,
    is_required: form.isRequired,
    label: form.label.trim(),
    module_id: form.moduleId,
    options: parseOptions(form.optionText),
    searchable: form.searchable,
    sensitivity_classification: form.sensitivity,
    sortable: form.sortable,
    unique_value: form.uniqueValue,
  };
}

function parseOptions(optionText: string): Array<{ value: string; label: string }> {
  return optionText
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter((line) => line !== '')
    .map((line) => {
      const [value, ...labelParts] = line.split('=');
      const label = labelParts.join('=').trim();

      return {
        value: value.trim(),
        label: label === '' ? value.trim() : label,
      };
    });
}

function capabilitySummary(module: AdminConfigurationModule): string {
  const capabilities = [
    module.supports_custom_fields ? 'fields' : null,
    module.supports_layouts ? 'layouts' : null,
    module.supports_list_views ? 'views' : null,
  ].filter(Boolean);

  return capabilities.length === 0 ? 'None' : capabilities.join(', ');
}

function fieldFlagSummary(field: AdminConfigurationField): string {
  const flags = [
    field.is_required ? 'required' : null,
    field.searchable ? 'searchable' : null,
    field.filterable ? 'filterable' : null,
    field.sortable ? 'sortable' : null,
  ].filter(Boolean);

  return flags.length === 0 ? 'No runtime flags' : flags.join(', ');
}

function toneForStatus(status: string): 'danger' | 'info' | 'neutral' | 'success' | 'warning' {
  switch (status) {
    case 'succeeded':
    case 'published':
    case 'active':
      return 'success';
    case 'blocked':
    case 'failed':
      return 'danger';
    case 'pending':
    case 'draft':
      return 'warning';
    default:
      return 'neutral';
  }
}

function formatDate(value: string | null): string {
  if (value === null) {
    return 'No timestamp';
  }

  return new Intl.DateTimeFormat('it-IT', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  }).format(new Date(value));
}
