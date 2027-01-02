import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { getApiErrorMessage, toast } from '@aipt/shared'
import { operationsApi } from './api'
import {
  taxHsnQueryOptions,
  taxLedgerMappingsQueryOptions,
  taxPartyProfilesQueryOptions,
  taxRegistrationsQueryOptions,
  taxSlabsQueryOptions,
  taxTdsSectionsQueryOptions,
} from './queries'

type FieldType = 'text' | 'number' | 'date' | 'select' | 'checkbox'

type FieldDef = {
  name: string
  label: string
  type?: FieldType
  options?: Array<{ value: string; label: string }>
  required?: boolean
  defaultValue?: string | boolean
}

type ColumnDef = {
  header: string
  key: string
}

type SectionConfig = {
  key: string
  title: string
  fields: FieldDef[]
  columns: ColumnDef[]
  queryKey: readonly unknown[]
  queryFn: () => Promise<Record<string, any>[]>
  create?: (payload: Record<string, unknown>) => Promise<unknown>
  remove?: (id: string) => Promise<unknown>
  requiresLedger?: boolean
  supportsUpsertOnly?: boolean
}

const inputCls = 'rounded border border-border bg-background px-2 py-1 text-sm'
const btnCls = 'rounded border border-border px-2 py-1 text-xs disabled:opacity-50'
const primaryCls = 'rounded bg-primary px-3 py-1.5 text-sm text-primary-foreground disabled:opacity-50'
const dangerCls = 'rounded border border-destructive px-2 py-1 text-xs text-destructive disabled:opacity-50'
const panelCls = 'rounded-xl border border-border bg-card p-4'

