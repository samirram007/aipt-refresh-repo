import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { BaseModuleCrudPage } from '../../features/erp/BaseModuleCrudPage'

export const Route = createFileRoute('/erp/parties')({
  component: PartiesPage,
})

const PARTY_TABS = [
  { key: 'customers', label: 'Customers' },
  { key: 'suppliers', label: 'Suppliers' },
  { key: 'distributors', label: 'Distributors' },
  { key: 'transporters', label: 'Transporters' },
] as const

type PartyTab = (typeof PARTY_TABS)[number]['key']

function PartiesPage() {
  const [tab, setTab] = useState<PartyTab>('customers')

  return (
    <div>
      <h2 style={{ fontSize: '1.125rem' }}>Parties</h2>
      <div style={{ display: 'flex', gap: '0.5rem', margin: '0.5rem 0 1rem', flexWrap: 'wrap' }}>
        {PARTY_TABS.map((item) => (
          <button
            key={item.key}
            type="button"
            onClick={() => setTab(item.key)}
            style={{
              padding: '0.4rem 0.8rem',
              border: '1px solid #1a237e',
              borderRadius: '4px',
              cursor: 'pointer',
              fontSize: '0.875rem',
              background: tab === item.key ? '#1a237e' : '#fff',
              color: tab === item.key ? '#fff' : '#1a237e',
            }}
          >
            {item.label}
          </button>
        ))}
      </div>
      <BaseModuleCrudPage moduleKey={tab} />
    </div>
  )
}
