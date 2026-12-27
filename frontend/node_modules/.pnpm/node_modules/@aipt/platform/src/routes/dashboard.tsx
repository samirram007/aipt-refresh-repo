import { useCallback, useEffect, useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/dashboard')({
  component: DashboardPage,
})

interface OrganizationInfo {
  id: string
  name: string
  slug: string
  subdomain: string | null
  tenantDatabase: string | null
  schemaName: string | null
  plan: string
  status: string
  fiscalYear: number | null
  domain: string | null
  domainUrl?: string | null
  domains: { id: string; domain: string; isPrimary: boolean; status: string }[]
  companies: { id: string; name: string; code: string; currency: string; isActive: boolean }[]
}

function errorMessage(err: any): string {
  return err?.response?.data?.message ?? err?.message ?? 'Request failed'
}

function DashboardPage() {
  const token = typeof localStorage !== 'undefined' ? localStorage.getItem('token') : null
  const [organization, setOrganization] = useState<OrganizationInfo | null>(null)
  const [loading, setLoading] = useState(!!token)
  const [error, setError] = useState('')
  const [newDomain, setNewDomain] = useState('')
  const [domainError, setDomainError] = useState('')
  const [message, setMessage] = useState('')

  const loadOrganization = useCallback(async () => {
    if (!token) return
    try {
      const response: any = await API.platform.company()
      setOrganization(response.data)
      setError('')
    } catch (err: any) {
      setError(errorMessage(err))
    } finally {
      setLoading(false)
    }
  }, [token])

  useEffect(() => {
    loadOrganization()
  }, [loadOrganization])

  async function handleAddDomain(e: React.FormEvent) {
    e.preventDefault()
    setDomainError('')
    setMessage('')
    try {
      await API.platform.domains.create({ domain: newDomain.trim().toLowerCase() })
      setNewDomain('')
      setMessage('Domain created.')
      await loadOrganization()
    } catch (err: any) {
      setDomainError(errorMessage(err))
    }
  }

  async function handleRemoveDomain(domainId: string) {
    if (!window.confirm('Delete this domain?')) return
    setDomainError('')
    setMessage('')
    try {
      await API.platform.domains.remove(domainId)
      setMessage('Domain removed.')
      await loadOrganization()
    } catch (err: any) {
      setDomainError(errorMessage(err))
    }
  }

  return (
    <div style={{ padding: '3rem 2rem', maxWidth: '960px', margin: '0 auto' }}>
      <h1>Dashboard</h1>
      <p style={{ color: '#666', marginBottom: '2rem' }}>Welcome to your AIPT ERP dashboard</p>

      {token && (
        <section style={{ marginBottom: '2rem', padding: '1.5rem', background: '#e8eaf6', borderRadius: '8px' }}>
          <h2 style={{ marginTop: 0 }}>Your Tenant</h2>
          {loading && <p style={{ color: '#555' }}>Loading tenant details…</p>}
          {!loading && error && (
            <div>
              <p style={{ color: '#b91c1c' }}>{error}</p>
              <button type="button" onClick={loadOrganization} style={buttonStyle}>Retry</button>
            </div>
          )}
          {!loading && organization && (
            <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
              <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(180px, 1fr))', gap: '0.75rem' }}>
                <div><strong>Organization:</strong> {organization.name}</div>
                <div><strong>Status:</strong> {organization.status}</div>
                <div><strong>Fiscal Year:</strong> {organization.fiscalYear ?? '—'}</div>
                <div><strong>Database:</strong> {organization.tenantDatabase ?? '—'}</div>
                <div><strong>Primary Domain:</strong> {organization.domain ?? '—'}</div>
                <div><strong>Plan:</strong> {organization.plan}</div>
              </div>

              <div>
                <h3 style={{ marginBottom: '0.5rem' }}>Domains</h3>
                <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
                  {organization.domains.map((domain) => (
                    <div
                      key={domain.id}
                      style={{
                        display: 'flex',
                        justifyContent: 'space-between',
                        alignItems: 'center',
                        gap: '0.5rem',
                        padding: '0.5rem 0.75rem',
                        background: '#fff',
                        borderRadius: '6px',
                      }}
                    >
                      <span>
                        {domain.domain}
                        {domain.isPrimary && <em style={{ marginLeft: '0.5rem', color: '#555', fontSize: '0.8rem' }}>primary</em>}
                      </span>
                      {!domain.isPrimary && (
                        <button type="button" onClick={() => handleRemoveDomain(domain.id)} style={{ ...buttonStyle, background: '#b91c1c' }}>
                          Remove
                        </button>
                      )}
                    </div>
                  ))}
                </div>
                <form onSubmit={handleAddDomain} style={{ display: 'flex', gap: '0.5rem', marginTop: '0.75rem', flexWrap: 'wrap' }}>
                  <input
                    placeholder="Add custom domain (e.g. erp.mycompany.com)"
                    value={newDomain}
                    onChange={(e) => setNewDomain(e.target.value)}
                    required
                    style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px', flex: 1, minWidth: 220 }}
                  />
                  <button type="submit" style={buttonStyle}>Add Domain</button>
                </form>
                {domainError && <p style={{ color: '#b91c1c', fontSize: '0.875rem' }}>{domainError}</p>}
                {message && <p style={{ color: '#166534', fontSize: '0.875rem' }}>{message}</p>}
              </div>

              {organization.companies.length > 0 && (
                <div>
                  <h3 style={{ marginBottom: '0.5rem' }}>Companies</h3>
                  <div style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap' }}>
                    {organization.companies.map((company) => (
                      <span key={company.id} style={{ padding: '0.35rem 0.65rem', background: '#fff', borderRadius: '9999px', fontSize: '0.85rem' }}>
                        {company.name} ({company.code}) · {company.currency}
                      </span>
                    ))}
                  </div>
                </div>
              )}
            </div>
          )}
        </section>
      )}

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1.5rem', marginTop: '2rem' }}>
        {[
          { t: 'Accounts', c: 'View and manage chart of accounts', n: '12' },
          { t: 'Invoices', c: 'View and create invoices', n: '45' },
          { t: 'Contacts', c: 'Manage contacts and leads', n: '89' },
          { t: 'Deals', c: 'View sales pipeline', n: '23' },
          { t: 'Documents', c: 'Store, share and track documents', n: '0' },
        ].map((f) => (
          <div key={f.t} style={{ padding: '1.5rem', background: '#f5f5f5', borderRadius: '8px' }}>
            <div style={{ fontSize: '2rem', marginBottom: '0.5rem' }}>{f.t}</div>
            <h3 style={{ marginTop: 0 }}>{f.n}</h3>
            <p style={{ color: '#555', fontSize: '0.875rem' }}>{f.c}</p>
          </div>
        ))}
      </div>
      <div style={{ marginTop: '2rem', padding: '1rem', background: '#e8eaf6', borderRadius: '8px' }}>
        <h3>Recent Activity</h3>
        <p style={{ color: '#666', fontSize: '0.875rem' }}>No recent activity</p>
      </div>
    </div>
  )
}

const buttonStyle = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' } as const
