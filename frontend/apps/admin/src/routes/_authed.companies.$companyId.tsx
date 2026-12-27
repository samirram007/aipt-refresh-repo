import { useEffect, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import {
  PlatformCompanyCreateSchema,
  PlatformCompanyUpdateSchema,
  PlatformCompanyUserCreateSchema,
  PlatformDomainCreateSchema,
  PlatformOrganizationUpdateSchema,
  type PlatformCompany,
  type PlatformCompanyUser,
  type PlatformOrganizationDetail,
} from '@aipt/shared'
import { apiErrorMessage, platformApi } from '../lib/api'
import {
  companyModulesQueryOptions,
  companyUsersQueryOptions,
  companyDetailQueryOptions,
  platformKeys,
} from '../features/platform/queries'

export const Route = createFileRoute('/_authed/companies/$companyId')({
  loader: ({ context, params }) => context.queryClient.ensureQueryData(companyDetailQueryOptions(params.companyId)),
  component: CompanyDetailPage,
})

function CompanyDetailPage() {
  const { companyId } = Route.useParams()
  const { data: company, isPending, isError, error, refetch } = useQuery(
    companyDetailQueryOptions(companyId),
  )

  if (isPending) {
    return <p className="muted">Loading company…</p>
  }

  if (isError) {
    return (
      <div className="alert alert-error">
        <p>{apiErrorMessage(error)}</p>
        <button type="button" className="btn btn-ghost" onClick={() => refetch()}>
          Retry
        </button>
      </div>
    )
  }

  return (
    <div className="stack">
      <Link to="/companies" className="link">
        ← All companies
      </Link>

      <div className="page-heading">
        <div>
          <h1>{company.name}</h1>
          <p className="muted">
            {company.slug} · {company.tenantDatabase ?? 'no database'} · Fiscal year{' '}
            {company.fiscalYear ?? '—'}
          </p>
        </div>
        <span className={`badge badge-${company.status ?? 'unknown'}`}>{company.status ?? 'unknown'}</span>
      </div>

      <div className="grid-2">
        <CompanySettings company={company} />
        <DomainsSection company={company} />
      </div>

      <ModulesSection company={company} />

      <CompaniesSection company={company} />

      <CompanyAccessSection company={company} />
    </div>
  )
}

function useRefreshCompany() {
  const queryClient = useQueryClient()

  return () => queryClient.invalidateQueries({ queryKey: platformKeys.all })
}

function CompanySettings({ company }: { company: PlatformOrganizationDetail }) {
  const refresh = useRefreshCompany()
  const navigate = useNavigate()
  const [name, setName] = useState(company.name)
  const [plan, setPlan] = useState(company.plan ?? '')
  const [status, setStatus] = useState(company.status ?? 'active')
  const [fiscalYear, setFiscalYear] = useState(company.fiscalYear ? String(company.fiscalYear) : '')
  const [ownerName, setOwnerName] = useState(company.ownerName ?? '')
  const [ownerEmail, setOwnerEmail] = useState(company.ownerEmail ?? '')
  const [timezone, setTimezone] = useState(company.settings?.timezone ?? '')
  const [locale, setLocale] = useState(company.settings?.locale ?? '')
  const [invoiceFooter, setInvoiceFooter] = useState(company.settings?.invoiceFooter ?? '')
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    setName(company.name)
    setPlan(company.plan ?? '')
    setStatus(company.status ?? 'active')
    setFiscalYear(company.fiscalYear ? String(company.fiscalYear) : '')
    setOwnerName(company.ownerName ?? '')
    setOwnerEmail(company.ownerEmail ?? '')
    setTimezone(company.settings?.timezone ?? '')
    setLocale(company.settings?.locale ?? '')
    setInvoiceFooter(company.settings?.invoiceFooter ?? '')
  }, [company])

  const deleteMutation = useMutation({
    mutationFn: () => platformApi.companies.remove(company.id),
    onSuccess: async () => {
      await refresh()
      await navigate({ to: '/companies' })
    },
    onError: (err) => {
      setMessage('')
      setError(apiErrorMessage(err))
    },
  })

  const mutation = useMutation({
    mutationFn: (input: Parameters<typeof platformApi.companies.update>[1]) =>
      platformApi.companies.update(company.id, input),
    onSuccess: async () => {
      setMessage('Company saved.')
      setError('')
      await refresh()
    },
    onError: (err) => {
      setMessage('')
      setError(apiErrorMessage(err))
    },
  })

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    setMessage('')

    const parsed = PlatformOrganizationUpdateSchema.safeParse({
      name,
      plan: plan.trim() || null,
      status: status || undefined,
      fiscalYear: fiscalYear.trim() ? Number(fiscalYear) : null,
      ownerName: ownerName.trim() || null,
      ownerEmail: ownerEmail.trim() || null,
      settings: {
        timezone: timezone.trim() || null,
        locale: locale.trim() || null,
        invoiceFooter: invoiceFooter.trim() || null,
      },
    })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setError('')
    mutation.mutate(parsed.data)
  }

  return (
    <section className="card">
      <h2>Tenant settings</h2>

      <form className="stack" onSubmit={handleSubmit}>
        <div className="form-grid">
          <label className="field">
            <span>Name</span>
            <input className="input" value={name} onChange={(event) => setName(event.target.value)} />
          </label>
          <label className="field">
            <span>Plan</span>
            <input className="input" value={plan} onChange={(event) => setPlan(event.target.value)} />
          </label>
          <label className="field">
            <span>Status</span>
            <select className="input" value={status} onChange={(event) => setStatus(event.target.value)}>
              <option value="active">active</option>
              <option value="suspended">suspended</option>
            </select>
          </label>
          <label className="field">
            <span>Fiscal year</span>
            <input
              className="input"
              inputMode="numeric"
              value={fiscalYear}
              onChange={(event) => setFiscalYear(event.target.value.replace(/[^0-9]/g, ''))}
            />
          </label>
          <label className="field">
            <span>Owner name</span>
            <input className="input" value={ownerName} onChange={(event) => setOwnerName(event.target.value)} />
          </label>
          <label className="field">
            <span>Owner email</span>
            <input className="input" type="email" value={ownerEmail} onChange={(event) => setOwnerEmail(event.target.value)} />
          </label>
          <label className="field">
            <span>Timezone</span>
            <input
              className="input"
              placeholder="America/New_York"
              value={timezone}
              onChange={(event) => setTimezone(event.target.value)}
            />
          </label>
          <label className="field">
            <span>Locale</span>
            <input className="input" placeholder="en-US" value={locale} onChange={(event) => setLocale(event.target.value)} />
          </label>
          <label className="field field-wide">
            <span>Invoice footer</span>
            <input
              className="input"
              placeholder="Company legal name"
              value={invoiceFooter}
              onChange={(event) => setInvoiceFooter(event.target.value)}
            />
          </label>
        </div>

        {error && <div className="alert alert-error">{error}</div>}
        {message && <div className="alert alert-success">{message}</div>}

        <div className="row">
          <button type="submit" className="btn btn-primary" disabled={mutation.isPending}>
            {mutation.isPending ? 'Saving…' : 'Save settings'}
          </button>
          <button
            type="button"
            className="btn btn-danger"
            disabled={deleteMutation.isPending}
            onClick={() => {
              if (
                window.confirm(
                  `Delete tenant ${company.name}? This drops its databases, fiscal years and tenant users.`,
                )
              ) {
                deleteMutation.mutate()
              }
            }}
          >
            {deleteMutation.isPending ? 'Deleting…' : 'Delete tenant'}
          </button>
        </div>
      </form>
    </section>
  )
}

