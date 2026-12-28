import type { CSSProperties } from 'react'
import { useState } from 'react'
import { createFileRoute } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { Modal, SelectSheet } from '@aipt/shared'
import { VoucherCreateSchema, type Voucher } from '@aipt/erp'
import { erpApi } from '../../features/erp/client'

export const Route = createFileRoute('/erp/vouchers')({
  component: VouchersPage,
})

const emptyForm = { voucher_date: new Date().toISOString().slice(0, 10), voucher_type_id: '', status: 'draft', fiscal_year_id: '', company_id: '', remarks: '' }

function VouchersPage() {
  const queryClient = useQueryClient()
  const [form, setForm] = useState(emptyForm)
  const [editingId, setEditingId] = useState<string | null>(null)
  const [modalOpen, setModalOpen] = useState(false)
  const [error, setError] = useState('')

  const enabled = !!localStorage.getItem('token')

  const vouchers = useQuery({ queryKey: ['erp', 'vouchers'], queryFn: () => erpApi.vouchers.list(), enabled })
  const fiscalYears = useQuery({ queryKey: ['erp', 'fiscal-years'], queryFn: () => erpApi.fiscalYears.list(), enabled })

  const createMutation = useMutation({
    mutationFn: (input: Parameters<typeof erpApi.vouchers.create>[0]) => erpApi.vouchers.create(input),
    onSuccess: () => {
      setForm(emptyForm)
      setEditingId(null)
      setError('')
      setModalOpen(false)
      queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the voucher.'),
  })

  const updateMutation = useMutation({
    mutationFn: ({ id, input }: { id: string; input: Parameters<typeof erpApi.vouchers.update>[1] }) =>
      erpApi.vouchers.update(id, input),
    onSuccess: () => {
      setForm(emptyForm)
      setEditingId(null)
      setError('')
      setModalOpen(false)
      queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] })
    },
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not save the voucher.'),
  })

  const deleteMutation = useMutation({
    mutationFn: (id: string) => erpApi.vouchers.remove(id),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] }),
    onError: (err) => setError(err instanceof Error ? err.message : 'Could not delete the voucher.'),
  })

  function update(field: keyof typeof form) {
    return (event: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => setForm({ ...form, [field]: event.target.value })
  }

  function openCreate() {
    setEditingId(null)
    setForm(emptyForm)
    setError('')
    setModalOpen(true)
  }

  function startEdit(voucher: Voucher) {
    setEditingId(String(voucher.id))
    setForm({
      voucher_date: voucher.voucher_date ? String(voucher.voucher_date).slice(0, 10) : emptyForm.voucher_date,
      voucher_type_id: voucher.voucher_type_id != null ? String(voucher.voucher_type_id) : '',
      status: voucher.status ?? 'draft',
      fiscal_year_id: voucher.fiscal_year_id != null ? String(voucher.fiscal_year_id) : '',
      company_id: voucher.company_id != null ? String(voucher.company_id) : '',
      remarks: voucher.remarks ?? '',
    })
    setError('')
    setModalOpen(true)
  }

  function closeModal() {
    setModalOpen(false)
    setEditingId(null)
    setForm(emptyForm)
    setError('')
  }

  function handleSubmit(event: React.FormEvent) {
    event.preventDefault()
    const parsed = VoucherCreateSchema.safeParse(form)

    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? 'Check the form values.')
      return
    }

    if (editingId) {
      updateMutation.mutate({ id: editingId, input: parsed.data })
    } else {
      createMutation.mutate(parsed.data)
    }
  }

  const saving = createMutation.isPending || updateMutation.isPending

  return (
    <div>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
        <h2 style={{ fontSize: '1.125rem', margin: 0 }}>Vouchers</h2>
        <button type="button" style={buttonStyle} onClick={openCreate}>
          + Add voucher
        </button>
      </div>

      {error && <p style={{ color: '#b91c1c' }}>{error}</p>}
      {vouchers.error && <p style={{ color: '#b91c1c' }}>{vouchers.error instanceof Error ? vouchers.error.message : 'Could not load vouchers.'}</p>}
      {vouchers.isLoading && <p>Loading vouchers…</p>}

      <table style={tableStyle}>
        <thead>
          <tr>
            <th style={thStyle}>No</th>
            <th style={thStyle}>Date</th>
            <th style={thStyle}>Status</th>
            <th style={thStyle}>Remarks</th>
            <th style={thStyle} />
          </tr>
        </thead>
        <tbody>
          {(vouchers.data ?? []).map((voucher) => (
            <tr key={voucher.id}>
              <td style={tdStyle}>{voucher.voucher_no ?? voucher.id}</td>
              <td style={tdStyle}>{voucher.voucher_date ?? '—'}</td>
              <td style={tdStyle}>{voucher.status ?? '—'}</td>
              <td style={tdStyle}>{voucher.remarks ?? '—'}</td>
              <td style={tdStyle}>
                <button type="button" style={buttonStyle} onClick={() => startEdit(voucher)}>
                  Edit
                </button>
                <button type="button" style={dangerStyle} onClick={() => deleteMutation.mutate(String(voucher.id))}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
          {(vouchers.data ?? []).length === 0 && !vouchers.isLoading && (
            <tr>
              <td style={tdStyle} colSpan={5}>No vouchers yet.</td>
            </tr>
          )}
        </tbody>
      </table>

      <Modal isOpen={modalOpen} onClose={closeModal} title={editingId ? 'Edit voucher' : 'Add voucher'}>
        <form onSubmit={handleSubmit} style={formStyle}>
          <input style={fieldStyle} type="date" value={form.voucher_date} onChange={update('voucher_date')} required />
          <input style={fieldStyle} placeholder="Voucher type id" inputMode="numeric" value={form.voucher_type_id} onChange={update('voucher_type_id')} required />
          <SelectSheet
            value={form.status}
            onChange={(value) => setForm({ ...form, status: value })}
            title="Voucher status"
            description="Search voucher statuses."
            placeholder="Voucher status"
            options={['draft', 'posted', 'cancelled'].map((value) => ({ value, label: value }))}
          />
          <SelectSheet
            value={form.fiscal_year_id}
            onChange={(value) => setForm({ ...form, fiscal_year_id: value })}
            title="Fiscal year"
            description="Search fiscal years."
            placeholder={fiscalYears.isLoading ? 'Loading fiscal years…' : 'Fiscal year'}
            disabled={fiscalYears.isLoading}
            options={(fiscalYears.data ?? []).map((fiscalYear) => ({
              value: String(fiscalYear.id),
              label: String(fiscalYear.name ?? fiscalYear.id),
            }))}
          />
          <input style={fieldStyle} placeholder="Company id" inputMode="numeric" value={form.company_id} onChange={update('company_id')} required />
          <input style={fieldStyle} placeholder="Remarks" value={form.remarks} onChange={update('remarks')} />
          <button type="submit" style={buttonStyle} disabled={saving}>
            {saving ? 'Saving…' : editingId ? 'Update voucher' : 'Add voucher'}
          </button>
          <button type="button" style={dangerStyle} onClick={closeModal}>
            Cancel
          </button>
        </form>
      </Modal>
    </div>
  )
}

const formStyle: CSSProperties = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(150px, 1fr))', gap: '0.5rem', margin: '1rem 0' }
const fieldStyle: CSSProperties = { padding: '0.5rem', border: '1px solid #d1d5db', borderRadius: '4px', fontSize: '0.875rem' }
const buttonStyle: CSSProperties = { padding: '0.5rem 1rem', background: '#1a237e', color: 'white', border: 'none', borderRadius: '4px', cursor: 'pointer' }
const dangerStyle: CSSProperties = { padding: '0.3rem 0.7rem', background: '#fff', color: '#dc2626', border: '1px solid #dc2626', borderRadius: '4px', cursor: 'pointer', fontSize: '0.8rem' }
const tableStyle: CSSProperties = { width: '100%', borderCollapse: 'collapse', background: '#fff' }
const thStyle: CSSProperties = { textAlign: 'left', padding: '0.5rem', borderBottom: '1px solid #e5e7eb', fontSize: '0.8rem', color: '#6b7280' }
const tdStyle: CSSProperties = { padding: '0.5rem', borderBottom: '1px solid #f3f4f6', fontSize: '0.875rem' }