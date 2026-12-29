import { useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/register')({
  component: RegisterPage,
})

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
    name: '',
    email: '',
    password: '',
    passwordConfirmation: '',
  })
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const data: any = await API.auth.register(form)
      localStorage.setItem('token', data.token ?? data.accessToken ?? '')
      if (data.tenant) {
        localStorage.setItem('tenant', JSON.stringify(data.tenant))
      }
      // Full reload so the dashboard reads the new token.
      window.location.assign('/dashboard')
    } catch (err: any) {
      setError(formatApiError(err))
      setLoading(false)
    }
  }

  const update = (field: keyof typeof form) => (e: React.ChangeEvent<HTMLInputElement>) =>
    setForm((f) => ({ ...f, [field]: e.target.value }))

  return (
    <div style={{ maxWidth: '550px', margin: '2rem auto', padding: '2rem' }}>
      <h1>Create your account</h1>
      <p style={{ color: '#666' }}>
        Enter your name, email and password. Next, you can create your company.
      </p>
      <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
        <input placeholder="Your name" value={form.name} onChange={update('name')} required autoComplete="name" style={inputStyle} />
        <input type="email" placeholder="Email" value={form.email} onChange={update('email')} required autoComplete="email" style={inputStyle} />
        <input type="password" placeholder="Password" value={form.password} onChange={update('password')} required minLength={6} autoComplete="new-password" style={inputStyle} />
        <input type="password" placeholder="Confirm password" value={form.passwordConfirmation} onChange={update('passwordConfirmation')} required autoComplete="new-password" style={inputStyle} />
        {error && <div style={{ color: 'red', fontSize: '0.875rem' }}>{error}</div>}
        <button type="submit" disabled={loading} style={{ padding: '0.75rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: loading ? 'not-allowed' : 'pointer', fontSize: '1rem' }}>
          {loading ? 'Creating your account...' : 'Create account'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/login" style={{ color: '#1a237e' }}>Already have an account? Login</Link>
      </p>
    </div>
  )
}

const inputStyle = { padding: '0.6rem', border: '1px solid #ccc', borderRadius: '4px', fontSize: '1rem' } as const