function DomainsSection({ company }: { company: PlatformOrganizationDetail }) {
  const refresh = useRefreshCompany()
  const [domain, setDomain] = useState('')
  const [error, setError] = useState('')

  const addMutation = useMutation({
    mutationFn: (value: string) => platformApi.companies.addDomain(company.id, { domain: value }),
    onSuccess: async () => {
      setDomain('')
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const removeMutation = useMutation({
    mutationFn: (domainId: string) => platformApi.companies.removeDomain(company.id, domainId),
    onSuccess: async () => {
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformDomainCreateSchema.safeParse({ domain })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Enter a valid domain.')
      return
    }

    setError('')
    addMutation.mutate(parsed.data.domain)
  }

  return (
    <section className="card">
      <h2>Domains</h2>

      <ul className="list">
        {company.domains.length === 0 && <li className="muted">No domains yet.</li>}
        {company.domains.map((item) => (
          <li key={item.id} className="list-row">
            <div>
              <span className="mono">{item.domain}</span>
              {item.isPrimary && <span className="badge badge-active small-badge">primary</span>}
              <span className={`badge badge-${item.status} small-badge`}>{item.status}</span>
            </div>
            {!item.isPrimary && (
              <button
                type="button"
                className="btn btn-danger btn-small"
                disabled={removeMutation.isPending}
                onClick={() => {
                  if (window.confirm(`Delete ${item.domain}?`)) {
                    removeMutation.mutate(item.id)
                  }
                }}
              >
                Delete
              </button>
            )}
          </li>
        ))}
      </ul>

      <form className="row" onSubmit={handleSubmit}>
        <input
          className="input"
          placeholder="portal.example.com"
          value={domain}
          onChange={(event) => setDomain(event.target.value)}
        />
        <button type="submit" className="btn btn-primary" disabled={addMutation.isPending}>
          {addMutation.isPending ? 'Adding…' : 'Add domain'}
        </button>
      </form>

      {error && <div className="alert alert-error">{error}</div>}
    </section>
  )
}

function ModulesSection({ company }: { company: PlatformOrganizationDetail }) {
  const refresh = useRefreshCompany()
  const [error, setError] = useState('')

  const mutation = useMutation({
    mutationFn: (input: { module: string; enabled: boolean }) =>
      platformApi.companies.updateModule(company.id, input.module, input.enabled),
    onSuccess: async () => {
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  return (
    <section className="card">
      <h2>Tenant modules</h2>
      <p className="muted">Modules enabled here are available to every company of this tenant.</p>

      <div className="chip-grid">
        {company.modules.map((module) => (
          <button
            key={module.key}
            type="button"
            className={module.enabled ? 'chip chip-on' : 'chip'}
            disabled={mutation.isPending}
            onClick={() => mutation.mutate({ module: module.key, enabled: !module.enabled })}
          >
            {module.label}
            <span className="chip-state">{module.enabled ? 'on' : 'off'}</span>
          </button>
        ))}
      </div>

      {error && <div className="alert alert-error">{error}</div>}
    </section>
  )
}

function CompaniesSection({ company }: { company: PlatformOrganizationDetail }) {
  const refresh = useRefreshCompany()
  const [name, setName] = useState('')
  const [code, setCode] = useState('')
  const [currency, setCurrency] = useState('USD')
  const [error, setError] = useState('')

  const createMutation = useMutation({
    mutationFn: (input: { name: string; code: string; currency: string }) =>
      platformApi.companies.createCompany(company.id, input),
    onSuccess: async () => {
      setName('')
      setCode('')
      setCurrency('USD')
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformCompanyCreateSchema.safeParse({ name, code, currency: currency.toUpperCase() })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the company values.')
      return
    }

    setError('')
    createMutation.mutate({
      name: parsed.data.name,
      code: parsed.data.code,
      currency: parsed.data.currency ?? 'USD',
    })
  }

  return (
    <section className="card">
      <h2>Companies</h2>
      <p className="muted">Companies belong to this tenant. Each company has its own database and fiscal-year schemas.</p>

      <div className="stack">
        {company.companies.length === 0 && <p className="muted">No companies yet.</p>}
        {company.companies.map((company) => (
          <CompanyRow key={company.id} companyId={company.id} company={company} />
        ))}
      </div>

      <form className="form-grid" onSubmit={handleSubmit}>
        <label className="field">
          <span>Company name</span>
          <input className="input" value={name} onChange={(event) => setName(event.target.value)} />
        </label>
        <label className="field">
          <span>Code</span>
          <input className="input" value={code} onChange={(event) => setCode(event.target.value.toUpperCase())} />
        </label>
        <label className="field">
          <span>Currency</span>
          <input
            className="input"
            maxLength={3}
            value={currency}
            onChange={(event) => setCurrency(event.target.value.toUpperCase())}
          />
        </label>
        <div className="field field-action">
          <span>&nbsp;</span>
          <button type="submit" className="btn btn-primary" disabled={createMutation.isPending}>
            {createMutation.isPending ? 'Adding…' : 'Add company'}
          </button>
        </div>
      </form>

      {error && <div className="alert alert-error">{error}</div>}
    </section>
  )
}

function CompanyRow({ companyId, company }: { companyId: string; company: PlatformCompany }) {
  const refresh = useRefreshCompany()
  const [editing, setEditing] = useState(false)
  const [name, setName] = useState(company.name)
  const [currency, setCurrency] = useState(company.currency)
  const [error, setError] = useState('')

  const [newYear, setNewYear] = useState(String(new Date().getFullYear() + 1))

  const deleteMutation = useMutation({
    mutationFn: () => platformApi.companies.deleteCompany(companyId, company.id),
    onSuccess: async () => {
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const addYearMutation = useMutation({
    mutationFn: (year: number) => platformApi.companies.fiscalYears.create(companyId, company.id, { year }),
    onSuccess: async () => {
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const fiscalYearMutation = useMutation({
    mutationFn: (input: { fiscalYearId: string; status?: 'open' | 'closed'; isActive?: boolean }) =>
      platformApi.companies.fiscalYears.update(companyId, company.id, input.fiscalYearId, {
        status: input.status,
        isActive: input.isActive,
      }),
    onSuccess: async () => {
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  const mutation = useMutation({
    mutationFn: (input: { name?: string; currency?: string; isActive?: boolean }) =>
      platformApi.companies.updateCompany(companyId, company.id, input),
    onSuccess: async () => {
      setEditing(false)
      setError('')
      await refresh()
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function handleSave(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformCompanyUpdateSchema.safeParse({ name, currency })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the company values.')
      return
    }

    setError('')
    mutation.mutate(parsed.data)
  }

  return (
    <div className="sub-card">
      <div className="list-row">
        <div>
          {editing ? (
            <form className="row" onSubmit={handleSave}>
              <input className="input" value={name} onChange={(event) => setName(event.target.value)} />
              <input
                className="input input-small"
                maxLength={3}
                value={currency}
                onChange={(event) => setCurrency(event.target.value.toUpperCase())}
              />
              <button type="submit" className="btn btn-primary btn-small" disabled={mutation.isPending}>
                Save
              </button>
              <button type="button" className="btn btn-ghost btn-small" onClick={() => setEditing(false)}>
                Cancel
              </button>
            </form>
          ) : (
            <div>
              <strong>{company.name}</strong> <span className="mono muted">{company.code}</span>{' '}
              <span className="muted">{company.currency}</span>{' '}
              <span className={`badge badge-${company.isActive ? 'active' : 'suspended'} small-badge`}>
                {company.isActive ? 'active' : 'inactive'}
              </span>
              <div className="fiscal-years">
                {(company.fiscalYears ?? []).map((fiscalYear) => (
                  <span key={fiscalYear.id} className="row fiscal-year-row">
                    <span
                      className={`badge badge-${fiscalYear.isActive ? 'active' : 'suspended'} small-badge`}
                      title={`${fiscalYear.schemaName} · ${fiscalYear.startDate ?? ''} to ${fiscalYear.endDate ?? ''}`}
                    >
                      {fiscalYear.name} · {fiscalYear.status}
                      {fiscalYear.isActive ? ' · active' : ''}
                    </span>
                    <button
                      type="button"
                      className="btn btn-ghost btn-small"
                      disabled={fiscalYearMutation.isPending}
                      onClick={() =>
                        fiscalYearMutation.mutate({
                          fiscalYearId: fiscalYear.id,
                          status: fiscalYear.status === 'open' ? 'closed' : 'open',
                        })
                      }
                    >
                      {fiscalYear.status === 'open' ? 'Close' : 'Open'}
                    </button>
                    {!fiscalYear.isActive && (
                      <button
                        type="button"
                        className="btn btn-ghost btn-small"
                        disabled={fiscalYearMutation.isPending}
                        onClick={() => fiscalYearMutation.mutate({ fiscalYearId: fiscalYear.id, isActive: true })}
                      >
                        Set active
                      </button>
                    )}
                  </span>
                ))}

                <form
                  className="row"
                  onSubmit={(event) => {
                    event.preventDefault()
                    const year = Number(newYear)

                    if (!Number.isInteger(year) || year < 2000 || year > 2100) {
                      setError('Enter a year between 2000 and 2100.')
                      return
                    }

                    addYearMutation.mutate(year)
                  }}
                >
                  <input
                    className="input input-small"
                    inputMode="numeric"
                    value={newYear}
                    onChange={(event) => setNewYear(event.target.value.replace(/[^0-9]/g, ''))}
                    aria-label="New fiscal year"
                  />
                  <button type="submit" className="btn btn-ghost btn-small" disabled={addYearMutation.isPending}>
                    {addYearMutation.isPending ? 'Adding…' : 'Add fiscal year'}
                  </button>
                </form>
              </div>
            </div>
          )}
          {error && <div className="field-error">{error}</div>}
        </div>

        <div className="row">
          <button type="button" className="btn btn-ghost btn-small" onClick={() => setEditing((value) => !value)}>
            Edit
          </button>
          <button
            type="button"
            className="btn btn-ghost btn-small"
            disabled={mutation.isPending}
            onClick={() => mutation.mutate({ isActive: !company.isActive })}
          >
            {company.isActive ? 'Deactivate' : 'Activate'}
          </button>
          <button
            type="button"
            className="btn btn-danger btn-small"
            disabled={deleteMutation.isPending}
            onClick={() => {
              if (window.confirm(`Delete ${company.name}? This also removes its fiscal years and user access.`)) {
                deleteMutation.mutate()
              }
            }}
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  )
}

function CompanyAccessSection({ company }: { company: PlatformOrganizationDetail }) {
  const [subCompanyId, setSubCompanyId] = useState(company.companies[0]?.id ?? '')

  useEffect(() => {
    if (!company.companies.some((item) => item.id === subCompanyId)) {
      setSubCompanyId(company.companies[0]?.id ?? '')
    }
  }, [company.companies, subCompanyId])

  if (company.companies.length === 0) {
    return null
  }

  return (
    <section className="card">
      <h2>Company access and applications</h2>
      <p className="muted">Grant tenant users to a company and control the modules that company can use.</p>

      <div className="row wrap">
        {company.companies.map((item) => (
          <button
            key={item.id}
            type="button"
            className={item.id === subCompanyId ? 'chip chip-on' : 'chip'}
            onClick={() => setSubCompanyId(item.id)}
          >
            {item.name}
          </button>
        ))}
      </div>

      {subCompanyId && (
        <div className="grid-2">
          <CompanyUsersPanel company={company} subCompanyId={subCompanyId} />
          <CompanyModulesPanel companyId={company.id} subCompanyId={subCompanyId} />
        </div>
      )}
    </section>
  )
}

function CompanyUsersPanel({ company, subCompanyId }: { company: PlatformOrganizationDetail; subCompanyId: string }) {
  const queryClient = useQueryClient()
  const { data, isPending, isError, error } = useQuery(companyUsersQueryOptions(company.id, subCompanyId))
  const [userId, setUserId] = useState('')
  const [role, setRole] = useState('member')
  const [isDefault, setIsDefault] = useState(false)
  const [formError, setFormError] = useState('')

  const grantedIds = new Set((data ?? []).map((item) => item.userId))
  const availableUsers = company.tenantUsers.filter((user) => !grantedIds.has(user.id))

  const invalidate = () => {
    queryClient.invalidateQueries({ queryKey: platformKeys.companyUsers(company.id, subCompanyId) })
    queryClient.invalidateQueries({ queryKey: platformKeys.company(company.id) })
  }

  const grantMutation = useMutation({
    mutationFn: (input: { userId: string; role: string; isDefault: boolean }) =>
      platformApi.companies.companyUsers.grant(company.id, subCompanyId, input),
    onSuccess: async () => {
      setUserId('')
      setIsDefault(false)
      setFormError('')
      await invalidate()
    },
    onError: (err) => setFormError(apiErrorMessage(err)),
  })

  const revokeMutation = useMutation({
    mutationFn: (id: string) => platformApi.companies.companyUsers.revoke(company.id, subCompanyId, id),
    onSuccess: invalidate,
    onError: (err) => setFormError(apiErrorMessage(err)),
  })

  function handleGrant(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformCompanyUserCreateSchema.safeParse({ userId, role, isDefault })

    if (!parsed.success) {
      setFormError(parsed.error.issues[0]?.message ?? 'Select a user.')
      return
    }

    setFormError('')
    grantMutation.mutate({ userId: parsed.data.userId, role: parsed.data.role ?? 'member', isDefault: Boolean(parsed.data.isDefault) })
  }

  return (
    <div className="sub-card">
      <h3>Company users</h3>

      {isError ? (
        <p className="field-error">{apiErrorMessage(error)}</p>
      ) : isPending ? (
        <p className="muted">Loading users…</p>
      ) : (
        <table className="table table-compact">
          <thead>
            <tr>
              <th>User</th>
              <th>Role</th>
              <th>Default</th>
              <th />
            </tr>
          </thead>
          <tbody>
            {data.length === 0 && (
              <tr>
                <td colSpan={4} className="muted">
                  No explicit access. Tenant users keep tenant-wide access.
                </td>
              </tr>
            )}
            {data.map((access: PlatformCompanyUser) => {
              const user = company.tenantUsers.find((item) => item.id === access.userId)

              return (
                <tr key={access.id}>
                  <td>{user ? `${user.name} (${user.email})` : access.userId}</td>
                  <td>{access.role}</td>
                  <td>{access.isDefault ? 'yes' : 'no'}</td>
                  <td className="table-actions">
                    <button
                      type="button"
                      className="btn btn-danger btn-small"
                      disabled={revokeMutation.isPending}
                      onClick={() => revokeMutation.mutate(access.userId)}
                    >
                      Revoke
                    </button>
                  </td>
                </tr>
              )
            })}
          </tbody>
        </table>
      )}

      <form className="stack" onSubmit={handleGrant}>
        <div className="form-grid">
          <label className="field">
            <span>Tenant user</span>
            <select className="input" value={userId} onChange={(event) => setUserId(event.target.value)}>
              <option value="">Select a user</option>
              {availableUsers.map((user) => (
                <option key={user.id} value={user.id}>
                  {user.name} ({user.email})
                </option>
              ))}
            </select>
          </label>
          <label className="field">
            <span>Role</span>
            <input className="input" value={role} onChange={(event) => setRole(event.target.value)} />
          </label>
        </div>

        <label className="checkbox">
          <input type="checkbox" checked={isDefault} onChange={(event) => setIsDefault(event.target.checked)} />
          <span>Default company for this user</span>
        </label>

        {formError && <div className="alert alert-error">{formError}</div>}

        <div>
          <button type="submit" className="btn btn-primary btn-small" disabled={grantMutation.isPending}>
            {grantMutation.isPending ? 'Granting…' : 'Grant access'}
          </button>
        </div>
      </form>
    </div>
  )
}

function CompanyModulesPanel({ companyId, subCompanyId }: { companyId: string; subCompanyId: string }) {
  const queryClient = useQueryClient()
  const { data, isPending, isError, error } = useQuery(companyModulesQueryOptions(companyId, subCompanyId))
  const [actionError, setActionError] = useState('')

  const mutation = useMutation({
    mutationFn: (input: { module: string; enabled: boolean }) =>
      platformApi.companies.companyModules.update(companyId, subCompanyId, input.module, input.enabled),
    onSuccess: async () => {
      setActionError('')
      await queryClient.invalidateQueries({ queryKey: platformKeys.companyModules(companyId, subCompanyId) })
    },
    onError: (err) => setActionError(apiErrorMessage(err)),
  })

  return (
    <div className="sub-card">
      <h3>Company applications</h3>

      {isError ? (
        <p className="field-error">{apiErrorMessage(error)}</p>
      ) : isPending ? (
        <p className="muted">Loading applications…</p>
      ) : (
        <table className="table table-compact">
          <thead>
            <tr>
              <th>Module</th>
              <th>Tenant</th>
              <th>Company</th>
              <th />
            </tr>
          </thead>
          <tbody>
            {data.map((module) => {
              const enabled = module.effectiveEnabled

              return (
                <tr key={module.module}>
                  <td>{module.label}</td>
                  <td>
                    <span className={`badge badge-${module.tenantEnabled ? 'active' : 'suspended'} small-badge`}>
                      {module.tenantEnabled ? 'on' : 'off'}
                    </span>
                  </td>
                  <td>
                    <span className={`badge badge-${enabled ? 'active' : 'suspended'} small-badge`}>
                      {enabled ? 'on' : 'off'}
                    </span>
                  </td>
                  <td className="table-actions">
                    <button
                      type="button"
                      className="btn btn-ghost btn-small"
                      disabled={mutation.isPending || !module.tenantEnabled}
                      onClick={() => mutation.mutate({ module: module.module, enabled: !enabled })}
                    >
                      {enabled ? 'Disable' : 'Enable'}
                    </button>
                  </td>
                </tr>
              )
            })}
          </tbody>
        </table>
      )}

      {actionError && <div className="alert alert-error">{actionError}</div>}
    </div>
  )
}
