import { createFileRoute, Link } from '@tanstack/react-router';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useEffect, useMemo, useState } from 'react';
import { api } from '@aipt/shared';

export const Route = createFileRoute('/erp/voucher-class-configuration')({
  component: VoucherClassConfigurationPage,
  validateSearch: (search: Record<string, unknown>) => ({
    id: typeof search.id === 'string' ? search.id : undefined,
  }),
});

interface VersionRow {
  id: string;
  version: number;
  status: string;
  validation_errors?: string[] | Record<string, unknown>[];
  published_at?: string | null;
}

function unwrap(response: { data?: { data?: unknown } }): any {
  return response.data?.data ?? response.data;
}

function VoucherClassConfigurationPage() {
  const search = Route.useSearch();
  const classId = search.id ?? '';
  const queryClient = useQueryClient();
  const [text, setText] = useState('');
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');

  const classQuery = useQuery({
    queryKey: ['voucher-class', classId],
    enabled: !!classId,
    queryFn: async () => unwrap(await api.get(`/voucher-config/classes/${classId}`)) as Record<string, unknown>,
  });

  const configurationQuery = useQuery({
    queryKey: ['voucher-class-configuration', classId],
    enabled: !!classId,
    queryFn: async () => unwrap(await api.get(`/voucher-config/classes/${classId}/configuration`, { params: { draft: 1 } })),
  });

  const versionsQuery = useQuery({
    queryKey: ['voucher-class-versions', classId],
    enabled: !!classId,
    queryFn: async () => unwrap(await api.get(`/voucher-config/classes/${classId}/versions`)) as VersionRow[],
  });

  useEffect(() => {
    const configuration = configurationQuery.data?.configuration ?? configurationQuery.data;
    if (configuration) {
      setText(JSON.stringify(configuration, null, 2));
    }
  }, [configurationQuery.data]);

  const versions = versionsQuery.data ?? [];
  const editableVersion = useMemo(
    () => versions.find((version) => version.status === 'draft' || version.status === 'validated') ?? null,
    [versions],
  );

  const invalidate = () => {
    queryClient.invalidateQueries({ queryKey: ['voucher-class'] });
    queryClient.invalidateQueries({ queryKey: ['voucher-class-configuration', classId] });
    queryClient.invalidateQueries({ queryKey: ['voucher-class-versions', classId] });
    queryClient.invalidateQueries({ queryKey: ['erp', 'voucher-type-config'] });
  };

  const saveMutation = useMutation({
    mutationFn: async () => {
      let parsed: unknown;
      try {
        parsed = JSON.parse(text);
      } catch {
        throw new Error('Configuration must be valid JSON.');
      }
      return unwrap(await api.put(`/voucher-config/classes/${classId}/configuration`, { configuration: parsed })) as VersionRow;
    },
    onSuccess: (version) => {
      invalidate();
      setError('');
      setNotice(`Draft version ${version?.version ?? ''} saved.`);
    },
    onError: (err: any) => {
      setNotice('');
      setError(err?.response?.data?.message ?? err?.message ?? 'Could not save configuration.');
    },
  });

  const validateMutation = useMutation({
    mutationFn: async (versionId: string) => unwrap(await api.post(`/voucher-config/versions/${versionId}/validate`)) as VersionRow,
    onSuccess: (version) => {
      invalidate();
      setError('');
      setNotice(
        version?.validation_errors && version.validation_errors.length
          ? `Validation failed with ${version.validation_errors.length} error(s).`
          : `Version ${version?.version ?? ''} validated.`,
      );
    },
    onError: (err: any) => {
      setNotice('');
      setError(err?.response?.data?.message ?? err?.message ?? 'Could not validate configuration.');
    },
  });

  const publishMutation = useMutation({
    mutationFn: async (versionId: string) => unwrap(await api.post(`/voucher-config/versions/${versionId}/publish`)) as VersionRow,
    onSuccess: (version) => {
      invalidate();
      setError('');
      setNotice(`Version ${version?.version ?? ''} published.`);
    },
    onError: (err: any) => {
      setNotice('');
      setError(err?.response?.data?.message ?? err?.message ?? 'Could not publish configuration.');
    },
  });

  if (!classId) {
    return <div style={{ padding: 24 }}>Missing class id. Open this page from a voucher type.</div>;
  }

  const latestVersion = versions[0];
  const validationErrors = editableVersion?.validation_errors ?? latestVersion?.validation_errors ?? [];

  return (
    <div style={{ padding: 24, maxWidth: 980 }}>
      <Link to="/erp/base/$module" params={{ module: 'voucher_types' }} style={{ fontSize: '0.85rem' }}>
        ← Voucher types
      </Link>
      <h2 style={{ margin: '0.4rem 0 4px' }}>Voucher class configuration</h2>
      <p style={{ margin: '0 0 12px', color: 'var(--muted-foreground)' }}>
        {classQuery.data
          ? `${String(classQuery.data.name ?? '')} (${String(classQuery.data.code ?? '')}) — ${classQuery.data.status ?? 'active'}`
          : 'Loading class…'}
      </p>

      {configurationQuery.isLoading ? <p>Loading configuration…</p> : null}
      {configurationQuery.isError ? (
        <p style={{ color: 'var(--destructive)' }}>
          {(configurationQuery.error as Error)?.message ?? 'Could not load configuration.'}
        </p>
      ) : null}

      <textarea
        value={text}
        onChange={(event) => setText(event.target.value)}
        spellCheck={false}
        style={{ width: '100%', minHeight: 420, fontFamily: 'monospace', fontSize: 13, padding: 12 }}
      />

      {error ? <p role="alert" style={{ color: 'var(--destructive)', marginTop: 8 }}>{error}</p> : null}
      {notice ? <p style={{ marginTop: 8 }}>{notice}</p> : null}

      <div style={{ display: 'flex', gap: 8, marginTop: 12, flexWrap: 'wrap' }}>
        <button type="button" onClick={() => saveMutation.mutate()} disabled={saveMutation.isPending} style={buttonStyle}>
          {saveMutation.isPending ? 'Saving…' : 'Save draft'}
        </button>
        <button
          type="button"
          onClick={() => editableVersion && validateMutation.mutate(editableVersion.id)}
          disabled={!editableVersion || validateMutation.isPending}
          style={buttonStyle}
        >
          {validateMutation.isPending ? 'Validating…' : 'Validate'}
        </button>
        <button
          type="button"
          onClick={() => editableVersion && publishMutation.mutate(editableVersion.id)}
          disabled={!editableVersion || editableVersion.status !== 'validated' || publishMutation.isPending}
          style={buttonStyle}
        >
          {publishMutation.isPending ? 'Publishing…' : 'Publish'}
        </button>
      </div>

      {Array.isArray(validationErrors) && validationErrors.length > 0 ? (
        <div style={{ marginTop: 12, color: 'var(--destructive)' }}>
          <strong style={{ fontSize: '0.85rem' }}>Validation errors</strong>
          <ul style={{ margin: '4px 0 0 18px', fontSize: '0.8rem' }}>
            {validationErrors.map((item, index) => (
              <li key={index}>{typeof item === 'string' ? item : JSON.stringify(item)}</li>
            ))}
          </ul>
        </div>
      ) : null}

      <h3 style={{ marginTop: 24, fontSize: '1rem' }}>Versions</h3>
      {versionsQuery.isLoading ? <p>Loading versions…</p> : null}
      <table style={{ width: '100%', borderCollapse: 'collapse', marginTop: 8 }}>
        <thead>
          <tr>
            <th style={thStyle}>Version</th>
            <th style={thStyle}>Status</th>
            <th style={thStyle}>Published at</th>
          </tr>
        </thead>
        <tbody>
          {versions.map((version) => (
            <tr key={version.id}>
              <td style={tdStyle}>{version.version}</td>
              <td style={tdStyle}>{version.status}</td>
              <td style={tdStyle}>{version.published_at ? String(version.published_at).slice(0, 19).replace('T', ' ') : '—'}</td>
            </tr>
          ))}
          {!versionsQuery.isLoading && versions.length === 0 ? (
            <tr>
              <td colSpan={3} style={tdStyle}>No versions yet. Save a draft to create the first version.</td>
            </tr>
          ) : null}
        </tbody>
      </table>
    </div>
  );
}

const buttonStyle = { padding: '8px 16px', borderRadius: 8, border: '1px solid var(--border)', background: 'var(--primary)', color: 'var(--primary-foreground)', cursor: 'pointer', fontWeight: 600 };
const thStyle = { textAlign: 'left' as const, padding: 8, borderBottom: '1px solid var(--border)', fontSize: '0.8rem', color: 'var(--muted-foreground)' };
const tdStyle = { padding: 8, borderBottom: '1px solid var(--border)', fontSize: '0.85rem' };
