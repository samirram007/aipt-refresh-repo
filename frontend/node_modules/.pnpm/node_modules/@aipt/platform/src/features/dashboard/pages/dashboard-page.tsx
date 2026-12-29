import { useAuth } from '@/features/auth/auth-context'
import { CompaniesPanel } from '@/features/dashboard/components/companies-panel'
import { DomainsPanel } from '@/features/dashboard/components/domains-panel'
import { ModulesPanel } from '@/features/dashboard/components/modules-panel'
import { SecurityPanel } from '@/features/dashboard/components/security-panel'
import {
  useTenantCompanies,
  useTenantModules,
} from '@/features/companies/company-queries'

function StatCard({ label, value, hint }: { label: string; value: string; hint?: string }) {
  return (
    <div className="rounded-xl border bg-background p-4">
      <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </p>
      <p className="mt-1 text-2xl font-semibold text-foreground">{value}</p>
      {hint && <p className="mt-1 text-xs text-muted-foreground">{hint}</p>}
    </div>
  )
}

export function DashboardPage() {
  const { tenant, logout } = useAuth()
  const companiesQuery = useTenantCompanies(true)
  const modulesQuery = useTenantModules(true)
  console.log('tenant', tenant)

  const companies = companiesQuery.data ?? []
  const tenantDomain = tenant?.domain ?? 'Not set'
  const modules = modulesQuery.data ?? []
  const enabledModules = modules.filter((module) => module.enabled).length

  return (
    <div className="mx-auto grid max-w-5xl gap-6">
      <section id="overview" className="scroll-mt-24">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h1 className="text-2xl font-semibold text-foreground">
              {tenant?.name ? `${tenant.name} dashboard` : 'Dashboard'}
            </h1>
            <p className="mt-1 text-sm text-muted-foreground">
              Manage your companies, domains, modules, and account security.
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2 text-xs">
            <button
              type="button"
              onClick={() => logout()}
              className="rounded-full border bg-background px-2.5 py-1 font-medium text-foreground hover:bg-accent"
            >
              Logout
            </button>
            {tenant?.plan && (
              <span className="rounded-full border bg-background px-2.5 py-1 font-medium text-foreground capitalize">
                {tenant.plan} plan
              </span>
            )}
            {tenant?.status && (
              <span className="rounded-full border bg-background px-2.5 py-1 font-medium text-muted-foreground capitalize">
                {tenant.status}
              </span>
            )}
          </div>
        </div>

        <div className="mt-5 rounded-xl border bg-background p-5">
          <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
            Your Tenant
          </p>
          <h2 className="mt-1 text-xl font-semibold text-foreground">
            {tenant?.name ?? 'Tenant name unavailable'}
          </h2>
          <dl className="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
              <dt className="text-xs text-muted-foreground">Status</dt>
              <dd className="font-medium text-foreground capitalize">{tenant?.status ?? '—'}</dd>
            </div>
            <div>
              <dt className="text-xs text-muted-foreground">Plan</dt>
              <dd className="font-medium text-foreground capitalize">{tenant?.plan ?? '—'}</dd>
            </div>
            <div>
              <dt className="text-xs text-muted-foreground">Primary domain</dt>
              <dd className="truncate font-medium text-foreground">{tenant?.domain ?? tenant?.subdomain ?? '—'}</dd>
            </div>
            <div>
              <dt className="text-xs text-muted-foreground">Companies</dt>
              <dd className="font-medium text-foreground">
                {companiesQuery.isPending ? '…' : String(companies.length)}
              </dd>
            </div>
          </dl>
        </div>

        <div className="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <StatCard
            label="Companies"
            value={companiesQuery.isPending ? '…' : String(companies.length)}
            hint="Companies under this tenant"
          />
          <StatCard
            label="Modules enabled"
            value={modulesQuery.isPending ? '…' : `${enabledModules}/${modules.length}`}
            hint="Active modules for this tenant"
          />
          <StatCard
            label="Tenant domain"
            value={tenantDomain}
            hint="Parent domain for company domains"
          />
          <StatCard
            label="Fiscal year"
            value={tenant?.fiscalYear ? String(tenant.fiscalYear) : '—'}
            hint={tenant?.tenantDatabase ?? tenant?.subdomain ?? undefined}
          />
        </div>
      </section>

      <CompaniesPanel />
      <DomainsPanel />
      <ModulesPanel />
      <SecurityPanel />
    </div>
  )
}
