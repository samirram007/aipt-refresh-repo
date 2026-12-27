import { createFileRoute, Link } from '@tanstack/react-router'

export const Route = createFileRoute('/pricing')({
  component: () => (
    <div style={{ padding: '3rem 2rem', maxWidth: '900px', margin: '0 auto' }}>
      <h1>Pricing</h1>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '1.5rem', marginTop: '2rem' }}>
        {[
          { name: 'Starter', price: '$0', per: '/month', features: ['1 organization', 'Basic accounting', 'Up to 10 contacts', 'Community support'] },
          { name: 'Professional', price: '$29', per: '/month', features: ['Unlimited organizations (pending)', 'Full accounting + CRM', 'Unlimited contacts/leads', 'Email support'] },
          { name: 'Enterprise', price: 'Custom', per: '', features: ['Dedicated instance', 'Custom schemas', 'SLA', 'Priority support'] },
        ].map((p) => (
          <div key={p.name} style={{ padding: '1.5rem', background: p.name === 'Professional' ? '#e8eaf6' : '#f5f5f5', borderRadius: '8px', border: p.name === 'Professional' ? '2px solid #1a237e' : 'none' }}>
            <h3 style={{ marginTop: 0 }}>{p.name}</h3>
            <p><strong>{p.price}</strong> {p.per}</p>
            <ul>{p.features.map((f) => <li key={f}>{f}</li>)}</ul>
            <Link to="/register" style={{ display: 'inline-block', marginTop: '1rem', padding: '0.5rem 1rem', background: '#1a237e', color: 'white', textDecoration: 'none', borderRadius: '4px' }}>Choose</Link>
          </div>
        ))}
      </div>
    </div>
  ),
})