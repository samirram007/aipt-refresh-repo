import { useState } from 'react'
import { keepPreviousData, useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { PlatformOrganizationCreateSchema } from '@aipt/shared'
import { apiErrorMessage, platformApi, type CompanyListFilters } from '../lib/api'
import { companyListQueryOptions, platformKeys } from '../features/platform/queries'

export const Route = createFileRoute('/_authed/companies/')({
  component: CompaniesPage,
})

function CreateTenantForm({ onDone }: { onDone: () => void }) {
  const queryClient = useQueryClient()
  const navigate = useNavigate()
  const [form, setForm] = useState({
    name: '',
    slug: '',
    plan: 'starter',
    fiscalYear: String(new Date().getFullYear()),
    ownerName: '',
    ownerEmail: '',
    ownerPassword: '',
    domain: '',
  })
  const [error, setError] = useState('')

  const mutation = useMutation({
    mutationFn: (input: Parameters<typeof platformApi.companies.create>[0]) => platformApi.companies.create(input),
    onSuccess: async (created) => {
      setError('')
      await queryClient.invalidateQueries({ queryKey: platformKeys.all })
      onDone()
      await navigate({ to: '/companies/$companyId', params: { companyId: created.id } })
    },
    onError: (err) => setError(apiErrorMessage(err)),
  })

  function update(field: keyof typeof form) {
    return (event: React.ChangeEvent<HTMLInputElement>) => setForm((current) => ({ ...current, [field]: event.target.value }))
  }

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = PlatformOrganizationCreateSchema.safeParse({
      ...form,
      ownerPassword: form.ownerPassword || undefined,
      domain: form.domain || undefined,
    })

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    setError('')
    mutation.mutate({
      name: parsed.data.name,
      slug: parsed.data.slug,
      plan: parsed.data.plan,
      fiscalYear: parsed.data.fiscalYear,
      ownerName: parsed.data.ownerName,
      ownerEmail: parsed.data.ownerEmail,
      ownerPassword: parsed.data.ownerPassword || undefined,
      domain: parsed.data.domain || undefined,
    })
  }

  return (
    <form className="card stack" onSubmit={handleSubmit}>
      <h2>New tenant</h2>
      <p className="muted">This creates the tenant database, its first company and fiscal year.</p>

      <div className="form-grid">
        <label className="field">
          <span>Tenant name</span>
          <input className="input" value={form.name} onChange={update('name')} required />
        </label>
        <label className="field">
          <span>Slug</span>
          <input className="input mono" value={form.slug} onChange={update('slug')} placeholder="acme-corp" required />
        </label>
        <label className="field">
          <span>Plan</span>
          <input className="input" value={form.plan} onChange={update('plan')} />
        </label>
        <label className="field">
          <span>Fiscal year</span>
          <input className="input" inputMode="numeric" value={form.fiscalYear} onChange={update('fiscalYear')} />
        </label>
        <label className="field">
          <span>Owner name</span>
          <input className="input" value={form.ownerName} onChange={update('ownerName')} required />
        </label>
        <label className="field">
          <span>Owner email</span>
          <input className="input" type="email" value={form.ownerEmail} onChange={update('ownerEmail')} required />
        </label>
        <label className="field">
          <span>Owner password</span>
          <input className="input" type="password" value={form.ownerPassword} onChange={update('ownerPassword')} placeholder="Optional" />
        </label>
        <label className="field">
          <span>Domain</span>
          <input className="input" value={form.domain} onChange={update('domain')} placeholder="Optional" />
        </label>
      </div>

      {error && <div className="alert alert-error">{error}</div>}

      <div>
        <button type="submit" className="btn btn-primary" disabled={mutation.isPending}>
          {mutation.isPending ? 'Creating tenant…' : 'Create tenant'}
        </button>
      </div>
    </form>
  )
}

const statuses = ['', 'active', 'suspended', 'provisioning']

