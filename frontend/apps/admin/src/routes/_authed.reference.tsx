import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute } from '@tanstack/react-router'
import { http } from '../lib/api'
import { apiErrorMessage } from '../lib/api'

type Field = { key: string; label: string; required?: boolean }

type EntityConfig = {
  key: string
  title: string
  endpoint: string
  columns: { key: string; label: string }[]
  fields: Field[]
}

const entities: EntityConfig[] = [
  { key: 'countries', title: 'Countries', endpoint: 'countries', columns: [{ key: 'name', label: 'Name' }, { key: 'iso_code', label: 'ISO' }, { key: 'phone_code', label: 'Phone code' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'iso_code', label: 'ISO code', required: true }, { key: 'phone_code', label: 'Phone code', required: true }] },
  { key: 'states', title: 'States', endpoint: 'states', columns: [{ key: 'name', label: 'Name' }, { key: 'code', label: 'Code' }, { key: 'country', label: 'Country' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'code', label: 'Code', required: true }] },
  { key: 'languages', title: 'Languages', endpoint: 'languages', columns: [{ key: 'name', label: 'Name' }, { key: 'code', label: 'Code' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'code', label: 'Code', required: true }] },
  { key: 'currencies', title: 'Currencies', endpoint: 'currencies', columns: [{ key: 'name', label: 'Name' }, { key: 'code', label: 'Code' }, { key: 'symbol', label: 'Symbol' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'code', label: 'Code', required: true }, { key: 'symbol', label: 'Symbol' }] },
  { key: 'company_types', title: 'Company types', endpoint: 'company_types', columns: [{ key: 'name', label: 'Name' }, { key: 'code', label: 'Code' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'code', label: 'Code' }] },
  { key: 'gst_registration_types', title: 'GST registration types', endpoint: 'gst_registration_types', columns: [{ key: 'name', label: 'Name' }, { key: 'code', label: 'Code' }], fields: [{ key: 'name', label: 'Name', required: true }, { key: 'code', label: 'Code' }] },
  { key: 'hsn_sac_codes', title: 'HSN/SAC codes', endpoint: 'hsn_sac_codes', columns: [{ key: 'code', label: 'Code' }, { key: 'description', label: 'Description' }, { key: 'gst_rate', label: 'GST rate' }], fields: [{ key: 'code', label: 'Code', required: true }, { key: 'description', label: 'Description' }, { key: 'gst_rate', label: 'GST rate' }] },
]

export const Route = createFileRoute('/_authed/reference')({
  component: ReferencePage,
})

