import { useState } from 'react';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useForm } from '@tanstack/react-form';
import { API, DocumentSchema, Modal, SelectSheet, toast, type Document, type DocumentMeta } from '@aipt/shared';
import { DocumentPickerModal } from './DocumentPickerModal';

interface DocumentFormModalProps {
  isOpen: boolean;
  onClose: () => void;
  document?: Document | null;
  meta?: DocumentMeta;
}

function apiErrorMessage(err: any): string {
  const data = err?.response?.data;
  if (data?.errors && typeof data.errors === 'object') {
    const first = Object.values(data.errors)[0];
    if (Array.isArray(first) && first.length) return String(first[0]);
  }
  return data?.message ?? 'Something went wrong.';
}

export function DocumentFormModal({ isOpen, onClose, document, meta }: DocumentFormModalProps) {
  const queryClient = useQueryClient();
  const [file, setFile] = useState<File | null>(null);
  const [pickerOpen, setPickerOpen] = useState(false);
  const [serverError, setServerError] = useState('');

  const currentStatus = document?.documentStatus ?? 'draft';
  const allowedStatuses = document
    ? [currentStatus, ...(meta?.transitions?.[currentStatus] ?? [])]
    : ['draft'];
  const statusOptions = Array.from(new Set(allowedStatuses)).map((value) => ({
    value,
    label: meta?.statuses.find((status) => status.value === value)?.label ?? value.replace('_', ' '),
  }));
  const typeOptions = (meta?.types ?? [{ value: 'general', label: 'General' }]).map((type) => ({
    value: type.value,
    label: type.label,
  }));

  const mutation = useMutation({
    mutationFn: ({ values, selectedFile }: { values: any; selectedFile: File | null }) => {
      const payload = {
        title: values.title,
        content: values.content || null,
        documentType: values.documentType,
        documentStatus: document ? values.documentStatus : 'draft',
        link: values.link || null,
      };
      if (document) {
        return API.documents.update(document.id, payload, selectedFile);
      }
      return API.documents.create(payload, selectedFile);
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['documents'] });
      toast.success(document ? 'Document updated' : 'Document created');
      setFile(null);
      setServerError('');
      onClose();
    },
    onError: (err) => setServerError(apiErrorMessage(err)),
  });

  const form: any = useForm({
    defaultValues: {
      title: document?.title ?? '',
      content: document?.content ?? '',
      documentType: document?.documentType ?? 'general',
      documentStatus: currentStatus,
      link: document?.link ?? '',
    },
    validators: {
      onChange: DocumentSchema as any,
      onSubmit: DocumentSchema as any,
    },
    onSubmit: async ({ value }: any) => {
      setServerError('');
      mutation.mutate({ values: value, selectedFile: file });
    },
  });

  const textField = (f: any, type = 'text', placeholder = '') => (
    <input
      type={type}
      placeholder={placeholder}
      value={f.state.value ?? ''}
      onBlur={f.handleBlur}
      onChange={(e) => f.handleChange(e.target.value)}
      style={fieldStyle}
    />
  );

  return (
    <Modal isOpen={isOpen} onClose={onClose} title={document ? 'Edit Document' : 'New Document'}>
      <form
        onSubmit={(e) => {
          e.preventDefault();
          form.handleSubmit();
        }}
        style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}
      >
        <form.Field name="title">
          {(f: any) => (
            <div style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem' }}>
              {textField(f, 'text', 'Document title')}
              {f.state.meta.errors?.length > 0 && (
                <span style={errorStyle}>{String(f.state.meta.errors[0]?.message ?? f.state.meta.errors[0])}</span>
              )}
            </div>
          )}
        </form.Field>

        <div style={row}>
          <form.Field name="documentType">
            {(f: any) => (
              <SelectSheet
                value={f.state.value}
                onChange={(value) => f.handleChange(value)}
                title="Document type"
                options={typeOptions}
                placeholder="Select type"
              />
            )}
          </form.Field>
          <form.Field name="documentStatus">
            {(f: any) => (
              <SelectSheet
                value={f.state.value}
                onChange={(value) => f.handleChange(value)}
                title="Document status"
                options={statusOptions}
                placeholder="Select status"
                disabled={!document}
              />
            )}
          </form.Field>
        </div>

        <form.Field name="link">
          {(f: any) => textField(f, 'url', 'External link (optional)')}
        </form.Field>

        <form.Field name="content">
          {(f: any) => (
            <textarea
              placeholder="Content or notes (optional)"
              value={f.state.value ?? ''}
              onBlur={f.handleBlur}
              onChange={(e) => f.handleChange(e.target.value)}
              rows={5}
              style={{ ...fieldStyle, resize: 'vertical' }}
            />
          )}
        </form.Field>

        <div
          style={{ display: 'flex', flexDirection: 'column', gap: '0.4rem', padding: '0.6rem', border: '1px dashed var(--border)', borderRadius: '8px' }}
          onDragOver={(event) => event.preventDefault()}
          onDrop={(event) => {
            event.preventDefault();
            const dropped = event.dataTransfer.files?.[0];
            if (dropped) setFile(dropped);
          }}
        >
          <label style={{ fontSize: '0.8rem', color: '#4b5563' }}>
            {document?.fileName ? `Replace file (current: ${document.fileName})` : 'Attach file (optional)'}
          </label>
          <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.4rem', alignItems: 'center' }}>
            <label style={btnSecondary}>
              Browse computer
              <input
                type="file"
                style={{ display: 'none' }}
                onChange={(e) => setFile(e.target.files?.[0] ?? null)}
              />
            </label>
            <button type="button" style={btn} onClick={() => setPickerOpen(true)}>
              Pick from Documents
            </button>
            {file && (
              <span style={{ fontSize: '0.78rem', color: '#111827' }}>
                {file.name} ({Math.max(1, Math.round(file.size / 1024))} KB)
              </span>
            )}
          </div>
          <span style={{ fontSize: '0.75rem', color: '#6b7280' }}>
            Drag and drop a file here, browse this computer, or reuse a stored document file. Max 20 MB.
          </span>
        </div>

        {serverError && <div style={{ color: '#b91c1c', fontSize: '0.875rem' }}>{serverError}</div>}

        <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.5rem', marginTop: '0.25rem' }}>
          <button type="button" onClick={onClose} style={btnSecondary}>
            Cancel
          </button>
          <button type="submit" disabled={mutation.isPending} style={btn}>
            {mutation.isPending ? 'Saving…' : document ? 'Save Changes' : 'Create Document'}
          </button>
        </div>
      </form>
      <DocumentPickerModal
        isOpen={pickerOpen}
        onClose={() => setPickerOpen(false)}
        onPickFile={(pickedFile, source) => {
          setFile(pickedFile)
          if (source) {
            form.setFieldValue('title', form.state.values.title || source.title)
            form.setFieldValue('documentType', form.state.values.documentType || source.documentType)
          }
        }}
      />
    </Modal>
  );
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const;
const fieldStyle = { padding: '0.5rem', border: '1px solid #d1d5db', borderRadius: '4px', width: '100%' } as const;
const errorStyle = { color: '#b91c1c', fontSize: '0.75rem' } as const;
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const;
const btnSecondary = { ...btn, background: '#e5e7eb', color: '#111827' } as const;
