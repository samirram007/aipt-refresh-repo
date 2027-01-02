import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation } from '@tanstack/react-query'
import { getApiErrorMessage, toast } from '@aipt/shared'
import { useAuth } from '../../lib/authProvider'
import { operationsApi } from '../../features/operations/api'
import { TaxMastersPanel } from '../../features/operations/TaxMastersPanel'

export const Route = createFileRoute('/erp/taxation')({
  component: TaxationPage,
})

type Tab = 'calculator' | 'masters'

function TaxationPage() {
  const [tab, setTab] = useState<Tab>('calculator')

  return (
    <div className="space-y-4">
      <div className="flex gap-2">
        <button
          type="button"
          className={tab === 'calculator' ? primaryCls : btnCls}
          onClick={() => setTab('calculator')}
        >
          GST calculator
        </button>
        <button
          type="button"
          className={tab === 'masters' ? primaryCls : btnCls}
          onClick={() => setTab('masters')}
        >
          Tax setup
        </button>
      </div>
      {tab === 'calculator' ? <GstCalculatorPanel /> : <TaxMastersPanel />}
    </div>
  )
}

const inputCls = 'mt-1 w-full rounded border border-border bg-background px-2 py-1'
const btnCls = 'rounded border border-border px-2 py-1 text-xs disabled:opacity-50'
const primaryCls = 'rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground disabled:opacity-50'
const panelCls = 'rounded-xl border border-border bg-card p-4'

