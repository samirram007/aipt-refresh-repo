import type { CSSProperties, ReactNode } from 'react';
import { useEffect, useState } from 'react';
import * as LucideIcons from '@aipt/shared/ui/icons';
import { Link, useNavigate, useSearch } from '@tanstack/react-router';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Modal, SelectSheet, toast } from '@aipt/shared';
import {
  buildBaseModuleFormValues,
  getBaseModule,
  parseBaseModuleForm,
  type BaseModuleDefinition,
  type BaseModuleField,
  type BaseModuleFormValues,
  type BaseModuleRecord,
} from '@aipt/erp';
import { DataTable } from '../../components/DataTable';
import { Switch } from '../../components/shadcn/ui/switch';
import { StatusBadge } from '../../components/StatusBadge';
import { erpApi } from './client';
import { erpErrorMessage } from './errors';
import { useAuth } from '../../lib/authProvider';
import { baseModuleListQueryOptions, baseModuleOptionsQueryOptions } from './queries';

type StatusVariant = 'default' | 'success' | 'warning' | 'danger' | 'info' | 'primary';

function statusVariant(value: string): StatusVariant {
  const normalized = value.toLowerCase();
  if (normalized === 'active' || normalized === 'allowed' || normalized === 'yes') return 'success';
  if (normalized === 'inactive' || normalized === 'blocked' || normalized === 'no') return 'default';
  if (normalized === 'draft' || normalized === 'pending') return 'warning';
  return 'info';
}

function singularLabel(label: string): string {
  if (label.endsWith('ies')) return `${label.slice(0, -3)}y`;
  if (label.endsWith('ches') || label.endsWith('shes') || label.endsWith('xes') || label.endsWith('zes') || label.endsWith('ses')) {
    return label.slice(0, -2);
  }
  if (label.endsWith('s')) return label.slice(0, -1);
  return label;
}

function renderCell(value: unknown, key: string): ReactNode {
  if (value === null || value === undefined || value === '') return '—';
  if (typeof value === 'boolean') return value ? 'Yes' : 'No';
  if (key.toLowerCase().includes('status')) {
    const text = String(value);
    return <StatusBadge variant={statusVariant(text)}>{text}</StatusBadge>;
  }
  if (typeof value === 'object') return JSON.stringify(value);
  return String(value);
}

export function BaseModuleCrudPage({ moduleKey }: { moduleKey: string }) {
  const definition = getBaseModule(moduleKey);

  if (!definition) {
    return (
      <div>
        <h2 style={{ fontSize: '1.125rem' }}>Base module not found</h2>
        <p style={{ color: 'var(--muted-foreground)' }}>There is no base module with the key “{moduleKey}”.</p>
        <Link to="/erp/base" style={linkStyle}>
          Back to base modules
        </Link>
      </div>
    );
  }

  return <BaseModuleCrud definition={definition} />;
}