function CompaniesPage() {
  const [showCreate, setShowCreate] = useState(false)
  const [search, setSearch] = useState('')
  const [status, setStatus] = useState('')
  const [page, setPage] = useState(1)
  const [filters, setFilters] = useState<CompanyListFilters>({ page: 1, perPage: 10 })

  const { data, isPending, isError, error, refetch, isFetching } = useQuery({
    ...companyListQueryOptions(filters),
    placeholderData: keepPreviousData,
  })

  function applyFilters(event: React.FormEvent) {
    event.preventDefault()
    setPage(1)
    setFilters({ search: search.trim() || undefined, status: status || undefined, page: 1, perPage: 10 })
  }

  function goToPage(nextPage: number) {
    setPage(nextPage)
    setFilters((current) => ({ ...current, page: nextPage }))
  }

  return (
    <div className="stack">
      <div className="page-heading">
        <div>
          <h1>Companies</h1>
          <p className="muted">Tenants, their domains, companies and activated modules.</p>
        </div>
        <button type="button" className="btn btn-primary" onClick={() => setShowCreate((value) => !value)}>
          {showCreate ? 'Close form' : 'Add tenant'}
        </button>
      </div>

      {showCreate && <CreateTenantForm onDone={() => setShowCreate(false)} />}

      <form className="card filter-row" onSubmit={applyFilters}>
        <label className="field">
          <span>Search</span>
          <input
            className="input"
            type="search"
            placeholder="Name, slug, owner email or database"
            value={search}
            onChange={(event) => setSearch(event.target.value)}
          />
        </label>

        <label className="field">
          <span>Status</span>
          <select className="input" value={status} onChange={(event) => setStatus(event.target.value)}>
            {statuses.map((value) => (
              <option key={value || 'all'} value={value}>
                {value === '' ? 'All statuses' : value}
              </option>
            ))}
          </select>
        </label>

        <button type="submit" className="btn btn-primary">
          {isFetching ? 'Loading…' : 'Search'}
        </button>
      </form>

      {isError ? (
        <div className="alert alert-error">
          <p>{apiErrorMessage(error)}</p>
          <button type="button" className="btn btn-ghost" onClick={() => refetch()}>
            Retry
          </button>
        </div>
      ) : isPending ? (
        <p className="muted">Loading companies…</p>
      ) : data.data.length === 0 ? (
        <div className="card">
          <p className="muted">No companies match these filters.</p>
        </div>
      ) : (
        <>
          <div className="card table-wrap">
            <table className="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Slug</th>
                  <th>Plan</th>
                  <th>Status</th>
                  <th>Primary domain</th>
                  <th>Companies</th>
                  <th>Modules</th>
                  <th>Owner</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {data.data.map((company) => (
                  <tr key={company.id}>
                    <td>{company.name}</td>
                    <td className="mono">{company.slug}</td>
                    <td>{company.plan ?? '—'}</td>
                    <td>
                      <span className={`badge badge-${company.status ?? 'unknown'}`}>{company.status ?? 'unknown'}</span>
                    </td>
                    <td>{company.primaryDomain ?? '—'}</td>
                    <td>{company.companiesCount}</td>
                    <td>{company.enabledModulesCount}</td>
                    <td>
                      {company.ownerName ?? '—'}
                      {company.ownerEmail && <div className="muted small">{company.ownerEmail}</div>}
                    </td>
                    <td className="table-actions">
                      <Link to="/companies/$companyId" params={{ companyId: company.id }} className="link">
                        Open
                      </Link>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <div className="pagination">
            <span className="muted">
              Page {data.meta.currentPage} of {data.meta.lastPage} · {data.meta.total} company(s)
            </span>
            <div className="row">
              <button type="button" className="btn btn-ghost" disabled={page <= 1} onClick={() => goToPage(page - 1)}>
                Previous
              </button>
              <button
                type="button"
                className="btn btn-ghost"
                disabled={page >= data.meta.lastPage}
                onClick={() => goToPage(page + 1)}
              >
                Next
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  )
}
