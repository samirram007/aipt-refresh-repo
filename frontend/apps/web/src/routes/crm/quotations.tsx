import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useForm } from '@tanstack/react-form'
import { API, QuotationSchema } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { StatusBadge } from '../../components/StatusBadge'
import { Modal } from '@aipt/shared'
import { toast } from '@aipt/shared'

export const Route = createFileRoute('/crm/quotations')({ component: QuotationsPage })

function QuotationsPage() {
  const queryClient = useQueryClient()
  const [open, setOpen] = useState(false)
  const { data, isLoading, error } = useQuery({
    queryKey: ['quotations'],
    queryFn: () => API.crm.quotations.list(),
    enabled: !!localStorage.getItem('token'),
  })
  const quotations: any[] = (data as any)?.data ?? []
  const createMutation = useMutation({
    mutationFn: (values: any) => API.crm.quotations.create(values),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['quotations'] }); toast.success('Quotation updated'); setOpen(false) },
  })
  const approveMutation = useMutation({
    mutationFn: (id: string) => API.crm.quotations.approve(id),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['quotations'] }); toast.success('Quotation updated') },
  })
  const acceptMutation = useMutation({
    mutationFn: (id: string) => API.crm.quotations.accept(id),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['quotations'] }); toast.success('Quotation updated') },
  })

  const form: any = useForm({
    defaultValues: {
      company_id: '', opportunity_id: '', erp_customer_id: '', valid_until: '', terms_conditions: '',
      items: [{ product_id: '', description: '', quantity: 1, unit_price: 0, discount_percent: 0, tax_rate: 0 }],
    },
    validators: { onChange: QuotationSchema as any, onSubmit: QuotationSchema as any },
    onSubmit: async ({ value }: any) => createMutation.mutate({
      ...value,
      company_id: value.company_id || null,
      opportunity_id: value.opportunity_id || null,
      erp_customer_id: value.erp_customer_id || null,
      valid_until: value.valid_until || null,
      terms_conditions: value.terms_conditions || null,
      items: value.items.map((i: any) => ({ ...i, product_id: i.product_id || null })),
    }),
  })

  const columns = [
    { key: 'quotation_number', label: 'Number' },
    { key: 'status', label: 'Status', render: (v: string) => <StatusBadge>{v}</StatusBadge> },
    { key: 'approval_status', label: 'Approval' },
    { key: 'total', label: 'Total', render: (v: any) => Number(v ?? 0).toLocaleString() },
    { key: 'revision', label: 'Revision' },
    {
      key: 'actions', label: 'Actions',
      render: (_: any, r: any) => (
        <div style={{ display: 'flex', gap: '0.4rem' }}>
          {r.approval_status === 'pending' && <button onClick={() => approveMutation.mutate(r.id)} style={btnSmall}>Approve</button>}
          {['draft', 'sent'].includes(r.status) && r.approval_status === 'approved' && <button onClick={() => acceptMutation.mutate(r.id)} style={btnSmall}>Accept</button>}
        </div>
      ),
    },
  ]

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '1rem' }}>
        <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Quotations</h1>
        <button onClick={() => setOpen(true)} style={btn}>+ Add Quotation</button>
      </div>
      <DataTable columns={columns as any} data={quotations} loading={isLoading} error={error ? (error as Error).message : null}
        emptyTitle="No quotations" emptyDescription="Create a quotation with line items." />

      <Modal isOpen={open} onClose={() => setOpen(false)} title="New Quotation">
        <form onSubmit={(e) => { e.preventDefault(); form.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <div style={row}>
            <form.Field name="company_id">{(f: any) => <input placeholder="Company UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="opportunity_id">{(f: any) => <input placeholder="Opportunity UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="erp_customer_id">{(f: any) => <input placeholder="ERP Customer UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="valid_until">{(f: any) => <input type="date" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <form.Field name="items[0].description">{(f: any) => <input placeholder="Item description" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          <div style={row}>
            <form.Field name="items[0].product_id">{(f: any) => <input placeholder="Product UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="items[0].quantity">{(f: any) => <input type="number" placeholder="Quantity" value={f.state.value} onChange={(e) => f.handleChange(Number(e.target.value))} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="items[0].unit_price">{(f: any) => <input type="number" placeholder="Unit price" value={f.state.value} onChange={(e) => f.handleChange(Number(e.target.value))} style={fieldStyle} />}</form.Field>
            <form.Field name="items[0].tax_rate">{(f: any) => <input type="number" placeholder="Tax rate %" value={f.state.value} onChange={(e) => f.handleChange(Number(e.target.value))} style={fieldStyle} />}</form.Field>
          </div>
          <form.Field name="terms_conditions">{(f: any) => <input placeholder="Terms and conditions" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          {createMutation.isError && <div style={{ color: '#b91c1c' }}>{(createMutation.error as any)?.response?.data?.message ?? 'Could not create quotation'}</div>}
          <button type="submit" disabled={createMutation.isPending} style={btn}>Create Quotation</button>
        </form>
      </Modal>
    </div>
  )
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const
const fieldStyle = { padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
const btnSmall = { ...btn, padding: '0.3rem 0.6rem', fontSize: '0.8rem' } as const
