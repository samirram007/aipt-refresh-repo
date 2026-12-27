import { useState } from 'react'
import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/register')({
  component: RegisterPage,
})

interface RegistrationResult {
  organizationName: string
  domain: string
  domainUrl: string
  database?: string
}

function formatApiError(err: any): string {
  const data = err?.response?.data
  if (data?.errors && typeof data.errors === 'object') {
    const first = Object.values(data.errors)[0]
    if (Array.isArray(first) && first.length) return String(first[0])
  }
  return data?.message ?? 'Registration failed'
}

function RegisterPage() {
  const [form, setForm] = useState({
    name: '', email: '', password: '', passwordConfirmation: '',
    organizationName: '', organizationSlug: '',
    fiscalYear: new Date().getFullYear(),
    domain: '',
  })
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const [result, setResult] = useState<RegistrationResult | null>(null)
  const navigate = useNavigate()

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const data: any = await API.auth.register({
        ...form,
        domain: form.domain.trim() || null,
      })
      localStorage.setItem('token', data.token ?? data.accessToken ?? '')
      if (data.organization) {
        localStorage.setItem('organization', JSON.stringify(data.organization))
      }
      setResult({
        organizationName: data.organization?.name ?? form.organizationName,
        domain: data.domain ?? data.organization?.domain ?? '',
        domainUrl: data.domainUrl ?? data.organization?.domainUrl ?? '',
        database: data.database ?? data.organization?.tenantDatabase,
      })
    } catch (err: any) {
      setError(formatApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const update = (field: keyof typeof form) => (e: React.ChangeEvent<HTMLInputElement>) =>
    setForm((f) => ({ ...f, [field]: field === 'fiscalYear' ? Number(e.target.value) : e.target.value }))

  if (result) {
    return (
      <div style={{ maxWidth: '550px', margin: '2rem auto', padding: '2rem' }}>
        <h1>Tenant Created</h1>
        <p style={{ color: '#555' }}>
          Your dedicated database and domain are ready for <strong>{result.organizationName}</strong>.
        </p>
        <div style={{ padding: '1rem', background: '#f5f5f5', borderRadius: '8px', display: 'flex', flexDirection: 'column', gap: '0.5rem' }}>
          <div>
            <strong>Domain:</strong>{' '}
            {result.domainUrl ? (
              <a href={result.domainUrl} style={{ color: '#1a237e' }}>{result.domain}</a>
            ) : (
              result.domain
            )}
          </div>
          {result.database && (
            <div><strong>Database:</strong> {result.database}</div>
          )}
        </div>
        <div style={{ display: 'flex', gap: '0.75rem', marginTop: '1.5rem' }}>
          {result.domainUrl && (
            <a
              href={result.domainUrl}
              style={{ padding: '0.75rem 1rem', background: '#1a237e', color: 'white', borderRadius: '4px', textDecoration: 'none' }}
            >
              Open Tenant App
            </a>
          )}
          <button
            type="button"
            onClick={() => navigate({ to: '/dashboard' })}
            style={{ padding: '0.75rem 1rem', background: '#e5e7eb', color: '#111827', border: 'none', borderRadius: '4px', cursor: 'pointer' }}
          >
            Go to Dashboard
          </button>
        </div>
      </div>
    )
  }

  return (
    <div style={{ maxWidth: '550px', margin: '2rem auto', padding: '2rem' }}>
      <h1>Start Your Free Trial</h1>
      <p style={{ color: '#666' }}>Register to create your own dedicated database, domain and tenant workspace.</p>
      <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
        <input placeholder="Your name" value={form.name} onChange={update('name')} required style={inputStyle} />
        <input type="email" placeholder="Email" value={form.email} onChange={update('email')} required style={inputStyle} />
        <input type="password" placeholder="Password" value={form.password} onChange={update('password')} required minLength={6} style={inputStyle} />
        <input type="password" placeholder="Confirm password" value={form.passwordConfirmation} onChange={update('passwordConfirmation')} required style={inputStyle} />
        <hr style={{ margin: '0.5rem 0', border: 'none', borderTop: '1px solid #ddd' }} />
        <input placeholder="Company name" value={form.organizationName} onChange={update('organizationName')} required style={inputStyle} />
        <input placeholder="Your app subdomain (e.g. acme)" value={form.organizationSlug} onChange={update('organizationSlug')} required pattern="[a-z0-9-]+" style={inputStyle} />
        <input type="number" placeholder="Fiscal year (e.g. 2026)" value={form.fiscalYear} onChange={update('fiscalYear')} required min={2000} max={2100} style={inputStyle} />
        <input placeholder="Custom domain (optional, e.g. erp.mycompany.com)" value={form.domain} onChange={update('domain')} style={inputStyle} />
        {form.organizationSlug && (
          <p style={{ margin: 0, color: '#555', fontSize: '0.85rem' }}>
            Default domain: <strong>{form.organizationSlug.toLowerCase()}.{import.meta.env.VITE_PLATFORM_DOMAIN ?? 'yourdomain.com'}</strong>
          </p>
        )}
        {error && <div style={{ color: 'red', fontSize: '0.875rem' }}>{error}</div>}
        <button type="submit" disabled={loading} style={{ padding: '0.75rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: loading ? 'not-allowed' : 'pointer', fontSize: '1rem' }}>
          {loading ? 'Creating your tenant...' : 'Create My Tenant'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/login" style={{ color: '#1a237e' }}>Already have an account? Login</Link>
      </p>
    </div>
  )
}

const inputStyle = { padding: '0.6rem', border: '1px solid #ccc', borderRadius: '4px', fontSize: '1rem' } as const
