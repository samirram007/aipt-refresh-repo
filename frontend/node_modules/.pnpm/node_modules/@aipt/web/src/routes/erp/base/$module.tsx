import { createFileRoute } from '@tanstack/react-router'
import { BaseModuleCrudPage } from '../../../features/erp/BaseModuleCrudPage'

export const Route = createFileRoute('/erp/base/$module')({
  component: BaseModuleRoute,
})

function BaseModuleRoute() {
  const { module } = Route.useParams()
  return <BaseModuleCrudPage moduleKey={module} />
}
