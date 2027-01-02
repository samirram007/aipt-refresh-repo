import type { CSSProperties } from 'react'
import { useMemo, useState } from 'react'
import { createFileRoute, Link } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { getApiErrorMessage, toast } from '@aipt/shared'
import type { Voucher } from '@aipt/erp'
import { erpApi } from '../../../features/erp/client'

export const Route = createFileRoute('/erp/vouchers/')({
  component: VouchersListPage,
})

function statusBadgeStyle(status?: string | null): CSSProperties {
  const value = (status ?? 'draft').toLowerCase()
  const colors: Record<string, { bg: string; color: string }> = {
    posted: { bg: 'rgba(22,163,74,0.12)', color: '#15803d' },
    draft: { bg: 'rgba(100,116,139,0.12)', color: '#475569' },
    cancelled: { bg: 'rgba(220,38,38,0.12)', color: '#b91c1c' },
  }
  const palette = colors[value] ?? colors.draft
  return { display: 'inline-block', padding: '0.1rem 0.45rem', borderRadius: '999px', fontSize: '0.72rem', fontWeight: 600, textTransform: 'capitalize', ...palette }
}

function VouchersListPage() {
  const queryClient = useQueryClient()
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('')
  const enabled = !!localStorage.getItem('token')

  const vouchers = useQuery({ queryKey: ['erp', 'vouchers'], queryFn: () => erpApi.vouchers.list(), enabled })
  const voucherTypes = useQuery({
    queryKey: ['erp', 'voucher-types'],
    queryFn: () => erpApi.baseModules.options('voucher_types'),
    enabled,
  })

  const typeOptions = voucherTypes.data ?? []
  const typeLabelById = useMemo(
    () => Object.fromEntries(typeOptions.map((option) => [option.value, option.label])),
    [typeOptions],
  )
  const quickTypes = useMemo(
    () => typeOptions.filter((option) => /payment|receipt|sale|purchase|journal|contra/i.test(option.label)).slice(0, 6),
    [typeOptions],
  )

  const deleteMutation = useMutation({
    mutationFn: (id: string) => erpApi.vouchers.remove(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] })
      toast.success('Voucher deleted')
    },
    onError: (err) => toast.error('Delete failed', getApiErrorMessage(err, 'Could not delete the voucher.')),
  })

  const allVouchers = vouchers.data ?? []
  const filteredVouchers = allVouchers.filter((voucher) => {
    const raw = voucher as Record<string, unknown>
    const no = String(raw.voucher_no ?? raw.voucherNo ?? '')
    const remarks = String(raw.remarks ?? '')
    const typeName = typeLabelById[String(raw.voucher_type_id ?? raw.voucherTypeId ?? '')] ?? ''
    const matchesSearch = search.trim() === '' || `${no} ${remarks} ${typeName}`.toLowerCase().includes(search.trim().toLowerCase())
    const matchesStatus = statusFilter === '' || String(raw.status ?? '').toLowerCase() === statusFilter
    return matchesSearch && matchesStatus
  })

  return (
    <div style={{ display: 'grid', gap: '1rem' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', flexWrap: 'wrap', gap: '0.75rem' }}>
        <div>
          <h2 style={{ fontSize: '1.125rem', margin: 0 }}>Vouchers</h2>
          <p style={{ margin: '0.2rem 0 0', fontSize: '0.8rem', color: 'var(--muted-foreground)' }}>
            Double-entry accounting with debit and credit balance.
          </p>
        </div>
        <Link to="/erp/vouchers/new" style={{ ...buttonStyle, textDecoration: 'none', display: 'inline-flex', alignItems: 'center' }}>
          + New voucher
        </Link>
      </div>

      {quickTypes.length > 0 && (
        <div style={{ display: 'flex', alignItems: 'center', flexWrap: 'wrap', gap: '0.4rem' }}>
          <span style={{ fontSize: '0.75rem', color: 'var(--muted-foreground)', fontWeight: 600 }}>Quick entry:</span>
          {quickTypes.map((type) => (
            <Link key={type.value} to="/erp/vouchers/new" search={{ type: type.value }} style={{ ...smallButtonStyle, textDecoration: 'none' }}>
              {type.label}
            </Link>
          ))}
        </div>
      )}

      <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.5rem', alignItems: 'center' }}>
        <input
          style={{ ...fieldStyle, minWidth: '220px', flex: '1 1 220px' }}
          placeholder="Search voucher number, type or remarks"
          value={search}
          onChange={(event) => setSearch(event.target.value)}
        />
        <select style={fieldStyle} value={statusFilter} onChange={(event) => setStatusFilter(event.target.value)}>
          <option value="">All statuses</option>
          <option value="draft">Draft</option>
          <option value="posted">Posted</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <span style={{ fontSize: '0.8rem', color: 'var(--muted-foreground)' }}>
          Showing {filteredVouchers.length} of {allVouchers.length}
        </span>
      </div>

      {vouchers.error && (
        <p style={{ color: 'var(--destructive)', margin: 0 }}>{getApiErrorMessage(vouchers.error, 'Could not load vouchers.')}</p>
      )}
      {vouchers.isLoading && <p style={{ margin: 0 }}>Loading vouchers…</p>}

      <div style={{ overflowX: 'auto' }}>
        <table style={tableStyle}>
          <thead>
            <tr>
              <th style={thStyle}>Voucher no</th>
              <th style={thStyle}>Date</th>
              <th style={thStyle}>Type</th>
              <th style={thStyle}>Status</th>
              <th style={thStyle}>Amount</th>
              <th style={thStyle}>Remarks</th>
              <th style={thStyle}>Actions</th>
            </tr>
          </thead>
          <tbody>
            {filteredVouchers.map((voucher: Voucher) => {
              const raw = voucher as Record<string, unknown>
              const voucherEntries = Array.isArray(raw.voucherEntries) ? (raw.voucherEntries as Record<string, unknown>[]) : []
              const amount = voucherEntries.reduce((sum, entry) => sum + (Number(entry.debit) || Number(entry.credit) || 0), 0)
              const typeId = String(raw.voucher_type_id ?? raw.voucherTypeId ?? '')
              const voucherNo = String(raw.voucher_no ?? raw.voucherNo ?? voucher.id)
              const status = String(raw.status ?? 'draft')
              return (
                <tr key={String(voucher.id)}>
                  <td style={tdStyle}>
                    <Link to="/erp/vouchers/$voucherId" params={{ voucherId: String(voucher.id) }} style={{ color: 'var(--primary)', fontWeight: 600, textDecoration: 'none' }}>
                      {voucherNo}
                    </Link>
                  </td>
                  <td style={tdStyle}>{String(raw.voucher_date ?? raw.voucherDate ?? '—').slice(0, 10)}</td>
                  <td style={tdStyle}>{typeLabelById[typeId] ?? '—'}</td>
                  <td style={tdStyle}>
                    <span style={statusBadgeStyle(status)}>{status}</span>
                  </td>
                  <td style={tdStyle}>{amount > 0 ? amount.toFixed(2) : raw.amount != null ? Number(raw.amount).toFixed(2) : '—'}</td>
                  <td style={tdStyle}>{String(raw.remarks ?? '—') || '—'}</td>
                  <td style={tdStyle}>
                    <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.3rem' }}>
                      <Link
                        to="/erp/vouchers/$voucherId"
                        params={{ voucherId: String(voucher.id) }}
                        style={{ ...smallButtonStyle, textDecoration: 'none' }}
                      >
                        Open
                      </Link>
                      <button
                        type="button"
                        style={dangerStyle}
                        onClick={() => {
                          if (window.confirm(`Delete voucher ${voucherNo}?`)) {
                            deleteMutation.mutate(String(voucher.id))
                          }
                        }}
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              )
            })}
            {filteredVouchers.length === 0 && !vouchers.isLoading && (
              <tr>
                <td style={tdStyle} colSpan={7}>
                  No vouchers found.
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  )
}

const fieldStyle: CSSProperties = { padding: '0.5rem 0.6rem', border: '1px solid var(--input)', borderRadius: '8px', fontSize: '0.84rem', background: 'var(--background)', color: 'var(--foreground)' }
const buttonStyle: CSSProperties = { padding: '0.55rem 1rem', background: 'var(--primary)', color: 'var(--primary-foreground)', border: 'none', borderRadius: '8px', cursor: 'pointer', fontWeight: 600 }
const smallButtonStyle: CSSProperties = { padding: '0.35rem 0.65rem', background: 'var(--background)', color: 'var(--foreground)', border: '1px solid var(--border)', borderRadius: '8px', cursor: 'pointer', fontSize: '0.78rem' }
const dangerStyle: CSSProperties = { padding: '0.35rem 0.65rem', background: 'var(--background)', color: 'var(--destructive)', border: '1px solid var(--destructive)', borderRadius: '8px', cursor: 'pointer', fontSize: '0.78rem' }
const tableStyle: CSSProperties = { width: '100%', borderCollapse: 'collapse', background: 'var(--card)', color: 'var(--card-foreground)', borderRadius: '8px' }
const thStyle: CSSProperties = { textAlign: 'left', padding: '0.6rem', borderBottom: '1px solid var(--border)', fontSize: '0.78rem', color: 'var(--muted-foreground)' }
const tdStyle: CSSProperties = { padding: '0.6rem', borderBottom: '1px solid var(--border)', fontSize: '0.84rem' }