function GstCalculatorPanel() {
  const { company } = useAuth()
  const [voucherDate, setVoucherDate] = useState(new Date().toISOString().slice(0, 10))
  const [category, setCategory] = useState('SALES')
  const [partyLedgerId, setPartyLedgerId] = useState('')
  const [placeOfSupply, setPlaceOfSupply] = useState('')
  const [hsnCode, setHsnCode] = useState('')
  const [stockItemId, setStockItemId] = useState('')
  const [stockGroupId, setStockGroupId] = useState('')
  const [accountLedgerId, setAccountLedgerId] = useState('')
  const [override, setOverride] = useState(false)
  const [overrideRates, setOverrideRates] = useState({ igstRate: '0', cgstRate: '0', sgstRate: '0', cessRate: '0' })
  const [taxableAmount, setTaxableAmount] = useState('1000')
  const [quantity, setQuantity] = useState('1')
  const [unitPrice, setUnitPrice] = useState('1000')
  const [error, setError] = useState('')

  const mutation = useMutation({
    mutationFn: () =>
      operationsApi.tax.calculateGst({
        companyId: company?.id,
        voucherDate,
        voucherCategoryCode: category,
        partyLedgerId: partyLedgerId || null,
        placeOfSupplyStateCode: placeOfSupply || null,
        lines: [
          {
            hsnCode,
            stockItemId: stockItemId || null,
            stockGroupId: stockGroupId || null,
            accountLedgerId: accountLedgerId || null,
            override,
            taxabilityType: override ? 'TAXABLE' : null,
            igstRate: override ? Number(overrideRates.igstRate || 0) : undefined,
            cgstRate: override ? Number(overrideRates.cgstRate || 0) : undefined,
            sgstRate: override ? Number(overrideRates.sgstRate || 0) : undefined,
            cessRate: override ? Number(overrideRates.cessRate || 0) : undefined,
            taxableAmount: Number(taxableAmount || 0),
            quantity: Number(quantity || 0),
            unitPrice: Number(unitPrice || 0),
          },
        ],
      }),
    onSuccess: () => {
      setError('')
      toast.success('GST calculated')
    },
    onError: (err) => {
      const message = getApiErrorMessage(err, 'Could not calculate GST')
      setError(message)
      toast.error('GST calculation failed', message)
    },
  })

  const result = mutation.data

  return (
    <div className="space-y-4">
      <div className={panelCls}>
        <h2 className="text-lg font-semibold">GST calculator</h2>
        <p className="text-sm text-muted-foreground">
          Tax slab priority: line override, item, item group, ledger, HSN/SAC, then company default.
        </p>
        <div className="mt-3 grid gap-3 md:grid-cols-3">
          <label className="text-sm">
            Voucher date
            <input className={inputCls} value={voucherDate} onChange={(e) => setVoucherDate(e.target.value)} />
          </label>
          <label className="text-sm">
            Category
            <select className={inputCls} value={category} onChange={(e) => setCategory(e.target.value)}>
              <option value="SALES">Sales</option>
              <option value="PURCHASE">Purchase</option>
              <option value="CREDIT_NOTE">Credit Note</option>
              <option value="DEBIT_NOTE">Debit Note</option>
            </select>
          </label>
          <label className="text-sm">
            Place of supply state code
            <input className={inputCls} value={placeOfSupply} onChange={(e) => setPlaceOfSupply(e.target.value)} placeholder="e.g. 19" />
          </label>
          <label className="text-sm">
            Party ledger ID
            <input className={inputCls} value={partyLedgerId} onChange={(e) => setPartyLedgerId(e.target.value)} />
          </label>
          <label className="text-sm">
            HSN / SAC code
            <input className={inputCls} value={hsnCode} onChange={(e) => setHsnCode(e.target.value)} />
          </label>
          <label className="text-sm">
            Stock item ID (optional)
            <input className={inputCls} value={stockItemId} onChange={(e) => setStockItemId(e.target.value)} />
          </label>
          <label className="text-sm">
            Stock group ID (optional)
            <input className={inputCls} value={stockGroupId} onChange={(e) => setStockGroupId(e.target.value)} />
          </label>
          <label className="text-sm">
            Ledger tax slab ID (optional)
            <input className={inputCls} value={accountLedgerId} onChange={(e) => setAccountLedgerId(e.target.value)} />
          </label>
          <label className="text-sm">
            Taxable amount
            <input className={inputCls} value={taxableAmount} onChange={(e) => setTaxableAmount(e.target.value)} />
          </label>
          <label className="text-sm">
            Quantity
            <input className={inputCls} value={quantity} onChange={(e) => setQuantity(e.target.value)} />
          </label>
          <label className="text-sm">
            Unit price
            <input className={inputCls} value={unitPrice} onChange={(e) => setUnitPrice(e.target.value)} />
          </label>
          <label className="mt-6 flex items-center gap-2 text-sm">
            <input type="checkbox" checked={override} onChange={(e) => setOverride(e.target.checked)} />
            Override tax rates for this line
          </label>
        </div>
        {override && (
          <div className="mt-3 grid gap-3 md:grid-cols-4">
            {(['igstRate', 'cgstRate', 'sgstRate', 'cessRate'] as const).map((key) => (
              <label key={key} className="text-sm">
                {key.replace('Rate', ' %')}
                <input
                  className={inputCls}
                  type="number"
                  step="any"
                  value={overrideRates[key]}
                  onChange={(e) => setOverrideRates((prev) => ({ ...prev, [key]: e.target.value }))}
                />
              </label>
            ))}
          </div>
        )}
        <button
          type="button"
          className="mt-3 rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground"
          disabled={mutation.isPending}
          onClick={() => mutation.mutate()}
        >
          {mutation.isPending ? 'Calculating…' : 'Calculate GST'}
        </button>
        {error && <p className="mt-2 text-sm text-destructive">{error}</p>}
      </div>

      {result && (
        <div className={`${panelCls} text-sm`}>
          <div className="font-semibold">
            {result.isInterState ? 'Inter-state supply (IGST)' : 'Intra-state supply (CGST + SGST)'} · Supplier state {result.supplierStateCode ?? '—'} · PoS {result.placeOfSupplyStateCode ?? '—'}
          </div>
          <div className="mt-3 grid grid-cols-2 gap-2 md:grid-cols-5">
            <div>Taxable: {result.totals.taxableValue.toFixed(2)}</div>
            <div>IGST: {result.totals.igst.toFixed(2)}</div>
            <div>CGST: {result.totals.cgst.toFixed(2)}</div>
            <div>SGST: {result.totals.sgst.toFixed(2)}</div>
            <div>Cess: {result.totals.cess.toFixed(2)}</div>
          </div>
          <div className="mt-2 font-medium">Grand total: {result.totals.grandTotal.toFixed(2)}</div>
          {(result.rcm?.total ?? 0) > 0 && (
            <div className="mt-2 text-amber-600">Reverse charge liability: {result.rcm?.total.toFixed(2)}</div>
          )}
          <div className="mt-3 overflow-x-auto">
            <table className="w-full text-xs">
              <thead>
                <tr className="border-b border-border text-left">
                  <th className="p-1">HSN/SAC</th>
                  <th className="p-1">Taxability</th>
                  <th className="p-1">Source</th>
                  <th className="p-1">Taxable</th>
                  <th className="p-1">IGST</th>
                  <th className="p-1">CGST</th>
                  <th className="p-1">SGST</th>
                  <th className="p-1">Cess</th>
                  <th className="p-1">RCM</th>
                </tr>
              </thead>
              <tbody>
                {result.lines.map((line, index) => (
                  <tr key={index} className="border-b border-border/60">
                    <td className="p-1">{line.hsnSacCode || '—'}</td>
                    <td className="p-1">{line.taxabilityType}</td>
                    <td className="p-1">{line.override ? `${line.taxSource ?? 'OVERRIDE'} (override)` : line.taxSource ?? '—'}</td>
                    <td className="p-1">{line.taxableValue.toFixed(2)}</td>
                    <td className="p-1">{line.igstAmount.toFixed(2)}</td>
                    <td className="p-1">{line.cgstAmount.toFixed(2)}</td>
                    <td className="p-1">{line.sgstAmount.toFixed(2)}</td>
                    <td className="p-1">{line.cessAmount.toFixed(2)}</td>
                    <td className="p-1">{line.isReverseCharge ? 'Yes' : 'No'}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </div>
  )
}
