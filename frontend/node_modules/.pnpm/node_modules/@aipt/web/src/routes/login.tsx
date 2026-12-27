import { useState } from 'react'
import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { useLoginMutation } from '../features/auth/queries'
import { auth } from '../lib/auth'

const DEMO_CREDENTIALS: Record<string, { admin: string; employee: string }> = {
  northwind: { admin: 'ava@northwind.test', employee: 'tom@northwind.test' },
  'blue-harbor': { admin: 'maya@blueharbor.test', employee: 'ruben@blueharbor.test' },
  sunrise: { admin: 'liam@sunrise.test', employee: 'liam@sunrise.test' },
}

export const Route = createFileRoute('/login')({
  component: LoginPage,
})

function LoginPage() {
  const subdomain = typeof window !== 'undefined' ? window.location.hostname.split('.')[0].toLowerCase() : ''
  const demo = DEMO_CREDENTIALS[subdomain]
  const [email, setEmail] = useState(demo?.admin ?? 'ava@northwind.test')
  const [password, setPassword] = useState('Password123!')
  const [error, setError] = useState('')
  const navigate = useNavigate()
  const loginMutation = useLoginMutation()

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    try {
      const data = await loginMutation.mutateAsync({ email, password })
      const token = data.token ?? (data as any).accessToken ?? ''
      auth.setToken(token)
      if (data.organization) {
        auth.setOrganization(data.organization as any)
      }
      navigate({ to: '/' })
    } catch (err: any) {
      setError(err.response?.data?.error ?? 'Login failed')
    }
  }

  return (
    <div style={{ maxWidth: '400px', margin: '3rem auto', padding: '2rem' }}>
      <h1>Login</h1>
      {demo && (
        <div style={{ background: '#f0f4ff', border: '1px solid #c7d2fe', borderRadius: '6px', padding: '0.75rem', marginBottom: '1rem', fontSize: '0.85rem' }}>
          <strong>Demo credentials for {subdomain}</strong>
          <div>Admin: {demo.admin}</div>
          <div>Employee: {demo.employee}</div>
          <div>Password: Password123!</div>
        </div>
      )}
      <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
        <input type="email" placeholder="Email" value={email} onChange={(e) => setEmail(e.target.value)} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        <input type="password" placeholder="Password" value={password} onChange={(e) => setPassword(e.target.value)} required style={{ padding: '0.5rem', border: '1px solid #ccc', borderRadius: '4px' }} />
        {error && <div style={{ color: 'red', fontSize: '0.875rem' }}>{error}</div>}
        <button type="submit" disabled={loginMutation.isPending} style={{ padding: '0.5rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: loginMutation.isPending ? 'not-allowed' : 'pointer' }}>
          {loginMutation.isPending ? 'Logging in...' : 'Login'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/register" style={{ color: '#1a237e' }}>Don't have an account? Register</Link>
      </p>
    </div>
  )
}
