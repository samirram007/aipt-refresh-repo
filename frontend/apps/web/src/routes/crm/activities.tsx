import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useForm } from '@tanstack/react-form'
import { API, ActivitySchema } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'
import { Modal } from '@aipt/shared'
import { toast } from '@aipt/shared'

export const Route = createFileRoute('/crm/activities')({ component: ActivitiesPage })

function ActivitiesPage() {
  const queryClient = useQueryClient()
  const [open, setOpen] = useState(false)
  const { data, isLoading, error } = useQuery({
    queryKey: ['activities'],
    queryFn: () => API.crm.activities.list(),
    enabled: !!localStorage.getItem('token'),
  })
  const activities: any[] = (data as any)?.data ?? []
  const createMutation = useMutation({
    mutationFn: (values: any) => API.crm.activities.create(values),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['activities'] }); toast.success('Activity updated'); setOpen(false) },
  })
  const completeMutation = useMutation({
    mutationFn: (id: string) => API.crm.activities.complete(id),
    onSuccess: () => { queryClient.invalidateQueries({ queryKey: ['activities'] }); toast.success('Activity updated') },
  })

  const form: any = useForm({
    defaultValues: { type: 'call', subject: '', description: '', due_at: '', reminder_at: '', lead_id: '', contact_id: '', opportunity_id: '', erp_customer_id: '' },
    validators: { onChange: ActivitySchema as any, onSubmit: ActivitySchema as any },
    onSubmit: async ({ value }: any) => createMutation.mutate({
      ...value,
      description: value.description || null, due_at: value.due_at || null, reminder_at: value.reminder_at || null,
      lead_id: value.lead_id || null, contact_id: value.contact_id || null,
      opportunity_id: value.opportunity_id || null, erp_customer_id: value.erp_customer_id || null,
    }),
  })

  const columns = [
    { key: 'type', label: 'Type' },
    { key: 'subject', label: 'Subject' },
    { key: 'due_at', label: 'Due' },
    { key: 'completed_at', label: 'Completed' },
    { key: 'actions', label: 'Actions', render: (_: any, r: any) => !r.completed_at ? <button onClick={() => completeMutation.mutate(r.id)} style={btn}>Complete</button> : null },
  ]

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '1rem' }}>
        <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Activities</h1>
        <button onClick={() => setOpen(true)} style={btn}>+ Add Activity</button>
      </div>
      <DataTable columns={columns as any} data={activities} loading={isLoading} error={error ? (error as Error).message : null}
        emptyTitle="No activities" emptyDescription="Schedule calls, meetings, emails, tasks, follow-ups and notes." />

      <Modal isOpen={open} onClose={() => setOpen(false)} title="New Activity">
        <form onSubmit={(e) => { e.preventDefault(); form.handleSubmit() }} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          <form.Field name="type">
            {(f: any) => (
              <select value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle}>
                {['call', 'meeting', 'email', 'task', 'follow_up', 'note'].map((v) => <option key={v} value={v}>{v}</option>)}
              </select>
            )}
          </form.Field>
          <form.Field name="subject">{(f: any) => <input placeholder="Subject" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          <form.Field name="description">{(f: any) => <input placeholder="Description" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          <div style={row}>
            <form.Field name="due_at">{(f: any) => <input type="datetime-local" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="reminder_at">{(f: any) => <input type="datetime-local" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="lead_id">{(f: any) => <input placeholder="Lead UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="contact_id">{(f: any) => <input placeholder="Contact UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <div style={row}>
            <form.Field name="opportunity_id">{(f: any) => <input placeholder="Opportunity UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
            <form.Field name="erp_customer_id">{(f: any) => <input placeholder="ERP Customer UUID" value={f.state.value} onChange={(e) => f.handleChange(e.target.value)} style={fieldStyle} />}</form.Field>
          </div>
          <button type="submit" disabled={createMutation.isPending} style={btn}>Create Activity</button>
        </form>
      </Modal>
    </div>
  )
}

const row = { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.75rem' } as const
const fieldStyle = { padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' } as const
const btn = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
