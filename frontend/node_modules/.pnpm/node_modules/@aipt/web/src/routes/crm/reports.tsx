import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../../components/Spinner'

export const Route = createFileRoute('/crm/reports')({
  component: ReportsPage,
})

function ReportsPage() {
  const [contactsQ, leadsQ, dealsQ] = [
    useQuery({ queryKey: ['contacts'], queryFn: () => API.crm.contacts.list(), enabled: !!localStorage.getItem('token') }),
    useQuery({ queryKey: ['leads'], queryFn: () => API.crm.leads.list(), enabled: !!localStorage.getItem('token') }),
    useQuery({ queryKey: ['deals'], queryFn: () => API.crm.deals.list(), enabled: !!localStorage.getItem('token') }),
  ]

  const loading = contactsQ.isLoading || leadsQ.isLoading || dealsQ.isLoading
  const error = contactsQ.error || leadsQ.error || dealsQ.error

  if (loading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading reports…</p>
      </div>
    )
  }
  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
        <p>Error loading reports.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String(error)}</p>
      </div>
    )
  }

  const contacts: any[] = (contactsQ as any)?.data?.data ?? []
  const leads: any[] = (leadsQ as any)?.data?.data ?? []
  const deals: any[] = (dealsQ as any)?.data?.data ?? []

  const customers = contacts.filter((c) => c.type === 'customer').length
  const vendors = contacts.filter((c) => c.type === 'vendor').length
  const totalDealValue = deals.reduce((sum, d) => sum + Number(d.value || 0), 0)
  const openDeals = deals.filter((d) => !['closed_won', 'closed_lost'].includes(d.stage)).length
  const wonValue = deals.filter((d) => d.stage === 'closed_won').reduce((sum, d) => sum + Number(d.value || 0), 0)
  const leadStatuses: Record<string, number> = {}
  leads.forEach((l) => { leadStatuses[l.status] = (leadStatuses[l.status] || 0) + 1 })

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Reports</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>CRM and ERP aggregated business metrics</p>
        </div>
        <Link to="/crm" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>Back to CRM</Link>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(180px, 1fr))', gap: '1rem', marginBottom: '1.5rem' }}>
        <div style={{ padding: '1rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Customers</div>
          <div style={{ fontSize: '1.5rem', fontWeight: '700' }}>{customers}</div>
        </div>
        <div style={{ padding: '1rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Vendors</div>
          <div style={{ fontSize: '1.5rem', fontWeight: '700' }}>{vendors}</div>
        </div>
        <div style={{ padding: '1rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Open Opportunities</div>
          <div style={{ fontSize: '1.5rem', fontWeight: '700' }}>{openDeals}</div>
        </div>
        <div style={{ padding: '1rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Pipeline Value</div>
          <div style={{ fontSize: '1.5rem', fontWeight: '700' }}>{totalDealValue.toLocaleString()}</div>
        </div>
        <div style={{ padding: '1rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280' }}>Won Value</div>
          <div style={{ fontSize: '1.5rem', fontWeight: '700' }}>{wonValue.toLocaleString()}</div>
        </div>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1rem' }}>
        <section style={{ padding: '1.25rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <h3 style={{ marginTop: 0, fontSize: '0.9rem', color: '#1a237e' }}>Leads by Status</h3>
          <div style={{ marginTop: '0.75rem', display: 'flex', flexDirection: 'column', gap: '0.35rem' }}>
            {Object.entries(leadStatuses).map(([status, count]) => (
              <div key={status} style={{ display: 'flex', justifyContent: 'space-between', fontSize: '0.875rem' }}>
                <span style={{ color: '#4b5563' }}>{status.replace(/_/g, ' ')}</span>
                <span style={{ fontWeight: '600' }}>{count}</span>
              </div>
            ))}
            {Object.keys(leadStatuses).length === 0 && <div style={{ color: '#9ca3af', fontSize: '0.8rem' }}>No leads</div>}
          </div>
        </section>

      </div>
    </div>
  )
}




