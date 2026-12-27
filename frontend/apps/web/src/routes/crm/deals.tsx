import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useForm } from '@tanstack/react-form'
import { API, DealSchema, SubmitOrderSchema } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { StatusBadge } from '../../components/StatusBadge'
import { Modal, SelectSheet, toast } from '@aipt/shared'

export const Route = createFileRoute('/crm/deals')({ component: OpportunitiesPage })

function OpportunitiesPage() {
  const queryClient = useQueryClient()
  const [open, setOpen] = useState(false)
  const [submitId, setSubmitId] = useState<string | null>(null)
  

  const { data, isLoading, error } = useQuery({
    queryKey: ['opportunities'],
    queryFn: () => API.crm.opportunities.list(),
    enabled: !!localStorage.getItem('token'),
  })
  const rows: any[] = (data as any)?.data ?? []

  const createMutation = useMutation({
    mutationFn: (values: any) => API.crm.opportunities.create(values),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['opportunities'] }); toast.success('Opportunity updated'); setOpen(false) },
  })
  const submitMutation = useMutation({
    mutationFn: (values: any) => API.crm.opportunities.submitOrder(submitId as string, values, `so-${submitId}`),
    onSuccess: () => { setSubmitId(null); queryClient.invalidateQueries({ queryKey: ['opportunities'] }); toast.success('Opportunity updated') },
  })

  const form: any = useForm({
    defaultValues: { name: '', value: 0, stage: 'qualification', probability: 0, company_id: '', erp_customer_id: '', expected_close_date: '', status: 'open' },
    validators: { onChange: DealSchema as any, onSubmit: DealSchema as any },
    onSubmit: async ({ value }: any) => createMutation.mutate({ ...value, company_id: value.company_id || null, erp_customer_id: value.erp_customer_id || null, expected_close_date: value.expected_close_date || null }),
  })
  const orderForm: any = useForm({
    defaultValues: { company_id: '', customer_id: '', quotation_id: '', fiscal_year_id: '', idempotency_key: '' },
    validators: { onSubmit: SubmitOrderSchema as any },
    onSubmit: async ({ value }: any) => submitMutation.mutate({
      company_id: value.company_id || "", customer_id: value.customer_id || null,
      quotation_id: value.quotation_id || null, fiscal_year_id: value.fiscal_year_id || null,
      idempotency_key: value.idempotency_key || `so-${submitId}`,
    }),
  })

  const columns = [
    { key: 'name', label: 'Opportunity', sortable: true },
    { key: 'stage', label: 'Stage' },
    { key: 'status', label: 'Status', render: (v: string) => <StatusBadge>{v}</StatusBadge> },
    { key: 'erp_sales_order_status', label: 'ERP Order Status' },
    { key: 'value', label: 'Value', render: (v: any) => Number(v ?? 0).toLocaleString() },
    {
      key: 'actions', label: 'Actions',
      render: (_: any, row: any) => (
        <button onClick={() => { setSubmitId(row.id); orderForm.setFieldValue('company_id', row.company_id ?? ''); orderForm.setFieldValue('customer_id', row.erp_customer_id ?? '') }} style={btn}>
          Submit Order
        </button>
      ),
    },
  ]

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Opportunities</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Sales pipeline and ERP sales orders</p>
        </div>
        <button onClick={() => setOpen(true)} style={btn}>+ Add Opportunity</button>
      </div>

      <DataTable columns={columns as any} data={rows} loading={isLoading} error={error ? (error as Error).message : null}
        emptyTitle="No opportunities" emptyDescription="Create an opportunity to start a deal." />

      <Modal isOpen={open} onClose={() => setOpen(false)} title="New Opportunity">
        <form onSubmit={(e) => { e.preventDefault(); form.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <form.Field name="name">{(f: any) => <input placeholder="Opportunity name" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          <div style={row}>
            <form.Field name="value">{(f: any) => <input type="number" placeholder="Value" value={f.state.value} onChange={(e) => f.handleChange(Number(e.target.value))} style={fieldStyle} />}</form.Field>
            <form.Field name="probability">{(f: any) => <input type="number" placeholder="Probability" value={f.state.value} onChange={(e) => f.handleChange(Number(e.target.value))} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="stage">
              {(f: any) => (
                <SelectSheet
                  value={f.state.value}
                  onChange={(v) => f.handleChange(v)}
                  title="Opportunity stage"
                  options={['qualification', 'needs_analysis', 'proposal', 'negotiation', 'closed_won', 'closed_lost'].map((s) => ({ value: s, label: s }))}
                />
              )}
            </form.Field>
            <form.Field name="expected_close_date">{(f: any) => <input type="date" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="company_id">
              {(f: any) => (
                <SelectSheet
                  value={f.state.value}
                  onChange={(v) => f.handleChange(v)}
                  title="Select company"
                  description="Server-side search"
                  placeholder="Select company…"
                  options={[]}
                  onSearch={async (q) => {
                    const res: any = await API.platform.companies.list({ search: q })
                    return (res.data ?? []).map((c: any) => ({ value: c.id, label: c.name, description: c.code }))
                  }}
                />
              )}
            </form.Field>
            <form.Field name="erp_customer_id">{(f: any) => <input placeholder="ERP Customer UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <button type="submit" disabled={createMutation.isPending} style={btn}>Create Opportunity</button>
        </form>
      </Modal>

      <Modal isOpen={!!submitId} onClose={() => setSubmitId(null)} title="Submit to ERP Sales Order">
        <form onSubmit={(e) => { e.preventDefault(); orderForm.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          {['company_id', 'customer_id', 'quotation_id', 'fiscal_year_id', 'idempotency_key'].map((name) => (
            <form.Field key={name} name={name}>
              {(f: any) => <input placeholder={name} value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}
            </form.Field>
          ))}
          {submitMutation.isError && <div style={{ color: '#b91c1c' }}>{(submitMutation.error as any)?.response?.data?.message ?? 'Order submission failed'}</div>}
          <button type="submit" disabled={submitMutation.isPending} style={btn}>Submit Order</button>
        </form>
      </Modal>
    </div>
  )
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const
const fieldStyle = { padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
