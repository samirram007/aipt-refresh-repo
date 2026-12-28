import { createFileRoute, Link, Outlet } from '@tanstack/react-router'
import { useAuth } from '../lib/authProvider'

export const Route = createFileRoute('/erp')({
  component: ErpLayout,
})

const navLink = { padding: '0.4rem 0.8rem', borderRadius: '6px', border: '1px solid var(--border)', background: 'var(--card)', color: 'var(--foreground)', textDecoration: 'none', fontSize: '0.875rem' }

function ErpLayout() {
  const { company } = useAuth()

  return (
    <div>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', gap: '1rem', flexWrap: 'wrap' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.5rem', color: 'var(--foreground)' }}>ERP</h1>
          <p style={{ color: 'var(--muted-foreground)' }}>Stock items, parties and vouchers for the active company.</p>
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

      <nav style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap', margin: '1rem 0' }}>
        <Link to="/erp" style={navLink}>Overview</Link>
        <Link to="/erp/items" style={navLink}>Items</Link>
        <Link to="/erp/parties" style={navLink}>Parties</Link>
        <Link to="/erp/vouchers" style={navLink}>Vouchers</Link>
        <Link to="/erp/base" style={navLink}>Base Modules</Link>
      </nav>

      <Outlet />
    </div>
  )
}
