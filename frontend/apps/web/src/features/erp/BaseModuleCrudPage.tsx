import type { CSSProperties, ReactNode } from 'react';
import { useState } from 'react';
import { Link } from '@tanstack/react-router';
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
  const listQuery = useQuery(baseModuleListQueryOptions(definition.key));
  const records = listQuery.data ?? [];

  const [modalOpen, setModalOpen] = useState(false);
  const [editing, setEditing] = useState<BaseModuleRecord | null>(null);
  const [values, setValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [initialValues, setInitialValues] = useState<BaseModuleFormValues>(() => buildBaseModuleFormValues(definition));
  const [formError, setFormError] = useState('');

  const invalidate = () => queryClient.invalidateQueries({ queryKey: ['erp'] });

  const createMutation = useMutation({
    mutationFn: (payload: Record<string, unknown>) => erpApi.baseModules.create(definition.key, payload),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${definition.label} record created.`);
      closeModal();
    },
    onError: (error) => setFormError(erpErrorMessage(error, `Could not create ${singularLabel(definition.label).toLowerCase()}.`)),
  });

  const updateMutation = useMutation({
    mutationFn: ({ id, payload }: { id: string; payload: Record<string, unknown> }) =>
      erpApi.baseModules.update(definition.key, id, payload),
    onSuccess: async () => {
      await invalidate();
      toast.success(`${definition.label} record updated.`);
      closeModal();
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
    const nextValues = buildBaseModuleFormValues(definition);
    setEditing(null);
    setValues(nextValues);
    setInitialValues(nextValues);
    setFormError('');
    setModalOpen(true);
  }

  function openEdit(record: BaseModuleRecord) {
    const nextValues = buildBaseModuleFormValues(definition, record);
    setEditing(record);
    setValues(nextValues);
    setInitialValues(nextValues);
    setFormError('');
    setModalOpen(true);
  }

  function closeModal() {
    setModalOpen(false);
    setEditing(null);
    setFormError('');
  }

  function handleChange(key: string, value: string | boolean) {
    setValues((current) => ({ ...current, [key]: value }));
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

      <Modal
        isOpen={modalOpen}
        onClose={closeModal}
        title={editing ? `Edit ${singularLabel(definition.label).toLowerCase()}` : `Add ${singularLabel(definition.label).toLowerCase()}`}
      >
        <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <div style={formGridStyle}>
            {definition.fields.map((field) => (
              <FieldInput
                key={field.key}
                field={field}
                value={values[field.key] ?? (field.type === 'boolean' ? false : '')}
                onChange={(value) => handleChange(field.key, value)}
              />
            ))}
          </div>

          {formError && (
            <div role="alert" style={{ color: '#b91c1c', fontSize: '0.875rem' }}>
              {formError}
            </div>
          )}

          <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.5rem' }}>
            <button type="submit" style={primaryButton} disabled={saving}>
              {saving ? 'Saving…' : editing ? 'Save changes' : 'Create'}
            </button>
          </div>
        </form>
      </Modal>
    </div>
  );
}

function FieldInput({
  field,
  value,
  onChange,
}: {
  field: BaseModuleField;
  value: string | boolean;
  onChange: (value: string | boolean) => void;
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

  if (field.type === 'boolean') {
    return (
      <label style={checkboxStyle}>
        <input type="checkbox" checked={value === true} onChange={(event) => onChange(event.target.checked)} />
        <span>{field.label}</span>
      </label>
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
}: {
  field: BaseModuleField;
  value: string;
  onChange: (value: string) => void;
  label: ReactNode;
}) {
  const endpoint = field.optionsFrom ?? '';
  const optionsQuery = useQuery(baseModuleOptionsQueryOptions(endpoint));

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
          disabled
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
      />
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
const checkboxStyle: CSSProperties = {
  display: 'flex',
  alignItems: 'center',
  gap: '0.5rem',
  fontSize: '0.875rem',
  color: '#374151',
  paddingTop: '1.1rem',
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
