import { useState } from 'react'
import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { API, toast } from '@aipt/shared'
import { StatusBadge } from '../../components/StatusBadge'
import { Spinner } from '../../components/Spinner'
import { DocumentFormModal } from '../../features/documents/DocumentFormModal'
import { ShareDocumentModal } from '../../features/documents/ShareDocumentModal'
import { documentMetaQueryOptions, documentQueryOptions } from '../../features/documents/queries'
import {
  DOCUMENT_STATUS_COLORS,
  downloadDocumentFile,
  formatDate,
  formatFileSize,
} from '../../features/documents/helpers'

export const Route = createFileRoute('/documents/$documentId')({
  component: DocumentDetailPage,
})

function apiErrorMessage(err: any): string {
  return err?.response?.data?.message ?? err?.message ?? 'Request failed.'
}

function DocumentDetailPage() {
  const { documentId } = Route.useParams()
  const navigate = useNavigate()
  const queryClient = useQueryClient()
  const [shareOpen, setShareOpen] = useState(false)
  const [editOpen, setEditOpen] = useState(false)

  const { data, isLoading, error } = useQuery(documentQueryOptions(documentId))
  const { data: metaData } = useQuery(documentMetaQueryOptions())
  const document = data?.data
  const meta = metaData?.data

  const statusMutation = useMutation({
    mutationFn: (nextStatus: string) => API.documents.changeStatus(documentId, nextStatus),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['documents'] })
      toast.success('Status updated')
    },
    onError: (err) => toast.error('Status update failed', apiErrorMessage(err)),
  })

  const deleteMutation = useMutation({
    mutationFn: () => API.documents.remove(documentId),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['documents'] })
      toast.success('Document deleted')
      navigate({ to: '/documents' })
    },
    onError: (err) => toast.error('Delete failed', apiErrorMessage(err)),
  })

  if (isLoading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading document…</p>
      </div>
    )
  }

  if (error || !document) {
    return (
      <div style={{ padding: '2rem' }}>
        <Link to="/documents" style={linkStyle}>
          ← Back to documents
        </Link>
        <div style={{ marginTop: '1rem', padding: '2rem', color: '#b91c1c', textAlign: 'center' }}>
          <p>Document not found or you do not have access.</p>
          {error && <p style={{ fontSize: '0.875rem' }}>{apiErrorMessage(error)}</p>}
        </div>
      </div>
    )
  }

  const typeLabel = meta?.types.find((type) => type.value === document.documentType)?.label ?? document.documentType
  const statusLabel = meta?.statuses.find((status) => status.value === document.documentStatus)?.label ?? document.documentStatus
  const transitions = meta?.transitions?.[document.documentStatus] ?? []
  const shares = document.shares ?? []

  const handleDelete = () => {
    if (window.confirm(`Delete “${document.title}”?`)) {
      deleteMutation.mutate()
    }
  }

  return (
    <div style={{ padding: '1.5rem', maxWidth: 960 }}>
      <Link to="/documents" style={linkStyle}>
        ← Back to documents
      </Link>

      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', gap: '1rem', marginTop: '1rem', flexWrap: 'wrap' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.4rem' }}>{document.title}</h1>
          <div style={{ display: 'flex', gap: '0.5rem', alignItems: 'center', marginTop: '0.5rem', flexWrap: 'wrap' }}>
            <StatusBadge variant={DOCUMENT_STATUS_COLORS[document.documentStatus] ?? 'default'}>
              {statusLabel}
            </StatusBadge>
            <span style={{ color: '#6b7280', fontSize: '0.85rem' }}>{typeLabel}</span>
          </div>
        </div>
        <div style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap' }}>
          {document.hasFile && (
            <button type="button" onClick={() => downloadDocumentFile(document)} style={btn}>
              Download
            </button>
          )}
          <button type="button" onClick={() => setEditOpen(true)} style={btn}>
            Edit
          </button>
          <button type="button" onClick={() => setShareOpen(true)} style={btn}>
            Share
          </button>
          <button type="button" onClick={handleDelete} disabled={deleteMutation.isPending} style={btnDanger}>
            Delete
          </button>
        </div>
      </div>

      <div style={panelStyle}>
        <div style={metaGrid}>
          <div><span style={metaLabel}>Owner</span><div>{document.ownerName ?? document.ownerId}</div></div>
          <div><span style={metaLabel}>Created</span><div>{formatDate(document.createdAt)}</div></div>
          <div><span style={metaLabel}>Updated</span><div>{formatDate(document.updatedAt)}</div></div>
          <div><span style={metaLabel}>Company</span><div>{document.companyId ?? '—'}</div></div>
          <div><span style={metaLabel}>Voucher</span><div>{document.voucherId ?? '—'}</div></div>
          <div><span style={metaLabel}>Fiscal Year</span><div>{document.fiscalYearId ?? '—'}</div></div>
        </div>
      </div>

      {transitions.length > 0 && (
        <div style={{ marginTop: '1rem' }}>
          <span style={metaLabel}>Move status to</span>
          <div style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap', marginTop: '0.35rem' }}>
            {transitions.map((nextStatus: string) => (
              <button
                key={nextStatus}
                type="button"
                onClick={() => statusMutation.mutate(nextStatus)}
                disabled={statusMutation.isPending}
                style={btnSecondary}
              >
                {meta?.statuses.find((status) => status.value === nextStatus)?.label ?? nextStatus.replace('_', ' ')}
              </button>
            ))}
          </div>
        </div>
      )}

      <div style={{ display: 'grid', gridTemplateColumns: '2fr 1fr', gap: '1rem', marginTop: '1rem' }} className="document-detail-grid">
        <div>
          <h2 style={sectionTitle}>Content</h2>
          <div style={panelStyle}>
            {document.content ? (
              <div style={{ whiteSpace: 'pre-wrap', lineHeight: 1.5 }}>{document.content}</div>
            ) : (
              <span style={{ color: '#6b7280' }}>No content.</span>
            )}
          </div>

          {document.link && (
            <>
              <h2 style={sectionTitle}>External link</h2>
              <div style={panelStyle}>
                <a href={document.link} target="_blank" rel="noreferrer" style={linkStyle}>
                  {document.link}
                </a>
              </div>
            </>
          )}
        </div>

        <div>
          <h2 style={sectionTitle}>Attachment</h2>
          <div style={panelStyle}>
            {document.hasFile ? (
              <div>
                <div style={{ fontWeight: 600, wordBreak: 'break-word' }}>{document.fileName}</div>
                <div style={{ color: '#6b7280', fontSize: '0.8rem', marginTop: '0.2rem' }}>
                  {formatFileSize(document.fileSize)}{document.mimeType ? ` · ${document.mimeType}` : ''}
                </div>
                <button type="button" onClick={() => downloadDocumentFile(document)} style={{ ...btn, marginTop: '0.75rem' }}>
                  Download file
                </button>
              </div>
            ) : (
              <span style={{ color: '#6b7280' }}>No file attached.</span>
            )}
          </div>

          <h2 style={sectionTitle}>Shared with</h2>
          <div style={panelStyle}>
            {shares.length === 0 ? (
              <span style={{ color: '#6b7280' }}>Not shared with anyone.</span>
            ) : (
              <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
                {shares.map((share) => (
                  <div key={share.id}>
                    <div style={{ fontWeight: 600, fontSize: '0.875rem' }}>{share.userName ?? share.userId}</div>
                    <div style={{ color: '#6b7280', fontSize: '0.75rem' }}>
                      {share.userEmail ?? ''} · {share.accessLevel}
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>

      {editOpen && (
        <DocumentFormModal
          key={document.id}
          isOpen={editOpen}
          onClose={() => setEditOpen(false)}
          document={document}
          meta={meta}
        />
      )}

      {shareOpen && (
        <ShareDocumentModal
          isOpen={shareOpen}
          onClose={() => setShareOpen(false)}
          documentId={document.id}
          documentTitle={document.title}
        />
      )}
    </div>
  )
}

const linkStyle = { color: '#1a237e', textDecoration: 'none', fontSize: '0.875rem', fontWeight: 600 } as const
const panelStyle = { padding: '1rem', border: '1px solid #e5e7eb', borderRadius: '8px', background: '#fff', marginTop: '0.5rem' } as const
const metaGrid = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(160px, 1fr))', gap: '0.75rem', fontSize: '0.875rem' } as const
const metaLabel = { display: 'block', color: '#6b7280', fontSize: '0.75rem', textTransform: 'uppercase', letterSpacing: '0.04em', marginBottom: '0.2rem' } as const
const sectionTitle = { margin: '1rem 0 0.25rem', fontSize: '0.95rem' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
const btnSecondary = { ...btn, background: '#e5e7eb', color: '#111827', fontSize: '0.85rem' } as const
const btnDanger = { ...btn, background: '#b91c1c' } as const
