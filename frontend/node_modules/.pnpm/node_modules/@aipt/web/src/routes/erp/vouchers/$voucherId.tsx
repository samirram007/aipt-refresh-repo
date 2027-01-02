import { createFileRoute } from '@tanstack/react-router'
import { VoucherEntryPage } from '../../../features/erp/VoucherEntryPage'

export const Route = createFileRoute('/erp/vouchers/$voucherId')({
  component: EditVoucherRoute,
})

function EditVoucherRoute() {
  const { voucherId } = Route.useParams()
  return <VoucherEntryPage voucherId={voucherId} />
}
