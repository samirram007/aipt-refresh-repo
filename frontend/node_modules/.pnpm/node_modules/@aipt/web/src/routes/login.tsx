import { useEffect, useState } from 'react'
import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { getApiErrorMessage, toast } from '@aipt/shared'
import { useAuth } from '../lib/authProvider'

const DEMO_CREDENTIALS: Record<string, { admin: string; employee: string }> = {
  northwind: { admin: 'ava@northwind.test', employee: 'tom@northwind.test' },
  east: { admin: 'ava@northwind.test', employee: 'tom@northwind.test' },
  west: { admin: 'ava@northwind.test', employee: 'tom@northwind.test' },
  ns: { admin: 'ava@northwind.test', employee: 'tom@northwind.test' },
  'blue-harbor': { admin: 'maya@blueharbor.test', employee: 'ruben@blueharbor.test' },
  freight: { admin: 'maya@blueharbor.test', employee: 'ruben@blueharbor.test' },
  bhw: { admin: 'maya@blueharbor.test', employee: 'ruben@blueharbor.test' },
  sunrise: { admin: 'liam@sunrise.test', employee: 'grace@sunrise.test' },
  srs: { admin: 'liam@sunrise.test', employee: 'grace@sunrise.test' },
  online: { admin: 'liam@sunrise.test', employee: 'grace@sunrise.test' },
  wholesale: { admin: 'liam@sunrise.test', employee: 'grace@sunrise.test' },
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
  const { login, isLoggingIn, isAuthenticated, isAuthLoading } = useAuth()
  const navigate = useNavigate()

  useEffect(() => {
    if (!isAuthLoading && isAuthenticated) {
      navigate({ to: '/erp', replace: true })
    }
  }, [isAuthenticated, isAuthLoading, navigate])

  if (isAuthenticated) {
    return (
      <div style={{ maxWidth: '400px', margin: '3rem auto', padding: '2rem' }}>
        <p>Loading your workspace…</p>
      </div>
    )
  }

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    try {
      await login(email, password)
    } catch (err) {
      const message = getApiErrorMessage(err, 'Login failed')
      setError(message)
      toast.error('Sign-in failed', message)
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
        <button type="submit" disabled={isLoggingIn} style={{ padding: '0.5rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: isLoggingIn ? 'not-allowed' : 'pointer' }}>
          {isLoggingIn ? 'Logging in...' : 'Login'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/register" style={{ color: '#1a237e' }}>Don't have an account? Register</Link>
      </p>
    </div>
  )
}
