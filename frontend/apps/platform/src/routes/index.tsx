import { createFileRoute, Link } from '@tanstack/react-router'

export const Route = createFileRoute('/')({
  component: () => (
    <div>
      <section style={{ padding: '4rem 2rem', textAlign: 'center', background: 'linear-gradient(135deg, #1a237e 0%, #283593 100%)', color: 'white' }}>
        <h1 style={{ fontSize: '2.5rem', marginBottom: '1rem' }}>AIPT ERP</h1>
        <p style={{ fontSize: '1.125rem', maxWidth: '600px', margin: '0 auto 2rem' }}>
          A general purpose accounting ERP with CRM for multiple clients. Each business gets their own dedicated database schema.
        </p>
        <div style={{ display: 'flex', gap: '1rem', justifyContent: 'center' }}>
          <Link to="/register" style={{ background: '#a5b4fc', color: '#1a237e', padding: '0.75rem 1.5rem', borderRadius: '6px', textDecoration: 'none', fontWeight: 'bold' }}>Start Free Trial</Link>
          <Link to="/features" style={{ background: 'transparent', color: 'white', padding: '0.75rem 1.5rem', borderRadius: '6px', textDecoration: 'none', border: '1px solid #a5b4fc' }}>Learn More</Link>
        </div>
      </section>

      <section style={{ padding: '3rem 2rem' }}>
        <h2 style={{ textAlign: 'center', marginBottom: '2rem' }}>Built for Multi-Tenant Growth</h2>
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1.5rem', maxWidth: '1100px', margin: '0 auto' }}>
          {[
            { icon: '🏢', title: 'Per-Tenant Schemas', desc: 'Every organization gets isolated database schemas with their own data.' },
            { icon: '📊', title: 'Accounting', desc: 'Chart of accounts, journals, invoices, and full financial reporting.' },
            { icon: '🤝', title: 'CRM', desc: 'Contacts, leads, deals, and pipeline management built in.' },
            { icon: '🔒', title: 'Secure & Isolated', desc: 'JWT auth scoped to each tenant. Strict data isolation between clients.' },
          ].map((f) => (
            <div key={f.title} style={{ padding: '1.5rem', background: '#f5f5f5', borderRadius: '8px' }}>
              <div style={{ fontSize: '2rem' }}>{f.icon}</div>
              <h3 style={{ marginTop: '0.5rem' }}>{f.title}</h3>
              <p style={{ color: '#555' }}>{f.desc}</p>
            </div>
          ))}
        </div>
      </section>

      <section style={{ padding: '3rem 2rem', background: '#e8eaf6' }}>
        <h2 style={{ textAlign: 'center' }}>Ready to Launch Your Company?</h2>
        <p style={{ textAlign: 'center', marginTop: '0.5rem' }}>Create your tenant and start using AIPT ERP today.</p>
        <div style={{ textAlign: 'center', marginTop: '2rem' }}>
          <Link to="/register" style={{ background: '#1a237e', color: 'white', padding: '0.75rem 2rem', borderRadius: '6px', textDecoration: 'none', fontWeight: 'bold' }}>Create Account</Link>
        </div>
      </section>
    </div>
  ),
})