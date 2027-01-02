import type { LucideIcon } from '@aipt/shared/ui/icons'
import {
  ArrowRightIcon,
  BoxesIcon,
  Building2Icon,
  DatabaseIcon,
  GlobeIcon,
  LogOutIcon,
  PlusIcon,
  RefreshCwIcon,
  ShieldCheckIcon,
  SparklesIcon,
} from '@aipt/shared/ui/icons'
import { toast } from '@aipt/shared'
import { useAuth } from '@/features/auth/auth-context'
import { CompaniesPanel } from '@/features/dashboard/components/companies-panel'
import { DomainsPanel } from '@/features/dashboard/components/domains-panel'
import { ModulesPanel } from '@/features/dashboard/components/modules-panel'
import { SecurityPanel } from '@/features/dashboard/components/security-panel'
import {
  useTenantCompanies,
  useTenantModules,
} from '@/features/companies/company-queries'

function StatCard({
  label,
  value,
  hint,
  icon: Icon,
}: {
  label: string
  value: string
  hint?: string
  icon: LucideIcon
}) {
  return (
    <div className="group rounded-2xl border border-border bg-card p-4 text-card-foreground shadow-sm transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
      <div className="flex items-start justify-between gap-3">
        <div className="min-w-0">
          <p className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
            {label}
          </p>
          <p className="mt-1.5 truncate text-2xl font-semibold tracking-tight text-foreground">{value}</p>
        </div>
        <div className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-primary-foreground">
          <Icon className="size-4" />
        </div>
      </div>
      {hint && <p className="mt-2 truncate text-xs text-muted-foreground">{hint}</p>}
    </div>
  )
}

function QuickLink({
  href,
  label,
  description,
  icon: Icon,
}: {
  href: string
  label: string
  description: string
  icon: LucideIcon
}) {
  return (
    <a
      href={href}
      className="group flex items-center gap-3 rounded-xl border border-white/15 bg-white/10 p-3 text-left backdrop-blur transition-colors hover:bg-white/20"
    >
      <div className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-white">
        <Icon className="size-4" />
      </div>
      <div className="min-w-0 flex-1">
        <p className="text-sm font-semibold text-white">{label}</p>
        <p className="truncate text-[11px] text-white/70">{description}</p>
      </div>
      <ArrowRightIcon className="size-4 shrink-0 text-white/70 transition-transform group-hover:translate-x-0.5 group-hover:text-white" />
    </a>
  )
}

