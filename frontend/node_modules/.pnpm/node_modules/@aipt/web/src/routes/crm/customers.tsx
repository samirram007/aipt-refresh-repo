import { createFileRoute, Link } from '@tanstack/react-router'
import { useQuery } from '@tanstack/react-query'
import { API } from '@aipt/shared'
import type { Contact } from '@aipt/shared'
import { DataTable } from '../../components/DataTable'

export const Route = createFileRoute('/crm/customers')({
  component: CustomersPage,
})

function CustomersPage() {
  const { data, isLoading, error } = useQuery({
    queryKey: ['contacts'],
    queryFn: () => API.crm.contacts.list(),
    enabled: !!localStorage.getItem('token'),
  })

  const customers: Contact[] = ((data as any)?.data ?? data ?? []).filter((c: any) => c.type === 'customer')

  return (
    <div style={{ padding: '1.5rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '1.25rem' }}>Customers</h1>
          <p style={{ margin: '0.25rem 0 0', color: '#6b7280', fontSize: '0.875rem' }}>Customer contacts (CRM master synchronized with ERP)</p>
        </div>
        <Link to="/crm/contacts" style={{ padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', textDecoration: 'none' }}>All Contacts</Link>
      </div>

      <DataTable
        columns={[
          { key: 'first_name', label: 'First Name', sortable: true },
          { key: 'last_name', label: 'Last Name', sortable: true },
          { key: 'email', label: 'Email', sortable: true },
          { key: 'phone', label: 'Phone', sortable: true },
          { key: 'company', label: 'Company', sortable: true },
        ] as any}
        data={customers}
        loading={isLoading}
        error={error ? (error as Error).message : null}
        emptyTitle="No customers"
        emptyDescription="Convert a lead or add a contact marked as Customer."
      />
    </div>
  )
}



