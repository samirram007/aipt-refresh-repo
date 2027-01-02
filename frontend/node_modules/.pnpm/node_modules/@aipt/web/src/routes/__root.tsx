import { useEffect, useRef, useState } from 'react'
import { useMutation, useQuery } from '@tanstack/react-query'
import { createRootRoute, Link, Outlet, useNavigate, useRouterState } from '@tanstack/react-router'
import { API, applyTheme, useTheme } from '@aipt/shared'
import { erpApi } from '../features/erp/client'
import {
  Building2Icon,
  CalendarRangeIcon,
  CalculatorIcon,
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
import { CalculatorModal } from '../components/CalculatorModal'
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
import { useAppBackground } from '../lib/background'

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
  const [calculatorOpen, setCalculatorOpen] = useState(false)
  const [theme, setTheme] = useTheme()
  const { style: backgroundStyle } = useAppBackground()

  useEffect(() => {
    applyTheme(theme)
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
        setCalculatorOpen((current) => !current)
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
        <SidebarInset className="h-svh overflow-hidden bg-background" style={backgroundStyle}>
          <header className="flex h-16 shrink-0 items-center gap-2 border-b border-border bg-card/75 px-3 backdrop-blur md:px-4">
            <SidebarTrigger className="-ml-1" />
            <div className="mx-1 hidden h-7 w-px bg-border md:block" />
            <Link
              to="/"
              title="Home page"
              className="hidden items-center gap-2 rounded-xl px-1.5 py-1 transition-colors hover:bg-accent sm:flex"
            >
              <div className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary text-xs font-bold text-primary-foreground shadow-sm">
                A
              </div>
              <div className="min-w-0 leading-tight">
                <div className="text-sm font-semibold text-foreground">AIPT ERP</div>
                <div className="max-w-36 truncate text-[10px] text-muted-foreground">
                  {company?.name ?? tenant?.name ?? 'Workspace'}
                </div>
              </div>
            </Link>

            <nav className="ml-1 hidden items-center gap-1 rounded-xl border border-border bg-background/50 p-1 lg:flex">
              {TOP_LINKS.map((link) => {
                const Icon = link.icon
                const active = isNavItemActive(pathname, link.to)
                return (
                  <Link
                    key={link.to}
                    to={link.to}
                    className={`flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-sm font-medium transition-colors ${
                      active
                        ? 'bg-primary text-primary-foreground shadow-sm'
                        : 'text-muted-foreground hover:bg-accent hover:text-foreground'
                    }`}
                  >
                    <Icon className="size-4" />
                    <span className="hidden xl:inline">{link.label}</span>
                  </Link>
                )
              })}
            </nav>

            <div className="ml-auto flex min-w-0 items-center justify-end gap-2 md:gap-2.5">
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
                  placeholder="Search modules…"
                  className="h-9 w-full rounded-lg border border-border bg-card pl-8 pr-12 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring/20"
                />
                <kbd className="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2 rounded border border-border bg-muted px-1.5 py-0.5 text-[10px] text-muted-foreground">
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
                title="Switch fiscal year"
                className="hidden items-center gap-1.5 rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:flex"
                onClick={() => setFiscalSwitchOpen(true)}
              >
                <CalendarRangeIcon className="size-3.5" />
                <span className="hidden xl:inline">{periodLabel}</span>
                <span className="xl:hidden">{selectedFiscalYear?.name ?? fiscalYear}</span>
              </button>

              <button
                type="button"
                title="Calculator (Ctrl+M)"
                aria-label="Open calculator"
                className="flex size-9 items-center justify-center rounded-lg border border-border bg-card text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                onClick={() => setCalculatorOpen(true)}
              >
                <CalculatorIcon className="size-4" />
              </button>

              <button
                type="button"
                title={theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'}
                aria-label="Toggle dark mode"
                className="flex size-9 items-center justify-center rounded-lg border border-border bg-card text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
              >
                {theme === 'dark' ? <SunIcon className="size-4" /> : <MoonIcon className="size-4" />}
              </button>

              <ProfileMenu />
            </div>
          </header>

          <div className="flex shrink-0 items-center gap-1 overflow-x-auto border-b border-border bg-card/35 px-3 py-1.5">
            {openTabs.map((tab) => {
              const active = isNavItemActive(pathname, tab)
              const isStatic = tab === '/erp'
              return (
                <div
                  key={tab}
                  className={`group flex shrink-0 items-center rounded-lg border transition-colors ${
                    active
                      ? 'border-border bg-background font-medium text-foreground shadow-sm'
                      : 'border-transparent text-muted-foreground hover:bg-accent hover:text-foreground'
                  }`}
                >
                  <Link to={tab} className="px-3 py-1.5 text-xs">
                    {tabLabel(tab)}
                  </Link>
                  {!isStatic && (
                    <button
                      type="button"
                      aria-label={`Close ${tabLabel(tab)}`}
                      onClick={() => closeTab(tab)}
                      className="mr-1.5 rounded p-0.5 text-muted-foreground opacity-0 transition-opacity hover:bg-accent hover:text-foreground group-hover:opacity-100"
                    >
                      <XIcon className="size-3" />
                    </button>
                  )}
                </div>
              )
            })}
          </div>

          <div className="flex shrink-0 items-center justify-between gap-3 border-b border-border/60 px-4 py-2">
            <div className="flex min-w-0 items-center rounded-lg border border-border bg-card/50 px-3 py-1.5">
              <Breadcrumb>
                <BreadcrumbList>
                  <BreadcrumbItem>
                    <BreadcrumbLink render={<Link to="/" aria-label="Home page" />}>
                      <HomeIcon className="size-3.5" />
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
            <div className="hidden items-center gap-2 text-[11px] text-muted-foreground md:flex">
              <Building2Icon className="size-3.5" />
              <span className="truncate font-medium text-foreground">{company?.name ?? tenant?.name ?? 'Workspace'}</span>
              {company?.code ? (
                <span className="rounded bg-accent px-1.5 py-0.5 text-[10px] font-medium text-accent-foreground">{company.code}</span>
              ) : null}
            </div>
          </div>

          <div className="flex-1 overflow-y-auto px-4 pb-6">
            <Outlet />
          </div>

          <footer className="flex h-11 shrink-0 items-center justify-between gap-3 border-t border-border bg-card px-4 text-[11px] text-muted-foreground">
            <div className="flex min-w-0 items-center gap-2">
              <span className="relative flex size-2 shrink-0">
                <span className="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-60" />
                <span className="relative inline-flex size-2 rounded-full bg-emerald-500" />
              </span>
              <span className="truncate font-semibold text-foreground">
                {company?.name ?? tenant?.name ?? 'AIPT ERP'}
              </span>
              <span className="hidden rounded bg-emerald-500/10 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-500 sm:inline">
                LIVE
              </span>
              <span className="hidden text-border sm:inline">|</span>
              <button
                type="button"
                title="Switch fiscal year"
                className="hidden items-center gap-1 hover:text-foreground sm:inline-flex"
                onClick={() => setFiscalSwitchOpen(true)}
              >
                <CalendarRangeIcon className="size-3" />
                {selectedFiscalYear?.name ?? `Fiscal Year ${fiscalYear}`}
              </button>
            </div>
            <div className="hidden items-center gap-1.5 md:flex">
              <span className="font-medium text-foreground">{isDashboard ? 'Dashboard' : groupTitle}</span>
              <span className="text-border">/</span>
              <span className="truncate">{isDashboard ? 'overview' : pageTitle}</span>
            </div>
            <div className="flex items-center gap-2.5">
              <LiveClock />
              <Link
                to="/"
                title="Go to home page"
                className="hidden items-center gap-1 rounded-md border border-border bg-background px-2 py-1 font-medium text-foreground transition-colors hover:bg-accent sm:inline-flex"
              >
                <HomeIcon className="size-3" />
                Home
              </Link>
              <button
                type="button"
                title="Open calculator"
                onClick={() => setCalculatorOpen(true)}
                className="hidden items-center gap-1 rounded-md border border-border bg-background px-2 py-1 font-medium text-foreground transition-colors hover:bg-accent sm:inline-flex"
              >
                <CalculatorIcon className="size-3" />
                Calculator
                <kbd className="ml-0.5 rounded border border-border bg-muted px-1 text-[10px]">Ctrl+M</kbd>
              </button>
              <span className="hidden truncate lg:inline">{user?.email}</span>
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
      <CalculatorModal open={calculatorOpen} onClose={() => setCalculatorOpen(false)} />
    </TooltipProvider>
  )
}

function RootInner() {
  const { isAuthenticated, isAuthLoading, userFiscalYear, company, refreshMe } = useAuth()
  if (!isAuthenticated) return <GuestLayout />

  if (!isAuthLoading && company !== null && !userFiscalYear) {
    return (
      <FiscalYearPrompt companyId={company?.id} companyName={company?.name} onSelected={() => refreshMe()} />
    )
  }

  return <AuthenticatedLayout />
}

export const Route = createRootRoute({
  component: () => (
    <AuthProvider>
      <RootInner />
    </AuthProvider>
  ),
})
