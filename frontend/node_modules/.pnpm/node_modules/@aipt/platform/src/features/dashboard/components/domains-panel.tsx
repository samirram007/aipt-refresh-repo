import { useEffect, useState } from 'react'
import { useForm } from '@tanstack/react-form'
import { useMutation, useQueryClient } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { useAuth } from '@/features/auth/auth-context'
import { domainFormSchema, type DomainFormValues } from '@/features/auth/auth-schema'
import {
  companyDomainsQueryKey,
  tenantCompaniesQueryKey,
  useCompanyDomains,
  useTenantCompanies,
} from '@/features/companies/company-queries'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { Button } from '@aipt/shared/components/ui/button'
import { Field, FieldError, FieldLabel } from '@aipt/shared/components/ui/field'
import { Input } from '@aipt/shared/components/ui/input'

export function DomainsPanel() {
  const { tenant } = useAuth()
  const queryClient = useQueryClient()
  const [tenantDomainInput, setTenantDomainInput] = useState(tenant?.domain ?? '')
  const [companyError, setCompanyError] = useState('')
  const [companyMessage, setCompanyMessage] = useState('')
  const [selectedCompanyId, setSelectedCompanyId] = useState('')
  const [tenantDomainError, setTenantDomainError] = useState('')
  const [tenantDomainMessage, setTenantDomainMessage] = useState('')

  const companiesQuery = useTenantCompanies(true)
  const companies = companiesQuery.data ?? []

  const activeCompanyId = selectedCompanyId || companies[0]?.id || null

  const companyDomainsQuery = useCompanyDomains(activeCompanyId, true)
  const companyDomain = companyDomainsQuery.data?.[0] ?? null

  const tenantDomain = tenant?.domain ?? null

  const saveTenantDomainMutation = useMutation({
    mutationFn: (domain: string) => API.tenant.domain.update({ domain }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['tenant-auth', 'me'] })
      setTenantDomainError('')
      setTenantDomainMessage('Tenant domain saved.')
    },
    onError: (err) => {
      setTenantDomainMessage('')
      setTenantDomainError(getApiErrorMessage(err, 'Could not save tenant domain'))
    },
  })

  useEffect(() => {
    if (tenant?.domain) setTenantDomainInput(tenant.domain)
  }, [tenant?.domain])

  useEffect(() => {
    if (companyDomain) {
      companyDomainForm.setFieldValue('domain', companyDomain.domain)
    } else {
      companyDomainForm.setFieldValue('domain', '')
    }
  }, [companyDomain])

  const saveCompanyDomainMutation = useMutation({
    mutationFn: (values: DomainFormValues) =>
      API.tenant.companies.domains.create(activeCompanyId ?? '', {
        domain: values.domain.trim().toLowerCase(),
      }),
    onSuccess: () => {
      if (activeCompanyId) {
        queryClient.invalidateQueries({ queryKey: companyDomainsQueryKey(activeCompanyId) })
      }
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setCompanyError('')
      setCompanyMessage('Company domain saved.')
    },
    onError: (err) => {
      setCompanyMessage('')
      setCompanyError(getApiErrorMessage(err, 'Could not save company domain'))
    },
  })

  const removeCompanyDomainMutation = useMutation({
    mutationFn: (domainId: string) =>
      API.tenant.companies.domains.remove(activeCompanyId ?? '', domainId),
    onSuccess: () => {
      if (activeCompanyId) {
        queryClient.invalidateQueries({ queryKey: companyDomainsQueryKey(activeCompanyId) })
      }
      queryClient.invalidateQueries({ queryKey: tenantCompaniesQueryKey })
      setCompanyError('')
      setCompanyMessage('Company domain removed.')
    },
    onError: (err) => {
      setCompanyMessage('')
      setCompanyError(getApiErrorMessage(err, 'Could not remove company domain'))
    },
  })

  const companyDomainForm = useForm({
    defaultValues: { domain: '' } as DomainFormValues,
    validators: {
      onChange: domainFormSchema,
      onSubmit: domainFormSchema,
    },
    onSubmit: async ({ value }) => {
      setCompanyError('')
      setCompanyMessage('')
      await saveCompanyDomainMutation.mutateAsync(value).catch(() => {})
    },
  })

  const selectedCompany = companies.find((company) => company.id === activeCompanyId) ?? null

  function handleRemoveCompanyDomain(domainId: string) {
    if (!window.confirm('Delete this company domain?')) return
    setCompanyError('')
    setCompanyMessage('')
    removeCompanyDomainMutation.mutate(domainId)
  }

  return (
    <section id="domains" className="scroll-mt-24 rounded-xl border bg-background p-5">
      <div className="mb-4">
        <h2 className="text-base font-semibold text-foreground">Domains</h2>
        <p className="mt-1 text-sm text-muted-foreground">
          Each company has one domain. It must be a subdomain of the tenant domain.
        </p>
      </div>

      <div className="rounded-lg border bg-muted/30 p-4">
        <h3 className="text-sm font-semibold text-foreground">Tenant domain</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Set the domain for this tenant. Company domains must be subdomains of it.
        </p>
        <form
          className="mt-3 flex flex-wrap items-start gap-2"
          onSubmit={(e) => {
            e.preventDefault()
            setTenantDomainError('')
            setTenantDomainMessage('')
            saveTenantDomainMutation.mutate(tenantDomainInput.trim().toLowerCase())
          }}
        >
          <Field className="min-w-[240px] flex-1">
            <FieldLabel htmlFor="tenant-domain-value">Tenant domain</FieldLabel>
            <Input
              id="tenant-domain-value"
              placeholder="example.com"
              value={tenantDomainInput}
              onChange={(e) => setTenantDomainInput(e.target.value.toLowerCase())}
            />
          </Field>
          <div className="self-end">
            <Button type="submit" disabled={saveTenantDomainMutation.isPending}>
              {saveTenantDomainMutation.isPending ? 'Saving...' : 'Save Tenant Domain'}
            </Button>
          </div>
        </form>
        {tenantDomainError && <p className="mt-2 text-sm text-destructive">{tenantDomainError}</p>}
        {tenantDomainMessage && <p className="mt-2 text-sm text-green-700">{tenantDomainMessage}</p>}
      </div>

      <div className="mt-4 rounded-lg border bg-muted/30 p-4">
        <h3 className="text-sm font-semibold text-foreground">Company domain</h3>
        <p className="mt-1 text-xs text-muted-foreground">
          Each company has one domain. It must be a subdomain of{' '}
          {tenantDomain ? tenantDomain : 'the tenant domain'}.
        </p>

        {companiesQuery.isPending ? (
          <p className="mt-3 text-sm text-muted-foreground">Loading companies…</p>
        ) : companies.length === 0 ? (
          <p className="mt-3 text-sm text-muted-foreground">
            No company found under this tenant. Create a company first.
          </p>
        ) : (
          <>
            <div className="mt-3 max-w-sm">
              <Field>
                <FieldLabel htmlFor="company-domain-company">Company</FieldLabel>
                <select
                  id="company-domain-company"
                  className="h-8 w-full rounded-lg border border-input bg-transparent px-2.5 py-1 text-sm outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                  value={activeCompanyId ?? ''}
                  onChange={(e) => setSelectedCompanyId(e.target.value)}
                >
                  {companies.map((company) => (
                    <option key={company.id} value={company.id}>
                      {company.name} ({company.code})
                    </option>
                  ))}
                </select>
              </Field>
            </div>

            {companyDomainsQuery.isError && (
              <p className="mt-3 text-sm text-destructive">
                {getApiErrorMessage(companyDomainsQuery.error, 'Could not load company domain')}
              </p>
            )}

            {companyDomain && (
              <div className="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-md border bg-background px-3 py-2 text-sm">
                <span>
                  <strong>{selectedCompany?.name ?? 'Company'}:</strong> {companyDomain.domain}
                </span>
                <Button
                  type="button"
                  variant="destructive"
                  size="sm"
                  disabled={removeCompanyDomainMutation.isPending}
                  onClick={() => handleRemoveCompanyDomain(companyDomain.id)}
                >
                  Remove
                </Button>
              </div>
            )}

            {!tenantDomain ? (
              <p className="mt-3 text-sm text-destructive">
                Set the tenant domain before you add a company domain.
              </p>
            ) : (
              <form
                className="mt-3 flex flex-wrap items-start gap-2"
                onSubmit={(e) => {
                  e.preventDefault()
                  e.stopPropagation()
                  companyDomainForm.handleSubmit()
                }}
              >
                <companyDomainForm.Field name="domain">
                  {(field) => (
                    <Field
                      className="min-w-[240px] flex-1"
                      data-invalid={field.state.meta.errors.length > 0}
                    >
                      <FieldLabel htmlFor="company-domain-value">Company domain</FieldLabel>
                      <Input
                        id="company-domain-value"
                        placeholder={`erp.${tenantDomain}`}
                        value={field.state.value}
                        onBlur={field.handleBlur}
                        onChange={(e) => field.handleChange(e.target.value)}
                        aria-invalid={field.state.meta.errors.length > 0}
                      />
                      <FieldError errors={field.state.meta.errors} />
                    </Field>
                  )}
                </companyDomainForm.Field>
                <companyDomainForm.Subscribe
                  selector={(state) => [state.canSubmit, state.isSubmitting] as const}
                >
                  {([canSubmit, isSubmitting]) => (
                    <div className="self-end">
                      <Button type="submit" disabled={!canSubmit || isSubmitting}>
                        {isSubmitting
                          ? 'Saving...'
                          : companyDomain
                            ? 'Update Company Domain'
                            : 'Save Company Domain'}
                      </Button>
                    </div>
                  )}
                </companyDomainForm.Subscribe>
              </form>
            )}

            {companyError && <p className="mt-2 text-sm text-destructive">{companyError}</p>}
            {companyMessage && <p className="mt-2 text-sm text-green-700">{companyMessage}</p>}
          </>
        )}
      </div>
    </section>
  )
}
