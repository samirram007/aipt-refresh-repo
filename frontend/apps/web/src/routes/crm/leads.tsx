import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useForm } from '@tanstack/react-form'
import { API, LeadSchema } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { StatusBadge } from '../../components/StatusBadge'
import { Modal, SelectSheet, toast } from '@aipt/shared'

const STATUS_COLORS: Record<string, any> = {
  new: 'default', contacted: 'primary', qualified: 'success', unqualified: 'warning',
  converted: 'success', lost: 'danger',
}

export const Route = createFileRoute('/crm/leads')({ component: LeadsPage })

function LeadsPage() {
  const queryClient = useQueryClient()
  const [open, setOpen] = useState(false)
  const [convertId, setConvertId] = useState<string | null>(null)
  const [companyId, setCompanyId] = useState('')
  const [message, setMessage] = useState('')

  const { data, isLoading, error } = useQuery({
    queryKey: ['leads'],
    queryFn: () => API.crm.leads.list(),
    enabled: !!localStorage.getItem('token'),
  })
  const leads: any[] = (data as any)?.data ?? []

  const createMutation = useMutation({
    mutationFn: (values: any) => API.crm.leads.create(values),
    onSuccess: (res: any) => {
      setMessage(res.duplicate_detected ? 'Duplicate lead found. Existing lead returned.' : 'Lead created.')
      queryClient.invalidateQueries({ queryKey: ['leads'] }); toast.success('Lead saved')
      setOpen(false)
    },
  })
  const qualifyMutation = useMutation({
    mutationFn: (id: string) => API.crm.leads.qualify(id, { score: 75 }),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['leads'] }); toast.success('Lead saved') },
  })
  const convertMutation = useMutation({
    mutationFn: () => API.crm.leads.convert(convertId as string, { company_id: companyId, idempotency_key: `convert-${convertId}` }),
    onSuccess: () => {
      setConvertId(null)
      setCompanyId('')
      queryClient.invalidateQueries({ queryKey: ['leads'] }); toast.success('Lead saved')
    },
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => API.crm.leads.remove(id),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['leads'] }); toast.success('Lead saved') },
  })

  const form: any = useForm({
    defaultValues: {
      first_name: '', last_name: '', email: '', phone: '', company: '',
      status: 'new', source: '', score: 0, value: 0, notes: '',
    },
    validators: {
      onChange: LeadSchema as any,
      onSubmit: LeadSchema as any,
    },
    onSubmit: async ({ value }: any) => createMutation.mutate(value),
  })

  const columns = [
    { key: 'first_name', label: 'First Name', sortable: true },
    { key: 'last_name', label: 'Last Name', sortable: true },
    { key: 'company', label: 'Company', sortable: true },
    { key: 'email', label: 'Email', sortable: true },
    { key: 'status', label: 'Status', render: (v: string) => <StatusBadge variant={STATUS_COLORS[v] as any}>{v}</StatusBadge> },
    { key: 'score', label: 'Score', sortable: true },
   , { key: 'value', label: 'Value', sortable: true, render: (v: any) => Number(v ?? 0).toLocaleString() },
    {
      key: 'actions', label: 'Actions',
      render: (_: any, row: any) => (
        <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
          {['new', 'contacted'].includes(row.status) && (
            <button onClick={() => qualifyMutation.mutate(row.id)} style={btn}>Qualify</button>
          )}
          {row.status === 'qualified' && (
            <button onClick={() => setConvertId(row.id)} style={btn}>Convert</button>
          )}
          <button onClick={() => deleteMutation.mutate(row.id)} style={btnDanger}>Delete</button>
        </div>
      ),
    },
  ]

  const field = (f: any, type = 'text', placeholder = '') => (
    <input type={type} placeholder={placeholder} value={f.state.value ?? ''} onBlur={f.handleBlur}
      onChange={(e) => f.handleChange(type === 'number' ? Number(e.target.value) : e.target.value)} style={fieldStyle} />
  )

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Leads</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Manage, qualify and convert sales leads</p>
        </div>
        <button onClick={() => setOpen(true)} style={btn}>+ Add Lead</button>
      </div>
      {message && <div style={{ marginBottom: '0.75rem', color: '#0f766e' }}>{message}</div>}

      <DataTable columns={columns as any} data={leads} loading={isLoading} error={error ? (error as Error).message : null}
        emptyTitle="No leads" emptyDescription="Create your first lead." />

      <Modal isOpen={open} onClose={() => setOpen(false)} title="New Lead">
        <form onSubmit={(e) => { e.preventDefault(); form.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <div style={row}>
            <form.Field name="first_name">{(f: any) => field(f, 'text', 'First name')}</form.Field>
            <form.Field name="last_name">{(f: any) => field(f, 'text', 'Last name')}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="email">{(f: any) => field(f, 'email', 'Email')}</form.Field>
            <form.Field name="phone">{(f: any) => field(f, 'text', 'Phone')}</form.Field>
          </div>
          <form.Field name="company">{(f: any) => field(f, 'text', 'Company')}</form.Field>
          <div style={row}>
            <form.Field name="status">
              {(f: any) => (
                <SelectSheet
                  value={f.state.value}
                  onChange={(v) => f.handleChange(v)}
                  title="Lead status"
                  options={['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost'].map((s) => ({ value: s, label: s }))}
                />
              )}
            </form.Field>
            <form.Field name="source">{(f: any) => field(f, 'text', 'Source')}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="score">{(f: any) => field(f, 'number', 'Score')}</form.Field>
            <form.Field name="value">{(f: any) => field(f, 'number', 'Value')}</form.Field>
          </div>
          <form.Field name="notes">{(f: any) => field(f, 'text', 'Notes')}</form.Field>
          <button type="submit" disabled={createMutation.isPending} style={btn}>Create Lead</button>
        </form>
      </Modal>

      <Modal isOpen={!!convertId} onClose={() => setConvertId(null)} title="Convert Lead to ERP Customer">
        <form onSubmit={(e) => { e.preventDefault(); convertMutation.mutate() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <p style={{ margin: 0, color: '#555' }}>Select the ERP company that will own the customer master record.</p>
          <SelectSheet
            value={companyId}
            onChange={setCompanyId}
            title="Select company"
            description="Search companies on the server"
            placeholder="Select ERP company…"
            options={[]}
            onSearch={async (q) => {
              const res: any = await API.platform.companies.list({ search: q })
              return (res.data ?? []).map((c: any) => ({ value: c.id, label: c.name, description: c.code }))
            }}
          />
          {convertMutation.isError && <div style={{ color: '#b91c1c' }}>{(convertMutation.error as any)?.response?.data?.message ?? 'Conversion failed'}</div>}
          <button type="submit" disabled={!companyId || convertMutation.isPending} style={btn}>Convert</button>
        </form>
      </Modal>
    </div>
  )
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const
const fieldStyle = { padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
const btnDanger = { ...btn, background: '#b91c1c' } as const
