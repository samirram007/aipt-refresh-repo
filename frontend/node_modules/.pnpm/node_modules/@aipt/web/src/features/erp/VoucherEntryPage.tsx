import type { CSSProperties } from 'react'
import { useEffect, useMemo, useRef, useState } from 'react'
import { Link, useNavigate } from '@tanstack/react-router'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { SelectSheet, api, getApiErrorMessage, toast } from '@aipt/shared'
import type { VoucherEntryLineInput } from '@aipt/erp'
import { erpApi } from './client'
import { useAuth } from '../../lib/authProvider'

type EntryRow = {
  key: string
  id?: string
  account_ledger_id: string
  debit: string
  credit: string
  remarks: string
}

type RemovedEntry = {
  id: string
  account_ledger_id: string
  debit: number
  credit: number
  remarks?: string
}

type VoucherForm = {
  voucher_date: string
  voucher_type_id: string
  voucher_class_id: string
  status: string
  fiscal_year_id: string
  company_id: string
  reference_no: string
  reference_date: string
  remarks: string
}

type LedgerOption = {
  id: string
  name: string
  code?: string
  is_party?: boolean
  ledgerable_type?: string | null
}

type EntrySchema = {
  voucher_class?: { id: string; name: string } | null
  classes?: Array<{ id: string; name: string; is_default?: boolean }>
  components?: Array<{ component_key: string; enabled?: boolean; visibility?: string; required?: boolean }>
  ledgers?: LedgerOption[]
  configuration?: { validation?: { require_party?: boolean }; inventory?: unknown }
  numbering?: { preview?: string | null }
}

const PARTY_TYPES = ['customer', 'supplier', 'distributor', 'transporter', 'employee', 'vendor', 'agent']
const unwrap = (response: { data?: { data?: unknown } }) => (response.data?.data ?? response.data) as unknown

let entrySequence = 0
const nextEntryKey = () => `entry-${++entrySequence}`
const today = () => new Date().toISOString().slice(0, 10)

function emptyEntryRow(): EntryRow {
  return { key: nextEntryKey(), account_ledger_id: '', debit: '', credit: '', remarks: '' }
}

function mapEntryRow(entry: Record<string, unknown>): EntryRow {
  return {
    key: nextEntryKey(),
    id: entry.id != null ? String(entry.id) : undefined,
    account_ledger_id: String(entry.accountLedgerId ?? entry.account_ledger_id ?? ''),
    debit: entry.debit != null && Number(entry.debit) !== 0 ? String(entry.debit) : '',
    credit: entry.credit != null && Number(entry.credit) !== 0 ? String(entry.credit) : '',
    remarks: String(entry.remarks ?? ''),
  }
}

function StatusBadge({ status }: { status?: string | null }) {
  const value = (status ?? 'draft').toLowerCase()
  const palette =
    value === 'posted'
      ? { bg: 'rgba(22,163,74,0.12)', color: '#15803d' }
      : value === 'cancelled'
        ? { bg: 'rgba(220,38,38,0.12)', color: '#b91c1c' }
        : { bg: 'rgba(100,116,139,0.12)', color: '#475569' }
  return <span style={{ ...badgeBase, background: palette.bg, color: palette.color }}>{value}</span>
}

interface VoucherEntryPageProps {
  voucherId?: string
  initialVoucherTypeId?: string
}

