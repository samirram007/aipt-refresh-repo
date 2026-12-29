import { useEffect } from 'react'
import { Link, Outlet, useNavigate } from '@tanstack/react-router'
import { useAuth } from '@/features/auth/auth-context'

const highlights = [
  'Isolated database schema for each tenant',
  'Accounting, documents and modules per company',
  'Your own subdomain and custom domains',
]

/**
 * Layout for guest pages such as login and register. Signed-in users go
 * to the dashboard.
 */
export function GuestLayout() {
  const { isAuthenticated, isAuthLoading } = useAuth()
  const navigate = useNavigate()

  useEffect(() => {
    if (!isAuthLoading && isAuthenticated) {
      navigate({ to: '/dashboard', replace: true })
    }
  }, [isAuthLoading, isAuthenticated, navigate])

  return (
    <div className="grid min-h-screen lg:grid-cols-2">
      <aside className="hidden flex-col justify-between bg-primary p-10 text-primary-foreground lg:flex">
        <Link to="/" className="text-lg font-semibold">
          AIPT ERP
        </Link>
        <div className="grid max-w-md gap-4">
          <h1 className="text-3xl font-semibold leading-tight">
            Run your accounting and operations in one tenant workspace.
          </h1>
          <p className="text-sm text-primary-foreground/80">
            Sign in to manage your companies, domains, and modules.
          </p>
          <ul className="mt-2 grid gap-2 text-sm text-primary-foreground/90">
            {highlights.map((item) => (
              <li key={item} className="flex items-start gap-2">
                <span aria-hidden="true" className="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary-foreground/70" />
                <span>{item}</span>
              </li>
            ))}
          </ul>
        </div>
        <p className="text-xs text-primary-foreground/60">
          © 2026 AIPT ERP. Multi-tenant accounting and ERP.
        </p>
      </aside>

      <div className="flex min-h-screen flex-col">
        <header className="flex items-center justify-between px-6 py-5 lg:hidden">
          <Link to="/" className="text-base font-semibold text-foreground">
            AIPT ERP
          </Link>
          <Link to="/" className="text-sm text-muted-foreground hover:text-foreground">
            Back to home
          </Link>
        </header>

        <main className="flex flex-1 items-center justify-center px-4 py-8 sm:px-6">
          <div className="w-full max-w-md">
            <Outlet />
          </div>
        </main>

        <footer className="px-6 py-5 text-center text-xs text-muted-foreground">
          Need help? Contact your workspace administrator.
        </footer>
      </div>
    </div>
  )
}
