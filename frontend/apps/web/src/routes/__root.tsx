import { useEffect, useRef, useState } from 'react'
import { createRootRoute, Link, Outlet, useNavigate, useRouterState } from '@tanstack/react-router'
import {
  FileTextIcon,
  HomeIcon,
  PackageIcon,
  ReceiptTextIcon,
  SearchIcon,
  type LucideIcon,
} from 'lucide-react'
import { AuthProvider, useAuth } from '../lib/authProvider'
import { AppSidebar } from '@/components/shadcn/app-sidebar'
import { ProfileMenu } from '@/components/shadcn/profile-menu'
import { FiscalYearPrompt } from '@/components/fiscal-year-prompt'
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from '@/components/shadcn/ui/breadcrumb'
import { SidebarInset, SidebarProvider, SidebarTrigger } from '@/components/shadcn/ui/sidebar'
import { TooltipProvider } from '@/components/shadcn/ui/tooltip'
import { findCurrentNavItem, isNavItemActive, NAV_GROUPS } from '../lib/navigation'

interface TopLink {
  to: string
  label: string
  icon: LucideIcon
}

const TOP_LINKS: TopLink[] = [
  { to: '/erp', label: 'ERP', icon: PackageIcon },
  { to: '/documents', label: 'Documents', icon: FileTextIcon },
  { to: '/erp/vouchers', label: 'Vouchers', icon: ReceiptTextIcon },
]

const QUICK_TABS = [
  { to: '/erp', label: 'ERP Overview' },
  { to: '/erp/items', label: 'Stock Items' },
  { to: '/erp/parties', label: 'Parties' },
  { to: '/erp/vouchers', label: 'Vouchers' },
  { to: '/erp/base', label: 'Base Modules' },
  { to: '/documents', label: 'Documents' },
]

const SEARCH_ITEMS = NAV_GROUPS.flatMap((group) =>
  group.items.map((item) => ({ ...item, group: group.title })),
)

