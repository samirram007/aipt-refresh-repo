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
        <p style={{ color: '#6b7280' }}>There is no base module with the key “{moduleKey}”.</p>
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
  const search = useSearch({ strict: false }) as { form?: string; id?: string };
  const listQuery = useQuery(baseModuleListQueryOptions(definition.key));
  const records = listQuery.data ?? [];

  const formMode = search.form === 'create' ? 'create' : search.form === 'edit' ? 'edit' : null;
  const editing = formMode === 'edit' ? records.find((r) => String(r.id) === String(search.id)) ?? null : null;

  const [values, setValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [initialValues, setInitialValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [formError, setFormError] = useState('');

  useEffect(() => {
    if (!formMode) return;
    const nextValues = editing
      ? buildBaseModuleFormValues(definition, editing)
      : buildBaseModuleFormValues(definition);
    setValues(nextValues);
    setInitialValues(nextValues);
    setFormError('');
  }, [formMode, editing?.id]);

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
    return (
      <div>
        <div style={headerStyle}>
          <div>
            <button type="button" style={linkStyle} onClick={closeForm}>
              ← Back to {definition.label.toLowerCase()}
            </button>
            <h2 style={{ margin: '0.25rem 0 0', fontSize: '1.25rem' }}>
              {formMode === 'edit' ? `Edit ${singularLabel(definition.label).toLowerCase()}` : `Add ${singularLabel(definition.label).toLowerCase()}`}
            </h2>
          </div>
        </div>

        <div style={{ marginTop: '1rem', maxWidth: '960px' }}>
          <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '1rem', padding: '1.25rem', border: '1px solid #e5e7eb', borderRadius: '8px', background: '#fff' }}>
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
            <div role="alert" style={{ color: '#b91c1c', fontSize: '0.875rem' }}>
              {formError}
            </div>
          )}

          <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
            <button type="button" style={secondaryButton} onClick={closeForm}>
              Cancel
            </button>
            <button type="submit" style={primaryButton} disabled={saving}>
              {saving ? 'Saving…' : formMode === 'edit' ? 'Save changes' : 'Create'}
            </button>
          </div>
        </form>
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
        <button type="button" style={primaryButton} onClick={openCreate}>
          + Add {singularLabel(definition.label).toLowerCase()}
        </button>
      </div>

      <div style={{ marginTop: '1rem' }}>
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
  if (field.type === 'hidden') {
    return null;
  }

  const label = (
    <span style={labelStyle}>
      {field.label}
      {(field.required || field.requiredOnCreate) && <span style={{ color: '#b91c1c' }}> *</span>}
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
          <span style={{ fontSize: '0.85rem', color: '#6b7280', flex: 1 }}>
            {value ? String(value) : 'No icon selected'}
          </span>
          <button type="button" style={smallButton} onClick={() => setIconPickerOpen(true)}>
            Choose icon
          </button>
        </div>

        <Modal isOpen={iconPickerOpen} onClose={() => setIconPickerOpen(false)} title="Select icon">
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
                    border: isSelected ? '1px solid #1a237e' : '1px solid #e5e7eb',
                    borderRadius: '6px',
                    background: isSelected ? '#eef2ff' : '#fff',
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

  if (options.length === 0) {
    return (
      <div style={fieldStyle}>
        {label}
        <input
          style={inputStyle}
          value={value}
          onChange={(event) => onChange(event.target.value)}
          placeholder={`${field.label} ID`}
        />
      </div>
    );
  }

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
          <div style={{ fontSize: '0.8rem', color: '#6b7280', marginTop: '0.25rem' }}>
            {parent ? (
              <span>Parent: {parent.name ?? parentId} · </span>
            ) : null}
            <span>Nature: {nature?.name ?? natureId ?? '—'}</span>
          </div>
        );
      })()}
      {relatedDefinition && (
        <Modal isOpen={createOpen} onClose={() => setCreateOpen(false)} title={`Add ${singularLabel(relatedDefinition.label).toLowerCase()}`}>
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
              <div role="alert" style={{ color: '#b91c1c', fontSize: '0.875rem' }}>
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
const fieldStyle: CSSProperties = { display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.875rem', color: '#374151' };
const labelStyle: CSSProperties = { fontWeight: 600, fontSize: '0.8rem', color: '#374151' };
const inputStyle: CSSProperties = {
  padding: '0.5rem',
  border: '1px solid #d1d5db',
  borderRadius: '4px',
  fontSize: '0.875rem',
  background: '#fff',
  color: '#111827',
  width: '100%',
  boxSizing: 'border-box',
};
const secondaryButton: CSSProperties = {
  padding: '0.5rem 1rem',
  background: '#fff',
  color: '#374151',
  border: '1px solid #d1d5db',
  borderRadius: '4px',
  cursor: 'pointer',
  fontSize: '0.875rem',
  whiteSpace: 'nowrap',
};
const primaryButton: CSSProperties = {
  padding: '0.5rem 1rem',
  background: 'var(--primary)',
  color: 'var(--primary-foreground)',
  border: 'none',
  borderRadius: '4px',
  cursor: 'pointer',
  fontSize: '0.875rem',
  whiteSpace: 'nowrap',
};
const smallButton: CSSProperties = {
  padding: '0.3rem 0.7rem',
  background: 'var(--primary)',
  color: 'var(--primary-foreground)',
  border: 'none',
  borderRadius: '4px',
  cursor: 'pointer',
  fontSize: '0.8rem',
};
const dangerButton: CSSProperties = {
  padding: '0.3rem 0.7rem',
  background: '#fff',
  color: '#dc2626',
  border: '1px solid #dc2626',
  borderRadius: '4px',
  cursor: 'pointer',
  fontSize: '0.8rem',
};