const SECTIONS: SectionConfig[] = [
  {
    key: 'registrations',
    title: 'GST registrations',
    queryKey: ['operations', 'tax', 'registrations'],
    queryFn: () => operationsApi.tax.registrations.list(),
    create: (payload) => operationsApi.tax.registrations.create(payload),
    remove: (id) => operationsApi.tax.registrations.remove(id),
    fields: [
      { name: 'gstin', label: 'GSTIN', required: true, defaultValue: '' },
      { name: 'stateCode', label: 'State code', defaultValue: '' },
      {
        name: 'registrationType',
        label: 'Registration type',
        type: 'select',
        defaultValue: 'REGULAR',
        options: ['REGULAR', 'COMPOSITION', 'UNREGISTERED', 'SEZ', 'OVERSEAS', 'DEEMED_EXPORT'].map((value) => ({ value, label: value })),
      },
      { name: 'tanNumber', label: 'TAN', defaultValue: '' },
      { name: 'panNumber', label: 'PAN', defaultValue: '' },
      { name: 'effectiveFrom', label: 'Effective from', type: 'date', defaultValue: new Date().toISOString().slice(0, 10) },
      { name: 'einvoiceEnabled', label: 'E-invoice enabled', type: 'checkbox', defaultValue: false },
      { name: 'ewaybillEnabled', label: 'E-way bill enabled', type: 'checkbox', defaultValue: false },
      { name: 'isActive', label: 'Active', type: 'checkbox', defaultValue: true },
    ],
    columns: [
      { header: 'GSTIN', key: 'gstin' },
      { header: 'State', key: 'state_code' },
      { header: 'Type', key: 'registration_type' },
      { header: 'Effective from', key: 'effective_from' },
    ],
  },
  {
    key: 'hsn',
    title: 'HSN / SAC masters',
    queryKey: ['operations', 'tax', 'hsn'],
    queryFn: () => operationsApi.tax.hsn.list(),
    create: (payload) => operationsApi.tax.hsn.create(payload),
    remove: (id) => operationsApi.tax.hsn.remove(id),
    fields: [
      { name: 'code', label: 'Code', required: true, defaultValue: '' },
      {
        name: 'codeType',
        label: 'Code type',
        type: 'select',
        defaultValue: 'HSN',
        options: [
          { value: 'HSN', label: 'HSN' },
          { value: 'SAC', label: 'SAC' },
        ],
      },
      { name: 'description', label: 'Description', required: true, defaultValue: '' },
      { name: 'isActive', label: 'Active', type: 'checkbox', defaultValue: true },
    ],
    columns: [
      { header: 'Code', key: 'code' },
      { header: 'Type', key: 'code_type' },
      { header: 'Description', key: 'description' },
    ],
  },
  {
    key: 'slabs',
    title: 'GST tax slabs (hierarchy)',
    queryKey: ['operations', 'tax', 'slabs'],
    queryFn: () => operationsApi.tax.slabs.list(),
    create: (payload) => operationsApi.tax.slabs.create(payload),
    remove: (id) => operationsApi.tax.slabs.remove(id),
    fields: [
      { name: 'stockItemId', label: 'Stock item ID (optional)', defaultValue: '' },
      { name: 'stockGroupId', label: 'Stock group ID (optional)', defaultValue: '' },
      { name: 'accountLedgerId', label: 'Ledger ID (optional)', defaultValue: '' },
      { name: 'hsnSacId', label: 'HSN/SAC ID (optional)', defaultValue: '' },
      {
        name: 'taxabilityType',
        label: 'Taxability',
        type: 'select',
        defaultValue: 'TAXABLE',
        options: ['TAXABLE', 'EXEMPT', 'NIL_RATED', 'NON_GST'].map((value) => ({ value, label: value })),
      },
      { name: 'effectiveFrom', label: 'Effective from', type: 'date', defaultValue: new Date().toISOString().slice(0, 10) },
      { name: 'igstRate', label: 'IGST %', type: 'number', defaultValue: '0' },
      { name: 'cgstRate', label: 'CGST %', type: 'number', defaultValue: '0' },
      { name: 'sgstRate', label: 'SGST %', type: 'number', defaultValue: '0' },
      { name: 'cessRate', label: 'Cess %', type: 'number', defaultValue: '0' },
      { name: 'isReverseCharge', label: 'Reverse charge', type: 'checkbox', defaultValue: false },
    ],
    columns: [
      { header: 'Scope', key: 'scope' },
      { header: 'Taxability', key: 'taxability_type' },
      { header: 'IGST', key: 'igst_rate' },
      { header: 'CGST', key: 'cgst_rate' },
      { header: 'SGST', key: 'sgst_rate' },
      { header: 'RCM', key: 'is_reverse_charge' },
      { header: 'Effective from', key: 'effective_from' },
    ],
  },
  {
    key: 'party-profiles',
    title: 'Party tax profiles',
    queryKey: ['operations', 'tax', 'party-profiles'],
    queryFn: () => operationsApi.tax.partyProfiles.list(),
    create: (payload) => operationsApi.tax.partyProfiles.save(payload),
    remove: (id) => operationsApi.tax.partyProfiles.remove(id),
    fields: [
      { name: 'accountLedgerId', label: 'Ledger ID', required: true, defaultValue: '' },
      { name: 'gstin', label: 'GSTIN', defaultValue: '' },
      { name: 'stateCode', label: 'State code', defaultValue: '' },
      {
        name: 'gstRegistrationType',
        label: 'GST registration type',
        type: 'select',
        defaultValue: 'UNREGISTERED',
        options: ['UNREGISTERED', 'REGULAR', 'COMPOSITION', 'SEZ', 'OVERSEAS', 'DEEMED_EXPORT'].map((value) => ({ value, label: value })),
      },
      { name: 'isTdsApplicable', label: 'TDS applicable', type: 'checkbox', defaultValue: false },
      { name: 'isTcsApplicable', label: 'TCS applicable', type: 'checkbox', defaultValue: false },
    ],
    columns: [
      { header: 'Ledger', key: 'account_ledger_id' },
      { header: 'GSTIN', key: 'gstin' },
      { header: 'Type', key: 'gst_registration_type' },
      { header: 'State', key: 'state_code' },
    ],
  },
  {
    key: 'ledger-mappings',
    title: 'Tax ledger mappings',
    queryKey: ['operations', 'tax', 'ledger-mappings'],
    queryFn: () => operationsApi.tax.ledgerMappings.list(),
    create: (payload) => operationsApi.tax.ledgerMappings.save(payload),
    remove: (id) => operationsApi.tax.ledgerMappings.remove(id),
    fields: [
      {
        name: 'taxComponent',
        label: 'Tax component',
        type: 'select',
        defaultValue: 'CGST',
        options: ['CGST', 'SGST', 'IGST', 'CESS'].map((value) => ({ value, label: value })),
      },
      {
        name: 'direction',
        label: 'Direction',
        type: 'select',
        defaultValue: 'OUTPUT',
        options: ['INPUT', 'OUTPUT', 'RCM'].map((value) => ({ value, label: value })),
      },
      { name: 'ratePercent', label: 'Rate %', type: 'number', defaultValue: '' },
      { name: 'accountLedgerId', label: 'Ledger ID', required: true, defaultValue: '' },
    ],
    columns: [
      { header: 'Component', key: 'tax_component' },
      { header: 'Direction', key: 'direction' },
      { header: 'Rate %', key: 'rate_percent' },
      { header: 'Ledger', key: 'account_ledger_id' },
    ],
  },
  {
    key: 'tds-sections',
    title: 'TDS / TCS sections',
    queryKey: ['operations', 'tax', 'tds-sections'],
    queryFn: () => operationsApi.tax.tdsSections.list(),
    create: (payload) => operationsApi.tax.tdsSections.create(payload),
    remove: (id) => operationsApi.tax.tdsSections.remove(id),
    fields: [
      {
        name: 'taxCategory',
        label: 'Category',
        type: 'select',
        defaultValue: 'TDS',
        options: [
          { value: 'TDS', label: 'TDS' },
          { value: 'TCS', label: 'TCS' },
        ],
      },
      { name: 'sectionCode', label: 'Section code', required: true, defaultValue: '' },
      { name: 'natureOfPayment', label: 'Nature of payment', defaultValue: '' },
      { name: 'effectiveFrom', label: 'Effective from', type: 'date', defaultValue: new Date().toISOString().slice(0, 10) },
      { name: 'rateWithPan', label: 'Rate with PAN %', type: 'number', defaultValue: '0' },
      { name: 'rateWithoutPan', label: 'Rate without PAN %', type: 'number', defaultValue: '20' },
      { name: 'payableLedgerId', label: 'Payable ledger ID', required: true, defaultValue: '' },
    ],
    columns: [
      { header: 'Category', key: 'tax_category' },
      { header: 'Section', key: 'section_code' },
      { header: 'Nature', key: 'nature_of_payment' },
      { header: 'Rate with PAN', key: 'rate_with_pan' },
      { header: 'Rate without PAN', key: 'rate_without_pan' },
    ],
  },
]

