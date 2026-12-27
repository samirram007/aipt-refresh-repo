import { useState } from 'react'
import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/register')({
  component: RegisterPage,
})

function RegisterPage() {
  const [form, setForm] = useState({
    name: '', email: '', password: '', passwordConfirmation: '',
    organizationName: '', organizationSlug: '',
    fiscalYear: new Date().getFullYear(),
  })
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const navigate = useNavigate()

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const data = await API.auth.register(form)
      localStorage.setItem('token', data.token ?? '')
      if (data.organization) {
        localStorage.setItem('organization', JSON.stringify(data.organization))
      }
      navigate({ to: '/' })
    } catch (err: any) {
      const message = err.response?.data?.message
      const errors = err.response?.data?.errors
      setError(message ?? (errors ? JSON.stringify(errors) : 'Registration failed'))
    } finally {
      setLoading(false)
    }
  }

  const update = (field: keyof typeof form) => (e: React.ChangeEvent<HTMLInputElement>) =>
    setForm((f) => ({ ...f, [field]: field === 'fiscalYear' ? Number(e.target.value) : e.target.value }))

  return (
    <div style={{ maxWidth: '500px', margin: '3rem auto', padding: '2rem' }}>
      <h1>Register</h1>
      <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
        <input placeholder="Your name" value={form.name} onChange={update('name')} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input type="email" placeholder="Email" value={form.email} onChange={update('email')} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input type="password" placeholder="Password" value={form.password} onChange={update('password')} required minLength={6} style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input type="password" placeholder="Confirm password" value={form.passwordConfirmation} onChange={update('passwordConfirmation')} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <hr style={{ margin: '0.5rem 0', border: 'none', borderTop: '1px solid #ddd' }} />
        <input placeholder="Organization name" value={form.organizationName} onChange={update('organizationName')} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input placeholder="Organization slug (e.g. my-company)" value={form.organizationSlug} onChange={update('organizationSlug')} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input type="number" placeholder="Fiscal year" value={form.fiscalYear} onChange={update('fiscalYear')} required min={2000} max={2100} style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        {error && <div style={{ color: 'red', fontSize: '0.875rem' }}>{error}</div>}
        <button type="submit" disabled={loading} style={{ padding: '0.5rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: loading ? 'not-allowed' : 'pointer' }}>
          {loading ? 'Creating account...' : 'Register'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/login" style={{ color: '#1a237e' }}>Already have an account? Login</Link>
      </p>
    </div>
  )
}
