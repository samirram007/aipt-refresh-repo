import type { CSSProperties } from 'react'
import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { PartyCreateSchema, type Party } from '@aipt/erp'
import { erpApi } from '../../features/erp/client'

export const Route = createFileRoute('/erp/parties')({
  component: PartiesPage,
})

function PartiesPage() {
  const queryClient = useQueryClient()
  const [tab, setTab] = useState<'customers' | 'suppliers'>('customers')
  const [form, setForm] = useState({ name: '', code: '', email: '', phone: '' })
  const [editingId, setEditingId] = useState<string | null>(null)
  const [error, setError] = useState('')

  const enabled = !!localStorage.getItem('token')

  const customers = useQuery({ queryKey: ['erp', 'customers'], queryFn: () => erpApi.parties.customers(), enabled })
  const suppliers = useQuery({ queryKey: ['erp', 'suppliers'], queryFn: () => erpApi.parties.suppliers(), enabled })
  const active = tab === 'customers' ? customers : suppliers

  const createMutation = useMutation({
    mutationFn: (input: Parameters<typeof erpApi.parties.createCustomer>[0]) =>
      tab === 'customers' ? erpApi.parties.createCustomer(input) : erpApi.parties.createSupplier(input),
    onSuccess: () => {
      setForm({ name: '', code: '', email: '', phone: '' })
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['erp', tab] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the party.'),
  })

  const updateMutation = useMutation({
    mutationFn: ({ id, input }: { id: string; input: Parameters<typeof erpApi.parties.updateCustomer>[1] }) =>
      tab === 'customers' ? erpApi.parties.updateCustomer(id, input) : erpApi.parties.updateSupplier(id, input),
    onSuccess: () => {
      setForm({ name: '', code: '', email: '', phone: '' })
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['erp', tab] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the party.'),
  })

  const deleteMutation = useMutation({
    mutationFn: ({ id }: { id: string }) =>
      tab === 'customers' ? erpApi.parties.removeCustomer(id) : erpApi.parties.removeSupplier(id),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['erp', tab] }),
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not delete the party.'),
  })

  function startEdit(party: Party) {
    setEditingId(String(party.id))
    setForm({
      name: party.name ?? '',
      code: party.code ?? '',
      email: party.email ?? '',
      phone: party.phone ?? '',
    })
    setError('')
  }

  function cancelEdit() {
    setEditingId(null)
    setForm({ name: '', code: '', email: '', phone: '' })
    setError('')
  }

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PartyCreateSchema.safeParse({
      name: form.name,
      code: form.code || undefined,
      email: form.email || undefined,
      phone: form.phone || undefined,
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
      <h2 style={{ fontSize: '1.125rem' }}>Parties</h2>

      <div style={{ display: 'flex', gap: '0.5rem', margin: '0.5rem 0 1rem' }}>
        {(['customers', 'suppliers'] as const).map((value) => (
          <button
            key={value}
            type="button"
            onClick={() => setTab(value)}
            style={{ ...tabStyle, background: tab === value ? '#1a237e' : '#fff', color: tab === value ? '#fff' : '#1a237e' }}
          >
            {value === 'customers' ? 'Customers' : 'Suppliers'}
          </button>
        ))}
      </div>

      <form onSubmit={handleSubmit} style={formStyle}>
        <input style={fieldStyle} placeholder="Name" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required />
        <input style={fieldStyle} placeholder="Code" value={form.code} onChange={(e) => setForm({ ...form, code: e.target.value })} />
        <input style={fieldStyle} placeholder="Email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
        <input style={fieldStyle} placeholder="Phone" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
        <button type="submit" style={buttonStyle} disabled={saving}>
          {saving ? 'Saving…' : editingId ? 'Update party' : `Add ${tab === 'customers' ? 'customer' : 'supplier'}`}
        </button>
        {editingId && (
          <button type="button" style={dangerStyle} onClick={cancelEdit}>
            Cancel
          </button>
        )}
      </form>

      {error && <p style={{ color: '#b91c1c' }}>{error}</p>}
      {active.error && <p style={{ color: '#b91c1c' }}>{active.error instanceof Error ? active.error.message : 'Could not load parties.'}</p>}
      {active.isLoading && <p>Loading…</p>}

      <table style={tableStyle}>
        <thead>
          <tr>
            <th style={thStyle}>Name</th>
            <th style={thStyle}>Code</th>
            <th style={thStyle}>Email</th>
            <th style={thStyle}>Phone</th>
            <th style={thStyle} />
          </tr>
        </thead>
        <tbody>
          {(active.data ?? []).map((party) => (
            <tr key={party.id}>
              <td style={tdStyle}>{party.name}</td>
              <td style={tdStyle}>{party.code ?? '—'}</td>
              <td style={tdStyle}>{party.email ?? '—'}</td>
              <td style={tdStyle}>{party.phone ?? '—'}</td>
              <td style={tdStyle}>
                <button type="button" style={buttonStyle} onClick={() => startEdit(party)}>
                  Edit
                </button>
                <button type="button" style={dangerStyle} onClick={() => deleteMutation.mutate({ id: String(party.id) })}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
          {(active.data ?? []).length === 0 && !active.isLoading && (
            <tr>
              <td style={tdStyle} colSpan={5}>No {tab} yet.</td>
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
const tabStyle: CSSProperties = { padding: '0.4rem 0.8rem', border: '1px solid #1a237e', borderRadius: '4px', cursor: 'pointer', fontSize: '0.875rem' }
const tableStyle: CSSProperties = { width: '100%', borderCollapse: 'collapse', background: '#fff' }
const thStyle: CSSProperties = { textAlign: 'left', padding: '0.5rem', borderBottom: '1px solid #e5e7eb', fontSize: '0.8rem', color: '#6b7280' }
const tdStyle: CSSProperties = { padding: '0.5rem', borderBottom: '1px solid #f3f4f6', fontSize: '0.875rem' }
