import { Link, Outlet } from '@tanstack/react-router'

export function MarketingLayout() {
  return (
    <div className="flex min-h-screen flex-col">
      <header className="sticky top-0 z-10 border-b bg-background/90 backdrop-blur">
        <nav className="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
          <div className="flex items-center gap-6">
            <Link to="/" className="text-base font-semibold text-foreground">
              AIPT ERP
            </Link>
            <div className="hidden items-center gap-4 text-sm sm:flex">
              <Link to="/features" className="text-muted-foreground hover:text-foreground">
                Features
              </Link>
              <Link to="/pricing" className="text-muted-foreground hover:text-foreground">
                Pricing
              </Link>
            </div>
          </div>
          <div className="flex items-center gap-2">
            <Link
              to="/login"
              className="inline-flex h-8 items-center rounded-lg px-2.5 text-sm font-medium text-foreground hover:bg-muted"
            >
              Login
            </Link>
            <Link
              to="/register"
              className="inline-flex h-8 items-center rounded-lg bg-primary px-2.5 text-sm font-medium text-primary-foreground hover:bg-primary/80"
            >
              Start Free Trial
            </Link>
          </div>
        </nav>
      </header>
      <main className="flex-1">
        <Outlet />
      </main>
      <footer className="border-t bg-muted/40 px-4 py-4 text-center text-sm text-muted-foreground">
        © 2026 AIPT ERP. Multi-tenant accounting and ERP for modern businesses.
      </footer>
    </div>
  )
}
