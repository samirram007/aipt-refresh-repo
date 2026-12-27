import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../../components/Spinner'

export const Route = createFileRoute('/crm/settings')({
  component: SettingsPage,
})

function SettingsPage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })

  if (isLoading) {
    return (
      <div style={{ padding: '3rem 1rem', textAlign: 'center', color: '#6b7280' }}>
        <Spinner />
        <p style={{ marginTop: '0.5rem' }}>Loading settings…</p>
      </div>
    )
  }
  if (error) {
    return (
      <div style={{ padding: '2rem', color: '#dc2626', textAlign: 'center' }}>
        <p>Error loading settings.</p>
        <p style={{ fontSize: '0.875rem', marginTop: '0.25rem' }}>{String(error)}</p>
      </div>
    )
  }

  const user = data?.user ?? null
  const org = data?.organization ?? null

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Settings</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Account and organization settings</p>
        </div>
        <Link to="/crm" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>Back to CRM</Link>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1rem' }}>
        <section style={{ padding: '1.25rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <h3 style={{ marginTop: 0, fontSize: '0.9rem', color: '#1a237e' }}>Organization</h3>
          <div style={{ marginTop: '0.75rem', fontSize: '0.875rem', color: '#4b5563' }}>
            <div><strong>Name:</strong> {org?.name ?? '—'}</div>
            <div><strong>Slug:</strong> {org?.slug ?? '—'}</div>
            <div><strong>Fiscal Year:</strong> {org?.fiscalYear ?? '—'}</div>
          </div>
        </section>

        <section style={{ padding: '1.25rem', background: '#f5f7fa', borderRadius: '8px' }}>
          <h3 style={{ marginTop: 0, fontSize: '0.9rem', color: '#1a237e' }}>Your Profile</h3>
          <div style={{ marginTop: '0.75rem', fontSize: '0.875rem', color: '#4b5563' }}>
            <div><strong>Name:</strong> {user?.name ?? '—'}</div>
            <div><strong>Email:</strong> {user?.email ?? '—'}</div>
            <div><strong>Role:</strong> {user?.role ?? '—'}</div>
            <div><strong>Organization ID:</strong> {user?.organizationId ?? '—'}</div>
          </div>
          <p style={{ marginTop: '1rem', fontSize: '0.8rem', color: '#9ca3af' }}>Profile updates can be made through your organization admin.</p>
        </section>
      </div>
    </div>
  )
}



