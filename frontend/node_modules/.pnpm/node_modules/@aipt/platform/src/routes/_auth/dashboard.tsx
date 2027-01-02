import { createFileRoute, type ErrorComponentProps } from '@tanstack/react-router'
import { DashboardPage } from '@/features/dashboard/pages/dashboard-page'
import DataLoadError from '@/features/errors/data-load-error'
import {
  tenantCompaniesQueryOptions,
  tenantModulesQueryOptions,
} from '@/features/companies/company-queries'

function DashboardError({ error }: ErrorComponentProps) {
  return (
    <DataLoadError
      error={error}
      title="Couldn't load the dashboard"
    />
  )
}

export const Route = createFileRoute('/_auth/dashboard')({
  loader: ({ context }) => {
    if (typeof localStorage === 'undefined' || !localStorage.getItem('token')) {
      return Promise.resolve()
    }
    return Promise.all([
      context.queryClient.query(tenantCompaniesQueryOptions()),
      context.queryClient.query(tenantModulesQueryOptions()),
    ])
  },
  component: DashboardPage,
  errorComponent: DashboardError,
})
