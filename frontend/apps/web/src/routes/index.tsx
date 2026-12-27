import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../components/Spinner'
import { Card, CardContent, CardHeader, CardTitle } from '../components/ui/card'

interface StatCard {
  title: string
  value: string | number
  subtitle: string
  href?: string
}

export const Route = createFileRoute('/')({
  component: DashboardPage,
})

function DashboardPage() {
  const {
    data: contacts,
    isLoading: contactsLoading,
  } = useQuery({
    queryKey: ['contacts'],
    queryFn: () => API.crm.contacts.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const {
    data: leads,
    isLoading: leadsLoading,
  } = useQuery({
    queryKey: ['leads'],
    queryFn: () => API.crm.leads.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const {
    data: deals,
    isLoading: dealsLoading,
  } = useQuery({
    queryKey: ['deals'],
    queryFn: () => API.crm.deals.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const loading = contactsLoading || leadsLoading || dealsLoading
  const hasError = false

  const conList: any[] = contacts?.data ?? []
  const leadList: any[] = leads?.data ?? []
  const dealList: any[] = deals?.data ?? []

  const totalDealValue = dealList.reduce((sum, d) => sum + Number(d.value || 0), 0)
  const qualifiedLeads = leadList.filter((l) => l.status === 'qualified').length
  const openDeals = dealList.filter((d) => !['closed_won', 'closed_lost'].includes(d.stage)).length

  const cards: StatCard[] = [
    { title: 'Contacts', value: conList.length, subtitle: 'CRM contacts', href: '/crm/contacts' },
    { title: 'Leads', value: leadList.length, subtitle: qualifiedLeads + ' qualified', href: '/crm/leads' },
    { title: 'Opportunities', value: dealList.length, subtitle: openDeals + ' open', href: '/crm/deals' },
    { title: 'Pipeline Value', value: totalDealValue.toLocaleString(), subtitle: 'Open deal value', href: '/crm/pipeline' },
  ]

  const host = typeof window !== 'undefined' ? window.location.hostname : ''
  const isLocalhost = host === 'localhost' || host === '127.0.0.1'

  if (isLocalhost) {
    const tenants = [
      { slug: 'northwind', name: 'Northwind Traders', url: 'http://northwind.demo.localhost:5174/' },
      { slug: 'blue-harbor', name: 'Blue Harbor Logistics', url: 'http://blue-harbor.demo.localhost:5174/' },
      { slug: 'sunrise', name: 'Sunrise Retail', url: 'http://sunrise.demo.localhost:5174/' },
    ]
    return (
      <div style={{ padding: '2rem', maxWidth: '640px', margin: '0 auto' }}>
        <h1>Select a tenant</h1>
        <p style={{ color: '#555' }}>Choose a tenant to open its ERP.</p>
        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem', marginTop: '1.5rem' }}>
          {tenants.map((t) => (
            <a key={t.slug} href={t.url} style={{ display: 'block', padding: '1rem', border: '1px solid #e2e8f0', borderRadius: '8px', textDecoration: 'none', color: '#1a237e', background: '#f5f7fa' }}>
              <strong>{t.name}</strong>
              <div style={{ fontSize: '0.85rem', color: '#6b7280' }}>{t.url}</div>
            </a>
          ))}
        </div>
      </div>
    )
  }

  return (
    <div className="p-8">
      {!localStorage.getItem('token') ? (
        <div style={{ padding: '2rem', textAlign: 'center' }}>
          <p>Please log in to view the dashboard.</p>
          <a href="/login" style={{ color: '#1a237e' }}>Go to login</a>
        </div>
      ) : hasError ? (
        <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
          <p>Error loading dashboard data.</p>
          <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String('')}</p>
        </div>
      ) : loading ? (
        <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
          <Spinner />
          <p style={{ marginTop: '0.5rem' }}>Loading dashboard…</p>
        </div>
      ) : (
        <>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            {cards.map((c) => (
              <Card key={c.title}>
                <CardHeader>
                  <CardTitle className="text-sm font-medium text-muted-foreground uppercase tracking-wide">{c.title}</CardTitle>
                </CardHeader>
                <CardContent>
                  <div className="text-2xl font-bold">{c.value}</div>
                  <p className="text-xs text-muted-foreground mt-1">{c.subtitle}</p>
                  {c.href && (
                    <Link
                      to={c.href}
                      className="mt-3 inline-block text-xs font-semibold text-primary hover:underline"
                    >
                      Open
                    </Link>
                  )}
                </CardContent>
              </Card>
            ))}
          </div>

          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1rem' }}>
            <section style={{ padding: '1.5rem', background: '#f5f7fa', borderRadius: '8px', border: '1px solid #e2e8f0' }}>
              <h3 style={{ marginTop: 0, fontSize: '0.9rem', color: '#1a237e' }}>Quick actions</h3>
              <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem', marginTop: '1rem' }}>
                <Link to="/crm/leads" style={{ padding: '0.6rem', background: '#1a237e', color: 'white', textDecoration: 'none', borderRadius: '4px', textAlign: 'center' }}>Create Lead</Link>
                <Link to="/crm/contacts" style={{ padding: '0.6rem', background: '#1a237e', color: 'white', textDecoration: 'none', borderRadius: '4px', textAlign: 'center' }}>Add Contact</Link>
              </div>
            </section>

            <section style={{ padding: '1.5rem', background: '#f5f7fa', borderRadius: '8px', border: '1px solid #e2e8f0' }}>
              <h3 style={{ marginTop: 0, fontSize: '0.9rem', color: '#1a237e' }}>Recent activity</h3>
              <div style={{ marginTop: '1rem', display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
                {[
                  { t: 'CRM contacts', n: conList.length },
                  { t: 'Qualified leads', n: qualifiedLeads },
                  { t: 'Open opportunities', n: openDeals },
                  { t: 'Pipeline value', n: totalDealValue.toLocaleString() },
                ].map((a) => (
                  <div key={a.t} style={{ display: 'flex', justifyContent: 'space-between', padding: '0.35rem 0', borderBottom: '1px solid #e2e8f0', fontSize: '0.875rem' }}>
                    <span style={{ color: '#4b5563' }}>{a.t}</span>
                    <span style={{ fontWeight: '600', color: '#111827' }}>{a.n}</span>
                  </div>
                ))}
                {conList.length === 0 && leadList.length === 0 && dealList.length === 0 && (
                  <div style={{ color: '#9ca3af', fontSize: '0.8rem', marginTop: '0.5rem' }}>No activity yet.</div>
                )}
              </div>
            </section>
          </div>
        </>
      )}
    </div>
  )
}




