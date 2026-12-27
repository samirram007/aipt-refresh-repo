import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../../components/Spinner'

export const Route = createFileRoute('/crm/organizations')({
  component: OrganizationsPage,
})

function OrganizationsPage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })

  if (isLoading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading…</p>
      </div>
    )
  }
  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
        <p>Error loading organizations.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String(error)}</p>
      </div>
    )
  }

  const org = data?.organization ?? null

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Organizations</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Your tenant organization (multi-tenant isolation)</p>
        </div>
        <Link to="/crm" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>Back to CRM</Link>
      </div>

      {org ? (
        <div style={{ padding: '1.25rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <div style={{ fontSize: '0.8rem', color: '#6b7280', textTransform: 'uppercase', letterSpacing: '0.05em' }}>Your Organization</div>
          <div style={{ fontSize: '1.25rem', fontWeight: '700', marginTop: '0.25rem' }}>{org.name}</div>
          <div style={{ marginTop: '0.5rem', fontSize: '0.875rem', color: '#4b5563' }}>
            <div><strong>Slug:</strong> {org.slug ?? '—'}</div>
            <div><strong>Fiscal Year:</strong> {org.fiscalYear ?? '—'}</div>
          </div>
          <p style={{ marginTop: '1rem', fontSize: '0.8rem', color: '#9ca3af' }}>Each organization runs on its own isolated database schema.</p>
        </div>
      ) : (
        <div style={{ padding: '2rem', textAlign: 'center', color: '#6b7280' }}>No organization found.</div>
      )}
    </div>
  )
}