function ReferencePage() {
  const queryClient = useQueryClient()
  const [selected, setSelected] = useState(entities[0].key)
  const config = entities.find((e) => e.key === selected)!

  const [form, setForm] = useState<Record<string, string>>({})
  const [editingId, setEditingId] = useState<string | null>(null)
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')

  const listQuery = useQuery({
    queryKey: ['reference', selected],
    queryFn: async () => {
      const res = await http.get(`/${config.endpoint}`)
      return (res.data?.data ?? res.data ?? []) as Record<string, unknown>[]
    },
  })

  const createMutation = useMutation({
    mutationFn: async (input: Record<string, string>) => {
      const res = await http.post(`/${config.endpoint}`, input)
      return res.data
    },
    onSuccess: () => {
      setForm({})
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['reference', selected] })
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const updateMutation = useMutation({
    mutationFn: async ({ id, input }: { id: string; input: Record<string, string> }) => {
      const res = await http.patch(`/${config.endpoint}/${id}`, input)
      return res.data
    },
    onSuccess: () => {
      setForm({})
      setEditingId(null)
      setError('')
      queryClient.invalidateQueries({ queryKey: ['reference', selected] })
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const deleteMutation = useMutation({
    mutationFn: async (id: string) => {
      await http.delete(`/${config.endpoint}/${id}`)
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['reference', selected] }),
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function startEdit(item: Record<string, unknown>) {
    const f: Record<string, string> = {}
    for (const field of config.fields) {
      f[field.key] = item[field.key] != null ? String(item[field.key]) : ''
    }
    setForm(f)
    setEditingId(String(item.id))
    setError('')
  }

  function cancelEdit() {
    setEditingId(null)
    setForm({})
    setError('')
  }

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    if (editingId) {
      updateMutation.mutate({ id: editingId, input: form })
    } else {
      createMutation.mutate(form)
    }
  }

  const saving = createMutation.isPending || updateMutation.isPending

  return (
    <div className="stack">
      <div className="page-heading">
        <h1>Reference data</h1>
        <p className="muted">Manage countries, states, languages, currencies, and other reference data.</p>
      </div>

      <section className="card">
        <label className="field">
          <span>Entity</span>
          <select className="input" value={selected} onChange={(e) => { setSelected(e.target.value); setForm({}); setEditingId(null); setError('') }}>
            {entities.map((e) => (
              <option key={e.key} value={e.key}>{e.title}</option>
            ))}
          </select>
        </label>
      </section>

      <section className="card">
        <h2>{editingId ? `Edit ${config.title}` : `Add ${config.title}`}</h2>
        <form className="form-grid" onSubmit={handleSubmit}>
          {config.fields.map((field) => (
            <label key={field.key} className="field">
              <span>{field.label}</span>
              <input
                className="input"
                value={form[field.key] ?? ''}
                onChange={(e) => setForm({ ...form, [field.key]: e.target.value })}
                required={field.required}
              />
            </label>
          ))}
          <div className="field field-action">
            <span>&nbsp;</span>
            <button type="submit" className="btn btn-primary" disabled={saving}>
              {saving ? 'Saving…' : editingId ? 'Update' : 'Create'}
            </button>
            {editingId && (
              <button type="button" className="btn btn-ghost" onClick={cancelEdit}>
                Cancel
              </button>
            )}
          </div>
        </form>
        {error && <div className="alert alert-error">{error}</div>}
      </section>

      <section className="card">
        <h2>All {config.title}</h2>
        {listQuery.isLoading && <p>Loading…</p>}
        {listQuery.isError && <p className="alert alert-error">{apiErrorMessage(listQuery.error)}</p>}
        <div className="field" style={{ marginBottom: '0.75rem' }}>
          <input className="input" placeholder="Search..." value={search} onChange={(e) => setSearch(e.target.value)} />
        </div>
        <div className="table-wrap">
          <table className="table">
            <thead>
              <tr>
                {config.columns.map((c) => (
                  <th key={c.key}>{c.label}</th>
                ))}
                <th />
              </tr>
            </thead>
            <tbody>
              {(listQuery.data ?? []).filter((item) => {
                if (!search.trim()) return true
                const q = search.toLowerCase()
                return config.columns.some((c) => {
                  const val = c.key === 'country' ? (item.country as { name?: string } | null)?.name ?? '' : item[c.key]
                  return String(val ?? '').toLowerCase().includes(q)
                })
              }).map((item) => (
                <tr key={String(item.id)}>
                  {config.columns.map((c) => (
                    <td key={c.key}>{c.key === 'country' ? String((item.country as { name?: string } | null)?.name ?? '—') : String(item[c.key] ?? '—')}</td>
                  ))}
                  <td className="table-actions">
                    <button type="button" className="btn btn-ghost btn-small" onClick={() => startEdit(item)}>
                      Edit
                    </button>
                    <button
                      type="button"
                      className="btn btn-ghost btn-small"
                      onClick={() => {
                        if (window.confirm('Delete this item?')) deleteMutation.mutate(String(item.id))
                      }}
                      disabled={deleteMutation.isPending}
                    >
                      Delete
                    </button>
                  </td>
                </tr>
              ))}
              {(listQuery.data ?? []).filter((item) => {
                if (!search.trim()) return true
                const q = search.toLowerCase()
                return config.columns.some((c) => {
                  const val = c.key === 'country' ? (item.country as { name?: string } | null)?.name ?? '' : item[c.key]
                  return String(val ?? '').toLowerCase().includes(q)
                })
              }).length === 0 && !listQuery.isLoading && (
                <tr>
                  <td colSpan={config.columns.length + 1}>No items yet.</td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  )
}
