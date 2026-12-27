import { useState } from 'react'
import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { API } from '@aipt/shared'

export const Route = createFileRoute('/login')({
  component: LoginPage,
})

function LoginPage() {
  const [email, setEmail] = useState('ava@northwind.test')
  const [password, setPassword] = useState('Password123!')
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const navigate = useNavigate()

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const data: any = await API.auth.login({ email, password })
      localStorage.setItem('token', data.token ?? data.accessToken ?? '')
      if (data.organization) {
        localStorage.setItem('organization', JSON.stringify(data.organization))
      }
      navigate({ to: '/' })
    } catch (err: any) {
      setError(err.response?.data?.message ?? err.response?.data?.error ?? 'Login failed')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div style={{ maxWidth: '400px', margin: '3rem auto', padding: '2rem' }}>
      <h1>Login</h1>
      <form onSubmit={handleSubmit} style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
        <input type="email" placeholder="Email" value={email} onChange={(e) => setEmail(e.target.value)} required style={inputStyle} />
        <input type="password" placeholder="Password" value={password} onChange={(e) => setPassword(e.target.value)} required style={inputStyle} />
        {error && <div style={{ color: 'red', fontSize: '0.875rem' }}>{error}</div>}
        <button type="submit" disabled={loading} style={{ padding: '0.75rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: loading ? 'not-allowed' : 'pointer' }}>
          {loading ? 'Logging in...' : 'Login'}
        </button>
      </form>
      <p style={{ marginTop: '1rem' }}>
        <Link to="/register" style={{ color: '#1a237e' }}>Don't have an account? Register</Link>
      </p>
    </div>
  )
}

const inputStyle = { padding: '0.6rem', border: '1px solid #ccc', borderRadius: '4px', fontSize: '1rem' }