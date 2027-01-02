import { useMemo, useRef, useState } from 'react'
import { useQuery } from '@tanstack/react-query'
import { Modal, getApiErrorMessage, toast, type Document } from '@aipt/shared'
import { documentMetaQueryOptions, documentsQueryOptions } from './queries'
import { downloadDocumentFile, formatDate, formatFileSize } from './helpers'

type PickMode = 'all' | 'images' | 'pdf' | 'office' | 'sheets' | 'other'

const QUICK_FILTERS: Array<{ key: PickMode; label: string }> = [
  { key: 'all', label: 'All files' },
  { key: 'images', label: 'Images' },
  { key: 'pdf', label: 'PDF documents' },
  { key: 'office', label: 'Word / text' },
  { key: 'sheets', label: 'Spreadsheets' },
  { key: 'other', label: 'Other files' },
]

function fileCategory(doc: Document): Exclude<PickMode, 'all'> {
  const mime = (doc.mimeType ?? '').toLowerCase()
  const name = (doc.fileName ?? doc.title ?? '').toLowerCase()
  if (mime.startsWith('image/') || /\.(png|jpe?g|gif|webp|bmp|svg)$/.test(name)) return 'images'
  if (mime === 'application/pdf' || name.endsWith('.pdf')) return 'pdf'
  if (mime.includes('sheet') || mime.includes('excel') || /\.(xlsx?|csv)$/.test(name)) return 'sheets'
  if (mime.startsWith('text/') || mime.includes('word') || mime.includes('document') || /\.(docx?|txt|md|rtf)$/.test(name)) return 'office'
  return 'other'
}

function fileIcon(category: Exclude<PickMode, 'all'>): string {
  if (category === 'images') return '🖼'
  if (category === 'pdf') return '🗎'
  if (category === 'sheets') return '▦'
  if (category === 'office') return '📄'
  return '📁'
}

interface DocumentPickerModalProps {
  isOpen: boolean
  onClose: () => void
  onPickFile: (file: File, source: Document | null) => void
  accept?: string
  title?: string
}

/**
 * Windows Explorer style file picker. It lists stored documents, filters them
 * like folders, and can also pick a new file from the computer.
 */
