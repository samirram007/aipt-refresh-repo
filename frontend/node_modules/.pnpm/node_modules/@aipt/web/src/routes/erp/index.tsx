import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { BASE_MODULES } from '@aipt/erp'
import { erpApi } from '../../features/erp/client'
import { baseModuleListQueryOptions } from '../../features/erp/queries'

export const Route = createFileRoute('/erp/')({
  component: ErpOverview,
})

function ErpOverview() {
  const enabled = !!localStorage.getItem('token')

  const items = useQuery(baseModuleListQueryOptions('stock_items'))
  const customers = useQuery(baseModuleListQueryOptions('customers'))
  const suppliers = useQuery(baseModuleListQueryOptions('suppliers'))
  const vouchers = useQuery({ queryKey: ['erp', 'vouchers'], queryFn: () => erpApi.vouchers.list(), enabled })

  const cards = [
    { label: 'Stock items', value: items.data?.length, to: '/erp/items' },
    { label: 'Customers', value: customers.data?.length, to: '/erp/parties' },
    { label: 'Suppliers', value: suppliers.data?.length, to: '/erp/parties' },
    { label: 'Vouchers', value: vouchers.data?.length, to: '/erp/vouchers' },
  ]

  const baseModulesCard = (
    <Link
      to="/erp/base"
      style={{ padding: '1rem', background: 'var(--card)', border: '1px solid var(--border)', borderRadius: '8px', textDecoration: 'none', color: 'var(--foreground)' }}
    >
      <div style={{ fontSize: '1.5rem', fontWeight: 700 }}>{BASE_MODULES.length}</div>
      <div style={{ color: 'var(--muted-foreground)', fontSize: '0.875rem' }}>Base modules</div>
    </Link>
  )

  const error = items.error ?? customers.error ?? suppliers.error ?? vouchers.error

  return (
    <div>
      {error && <p style={{ color: 'var(--destructive)' }}>{error instanceof Error ? error.message : 'Could not load ERP data.'}</p>}

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(160px, 1fr))', gap: '0.75rem' }}>
        {cards.map((card) => (
          <Link key={card.label} to={card.to} style={{ padding: '1rem', background: 'var(--card)', border: '1px solid var(--border)', borderRadius: '8px', textDecoration: 'none', color: 'var(--foreground)' }}>
            <div style={{ fontSize: '1.5rem', fontWeight: 700 }}>{items.isLoading ? '…' : (card.value ?? 0)}</div>
            <div style={{ color: 'var(--muted-foreground)', fontSize: '0.875rem' }}>{card.label}</div>
          </Link>
        ))}
        {baseModulesCard}
      </div>
    </div>
  )
}