function LiveClock() {
  const [now, setNow] = useState(() => new Date())

  useEffect(() => {
    const timer = window.setInterval(() => setNow(new Date()), 1000)
    return () => window.clearInterval(timer)
  }, [])

  return (
    <span className="tabular-nums">
      {now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
      })}
    </span>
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
  const { user, organization, company, userFiscalYear } = useAuth()
  const pathname = useRouterState({ select: (state) => state.location.pathname })
  const navigate = useNavigate()
  const searchRef = useRef<HTMLInputElement>(null)
  const [search, setSearch] = useState('')
  const [searchOpen, setSearchOpen] = useState(false)

  const current = findCurrentNavItem(pathname)
  const isDashboard = pathname === '/'
  const groupTitle = current?.group.title ?? 'General'
  const groupTo = current?.group.to ?? '/'
  const pageTitle = isDashboard ? 'Dashboard' : current?.item.label ?? 'Admin Console'
  const fiscalYear = organization?.fiscalYear ?? new Date().getFullYear()
  const selectedFiscalYear = userFiscalYear?.fiscalYear
  const periodLabel = selectedFiscalYear?.startDate && selectedFiscalYear?.endDate
    ? `${selectedFiscalYear.startDate} - ${selectedFiscalYear.endDate}`
    : `01-Jan-${fiscalYear} - 31-Dec-${fiscalYear}`

  const term = search.trim().toLowerCase()
  const searchResults = term
    ? SEARCH_ITEMS.filter(
        (item) =>
          item.label.toLowerCase().includes(term) ||
          item.group.toLowerCase().includes(term),
      ).slice(0, 8)
    : []

  useEffect(() => {
    const onKeyDown = (event: KeyboardEvent) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault()
        searchRef.current?.focus()
        setSearchOpen(true)
      }
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'm') {
        event.preventDefault()
        navigate({ to: '/' })
      }
    }

    window.addEventListener('keydown', onKeyDown)
    return () => window.removeEventListener('keydown', onKeyDown)
  }, [navigate])

  useEffect(() => {
    setSearchOpen(false)
  }, [pathname])

  return (
    <TooltipProvider>
      <SidebarProvider className="admin-shell h-svh overflow-hidden">
        <AppSidebar />
        <SidebarInset className="h-svh overflow-hidden bg-background">
          <header className="flex h-16 shrink-0 items-center gap-2 border-b border-border bg-card/60 px-3 md:px-4">
            <SidebarTrigger className="-ml-1" />
            <nav className="hidden items-center gap-0.5 lg:flex">
              {TOP_LINKS.map((link) => {
                const Icon = link.icon
                const active = isNavItemActive(pathname, link.to)
                return (
                  <Link
                    key={link.to}
                    to={link.to}
                    className={`flex items-center gap-2 rounded-md px-2.5 py-2 text-sm transition-colors ${
                      active
                        ? 'bg-accent text-foreground'
                        : 'text-muted-foreground hover:bg-accent hover:text-foreground'
                    }`}
                  >
                    <Icon className="size-4" />
                    <span className="hidden xl:inline">{link.label}</span>
                  </Link>
                )
              })}
            </nav>

            <div className="ml-auto flex min-w-0 items-center justify-end gap-2 md:gap-3">
              <div className="relative hidden w-48 lg:block xl:w-64">
                <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 size-4 -translate-y-1/2 text-muted-foreground" />
                <input
                  ref={searchRef}
                  type="search"
                  value={search}
                  onChange={(event) => {
                    setSearch(event.target.value)
                    setSearchOpen(true)
                  }}
                  onFocus={() => setSearchOpen(true)}
                  onBlur={() => window.setTimeout(() => setSearchOpen(false), 150)}
                  onKeyDown={(event) => {
                    if (event.key === 'Escape') setSearchOpen(false)
                  }}
                  placeholder="Search"
                  className="h-9 w-full rounded-lg border border-border bg-card pl-8 pr-12 text-sm text-foreground outline-none placeholder:text-muted-foreground focus:border-ring"
                />
                <kbd className="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2 rounded border border-border px-1.5 py-0.5 text-[10px] text-muted-foreground">
                  ⌘K
                </kbd>
                {searchOpen && term && (
                  <div
                    className="absolute top-full right-0 left-0 z-50 mt-1 overflow-hidden rounded-lg border border-border bg-popover shadow-xl"
                    onMouseDown={(event) => event.preventDefault()}
                  >
                    {searchResults.length ? (
                      searchResults.map((item) => (
                        <Link
                          key={item.to}
                          to={item.to}
                          onClick={() => {
                            setSearch('')
                            setSearchOpen(false)
                          }}
                          className="flex items-center justify-between gap-3 px-3 py-2 text-sm text-foreground hover:bg-accent"
                        >
                          <span className="truncate">{item.label}</span>
                          <span className="shrink-0 text-[11px] text-muted-foreground">{item.group}</span>
                        </Link>
                      ))
                    ) : (
                      <p className="px-3 py-2 text-sm text-muted-foreground">No matches found.</p>
                    )}
                  </div>
                )}
              </div>

              <div className="hidden items-center rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs text-muted-foreground xl:flex">
                {periodLabel}
              </div>

              <ProfileMenu />
            </div>
          </header>

          <div className="flex shrink-0 items-center overflow-x-auto border-b border-border bg-card/30 px-2">
            {QUICK_TABS.map((tab) => {
              const active = isNavItemActive(pathname, tab.to)
              return (
                <Link
                  key={tab.to}
                  to={tab.to}
                  className={`flex shrink-0 items-center border-r border-b-2 px-4 py-2.5 text-sm transition-colors ${
                    active
                      ? 'border-b-primary bg-background font-medium text-foreground'
                      : 'border-b-transparent text-muted-foreground hover:bg-accent hover:text-foreground'
                  }`}
                >
                  {tab.label}
                </Link>
              )
            })}
          </div>

          <div className="shrink-0 px-4 py-2">
            <div className="flex items-center rounded-md border border-border bg-card/50 px-3 py-2">
              <Breadcrumb>
                <BreadcrumbList>
                  <BreadcrumbItem>
                    <BreadcrumbLink render={<Link to="/" aria-label="Home" />}>
                      <HomeIcon className="size-4" />
                    </BreadcrumbLink>
                  </BreadcrumbItem>
                  <BreadcrumbSeparator />
                  {!isDashboard && (
                    <>
                      <BreadcrumbItem>
                        <BreadcrumbLink render={<Link to={groupTo} />}>{groupTitle}</BreadcrumbLink>
                      </BreadcrumbItem>
                      <BreadcrumbSeparator />
                    </>
                  )}
                  <BreadcrumbItem>
                    <BreadcrumbPage>{pageTitle}</BreadcrumbPage>
                  </BreadcrumbItem>
                </BreadcrumbList>
              </Breadcrumb>
            </div>
          </div>

          <div className="flex-1 overflow-y-auto px-4 pb-6">
            <Outlet />
          </div>

          <footer className="flex h-9 shrink-0 items-center justify-between gap-3 border-t border-border bg-card px-4 text-[11px] text-muted-foreground">
            <div className="flex min-w-0 items-center gap-2">
              <span className="size-1.5 shrink-0 rounded-full bg-emerald-500" />
              <span className="truncate font-medium text-foreground">
                {company?.name ?? organization?.name ?? 'AIPT ERP'}
              </span>
              <span className="rounded bg-emerald-500/10 px-1.5 py-0.5 text-[10px] font-medium text-emerald-400">
                LIVE
              </span>
              <span className="hidden sm:inline">
                {selectedFiscalYear?.name ?? `Fiscal Year ${fiscalYear}`}
              </span>
            </div>
            <div className="hidden items-center gap-2 md:flex">
              <span>{isDashboard ? 'Dashboard' : groupTitle}</span>
              <span className="text-border">/</span>
              <span>{pathname === '/' ? 'dashboard' : pathname.replace(/^\//, '')}</span>
            </div>
            <div className="flex items-center gap-3">
              <LiveClock />
              <span className="hidden lg:inline">{user?.email}</span>
              <Link to="/" className="hidden rounded border border-border px-1.5 py-0.5 xl:inline">
                Ctrl+M Home
              </Link>
            </div>
          </footer>
        </SidebarInset>
      </SidebarProvider>
    </TooltipProvider>
  )
}

function RootInner() {
  const { isAuthenticated, isAuthLoading, userFiscalYear, company, refreshMe } = useAuth()
  if (!isAuthenticated) return <GuestLayout />

  return (
    <>
      <AuthenticatedLayout />
      {!isAuthLoading && userFiscalYear === null && (
        <FiscalYearPrompt companyName={company?.name} onSelected={() => refreshMe()} />
      )}
    </>
  )
}

export const Route = createRootRoute({
  component: () => (
    <AuthProvider>
      <RootInner />
    </AuthProvider>
  ),
})
