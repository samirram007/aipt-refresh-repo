import { createFileRoute, Outlet } from '@tanstack/react-router'

export const Route = createFileRoute('/crm')({
  component: () => (
    <div style={{ padding: '2rem' }}>
      <h1>CRM Dashboard</h1>
      <p>Manage contacts, leads, and deals</p>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1rem', marginTop: '1rem' }}>
        <div style={{ padding: '1rem', background: '#e8eaf6', borderRadius: '8px' }}>
          <h2>Contacts</h2>
          <ul style={{ margin: '0', padding: '0 0 0 1.25rem' }}>
            {/* Contacts will be listed here */}
          </ul>
        </div>
        <div style={{ padding: '1rem', background: '#e8f5e9', borderRadius: '8px' }}>
          <h2>Leads</h2>
          <ul style={{ margin: '0', padding: '0 0 0 1.25rem' }}>
            {/* Leads will be listed here */}
          </ul>
        </div>
        <div style={{ padding: '1rem', background: '#fff3e0', borderRadius: '8px' }}>
          <h2>Deals</h2>
          <ul style={{ margin: '0', padding: '0 0 0 1.25rem' }}>
            {/* Deals will be listed here */}
          </ul>
        </div>
      </div>
      <Outlet />
    </div>
  ),
})