export function VoucherEntryPage({ voucherId, initialVoucherTypeId }: VoucherEntryPageProps) {
  const navigate = useNavigate()
  const queryClient = useQueryClient()
  const { company, userFiscalYear } = useAuth()
  const defaultFiscalYearId = userFiscalYear?.fiscalYearId ?? ''
  const defaultCompanyId = company?.id ?? ''
  const editing = !!voucherId
  const entriesBoxRef = useRef<HTMLDivElement | null>(null)
  const initializedRef = useRef<string | null>(null)

  const [form, setForm] = useState<VoucherForm>(() => ({
    voucher_date: today(),
    voucher_type_id: initialVoucherTypeId ?? '',
    voucher_class_id: '',
    status: 'draft',
    fiscal_year_id: defaultFiscalYearId,
    company_id: defaultCompanyId,
    reference_no: '',
    reference_date: '',
    remarks: '',
  }))
  const [entries, setEntries] = useState<EntryRow[]>(() => [emptyEntryRow(), emptyEntryRow()])
  const [removedEntries, setRemovedEntries] = useState<RemovedEntry[]>([])
  const [error, setError] = useState('')
  const [partyLedgerId, setPartyLedgerId] = useState('')
  const [transactionLedgerId, setTransactionLedgerId] = useState('')

  const enabled = !!localStorage.getItem('token')
  const fiscalYears = useQuery({ queryKey: ['erp', 'fiscal-years'], queryFn: () => erpApi.fiscalYears.list(), enabled })
  const voucherTypes = useQuery({
    queryKey: ['erp', 'voucher-types'],
    queryFn: () => erpApi.baseModules.options('voucher_types'),
    enabled,
  })
  const entrySchemaQuery = useQuery({
    queryKey: ['voucher-config', 'entry-schema', form.voucher_type_id, form.voucher_class_id, form.fiscal_year_id, form.voucher_date],
    enabled: enabled && !!form.voucher_type_id,
    staleTime: 30000,
    queryFn: async () =>
      unwrap(
        await api.get('/voucher-config/entry-schema', {
          params: {
            voucher_type_id: form.voucher_type_id,
            voucher_class_id: form.voucher_class_id || undefined,
            fiscal_year_id: form.fiscal_year_id || undefined,
            date: form.voucher_date || undefined,
          },
        }),
      ) as EntrySchema,
  })
  const ledgers = useQuery({
    queryKey: ['erp', 'account-ledgers'],
    queryFn: () => erpApi.baseModules.options('account_ledgers'),
    enabled,
  })
  const voucherQuery = useQuery({
    queryKey: ['erp', 'vouchers', voucherId],
    queryFn: () => erpApi.vouchers.get(voucherId as string),
    enabled: editing && !!voucherId && enabled,
  })

  const typeOptions = voucherTypes.data ?? []

  useEffect(() => {
    if (form.fiscal_year_id || !fiscalYears.data?.length) return
    setForm((current) => (current.fiscal_year_id ? current : { ...current, fiscal_year_id: String(fiscalYears.data[0].id) }))
  }, [fiscalYears.data, form.fiscal_year_id])

  useEffect(() => {
    const voucher = voucherQuery.data
    if (!editing || !voucher || initializedRef.current === voucherId) return
    initializedRef.current = voucherId ?? null
    const raw = voucher as Record<string, unknown>
    const rawEntries = Array.isArray(raw.voucherEntries) ? (raw.voucherEntries as Record<string, unknown>[]) : []
    const partyLedgerRaw = (raw.party_ledger ?? raw.partyLedger) as Record<string, unknown> | undefined
    const transactionLedgerRaw = (raw.transaction_ledger ?? raw.transactionLedger) as Record<string, unknown> | undefined
    setPartyLedgerId(String(partyLedgerRaw?.id ?? raw.party_ledger_id ?? ''))
    setTransactionLedgerId(String(transactionLedgerRaw?.id ?? raw.transaction_ledger_id ?? ''))
    setForm({
      voucher_date: String(raw.voucher_date ?? raw.voucherDate ?? today()).slice(0, 10),
      voucher_type_id: String(raw.voucher_type_id ?? raw.voucherTypeId ?? ''),
      voucher_class_id: String(raw.voucher_class_id ?? raw.voucherClassId ?? ''),
      status: String(raw.status ?? 'draft'),
      fiscal_year_id: String(raw.fiscal_year_id ?? raw.fiscalYearId ?? defaultFiscalYearId),
      company_id: String(raw.company_id ?? raw.companyId ?? defaultCompanyId),
      reference_no: String(raw.reference_no ?? raw.referenceNo ?? ''),
      reference_date: String(raw.reference_date ?? raw.referenceDate ?? '').slice(0, 10),
      remarks: String(raw.remarks ?? ''),
    })
    setEntries(rawEntries.length > 0 ? rawEntries.map(mapEntryRow) : [emptyEntryRow(), emptyEntryRow()])
    setRemovedEntries([])
    setError('')
  }, [editing, voucherId, voucherQuery.data, defaultFiscalYearId, defaultCompanyId])

  const createMutation = useMutation({
    mutationFn: (input: Parameters<typeof erpApi.vouchers.create>[0]) => erpApi.vouchers.create(input),
    onSuccess: (created) => {
      queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] })
      const savedNo = created?.voucherNo ?? created?.voucher_no
      toast.success('Voucher saved', savedNo ? String(savedNo) : undefined)
      navigate({ to: '/erp/vouchers' })
    },
    onError: (err) => {
      const message = getApiErrorMessage(err, 'Could not save the voucher.')
      setError(message)
      toast.error('Voucher save failed', message)
    },
  })

  const updateMutation = useMutation({
    mutationFn: (input: Parameters<typeof erpApi.vouchers.update>[1]) => erpApi.vouchers.update(voucherId as string, input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['erp', 'vouchers'] })
      toast.success('Voucher updated')
      navigate({ to: '/erp/vouchers' })
    },
    onError: (err) => {
      const message = getApiErrorMessage(err, 'Could not save the voucher.')
      setError(message)
      toast.error('Voucher update failed', message)
    },
  })

  const update = (field: keyof VoucherForm) => (event: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) =>
    setForm((current) => ({ ...current, [field]: event.target.value }))

  const schema = entrySchemaQuery.data
  const componentByKey = useMemo(
    () => Object.fromEntries((schema?.components ?? []).map((component) => [component.component_key, component])),
    [schema],
  )
  const showParty = !!componentByKey.party_ledger?.enabled && componentByKey.party_ledger?.visibility !== 'hidden'
  const hasItemGrid = !!componentByKey.item_grid?.enabled
  const showTransaction =
    !!componentByKey.account_ledger?.enabled || hasItemGrid || !!componentByKey.ledger_entries?.enabled
  const requiredParty = !!componentByKey.party_ledger?.required || !!schema?.configuration?.validation?.require_party
  const requiredTransaction =
    !!componentByKey.account_ledger?.required || !!componentByKey.ledger_entries?.required || hasItemGrid

  const eligibleLedgers: LedgerOption[] = useMemo(() => {
    if (schema?.ledgers?.length) return schema.ledgers
    return (ledgers.data ?? []).map((option) => ({ id: option.value, name: option.label }))
  }, [schema, ledgers.data])
  const partyLedgers = useMemo(
    () =>
      eligibleLedgers.filter((ledger) =>
        ledger.is_party !== undefined
          ? ledger.is_party
          : PARTY_TYPES.includes(String(ledger.ledgerable_type ?? '').toLowerCase().split('\\').pop() ?? ''),
      ),
    [eligibleLedgers],
  )
  const transactionLedgers = useMemo(
    () => eligibleLedgers.filter((ledger) => !partyLedgers.some((party) => party.id === ledger.id)),
    [eligibleLedgers, partyLedgers],
  )
  const ledgerGateReady = (!showParty || !requiredParty || !!partyLedgerId) && (!showTransaction || !requiredTransaction || !!transactionLedgerId)

  const selectPartyLedger = (id: string) => {
    setPartyLedgerId(id)
    setEntries((rows) => {
      if (rows.length === 0) return rows
      const next = [...rows]
      next[0] = { ...next[0], account_ledger_id: id }
      return next
    })
  }
  const selectTransactionLedger = (id: string) => {
    setTransactionLedgerId(id)
    setEntries((rows) => {
      if (rows.length === 0) return rows
      const next = [...rows]
      const targetIndex = next.findIndex((row, index) => index > 0 && !row.account_ledger_id)
      const index = targetIndex >= 0 ? targetIndex : Math.min(1, next.length - 1)
      next[index] = { ...next[index], account_ledger_id: id }
      return next
    })
  }

  const updateEntry = (key: string, field: 'account_ledger_id' | 'debit' | 'credit' | 'remarks', value: string) => {
    setEntries((rows) =>
      rows.map((row) => {
        if (row.key !== key) return row
        if (field === 'debit' && value !== '') return { ...row, debit: value, credit: '' }
        if (field === 'credit' && value !== '') return { ...row, debit: '', credit: value }
        return { ...row, [field]: value }
      }),
    )
  }

  const focusEntryField = (index: number, field: 'account' | 'amount') => {
    requestAnimationFrame(() => {
      const box = entriesBoxRef.current
      if (!box) return
      box.querySelector<HTMLElement>(`[data-row-index="${index}"] [data-entry-field="${field}"]`)?.focus()
    })
  }

  const addEntryRow = (focus = true) => {
    if (!ledgerGateReady) {
      setError('Select the party ledger and transaction ledger before item or ledger entry.')
      toast.error('Select ledgers first', 'Choose the party ledger and transaction ledger before adding entries.')
      return
    }
    setEntries((rows) => {
      const next = [...rows, emptyEntryRow()]
      if (focus) focusEntryField(next.length - 1, 'account')
      return next
    })
  }

  const removeEntryRow = (row: EntryRow, index?: number) => {
    setEntries((rows) => {
      const next = rows.length <= 1 ? [emptyEntryRow()] : rows.filter((entry) => entry.key !== row.key)
      if (index !== undefined && next.length > 0) {
        const focusIndex = Math.max(0, Math.min(index, next.length - 1))
        requestAnimationFrame(() => {
          entriesBoxRef.current
            ?.querySelector<HTMLElement>(`[data-row-index="${focusIndex}"] [data-entry-field="account"]`)
            ?.focus()
        })
      }
      return next
    })
    if (row.id) {
      setRemovedEntries((rows) => [
        ...rows,
        {
          id: row.id as string,
          account_ledger_id: row.account_ledger_id,
          debit: Number(row.debit) || 0,
          credit: Number(row.credit) || 0,
          ...(row.remarks.trim() !== '' ? { remarks: row.remarks.trim() } : {}),
        },
      ])
    }
  }

  const debitTotal = entries.reduce((sum, row) => sum + (Number(row.debit) || 0), 0)
  const creditTotal = entries.reduce((sum, row) => sum + (Number(row.credit) || 0), 0)
  const difference = Math.round((debitTotal - creditTotal) * 100) / 100
  const isBalanced = Math.abs(difference) < 0.005

  const autoBalance = () => {
    if (isBalanced) return
    setEntries((rows) => {
      const index = rows.findIndex((row) => row.account_ledger_id === '' || (Number(row.debit) === 0 && Number(row.credit) === 0))
      const targetIndex = index >= 0 ? index : rows.length - 1
      if (targetIndex < 0) return rows
      return rows.map((row, rowIndex) => {
        if (rowIndex !== targetIndex) return row
        if (difference > 0) return { ...row, credit: Math.abs(difference).toFixed(2), debit: '' }
        return { ...row, debit: Math.abs(difference).toFixed(2), credit: '' }
      })
    })
  }

  const buildEntriesPayload = (): { lines: VoucherEntryLineInput[]; error?: string } => {
    const lines: VoucherEntryLineInput[] = []
    for (const row of entries) {
      const debit = Number(row.debit) || 0
      const credit = Number(row.credit) || 0
      const touched = row.account_ledger_id !== '' || debit > 0 || credit > 0 || row.remarks.trim() !== ''
      if (!touched) continue
      if (!row.account_ledger_id) return { lines: [], error: 'Select a ledger for every voucher entry.' }
      if (debit <= 0 && credit <= 0) return { lines: [], error: 'Each voucher entry needs a debit or credit amount.' }
      if (debit > 0 && credit > 0) return { lines: [], error: 'An entry line can have a debit or a credit, not both.' }
      lines.push({
        ...(row.id ? { id: row.id } : {}),
        account_ledger_id: row.account_ledger_id,
        debit,
        credit,
        ...(row.remarks.trim() !== '' ? { remarks: row.remarks.trim() } : {}),
      })
    }
    if (lines.length < 2) return { lines: [], error: 'Add at least two voucher entries.' }
    if (Math.abs(difference) >= 0.005) return { lines: [], error: 'Debit and credit totals must match.' }
    const removed: VoucherEntryLineInput[] = removedEntries.map((entry) => ({ ...entry, is_deleted: true }))
    return { lines: [...lines, ...removed] }
  }

  const submitVoucher = (status: 'draft' | 'posted') => {
    if (!form.voucher_type_id) {
      setError('Voucher type is required.')
      toast.error('Check voucher details', 'Select a voucher type.')
      return
    }
    if (!form.fiscal_year_id) {
      setError('Fiscal year is required.')
      toast.error('Check voucher details', 'Select a fiscal year.')
      return
    }
    if (!ledgerGateReady) {
      const message = 'Select the required party ledger and transaction ledger before entries.'
      setError(message)
      toast.error('Select ledgers first', message)
      return
    }
    const built = buildEntriesPayload()
    if (built.error) {
      setError(built.error)
      toast.error('Voucher is not ready', built.error)
      return
    }
    const nextForm = { ...form, status }
    setForm(nextForm)
    const payload = {
      voucher_date: nextForm.voucher_date,
      voucher_type_id: nextForm.voucher_type_id,
      voucher_class_id: (nextForm.voucher_class_id || schema?.voucher_class?.id || undefined) as string | undefined,
      status: nextForm.status,
      fiscal_year_id: nextForm.fiscal_year_id,
      company_id: nextForm.company_id,
      reference_no: nextForm.reference_no.trim() || undefined,
      reference_date: nextForm.reference_date || undefined,
      remarks: nextForm.remarks.trim() || undefined,
      voucher_entries: built.lines,
    }
    setError('')
    if (editing) updateMutation.mutate(payload)
    else createMutation.mutate(payload)
  }

  const actionsRef = useRef({ submitVoucher, addEntryRow, autoBalance, removeLast: () => undefined as void })
  actionsRef.current = {
    submitVoucher,
    addEntryRow,
    autoBalance,
    removeLast: () => {
      setEntries((rows) => {
        if (rows.length <= 1) return [emptyEntryRow()]
        const last = rows[rows.length - 1]
        const next = rows.slice(0, -1)
        if (last.id) {
          setRemovedEntries((removed) => [
            ...removed,
            {
              id: last.id as string,
              account_ledger_id: last.account_ledger_id,
              debit: Number(last.debit) || 0,
              credit: Number(last.credit) || 0,
              ...(last.remarks.trim() !== '' ? { remarks: last.remarks.trim() } : {}),
            },
          ])
        }
        requestAnimationFrame(() => {
          entriesBoxRef.current
            ?.querySelector<HTMLElement>(`[data-row-index="${Math.max(0, next.length - 1)}"] [data-entry-field="account"]`)
            ?.focus()
        })
        return next
      })
    },
  }

  useEffect(() => {
    const handler = (event: KeyboardEvent) => {
      const key = event.key.toLowerCase()
      if (event.altKey && key === 's') {
        event.preventDefault()
        actionsRef.current.submitVoucher('draft')
      } else if (event.altKey && key === 'p') {
        event.preventDefault()
        actionsRef.current.submitVoucher('posted')
      } else if (event.altKey && key === 'a') {
        event.preventDefault()
        actionsRef.current.addEntryRow()
      } else if (event.altKey && key === 'b') {
        event.preventDefault()
        actionsRef.current.autoBalance()
      } else if (event.altKey && key === 'r') {
        event.preventDefault()
        actionsRef.current.removeLast()
      } else if (key === 'escape') {
        event.preventDefault()
        navigate({ to: '/erp/vouchers' })
      }
    }
    window.addEventListener('keydown', handler)
    return () => window.removeEventListener('keydown', handler)
  }, [navigate])

  const saving = createMutation.isPending || updateMutation.isPending
  const currentTypeLabel = useMemo(
    () => typeOptions.find((option) => option.value === form.voucher_type_id)?.label,
    [typeOptions, form.voucher_type_id],
  )
  const loadingEdit = editing && voucherQuery.isLoading
  const editError = editing && voucherQuery.isError

  if (loadingEdit) {
    return <p style={{ color: 'var(--muted-foreground)' }}>Loading voucher…</p>
  }
  if (editError) {
    return (
      <div style={{ display: 'grid', gap: '0.6rem' }}>
        <Link to="/erp/vouchers" style={{ color: 'var(--primary)', fontSize: '0.85rem' }}>← Back to vouchers</Link>
        <p style={{ color: 'var(--destructive)', margin: 0 }}>{getApiErrorMessage(voucherQuery.error, 'Could not load this voucher.')}</p>
      </div>
    )
  }

  return (
    <div style={{ display: 'grid', gap: '0.85rem' }}>
      <div style={{ display: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', alignItems: 'center', gap: '0.6rem' }}>
        <div style={{ display: 'flex', alignItems: 'center', gap: '0.6rem', flexWrap: 'wrap' }}>
          <Link to="/erp/vouchers" style={{ color: 'var(--primary)', fontSize: '0.82rem', textDecoration: 'none' }}>
            ← Vouchers
          </Link>
          <h2 style={{ margin: 0, fontSize: '1.15rem' }}>
            {editing ? 'Edit voucher' : 'New voucher entry'}
            {currentTypeLabel ? <span style={{ fontWeight: 400, color: 'var(--muted-foreground)' }}> · {currentTypeLabel}</span> : null}
          </h2>
          <StatusBadge status={form.status} />
        </div>
        <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
          <button type="button" style={btnSecondary} disabled={saving} onClick={() => submitVoucher('draft')}>
            Save draft
          </button>
          <button type="button" style={btnPrimary} disabled={saving} onClick={() => submitVoucher('posted')}>
            {saving ? 'Saving…' : 'Save & post'}
          </button>
          <Link to="/erp/vouchers" style={{ ...btnSecondary, textDecoration: 'none', display: 'inline-flex', alignItems: 'center' }}>
            Cancel
          </Link>
        </div>
      </div>

      <div style={shortcutBar}>
        <span><Kbd>Alt</Kbd>+<Kbd>S</Kbd> Save draft</span>
        <span><Kbd>Alt</Kbd>+<Kbd>P</Kbd> Save &amp; post</span>
        <span><Kbd>Alt</Kbd>+<Kbd>A</Kbd> Add line</span>
        <span><Kbd>Alt</Kbd>+<Kbd>B</Kbd> Auto balance</span>
        <span><Kbd>Alt</Kbd>+<Kbd>R</Kbd> Remove last line</span>
        <span><Kbd>Enter</Kbd> Next line</span>
        <span><Kbd>Esc</Kbd> Back to list</span>
      </div>

      <section style={panelStyle}>
        <h3 style={sectionTitle}>Voucher details</h3>
        <div style={detailsGrid}>
          <label style={labelStyle}>
            Voucher date
            <input style={fieldStyle} type="date" value={form.voucher_date} onChange={update('voucher_date')} autoFocus={!editing} />
          </label>
          <div style={labelStyle}>
            Voucher type *
            <SelectSheet
              value={form.voucher_type_id}
              onChange={(value) => {
                setForm((current) => ({ ...current, voucher_type_id: value, voucher_class_id: '' }))
                setPartyLedgerId('')
                setTransactionLedgerId('')
              }}
              title="Voucher type"
              description="Search voucher types."
              placeholder={voucherTypes.isLoading ? 'Loading voucher types…' : 'Select voucher type'}
              disabled={voucherTypes.isLoading}
              options={typeOptions}
            />
          </div>
          <div style={labelStyle}>
            Fiscal year *
            <SelectSheet
              value={form.fiscal_year_id}
              onChange={(value) => setForm((current) => ({ ...current, fiscal_year_id: value }))}
              title="Fiscal year"
              description="Search fiscal years."
              placeholder={fiscalYears.isLoading ? 'Loading fiscal years…' : 'Select fiscal year'}
              disabled={fiscalYears.isLoading}
              options={(fiscalYears.data ?? []).map((fiscalYear) => ({
                value: String(fiscalYear.id),
                label: String(fiscalYear.name ?? fiscalYear.id),
              }))}
            />
          </div>
          {(schema?.classes?.length ?? 0) > 0 && (
            <div style={labelStyle}>
              Voucher class
              <SelectSheet
                value={form.voucher_class_id}
                onChange={(value) => setForm((current) => ({ ...current, voucher_class_id: value }))}
                title="Voucher class"
                description="Configuration class for this voucher type."
                placeholder={schema?.voucher_class?.name ? `Default: ${schema.voucher_class.name}` : 'Select voucher class'}
                options={[
                  ...(schema?.voucher_class ? [{ value: '', label: `Default (${schema.voucher_class.name})` }] : []),
                  ...(schema?.classes ?? []).map((item) => ({
                    value: item.id,
                    label: `${item.name}${item.is_default ? ' (default)' : ''}`,
                  })),
                ]}
              />
            </div>
          )}
          <label style={labelStyle}>
            Reference no
            <input style={fieldStyle} placeholder="Invoice / bill no" value={form.reference_no} onChange={update('reference_no')} />
          </label>
          <label style={labelStyle}>
            Reference date
            <input style={fieldStyle} type="date" value={form.reference_date} onChange={update('reference_date')} />
          </label>
          <label style={labelStyle}>
            Company
            <input
              style={{ ...fieldStyle, background: 'var(--muted)', color: 'var(--muted-foreground)' }}
              value={company?.name ?? company?.id ?? 'Current company'}
              readOnly
              disabled
            />
          </label>
          <label style={{ ...labelStyle, gridColumn: '1 / -1' }}>
            Narration / remarks
            <input style={fieldStyle} placeholder="Enter narration" value={form.remarks} onChange={update('remarks')} />
          </label>
        </div>
      </section>

      {(showParty || showTransaction) && (
        <section style={panelStyle}>
          <h3 style={sectionTitle}>Party and posting ledgers</h3>
          {entrySchemaQuery.isLoading && <p style={{ margin: 0, fontSize: '0.78rem', color: 'var(--muted-foreground)' }}>Loading voucher configuration…</p>}
          {entrySchemaQuery.isError && (
            <p style={{ margin: '0 0 0.5rem', fontSize: '0.78rem', color: 'var(--destructive)' }}>
              Could not load voucher configuration. Using all active ledgers.
            </p>
          )}
          <div style={{ ...detailsGrid, gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))' }}>
            {showParty && (
              <div style={labelStyle}>
                Party ledger{requiredParty ? ' *' : ''}
                <SelectSheet
                  value={partyLedgerId}
                  onChange={selectPartyLedger}
                  title="Party ledger"
                  description="Select the party before item or accounting entry."
                  placeholder={entrySchemaQuery.isLoading ? 'Loading party ledgers…' : 'Select party ledger'}
                  disabled={entrySchemaQuery.isLoading}
                  options={partyLedgers.map((ledger) => ({
                    value: ledger.id,
                    label: ledger.code ? `${ledger.name} (${ledger.code})` : ledger.name,
                  }))}
                />
                <span style={hintStyle}>Party ledger gives party balance and GST place of supply.</span>
              </div>
            )}
            {showTransaction && (
              <div style={labelStyle}>
                Transaction ledger{requiredTransaction ? ' *' : ''}
                <SelectSheet
                  value={transactionLedgerId}
                  onChange={selectTransactionLedger}
                  title="Transaction ledger"
                  description="Select the posting ledger for sales, purchase or stock value."
                  placeholder={entrySchemaQuery.isLoading ? 'Loading transaction ledgers…' : 'Select transaction ledger'}
                  disabled={entrySchemaQuery.isLoading}
                  options={transactionLedgers.map((ledger) => ({
                    value: ledger.id,
                    label: ledger.code ? `${ledger.name} (${ledger.code})` : ledger.name,
                  }))}
                />
                <span style={hintStyle}>
                  {hasItemGrid
                    ? 'Item total posts to this ledger as Sales Value, Purchase Value or Stock Value.'
                    : 'Main posting ledger for this voucher.'}
                </span>
              </div>
            )}
          </div>
          {schema?.numbering?.preview && (
            <p style={{ margin: '0.5rem 0 0', fontSize: '0.76rem', color: 'var(--muted-foreground)' }}>
              Next number preview: <strong>{schema.numbering.preview}</strong>
            </p>
          )}
          {hasItemGrid && (
            <p style={{ margin: '0.4rem 0 0', fontSize: '0.78rem', color: 'var(--muted-foreground)' }}>
              This voucher type uses item entry. Select the party ledger and transaction ledger first. Item values post to the transaction ledger.
            </p>
          )}
          {!ledgerGateReady && (
            <p style={{ margin: '0.5rem 0 0', fontSize: '0.78rem', color: 'var(--destructive)' }}>
              Select the required party ledger and transaction ledger before item or ledger entry.
            </p>
          )}
        </section>
      )}

      <section style={panelStyle}>
        <div style={{ display: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', alignItems: 'center', gap: '0.5rem', marginBottom: '0.5rem' }}>
          <h3 style={{ ...sectionTitle, margin: 0 }}>Accounting entries</h3>
          <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
            <button type="button" style={btnSecondary} disabled={isBalanced || !ledgerGateReady} onClick={autoBalance}>
              Auto balance {difference !== 0 ? Math.abs(difference).toFixed(2) : ''}
            </button>
            <button type="button" style={btnSecondary} disabled={!ledgerGateReady} onClick={() => addEntryRow(true)}>
              + Add line (Alt+A)
            </button>
          </div>
        </div>

        {!ledgerGateReady && (
          <p style={{ margin: '0 0 0.5rem', padding: '0.45rem 0.65rem', borderRadius: '8px', border: '1px dashed var(--border)', fontSize: '0.78rem', color: 'var(--muted-foreground)' }}>
            Select the party ledger and transaction ledger above before adding ledger lines.
          </p>
        )}

        <div ref={entriesBoxRef} style={{ overflowX: 'auto' }}>
          <table style={{ width: '100%', borderCollapse: 'collapse' }}>
            <thead>
              <tr>
                <th style={{ ...entryThStyle, width: '36px' }}>#</th>
                <th style={entryThStyle}>Ledger</th>
                <th style={{ ...entryThStyle, width: '150px' }}>Debit</th>
                <th style={{ ...entryThStyle, width: '150px' }}>Credit</th>
                <th style={entryThStyle}>Line remarks</th>
                <th style={{ ...entryThStyle, width: '80px' }} />
              </tr>
            </thead>
            <tbody>
              {entries.map((row, index) => (
                <tr key={row.key} data-row-index={index}>
                  <td style={{ ...entryTdStyle, color: 'var(--muted-foreground)', fontSize: '0.74rem' }}>{index + 1}</td>
                  <td style={entryTdStyle}>
                    <select
                      style={entryInputStyle}
                      data-entry-field="account"
                      disabled={!ledgerGateReady}
                      value={row.account_ledger_id}
                      onChange={(event) => updateEntry(row.key, 'account_ledger_id', event.target.value)}
                      onKeyDown={(event) => {
                        if (event.key === 'Enter') {
                          event.preventDefault()
                          focusEntryField(index, 'amount')
                        }
                      }}
                    >
                      <option value="">
                        {entrySchemaQuery.isLoading || ledgers.isLoading ? 'Loading ledgers…' : 'Select ledger'}
                      </option>
                      {eligibleLedgers.map((ledger) => (
                        <option key={ledger.id} value={ledger.id}>
                          {ledger.code ? `${ledger.name} (${ledger.code})` : ledger.name}
                        </option>
                      ))}
                    </select>
                  </td>
                  <td style={entryTdStyle}>
                    <input
                      style={{ ...entryInputStyle, textAlign: 'right' }}
                      type="number"
                      min="0"
                      step="0.01"
                      placeholder="0.00"
                      data-entry-field="amount"
                      value={row.debit}
                      onChange={(event) => updateEntry(row.key, 'debit', event.target.value)}
                      onKeyDown={(event) => {
                        if (event.key === 'Enter') {
                          event.preventDefault()
                          if (!row.account_ledger_id || !row.debit) return
                          if (index === entries.length - 1) addEntryRow(true)
                          else focusEntryField(index + 1, 'amount')
                        }
                      }}
                    />
                  </td>
                  <td style={entryTdStyle}>
                    <input
                      style={{ ...entryInputStyle, textAlign: 'right' }}
                      type="number"
                      min="0"
                      step="0.01"
                      placeholder="0.00"
                      data-entry-field="amount"
                      value={row.credit}
                      onChange={(event) => updateEntry(row.key, 'credit', event.target.value)}
                      onKeyDown={(event) => {
                        if (event.key === 'Enter') {
                          event.preventDefault()
                          if (!row.account_ledger_id || !row.credit) return
                          if (index === entries.length - 1) addEntryRow(true)
                          else focusEntryField(index + 1, 'amount')
                        }
                      }}
                    />
                  </td>
                  <td style={entryTdStyle}>
                    <input
                      style={entryInputStyle}
                      placeholder="Optional"
                      value={row.remarks}
                      onChange={(event) => updateEntry(row.key, 'remarks', event.target.value)}
                    />
                  </td>
                  <td style={entryTdStyle}>
                    <button type="button" style={btnDanger} onClick={() => removeEntryRow(row, index)} aria-label={`Remove line ${index + 1}`}>
                      ×
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div style={summaryBar}>
          <span>Lines: <strong>{entries.length}</strong></span>
          {transactionLedgerId && (
            <span>
              Posting ledger: <strong>{eligibleLedgers.find((ledger) => ledger.id === transactionLedgerId)?.name ?? '—'}</strong>
            </span>
          )}
          <span>Debit: <strong>{debitTotal.toFixed(2)}</strong></span>
          <span>Credit: <strong>{creditTotal.toFixed(2)}</strong></span>
          <span style={{ color: isBalanced ? '#15803d' : 'var(--destructive)', fontWeight: 700 }}>
            {isBalanced ? 'Balanced' : `Difference: ${difference.toFixed(2)}`}
          </span>
        </div>
      </section>

      {error && (
        <div role="alert" style={{ padding: '0.55rem 0.75rem', border: '1px solid var(--destructive)', borderRadius: '8px', color: 'var(--destructive)', fontSize: '0.82rem' }}>
          {error}
        </div>
      )}

      <div style={{ display: 'flex', flexWrap: 'wrap', justifyContent: 'flex-end', gap: '0.5rem', paddingBottom: '1rem' }}>
        <Link to="/erp/vouchers" style={{ ...btnSecondary, textDecoration: 'none', display: 'inline-flex', alignItems: 'center' }}>
          Cancel
        </Link>
        <button type="button" style={btnSecondary} disabled={saving} onClick={() => submitVoucher('draft')}>
          Save draft (Alt+S)
        </button>
        <button type="button" style={btnPrimary} disabled={saving} onClick={() => submitVoucher('posted')}>
          {saving ? 'Saving…' : 'Save & post (Alt+P)'}
        </button>
      </div>
    </div>
  )
}

function Kbd({ children }: { children: React.ReactNode }) {
  return <kbd style={{ padding: '0.05rem 0.3rem', border: '1px solid var(--border)', borderRadius: '4px', background: 'var(--background)', fontSize: '0.68rem', fontFamily: 'inherit' }}>{children}</kbd>
}

const shortcutBar: CSSProperties = { display: 'flex', flexWrap: 'wrap', gap: '0.75rem', padding: '0.45rem 0.7rem', borderRadius: '8px', border: '1px solid var(--border)', background: 'var(--card)', fontSize: '0.74rem', color: 'var(--muted-foreground)' }
const panelStyle: CSSProperties = { padding: '0.85rem', borderRadius: '12px', border: '1px solid var(--border)', background: 'var(--card)', color: 'var(--card-foreground)' }
const sectionTitle: CSSProperties = { margin: '0 0 0.6rem', fontSize: '0.9rem', fontWeight: 600 }
const detailsGrid: CSSProperties = { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(190px, 1fr))', gap: '0.6rem' }
const labelStyle: CSSProperties = { display: 'grid', gap: '0.25rem', fontSize: '0.76rem', color: 'var(--muted-foreground)', fontWeight: 500 }
const fieldStyle: CSSProperties = { padding: '0.48rem 0.6rem', border: '1px solid var(--input)', borderRadius: '7px', fontSize: '0.84rem', background: 'var(--background)', color: 'var(--foreground)', width: '100%' }
const btnPrimary: CSSProperties = { padding: '0.48rem 0.9rem', background: 'var(--primary)', color: 'var(--primary-foreground)', border: '1px solid var(--primary)', borderRadius: '8px', cursor: 'pointer', fontWeight: 600, fontSize: '0.82rem' }
const btnSecondary: CSSProperties = { padding: '0.48rem 0.85rem', background: 'var(--background)', color: 'var(--foreground)', border: '1px solid var(--border)', borderRadius: '8px', cursor: 'pointer', fontSize: '0.82rem' }
const btnDanger: CSSProperties = { padding: '0.3rem 0.55rem', background: 'var(--background)', color: 'var(--destructive)', border: '1px solid var(--destructive)', borderRadius: '6px', cursor: 'pointer', fontSize: '0.8rem', lineHeight: 1 }
const entryThStyle: CSSProperties = { textAlign: 'left', padding: '0.35rem', borderBottom: '1px solid var(--border)', fontSize: '0.74rem', color: 'var(--muted-foreground)', fontWeight: 600 }
const entryTdStyle: CSSProperties = { padding: '0.25rem', borderBottom: '1px solid var(--border)', fontSize: '0.8rem' }
const entryInputStyle: CSSProperties = { width: '100%', padding: '0.42rem 0.5rem', border: '1px solid var(--input)', borderRadius: '6px', fontSize: '0.82rem', background: 'var(--background)', color: 'var(--foreground)' }
const summaryBar: CSSProperties = { display: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', gap: '0.5rem', marginTop: '0.65rem', padding: '0.6rem 0.75rem', borderRadius: '8px', border: '1px solid var(--border)', background: 'var(--muted)', fontSize: '0.82rem' }
const badgeBase: CSSProperties = { display: 'inline-block', padding: '0.12rem 0.5rem', borderRadius: '999px', fontSize: '0.72rem', fontWeight: 700, textTransform: 'capitalize' }
const hintStyle: CSSProperties = { fontSize: '0.7rem', color: 'var(--muted-foreground)', fontWeight: 400 }
