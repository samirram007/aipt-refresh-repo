import { createFileRoute } from '@tanstack/react-router'
import { VoucherEntryPage } from '../../../features/erp/VoucherEntryPage'

export const Route = createFileRoute('/erp/vouchers/new')({
  validateSearch: (search: Record<string, unknown>) => ({
    type: typeof search.type === 'string' && search.type !== '' ? search.type : undefined,
  }),
  component: NewVoucherRoute,
})

function NewVoucherRoute() {
  const { type } = Route.useSearch()
  return <VoucherEntryPage initialVoucherTypeId={type} />
}
