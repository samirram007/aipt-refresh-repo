import { createFileRoute, Link, Outlet } from '@tanstack/react-router'

export const Route = createFileRoute('/erp')({
  component: ErpLayout,
})

const navLink = { padding: '0.4rem 0.8rem', borderRadius: '4px', border: '1px solid #c7d2fe', background: '#eef2ff', color: '#1a237e', textDecoration: 'none', fontSize: '0.875rem' }

function ErpLayout() {
  return (
    <div style={{ padding: '2rem' }}>
      <h1 style={{ margin: 0, fontSize: '1.5rem' }}>ERP</h1>
      <p style={{ color: '#6b7280' }}>Stock items, parties and vouchers for the active company.</p>

      <nav style={{ display: 'flex', gap: '0.5rem', flexWrap: 'wrap', margin: '1rem 0' }}>
        <Link to="/erp" style={navLink}>Overview</Link>
        <Link to="/erp/items" style={navLink}>Items</Link>
        <Link to="/erp/parties" style={navLink}>Parties</Link>
        <Link to="/erp/vouchers" style={navLink}>Vouchers</Link>
      </nav>

      <Outlet />
    </div>
  )
}