function initialValues(fields: FieldDef[]): Record<string, string | boolean> {
  return Object.fromEntries(fields.map((field) => [field.name, field.defaultValue ?? (field.type === 'checkbox' ? false : '')]))
}

function buildPayload(values: Record<string, string | boolean>, fields: FieldDef[]): Record<string, unknown> {
  const payload: Record<string, unknown> = {}
  fields.forEach((field) => {
    const raw = values[field.name]
    if (raw === '' || raw === undefined) return
    if (field.type === 'checkbox') {
      payload[field.name] = Boolean(raw)
    } else if (field.type === 'number') {
      payload[field.name] = Number(raw)
    } else {
      payload[field.name] = raw
    }
  })
  return payload
}

function formatCell(key: string, row: Record<string, any>): string {
  if (key === 'scope') {
    if (row.stock_item_id) return `Item ${row.stock_item_id}`
    if (row.stock_group_id) return `Group ${row.stock_group_id}`
    if (row.account_ledger_id) return `Ledger ${row.account_ledger_id}`
    if (row.hsn_sac_id) return `HSN ${row.hsn_sac_id}`
    return 'Company default'
  }
  const value = row[key]
  if (value === null || value === undefined || value === '') return '—'
  if (typeof value === 'boolean' || value === 0 || value === 1) {
    if (['is_active', 'is_reverse_charge', 'einvoice_enabled', 'ewaybill_enabled', 'is_tds_applicable', 'is_tcs_applicable'].includes(key)) {
      return value ? 'Yes' : 'No'
    }
  }
  return String(value)
}

export function TaxMastersPanel() {
  const [activeKey, setActiveKey] = useState(SECTIONS[0].key)
  const activeSection = SECTIONS.find((section) => section.key === activeKey) ?? SECTIONS[0]

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap gap-2">
        {SECTIONS.map((section) => (
          <button
            key={section.key}
            type="button"
            className={section.key === activeKey ? primaryCls : btnCls}
            onClick={() => setActiveKey(section.key)}
          >
            {section.title}
          </button>
        ))}
      </div>
      <MasterSection key={activeSection.key} config={activeSection} />
    </div>
  )
}

