import type { CSSProperties } from 'react'
import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { StockItemCreateSchema, type StockItem } from '@aipt/erp'
import { erpApi } from '../../features/erp/client'

export const Route = createFileRoute('/erp/items')({
  component: ItemsPage,
})

function ItemsPage() {
  const queryClient = useQueryClient()
  const [form, setForm] = useState({ name: '', code: '', unit: '', sale_price: '' })
  const [editingId, setEditingId] = useState<string | null>(null)
  const [error, setError] = useState('')

  const { data, isLoading, error: loadError } = useQuery({
    queryKey: ['erp', 'items'],
    queryFn: () => erpApi.stockItems.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const createMutation = useMutation({
    mutationFn: (input: Parameters<typeof erpApi.stockItems.create>[0]) => erpApi.stockItems.create(input),
    onSuccess: () => {
      setForm({ name: '', code: '', unit: '', sale_price: '' })
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['erp', 'items'] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the item.'),
  })

  const updateMutation = useMutation({
    mutationFn: ({ id, input }: { id: string; input: Parameters<typeof erpApi.stockItems.update>[1] }) =>
      erpApi.stockItems.update(id, input),
    onSuccess: () => {
      setForm({ name: '', code: '', unit: '', sale_price: '' })
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['erp', 'items'] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the item.'),
  })

  const deleteMutation = useMutation({
    mutationFn: (id: string) => erpApi.stockItems.remove(id),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['erp', 'items'] }),
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not delete the item.'),
  })

  function startEdit(item: StockItem) {
    setEditingId(String(item.id))
    setForm({
      name: item.name ?? '',
      code: item.code ?? '',
      unit: item.unit ?? '',
      sale_price: item.sale_price != null ? String(item.sale_price) : '',
    })
    setError('')
  }

  function cancelEdit() {
    setEditingId(null)
    setForm({ name: '', code: '', unit: '', sale_price: '' })
    setError('')
  }

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = StockItemCreateSchema.safeParse({
      name: form.name,
      code: form.code || undefined,
      unit: form.unit || undefined,
      sale_price: form.sale_price === '' ? undefined : Number(form.sale_price),
    })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    if (editingId) {
      updateMutation.mutate({ id: editingId, input: parsed.data })
    } else {
      createMutation.mutate(parsed.data)
    }
  }

  const saving = createMutation.isPending || updateMutation.isPending

  return (
    <div>
      <h2 style={{ fontSize: '1.125rem' }}>Stock items</h2>

      <form onSubmit={handleSubmit} style={formStyle}>
        <input style={fieldStyle} placeholder="Name" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required />
        <input style={fieldStyle} placeholder="Code" value={form.code} onChange={(e) => setForm({ ...form, code: e.target.value })} />
        <input style={fieldStyle} placeholder="Unit" value={form.unit} onChange={(e) => setForm({ ...form, unit: e.target.value })} />
        <input style={fieldStyle} placeholder="Sale price" inputMode="decimal" value={form.sale_price} onChange={(e) => setForm({ ...form, sale_price: e.target.value })} />
        <button type="submit" style={buttonStyle} disabled={saving}>
          {saving ? 'Saving…' : editingId ? 'Update item' : 'Add item'}
        </button>
        {editingId && (
          <button type="button" style={dangerStyle} onClick={cancelEdit}>
            Cancel
          </button>
        )}
      </form>

      {error && <p style={{ color: '#b91c1c' }}>{error}</p>}
      {loadError && <p style={{ color: '#b91c1c' }}>{loadError instanceof Error ? loadError.message : 'Could not load items.'}</p>}
      {isLoading && <p>Loading items…</p>}

      <table style={tableStyle}>
        <thead>
          <tr>
            <th style={thStyle}>Name</th>
            <th style={thStyle}>Code</th>
            <th style={thStyle}>Unit</th>
            <th style={thStyle}>Sale price</th>
            <th style={thStyle} />
          </tr>
        </thead>
        <tbody>
          {(data ?? []).map((item) => (
            <tr key={item.id}>
              <td style={tdStyle}>{item.name}</td>
              <td style={tdStyle}>{item.code ?? '—'}</td>
              <td style={tdStyle}>{item.unit ?? '—'}</td>
              <td style={tdStyle}>{item.sale_price ?? '—'}</td>
              <td style={tdStyle}>
                <button type="button" style={buttonStyle} onClick={() => startEdit(item)}>
                  Edit
                </button>
                <button type="button" style={dangerStyle} onClick={() => deleteMutation.mutate(item.id)}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
          {(data ?? []).length === 0 && !isLoading && (
            <tr>
              <td style={tdStyle} colSpan={5}>No stock items yet.</td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  )
}

const formStyle: CSSProperties = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(150px, 1fr))', gap: '0.5rem', margin: '1rem 0' }
const fieldStyle: CSSProperties = { padding: '0.5rem', border: '1px solid #d1d5db', borderRadius: '4px', fontSize: '0.875rem' }
const buttonStyle: CSSProperties = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' }
const dangerStyle: CSSProperties = { padding: '0.3rem 0.7rem', background: '#fff', color: '#dc2626', border: '1px solid #dc2626', borderRadius: '4px', cursor: 'pointer', fontSize: '0.8rem' }
const tableStyle: CSSProperties = { width: '100%', borderCollapse: 'collapse', background: '#fff' }
const thStyle: CSSProperties = { textAlign: 'left', padding: '0.5rem', borderBottom: '1px solid #e5e7eb', fontSize: '0.8rem', color: '#6b7280' }
const tdStyle: CSSProperties = { padding: '0.5rem', borderBottom: '1px solid #f3f4f6', fontSize: '0.875rem' }
