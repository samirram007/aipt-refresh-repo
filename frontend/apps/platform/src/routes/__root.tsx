import { createRootRoute, Link, Outlet } from '@tanstack/react-router'

export const Route = createRootRoute({
  component: () => (
    <div style={{ minHeight: '100vh', fontFamily: 'system-ui, sans-serif', display: 'flex', flexDirection: 'column' }}>
      <nav style={{ background: '#1a237e', color: 'white', padding: '0.75rem 1.5rem', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
        <div style={{ display: 'flex', gap: '1rem', alignItems: 'center' }}>
          <Link to="/" style={{ color: 'white', textDecoration: 'none', fontWeight: 'bold' }}>AIPT ERP</Link>
          <Link to="/features" style={{ color: '#a5b4fc', textDecoration: 'none' }}>Features</Link>
          <Link to="/pricing" style={{ color: '#a5b4fc', textDecoration: 'none' }}>Pricing</Link>
        </div>
        <div style={{ display: 'flex', gap: '0.5rem', alignItems: 'center' }}>
          <Link to="/login" style={{ color: 'white', textDecoration: 'none', fontSize: '0.875rem' }}>Login</Link>
          <Link to="/register" style={{ background: '#a5b4fc', color: '#1a237e', textDecoration: 'none', fontSize: '0.875rem', padding: '0.25rem 0.75rem', borderRadius: '4px', fontWeight: 'bold' }}>Start Free Trial</Link>
          <Link to="/dashboard" style={{ background: 'transparent', color: 'white', textDecoration: 'none', fontSize: '0.875rem', padding: '0.25rem 0.75rem', borderRadius: '4px', border: '1px solid #a5b4fc' }}>Dashboard</Link>
        </div>
      </nav>
      <main style={{ flex: 1 }}>
        <Outlet />
      </main>
      <footer style={{ background: '#f5f5f5', padding: '1rem 1.5rem', textAlign: 'center', color: '#666', fontSize: '0.875rem' }}>
        © 2026 AIPT ERP. Multi-tenant accounting and ERP for modern businesses.
      </footer>
    </div>
  ),
})
