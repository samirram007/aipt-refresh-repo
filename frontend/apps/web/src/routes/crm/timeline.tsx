import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../../components/Spinner'
import { EmptyState } from '../../components/EmptyState'

export const Route = createFileRoute('/crm/timeline')({
  component: TimelinePage,
})

function TimelinePage() {
  const [leadsQ, contactsQ, dealsQ] = [
    useQuery({ queryKey: ['leads'], queryFn: () => API.crm.leads.list(), enabled: !!localStorage.getItem('token') }),
    useQuery({ queryKey: ['contacts'], queryFn: () => API.crm.contacts.list(), enabled: !!localStorage.getItem('token') }),
    useQuery({ queryKey: ['deals'], queryFn: () => API.crm.deals.list(), enabled: !!localStorage.getItem('token') }),
  ]

  const loading = leadsQ.isLoading || contactsQ.isLoading || dealsQ.isLoading
  const error = leadsQ.error || contactsQ.error || dealsQ.error

  if (loading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading timeline…</p>
      </div>
    )
  }
  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
        <p>Error loading timeline.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String(error)}</p>
      </div>
    )
  }

  const leads: any[] = (leadsQ as any)?.data?.data ?? []
  const contacts: any[] = (contactsQ as any)?.data?.data ?? []
  const deals: any[] = (dealsQ as any)?.data?.data ?? []

  const entries: Array<{ type: string; title: string; desc: string | null; when: string }> = [
    ...leads.map((l) => ({ type: 'lead', title: `Lead: ${l.first_name} ${l.last_name}`, desc: l.company ?? null, when: l.created_at })),
    ...contacts.map((c) => ({ type: 'contact', title: `Contact: ${c.first_name} ${c.last_name}`, desc: c.company ?? null, when: c.created_at })),
    ...deals.map((d) => ({ type: 'deal', title: `Opportunity: ${d.title}`, desc: `Value ${Number(d.value ?? 0).toLocaleString()}`, when: d.created_at })),
  ].sort((a, b) => (a.when < b.when ? 1 : -1))

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Customer Timeline</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Unified feed of lead, contact, and opportunity activity</p>
        </div>
        <Link to="/crm" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>Back to CRM</Link>
      </div>

      {entries.length === 0 ? (
        <EmptyState title="No timeline activity" description="Add leads, contacts, or opportunities to populate the timeline." />
      ) : (
        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
          {entries.map((e, i) => (
            <div key={i} style={{ padding: '0.75rem 1rem', borderLeft: '3px solid #1a237e', background: '#fafafa', borderRadius: '0 6px 6px 0', marginBottom: '0.25rem' }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'start', gap: '0.5rem' }}>
                <div style={{ fontWeight: '700', color: '#1a237e' }}>{e.title}</div>
                <div style={{ fontSize: '0.75rem', color: '#6b7280', whiteSpace: 'nowrap' }}>{new Date(e.when).toLocaleDateString()}</div>
              </div>
              {e.desc && <div style={{ fontSize: '0.85rem', color: '#4b5563', marginTop: '0.2rem' }}>{e.desc}</div>}
            </div>
          ))}
        </div>
      )}
    </div>
  )
}



