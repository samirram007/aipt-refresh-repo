import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useForm } from '@tanstack/react-form'
import { ContactSchema } from '@aipt/shared'
import { crmApi } from '../../features/erp/client'
import { DataTable } from '../../components/DataTable'
import { Modal } from '@aipt/shared'
import { toast } from '@aipt/shared'

export const Route = createFileRoute('/crm/contacts')({ component: ContactsPage })

function ContactsPage() {
  const queryClient = useQueryClient()
  const [open, setOpen] = useState(false)
  const { data, isLoading, error } = useQuery({
    queryKey: ['contacts'],
    queryFn: () => crmApi.contacts.list(),
    enabled: !!localStorage.getItem('token'),
  })
  const contacts = data ?? []
  const createMutation = useMutation({
    mutationFn: (values: any) => crmApi.contacts.create(values),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['contacts'] }); toast.success('Contact saved'); setOpen(false) },
  })
  const deleteMutation = useMutation({
    mutationFn: (id: string) => crmApi.contacts.remove(id),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['contacts'] }); toast.success('Contact saved') },
  })

  const form: any = useForm({
    defaultValues: { first_name: '', last_name: '', email: '', phone: '', company: '', designation: '', type: 'customer', notes: '' },
    validators: { onChange: ContactSchema as any, onSubmit: ContactSchema as any },
    onSubmit: async ({ value }: any) => createMutation.mutate({
      ...value, email: value.email || null, phone: value.phone || null,
      company: value.company || null, designation: value.designation || null, notes: value.notes || null,
    }),
  })

  const columns = [
    { key: 'first_name', label: 'First Name' },
    { key: 'last_name', label: 'Last Name' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone' },
    { key: 'company', label: 'Company' },
    { key: 'type', label: 'Type' },
    { key: 'actions', label: 'Actions', render: (_: any, r: any) => <button onClick={() => deleteMutation.mutate(r.id)} style={btnDanger}>Delete</button> },
  ]

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '1rem' }}>
        <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Contacts</h1>
        <button onClick={() => setOpen(true)} style={btn}>+ Add Contact</button>
      </div>
      <DataTable columns={columns as any} data={contacts} loading={isLoading} error={error ? (error as Error).message : null}
        emptyTitle="No contacts" emptyDescription="Add contacts to track communication." />

      <Modal isOpen={open} onClose={() => setOpen(false)} title="New Contact">
        <form onSubmit={(e) => { e.preventDefault(); form.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <div style={row}>
            <form.Field name="first_name">{(f: any) => <input placeholder="First name" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="last_name">{(f: any) => <input placeholder="Last name" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="email">{(f: any) => <input type="email" placeholder="Email" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="phone">{(f: any) => <input placeholder="Phone" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="company">{(f: any) => <input placeholder="Company" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="designation">{(f: any) => <input placeholder="Designation" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <form.Field name="type">
            {(f: any) => (
              <select value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle}>
                {['customer', 'vendor', 'both'].map((v) => <option key={v} value={v}>{v}</option>)}
              </select>
            )}
          </form.Field>
          <form.Field name="notes">{(f: any) => <input placeholder="Notes" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          <button type="submit" disabled={createMutation.isPending} style={btn}>Create Contact</button>
        </form>
      </Modal>
    </div>
  )
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const
const fieldStyle = { padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
const btnDanger = { ...btn, background: '#b91c1c' } as const
