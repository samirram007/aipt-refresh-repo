import { useEffect, useRef, useState } from 'react'
import { useMutation, useQuery } from '@tanstack/react-query'
import { createRootRoute, Link, Outlet, useNavigate, useRouterState } from '@tanstack/react-router'
import { API } from '@aipt/shared'
import { erpApi } from '../features/erp/client'
import {
  FileTextIcon,
  HomeIcon,
  PackageIcon,
  ReceiptTextIcon,
  SearchIcon,
  XIcon,
  SunIcon,
  MoonIcon,
  type LucideIcon,
} from '@aipt/shared/ui/icons'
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
  const { user, tenant, company, userFiscalYear, refreshMe } = useAuth()
  const pathname = useRouterState({ select: (state) => state.location.pathname })
  const navigate = useNavigate()
  const searchRef = useRef<HTMLInputElement>(null)
  const [search, setSearch] = useState('')
  const [searchOpen, setSearchOpen] = useState(false)
  const [openTabs, setOpenTabs] = useState<string[]>(['/erp'])
  const [fiscalSwitchOpen, setFiscalSwitchOpen] = useState(false)
  const [theme, setTheme] = useState<'dark' | 'light'>(() => (localStorage.getItem('theme') as 'dark' | 'light') ?? 'dark')

  useEffect(() => {
    localStorage.setItem('theme', theme)
  }, [theme])

  useEffect(() => {
    setOpenTabs((current) => (current.includes(pathname) ? current : [...current, pathname].slice(-10)))
  }, [pathname])

  const closeTab = (tab: string) => {
    setOpenTabs((current) => {
      const next = current.filter((item) => item !== tab)
      if (pathname === tab) {
        const index = current.indexOf(tab)
        const target = next[Math.max(0, index - 1)] ?? next[0] ?? '/erp'
        navigate({ to: target })
      }
      return next.length ? next : ['/erp']
    })
  }

  const tabLabel = (path: string) => {
    if (path === '/erp') return 'ERP Overview'
    return SEARCH_ITEMS.find((item) => item.to === path)?.label ?? path.split('/').filter(Boolean).join(' / ') ?? 'Page'
  }

  const current = findCurrentNavItem(pathname)
  const isDashboard = pathname === '/'
  const groupTitle = current?.group.title ?? 'General'
  const groupTo = current?.group.to ?? '/'
  const pageTitle = isDashboard ? 'Dashboard' : current?.item.label ?? 'Admin Console'
  const fiscalYear = tenant?.fiscalYear ?? new Date().getFullYear()
  const selectedFiscalYear = userFiscalYear?.fiscalYear
  const periodLabel = selectedFiscalYear?.startDate && selectedFiscalYear?.endDate
    ? `${selectedFiscalYear.startDate} - ${selectedFiscalYear.endDate}`
    : `01-Jan-${fiscalYear} - 31-Dec-${fiscalYear}`

  const fiscalYearsQuery = useQuery({
    queryKey: ['fiscal-years-switch'],
    queryFn: () => erpApi.fiscalYears.list(),
    enabled: !!company,
  })
  const fiscalYears = fiscalYearsQuery.data ?? []
  const switchFiscalMutation = useMutation({
    mutationFn: (id: string) => API.userFiscalYears.create({ fiscal_year_id: id }),
    onSuccess: () => refreshMe(),
  })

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
      <SidebarProvider className={`admin-shell ${theme === 'light' ? 'light' : ''} h-svh overflow-hidden`}>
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

              <button
                type="button"
                className="hidden items-center rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs text-muted-foreground xl:flex hover:bg-accent"
                onClick={() => setFiscalSwitchOpen(true)}
              >
                {periodLabel}
              </button>

              <button
                type="button"
                className="hidden items-center rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs text-muted-foreground xl:flex"
                onClick={() => setTheme((current) => (current === 'dark' ? 'light' : 'dark'))}
              >
                {theme === 'dark' ? <SunIcon className="size-4" /> : <MoonIcon className="size-4" />}
              </button>

              <ProfileMenu />
            </div>
          </header>

          <div className="flex shrink-0 items-center overflow-x-auto border-b border-border bg-card/30 px-2">
            {openTabs.map((tab) => {
              const active = isNavItemActive(pathname, tab)
              const isStatic = tab === '/erp'
              return (
                <div
                  key={tab}
                  className={`group flex shrink-0 items-center border-r border-b-2 ${
                    active
                      ? 'border-b-primary bg-background font-medium text-foreground'
                      : 'border-b-transparent text-muted-foreground hover:bg-accent hover:text-foreground'
                  }`}
                >
                  <Link to={tab} className="px-4 py-2.5 text-sm">
                    {tabLabel(tab)}
                  </Link>
                  {!isStatic && (
                    <button
                      type="button"
                      aria-label={`Close ${tabLabel(tab)}`}
                      onClick={() => closeTab(tab)}
                      className="mr-2 rounded p-0.5 text-muted-foreground opacity-0 transition-opacity hover:bg-accent hover:text-foreground group-hover:opacity-100"
                    >
                      <XIcon className="size-3.5" />
                    </button>
                  )}
                </div>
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
                {company?.name ?? tenant?.name ?? 'AIPT ERP'}
              </span>
              <span className="rounded bg-emerald-500/10 px-1.5 py-0.5 text-[10px] font-medium text-emerald-400">
                LIVE
              </span>
              <button
                type="button"
                className="hidden sm:inline hover:underline"
                onClick={() => setFiscalSwitchOpen(true)}
              >
                {selectedFiscalYear?.name ?? `Fiscal Year ${fiscalYear}`}
              </button>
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

      {fiscalSwitchOpen && (
        <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
          <div className="w-full max-w-lg rounded-xl border border-border bg-card p-6 text-card-foreground shadow-2xl">
            <div className="flex items-start justify-between gap-3">
              <div>
                <p className="text-xs font-semibold uppercase tracking-wider text-primary">Fiscal year</p>
                <h2 className="mt-2 text-xl font-semibold text-foreground">Switch fiscal year</h2>
                <p className="mt-2 text-sm text-muted-foreground">
                  Select the fiscal year you want to work in. The current selection is highlighted.
                </p>
              </div>
              <button type="button" className="rounded p-1 text-muted-foreground hover:bg-accent" onClick={() => setFiscalSwitchOpen(false)}>
                ✕
              </button>
            </div>

            <div className="mt-5 rounded-lg border border-border bg-background/60 p-3 text-sm">
              <div className="font-medium text-foreground">Current: {selectedFiscalYear?.name ?? periodLabel}</div>
              <div className="mt-1 text-muted-foreground">
                Status: {selectedFiscalYear?.status ?? '—'} · {selectedFiscalYear?.startDate ?? '—'} to {selectedFiscalYear?.endDate ?? '—'}
              </div>
            </div>

            <div className="mt-5 space-y-2">
              {fiscalYearsQuery.isLoading && <p className="text-sm text-muted-foreground">Loading fiscal years…</p>}
              {fiscalYearsQuery.error && (
                <div className="rounded-lg border border-destructive/40 bg-destructive/10 p-3 text-sm text-destructive">
                  Could not load fiscal years.
                  <button type="button" className="ml-2 font-medium underline" onClick={() => fiscalYearsQuery.refetch()}>Retry</button>
                </div>
              )}
              {!fiscalYearsQuery.isLoading && !fiscalYearsQuery.error && fiscalYears.length === 0 && (
                <p className="text-sm text-muted-foreground">No fiscal years are available.</p>
              )}
              {fiscalYears.map((fy: any) => {
                const isActive = String(fy.id) === String(userFiscalYear?.fiscalYearId)
                return (
                  <button
                    key={String(fy.id)}
                    type="button"
                    disabled={switchFiscalMutation.isPending}
                    onClick={() => {
                      if (!isActive) switchFiscalMutation.mutate(String(fy.id), { onSuccess: () => setFiscalSwitchOpen(false) })
                    }}
                    className={`flex w-full items-center justify-between rounded-lg border px-3 py-2 text-sm transition-colors ${
                      isActive
                        ? 'border-primary bg-primary/10 text-foreground'
                        : 'border-border bg-card text-muted-foreground hover:bg-accent hover:text-foreground'
                    }`}
                  >
                    <span className="font-medium">{String(fy.name ?? fy.id)}</span>
                    <span className="text-xs">{String(fy.status ?? '')} · {String(fy.start_date ?? fy.startDate ?? '—')} to {String(fy.end_date ?? fy.endDate ?? '—')}</span>
                  </button>
                )
              })}
            </div>

            {switchFiscalMutation.isError && (
              <p className="mt-3 text-sm text-destructive">Could not switch fiscal year.</p>
            )}
          </div>
        </div>
      )}
    </TooltipProvider>
  )
}

function RootInner() {
  const { isAuthenticated, isAuthLoading, userFiscalYear, company, refreshMe } = useAuth()
  if (!isAuthenticated) return <GuestLayout />

  return (
    <>
      <AuthenticatedLayout />
      {!isAuthLoading && company !== null && !userFiscalYear && (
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
