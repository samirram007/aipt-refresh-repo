import { Link } from '@tanstack/react-router';
import type { Document, DocumentMeta } from '@aipt/shared';
import { StatusBadge } from '../../components/StatusBadge';
import { Spinner } from '../../components/Spinner';
import { DOCUMENT_STATUS_COLORS, downloadDocumentFile, formatDate, formatFileSize } from './helpers';

interface DocumentCardGridProps {
  documents: Document[];
  meta?: DocumentMeta;
  loading?: boolean;
  error?: string | null;
  onEdit: (document: Document) => void;
  onShare: (document: Document) => void;
  onDelete: (document: Document) => void;
}

export function DocumentCardGrid({
  documents,
  meta,
  loading = false,
  error = null,
  onEdit,
  onShare,
  onDelete,
}: DocumentCardGridProps) {
  if (loading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading documents…</p>
      </div>
    );
  }

  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#b91c1c', textAlign: 'center' }}>
        <p style={{ fontWeight: 600 }}>Could not load documents.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{error}</p>
      </div>
    );
  }

  if (documents.length === 0) {
    return (
      <div style={{ padding: '2.5rem 1rem', textAlign: 'center', border: '1px dashed #d1d5db', borderRadius: '10px', color: '#6b7280' }}>
        <p style={{ margin: 0, fontWeight: 600, color: '#111827' }}>No documents yet</p>
        <p style={{ margin: '0.35rem 0 0', fontSize: '0.875rem' }}>Create a document or adjust your filters.</p>
      </div>
    );
  }

  return (
    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(260px, 1fr))', gap: '0.9rem' }}>
      {documents.map((doc) => {
        const typeLabel = meta?.types.find((type) => type.value === doc.documentType)?.label ?? doc.documentType;
        const statusLabel = meta?.statuses.find((status) => status.value === doc.documentStatus)?.label ?? doc.documentStatus;
        return (
          <article
            key={doc.id}
            style={{
              border: '1px solid #e5e7eb',
              borderRadius: '10px',
              padding: '1rem',
              background: '#fff',
              display: 'flex',
              flexDirection: 'column',
              gap: '0.6rem',
              minHeight: 190,
            }}
          >
            <div style={{ display: 'flex', justifyContent: 'space-between', gap: '0.5rem', alignItems: 'flex-start' }}>
              <Link
                to="/documents/$documentId"
                params={{ documentId: doc.id }}
                style={{ color: '#1a237e', fontWeight: 700, textDecoration: 'none', fontSize: '0.95rem', wordBreak: 'break-word' }}
              >
                {doc.title}
              </Link>
              <StatusBadge variant={DOCUMENT_STATUS_COLORS[doc.documentStatus] ?? 'default'}>{statusLabel}</StatusBadge>
            </div>

            <div style={{ color: '#6b7280', fontSize: '0.78rem' }}>
              {typeLabel} · {doc.ownerName ?? doc.ownerId}
            </div>

            {doc.content ? (
              <p style={{ margin: 0, color: '#374151', fontSize: '0.82rem', lineHeight: 1.45, display: '-webkit-box', WebkitLineClamp: 3, WebkitBoxOrient: 'vertical', overflow: 'hidden' }}>
                {doc.content}
              </p>
            ) : (
              <p style={{ margin: 0, color: '#9ca3af', fontSize: '0.82rem' }}>No content preview.</p>
            )}

            <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.4rem', fontSize: '0.75rem', color: '#6b7280' }}>
              {doc.hasFile && <span>📎 {doc.fileName} ({formatFileSize(doc.fileSize)})</span>}
              {doc.link && <span>🔗 Link</span>}
              {doc.shares && doc.shares.length > 0 && <span>👥 {doc.shares.length} shared</span>}
            </div>

            <div style={{ color: '#9ca3af', fontSize: '0.72rem', marginTop: 'auto' }}>
              Updated {formatDate(doc.updatedAt)}
            </div>

            <div style={{ display: 'flex', gap: '0.35rem', flexWrap: 'wrap' }}>
              <button type="button" onClick={() => onEdit(doc)} style={btnSmall}>Edit</button>
              <button type="button" onClick={() => onShare(doc)} style={btnSmall}>Share</button>
              {doc.hasFile && (
                <button type="button" onClick={() => downloadDocumentFile(doc)} style={btnSmall}>Download</button>
              )}
              <button type="button" onClick={() => onDelete(doc)} style={btnDanger}>Delete</button>
            </div>
          </article>
        );
      })}
    </div>
  );
}

const btnSmall = { padding: '0.35rem 0.6rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer', fontSize: '0.75rem' } as const;
const btnDanger = { ...btnSmall, background: '#b91c1c' } as const;