function BaseModuleCrud({ definition }: { definition: BaseModuleDefinition }) {
  const queryClient = useQueryClient();
  const navigate = useNavigate();
  const { company, userFiscalYear } = useAuth();
  const search = useSearch({ strict: false }) as { form?: string; id?: string };
  const listQuery = useQuery(baseModuleListQueryOptions(definition.key));
  const records = listQuery.data ?? [];

  const formMode = search.form === 'create' ? 'create' : search.form === 'edit' ? 'edit' : null;
  const editing = formMode === 'edit' ? records.find((r) => String(r.id) === String(search.id)) ?? null : null;

  const [values, setValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [initialValues, setInitialValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [formError, setFormError] = useState('');

  function applyAutoValues(input: BaseModuleFormValues): BaseModuleFormValues {
    const next = { ...input };
    for (const field of definition.fields) {
      if (field.autoFrom === 'company' && company?.id && !next[field.key]) {
        next[field.key] = company.id;
      }
      if (field.autoFrom === 'fiscalYear' && userFiscalYear?.fiscalYearId && !next[field.key]) {
        next[field.key] = userFiscalYear.fiscalYearId;
      }
    }
    return next;
  }

  useEffect(() => {
    if (!formMode) return;
    const nextValues = applyAutoValues(
      editing ? buildBaseModuleFormValues(definition, editing) : buildBaseModuleFormValues(definition),
    );
    setValues(nextValues);
    setInitialValues(nextValues);
    setFormError('');
  }, [formMode, editing?.id, company?.id, userFiscalYear?.fiscalYearId]);

  const invalidate = () => queryClient.invalidateQueries({ queryKey: ['erp'] });

  const createMutation = useMutation({
    mutationFn: (payload: Record<string, unknown>) => erpApi.baseModules.create(definition.key, payload),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${definition.label} record created.`);
      closeForm();
    },
    onError: (error) => setFormError(erpErrorMessage(error, `Could not create ${singularLabel(definition.label).toLowerCase()}.`)),
  });

  const updateMutation = useMutation({
    mutationFn: ({ id, payload }: { id: string; payload: Record<string, unknown> }) =>
      erpApi.baseModules.update(definition.key, id, payload),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${definition.label} record updated.`);
      closeForm();
    },
    onError: (error) => setFormError(erpErrorMessage(error, `Could not update ${singularLabel(definition.label).toLowerCase()}.`)),
  });

  const deleteMutation = useMutation({
    mutationFn: (id: string) => erpApi.baseModules.remove(definition.key, id),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${definition.label} record deleted.`);
    },
    onError: (error) =>
      toast.error(erpErrorMessage(error, `Could not delete ${singularLabel(definition.label).toLowerCase()}.`)),
  });

  function openCreate() {
    navigate({ to: '/erp/base/$module', params: { module: definition.key }, search: { form: 'create' } });
  }

  function openEdit(record: BaseModuleRecord) {
    navigate({ to: '/erp/base/$module', params: { module: definition.key }, search: { form: 'edit', id: String(record.id) } });
  }

  function closeForm() {
    navigate({ to: '/erp/base/$module', params: { module: definition.key }, search: {} });
  }

  function handleChange(key: string, value: string | boolean) {
    setValues((current) => {
      const next = { ...current, [key]: value };
      if (definition.key === 'account_groups' && key === 'parent_id') {
        const parent = records.find((record: any) => String(record.id) === String(value));
        if (parent) {
          next.account_nature_id =
            (parent.accountNatureId ?? parent.account_nature_id ?? current.account_nature_id ?? '') as string | boolean;
        }
      }
      return next;
    });
  }

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault();
    const result = parseBaseModuleForm(definition, values, {
      editing: !!editing,
      initialValues,
    });

    if (!result.success) {
      setFormError(result.error);
      return;
    }

    setFormError('');

    if (editing) {
      updateMutation.mutate({ id: String(editing.id), payload: result.payload });
    } else {
      createMutation.mutate(result.payload);
    }
  }

  function handleDelete(record: BaseModuleRecord) {
    if (!window.confirm(`Delete this ${singularLabel(definition.label).toLowerCase()}?`)) return;
    deleteMutation.mutate(String(record.id));
  }

  const saving = createMutation.isPending || updateMutation.isPending;

  const columns = [
    ...definition.columns.map((column) => ({
      key: column.key,
      label: column.label,
      sortable: true,
      render: (value: unknown) => renderCell(value, column.key),
    })),
    {
      key: 'actions',
      label: 'Actions',
      render: (_: unknown, row: BaseModuleRecord) => (
        <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
          <button type="button" style={smallButton} onClick={() => openEdit(row)}>
            Edit
          </button>
          <button
            type="button"
            style={dangerButton}
            onClick={() => handleDelete(row)}
            disabled={deleteMutation.isPending}
          >
            Delete
          </button>
        </div>
      ),
    },
  ];

  if (formMode) {
    const visibleFields = definition.fields.filter((field) => field.type !== 'hidden');
    const requiredFields = visibleFields.filter((field) => field.required || field.requiredOnCreate);
    const title = formMode === 'edit'
      ? `Edit ${singularLabel(definition.label).toLowerCase()}`
      : `Add ${singularLabel(definition.label).toLowerCase()}`;

    return (
      <div className="mx-auto max-w-6xl">
        <div style={headerStyle}>
          <div>
            <button type="button" style={linkStyle} onClick={closeForm}>
              ← Back to {definition.label.toLowerCase()}
            </button>
            <div style={{ display: 'flex', alignItems: 'center', gap: '0.6rem', flexWrap: 'wrap', marginTop: '0.35rem' }}>
              <h2 style={{ margin: 0, fontSize: '1.4rem', letterSpacing: '-0.01em' }}>{title}</h2>
              <span className="rounded-full border border-border bg-accent px-2.5 py-0.5 text-[11px] font-semibold text-accent-foreground">
                {formMode === 'edit' ? 'Editing record' : 'New record'}
              </span>
            </div>
            <p style={{ margin: '0.35rem 0 0', color: 'var(--muted-foreground)', fontSize: '0.875rem' }}>
              {definition.description ?? `Fill in the ${singularLabel(definition.label).toLowerCase()} details below.`}
            </p>
          </div>
        </div>

        <div className="mt-4 grid gap-5 xl:grid-cols-[minmax(0,1fr)_280px]">
          <form
            onSubmit={handleSubmit}
            className="flex flex-col gap-5 rounded-2xl border border-border bg-card p-5 text-card-foreground shadow-sm sm:p-6"
          >
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-4">
              <div>
                <h3 className="text-sm font-semibold text-foreground">Record details</h3>
                <p className="mt-0.5 text-xs text-muted-foreground">
                  Fields marked with <span style={{ color: 'var(--destructive)' }}>*</span> are required.
                </p>
              </div>
              <span className="rounded-full border border-border bg-background px-2.5 py-1 text-[11px] font-medium text-muted-foreground">
                {visibleFields.length} fields · {requiredFields.length} required
              </span>
            </div>

            <div style={formGridStyle}>
              {definition.fields.map((field) => (
                <FieldInput
                  key={field.key}
                  field={field}
                  value={values[field.key] ?? (field.type === 'boolean' ? false : '')}
                  onChange={(value) => handleChange(field.key, value)}
                  disabled={field.key === 'account_nature_id' && !!values['parent_id']}
                />
              ))}
            </div>

            {formError && (
              <div
                role="alert"
                className="rounded-lg border border-destructive/40 bg-destructive/10 px-3 py-2 text-sm text-destructive"
              >
                {formError}
              </div>
            )}

            <div className="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
              <span className="text-xs text-muted-foreground">
                {formMode === 'edit' ? 'Changes apply to this record only.' : 'The record is saved to the active company database.'}
              </span>
              <div style={{ display: 'flex', gap: '0.5rem' }}>
                <button type="button" style={secondaryButton} onClick={closeForm}>
                  Cancel
                </button>
                <button type="submit" style={primaryButton} disabled={saving}>
                  {saving ? 'Saving…' : formMode === 'edit' ? 'Save changes' : 'Create'}
                </button>
              </div>
            </div>
          </form>

          <aside className="flex flex-col gap-4">
            <div className="rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-sm">
              <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Summary</p>
              <dl className="mt-3 space-y-2.5 text-sm">
                <div className="flex items-start justify-between gap-3">
                  <dt className="text-muted-foreground">Module</dt>
                  <dd className="text-right font-medium text-foreground">{definition.label}</dd>
                </div>
                <div className="flex items-start justify-between gap-3">
                  <dt className="text-muted-foreground">Mode</dt>
                  <dd className="text-right font-medium text-foreground">{formMode === 'edit' ? 'Edit' : 'Create'}</dd>
                </div>
                {editing && (
                  <div className="flex items-start justify-between gap-3">
                    <dt className="text-muted-foreground">Record ID</dt>
                    <dd className="max-w-[60%] truncate text-right font-mono text-xs text-foreground">{String(editing.id)}</dd>
                  </div>
                )}
                <div className="flex items-start justify-between gap-3">
                  <dt className="text-muted-foreground">Company</dt>
                  <dd className="text-right font-medium text-foreground">{company?.name ?? '—'}</dd>
                </div>
                <div className="flex items-start justify-between gap-3">
                  <dt className="text-muted-foreground">Fiscal year</dt>
                  <dd className="text-right font-medium text-foreground">{userFiscalYear?.fiscalYear?.name ?? '—'}</dd>
                </div>
              </dl>
            </div>

            {definition.key === 'voucher_types' && editing && <VoucherTypeConfigPanel voucherTypeId={String(editing.id)} />}

            <div className="rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-sm">
              <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Tips</p>
              <ul className="mt-3 space-y-2 text-xs text-muted-foreground">
                <li>• Company and fiscal year are filled behind the scenes.</li>
                <li>• Select fields open a searchable sheet. Use + to create an option.</li>
                <li>• Required fields show a red asterisk.</li>
              </ul>
            </div>
          </aside>
        </div>
      </div>
    );
  }

  return (
    <div>
      <div style={headerStyle}>
        <div>
          <Link to="/erp/base" style={linkStyle}>
            ← All base modules
          </Link>
          <h2 style={{ margin: '0.25rem 0 0', fontSize: '1.25rem' }}>{definition.label}</h2>
          {definition.description && (
            <p style={{ margin: '0.25rem 0 0', color: 'var(--muted-foreground)', fontSize: '0.875rem' }}>{definition.description}</p>
          )}
        </div>
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', flexWrap: 'wrap' }}>
          <span className="rounded-full border border-border bg-card px-2.5 py-1 text-[11px] font-medium text-muted-foreground">
            {listQuery.isLoading ? 'Loading…' : `${records.length} record${records.length === 1 ? '' : 's'}`}
          </span>
          <button type="button" style={primaryButton} onClick={openCreate}>
            + Add {singularLabel(definition.label).toLowerCase()}
          </button>
        </div>
      </div>

      <div className="mt-4 overflow-hidden rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-sm">
        <DataTable
          columns={columns as never}
          data={records as never}
          loading={listQuery.isLoading}
          error={listQuery.error ? erpErrorMessage(listQuery.error, 'Could not load records.') : null}
          emptyTitle={`No ${definition.label.toLowerCase()} yet`}
          emptyDescription={`Create the first ${singularLabel(definition.label).toLowerCase()} record.`}
          pageSize={10}
        />
      </div>
    </div>
  );
}

function FieldInput({
  field,
  value,
  onChange,
  disabled = false,
}: {
  field: BaseModuleField;
  value: string | boolean;
  onChange: (value: string | boolean) => void;
  disabled?: boolean;
}) {
  const { company: autoCompany, userFiscalYear: autoFiscalYear } = useAuth();

  if (field.type === 'hidden') {
    return null;
  }

  if (field.autoFrom) {
    const shownValue =
      field.autoFrom === 'company'
        ? autoCompany?.name ?? autoCompany?.id ?? ''
        : autoFiscalYear?.fiscalYear?.name ?? autoFiscalYear?.fiscalYearId ?? '';
    return (
      <div style={fieldStyle}>
        <span style={labelStyle}>
          {field.label}
          {(field.required || field.requiredOnCreate) && <span style={{ color: 'var(--destructive)' }}> *</span>}
        </span>
        <input
          style={{ ...inputStyle, background: 'var(--muted)', color: 'var(--muted-foreground)' }}
          value={String(shownValue)}
          readOnly
          disabled
        />
        <span style={{ fontSize: '0.72rem', color: 'var(--muted-foreground)' }}>
          Filled automatically from the active {field.autoFrom === 'company' ? 'company' : 'fiscal year'}.
        </span>
      </div>
    );
  }

  const label = (
    <span style={labelStyle}>
      {field.label}
      {(field.required || field.requiredOnCreate) && <span style={{ color: 'var(--destructive)' }}> *</span>}
    </span>
  );

  if (field.key === 'status') {
    const isOn = value === 'active' || value === true || value === '1';
    return (
      <div style={fieldStyle}>
        {label}
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem' }}>
          <Switch checked={isOn} onCheckedChange={(checked) => onChange(checked ? 'active' : 'inactive')} disabled={disabled} />
          <span style={{ fontSize: '0.85rem' }}>{isOn ? 'Active' : 'Inactive'}</span>
        </div>
      </div>
    );
  }

  if (field.key === 'icon') {
    const [iconQuery, setIconQuery] = useState('');
    const [iconPickerOpen, setIconPickerOpen] = useState(false);
    const iconNames = Object.keys(LucideIcons)
      .filter((name) => /^[A-Z]/.test(name) && !name.endsWith('Icon'))
      .filter((name) => name.toLowerCase().includes(iconQuery.trim().toLowerCase()))
      .slice(0, 96);
    const SelectedIcon = (LucideIcons as any)[String(value)] as React.ComponentType<{ size?: number }> | undefined;
    return (
      <div style={fieldStyle}>
        {label}
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem' }}>
          {SelectedIcon ? <SelectedIcon size={20} /> : null}
          <span style={{ fontSize: '0.85rem', color: 'var(--muted-foreground)', flex: 1 }}>
            {value ? String(value) : 'No icon selected'}
          </span>
          <button type="button" style={smallButton} onClick={() => setIconPickerOpen(true)}>
            Choose icon
          </button>
        </div>

        <Modal isOpen={iconPickerOpen} onClose={() => setIconPickerOpen(false)} title="Select icon" showCancel>
          <input
            autoFocus
            style={inputStyle}
            value={iconQuery}
            onChange={(event) => setIconQuery(event.target.value)}
            placeholder="Search icons…"
          />
          <div
            style={{
              display: 'grid',
              gridTemplateColumns: 'repeat(auto-fill, minmax(72px, 1fr))',
              gap: '0.35rem',
              maxHeight: '320px',
              overflow: 'auto',
              marginTop: '0.75rem',
            }}
          >
            {iconNames.map((name) => {
              const IconComp = (LucideIcons as any)[name] as React.ComponentType<{ size?: number }>;
              const isSelected = name === value;
              return (
                <button
                  key={name}
                  type="button"
                  onClick={() => {
                    onChange(name);
                    setIconPickerOpen(false);
                  }}
                  style={{
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    gap: '0.25rem',
                    padding: '0.4rem',
                    border: isSelected ? '1px solid var(--primary)' : '1px solid var(--border)',
                    borderRadius: '6px',
                    background: isSelected ? 'var(--accent)' : 'var(--background)',
                    cursor: 'pointer',
                    fontSize: '0.7rem',
                  }}
                >
                  <IconComp size={18} />
                  <span style={{ overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap', width: '100%', textAlign: 'center' }}>
                    {name}
                  </span>
                </button>
              );
            })}
          </div>
        </Modal>
      </div>
    );
  }

  if (field.type === 'boolean') {
    const isOn = value === true || value === 'true' || value === '1';
    return (
      <div style={fieldStyle}>
        {label}
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem' }}>
          <Switch checked={isOn} onCheckedChange={(checked) => onChange(checked)} disabled={disabled} />
          <span style={{ fontSize: '0.85rem' }}>{isOn ? 'On' : 'Off'}</span>
        </div>
      </div>
    );
  }

  if (field.type === 'select') {
    if (field.optionsFrom) {
      return (
        <RemoteSelectInput
          field={field}
          value={typeof value === 'string' ? value : ''}
          onChange={onChange}
          label={label}
          disabled={disabled}
        />
      );
    }

    const currentValue = typeof value === 'string' ? value : '';
    const options = [...(field.options ?? [])];
    if (currentValue && !options.some((option) => option.value === currentValue)) {
      options.unshift({ value: currentValue, label: currentValue });
    }

    return (
      <div style={fieldStyle}>
        {label}
        <SelectSheet
          value={currentValue}
          onChange={onChange}
          disabled={disabled}
          title={`Select ${field.label.toLowerCase()}`}
          description={`Search ${field.label.toLowerCase()} options.`}
          placeholder="Select…"
          options={options}
          clearable={field.nullable === true || (!field.required && !field.requiredOnCreate)}
        />
      </div>
    );
  }

  if (field.type === 'textarea') {
    return (
      <label style={{ ...fieldStyle, gridColumn: '1 / -1' }}>
        {label}
        <textarea
          style={{ ...inputStyle, minHeight: '4rem' }}
          value={typeof value === 'string' ? value : ''}
          onChange={(event) => onChange(event.target.value)}
          placeholder={field.placeholder}
          disabled={disabled}
        />
      </label>
    );
  }

  const inputType =
    field.type === 'number' ? 'number' : field.type === 'date' ? 'date' : field.type === 'password' ? 'password' : 'text';

  return (
    <label style={fieldStyle}>
      {label}
      <input
        style={inputStyle}
        type={inputType}
        step={field.type === 'number' ? 'any' : undefined}
        value={typeof value === 'string' ? value : ''}
        onChange={(event) => onChange(event.target.value)}
        placeholder={field.placeholder}
        autoComplete={field.type === 'password' ? 'new-password' : undefined}
      />
    </label>
  );
}

function RemoteSelectInput({
  field,
  value,
  onChange,
  label,
  disabled = false,
}: {
  field: BaseModuleField;
  value: string;
  onChange: (value: string) => void;
  label: ReactNode;
  disabled?: boolean;
}) {
  const endpoint = field.optionsFrom ?? '';
  const relatedDefinition = getBaseModule(endpoint);
  const optionsQuery = useQuery(baseModuleOptionsQueryOptions(endpoint));
  const groupsQuery = useQuery(baseModuleListQueryOptions('account_groups'));
  const naturesQuery = useQuery(baseModuleListQueryOptions('account_natures'));
  const queryClient = useQueryClient();

  const [createOpen, setCreateOpen] = useState(false);
  const [createValues, setCreateValues] = useState<BaseModuleFormValues>(() =>
    relatedDefinition ? buildBaseModuleFormValues(relatedDefinition) : {}
  );
  const [createInitialValues, setCreateInitialValues] = useState<BaseModuleFormValues>(() =>
    relatedDefinition ? buildBaseModuleFormValues(relatedDefinition) : {}
  );
  const [createError, setCreateError] = useState('');

  const openCreateOption = (query: string) => {
    if (!relatedDefinition) return;
    const nextValues = buildBaseModuleFormValues(relatedDefinition);
    if (query.trim() && relatedDefinition.fields.some((f) => f.key === 'name')) {
      nextValues.name = query.trim();
    }
    setCreateValues(nextValues);
    setCreateInitialValues(nextValues);
    setCreateError('');
    setCreateOpen(true);
  };

  const createOptionMutation = useMutation({
    mutationFn: (payload: Record<string, unknown>) => erpApi.baseModules.create(endpoint, payload),
    onSuccess: async (created) => {
      await queryClient.invalidateQueries({ queryKey: ['erp', 'base-module-options', endpoint] });
      onChange(String(created.id));
      setCreateOpen(false);
      toast.success(`${relatedDefinition?.label ?? field.label} created.`);
    },
    onError: (error) => setCreateError(erpErrorMessage(error, 'Could not create option')),
  });

  function handleCreateSubmit(event: React.FormEvent) {
    event.preventDefault();
    if (!relatedDefinition) return;
    const result = parseBaseModuleForm(relatedDefinition, createValues, {
      editing: false,
      initialValues: createInitialValues,
    });
    if (!result.success) {
      setCreateError(result.error);
      return;
    }
    setCreateError('');
    createOptionMutation.mutate(result.payload);
  }

  const clearable = field.nullable === true || (!field.required && !field.requiredOnCreate);

  if (optionsQuery.isLoading) {
    return (
      <div style={fieldStyle}>
        {label}
        <SelectSheet
          value={value}
          onChange={onChange}
          title={`Select ${field.label.toLowerCase()}`}
          placeholder="Loading options…"
          options={[]}
          disabled={true}
        />
      </div>
    );
  }

  const options = optionsQuery.data ?? [];

  const optionList = [...options];
  if (value && !optionList.some((option) => option.value === value)) {
    optionList.unshift({ value, label: value });
  }

  return (
    <div style={fieldStyle}>
      {label}
      <SelectSheet
        value={value}
        onChange={onChange}
        title={`Select ${field.label.toLowerCase()}`}
        description={`Search ${field.label.toLowerCase()} options.`}
        placeholder="Select…"
        options={optionList}
        clearable={clearable}
        onCreate={openCreateOption}
        createLabel={`Add ${field.label.toLowerCase()}`}
        disabled={disabled}
      />
      {endpoint === 'account_groups' && value && (() => {
        const group = (groupsQuery.data ?? []).find((g: any) => String(g.id) === String(value)) as any;
        if (!group) return null;
        const parentId = group.parentId ?? group.parent_id;
        const parent = parentId ? (groupsQuery.data ?? []).find((g: any) => String(g.id) === String(parentId)) : null;
        const natureId = group.accountNatureId ?? group.account_nature_id;
        const nature = natureId ? (naturesQuery.data ?? []).find((n: any) => String(n.id) === String(natureId)) : null;
        return (
          <div style={{ fontSize: '0.8rem', color: 'var(--muted-foreground)', marginTop: '0.25rem' }}>
            {parent ? (
              <span>Parent: {parent.name ?? parentId} · </span>
            ) : null}
            <span>Nature: {nature?.name ?? natureId ?? '—'}</span>
          </div>
        );
      })()}
      {relatedDefinition && (
        <Modal isOpen={createOpen} onClose={() => setCreateOpen(false)} title={`Add ${singularLabel(relatedDefinition.label).toLowerCase()}`} description="Create a new option without leaving this form.">
          <form onSubmit={handleCreateSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
            <div style={formGridStyle}>
              {relatedDefinition.fields.map((f) => (
                <FieldInput
                  key={f.key}
                  field={f}
                  value={createValues[f.key] ?? (f.type === 'boolean' ? false : '')}
                  onChange={(val) => setCreateValues((cur) => {
                    const next = { ...cur, [f.key]: val };
                    return next;
                  })}
                  disabled={f.key === 'account_nature_id' && !!createValues['parent_id']}
                />
              ))}
            </div>
            {createError && (
              <div role="alert" style={{ color: 'var(--destructive)', fontSize: '0.875rem' }}>
                {createError}
              </div>
            )}
            <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
              <button type="button" style={secondaryButton} onClick={() => setCreateOpen(false)}>
                Cancel
              </button>
              <button type="submit" style={primaryButton} disabled={createOptionMutation.isPending}>
                {createOptionMutation.isPending ? 'Saving…' : 'Create'}
              </button>
            </div>
          </form>
        </Modal>
      )}
    </div>
  );
}

const headerStyle: CSSProperties = {
  display: 'flex',
  justifyContent: 'space-between',
  alignItems: 'flex-start',
  gap: '1rem',
  flexWrap: 'wrap',
};
const linkStyle: CSSProperties = { color: 'var(--primary)', fontSize: '0.875rem', textDecoration: 'none' };
const formGridStyle: CSSProperties = {
  display: 'grid',
  gridTemplateColumns: 'repeat(auto-fit, minmax(210px, 1fr))',
  gap: '0.75rem',
};
const fieldStyle: CSSProperties = { display: 'flex', flexDirection: 'column', gap: '0.3rem', fontSize: '0.875rem', color: 'var(--foreground)' };
const labelStyle: CSSProperties = { fontWeight: 600, fontSize: '0.8rem', color: 'var(--foreground)' };
const inputStyle: CSSProperties = {
  padding: '0.6rem 0.7rem',
  border: '1px solid var(--input)',
  borderRadius: '8px',
  fontSize: '0.875rem',
  background: 'var(--background)',
  color: 'var(--foreground)',
  width: '100%',
  boxSizing: 'border-box',
};
const secondaryButton: CSSProperties = {
  padding: '0.55rem 1rem',
  background: 'var(--background)',
  color: 'var(--foreground)',
  border: '1px solid var(--border)',
  borderRadius: '8px',
  cursor: 'pointer',
  fontSize: '0.875rem',
  fontWeight: 500,
  whiteSpace: 'nowrap',
};
const primaryButton: CSSProperties = {
  padding: '0.55rem 1rem',
  background: 'var(--primary)',
  color: 'var(--primary-foreground)',
  border: 'none',
  borderRadius: '8px',
  cursor: 'pointer',
  fontSize: '0.875rem',
  fontWeight: 600,
  whiteSpace: 'nowrap',
};
const smallButton: CSSProperties = {
  padding: '0.35rem 0.75rem',
  background: 'var(--primary)',
  color: 'var(--primary-foreground)',
  border: 'none',
  borderRadius: '6px',
  cursor: 'pointer',
  fontSize: '0.8rem',
  fontWeight: 500,
};
const dangerButton: CSSProperties = {
  padding: '0.35rem 0.75rem',
  background: 'var(--background)',
  color: 'var(--destructive)',
  border: '1px solid var(--destructive)',
  borderRadius: '6px',
  cursor: 'pointer',
  fontSize: '0.8rem',
  fontWeight: 500,
};


function VoucherTypeConfigPanel({ voucherTypeId }: { voucherTypeId: string }) {
  const configQuery = useQuery({
    queryKey: ['erp', 'voucher-type-config', voucherTypeId],
    queryFn: () => erpApi.baseModules.config('voucher_types', voucherTypeId),
    enabled: !!voucherTypeId && !!localStorage.getItem('token'),
  });

  const data = (configQuery.data ?? {}) as Record<string, unknown>;
  const voucherType = (data.voucherType ?? {}) as Record<string, unknown>;
  const group = (data.classificationGroup ?? {}) as Record<string, unknown>;
  const classes = (data.voucherClasses ?? []) as Record<string, unknown>[];
  const classifications = (data.availableClassifications ?? []) as Record<string, unknown>[];
  const defaultClassId = String(voucherType.default_class_id ?? classes.find((row) => row.is_default)?.id ?? '');

  return (
    <div className="rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-sm">
      <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Voucher setup</p>
      {configQuery.isLoading ? <p className="mt-2 text-xs text-muted-foreground">Loading configuration…</p> : null}
      {configQuery.isError ? <p className="mt-2 text-xs text-destructive">Could not load voucher configuration.</p> : null}
      {configQuery.data ? (
        <div className="mt-3 space-y-2 text-xs">
          <div className="flex justify-between gap-2">
            <span className="text-muted-foreground">Classification group</span>
            <span className="font-medium text-foreground">{String(group.name ?? '—')}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span className="text-muted-foreground">Classes</span>
            <span className="font-medium text-foreground">{classes.length}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span className="text-muted-foreground">Classifications</span>
            <span className="font-medium text-foreground">{classifications.length}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span className="text-muted-foreground">Capabilities</span>
            <span className="text-right font-medium text-foreground">
              {Array.isArray(voucherType.capabilities) ? voucherType.capabilities.join(', ') : String(voucherType.capabilities ?? '—')}
            </span>
          </div>
          {defaultClassId ? (
            <Link
              to="/erp/voucher-class-configuration"
              search={{ id: defaultClassId } as never}
              className="mt-2 inline-block rounded-lg border border-border px-2.5 py-1.5 font-medium text-foreground"
            >
              Open class configuration
            </Link>
          ) : null}
        </div>
      ) : null}
    </div>
  );
}
