import { useEffect } from 'react'
import { Link, Outlet, useNavigate } from '@tanstack/react-router'
import { applyTheme, useTheme } from '@aipt/shared'
import { useAuth } from '@/features/auth/auth-context'
import { Button } from '@aipt/shared/components/ui/button'
import {
  Building2Icon,
  GlobeIcon,
  LayoutDashboardIcon,
  LogOutIcon,
  MoonIcon,
  ShieldCheckIcon,
  SunIcon,
  BoxesIcon,
} from '@aipt/shared/ui/icons'

const navItems = [
  { label: 'Overview', href: '#overview', icon: LayoutDashboardIcon },
  { label: 'Companies', href: '#companies', icon: Building2Icon },
  { label: 'Domains', href: '#domains', icon: GlobeIcon },
  { label: 'Modules', href: '#modules', icon: BoxesIcon },
  { label: 'Security', href: '#security', icon: ShieldCheckIcon },
]

/**
 * Layout for signed-in tenant pages. It shows the tenant navigation and
 * lets the user sign out.
 */
export function AuthLayout() {
  const { tenant, logout } = useAuth()
  const navigate = useNavigate()
  const [theme, setTheme] = useTheme()

  useEffect(() => {
    applyTheme(theme)
  }, [theme])

  async function handleLogout() {
    try {
      await logout()
    } finally {
      navigate({ to: '/login', replace: true })
    }
  }

  return (
    <div className={`admin-shell ${theme === 'light' ? 'light' : ''} flex min-h-screen bg-muted/40`}>
      <aside className="hidden w-64 shrink-0 flex-col border-r border-border bg-card lg:flex">
        <div className="border-b border-border px-5 py-5">
          <Link to="/dashboard" className="flex items-center gap-3">
            <span className="flex size-9 items-center justify-center rounded-xl bg-primary text-sm font-bold text-primary-foreground shadow-sm">
              A
            </span>
            <span className="min-w-0">
              <span className="block text-base font-semibold text-foreground">AIPT ERP</span>
              <span className="block truncate text-xs text-muted-foreground">
                {tenant?.name ?? 'Tenant workspace'}
              </span>
            </span>
          </Link>
        </div>
        <nav className="flex-1 p-3">
          <p className="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
            Tenant console
          </p>
          <ul className="grid gap-1">
            {navItems.map((item) => {
              const Icon = item.icon
              return (
                <li key={item.href}>
                  <a
                    href={item.href}
                    className="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                  >
                    <Icon className="size-4" />
                    {item.label}
                  </a>
                </li>
              )
            })}
          </ul>
        </nav>
        <div className="space-y-2 border-t border-border p-3">
          <button
            type="button"
            onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
            className="flex w-full items-center justify-between rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground transition-colors hover:bg-accent"
          >
            <span className="flex items-center gap-2">
              {theme === 'dark' ? <SunIcon className="size-4" /> : <MoonIcon className="size-4" />}
              {theme === 'dark' ? 'Light mode' : 'Dark mode'}
            </span>
            <span className="text-[10px] text-muted-foreground">{theme === 'dark' ? 'Dark' : 'Light'}</span>
          </button>
          <Button type="button" variant="outline" className="w-full justify-start gap-2" onClick={handleLogout}>
            <LogOutIcon className="size-4" />
            Logout
          </Button>
        </div>
      </aside>

      <div className="flex min-w-0 flex-1 flex-col">
        <header className="flex items-center justify-between gap-3 border-b border-border bg-card/80 px-4 py-3 backdrop-blur lg:px-8">
          <div className="flex min-w-0 items-center gap-3">
            <Link to="/dashboard" className="flex items-center gap-2 text-sm font-semibold text-foreground lg:hidden">
              <span className="flex size-7 items-center justify-center rounded-lg bg-primary text-xs font-bold text-primary-foreground">
                A
              </span>
              AIPT ERP
            </Link>
            <span className="hidden truncate text-sm text-muted-foreground lg:inline">
              {tenant?.name ?? 'Tenant workspace'}
            </span>
          </div>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
              aria-label="Toggle dark mode"
              title={theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'}
              className="flex size-9 items-center justify-center rounded-lg border border-border bg-background text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
            >
              {theme === 'dark' ? <SunIcon className="size-4" /> : <MoonIcon className="size-4" />}
            </button>
            <Button type="button" variant="outline" size="sm" className="lg:hidden" onClick={handleLogout}>
              Logout
            </Button>
          </div>
        </header>

        <nav className="border-b border-border bg-card/60 px-4 py-2 lg:hidden">
          <div className="flex gap-1 overflow-x-auto">
            {navItems.map((item) => (
              <a
                key={item.href}
                href={item.href}
                className="shrink-0 rounded-lg px-2.5 py-1.5 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-foreground"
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
