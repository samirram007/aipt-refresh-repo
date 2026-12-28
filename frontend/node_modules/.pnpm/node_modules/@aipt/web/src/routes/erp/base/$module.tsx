import { createFileRoute } from '@tanstack/react-router'
import { BaseModuleCrudPage } from '../../../features/erp/BaseModuleCrudPage'

export const Route = createFileRoute('/erp/base/$module')({
  component: BaseModuleRoute,
  validateSearch: (search: Record<string, unknown>) => ({
    form: typeof search.form === 'string' ? search.form : undefined,
    id: typeof search.id === 'string' ? search.id : undefined,
  }),
})

function BaseModuleRoute() {
  const { module } = Route.useParams()
  return <BaseModuleCrudPage moduleKey={module} />
}
