import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery } from '@tanstack/react-query'
import { getApiErrorMessage } from '@aipt/shared/lib/api-error'
import { operationsApi } from '../../features/operations/api'
import { expiryDashboardQueryOptions } from '../../features/operations/queries'

export const Route = createFileRoute('/erp/batches')({
  component: DistributionPage,
})

function DistributionPage() {
  const dashboardQuery = useQuery(expiryDashboardQueryOptions())
  const [partyLedgerId, setPartyLedgerId] = useState('')
  const [stockItemId, setStockItemId] = useState('')
  const [billedQty, setBilledQty] = useState('10')
  const [voucherDate, setVoucherDate] = useState(new Date().toISOString().slice(0, 10))
  const [error, setError] = useState('')

  const pricingMutation = useMutation({
    mutationFn: () =>
      operationsApi.distribution.calculateLine({
        partyLedgerId,
        stockItemId,
        billedQty: Number(billedQty || 0),
        voucherDate,
      }),
    onError: (err) => setError(getApiErrorMessage(err, 'Could not calculate price')),
  })

  const batches = dashboardQuery.data ?? []
  const price = pricingMutation.data

  return (
    <div className="space-y-4">
      <div className="rounded-xl border border-border bg-card p-4">
        <h2 className="text-lg font-semibold">Batch &amp; expiry dashboard</h2>
        <p className="text-sm text-muted-foreground">FEFO batches available as of today with expiry status.</p>
        {dashboardQuery.error && <p className="text-sm text-destructive">{getApiErrorMessage(dashboardQuery.error, 'Could not load batches')}</p>}
        <div className="mt-3 overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-border text-left">
                <th className="p-2">Batch</th>
                <th className="p-2">Expiry</th>
                <th className="p-2">Available qty</th>
                <th className="p-2">Expiry status</th>
              </tr>
            </thead>
            <tbody>
              {batches.map((batch) => (
                <tr key={batch.itemBatchId} className="border-b border-border/60">
                  <td className="p-2">{batch.batchNo}</td>
                  <td className="p-2">{batch.expiryDate ?? '—'}</td>
                  <td className="p-2">{batch.availableQty}</td>
                  <td className="p-2">
                    <span
                      className={
                        batch.status === 'EXPIRED'
                          ? 'rounded bg-red-100 px-2 py-0.5 text-xs text-red-700'
                          : batch.status === 'EXPIRING_SOON'
                            ? 'rounded bg-amber-100 px-2 py-0.5 text-xs text-amber-700'
                            : 'rounded bg-green-100 px-2 py-0.5 text-xs text-green-700'
                      }
                    >
                      {batch.status ?? 'HEALTHY'}
                    </span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      <div className="rounded-xl border border-border bg-card p-4">
        <h2 className="text-lg font-semibold">Price &amp; trade scheme calculator</h2>
        <div className="mt-3 grid gap-3 md:grid-cols-4">
          <label className="text-sm">
            Party ledger ID
            <input className="mt-1 w-full rounded border border-border bg-background px-2 py-1" value={partyLedgerId} onChange={(e) => setPartyLedgerId(e.target.value)} />
          </label>
          <label className="text-sm">
            Stock item ID
            <input className="mt-1 w-full rounded border border-border bg-background px-2 py-1" value={stockItemId} onChange={(e) => setStockItemId(e.target.value)} />
          </label>
          <label className="text-sm">
            Billed qty
            <input className="mt-1 w-full rounded border border-border bg-background px-2 py-1" value={billedQty} onChange={(e) => setBilledQty(e.target.value)} />
          </label>
          <label className="text-sm">
            Voucher date
            <input className="mt-1 w-full rounded border border-border bg-background px-2 py-1" value={voucherDate} onChange={(e) => setVoucherDate(e.target.value)} />
          </label>
        </div>
        <button type="button" className="mt-3 rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground" disabled={pricingMutation.isPending} onClick={() => { setError(''); pricingMutation.mutate() }}>
          Calculate price
        </button>
        {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
        {price && (
          <div className="mt-3 grid gap-2 text-sm md:grid-cols-3">
            <div>Rate: {price.rate.toFixed(2)}</div>
            <div>Discount %: {price.discountPercent.toFixed(2)}</div>
            <div>Discount amount: {price.discountAmount.toFixed(2)}</div>
            <div>Billed qty: {price.billedQty}</div>
            <div>Free qty: {price.freeQty}</div>
            <div>Actual qty: {price.actualQty}</div>
            {price.appliedSchemeId && <div className="text-green-600">Trade scheme applied</div>}
          </div>
        )}
      </div>
    </div>
  )
}
