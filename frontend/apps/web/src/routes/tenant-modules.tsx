import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute } from '@tanstack/react-router'

const MODULES = [
  { key: 'stock_groups', label: 'Stock groups', endpoint: 'stock_groups' },
  { key: 'stock_categories', label: 'Stock categories', endpoint: 'stock_categories' },
  { key: 'stock_units', label: 'Stock units', endpoint: 'stock_units' },
  { key: 'account_natures', label: 'Account natures', endpoint: 'account_natures' },
  { key: 'account_groups', label: 'Account groups', endpoint: 'account_groups' },
  { key: 'account_ledgers', label: 'Account ledgers', endpoint: 'account_ledgers' },
  { key: 'branches', label: 'Branches', endpoint: 'branches' },
  { key: 'departments', label: 'Departments', endpoint: 'departments' },
  { key: 'designations', label: 'Designations', endpoint: 'designations' },
  { key: 'employees', label: 'Employees', endpoint: 'employees' },
  { key: 'customers', label: 'Customers', endpoint: 'customers' },
  { key: 'vendors', label: 'Vendors', endpoint: 'vendors' },
  { key: 'suppliers', label: 'Suppliers', endpoint: 'suppliers' },
  { key: 'agents', label: 'Agents', endpoint: 'agents' },
  { key: 'distributors', label: 'Distributors', endpoint: 'distributors' },
  { key: 'transporters', label: 'Transporters', endpoint: 'transporters' },
  { key: 'vehicles', label: 'Vehicles', endpoint: 'vehicles' },
  { key: 'voucher_types', label: 'Voucher types', endpoint: 'voucher_types' },
  { key: 'voucher_categories', label: 'Voucher categories', endpoint: 'voucher_categories' },
  { key: 'cost_centers', label: 'Cost centers', endpoint: 'cost_centers' },
  { key: 'cost_categories', label: 'Cost categories', endpoint: 'cost_categories' },
  { key: 'grades', label: 'Grades', endpoint: 'grades' },
  { key: 'shifts', label: 'Shifts', endpoint: 'shifts' },
  { key: 'leave_types', label: 'Leave types', endpoint: 'leave_types' },
  { key: 'holidays', label: 'Holidays', endpoint: 'holidays' },
  { key: 'settings', label: 'Settings', endpoint: 'settings' },
]

export const Route = createFileRoute('/tenant-modules')({
  component: TenantModulesPage,
})

