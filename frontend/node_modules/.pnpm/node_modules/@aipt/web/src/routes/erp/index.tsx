import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { erpApi } from '../../features/erp/client'

export const Route = createFileRoute('/erp/')({
  component: ErpOverview,
})

function ErpOverview() {
  const enabled = !!localStorage.getItem('token')

  const items = useQuery({ queryKey: ['erp', 'items'], queryFn: () => erpApi.stockItems.list(), enabled })
  const customers = useQuery({ queryKey: ['erp', 'customers'], queryFn: () => erpApi.parties.customers(), enabled })
  const suppliers = useQuery({ queryKey: ['erp', 'suppliers'], queryFn: () => erpApi.parties.suppliers(), enabled })
  const vouchers = useQuery({ queryKey: ['erp', 'vouchers'], queryFn: () => erpApi.vouchers.list(), enabled })

  const cards = [
    { label: 'Stock items', value: items.data?.length, to: '/erp/items' },
    { label: 'Customers', value: customers.data?.length, to: '/erp/parties' },
    { label: 'Suppliers', value: suppliers.data?.length, to: '/erp/parties' },
    { label: 'Vouchers', value: vouchers.data?.length, to: '/erp/vouchers' },
  ]

  const error = items.error ?? customers.error ?? suppliers.error ?? vouchers.error

  return (
    <div>
      {error && <p style={{ color: '#b91c1c' }}>{error instanceof Error ? error.message : 'Could not load ERP data.'}</p>}

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(160px, 1fr))', gap: '0.75rem' }}>
        {cards.map((card) => (
          <Link key={card.label} to={card.to} style={{ padding: '1rem', background: '#fff', border: '1px solid #e5e7eb', borderRadius: '8px', textDecoration: 'none', color: '#111827' }}>
            <div style={{ fontSize: '1.5rem', fontWeight: 700 }}>{items.isLoading ? '…' : (card.value ?? 0)}</div>
            <div style={{ color: '#6b7280', fontSize: '0.875rem' }}>{card.label}</div>
          </Link>
        ))}
      </div>
    </div>
  )
}
