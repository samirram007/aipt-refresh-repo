import { useCallback, useEffect, useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/dashboard')({
  component: DashboardPage,
})

interface TenantInfo {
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
  companies: { id: string; name: string; code: string; currency: string; isActive: boolean; subdomain?: string | null }[]
}

function errorMessage(err: any): string {
  return err?.response?.data?.message ?? err?.message ?? 'Request failed'
}

// The company app sign-in page. The user must log in again in the company app.
function companyDashboardUrl(subdomain?: string | null): string {
  const envUrl = import.meta.env.VITE_TENANT_APP_URL as string | undefined
  if (envUrl) return `${envUrl.replace(/\/$/, '')}/login`
  const prefix = subdomain ? `${subdomain}.` : ''
  if (typeof window === 'undefined') return `http://${prefix}localhost:5174/login`
  const { protocol, hostname } = window.location
  const port = hostname === 'localhost' || hostname === '127.0.0.1' ? ':5174' : ''
  const baseHost = hostname === '127.0.0.1' ? 'localhost' : hostname
  return `${protocol}//${prefix}${baseHost}${port}/login`
}

function DashboardPage() {
  const token = typeof localStorage !== 'undefined' ? localStorage.getItem('token') : null
  const [tenant, setTenant] = useState<TenantInfo | null>(null)
  const [loading, setLoading] = useState(!!token)
  const [error, setError] = useState('')
  const [newDomain, setNewDomain] = useState('')
  const [domainError, setDomainError] = useState('')
  const [message, setMessage] = useState('')
  const [companyForm, setCompanyForm] = useState({ name: '', code: '', currency: 'USD' })
  const [currencies, setCurrencies] = useState<{ code: string; name: string; symbol?: string | null }[]>([])
  const [companyError, setCompanyError] = useState('')
  const [companyLoading, setCompanyLoading] = useState(false)

  useEffect(() => {
    if (!token) return
    let active = true
    API.currencies
      .list()
      .then((response: any) => {
        if (!active) return
        const list: { code: string; name: string; symbol?: string | null }[] = Array.isArray(response?.data) ? response.data : []
        setCurrencies(list)
        setCompanyForm((f) => {
          if (f.currency === 'USD' && list.length > 0 && !list.some((c) => c.code === 'USD')) {
            return { ...f, currency: list[0].code }
          }
          return f
        })
      })
      .catch(() => {
        // Keep the default USD option when the currency list cannot load.
      })
    return () => {
      active = false
    }
  }, [token])

  const loadTenant = useCallback(async () => {
    if (!token) return
    try {
      const response: any = await API.platform.company()
      setTenant(response.data)
      setError('')
     } catch (err: any) {
       if (err?.response?.status !== 404) {
         setError(errorMessage(err))
       } else {
         setTenant(null)
         setError('')
       }
     } finally {
      setLoading(false)
    }
  }, [token])

  useEffect(() => {
    loadTenant()
  }, [loadTenant])

  async function handleAddDomain(e: React.FormEvent) {
    e.preventDefault()
    setDomainError('')
    setMessage('')
    try {
      await API.platform.domains.create({ domain: newDomain.trim().toLowerCase() })
      setNewDomain('')
      setMessage('Domain created.')
      await loadTenant()
    } catch (err: any) {
      setDomainError(errorMessage(err))
    }
  }

  async function handleCreateCompany(e: React.FormEvent) {
    e.preventDefault()
    setCompanyError('')
    setCompanyLoading(true)
    try {
      await API.platform.companies.create({
        name: companyForm.name.trim(),
        code: companyForm.code.trim().toUpperCase(),
        currency: companyForm.currency.trim().toUpperCase() || undefined,
        isActive: true,
      })
      setCompanyForm({ name: '', code: '', currency: 'USD' })
      setMessage('Company created.')
      await loadTenant()
    } catch (err: any) {
      setCompanyError(errorMessage(err))
    } finally {
      setCompanyLoading(false)
    }
  }

  async function handleRemoveDomain(domainId: string) {
    if (!window.confirm('Delete this domain?')) return
    setDomainError('')
    setMessage('')
    try {
      await API.platform.domains.remove(domainId)
      setMessage('Domain removed.')
      await loadTenant()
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
              <button type="button" onClick={loadTenant} style={buttonStyle}>Retry</button>
            </div>
          )}
          {!loading && tenant && (
            <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
              <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(180px, 1fr))', gap: '0.75rem' }}>
                <div><strong>Tenant:</strong> {tenant.name}</div>
                <div><strong>Status:</strong> {tenant.status}</div>
                <div><strong>Fiscal Year:</strong> {tenant.fiscalYear ?? '—'}</div>
                <div><strong>Database:</strong> {tenant.tenantDatabase ?? '—'}</div>
                <div><strong>Primary Domain:</strong> {tenant.domain ?? '—'}</div>
                <div><strong>Plan:</strong> {tenant.plan}</div>
              </div>

              <div>
                <h3 style={{ marginBottom: '0.5rem' }}>Domains</h3>
                <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
                  {tenant.domains.map((domain) => (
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

              <div>
                <h3 style={{ marginBottom: '0.5rem' }}>Companies</h3>
                <p style={{ color: '#555', fontSize: '0.85rem', marginTop: 0 }}>
                  Each company has its own dashboard. To open it, sign in again in the company app.
                </p>
                {tenant.companies.length > 0 ? (
                  <div style={{ display: 'flex', flexDirection: 'column', gap: '0.5rem', marginBottom: '0.75rem' }}>
                    {tenant.companies.map((company) => (
                      <div
                        key={company.id}
                        style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '0.5rem', padding: '0.5rem 0.75rem', background: '#fff', borderRadius: '6px' }}
                      >
                        <span style={{ fontSize: '0.9rem' }}>
                          {company.name} ({company.code}) · {company.currency}
                        </span>
                        <a href={companyDashboardUrl(company.subdomain)} style={{ ...buttonStyle, textDecoration: 'none', whiteSpace: 'nowrap' }}>
                          Open Company Dashboard
                        </a>
                      </div>
                    ))}
                  </div>
                ) : (
                  <p style={{ color: '#555', fontSize: '0.875rem', marginTop: 0 }}>You have no company yet. Create your first company below.</p>
                )}
                <form onSubmit={handleCreateCompany} style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap' }}>
                  <input
                    placeholder="Company name (e.g. Acme Corp)"
                    value={companyForm.name}
                    onChange={(e) => setCompanyForm((f) => ({ ...f, name: e.target.value }))}
                    required
                    style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px', flex: 1, minWidth: 200 }}
                  />
                  <input
                    placeholder="Code (e.g. ACME)"
                    value={companyForm.code}
                    onChange={(e) => setCompanyForm((f) => ({ ...f, code: e.target.value.toUpperCase() }))}
                    required
                    maxLength={20}
                    style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px', width: 130 }}
                  />
                  <select
                    aria-label="Currency"
                    value={companyForm.currency}
                    onChange={(e) => setCompanyForm((f) => ({ ...f, currency: e.target.value }))}
                    style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px', width: 170 }}
                  >
                    {(currencies.length > 0 ? currencies : [{ code: 'USD', name: 'US Dollar' }]).map((currency) => (
                      <option key={currency.code} value={currency.code}>
                        {currency.code} - {currency.name}
                      </option>
                    ))}
                  </select>
                  <button type="submit" disabled={companyLoading} style={buttonStyle}>
                    {companyLoading ? 'Creating...' : 'Create Company'}
                  </button>
                </form>
                {companyError && <p style={{ color: '#b91c1c', fontSize: '0.875rem' }}>{companyError}</p>}
              </div>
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
