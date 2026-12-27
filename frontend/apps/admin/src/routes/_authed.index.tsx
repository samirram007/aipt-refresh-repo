import { useQuery } from '@tanstack/react-query'
import { createFileRoute, Link } from '@tanstack/react-router'
import { apiErrorMessage } from '../lib/api'
import { dashboardQueryOptions } from '../features/platform/queries'

export const Route = createFileRoute('/_authed/')({
  loader: ({ context }) => context.queryClient.ensureQueryData(dashboardQueryOptions()),
  component: DashboardPage,
})

function DashboardPage() {
  const { data, isPending, isError, error, refetch } = useQuery(dashboardQueryOptions())

  if (isPending) {
    return <p className="muted">Loading platform dashboard…</p>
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

  const stats = [
    { label: 'Tenants', value: data.stats.companiesTotal },
    { label: 'Active tenants', value: data.stats.companiesActive },
    { label: 'Suspended tenants', value: data.stats.companiesSuspended },
    { label: 'Provisioning', value: data.stats.companiesProvisioning },
    { label: 'Domains', value: data.stats.domainsTotal },
    { label: 'Sub-companies', value: data.stats.subCompaniesTotal },
    { label: 'Modules enabled', value: data.stats.modulesEnabled },
    { label: 'Fiscal years', value: data.stats.fiscalYearsTotal },
    { label: 'Open fiscal years', value: data.stats.fiscalYearsOpen },
    { label: 'Platform users', value: data.stats.platformAdminsTotal },
  ]

  return (
    <div className="stack">
      <div className="page-heading">
        <div>
          <h1>Dashboard</h1>
          <p className="muted">Platform-wide overview of tenants, companies and applications.</p>
        </div>
        <Link to="/companies" className="btn btn-primary">
          Manage companies
        </Link>
      </div>

      <div className="stat-grid">
        {stats.map((stat) => (
          <div key={stat.label} className="card stat-card">
            <span className="stat-value">{stat.value}</span>
            <span className="muted">{stat.label}</span>
          </div>
        ))}
      </div>

      <section className="card">
        <div className="section-heading">
          <h2>Recent companies</h2>
          <Link to="/companies" className="link">
            View all
          </Link>
        </div>

        {data.recentCompanies.length === 0 ? (
          <p className="muted">No companies yet.</p>
        ) : (
          <div className="table-wrap">
            <table className="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Plan</th>
                  <th>Status</th>
                  <th>Domain</th>
                  <th>Fiscal year</th>
                  <th>Sub-companies</th>
                  <th>Modules</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {data.recentCompanies.map((company) => (
                  <tr key={company.id}>
                    <td>{company.name}</td>
                    <td>{company.plan ?? '—'}</td>
                    <td>
                      <span className={`badge badge-${company.status ?? 'unknown'}`}>{company.status ?? 'unknown'}</span>
                    </td>
                    <td>{company.primaryDomain ?? '—'}</td>
                    <td>{company.fiscalYear ?? '—'}</td>
                    <td>{company.companiesCount}</td>
                    <td>{company.enabledModulesCount}</td>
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
        )}
      </section>
    </div>
  )
}
