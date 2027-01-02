import { createFileRoute, Link, Outlet, useRouterState } from '@tanstack/react-router'
import { useAuth } from '../lib/authProvider'
import { ERP_NAV_GROUPS, isNavItemActive } from '../lib/navigation'

export const Route = createFileRoute('/erp')({
  component: ErpLayout,
})

function ErpLayout() {
  const { company } = useAuth()
  const pathname = useRouterState({ select: (state) => state.location.pathname })

  return (
    <div>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', gap: '1rem', flexWrap: 'wrap' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.5rem', color: 'var(--foreground)' }}>ERP</h1>
          <p style={{ color: 'var(--muted-foreground)', margin: '0.25rem 0 0' }}>Stock items, parties, vouchers and reports for the active company.</p>
        </div>
        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.25rem', fontSize: '0.8rem', fontWeight: 600, color: 'var(--foreground)' }}>
          Company
          <span style={{ padding: '0.45rem 0.6rem', border: '1px solid var(--border)', borderRadius: '6px', fontSize: '0.875rem', background: 'var(--card)', color: 'var(--foreground)', minWidth: '220px' }}>
            {company?.name ?? 'No company assigned'}
            {company?.code ? ` (${company.code})` : ''}
          </span>
          <span style={{ color: 'var(--muted-foreground)', fontWeight: 400 }}>
            This company is fixed by your subdomain.
          </span>
        </div>
      </div>

      <nav aria-label="ERP sections" style={{ display: 'flex', flexWrap: 'wrap', gap: '0.75rem', margin: '1rem 0' }}>
        {ERP_NAV_GROUPS.map((group) => (
          <div
            key={group.title}
            style={{
              display: 'flex',
              alignItems: 'center',
              gap: '0.35rem',
              flexWrap: 'wrap',
              padding: '0.35rem 0.5rem',
              border: '1px solid var(--border)',
              borderRadius: '10px',
              background: 'var(--card)',
            }}
          >
            <span style={{ fontSize: '0.7rem', fontWeight: 700, textTransform: 'uppercase', letterSpacing: '0.04em', color: 'var(--muted-foreground)', padding: '0 0.25rem' }}>
              {group.title}
            </span>
            {group.items.map((item) => {
              const active = isNavItemActive(pathname, item.to)
              return (
                <Link
                  key={item.to}
                  to={item.to}
                  style={{
                    padding: '0.35rem 0.65rem',
                    borderRadius: '7px',
                    textDecoration: 'none',
                    fontSize: '0.825rem',
                    fontWeight: active ? 600 : 500,
                    background: active ? 'var(--primary)' : 'var(--muted)',
                    color: active ? 'var(--primary-foreground)' : 'var(--foreground)',
                  }}
                >
                  {item.label}
                </Link>
              )
            })}
          </div>
        ))}
      </nav>

      <Outlet />
    </div>
  )
}