export function DocumentPickerModal({
  isOpen,
  onClose,
  onPickFile,
  accept,
  title = 'Pick a file',
}: DocumentPickerModalProps) {
  const [search, setSearch] = useState('')
  const [folder, setFolder] = useState<PickMode>('all')
  const [view, setView] = useState<'grid' | 'list'>('grid')
  const [sort, setSort] = useState('updatedAt:desc')
  const [selected, setSelected] = useState<Document | null>(null)
  const [busy, setBusy] = useState(false)
  const uploadRef = useRef<HTMLInputElement | null>(null)
  const [sortBy, sortDir] = sort.split(':') as [string, 'asc' | 'desc']

  const documentsQuery = useQuery({
    ...documentsQueryOptions({
      search: search.trim() || undefined,
      sortBy,
      sortDir,
      page: 1,
      perPage: 100,
    }),
    enabled: isOpen && typeof localStorage !== 'undefined' && !!localStorage.getItem('token'),
  })
  const { data: metaData } = useQuery({ ...documentMetaQueryOptions(), enabled: isOpen })

  const allDocuments = documentsQuery.data?.data ?? []
  const documents = useMemo(() => {
    if (folder === 'all') return allDocuments
    return allDocuments.filter((doc) => fileCategory(doc) === folder)
  }, [allDocuments, folder])

  const meta = metaData?.data

  const chooseStored = async (doc: Document) => {
    if (!doc.hasFile) {
      toast.error('No file in this document', 'This document has a link or notes only.')
      return
    }
    setBusy(true)
    try {
      const blob = await import('@aipt/shared').then(({ API }) => API.documents.download(doc.id))
      const file = new File([blob], doc.fileName ?? doc.title, { type: doc.mimeType ?? blob.type ?? 'application/octet-stream' })
      onPickFile(file, doc)
      toast.success('File selected', doc.fileName ?? doc.title)
      onClose()
    } catch (error) {
      toast.error('Could not use stored file', getApiErrorMessage(error))
    } finally {
      setBusy(false)
    }
  }

  return (
    <Modal isOpen={isOpen} onClose={onClose} title={title} description="Browse stored documents or pick a new file from this computer.">
      <div style={{ display: 'grid', gap: '0.6rem', minWidth: 0 }}>
        <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.4rem', alignItems: 'center' }}>
          <div style={{ fontSize: '0.78rem', color: 'var(--muted-foreground)', display: 'flex', gap: '0.25rem', alignItems: 'center' }}>
            <span>Documents</span>
            <span>›</span>
            <strong style={{ color: 'var(--foreground)' }}>{QUICK_FILTERS.find((item) => item.key === folder)?.label}</strong>
          </div>
          <div style={{ flex: 1 }} />
          <input
            style={inputCls}
            placeholder="Search files"
            value={search}
            onChange={(event) => setSearch(event.target.value)}
          />
          <select style={inputCls} value={sort} onChange={(event) => setSort(event.target.value)}>
            <option value="updatedAt:desc">Newest first</option>
            <option value="title:asc">Name A–Z</option>
            <option value="title:desc">Name Z–A</option>
            <option value="createdAt:desc">Created newest</option>
          </select>
          <button type="button" style={btnCls} onClick={() => setView(view === 'grid' ? 'list' : 'grid')}>
            {view === 'grid' ? 'List view' : 'Grid view'}
          </button>
          <button type="button" style={primaryBtn} onClick={() => uploadRef.current?.click()}>
            Upload from PC
          </button>
          <input
            ref={uploadRef}
            type="file"
            accept={accept}
            style={{ display: 'none' }}
            onChange={(event) => {
              const file = event.target.files?.[0]
              if (file) {
                onPickFile(file, null)
                toast.success('File selected', file.name)
                onClose()
              }
              event.target.value = ''
            }}
          />
        </div>

        <div style={{ display: 'grid', gridTemplateColumns: 'minmax(120px, 160px) minmax(0, 1fr)', gap: '0.6rem', minHeight: '300px', maxHeight: '52vh' }}>
          <aside style={{ border: '1px solid var(--border)', borderRadius: '8px', padding: '0.4rem', display: 'grid', alignContent: 'start', gap: '0.2rem' }}>
            {QUICK_FILTERS.map((item) => {
              const count = item.key === 'all' ? allDocuments.length : allDocuments.filter((doc) => fileCategory(doc) === item.key).length
              return (
                <button
                  key={item.key}
                  type="button"
                  onClick={() => {
                    setFolder(item.key)
                    setSelected(null)
                  }}
                  style={{
                    textAlign: 'left',
                    padding: '0.4rem 0.5rem',
                    borderRadius: '6px',
                    border: 'none',
                    cursor: 'pointer',
                    fontSize: '0.78rem',
                    background: folder === item.key ? 'var(--primary)' : 'transparent',
                    color: folder === item.key ? 'var(--primary-foreground)' : 'var(--foreground)',
                    display: 'flex',
                    justifyContent: 'space-between',
                    gap: '0.4rem',
                  }}
                >
                  <span>{item.label}</span>
                  <span style={{ opacity: 0.7 }}>{count}</span>
                </button>
              )
            })}
          </aside>

          <div style={{ border: '1px solid var(--border)', borderRadius: '8px', overflow: 'auto', padding: '0.5rem' }}>
            {documentsQuery.isLoading ? (
              <p style={mutedText}>Loading stored documents…</p>
            ) : documentsQuery.isError ? (
              <p style={{ ...mutedText, color: 'var(--destructive)' }}>{getApiErrorMessage(documentsQuery.error, 'Could not load documents.')}</p>
            ) : documents.length === 0 ? (
              <p style={mutedText}>No files in this folder. Use “Upload from PC” to add a new file.</p>
            ) : view === 'grid' ? (
              <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(118px, 1fr))', gap: '0.4rem' }}>
                {documents.map((doc) => {
                  const active = selected?.id === doc.id
                  const category = fileCategory(doc)
                  return (
                    <button
                      key={doc.id}
                      type="button"
                      onClick={() => setSelected(doc)}
                      onDoubleClick={() => void chooseStored(doc)}
                      style={{
                        textAlign: 'left',
                        padding: '0.5rem',
                        borderRadius: '6px',
                        border: `1px solid ${active ? 'var(--primary)' : 'transparent'}`,
                        background: active ? 'var(--muted)' : 'transparent',
                        cursor: 'pointer',
                        color: 'var(--foreground)',
                        display: 'grid',
                        gap: '0.25rem',
                      }}
                    >
                      <span style={{ fontSize: '1.4rem' }}>{fileIcon(category)}</span>
                      <span style={{ fontSize: '0.76rem', fontWeight: 600, wordBreak: 'break-word' }}>{doc.fileName ?? doc.title}</span>
                      <span style={{ fontSize: '0.68rem', color: 'var(--muted-foreground)' }}>{formatFileSize(doc.fileSize)}</span>
                    </button>
                  )
                })}
              </div>
            ) : (
              <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: '0.78rem' }}>
                <thead>
                  <tr style={{ color: 'var(--muted-foreground)', textAlign: 'left' }}>
                    <th style={listTh}>Name</th>
                    <th style={listTh}>Type</th>
                    <th style={listTh}>Size</th>
                    <th style={listTh}>Updated</th>
                  </tr>
                </thead>
                <tbody>
                  {documents.map((doc) => {
                    const active = selected?.id === doc.id
                    const category = fileCategory(doc)
                    return (
                      <tr
                        key={doc.id}
                        onClick={() => setSelected(doc)}
                        onDoubleClick={() => void chooseStored(doc)}
                        style={{ cursor: 'pointer', background: active ? 'var(--muted)' : 'transparent' }}
                      >
                        <td style={listTd}>{fileIcon(category)} {doc.fileName ?? doc.title}</td>
                        <td style={listTd}>{meta?.types.find((type) => type.value === doc.documentType)?.label ?? doc.documentType}</td>
                        <td style={listTd}>{formatFileSize(doc.fileSize)}</td>
                        <td style={listTd}>{formatDate(doc.updatedAt)}</td>
                      </tr>
                    )
                  })}
                </tbody>
              </table>
            )}
          </div>
        </div>

        <div style={{ display: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', gap: '0.5rem', alignItems: 'center' }}>
          <div style={{ fontSize: '0.75rem', color: 'var(--muted-foreground)' }}>
            {selected ? `Selected: ${selected.fileName ?? selected.title}` : 'Select a stored file or upload a new one.'}
          </div>
          <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
            {selected?.hasFile && (
              <>
                <button type="button" style={btnCls} onClick={() => void downloadDocumentFile(selected)}>
                  Download
                </button>
                <button type="button" style={primaryBtn} disabled={busy} onClick={() => void chooseStored(selected)}>
                  {busy ? 'Preparing…' : 'Use selected file'}
                </button>
              </>
            )}
            <button type="button" style={btnCls} onClick={onClose}>
              Cancel
            </button>
          </div>
        </div>
      </div>
    </Modal>
  )
}

const inputCls = { padding: '0.35rem 0.5rem', border: '1px solid var(--border)', borderRadius: '6px', fontSize: '0.78rem', background: 'var(--background)', color: 'var(--foreground)', height: '30px' } as const
const btnCls = { padding: '0.35rem 0.65rem', border: '1px solid var(--border)', borderRadius: '6px', background: 'var(--background)', color: 'var(--foreground)', fontSize: '0.78rem', cursor: 'pointer', height: '30px' } as const
const primaryBtn = { ...btnCls, background: 'var(--primary)', color: 'var(--primary-foreground)', border: '1px solid var(--primary)', fontWeight: 600 } as const
const mutedText = { fontSize: '0.8rem', color: 'var(--muted-foreground)', margin: '0.5rem' } as const
const listTh = { padding: '0.35rem', borderBottom: '1px solid var(--border)', fontWeight: 500 } as const
const listTd = { padding: '0.35rem', borderBottom: '1px solid var(--border)' } as const
