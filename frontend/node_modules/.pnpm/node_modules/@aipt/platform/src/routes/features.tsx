import { createFileRoute } from '@tanstack/react-router'

export const Route = createFileRoute('/features')({
  component: () => (
    <div style={{ padding: '3rem 2rem', maxWidth: '900px', margin: '0 auto' }}>
      <h1>Features</h1>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: '1.5rem', marginTop: '2rem' }}>
        {[
          { t: 'Accounting', d: 'Chart of accounts, double-entry journals, invoices, and financial statements.' },
          { t: 'CRM', d: 'Manage contacts, leads, deals, and your sales pipeline.' },
          { t: 'Multi-Tenant', d: 'Each organization gets a dedicated database schema for isolation.' },
          { t: 'JWT Auth', d: 'Secure token-based authentication scoped per tenant.' },
          { t: 'Custom Domains', d: 'Claim your own subdomain (e.g. acme.yourdomain.com).' },
          { t: 'Scalable', d: 'Built on Laravel 13 with PostgreSQL for reliability.' },
        ].map((f) => (
          <div key={f.t} style={{ padding: '1.5rem', background: '#f5f5f5', borderRadius: '8px' }}>
            <h3 style={{ marginTop: 0 }}>{f.t}</h3>
            <p>{f.d}</p>
          </div>
        ))}
      </div>
    </div>
  ),
})