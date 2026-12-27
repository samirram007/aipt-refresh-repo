import { createRootRoute, Link, Outlet } from '@tanstack/react-router'
import { API_BASE_URL } from '@aipt/shared'
import { AuthProvider, useAuth } from '../lib/authProvider'
import { Button } from '../components/ui/button'

const CRM_LINKS = [
  { to: '/crm', label: 'CRM Dashboard' },
  { to: '/crm/leads', label: 'Leads' },
  { to: '/crm/contacts', label: 'Contacts' },
  { to: '/crm/organizations', label: 'Organizations' },
  { to: '/crm/deals', label: 'Opportunities' },
  { to: '/crm/pipeline', label: 'Pipeline' },
  { to: '/crm/activities', label: 'Activities' },
  { to: '/crm/follow-ups', label: 'Follow-ups' },
  { to: '/crm/quotations', label: 'Quotations' },
  { to: '/crm/customers', label: 'Customers' },
  { to: '/crm/timeline', label: 'Customer Timeline' },
  { to: '/crm/reports', label: 'Reports' },
  { to: '/crm/settings', label: 'Settings' },
]

const ERP_LINKS = [
  { to: '/erp', label: 'ERP Overview' },
  { to: '/erp/items', label: 'Stock Items' },
  { to: '/erp/parties', label: 'Parties' },
  { to: '/erp/vouchers', label: 'Vouchers' },
  { to: '/tenant-modules', label: 'Tenant Modules' },
]

const DOCUMENT_LINKS = [
  { to: '/documents', label: 'Documents' },
]

function NavSection({ title, links }: { title: string; links: { to: string; label: string }[] }) {
  return (
    <div className="flex flex-col gap-1">
      <span className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">{title}</span>
      {links.map((l) => (
        <Link
          key={l.to}
          to={l.to}
          className="text-sm text-foreground/80 hover:text-foreground hover:underline"
        >
          {l.label}
        </Link>
      ))}
    </div>
  )
}

function GuestLayout() {
  return (
    <div className="min-h-screen flex flex-col font-sans">
      <nav className="bg-primary text-primary-foreground px-6 py-3 flex items-center justify-between">
        <Link to="/" className="font-bold text-lg">AIPT ERP</Link>
        <div className="flex items-center gap-3">
          <Link to="/login" className="text-sm hover:underline">Login</Link>
          <Link to="/register" className="text-sm hover:underline">Register</Link>
        </div>
      </nav>
      <main className="flex-1 p-8">
        <Outlet />
      </main>
    </div>
  )
}

function AuthenticatedLayout() {
  const { logout, user, organization } = useAuth()
  return (
    <div className="min-h-screen flex flex-col font-sans">
      <nav className="bg-primary text-primary-foreground px-6 py-3 flex items-center justify-between flex-wrap gap-2">
        <div className="flex items-center gap-4 flex-wrap">
          <Link to="/" className="font-bold text-lg">AIPT ERP</Link>
          {organization && (
            <span className="text-xs px-2 py-0.5 rounded bg-white/10">
              {organization.name || organization.slug || 'Organization'}
            </span>
          )}
          <NavSection title="ERP" links={ERP_LINKS} />
          <NavSection title="CRM" links={CRM_LINKS} />
          <NavSection title="Documents" links={DOCUMENT_LINKS} />
        </div>
        <div className="flex items-center gap-3">
          <span className="text-xs opacity-80">{API_BASE_URL}</span>
          <span className="text-xs opacity-80">{user?.role ?? 'user'}</span>
          <Button variant="outline" onClick={logout} className="text-primary-foreground border-white/30 bg-white/10 hover:bg-white/20">
            Logout
          </Button>
        </div>
      </nav>
      <main className="flex-1">
        <Outlet />
      </main>
    </div>
  )
}

function AdminLayout() {
  const { logout, user, organization } = useAuth()
  return (
    <div className="min-h-screen flex font-sans">
      <aside className="w-64 bg-slate-900 text-white p-4 flex flex-col gap-4">
        <Link to="/" className="font-bold text-lg">AIPT ERP</Link>
        {organization && (
          <span className="text-xs px-2 py-0.5 rounded bg-white/10 self-start">
            {organization.name || organization.slug || 'Organization'}
          </span>
        )}
        <NavSection title="ERP" links={ERP_LINKS} />
        <NavSection title="CRM" links={CRM_LINKS} />
        <NavSection title="Documents" links={DOCUMENT_LINKS} />
        <div className="mt-auto text-xs opacity-60">{user?.email}</div>
      </aside>
      <div className="flex-1 flex flex-col">
        <header className="bg-white border-b px-6 py-3 flex items-center justify-between">
          <span className="text-sm font-medium">Admin Console</span>
          <div className="flex items-center gap-3">
            <span className="text-xs text-muted-foreground">{API_BASE_URL}</span>
            <Button variant="outline" onClick={logout}>Logout</Button>
          </div>
        </header>
        <main className="flex-1 p-6 bg-muted/30">
          <Outlet />
        </main>
      </div>
    </div>
  )
}

function RootInner() {
  const { isAuthenticated, user } = useAuth()
  if (!isAuthenticated) return <GuestLayout />
  if (user?.role === 'admin') return <AdminLayout />
  return <AuthenticatedLayout />
}

export const Route = createRootRoute({
  component: () => (
    <AuthProvider>
      <RootInner />
    </AuthProvider>
  ),
})