function TenantModulesPage() {
  const queryClient = useQueryClient()
  const [selected, setSelected] = useState(MODULES[0].key)
  const config = MODULES.find((m) => m.key === selected)!
  const [name, setName] = useState('')
  const [code, setCode] = useState('')
  const [error, setError] = useState('')
  const [search, setSearch] = useState('')

  const listQuery = useQuery({
    queryKey: ['tenant-module', selected],
    queryFn: async () => {
      const token = localStorage.getItem('token')
      const base = (import.meta.env.VITE_API_BASE_URL ?? (import.meta.env.PROD ? '/api' : `${window.location.protocol}//${window.location.hostname}:8000/api`)).replace(/\/$/, '')
      const res = await fetch(`${base}/v1/${config.endpoint}`, {
        headers: { Authorization: `Bearer ${token ?? ''}`, 'X-Tenant-Slug': window.location.hostname.split('.')[0] },
      })
      if (!res.ok) return [] as Record<string, unknown>[]
      const json = await res.json()
      return (json?.data ?? json ?? []) as Record<string, unknown>[]
    },
    enabled: !!localStorage.getItem('token'),
  })

  // Use shared api instance via axios-less fetch through API_BASE_URL
  // Fallback: use fetch
  const createMutation = useMutation({
    mutationFn: async () => {
      const token = localStorage.getItem('token')
      const base = (import.meta.env.VITE_API_BASE_URL ?? (import.meta.env.PROD ? '/api' : `${window.location.protocol}//${window.location.hostname}:8000/api`)).replace(/\/$/, '')
      const res = await fetch(`${base}/v1/${config.endpoint}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token ?? ''}`, 'X-Tenant-Slug': window.location.hostname.split('.')[0] },
        body: JSON.stringify({ name, code }),
      })
      if (!res.ok) throw new Error(await res.text())
      return res.json()
    },
    onSuccess: () => {
      setName('')
      setCode('')
      setError('')
      queryClient.invalidateQueries({ queryKey: ['tenant-module', selected] })
    },
    onError: (err: any) => setError(err.message ?? 'Failed'),
  })

  const deleteMutation = useMutation({
    mutationFn: async (id: string) => {
      const token = localStorage.getItem('token')
      const base = (import.meta.env.VITE_API_BASE_URL ?? (import.meta.env.PROD ? '/api' : `${window.location.protocol}//${window.location.hostname}:8000/api`)).replace(/\/$/, '')
      const res = await fetch(`${base}/v1/${config.endpoint}/${id}`, {
        method: 'DELETE',
        headers: { Authorization: `Bearer ${token ?? ''}`, 'X-Tenant-Slug': window.location.hostname.split('.')[0] },
      })
      if (!res.ok) throw new Error(await res.text())
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['tenant-module', selected] }),
    onError: (err: any) => setError(err.message ?? 'Failed'),
  })

  const items = (listQuery.data ?? []).filter((item) => {
    if (!search.trim()) return true
    const q = search.toLowerCase()
    return Object.values(item).some((v) => String(v ?? '').toLowerCase().includes(q))
  })

  return (
    <div style={{ maxWidth: '960px', margin: '2rem auto', padding: '1.5rem', fontFamily: 'system-ui, sans-serif' }}>
      <h1>Tenant modules</h1>
      <p style={{ color: '#555' }}>Manage tenant-scoped reference and master data.</p>

      <div style={{ margin: '1rem 0' }}>
        <select value={selected} onChange={(e) => { setSelected(e.target.value); setError('') }} style={{ padding: '0.5rem', minWidth: '240px' }}>
          {MODULES.map((m) => <option key={m.key} value={m.key}>{m.label}</option>)}
        </select>
      </div>

      <div style={{ display: 'flex', gap: '0.5rem', margin: '1rem 0' }}>
        <input placeholder="Search..." value={search} onChange={(e) => setSearch(e.target.value)} style={{ padding: '0.5rem', flex: 1 }} />
      </div>

      <form onSubmit={(e) => { e.preventDefault(); createMutation.mutate() }} style={{ display: 'flex', gap: '0.5rem', margin: '1rem 0' }}>
        <input placeholder="Name" value={name} onChange={(e) => setName(e.target.value)} style={{ padding: '0.5rem', flex: 1 }} />
        <input placeholder="Code" value={code} onChange={(e) => setCode(e.target.value)} style={{ padding: '0.5rem', width: '120px' }} />
        <button type="submit" disabled={createMutation.isPending} style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px' }}>
          {createMutation.isPending ? 'Saving...' : 'Create'}
        </button>
      </form>

      {error && <div style={{ color: 'red', margin: '0.5rem 0' }}>{error}</div>}

      {listQuery.isLoading && <p>Loading...</p>}

      <table style={{ width: '100%', borderCollapse: 'collapse' }}>
        <thead>
          <tr>
            <th style={{ textAlign: 'left', borderBottom: '1px solid #ddd', padding: '0.5rem' }}>Name</th>
            <th style={{ textAlign: 'left', borderBottom: '1px solid #ddd', padding: '0.5rem' }}>Code</th>
            <th style={{ borderBottom: '1px solid #ddd', padding: '0.5rem' }}></th>
          </tr>
        </thead>
        <tbody>
          {items.map((item) => (
            <tr key={String(item.id)}>
              <td style={{ padding: '0.5rem', borderBottom: '1px solid #eee' }}>{String(item.name ?? item.title ?? '—')}</td>
              <td style={{ padding: '0.5rem', borderBottom: '1px solid #eee' }}>{String(item.code ?? '—')}</td>
              <td style={{ padding: '0.5rem', borderBottom: '1px solid #eee' }}>
                <button onClick={() => { if (window.confirm('Delete?')) deleteMutation.mutate(String(item.id)) }} style={{ color: 'red', border: 'none', background: 'none', cursor: 'pointer' }}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
          {items.length === 0 && !listQuery.isLoading && (
            <tr><td colSpan={3} style={{ padding: '0.5rem' }}>No items.</td></tr>
          )}
        </tbody>
      </table>
    </div>
  )
}
