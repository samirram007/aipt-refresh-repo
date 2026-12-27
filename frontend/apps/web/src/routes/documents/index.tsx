import { useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { API, SelectSheet, toast, type Document, type DocumentMeta } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { StatusBadge } from '../../components/StatusBadge'
import { DocumentFormModal } from '../../features/documents/DocumentFormModal'
import { ShareDocumentModal } from '../../features/documents/ShareDocumentModal'
import { documentMetaQueryOptions, documentsQueryOptions } from '../../features/documents/queries'
import { DOCUMENT_STATUS_COLORS, downloadDocumentFile, formatDate } from '../../features/documents/helpers'

export const Route = createFileRoute('/documents/')({
  component: DocumentsPage,
})

function apiErrorMessage(err: any): string {
  return err?.response?.data?.message ?? err?.message ?? 'Request failed.'
}

function DocumentsPage() {
  const queryClient = useQueryClient()
  const [search, setSearch] = useState('')
  const [typeFilter, setTypeFilter] = useState('')
  const [statusFilter, setStatusFilter] = useState('')
  const [page, setPage] = useState(1)
  const [formOpen, setFormOpen] = useState(false)
  const [editing, setEditing] = useState<Document | null>(null)
  const [shareDoc, setShareDoc] = useState<Document | null>(null)

  const { data, isLoading, error } = useQuery(
    documentsQueryOptions({
      search: search || undefined,
      documentType: typeFilter || undefined,
      documentStatus: statusFilter || undefined,
      page,
      perPage: 10,
    }),
  )
  const { data: metaData } = useQuery(documentMetaQueryOptions())
  const meta: DocumentMeta | undefined = metaData?.data
  const documents: Document[] = data?.data ?? []
  const listMeta = data?.meta

  const deleteMutation = useMutation({
    mutationFn: (id: string) => API.documents.remove(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['documents'] })
      toast.success('Document deleted')
    },
    onError: (err) => toast.error('Delete failed', apiErrorMessage(err)),
  })

  const openCreate = () => {
    setEditing(null)
    setFormOpen(true)
  }

  const openEdit = (doc: Document) => {
    setEditing(doc)
    setFormOpen(true)
  }

  const handleDelete = (doc: Document) => {
    if (window.confirm(`Delete “${doc.title}”?`)) {
      deleteMutation.mutate(doc.id)
    }
  }

  const resetFilters = () => {
    setSearch('')
    setTypeFilter('')
    setStatusFilter('')
    setPage(1)
  }

  const columns = [
    {
      key: 'title',
      label: 'Title',
      sortable: true,
      render: (value: string, row: Document) => (
        <Link
          to="/documents/$documentId"
          params={{ documentId: row.id }}
          style={{ color: '#1a237e', fontWeight: 600, textDecoration: 'none' }}
        >
          {value}
        </Link>
      ),
    },
    {
      key: 'documentType',
      label: 'Type',
      sortable: true,
      render: (value: string) => meta?.types.find((t) => t.value === value)?.label ?? value,
    },
    {
      key: 'documentStatus',
      label: 'Status',
      sortable: true,
      render: (value: string) => (
        <StatusBadge variant={DOCUMENT_STATUS_COLORS[value] ?? 'default'}>
          {meta?.statuses.find((s) => s.value === value)?.label ?? value}
        </StatusBadge>
      ),
    },
    {
      key: 'ownerName',
      label: 'Owner',
      render: (value: string | null) => value ?? '—',
    },
    {
      key: 'fileName',
      label: 'File / Link',
      render: (value: string | null, row: Document) => value ?? (row.link ? 'External link' : '—'),
    },
    {
      key: 'updatedAt',
      label: 'Updated',
      sortable: true,
      render: (value: string | null) => formatDate(value),
    },
    {
      key: 'actions',
      label: 'Actions',
      render: (_: unknown, row: Document) => (
        <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
          <button type="button" onClick={() => openEdit(row)} style={btnSmall}>
            Edit
          </button>
          <button type="button" onClick={() => setShareDoc(row)} style={btnSmall}>
            Share
          </button>
          {row.hasFile && (
            <button type="button" onClick={() => downloadDocumentFile(row)} style={btnSmall}>
              Download
            </button>
          )}
          <button type="button" onClick={() => handleDelete(row)} style={btnDanger}>
            Delete
          </button>
        </div>
      ),
    },
  ]

  const typeOptions = [
    { value: '', label: 'All types' },
    ...(meta?.types ?? []).map((type) => ({ value: type.value, label: type.label })),
  ]
  const statusOptions = [
    { value: '', label: 'All statuses' },
    ...(meta?.statuses ?? []).map((status) => ({ value: status.value, label: status.label })),
  ]

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem', flexWrap: 'wrap', gap: '0.75rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Documents</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>
            Store, share and track organization documents
          </p>
        </div>
        <button type="button" onClick={openCreate} style={btn}>
          + New Document
        </button>
      </div>

      <div style={{ display: 'flex', gap: '0.75rem', flexWrap: 'wrap', alignItems: 'center', marginBottom: '1rem' }}>
        <input
          type="search"
          placeholder="Search title or content…"
          value={search}
          onChange={(e) => {
            setSearch(e.target.value)
            setPage(1)
          }}
          style={{ ...fieldStyle, width: 'min(280px, 100%)' }}
        />
        <div style={{ width: 170 }}>
          <SelectSheet
            value={typeFilter}
            onChange={(value) => {
              setTypeFilter(value)
              setPage(1)
            }}
            title="Filter by type"
            options={typeOptions}
            placeholder="All types"
          />
        </div>
        <div style={{ width: 170 }}>
          <SelectSheet
            value={statusFilter}
            onChange={(value) => {
              setStatusFilter(value)
              setPage(1)
            }}
            title="Filter by status"
            options={statusOptions}
            placeholder="All statuses"
          />
        </div>
        {(search || typeFilter || statusFilter) && (
          <button type="button" onClick={resetFilters} style={btnSecondary}>
            Clear
          </button>
        )}
      </div>

      <DataTable
        columns={columns as any}
        data={documents as any}
        loading={isLoading}
        error={error ? apiErrorMessage(error) : null}
        emptyTitle="No documents yet"
        emptyDescription="Create a document or adjust your filters."
        pageSize={10}
      />

      {listMeta && listMeta.lastPage > 1 && (
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem', marginTop: '0.75rem', fontSize: '0.875rem' }}>
          <button
            type="button"
            disabled={listMeta.currentPage <= 1}
            onClick={() => setPage((current) => Math.max(1, current - 1))}
            style={btnSecondary}
          >
            Prev
          </button>
          <span>
            Page {listMeta.currentPage} of {listMeta.lastPage} ({listMeta.total} total)
          </span>
          <button
            type="button"
            disabled={listMeta.currentPage >= listMeta.lastPage}
            onClick={() => setPage((current) => current + 1)}
            style={btnSecondary}
          >
            Next
          </button>
        </div>
      )}

      {formOpen && (
        <DocumentFormModal
          key={editing?.id ?? 'new'}
          isOpen={formOpen}
          onClose={() => setFormOpen(false)}
          document={editing}
          meta={meta}
        />
      )}

      {shareDoc && (
        <ShareDocumentModal
          isOpen={!!shareDoc}
          onClose={() => setShareDoc(null)}
          documentId={shareDoc.id}
          documentTitle={shareDoc.title}
        />
      )}
    </div>
  )
}

const fieldStyle = { padding: '0.5rem', border: '1px solid #d1d5db', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
const btnSecondary = { ...btn, background: '#e5e7eb', color: '#111827' } as const
const btnSmall = { ...btn, padding: '0.35rem 0.6rem', fontSize: '0.75rem' } as const
const btnDanger = { ...btnSmall, background: '#b91c1c' } as const
