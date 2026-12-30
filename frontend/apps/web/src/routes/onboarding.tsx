import { useState } from 'react'
import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { Building2 } from '@aipt/shared/ui/icons'
import { API, setSelectedCompanyId } from '@aipt/shared'
import { Button } from '@/components/shadcn/ui/button'
import { Input } from '@/components/shadcn/ui/input'
import { Label } from '@/components/shadcn/ui/label'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/onboarding')({
  component: OnboardingPage,
})

function OnboardingPage() {
  const navigate = useNavigate()
  const { user, refreshMe } = useAuth()
  const [name, setName] = useState('')
  const [code, setCode] = useState('')
  const [currency, setCurrency] = useState('USD')
  const [error, setError] = useState('')
  const [fieldErrors, setFieldErrors] = useState<Record<string, string>>({})
  const [loading, setLoading] = useState(false)

  const companiesQuery = useQuery({
    queryKey: ['onboarding-companies'],
    queryFn: () => API.platform.companies.list(),
    retry: 1,
  })
  const companies = companiesQuery.data?.data ?? []

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault()
    setError('')
    setFieldErrors({})
    setLoading(true)
    try {
      const created = await API.platform.companies.create({
        name,
        code,
        currency: currency || undefined,
        isActive: true,
      })
      const companyId = created?.data?.id
      if (companyId) {
        setSelectedCompanyId(String(companyId))
      }
      refreshMe()
      navigate({ to: '/erp' })
    } catch (err: any) {
      const apiErrors = err.response?.data?.errors as Record<string, string[]> | undefined
      const firstFieldError = apiErrors
        ? Object.fromEntries(Object.entries(apiErrors).map(([key, messages]) => [key, messages[0]]))
        : {}
      setFieldErrors(firstFieldError)
      const firstMessage = Object.values(firstFieldError)[0]
      setError(err.response?.data?.message ?? firstMessage ?? 'Could not create the company.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="mx-auto w-full max-w-2xl">
      <div className="mb-6">
        <h1 className="text-2xl font-semibold tracking-tight">Welcome{user?.name ? `, ${user.name}` : ''}</h1>
        <p className="mt-1 text-sm text-muted-foreground">
          Create your first company to start using the ERP workspace.
        </p>
      </div>

      {companies.length > 0 && (
        <Card className="mb-6">
          <CardHeader className="border-b">
            <CardTitle>Your companies</CardTitle>
          </CardHeader>
          <CardContent className="pt-6">
            <ul className="space-y-2">
              {companies.map((company: any) => (
                <li
                  key={String(company.id)}
                  className="flex items-center justify-between gap-3 rounded-lg border border-border px-3 py-2"
                >
                  <span className="flex items-center gap-2 text-sm font-medium">
                    <Building2 className="size-4 text-muted-foreground" />
                    {company.name}
                    {company.code ? <span className="text-muted-foreground">({company.code})</span> : null}
                  </span>
                  <Link to="/erp" className="text-sm text-primary hover:underline">
                    Open
                  </Link>
                </li>
              ))}
            </ul>
          </CardContent>
        </Card>
      )}

      <Card>
        <CardHeader className="border-b">
          <CardTitle>{companies.length > 0 ? 'Create another company' : 'Create your company'}</CardTitle>
        </CardHeader>
        <CardContent className="pt-6">
          <form onSubmit={handleSubmit} className="space-y-4">
            <div className="space-y-2">
              <Label htmlFor="companyName">Company name</Label>
              <Input
                id="companyName"
                placeholder="Acme Corp"
                value={name}
                onChange={(e) => setName(e.target.value)}
                required
                maxLength={255}
                aria-invalid={Boolean(fieldErrors.name)}
              />
              {fieldErrors.name && <p className="text-xs text-destructive">{fieldErrors.name}</p>}
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div className="space-y-2">
                <Label htmlFor="companyCode">Company code</Label>
                <Input
                  id="companyCode"
                  placeholder="ACME"
                  value={code}
                  onChange={(e) => setCode(e.target.value.toUpperCase())}
                  required
                  maxLength={20}
                  aria-invalid={Boolean(fieldErrors.code)}
                />
                {fieldErrors.code && <p className="text-xs text-destructive">{fieldErrors.code}</p>}
              </div>

              <div className="space-y-2">
                <Label htmlFor="companyCurrency">Currency</Label>
                <Input
                  id="companyCurrency"
                  placeholder="USD"
                  value={currency}
                  onChange={(e) => setCurrency(e.target.value.toUpperCase())}
                  maxLength={3}
                  aria-invalid={Boolean(fieldErrors.currency)}
                />
                {fieldErrors.currency && <p className="text-xs text-destructive">{fieldErrors.currency}</p>}
              </div>
            </div>

            {error && (
              <div
                role="alert"
                className="rounded-lg border border-destructive/30 bg-destructive/10 px-3 py-2 text-sm text-destructive"
              >
                {error}
              </div>
            )}

            <div className="flex justify-end border-t pt-6">
              <Button type="submit" size="lg" disabled={loading} className="sm:min-w-36">
                {loading ? 'Creating company...' : 'Create company'}
              </Button>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  )
}
