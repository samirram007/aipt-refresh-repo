import { createFileRoute } from '@tanstack/react-router'
import { BaseModuleCrudPage } from '../../features/erp/BaseModuleCrudPage'

export const Route = createFileRoute('/erp/items')({
  component: ItemsPage,
})

function ItemsPage() {
  return <BaseModuleCrudPage moduleKey="stock_items" />
}