function MasterSection({ config }: { config: SectionConfig }) {
  const queryClient = useQueryClient()
  const [values, setValues] = useState<Record<string, string | boolean>>(() => initialValues(config.fields))
  const query = useQuery({
    queryKey: config.queryKey,
    queryFn: config.queryFn,
    enabled: typeof localStorage !== 'undefined' && !!localStorage.getItem('token'),
  })

  const createMutation = useMutation({
    mutationFn: (payload: Record<string, unknown>) => config.create!(payload),
    onSuccess: async () => {
      setValues(initialValues(config.fields))
      toast.success(`${config.title} saved.`)
      await queryClient.invalidateQueries({ queryKey: config.queryKey })
    },
    onError: (err) => toast.error(`Could not save ${config.title.toLowerCase()}.`, getApiErrorMessage(err)),
  })

  const deleteMutation = useMutation({
    mutationFn: (id: string) => config.remove!(id),
    onSuccess: async () => {
      toast.success('Record deleted.')
      await queryClient.invalidateQueries({ queryKey: config.queryKey })
    },
    onError: (err) => toast.error('Could not delete record.', getApiErrorMessage(err)),
  })

  const rows = query.data ?? []

  return (
    <div className={panelCls}>
      {config.create && (
        <form
          className="flex flex-wrap items-end gap-2"
          onSubmit={(event) => {
            event.preventDefault()
            createMutation.mutate(buildPayload(values, config.fields))
          }}
        >
          {config.fields.map((field) => (
            <label key={field.name} className="text-xs">
              <span className="block text-muted-foreground">{field.label}</span>
              {field.type === 'select' ? (
                <select
                  className={inputCls}
                  value={String(values[field.name] ?? '')}
                  required={field.required}
                  onChange={(event) => setValues((prev) => ({ ...prev, [field.name]: event.target.value }))}
                >
                  {(field.options ?? []).map((option) => (
                    <option key={option.value} value={option.value}>
                      {option.label}
                    </option>
                  ))}
                </select>
              ) : field.type === 'checkbox' ? (
                <input
                  type="checkbox"
                  className="ml-1"
                  checked={Boolean(values[field.name])}
                  onChange={(event) => setValues((prev) => ({ ...prev, [field.name]: event.target.checked }))}
                />
              ) : (
                <input
                  className={inputCls}
                  type={field.type === 'number' ? 'number' : field.type === 'date' ? 'date' : 'text'}
                  step={field.type === 'number' ? 'any' : undefined}
                  value={String(values[field.name] ?? '')}
                  required={field.required}
                  onChange={(event) => setValues((prev) => ({ ...prev, [field.name]: event.target.value }))}
                />
              )}
            </label>
          ))}
          <button type="submit" className={primaryCls} disabled={createMutation.isPending}>
            {createMutation.isPending ? 'Saving…' : 'Add / update'}
          </button>
        </form>
      )}

      {query.isError && (
        <p className="mt-2 text-sm text-destructive">{getApiErrorMessage(query.error, `Could not load ${config.title.toLowerCase()}.`)}</p>
      )}

      <div className="mt-4 overflow-x-auto">
        <table className="w-full text-xs">
          <thead>
            <tr className="border-b border-border text-left">
              {config.columns.map((column) => (
                <th key={column.key} className="p-1">
                  {column.header}
                </th>
              ))}
              {config.remove && <th className="p-1" />}
            </tr>
          </thead>
          <tbody>
            {rows.length === 0 && !query.isLoading && (
              <tr>
                <td colSpan={config.columns.length + 1} className="p-2 text-muted-foreground">
                  No records yet.
                </td>
              </tr>
            )}
            {rows.map((row) => (
              <tr key={row.id} className="border-b border-border/60">
                {config.columns.map((column) => (
                  <td key={column.key} className="p-1">
                    {formatCell(column.key, row)}
                  </td>
                ))}
                {config.remove && (
                  <td className="p-1">
                    <button
                      type="button"
                      className={dangerCls}
                      disabled={deleteMutation.isPending}
                      onClick={() => deleteMutation.mutate(row.id)}
                    >
                      Delete
                    </button>
                  </td>
                )}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}

export const TAX_MASTER_QUERY_OPTIONS = {
  registrations: taxRegistrationsQueryOptions,
  hsn: taxHsnQueryOptions,
  slabs: taxSlabsQueryOptions,
  partyProfiles: taxPartyProfilesQueryOptions,
  ledgerMappings: taxLedgerMappingsQueryOptions,
  tdsSections: taxTdsSectionsQueryOptions,
}
