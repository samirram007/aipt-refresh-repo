import { useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { Mail, User } from '@aipt/shared/ui/icons'
import { API, getApiErrorMessage, toast } from '@aipt/shared'
import { Button } from '@/components/shadcn/ui/button'
import { Input } from '@/components/shadcn/ui/input'
import { Label } from '@/components/shadcn/ui/label'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'

export const Route = createFileRoute('/register')({
  component: RegisterPage,
})

type RegisterForm = {
  name: string
  email: string
  password: string
  passwordConfirmation: string
}

function RegisterPage() {
  const [form, setForm] = useState<RegisterForm>({
    name: '',
    email: '',
    password: '',
    passwordConfirmation: '',
  })
  const [error, setError] = useState('')
  const [fieldErrors, setFieldErrors] = useState<Record<string, string>>({})
  const [loading, setLoading] = useState(false)

  const update = (field: keyof RegisterForm) => (e: React.ChangeEvent<HTMLInputElement>) =>
    setForm((f) => ({ ...f, [field]: e.target.value }))

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setFieldErrors({})
    setLoading(true)
    try {
      const data = await API.auth.register(form)
      const token = data.token ?? data.accessToken
      if (!token) {
        throw new Error('The server did not return an access token.')
      }
      localStorage.setItem('token', token)
      if (data.tenant) {
        localStorage.setItem('tenant', JSON.stringify(data.tenant))
      }
      toast.success('Account created', 'Continue to set up your company.')
      // Full reload so the auth provider reads the new token.
      window.location.assign('/onboarding')
    } catch (err: any) {
      const apiErrors = err?.response?.data?.errors as Record<string, string[] | string> | undefined
      const firstFieldError = apiErrors
        ? Object.fromEntries(
            Object.entries(apiErrors).map(([key, messages]) => [key, Array.isArray(messages) ? messages[0] : messages])
          )
        : {}
      setFieldErrors(firstFieldError)
      const message = getApiErrorMessage(err, Object.values(firstFieldError)[0] ?? 'Registration failed')
      setError(message)
      toast.error('Registration failed', message)
      setLoading(false)
    }
  }

  return (
    <div className="mx-auto w-full max-w-md">
      <div className="mb-6">
        <h1 className="text-2xl font-semibold tracking-tight">Create your account</h1>
        <p className="mt-1 text-sm text-muted-foreground">
          Enter your name, email and password. Next, you can create your company.
        </p>
      </div>

      <Card>
        <CardHeader className="border-b">
          <CardTitle>Account details</CardTitle>
        </CardHeader>
        <CardContent className="pt-6">
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="space-y-2">
              <Label htmlFor="name">
                <User className="size-3.5" /> Full name
              </Label>
              <Input
                id="name"
                placeholder="Jane Owner"
                value={form.name}
                onChange={update('name')}
                required
                autoComplete="name"
                aria-invalid={Boolean(fieldErrors.name)}
              />
              {fieldErrors.name && <p className="text-xs text-destructive">{fieldErrors.name}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="email">
                <Mail className="size-3.5" /> Email
              </Label>
              <Input
                id="email"
                type="email"
                placeholder="jane@example.com"
                value={form.email}
                onChange={update('email')}
                required
                autoComplete="email"
                aria-invalid={Boolean(fieldErrors.email)}
              />
              {fieldErrors.email && <p className="text-xs text-destructive">{fieldErrors.email}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="password">Password</Label>
              <Input
                id="password"
                type="password"
                placeholder="At least 6 characters"
                value={form.password}
                onChange={update('password')}
                required
                minLength={6}
                autoComplete="new-password"
                aria-invalid={Boolean(fieldErrors.password)}
              />
              {fieldErrors.password && <p className="text-xs text-destructive">{fieldErrors.password}</p>}
            </div>

            <div className="space-y-2">
              <Label htmlFor="passwordConfirmation">Confirm password</Label>
              <Input
                id="passwordConfirmation"
                type="password"
                placeholder="Repeat your password"
                value={form.passwordConfirmation}
                onChange={update('passwordConfirmation')}
                required
                autoComplete="new-password"
                aria-invalid={Boolean(fieldErrors.passwordConfirmation)}
              />
              {fieldErrors.passwordConfirmation && (
                <p className="text-xs text-destructive">{fieldErrors.passwordConfirmation}</p>
              )}
            </div>

            {error && (
              <div
                role="alert"
                className="rounded-lg border border-destructive/30 bg-destructive/10 px-3 py-2 text-sm text-destructive"
              >
                {error}
              </div>
            )}

            <div className="flex flex-col gap-3 border-t pt-6 sm:flex-row sm:items-center sm:justify-between">
              <p className="text-sm text-muted-foreground">
                Already have an account?{' '}
                <Link to="/login" className="text-primary hover:underline">
                  Login
                </Link>
              </p>
              <Button type="submit" size="lg" disabled={loading} className="sm:min-w-36">
                {loading ? 'Creating account...' : 'Create account'}
              </Button>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  )
}
