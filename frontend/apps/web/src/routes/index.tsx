import { useEffect } from 'react'
import { createFileRoute, useNavigate } from '@tanstack/react-router'

export const Route = createFileRoute('/')({
  component: DashboardPage,
})

function DashboardPage() {
  const navigate = useNavigate()
  const host = typeof window !== 'undefined' ? window.location.hostname : ''
  const isLocalhost = host === 'localhost' || host === '127.0.0.1'

  useEffect(() => {
    if (!isLocalhost) {
      navigate({ to: '/erp' })
    }
  }, [isLocalhost, navigate])

  if (!isLocalhost) {
    return null
  }

  const tenants = [
    {
      slug: 'northwind',
      name: 'Northwind Traders',
      url: 'http://northwind.demo.localhost:5174/',
      companies: [
        { name: 'Northwind East', code: 'NE', url: 'http://northwind.demo.localhost:5174/' },
        { name: 'Northwind West', code: 'NW', url: 'http://northwind.demo.localhost:5174/' },
        { name: 'Northwind Services', code: 'NS', url: 'http://northwind.demo.localhost:5174/' },
      ],
    },
    {
      slug: 'blue-harbor',
      name: 'Blue Harbor Logistics',
      url: 'http://blue-harbor.demo.localhost:5174/',
      companies: [
        { name: 'Blue Harbor Freight', code: 'BHF', url: 'http://blue-harbor.demo.localhost:5174/' },
        { name: 'Blue Harbor Warehousing', code: 'BHW', url: 'http://blue-harbor.demo.localhost:5174/' },
      ],
    },
    {
      slug: 'sunrise',
      name: 'Sunrise Retail',
      url: 'http://sunrise.demo.localhost:5174/',
      companies: [
        { name: 'Sunrise Stores', code: 'SRS', url: 'http://sunrise.demo.localhost:5174/' },
        { name: 'Sunrise Online', code: 'SRO', url: 'http://sunrise.demo.localhost:5174/' },
        { name: 'Sunrise Wholesale', code: 'SRW', url: 'http://sunrise.demo.localhost:5174/' },
      ],
    },
  ]

  return (
    <div className="mx-auto max-w-2xl p-4">
      <h1 className="text-2xl font-semibold tracking-tight">Select a tenant</h1>
      <p className="mt-1 text-sm text-muted-foreground">Choose a tenant to open its ERP.</p>
      <div className="mt-6 flex flex-col gap-3">
        {tenants.map((tenant) => (
          <div
            key={tenant.slug}
            className="rounded-xl border border-border bg-card p-4 text-foreground"
          >
            <strong>{tenant.name}</strong>
            <div className="mt-2 flex flex-col gap-1">
              {tenant.companies.map((company) => (
                <a
                  key={company.name}
                  href={company.url}
                  className="text-sm text-primary hover:underline"
                >
                  {company.name} — {company.url}
                </a>
              ))}
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
