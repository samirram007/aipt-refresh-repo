import { useState } from 'react'
import { createFileRoute, redirect, useNavigate } from '@tanstack/react-router'
import { PlatformUserLoginSchema } from '@aipt/shared'
import { apiErrorMessage, platformApi } from '../lib/api'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/login')({
  beforeLoad: ({ context }) => {
    if (context.auth.isAuthenticated()) {
      throw redirect({ to: '/' })
    }
  },
  component: LoginPage,
})

function LoginPage() {
  const { login } = useAuth()
  const navigate = useNavigate()
  const [email, setEmail] = useState('admin@platform.local')
  const [password, setPassword] = useState('Password123!')
  const [fieldErrors, setFieldErrors] = useState<{ email?: string; password?: string }>({})
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  async function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    setError('')

    const parsed = PlatformUserLoginSchema.safeParse({ email, password })

    if (!parsed.success) {
      const errors: { email?: string; password?: string } = {}

      for (const issue of parsed.error.issues) {
        const field = issue.path[0]

        if (field === 'email' || field === 'password') {
          errors[field] = issue.message
        }
      }

      setFieldErrors(errors)
      return
    }

    setFieldErrors({})
    setLoading(true)

    try {
      const response = await platformApi.auth.login(parsed.data)
      login(response.token, response.admin)
      navigate({ to: '/' })
    } catch (err) {
      setError(apiErrorMessage(err))
    } finally {
      setLoading(false)
    }
  }

  return (
    <section className="auth-page">
      <div className="auth-card">
        <h1>Platform admin login</h1>
        <p className="muted">Sign in with a platform administrator account.</p>

        <form onSubmit={handleSubmit} className="stack" noValidate>
          <label className="field">
            <span>Email</span>
            <input
              className="input"
              type="email"
              value={email}
              autoComplete="username"
              onChange={(event) => setEmail(event.target.value)}
              required
            />
            {fieldErrors.email && <span className="field-error">{fieldErrors.email}</span>}
          </label>

          <label className="field">
            <span>Password</span>
            <input
              className="input"
              type="password"
              value={password}
              autoComplete="current-password"
              onChange={(event) => setPassword(event.target.value)}
              required
            />
            {fieldErrors.password && <span className="field-error">{fieldErrors.password}</span>}
          </label>

          {error && (
            <div className="alert alert-error" role="alert">
              {error}
            </div>
          )}

          <button type="submit" className="btn btn-primary" disabled={loading}>
            {loading ? 'Signing in…' : 'Sign in'}
          </button>
        </form>
      </div>
    </section>
  )
}
