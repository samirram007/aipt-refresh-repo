import { createRootRouteWithContext, Link, Outlet, useNavigate, useRouterState } from '@tanstack/react-router'
import type { QueryClient } from '@tanstack/react-query'
import { AuthProvider, useAuth } from '../lib/authProvider'
import type { AuthStore } from '../lib/auth'

export interface RouterContext {
  auth: AuthStore
  queryClient: QueryClient
}

export const Route = createRootRouteWithContext<RouterContext>()({
  component: RootComponent,
})

function RootComponent() {
  return (
    <AuthProvider>
      <Shell />
    </AuthProvider>
  )
}

function Shell() {
  const { isAuthenticated, admin, logout } = useAuth()
  const navigate = useNavigate()
  const pathname = useRouterState({ select: (state) => state.location.pathname })

  async function handleLogout() {
    await logout()
    navigate({ to: '/login' })
  }

  const links = [
    { to: '/', label: 'Dashboard', active: pathname === '/' },
    { to: '/companies', label: 'Companies', active: pathname.startsWith('/companies') },
    { to: '/admins', label: 'Platform users', active: pathname.startsWith('/admins') },
    { to: '/reference', label: 'Reference data', active: pathname.startsWith('/reference') },
    { to: '/unique-quantity-codes', label: 'Quantity codes', active: pathname.startsWith('/unique-quantity-codes') },
  ]

  return (
    <div className="app-shell">
      <header className="topbar">
        <div className="topbar-left">
          <Link to="/" className="brand">
            AIPT Platform Admin
          </Link>
          {isAuthenticated && (
            <nav className="topbar-nav">
              {links.map((link) => (
                <Link key={link.to} to={link.to} className={link.active ? 'nav-link active' : 'nav-link'}>
                  {link.label}
                </Link>
              ))}
            </nav>
          )}
        </div>
        <div className="topbar-right">
          {isAuthenticated ? (
            <>
              <span className="muted">{admin?.name ?? admin?.email}</span>
              <button type="button" className="btn btn-ghost" onClick={handleLogout}>
                Logout
              </button>
            </>
          ) : (
            pathname !== '/login' && (
              <Link to="/login" className="btn btn-ghost">
                Admin login
              </Link>
            )
          )}
        </div>
      </header>
      <main className="page">
        <Outlet />
      </main>
    </div>
  )
}
