import { Fragment, useEffect, useState } from 'react'
import { useForm } from '@tanstack/react-form'
import { useMutation, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { useAuth } from '@/features/auth/auth-context'
import { companyFormSchema, type CompanyFormValues } from '@/features/auth/auth-schema'
import {
  tenantCompaniesQueryKey,
  useCurrencies,
  useTenantCompanies,
} from '@/features/companies/company-queries'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldError, FieldGroup, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'
import { CompanyConfigPanel } from '@/features/dashboard/components/company-config-panel'

// The company app sign-in page. The user must log in again in the company app.
function companyDashboardUrl(domain?: string | null, subdomain?: string | null): string {
  const envUrl = import.meta.env.VITE_TENANT_APP_URL as string | undefined
  if (envUrl) return `${envUrl.replace(/\/$/, '')}/login`
  if (typeof window === 'undefined') return 'http://localhost:5174/login'

  const { protocol, hostname } = window.location
  const isLocalHost = hostname === 'localhost' || hostname === '127.0.0.1' || hostname.endsWith('.localhost')

  if (domain && domain.includes('.')) {
    const port = isLocalHost ? ':5174' : ''
    return `${protocol}//${domain}${port}/login`
  }

  const prefix = subdomain ? `${subdomain}.` : ''
  const port = isLocalHost ? ':5174' : ''
  const baseHost = hostname === '127.0.0.1' ? 'localhost' : hostname
  return `${protocol}//${prefix}${baseHost}${port}/login`
}

export function CompaniesPanel() {
  const { tenant } = useAuth()
  const queryClient = useQueryClient()
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')
  const [configCompanyId, setConfigCompanyId] = useState<string | null>(null)

  const companiesQuery = useTenantCompanies(true)
  const currenciesQuery = useCurrencies(true)
  const companyList = companiesQuery.data ?? []
  const tenantDomain = tenant?.domain ?? null

  const currencyOptions =
    currenciesQuery.data && currenciesQuery.data.length > 0
      ? currenciesQuery.data
      : [{ code: 'USD', name: 'US Dollar', symbol: '$' }]

  const createCompanyMutation = useMutation({
    mutationFn: (values: CompanyFormValues) =>
      API.tenant.companies.create({
        name: values.name.trim(),
        code: values.code.trim().toUpperCase(),
        domain: (values.domain ?? '').trim() ? (values.domain ?? '').trim().toLowerCase() : undefined,
        currency: values.currency.trim().toUpperCase() || undefined,
        isActive: true,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      companyForm.reset()
      setMessage('Company created.')
    },
    onError: (err) => setError(getApiErrorMessage(err, 'Could not create company')),
  })

  const restoreCompanyMutation = useMutation({
    mutationFn: (companyId: string) => API.tenant.companies.restore(companyId),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setConfigCompanyId(null)
      setError('')
      setMessage('Company restored.')
    },
    onError: (err) => {
      setMessage('')
      setError(getApiErrorMessage(err, 'Could not restore company'))
    },
  })

  const companyForm = useForm({
    defaultValues: {
      name: '',
      code: '',
      currency: 'USD',
      domain: '',
    } as CompanyFormValues,
    validators: {
      onChange: companyFormSchema,
      onSubmit: companyFormSchema,
    },
    onSubmit: async ({ value }) => {
      setError('')
      setMessage('')
      await createCompanyMutation.mutateAsync(value).catch(() => {})
    },
  })

  // Prefer a real currency code when USD is not in the list.
  useEffect(() => {
    const list = currenciesQuery.data
    if (list && list.length > 0 && !list.some((c) => c.code === 'USD')) {
      companyForm.setFieldValue('currency', list[0].code)
    }
  }, [currenciesQuery.data, companyForm])

  // Suggest a company domain under the tenant domain.
  useEffect(() => {
    if (!tenantDomain) return
    const currentDomain = companyForm.getFieldValue('domain')
    if (currentDomain) return
    const code = companyForm.getFieldValue('code').trim().toLowerCase()
    if (code) {
      companyForm.setFieldValue('domain', `${code}.${tenantDomain}`)
    }
  }, [tenantDomain, companyForm])

  return (
    <section id="companies" className="scroll-mt-24 rounded-xl border bg-background p-5">
      <div className="mb-4">
        <h2 className="text-base font-semibold text-foreground">
          Companies under {tenant?.name ?? 'this tenant'}
        </h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Each company has its own dashboard. To open it, sign in again in the company app.
        </p>
      </div>

      <div className="mb-4 rounded-lg border bg-muted/30 p-4">
        <h3 className="text-sm font-semibold text-foreground">Tenant domain</h3>
        <p className="mt-1 text-sm text-foreground">
          Current tenant domain: <strong>{tenantDomain ?? '—'}</strong>
        </p>
      </div>

      {companiesQuery.isError && (
        <div className="mb-3 grid gap-2">
          <p className="text-sm text-destructive">
            {getApiErrorMessage(companiesQuery.error, 'Could not load companies')}
          </p>
          <div>
            <Button type="button" size="sm" variant="outline" onClick={() => companiesQuery.refetch()}>
              Retry
            </Button>
          </div>
        </div>
      )}

      {companiesQuery.isPending ? (
        <p className="text-sm text-muted-foreground">Loading companies…</p>
      ) : companyList.length > 0 ? (
        <div className="mb-4 grid gap-2">
          {companyList.map((company) => {
            const isDeleted = company.isDeleted === true
            return (
              <Fragment key={company.id}>
                <div className="flex flex-wrap items-center justify-between gap-3 rounded-lg border bg-muted/30 px-3 py-2.5 text-sm">
                  <div className="grid gap-0.5">
                    <span className="font-medium text-foreground">
                      {company.name}{' '}
                      <span className="font-normal text-muted-foreground">({company.code})</span>
                      {isDeleted && (
                        <span className="ml-2 rounded-full border border-destructive/30 bg-destructive/10 px-2 py-0.5 text-xs font-medium text-destructive">
                          Deleted
                        </span>
                      )}
                    </span>
                    <span className="text-xs text-muted-foreground">
                      Domain: {company.domain ?? '—'}
                      {company.currency ? ` · Currency: ${company.currency}` : ''}
                      {company.isActive ? '' : ' · inactive'}
                    </span>
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    {isDeleted ? (
                      <Button
                        type="button"
                        size="sm"
                        disabled={restoreCompanyMutation.isPending}
                        onClick={() => restoreCompanyMutation.mutate(company.id)}
                      >
                        {restoreCompanyMutation.isPending ? 'Recovering...' : 'Recover'}
                      </Button>
                    ) : (
                      <>
                        <Button
                          type="button"
                          size="sm"
                          variant="outline"
                          onClick={() =>
                            setConfigCompanyId((current) =>
                              current === company.id ? null : company.id,
                            )
                          }
                        >
                          {configCompanyId === company.id ? 'Close' : 'Configure'}
                        </Button>
                        <a
                          href={companyDashboardUrl(company.domain, company.subdomain)}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="inline-flex h-8 shrink-0 items-center rounded-lg bg-primary px-2.5 text-sm font-medium whitespace-nowrap text-primary-foreground hover:bg-primary/80"
                        >
                          Open Company Dashboard
                        </a>
                      </>
                    )}
                  </div>
                </div>
                {!isDeleted && configCompanyId === company.id && (
                  <CompanyConfigPanel
                    company={company}
                    currencyOptions={currencyOptions}
                    tenantDomain={tenantDomain}
                  />
                )}
              </Fragment>
            )
          })}
        </div>
      ) : (
        <p className="mb-4 text-sm text-muted-foreground">
          No company found under this tenant. Create one below.
        </p>
      )}

      <div className="border-t pt-4">
        <h3 className="mb-3 text-sm font-semibold text-foreground">Create a company</h3>

        <form
            onSubmit={(e) => {
              e.preventDefault()
              e.stopPropagation()
              companyForm.handleSubmit()
            }}
          >
            <FieldGroup className="flex flex-wrap items-start gap-3">
              <companyForm.Field name="name">
                {(field) => (
                  <Field className="min-w-[200px] flex-1" data-invalid={field.state.meta.errors.length > 0}>
                    <FieldLabel htmlFor="company-name">Company name</FieldLabel>
                    <Input
                      id="company-name"
                      placeholder="Acme Corp"
                      value={field.state.value}
                      onBlur={field.handleBlur}
                      onChange={(e) => field.handleChange(e.target.value)}
                      aria-invalid={field.state.meta.errors.length > 0}
                    />
                    <FieldError errors={field.state.meta.errors} />
                  </Field>
                )}
              </companyForm.Field>

              <companyForm.Field name="code">
                {(field) => (
                  <Field className="w-[130px]" data-invalid={field.state.meta.errors.length > 0}>
                    <FieldLabel htmlFor="company-code">Code</FieldLabel>
                    <Input
                      id="company-code"
                      placeholder="ACME"
                      maxLength={20}
                      value={field.state.value}
                      onBlur={field.handleBlur}
                      onChange={(e) => field.handleChange(e.target.value.toUpperCase())}
                      aria-invalid={field.state.meta.errors.length > 0}
                    />
                    <FieldError errors={field.state.meta.errors} />
                  </Field>
                )}
              </companyForm.Field>

              <companyForm.Field name="currency">
                {(field) => (
                  <Field className="w-[180px]" data-invalid={field.state.meta.errors.length > 0}>
                    <FieldLabel htmlFor="company-currency">Currency</FieldLabel>
                    <select
                      id="company-currency"
                      className="h-8 w-full rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                      value={field.state.value}
                      onBlur={field.handleBlur}
                      onChange={(e) => field.handleChange(e.target.value)}
                    >
                      {currencyOptions.map((currency) => (
                        <option key={currency.code} value={currency.code}>
                          {currency.code} - {currency.name}
                        </option>
                      ))}
                    </select>
                    <FieldError errors={field.state.meta.errors} />
                  </Field>
                )}
              </companyForm.Field>

              <companyForm.Field name="domain">
                {(field) => (
                  <Field
                    className="min-w-[240px] flex-[2]"
                    data-invalid={field.state.meta.errors.length > 0}
                  >
                    <FieldLabel htmlFor="company-domain">Company domain</FieldLabel>
                    <Input
                      id="company-domain"
                      placeholder={tenantDomain ? `erp.${tenantDomain}` : 'erp.example.com'}
                      value={field.state.value}
                      onBlur={field.handleBlur}
                      onChange={(e) => field.handleChange(e.target.value.toLowerCase())}
                      aria-invalid={field.state.meta.errors.length > 0}
                    />
                    <p className="text-xs text-muted-foreground">
                      {tenantDomain
                        ? `Must be a subdomain of ${tenantDomain}.`
                        : 'Set the tenant domain first.'}
                    </p>
                    <FieldError errors={field.state.meta.errors} />
                  </Field>
                )}
              </companyForm.Field>

              <companyForm.Subscribe selector={(state) => [state.canSubmit, state.isSubmitting] as const}>
                {([canSubmit, isSubmitting]) => (
                  <div className="self-end">
                    <Button type="submit" disabled={!canSubmit || isSubmitting}>
                      {isSubmitting ? 'Creating...' : 'Create Company'}
                    </Button>
                  </div>
                )}
              </companyForm.Subscribe>
            </FieldGroup>
          </form>

        {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
        {message && <p className="mt-2 text-sm text-green-700">{message}</p>}
      </div>
    </section>
  )
}
