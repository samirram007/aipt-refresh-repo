import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API, useTheme } from '@aipt/shared'
import {
  Building2Icon,
  CalendarRangeIcon,
  GlobeIcon,
  KeyboardIcon,
  MoonIcon,
  ShieldCheckIcon,
  SunIcon,
  UserIcon,
} from '@aipt/shared/ui/icons'
import { Spinner } from '../components/Spinner'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/settings')({
  component: SettingsPage,
})

function InfoRow({ label, value }: { label: string; value: string }) {
  return (
    <div className="flex items-start justify-between gap-4 border-b border-border/70 py-2.5 text-sm last:border-b-0">
      <span className="text-muted-foreground">{label}</span>
      <span className="max-w-[60%] truncate text-right font-medium text-foreground">{value}</span>
    </div>
  )
}

function SettingsPage() {
  const { user, tenant, company, userFiscalYear, refreshMe } = useAuth()
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })
  const [theme, setTheme] = useTheme()

  if (isLoading && !user) {
    return (
      <div className="flex flex-col items-center gap-2 p-12 text-muted-foreground">
        <Spinner />
        <p>Loading settings…</p>
      </div>
    )
  }

  if (error && !user) {
    return (
      <div className="p-8 text-center text-destructive">
        <p>Error loading settings.</p>
        <button
          type="button"
          onClick={() => refreshMe()}
          className="mt-2 rounded-lg border border-border px-3 py-1.5 text-sm text-foreground hover:bg-accent"
        >
          Retry
        </button>
      </div>
    )
  }

  const profile = data?.user ?? user
  const org = data?.tenant ?? tenant
  const activeCompany = data?.company ?? company
  const selectedFiscalYear = data?.userFiscalYear?.fiscalYear ?? userFiscalYear?.fiscalYear

  return (
    <div className="mx-auto max-w-5xl space-y-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="text-2xl font-semibold tracking-tight text-foreground">Settings</h1>
          <p className="mt-1 text-sm text-muted-foreground">
            Control your workspace appearance, account and session details.
          </p>
        </div>
        <Link
          to="/erp"
          className="rounded-lg border border-border bg-card px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
        >
          Back to ERP
        </Link>
      </div>

      <div className="grid gap-5 lg:grid-cols-2">
        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-center gap-3">
            <div className="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
              {theme === 'dark' ? <MoonIcon className="size-4" /> : <SunIcon className="size-4" />}
            </div>
            <div>
              <h2 className="text-sm font-semibold text-foreground">Appearance</h2>
              <p className="text-xs text-muted-foreground">Choose how the ERP looks on this device.</p>
            </div>
          </div>

          <div className="mt-4 grid grid-cols-2 gap-3">
            <button
              type="button"
              onClick={() => setTheme('light')}
              className={`flex items-center gap-3 rounded-xl border p-3 text-left transition-colors ${
                theme === 'light'
                  ? 'border-primary bg-accent text-foreground'
                  : 'border-border bg-background text-muted-foreground hover:bg-accent/60'
              }`}
            >
              <SunIcon className="size-4" />
              <span>
                <span className="block text-sm font-medium">Light</span>
                <span className="block text-[11px] text-muted-foreground">Bright workspace</span>
              </span>
            </button>
            <button
              type="button"
              onClick={() => setTheme('dark')}
              className={`flex items-center gap-3 rounded-xl border p-3 text-left transition-colors ${
                theme === 'dark'
                  ? 'border-primary bg-accent text-foreground'
                  : 'border-border bg-background text-muted-foreground hover:bg-accent/60'
              }`}
            >
              <MoonIcon className="size-4" />
              <span>
                <span className="block text-sm font-medium">Dark</span>
                <span className="block text-[11px] text-muted-foreground">Low light workspace</span>
              </span>
            </button>
          </div>
        </section>

        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-center gap-3">
            <div className="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <UserIcon className="size-4" />
            </div>
            <div>
              <h2 className="text-sm font-semibold text-foreground">Account</h2>
              <p className="text-xs text-muted-foreground">Your signed-in profile and security.</p>
            </div>
          </div>
          <div className="mt-3">
            <InfoRow label="Name" value={profile?.name ?? '—'} />
            <InfoRow label="Email" value={profile?.email ?? '—'} />
            <InfoRow label="Role" value={profile?.role ?? '—'} />
            <InfoRow label="Tenant ID" value={String(profile?.tenantId ?? '—')} />
          </div>
          <div className="mt-4 flex flex-wrap gap-2">
            <Link
              to="/profile"
              className="rounded-lg bg-primary px-3 py-2 text-xs font-medium text-primary-foreground hover:opacity-90"
            >
              Edit profile
            </Link>
            <Link
              to="/profile"
              className="rounded-lg border border-border px-3 py-2 text-xs font-medium text-foreground hover:bg-accent"
            >
              Change password
            </Link>
          </div>
        </section>

        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-center gap-3">
            <div className="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <Building2Icon className="size-4" />
            </div>
            <div>
              <h2 className="text-sm font-semibold text-foreground">Tenant & company</h2>
              <p className="text-xs text-muted-foreground">Active workspace details.</p>
            </div>
          </div>
          <div className="mt-3">
            <InfoRow label="Tenant" value={org?.name ?? '—'} />
            <InfoRow label="Plan" value={org?.plan ?? '—'} />
            <InfoRow label="Status" value={org?.status ?? '—'} />
            <InfoRow label="Domain" value={org?.domain ?? org?.subdomain ?? '—'} />
            <InfoRow label="Company" value={activeCompany?.name ?? '—'} />
            <InfoRow label="Company code" value={activeCompany?.code ?? '—'} />
            <InfoRow label="Currency" value={activeCompany?.currency ?? '—'} />
            <InfoRow label="Fiscal year" value={selectedFiscalYear?.name ?? String(org?.fiscalYear ?? '—')} />
          </div>
        </section>

        <section className="rounded-2xl border border-border bg-card p-5">
          <div className="flex items-center gap-3">
            <div className="flex size-9 items-center justify-center rounded-lg bg-primary/10 text-primary">
              <KeyboardIcon className="size-4" />
            </div>
            <div>
              <h2 className="text-sm font-semibold text-foreground">Keyboard shortcuts</h2>
              <p className="text-xs text-muted-foreground">Move faster around the workspace.</p>
            </div>
          </div>
          <div className="mt-3 space-y-2 text-xs">
            {[
              ['Search modules', 'Ctrl + K'],
              ['Open calculator', 'Ctrl + M'],
              ['Open settings', 'Ctrl + S'],
              ['Open profile', 'Ctrl + Shift + P'],
              ['Change background', 'Ctrl + Shift + B'],
              ['Change password', 'Ctrl + Shift + D'],
              ['Log out', 'Ctrl + Shift + Q'],
            ].map(([label, keys]) => (
              <div key={label} className="flex items-center justify-between gap-3 rounded-lg border border-border bg-background/60 px-3 py-2">
                <span className="text-muted-foreground">{label}</span>
                <kbd className="rounded border border-border bg-muted px-2 py-0.5 font-medium text-foreground">{keys}</kbd>
              </div>
            ))}
          </div>
          <div className="mt-4 flex items-start gap-2 rounded-lg border border-border bg-background/60 p-3 text-[11px] text-muted-foreground">
            <ShieldCheckIcon className="mt-0.5 size-3.5 shrink-0 text-primary" />
            Your session is protected by a domain-bound token. If you switch company domain, sign in again there.
          </div>
          <div className="mt-3 flex items-center gap-2 text-[11px] text-muted-foreground">
            <CalendarRangeIcon className="size-3.5" />
            <GlobeIcon className="size-3.5" />
            <span>Theme and session data stay on this device.</span>
          </div>
        </section>
      </div>
    </div>
  )
}
