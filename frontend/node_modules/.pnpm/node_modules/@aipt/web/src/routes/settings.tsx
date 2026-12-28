import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import { Spinner } from '../components/Spinner'

export const Route = createFileRoute('/settings')({
  component: SettingsPage,
})

function SettingsPage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: !!localStorage.getItem('token'),
  })

  if (isLoading) {
    return (
      <div className="flex flex-col items-center gap-2 p-12 text-muted-foreground">
        <Spinner />
        <p>Loading settings…</p>
      </div>
    )
  }

  if (error) {
    return (
      <div className="p-8 text-center text-destructive">
        <p>Error loading settings.</p>
        <p className="mt-1 text-sm">{String(error)}</p>
      </div>
    )
  }

  const user = data?.user ?? null
  const org = data?.organization ?? null

  return (
    <div className="space-y-5">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h1 className="text-2xl font-semibold tracking-tight">Settings</h1>
          <p className="mt-1 text-sm text-muted-foreground">Account and organization settings</p>
        </div>
        <Link
          to="/erp"
          className="rounded-lg border border-border bg-card px-3 py-2 text-sm text-foreground transition-colors hover:bg-accent"
        >
          Back to ERP
        </Link>
      </div>

      <div className="grid gap-4 lg:grid-cols-2">
        <section className="rounded-xl border border-border bg-card p-5">
          <h3 className="text-sm font-semibold text-primary">Organization</h3>
          <div className="mt-3 space-y-1 text-sm text-muted-foreground">
            <div><strong className="text-foreground">Name:</strong> {org?.name ?? '—'}</div>
            <div><strong className="text-foreground">Slug:</strong> {org?.slug ?? '—'}</div>
            <div><strong className="text-foreground">Fiscal Year:</strong> {org?.fiscalYear ?? '—'}</div>
          </div>
        </section>

        <section className="rounded-xl border border-border bg-card p-5">
          <h3 className="text-sm font-semibold text-primary">Your Profile</h3>
          <div className="mt-3 space-y-1 text-sm text-muted-foreground">
            <div><strong className="text-foreground">Name:</strong> {user?.name ?? '—'}</div>
            <div><strong className="text-foreground">Email:</strong> {user?.email ?? '—'}</div>
            <div><strong className="text-foreground">Role:</strong> {user?.role ?? '—'}</div>
            <div><strong className="text-foreground">Organization ID:</strong> {user?.organizationId ?? '—'}</div>
          </div>
          <p className="mt-4 text-xs text-muted-foreground">
            Profile updates can be made through your organization admin.
          </p>
        </section>
      </div>
    </div>
  )
}
