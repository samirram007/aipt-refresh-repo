import { Link, Outlet, useNavigate } from '@tanstack/react-router'
import { useAuth } from '@/features/auth/auth-context'
import { Button } from '@aipt/shared/components/ui/button'

const navItems = [
  { label: 'Overview', href: '#overview' },
  { label: 'Companies', href: '#companies' },
  { label: 'Domains', href: '#domains' },
  { label: 'Modules', href: '#modules' },
  { label: 'Security', href: '#security' },
]

/**
 * Layout for signed-in tenant pages. It shows the tenant navigation and
 * lets the user sign out.
 */
export function AuthLayout() {
  const { tenant, logout } = useAuth()
  const navigate = useNavigate()

  async function handleLogout() {
    try {
      await logout()
    } finally {
      navigate({ to: '/login', replace: true })
    }
  }

  return (
    <div className="flex min-h-screen bg-muted/40">
      <aside className="hidden w-64 shrink-0 flex-col border-r bg-background lg:flex">
        <div className="border-b px-5 py-4">
          <Link to="/dashboard" className="text-base font-semibold text-foreground">
            AIPT ERP
          </Link>
          <p className="mt-1 truncate text-xs text-muted-foreground">
            {tenant?.name ?? 'Tenant workspace'}
          </p>
        </div>
        <nav className="flex-1 p-3">
          <ul className="grid gap-1">
            {navItems.map((item) => (
              <li key={item.href}>
                <a
                  href={item.href}
                  className="flex items-center rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                >
                  {item.label}
                </a>
              </li>
            ))}
          </ul>
        </nav>
        <div className="border-t p-3">
          <Button type="button" variant="outline" className="w-full" onClick={handleLogout}>
            Logout
          </Button>
        </div>
      </aside>

      <div className="flex min-w-0 flex-1 flex-col">
        <header className="flex items-center justify-between gap-3 border-b bg-background px-4 py-3 lg:px-8">
          <div className="flex min-w-0 items-center gap-3">
            <Link to="/dashboard" className="text-sm font-semibold text-foreground lg:hidden">
              AIPT ERP
            </Link>
            <span className="hidden truncate text-sm text-muted-foreground lg:inline">
              {tenant?.name ?? 'Tenant workspace'}
            </span>
          </div>
          <Button type="button" variant="outline" size="sm" className="lg:hidden" onClick={handleLogout}>
            Logout
          </Button>
        </header>

        <nav className="border-b bg-background px-4 py-2 lg:hidden">
          <div className="flex gap-1 overflow-x-auto">
            {navItems.map((item) => (
              <a
                key={item.href}
                href={item.href}
                className="shrink-0 rounded-lg px-2.5 py-1.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
              >
                {item.label}
              </a>
            ))}
          </div>
        </nav>

        <main className="flex-1 px-4 py-6 lg:px-8">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