export function DashboardPage() {
  const { tenant, logout } = useAuth()
  const companiesQuery = useTenantCompanies(true)
  const modulesQuery = useTenantModules(true)

  const companies = companiesQuery.data ?? []
  const tenantDomain = tenant?.domain ?? 'Not set'
  const modules = modulesQuery.data ?? []
  const enabledModules = modules.filter((module) => module.enabled).length
  const liveCompanies = companies.filter((company) => !company.isDeleted)
  const deletedCompanies = companies.length - liveCompanies.length
  const activeCompanies = liveCompanies.filter((company) => company.isActive).length
  const inactiveCompanies = liveCompanies.length - activeCompanies
  const databaseReadyCompanies = liveCompanies.filter((company) => !!company.databaseName).length
  const missingDatabase = liveCompanies.filter((company) => !company.databaseName)

  const attentionItems: Array<{ id: string; message: string; href: string; action: string }> = []
  if (!companiesQuery.isPending && liveCompanies.length === 0) {
    attentionItems.push({ id: 'no-companies', message: 'No company exists under this tenant yet.', href: '#companies', action: 'Create company' })
  }
  if (!tenant?.domain) {
    attentionItems.push({ id: 'no-domain', message: 'Tenant domain is not set.', href: '#domains', action: 'Set domain' })
  }
  if (missingDatabase.length > 0) {
    attentionItems.push({
      id: 'missing-databases',
      message: `${missingDatabase.length} company database${missingDatabase.length === 1 ? ' is' : 's are'} not configured.`,
      href: '#companies',
      action: 'Configure company',
    })
  }

  async function refreshDashboard() {
    try {
      const [companiesResult, modulesResult] = await Promise.all([companiesQuery.refetch(), modulesQuery.refetch()])
      if (companiesResult.isError || modulesResult.isError) {
        toast.error('Refresh incomplete', 'Some dashboard data could not be loaded.')
        return
      }
      toast.success('Dashboard refreshed')
    } catch {
      toast.error('Refresh failed', 'Could not load dashboard data.')
    }
  }

  return (
    <div className="mx-auto grid max-w-6xl gap-6">
      <section id="overview" className="scroll-mt-24">
        <div className="relative overflow-hidden rounded-3xl border border-border bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 p-6 text-white shadow-lg sm:p-8">
          <div className="pointer-events-none absolute -right-20 -top-24 size-64 rounded-full bg-white/10 blur-2xl" />
          <div className="pointer-events-none absolute -bottom-24 left-1/3 size-56 rounded-full bg-fuchsia-400/20 blur-3xl" />

          <div className="relative flex flex-wrap items-start justify-between gap-4">
            <div className="min-w-0">
              <span className="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[11px] font-medium text-white/90 backdrop-blur">
                <SparklesIcon className="size-3" />
                Tenant console
              </span>
              <h1 className="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">
                {tenant?.name ? `${tenant.name} dashboard` : 'Dashboard'}
              </h1>
              <p className="mt-1.5 max-w-xl text-sm text-white/75">
                Manage companies, domains, modules, and account security from one place.
              </p>
              <div className="mt-4 flex flex-wrap items-center gap-2 text-xs">
                {tenant?.plan && (
                  <span className="rounded-full border border-white/20 bg-white/10 px-2.5 py-1 font-medium capitalize text-white backdrop-blur">
                    {tenant.plan} plan
                  </span>
                )}
                {tenant?.status && (
                  <span className="inline-flex items-center gap-1.5 rounded-full border border-emerald-300/30 bg-emerald-400/15 px-2.5 py-1 font-medium capitalize text-emerald-50 backdrop-blur">
                    <span className="size-1.5 rounded-full bg-emerald-300" />
                    {tenant.status}
                  </span>
                )}
                <span className="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 font-medium text-white/90 backdrop-blur">
                  <GlobeIcon className="size-3" />
                  {tenantDomain}
                </span>
              </div>
            </div>

            <div className="flex flex-wrap items-center gap-2">
              <a
                href="#companies"
                className="inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-indigo-700 shadow-sm transition-transform hover:-translate-y-0.5"
              >
                <PlusIcon className="size-4" />
                Manage companies
              </a>
              <button
                type="button"
                onClick={() => void refreshDashboard()}
                disabled={companiesQuery.isFetching || modulesQuery.isFetching}
                className="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-white/10 px-3 py-2 text-sm font-medium text-white backdrop-blur transition-colors hover:bg-white/20 disabled:opacity-60"
              >
                <RefreshCwIcon className={`size-4 ${companiesQuery.isFetching || modulesQuery.isFetching ? 'animate-spin' : ''}`} />
                Refresh
              </button>
              <button
                type="button"
                onClick={() => logout()}
                className="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-white/10 px-3 py-2 text-sm font-medium text-white backdrop-blur transition-colors hover:bg-white/20"
              >
                <LogOutIcon className="size-4" />
                Logout
              </button>
            </div>
          </div>

          <div className="relative mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <QuickLink href="#companies" label="Companies" description="Create, configure, recover" icon={Building2Icon} />
            <QuickLink href="#domains" label="Domains" description="Tenant primary domain" icon={GlobeIcon} />
            <QuickLink href="#modules" label="Modules" description="Enable or disable features" icon={BoxesIcon} />
            <QuickLink href="#security" label="Security" description="Password and access" icon={ShieldCheckIcon} />
          </div>
        </div>

        <div className="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard
            label="Live companies"
            value={companiesQuery.isPending ? '…' : String(liveCompanies.length)}
            hint={`${activeCompanies} active · ${inactiveCompanies} inactive · ${deletedCompanies} deleted`}
            icon={Building2Icon}
          />
          <StatCard
            label="Databases ready"
            value={companiesQuery.isPending ? '…' : `${databaseReadyCompanies}/${liveCompanies.length}`}
            hint={missingDatabase.length > 0 ? `${missingDatabase.length} need setup` : 'All company databases are configured'}
            icon={DatabaseIcon}
          />
          <StatCard
            label="Modules enabled"
            value={modulesQuery.isPending ? '…' : `${enabledModules}/${modules.length}`}
            hint="Active modules for this tenant"
            icon={BoxesIcon}
          />
          <StatCard
            label="Tenant domain"
            value={tenantDomain}
            hint={tenant?.fiscalYear ? `Fiscal year ${String(tenant.fiscalYear)}` : 'Primary domain for company URLs'}
            icon={GlobeIcon}
          />
        </div>

        {(companiesQuery.isError || modulesQuery.isError) && (
          <div className="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm">
            <p className="text-destructive">Some dashboard data could not be loaded.</p>
            <button
              type="button"
              onClick={() => void refreshDashboard()}
              className="inline-flex items-center gap-1.5 rounded-lg border border-border bg-background px-3 py-1.5 text-xs font-medium"
            >
              <RefreshCwIcon className="size-3.5" />
              Retry
            </button>
          </div>
        )}

        {attentionItems.length > 0 && (
          <div className="mt-4 rounded-2xl border border-amber-300/60 bg-amber-50 p-4 text-amber-950 shadow-sm dark:border-amber-400/30 dark:bg-amber-950/30 dark:text-amber-100">
            <p className="text-sm font-semibold">Needs attention</p>
            <ul className="mt-2 grid gap-2">
              {attentionItems.map((item) => (
                <li key={item.id} className="flex flex-wrap items-center justify-between gap-2 text-sm">
                  <span>{item.message}</span>
                  <a href={item.href} className="text-xs font-semibold underline underline-offset-2">
                    {item.action}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        )}
      </section>

      <CompaniesPanel />
      <DomainsPanel />
      <ModulesPanel />
      <SecurityPanel />
    </div>
  )
}
